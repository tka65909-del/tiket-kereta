<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

// Halaman Utama Beranda
Route::get('/', [HomeController::class, 'index']);

// Halaman Checkout (Bebas diakses tanpa login untuk pengujian tampilan)
Route::get('/checkout', function () {
    return view('bookings.checkout');
});

// Halaman Dashboard Bawaan Laravel Breeze/Jetstream
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route Khusus Pengguna Login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Pemesanan & Riwayat Tiket
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/book', [BookingController::class, 'store'])->name('book.store');
    Route::get('/bookings/{id}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    
    // Unduh PDF Tiket
    Route::get('/bookings/{id}/download', [BookingController::class, 'downloadPdf'])->name('bookings.download');
    
    // Fitur Pembayaran (Checkout, VA/E-Wallet, Instruksi, dan Simulasi)
    Route::get('/bookings/{id}/checkout', [BookingController::class, 'checkout'])->name('bookings.checkout');
    Route::post('/bookings/{id}/pay', [BookingController::class, 'processPayment'])->name('bookings.pay');
    Route::get('/bookings/{id}/instruction', [BookingController::class, 'instruction'])->name('bookings.instruction');
    Route::post('/bookings/{id}/simulate-success', [BookingController::class, 'simulateSuccess'])->name('bookings.simulate.success');
});

require __DIR__.'/auth.php';