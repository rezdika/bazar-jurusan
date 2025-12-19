<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;

// Home Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Product Routes
Route::get('/produk', [ProductController::class, 'index'])->name('products');


// Contact Routes
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');
