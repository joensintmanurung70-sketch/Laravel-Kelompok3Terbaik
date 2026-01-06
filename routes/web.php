<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\ProfileController; 
use App\Http\Controllers\GuestController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\Admin\SelengkapnyaController;

// Route untuk halaman selengkapnya
Route::get('/profil-desa', function () {
    return view('Selengkapnya'); // Pastikan nama file sesuai (Case Sensitive)
})->name('profil.desa');
/*
|--------------------------------------------------------------------------
| ROUTE GUEST (TANPA LOGIN)
|--------------------------------------------------------------------------
*/

// 2. Gunakan format array untuk memanggil route
Route::get('/', [GuestController::class, 'index']);

Route::get('/', [GuestController::class, 'home']);
// Route::get('/profil', [GuestController::class, 'profil']);
Route::get('/berita', [GuestController::class, 'berita']);
Route::get('/pengumuman', [GuestController::class, 'pengumuman']);
Route::get('/galeri', [GuestController::class, 'galeri']);
Route::get('/kontak', [GuestController::class, 'kontak']);
// --- ROUTE GUEST (TANPA LOGIN) ---.
Route::get('/profil', [ProfileController::class, 'index']);
Route::get('/daftar-pengumuman', [PengumumanController::class, 'daftar_pengumuman'])->name('pengumuman.guest');

/*
|--------------------------------------------------------------------------
| ROUTE ADMIN (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Tambahkan 2 baris ini untuk Profil Desa
    Route::get('/profil-desa', [ProfileController::class, 'index_desa'])->name('admin.profil.index');
    Route::post('/profil-desa', [ProfileController::class, 'update_desa'])->name('admin.profil.update');

    // Route berita yang sudah Anda buat sebelumnya
    Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
    Route::post('/berita', [BeritaController::class, 'store'])->name('berita.store');
});

/*
|--------------------------------------------------------------------------
| ROUTE PROFILE (BAWAAN BREEZE)
|--------------------------------------------------------------------------
*/


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// bagian pengumuman ( bonus tambahan )
Route::middleware(['auth'])->group(function () {
    
    Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
   Route::get('/admin/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
    Route::post('/admin/pengumuman', [PengumumanController::class, 'store'])->name('pengumuman.store');
});

// fitur untuk pengumuman ( edit menghapus dan lainnyawwwww)
Route::get('/pengumuman/edit/{id}', [PengumumanController::class, 'edit']);
Route::post('/pengumuman/update/{id}', [PengumumanController::class, 'update']);
Route::get('/pengumuman/delete/{id}', [PengumumanController::class, 'destroy']);

// bagian detail pengumuman biar bisa di lihat warga ( guest )
Route::get('/pengumuman/detail/{id}', [PengumumanController::class, 'show'])->name('pengumuman.show');

// bagian galeri
Route::get('/galeri', function () {
    return view('galeri');
});
require __DIR__.'/auth.php';
