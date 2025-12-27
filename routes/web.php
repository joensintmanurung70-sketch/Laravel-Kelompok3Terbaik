<?php

use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| ROUTE GUEST (TANPA LOGIN)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\GuestController;

// 2. Gunakan format array untuk memanggil route
Route::get('/', [GuestController::class, 'index']);

Route::get('/', [GuestController::class, 'home']);
Route::get('/profil', [GuestController::class, 'profil']);
Route::get('/berita', [GuestController::class, 'berita']);
Route::get('/pengumuman', [GuestController::class, 'pengumuman']);
Route::get('/galeri', [GuestController::class, 'galeri']);
Route::get('/kontak', [GuestController::class, 'kontak']);

/*
|--------------------------------------------------------------------------
| ROUTE ADMIN (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\BeritaController;

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('/profil', ProfilController::class);
    Route::resource('/berita', BeritaController::class);
});

/*
|--------------------------------------------------------------------------
| ROUTE PROFILE (BAWAAN BREEZE)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\ProfileController;

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
