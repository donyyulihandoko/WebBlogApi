<?php

use App\Http\Controllers\Api\TagController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\PostController;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Route;


Route::controller(AuthController::class)->group(function(){
    Route::post('/register', 'register')->name('api.register');
    Route::post('/login', 'login')->name('api.login');
    Route::get('/me', 'me')->name('api.me')->middleware('auth:sanctum');
    Route::post('/logout', 'logout')->name('api.logout')->middleware('auth:sanctum');
});


Route::controller(CategoryController::class)->middleware(['auth:sanctum'])->group(function(){
    Route::get('/categories', 'index')->name('api.categories.index');
    Route::post('/categories', 'store')->name('api.categories.store');
    Route::get('/categories/{category}', 'show')->name('api.categories.show');
    Route::put('/categories/{category}', 'update')->name('api.categories.update');
    Route::delete('/categories/{category}', 'destroy')->name('api.categories.destroy');
});

Route::controller(TagController::class)->middleware(['auth:sanctum'])->group(function(){
    Route::get('/tags', 'index')->name('api.tags.index');
    Route::post('/tags', 'store')->name('api.tags.store');
    Route::get('/tags/{tag}', 'show')->name('api.tags.show');
    Route::put('/tags/{tag}', 'update')->name('api.tags.update');
    Route::delete('/tags/{tag}', 'destroy')->name('api.tags.destroy');
});

Route::controller(PostController::class)->middleware(['auth:sanctum'])->group(function(){
     Route::get('/posts', 'index')->name('api.posts.index');
     Route::post('/posts', 'store')->name('api.posts.store');
});