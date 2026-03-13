<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\KrsController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin Routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::resource('mahasiswa', MahasiswaController::class);
        Route::resource('mata-kuliah', MataKuliahController::class);
        Route::get('krs', [KrsController::class, 'index'])->name('krs.index');
        Route::delete('krs/{krs}', [KrsController::class, 'destroy'])->name('krs.destroy');
    });

    // Mahasiswa Routes
    Route::middleware(['role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'mahasiswa'])->name('dashboard');
        Route::get('mata-kuliah', [MataKuliahController::class, 'index'])->name('mata-kuliah.index');
        Route::get('krs', [KrsController::class, 'mahasiswaKrs'])->name('krs.index');
        Route::post('krs', [KrsController::class, 'store'])->name('krs.store');
        Route::delete('krs/{krs}', [KrsController::class, 'destroy'])->name('krs.destroy');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
