<?php

use App\Enums\Izin;
use App\Http\Controllers\Api\V1;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| REST API v1 (Modul 4)  -  prefix /api/v1, respons JSON
|--------------------------------------------------------------------------
| Publik : daftar paket & kategori (dipakai katalog / aplikasi lain).
| Token  : login mengembalikan Bearer token (Laravel Sanctum); sisanya wajib "Authorization: Bearer <token>".
| RBAC   : kelola kategori hanya untuk pemegang permission "kelola-master-data" (admin).
*/
Route::prefix('v1')->name('api.')->group(function () {
    Route::post('login', [V1\AuthController::class, 'login'])->middleware('throttle:10,1')->name('login');

    Route::get('paket', [V1\PaketController::class, 'index'])->name('paket.index');
    Route::get('paket/{paket}', [V1\PaketController::class, 'show'])->name('paket.show');
    Route::get('kategori', [V1\KategoriController::class, 'index'])->name('kategori.index');
    Route::get('kategori/{kategori}', [V1\KategoriController::class, 'show'])->name('kategori.show');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [V1\AuthController::class, 'logout'])->name('logout');
        Route::get('me', [V1\AuthController::class, 'me'])->name('me');

        // Pelanggan: pesanan miliknya sendiri (otorisasi data via PesananPolicy).
        Route::get('pesanan', [V1\PesananController::class, 'index'])->middleware('can:' . Izin::LihatPesananSendiri->value)->name('pesanan.index');
        Route::get('pesanan/{pesanan}', [V1\PesananController::class, 'show'])->middleware('can:' . Izin::LihatPesananSendiri->value)->name('pesanan.show');

        // Admin: tambah/ubah/hapus kategori lewat API.
        Route::middleware('can:' . Izin::KelolaMasterData->value)->group(function () {
            Route::post('kategori', [V1\KategoriController::class, 'store'])->name('kategori.store');
            Route::put('kategori/{kategori}', [V1\KategoriController::class, 'update'])->name('kategori.update');
            Route::delete('kategori/{kategori}', [V1\KategoriController::class, 'destroy'])->name('kategori.destroy');
        });
    });
});
