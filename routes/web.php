<?php

use App\Http\Controllers\Web\AboutController;
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\ContactMessageController;
use App\Http\Controllers\Web\GalleryController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProductDetailController;
use App\Http\Controllers\Web\ProductServiceController;
use App\Http\Controllers\Web\ServiceDetailController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)
    ->name('home');

Route::get('/tentang-kami', AboutController::class)
    ->name('about');

Route::get('/produk-layanan', ProductServiceController::class)
    ->name('products');

Route::get('/produk-layanan/{slug}', [ProductDetailController::class, 'show'])
    ->name('products.show');

Route::get('/layanan/{slug}', [ServiceDetailController::class, 'show'])
    ->name('services.show');

Route::get('/galeri', GalleryController::class)
    ->name('gallery');

Route::get('/kontak', ContactController::class)
    ->name('contact');

Route::post('/kontak/pesan', [ContactMessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.messages.store');

require __DIR__.'/admin.php';
require __DIR__.'/auth.php';