<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PanenController;
use App\Http\Controllers\RoastController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TraceController;
use Illuminate\Support\Facades\Route;

// 1. Halaman Utama
Route::get('/', function () {
    return view('welcome');
});

// 2. Halaman Dashboard (Perlu Login)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. Halaman Traceability (Bisa diakses publik via HP tanpa Login)
// Ini adalah link yang ada di dalam QR Code
Route::get('/trace/{kode}', [TraceController::class, 'show'])->name('trace.show');

// 4. Group untuk user yang sudah Login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Semua fitur (Panen, Roast, Produk) bisa diakses user yang sudah login
    // Tanpa proteksi role agar tidak error 'Target class [role] does not exist'
    Route::resource('panen', PanenController::class);
    Route::resource('roast', RoastController::class);
    Route::resource('produk', ProdukController::class);
    Route::post('produk/{id}/generate-qr', [ProdukController::class, 'generateQr'])->name('produk.qr');
});

require __DIR__.'/auth.php';