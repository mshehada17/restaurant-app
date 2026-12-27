<?php
use App\Http\Controllers\pageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

    Route::controller(pageController::class)->group(function(){

    Route::get("/",'home')->name('home');
    Route::get("/about",'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/offers', 'offers')->name('offers');
    Route::fallback(function () {
    return response()->view('errors.error', [], 404);});
    });

    Route::resource('menu', ProductController::class)->only(['index', 'show']);
