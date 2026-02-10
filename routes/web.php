<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{HomeController, RentalController, CartController, ProductController};

// 1. PINDAHKAN DETAIL PRODUK KE ATAS AGAR JADI PRIORITAS
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// 2. SEARCH & HOME
Route::get('/search', [RentalController::class, 'search'])->name('rental.search');
Route::get('/', [HomeController::class, 'index'])->name('home');

// 3. CART & CHECKOUT
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
Route::post('/checkout/process', [CartController::class, 'processCheckout'])->name('checkout.process');