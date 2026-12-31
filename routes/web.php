<?php

use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ContactController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/profile', 'profile')->name('profile');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware('guest')
    ->name('register.store');

Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware(['guest', 'throttle:5,1'])
    ->name('login.store');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/produk', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/produk/{product}', [ProductController::class, 'show'])
    ->name('products.show');

Route::get('/layanan', [ServiceController::class, 'index'])
    ->name('services.index');

Route::get('/layanan/{service}', [ServiceController::class, 'show'])
    ->name('services.show');

Route::middleware('auth')->group(function () {
    Route::get('/layanan/{service}/ajukan', [SubscriptionController::class, 'create'])
        ->name('subscriptions.create');

    Route::post('/layanan/{service}/ajukan', [SubscriptionController::class, 'store'])
        ->name('subscriptions.store');

    Route::get('/permintaan-saya', [SubscriptionController::class, 'mine'])
        ->name('subscriptions.mine');
});

Route::get('/artikel', [ArticleController::class, 'index'])
    ->name('articles.index');

Route::get('/artikel/{article:slug}', [ArticleController::class, 'show'])
    ->name('articles.show');

Route::get('/galeri', [GalleryController::class, 'index'])
    ->name('galleries.index');

Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact');