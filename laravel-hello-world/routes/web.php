<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Laravel-ppt.pptx Slide 10: Closure Route
Route::get('/helo', function () {
    return 'Hello World';
})->name('helo');

// Laravel-ppt.pptx Slide 11: Controller Route
Route::get('/hello', [WelcomeController::class, 'beriSalam'])->name('hello');

// Tutorial id-laravel (Halo Bro) Step 1: Closure Route
Route::get('/halo', function () {
    return 'Halo, bro';
})->name('halo');

// Tutorial id-laravel (Halo Bro) Steps 2-3: Controller + Blade Subfolder View
Route::get('/halo-juga', [SiteController::class, 'haloJuga'])->name('halo.juga');

// Laravel-ppt.pptx Slides 15-31: Contoh MVC Controller + Blade View
Route::get('/products', [ProductController::class, 'display'])->name('products.display');
