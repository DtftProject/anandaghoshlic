<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\ProductController;
use App\Http\Controllers\Front\ContactController;


Route::get('/categories/{typeId}', [ProductController::class, 'categories'])->name('front.categories');

Route::get('/products/{categoryId}', [ProductController::class, 'products'])->name('front.products');
Route::get('/product-details/{id}', [ProductController::class, 'show'])->name('front.product.details');

Route::get('/contact-us', [ContactController::class, 'index'])->name('front.contact');
Route::post('/contact-us', [ContactController::class, 'store'])->name('front.contact.store');
Route::get('/', [HomeController::class, 'index'])->name('home');


// Route::get('/', function () {
//     return view('welcome');
// });
