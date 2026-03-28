<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;

// Route Halaman Utama & Search
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [RentalController::class, 'search'])->name('rental.search');

// Route Auth (Login & Register)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Detail Produk
Route::get('/product/{id}', [RentalController::class, 'show'])->name('product.detail');

// Keranjang (Cart) logic
// Tambahkan import di bagian atas file route jika belum ada

// Ubah bagian rute keranjang agar mengarah ke CartController
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add'); // Sesuai method 'add' di CartController Anda
// Menggunakan parameter {id} di URL agar sama persis logikanya dengan show
Route::post('/cart/update', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove'); // Sesuai method 'remove'
// Halaman Form Checkout
Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');

// Proses Simpan Data Checkout ke Database
Route::post('/checkout', [CartController::class, 'processCheckout'])->name('checkout.process');
// Tambahkan ini di routes/web.php
// routes/web.php

// Pastikan rute ini merujuk ke fungsi 'katalog' di RentalController
Route::get('/katalog', [RentalController::class, 'katalog'])->name('katalog');
Route::get('/katalog', [CartController::class, 'katalogPage'])->name('katalogPage'); // Sesuai method 'katalogPage' di CartController
Route::get('/search-products', [ProductController::class, 'search'])->name('products.search');