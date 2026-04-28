<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserPeminjamanController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware('guest:web')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post')
        ->middleware('throttle:5,1');
});

Route::middleware('guest:admin')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])
        ->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'loginAdmin'])
        ->name('admin.login.post');
});

Route::get('/', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.dashboard');
    }
    if (Auth::guard('web')->check()) {
        return redirect()->route('user.dashboard');
    }
    return redirect()->route('login');
})->name('home');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth.admin', 'prevent.back.history'])
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])
            ->name('dashboard');

        Route::resource('barang', BarangController::class)
            ->parameters(['barang' => 'barang'])
            ->where(['barang' => '[A-Z0-9-]+']);

        Route::resource('user', UserController::class)
            ->parameters(['user' => 'nim'])
            ->where(['nim' => '[0-9]+']);

        Route::resource('peminjaman', PeminjamanController::class)
            ->parameters(['peminjaman' => 'id'])
            ->where(['id' => '[A-Z0-9-]+']);
        
        Route::post('peminjaman/{id}/verifikasi', [PeminjamanController::class, 'verifikasi'])
            ->name('peminjaman.verifikasi');

        Route::post('peminjaman/{id}/tolak', [PeminjamanController::class, 'tolak'])
            ->name('peminjaman.tolak');

        Route::prefix('pengembalian')->name('pengembalian.')->group(function () {
            Route::get('/', [PengembalianController::class, 'index'])->name('index');
            Route::get('/{id}', [PengembalianController::class, 'show'])->name('show');
            Route::get('/{id_peminjaman}/proses', [PengembalianController::class, 'proses'])->name('proses');
            Route::post('/{id_peminjaman}/simpan', [PengembalianController::class, 'simpan'])->name('simpan');
        });

        Route::resource('kategori', KategoriController::class)
            ->except(['show', 'create', 'edit']);

        Route::prefix('profil')->name('profil.')->group(function () {
            Route::get('/', [ProfileController::class, 'adminShow'])->name('show');
            Route::get('/edit', [ProfileController::class, 'adminEdit'])->name('edit');
            Route::put('/', [ProfileController::class, 'adminUpdate'])->name('update');
        });
    });

Route::prefix('user')
    ->name('user.')
    ->middleware(['auth.user', 'user.active', 'prevent.back.history'])
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'userDashboard'])
            ->name('dashboard');

        Route::prefix('barang')->name('barang.')->group(function () {
            Route::get('/', [BarangController::class, 'index'])->name('index');
            Route::get('/{id}', [BarangController::class, 'show'])->name('show');
        });

        Route::prefix('peminjaman')->name('peminjaman.')->group(function () {
            Route::get('/', [UserPeminjamanController::class, 'index'])->name('index');
            Route::get('/create', [UserPeminjamanController::class, 'create'])
                ->name('create')
                ->middleware('can.request.peminjaman');
            Route::post('/', [UserPeminjamanController::class, 'store'])
                ->name('store')
                ->middleware('throttle:3,60');
            Route::get('/{id}', [UserPeminjamanController::class, 'show'])
                ->name('show')
                ->middleware('can.view.peminjaman');
            Route::delete('/{id}/batal', [UserPeminjamanController::class, 'batal'])
                ->name('batal')
                ->middleware('can.cancel.peminjaman');
        });

        Route::prefix('profil')->name('profil.')->group(function () {
            Route::get('/', [ProfileController::class, 'userShow'])->name('show');
            Route::get('/edit', [ProfileController::class, 'userEdit'])->name('edit');
            Route::put('/', [ProfileController::class, 'userUpdate'])->name('update');
        });
    });

Route::fallback(function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.dashboard')
            ->with('error', 'Halaman tidak ditemukan.');
    }
    if (Auth::guard('web')->check()) {
        return redirect()->route('user.dashboard')
            ->with('error', 'Halaman tidak ditemukan.');
    }
    return redirect()->route('login');
});