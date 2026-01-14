<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\IzinController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route Halaman Utama (Landing Page)
Route::get('/', function () {
    return view('welcome');
});

// Route yang memerlukan autentikasi
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Presensi
    Route::prefix('presensi')->name('presensi.')->group(function () {
        Route::get('/', [PresensiController::class, 'index'])->name('index');
        Route::post('/masuk', [PresensiController::class, 'masuk'])->name('masuk');
        Route::post('/keluar', [PresensiController::class, 'keluar'])->name('keluar');
        Route::post('/izin-keluar-sebentar', [PresensiController::class, 'izinKeluarSebentar'])->name('izin-keluar-sebentar');
        Route::post('/kembali-masuk', [PresensiController::class, 'kembaliMasuk'])->name('kembali-masuk');
    });

    // Izin
    Route::prefix('izin')->name('izin.')->group(function () {
        Route::get('/', [IzinController::class, 'index'])->name('index');
        Route::get('/create', [IzinController::class, 'create'])->name('create');
        Route::post('/', [IzinController::class, 'store'])->name('store');
        Route::get('/{izin}', [IzinController::class, 'show'])->name('show');
        Route::post('/{izin}/setujui', [IzinController::class, 'setujui'])->name('setujui');
        Route::post('/{izin}/tolak', [IzinController::class, 'tolak'])->name('tolak');
    });

    // Rekap
    Route::prefix('rekap')->name('rekap.')->group(function () {
        Route::get('/', [RekapController::class, 'index'])->name('index');
        Route::get('/{id}/detail', [RekapController::class, 'detail'])->name('detail');
        Route::get('/export', [RekapController::class, 'export'])->name('export');
        Route::get('/presensi/{id}/detail-dashboard', [RekapController::class, 'detail'])->name('presensi.detail-dashboard');
    });

    // Pengaturan (Admin Only)
    Route::prefix('pengaturan')->name('pengaturan.')->group(function () {
        Route::get('/', [PengaturanController::class, 'index'])->name('index');
        Route::put('/', [PengaturanController::class, 'update'])->name('update');
    });

    // Kelola Akun (Admin Only)
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });

    Route::get('/test-timezone', function () {
        return [
            'current_time' => now()->format('Y-m-d H:i:s'),
            'timezone' => config('app.timezone'),
            'carbon' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
        ];
    });
});

require __DIR__ . '/auth.php';
