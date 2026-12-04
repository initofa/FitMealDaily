<?php

use App\Enums\Izin;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Dapur;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\Pelanggan;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StrukController;
use App\Http\Middleware\EnsureAccountActive;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Middleware\RoleMiddleware;

/* ---------- Publik ---------- */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [Pelanggan\KatalogController::class, 'index'])->name('katalog.index');
Route::get('/paket/{paket}', [Pelanggan\KatalogController::class, 'show'])->name('katalog.show');

Route::get('/gambar/{tipe}/{id}', function (string $tipe, int $id) {
    $table = match ($tipe) {
        'paket' => 'pakets',
        'menu' => 'menus',
        default => abort(404),
    };

    if (!Schema::hasTable($table)) {
        abort(404);
    }

    $cols = Schema::getColumnListing($table);
    $imgCol = collect(['gambar_url', 'gambar', 'foto_url', 'foto', 'foto_menu', 'thumbnail', 'image'])
        ->first(fn ($c) => in_array($c, $cols, true));

    if (!$imgCol) {
        abort(404);
    }

    $raw = DB::table($table)->where('id', $id)->value($imgCol);
    if (!$raw || !is_string($raw)) {
        abort(404);
    }

    $mime = 'image/jpeg';
    $base64 = trim($raw);

    if (preg_match('#^data:(image/[a-zA-Z0-9.+-]+);base64,(.*)$#s', $base64, $m)) {
        $mime = $m[1];
        $base64 = $m[2];
    }

    $binary = base64_decode($base64, true);
    if ($binary === false) {
        abort(404);
    }

    return response($binary, 200, [
        'Content-Type' => $mime,
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->whereNumber('id')->name('gambar.tampil');

// Arahkan sesuai role setelah login (dipakai oleh login biasa & Google).
Route::get('/dashboard', function () {
    $u = auth()->user();

    return redirect()->route(match ($u->role) {
        'admin' => 'admin.dashboard',
        'dapur' => 'dapur.dashboard',
        default => 'katalog.index',
    });
})->middleware('auth')->name('dashboard');

/* ---------- Login Google ---------- */
Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
});

// Webhook Midtrans: tanpa CSRF & tanpa login. Keamanan = verifikasi signature key di controller.
Route::post('/midtrans/notification', [MidtransWebhookController::class, 'handle'])
    ->withoutMiddleware([
        \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
        \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class,
    ])
    ->name('midtrans.notification');

/* ---------- Akun sendiri (semua role) ---------- */
Route::middleware(['auth', EnsureAccountActive::class])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->middleware(Izin::UbahProfilSendiri->middleware())->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->middleware(Izin::UbahProfilSendiri->middleware())->name('profile.update');

    // Struk: Admin atau pemilik pesanan (permission + Policy). Dapur tidak boleh (data keuangan).
    Route::get('/struk/{pesanan}', [StrukController::class, 'show'])->middleware(Izin::LihatStruk->middleware())->name('struk.show');
});

/* ---------- Pelanggan ---------- */
Route::middleware(['auth', EnsureAccountActive::class, RoleMiddleware::using('pelanggan')])->group(function () {
    Route::middleware(Izin::BuatPesanan->middleware())->group(function () {
        // Keranjang & checkout (satu halaman). /checkout/{paket} dipertahankan agar tautan lama dari katalog tetap jalan.
        Route::get('/checkout', [Pelanggan\CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout', [Pelanggan\CheckoutController::class, 'store'])->name('checkout.store');
        Route::get('/checkout/{paket}', [Pelanggan\CheckoutController::class, 'create'])->name('checkout.create');

        Route::get('/keranjang', [Pelanggan\KeranjangController::class, 'index'])->name('keranjang.index');
        Route::post('/keranjang', [Pelanggan\KeranjangController::class, 'store'])->name('keranjang.store');
        Route::patch('/keranjang/{item}', [Pelanggan\KeranjangController::class, 'update'])->whereNumber('item')->name('keranjang.update');
        Route::delete('/keranjang/{item}', [Pelanggan\KeranjangController::class, 'destroy'])->whereNumber('item')->name('keranjang.destroy');
        Route::delete('/keranjang', [Pelanggan\KeranjangController::class, 'kosongkan'])->name('keranjang.kosongkan');
        Route::get('/promo/cek', [Pelanggan\PromoController::class, 'cek'])->name('promo.cek');
        Route::get('/alamat/cari', [Pelanggan\AlamatController::class, 'saran'])->middleware('throttle:20,1')->name('alamat.cari');
        Route::get('/ongkir/hitung', [Pelanggan\OngkirController::class, 'hitung'])->middleware('throttle:30,1')->name('ongkir.hitung');
    });

    Route::middleware(Izin::LihatPesananSendiri->middleware())->group(function () {
        Route::get('/pesanan', [Pelanggan\PesananController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/{pesanan}', [Pelanggan\PesananController::class, 'show'])->name('pesanan.show');
    });

    Route::middleware(Izin::BayarPesanan->middleware())->group(function () {
        Route::post('/pesanan/{pesanan}/token', [Pelanggan\PesananController::class, 'token'])->name('pesanan.token');
        Route::post('/pesanan/{pesanan}/batal', [Pelanggan\PesananController::class, 'batal'])->name('pesanan.batal');
        Route::post('/pembayaran/{pembayaran}/sinkron', [Pelanggan\PesananController::class, 'sinkron'])->name('pembayaran.sinkron');
    });

    Route::post('/jadwal/{jadwal}/terima', [Pelanggan\PesananController::class, 'terima'])->middleware(Izin::TerimaPesanan->middleware())->name('jadwal.terima');

    Route::get('/akun', [Pelanggan\AkunController::class, 'edit'])->middleware(Izin::UbahProfilSendiri->middleware())->name('akun.edit');
    Route::patch('/akun', [Pelanggan\AkunController::class, 'update'])->middleware(Izin::UbahProfilSendiri->middleware())->name('akun.update');
});

/* ---------- Dapur ---------- */
Route::prefix('dapur')->name('dapur.')->middleware(['auth', EnsureAccountActive::class, RoleMiddleware::using('dapur')])->group(function () {
    Route::get('/', [Dapur\DashboardController::class, 'index'])->middleware(Izin::DashboardDapur->middleware())->name('dashboard');

    Route::middleware(Izin::LihatResep->middleware())->group(function () {
        Route::get('/menu', [Dapur\DashboardController::class, 'menu'])->name('menu');
        Route::get('/resep/{menu}', [Dapur\DashboardController::class, 'resep'])->name('resep');
    });

    Route::middleware(Izin::ProsesMasakan->middleware())->group(function () {
        Route::post('/jadwal/{jadwal}/mulai', [Dapur\DashboardController::class, 'mulai'])->name('mulai');
        Route::post('/jadwal/{jadwal}/siap', [Dapur\DashboardController::class, 'siap'])->name('siap');
        Route::get('/jadwal/{jadwal}/label', [Dapur\DashboardController::class, 'label'])->name('label');
    });
});

/* ---------- Admin ---------- */
Route::prefix('admin')->name('admin.')->middleware(['auth', EnsureAccountActive::class, RoleMiddleware::using('admin')])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->middleware(Izin::DashboardAdmin->middleware())->name('dashboard');

    // Master data (resource controller terpisah per entitas; setiap entitas punya folder view sendiri).
    Route::middleware(Izin::KelolaMasterData->middleware())->group(function () {
        Route::resource('kategori', Admin\KategoriController::class)->except('show');
        Route::resource('paket', Admin\PaketController::class)->except('show');
        Route::resource('menu', Admin\MenuController::class)->except('show');
        Route::resource('opsi', Admin\OpsiController::class)->except('show');
        Route::resource('kategori-pengeluaran', Admin\KategoriPengeluaranController::class)->except('show');
    });

    Route::middleware(Izin::KelolaDiskon->middleware())->group(function () {
        Route::patch('diskon/{diskon}/toggle', [Admin\DiskonController::class, 'toggle'])->name('diskon.toggle');
        Route::resource('diskon', Admin\DiskonController::class)->except('show');
    });

    Route::resource('pengeluaran', Admin\PengeluaranController::class)->except('show')->middleware(Izin::KelolaPengeluaran->middleware());
    Route::resource('dapur', Admin\DapurController::class)->except('show')->middleware(Izin::KelolaAkunDapur->middleware());

    Route::middleware(Izin::KelolaPesanan->middleware())->group(function () {
        Route::get('pesanan', [Admin\PesananController::class, 'index'])->name('pesanan.index');
        Route::get('pesanan/{pesanan}', [Admin\PesananController::class, 'show'])->name('pesanan.show');
        Route::post('pesanan/{pesanan}/konfirmasi', [Admin\PesananController::class, 'konfirmasi'])->name('pesanan.konfirmasi');
        Route::post('pesanan/{pesanan}/batalkan', [Admin\PesananController::class, 'batalkan'])->name('pesanan.batalkan');
        Route::post('jadwal/{jadwal}/kabari', [Admin\PesananController::class, 'kabari'])->name('jadwal.kabari');
        Route::post('jadwal/{jadwal}/terima', [Admin\PesananController::class, 'terima'])->name('jadwal.terima');
    });

    Route::get('produksi', [Admin\ProduksiController::class, 'index'])->middleware(Izin::LihatProduksi->middleware())->name('produksi');
    Route::get('pembayaran', [Admin\PembayaranController::class, 'index'])->middleware(Izin::LihatPembayaran->middleware())->name('pembayaran.index');
    Route::get('pelanggan', [Admin\PelangganController::class, 'index'])->middleware(Izin::LihatPelanggan->middleware())->name('pelanggan.index');
    Route::get('laporan', [Admin\LaporanController::class, 'index'])->middleware(Izin::LihatLaporan->middleware())->name('laporan');
});

require __DIR__ . '/auth.php';