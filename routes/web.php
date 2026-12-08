<?php

use App\Http\Controllers\Admin\KondisiController as AdminKondisiController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\UkuranController as AdminUkuranController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\PakaianController as AdminPakaianController;
use App\Http\Controllers\Admin\PembelianController as AdminPembelianController;
use App\Http\Controllers\Admin\PenggunaController as AdminPenggunaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MetodePembayaranController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik (katalog)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pakaian/{pakaian}', [HomeController::class, 'show'])->name('pakaian.show');

/*
|--------------------------------------------------------------------------
| Autentikasi (hanya untuk tamu)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::controller(LoginController::class)->group(function () {
        Route::get('/login', 'index')->name('login');
        Route::post('/login', 'action')->name('login.action');
        Route::get('/admin/login', 'admin')->name('admin.login');
        Route::post('/admin/login', 'adminAction')->name('admin.login.action');
    });

    Route::controller(RegisterController::class)->group(function () {
        Route::get('/register', 'index')->name('register');
        Route::post('/register', 'action')->name('register.action');
    });
});

/*
|--------------------------------------------------------------------------
| Halaman yang membutuhkan login
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Setting akun (Admin & Pengguna)
    Route::controller(SettingsController::class)->prefix('/pengaturan')->name('pengaturan.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::patch('/profil', 'updateProfil')->name('profil');
        Route::patch('/password', 'updatePassword')->name('password');
        Route::post('/foto', 'updateFoto')->name('foto');
        Route::delete('/foto', 'destroyFoto')->name('foto.destroy');
    });

    /*
    |----------------------------------------------------------------------
    | Pengguna: keranjang, checkout, pembelian, metode pembayaran
    |----------------------------------------------------------------------
    */
    Route::middleware('level:Pengguna')->group(function () {
        Route::controller(CartController::class)->prefix('/keranjang')->name('cart.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/{pakaian}', 'add')->name('add');
            Route::patch('/{pakaian}', 'update')->name('update');
            Route::delete('/{pakaian}', 'remove')->name('remove');
        });

        Route::controller(CheckoutController::class)->prefix('/checkout')->name('checkout.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
        });

        Route::controller(PembelianController::class)->prefix('/pembelian')->name('pembelian.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{pembelian}', 'show')->name('show');
            Route::patch('/{pembelian}/batal', 'batal')->name('batal');
            Route::patch('/{pembelian}/terima', 'terima')->name('terima');
        });

        Route::resource('metode-pembayaran', MetodePembayaranController::class)
            ->parameters(['metode-pembayaran' => 'metode'])
            ->except(['create', 'show']);
    });

    /*
    |----------------------------------------------------------------------
    | Admin
    |----------------------------------------------------------------------
    */
    Route::middleware('level:Admin')->prefix('/admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('kategori', AdminKategoriController::class)
            ->parameters(['kategori' => 'kategori'])
            ->except(['create', 'show']);

        Route::resource('pakaian', AdminPakaianController::class)
            ->parameters(['pakaian' => 'pakaian'])
            ->except(['show']);

        Route::controller(AdminPembelianController::class)->prefix('/pembelian')->name('pembelian.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{pembelian}', 'show')->name('show');
            Route::patch('/{pembelian}/status', 'status')->name('status');
        });

        Route::resource('ukuran', AdminUkuranController::class)
            ->parameters(['ukuran' => 'ukuran'])
            ->only(['index', 'store', 'update', 'destroy']);

        Route::resource('kondisi', AdminKondisiController::class)
            ->parameters(['kondisi' => 'kondisi'])
            ->only(['index', 'store', 'update', 'destroy']);

        Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export', [AdminLaporanController::class, 'export'])->name('laporan.export');

        Route::get('/pengguna', [AdminPenggunaController::class, 'index'])->name('pengguna.index');
    });
});
