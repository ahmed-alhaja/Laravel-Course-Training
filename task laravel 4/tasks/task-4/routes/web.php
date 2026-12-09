<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;


Route::middleware('...')->group(function () {
    Route::get('/', fn() => view('index'));
});
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified',])
    ->group(
        function () {
            Route::get('/', fn() => view('index'))->name('home');

            Route::resource('posts', PostController::class);
            Route::resource('products', ProductController::class);
            Route::resource('categories', CategoryController::class);
        }

    );
