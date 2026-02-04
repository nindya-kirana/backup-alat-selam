<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\CartController;

Route::post('/cart-add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::delete('/cart-remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [RentalController::class, 'search'])->name('rental.search');