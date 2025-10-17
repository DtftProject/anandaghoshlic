<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\ProductController;
use App\Http\Controllers\Front\ContactController;
use App\Http\Controllers\CalorieController;
use App\Http\Controllers\Front\EventController;
use App\Http\Controllers\Front\MediaController;



// Route::get('/categories/{typeId}', [ProductController::class, 'categories'])->name('front.categories');
Route::get('/categories/{slug}', [ProductController::class, 'categories'])->name('front.categories');
// Route::get('/products/{categoryId}', [ProductController::class, 'products'])->name('front.products');
Route::get('/products/{slug}', [ProductController::class, 'products'])->name('front.products');
Route::get('/product-details/{id}', [ProductController::class, 'show'])->name('front.product.details');
Route::get('/about-us', [ContactController::class, 'aboutus'])->name('front.aboutus');
Route::get('/contact-us', [ContactController::class, 'index'])->name('front.contact');
Route::post('/contact-us', [ContactController::class, 'store'])->name('front.contact.store');
Route::get('/caloriecalc', [CalorieController::class, 'index'])->name('front.caloriecalc');
Route::get('/', [HomeController::class, 'index'])->name('home');


Route::get('/events', [EventController::class, 'index'])->name('front.events');
Route::get('/media-coverage', [MediaController::class, 'index'])->name('front.media');
Route::get('/awards', [MediaController::class, 'awards'])->name('front.awards');
Route::get('/portfolio_category', [MediaController::class, 'portfolioCategory'])->name('front.portfolio_category');
Route::get('/blog', [MediaController::class, 'blog'])->name('front.blog');
Route::get('/blog_details', [MediaController::class, 'showBlog'])->name('front.blog.show');
Route::get('/factory_locator', [MediaController::class, 'factoryLocator'])->name('front.factory.locator');
Route::get('/epr-registration-details', [MediaController::class, 'eprRegistrationDetails'])
    ->name('front.epr.details');
Route::get('/milk_procurement', [MediaController::class, 'milkprocurement'])
    ->name('front.milk.procurement');
Route::get('/gaushala', [MediaController::class, 'gaushala'])->name('front.gaushala');
Route::get('/events_details', [MediaController::class, 'showEvent'])->name('front.events.show');
Route::get('/our_stores', [MediaController::class, 'ourStores'])->name('front.stores');
Route::get('/recipes', [MediaController::class, 'recipes'])->name('front.recipes');
Route::get('/recipes_details', [MediaController::class, 'recipeDetails'])->name('front.recipes.details');


// Route::get('/', function () {
//     return view('welcome');
// });
