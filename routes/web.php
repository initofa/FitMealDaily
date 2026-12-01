<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Dapur;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\Pelanggan;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StrukController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

/* ---------- Publik ---------- */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [Pelanggan\KatalogController::class, 'index'])->name('katalog.index');
Route::get('/paket/{paket}', [Pelanggan\KatalogController::class, 'show'])->name('katalog.show');

// Arahkan sesuai role setelah login (dipakai oleh Breeze & Google).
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

/*
- Webhook Midtrans: tanpa CSRF & tanpa login. Keamanan = verifikasi signature key di controller.
 */
Route::post('/midtrans/notification', [MidtransWebhookController::class, 'handle'])
    ->withoutMiddleware([
        \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
        \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class,
    ])
    ->name('midtrans.notification');

/* ---------- Breeze: ubah email/password ---------- */
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Struk: Admin atau pemilik pesanan (Policy). Dapur tidak boleh (data keuangan).
    Route::get('/struk/{pesanan}', [StrukController::class, 'show'])->name('struk.show');
});

/* ---------- Pelanggan ---------- */
Route::middleware(['auth', EnsureRole::class . ':pelanggan'])->group(function () {
    Route::get('/checkout/{paket}', [Pelanggan\CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout/{paket}', [Pelanggan\CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/promo/cek', [Pelanggan\PromoController::class, 'cek'])->name('promo.cek');
    Route::get('/alamat/cari', [Pelanggan\AlamatController::class, 'saran'])->middleware('throttle:20,1')->name('alamat.cari');
    Route::get('/ongkir/hitung', [Pelanggan\OngkirController::class, 'hitung'])->middleware('throttle:30,1')->name('ongkir.hitung');

    Route::get('/pesanan', [Pelanggan\PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [Pelanggan\PesananController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{pesanan}/token', [Pelanggan\PesananController::class, 'token'])->name('pesanan.token');
    Route::post('/jadwal/{jadwal}/terima', [Pelanggan\PesananController::class, 'terima'])->name('jadwal.terima');
    Route::post('/pesanan/{pesanan}/batal', [Pelanggan\PesananController::class, 'batal'])->name('pesanan.batal');
    Route::post('/pembayaran/{pembayaran}/sinkron', [Pelanggan\PesananController::class, 'sinkron'])->name('pembayaran.sinkron');

    Route::get('/akun', [Pelanggan\AkunController::class, 'edit'])->name('akun.edit');
    Route::patch('/akun', [Pelanggan\AkunController::class, 'update'])->name('akun.update');
});

/* ---------- Dapur ---------- */
Route::prefix('dapur')->name('dapur.')->middleware(['auth', EnsureRole::class . ':dapur'])->group(function () {
    Route::get('/', [Dapur\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/menu', [Dapur\DashboardController::class, 'menu'])->name('menu');
    Route::get('/resep/{menu}', [Dapur\DashboardController::class, 'resep'])->name('resep');
    Route::post('/jadwal/{jadwal}/mulai', [Dapur\DashboardController::class, 'mulai'])->name('mulai');
    Route::post('/jadwal/{jadwal}/siap', [Dapur\DashboardController::class, 'siap'])->name('siap');
    Route::get('/jadwal/{jadwal}/label', [Dapur\DashboardController::class, 'label'])->name('label');
});

/* ---------- Admin ---------- */
Route::prefix('admin')->name('admin.')->middleware(['auth', EnsureRole::class . ':admin'])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('dapur', Admin\DapurController::class)->except('show');
    Route::resource('kategori', Admin\KategoriController::class)->except('show');
    Route::resource('paket', Admin\PaketController::class)->except('show');
    Route::resource('menu', Admin\MenuController::class)->except('show');
    Route::resource('opsi', Admin\OpsiController::class)->except('show');
    Route::patch('diskon/{diskon}/toggle', [Admin\DiskonController::class, 'toggle'])->name('diskon.toggle');
    Route::resource('diskon', Admin\DiskonController::class)->except('show');
    Route::resource('kategori-pengeluaran', Admin\KategoriPengeluaranController::class)->except('show');
    Route::resource('pengeluaran', Admin\PengeluaranController::class)->except('show');

    Route::get('pesanan', [Admin\PesananController::class, 'index'])->name('pesanan.index');
    Route::get('pesanan/{pesanan}', [Admin\PesananController::class, 'show'])->name('pesanan.show');
    Route::post('pesanan/{pesanan}/konfirmasi', [Admin\PesananController::class, 'konfirmasi'])->name('pesanan.konfirmasi');
    Route::post('pesanan/{pesanan}/batalkan', [Admin\PesananController::class, 'batalkan'])->name('pesanan.batalkan');
    Route::post('jadwal/{jadwal}/kabari', [Admin\PesananController::class, 'kabari'])->name('jadwal.kabari');
    Route::post('jadwal/{jadwal}/terima', [Admin\PesananController::class, 'terima'])->name('jadwal.terima');

    Route::get('produksi', [Admin\ProduksiController::class, 'index'])->name('produksi');
    Route::get('pembayaran', [Admin\PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('pelanggan', [Admin\PelangganController::class, 'index'])->name('pelanggan.index');
    Route::get('laporan', [Admin\LaporanController::class, 'index'])->name('laporan');
});

require __DIR__ . '/auth.php';
