<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserProfileController;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\Route;



Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified',])
    ->group(
        function () {
            Route::get('/', function () {
                $posts = Post::inRandomOrder()->get();
                $categories = Category::inRandomOrder()->get();
                return view('index', compact('posts', 'categories'));
            })->name('home');

            Route::resource('posts', PostController::class);
            Route::resource('products', ProductController::class);
            Route::resource('categories', CategoryController::class);
            Route::resource('my_account', UserProfileController::class);
        }

    );
