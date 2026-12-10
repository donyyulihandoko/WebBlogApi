<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CategoryController;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::controller(AuthController::class)->group(function(){
    Route::post('/register', 'register')->name('api.register');
    Route::post('/login', 'login')->name('api.login');
    Route::get('/me', 'me')->name('api.me')->middleware('auth:sanctum');
    Route::post('/logout', 'logout')->name('api.logout')->middleware('auth:sanctum');
});


Route::controller(CategoryController::class)->group(function(){
    Route::get('/categories', 'index')->name('api.categories.index');
    Route::get('/categories/{category}', 'show')->name('api.categories.show');
    Route::post('/categories', 'create')->name('api.categories.create');
    Route::put('/categories/{category}', 'update')->name('api.categories.update');
    Route::delete('/categories/{category}', 'destroy')->name('api.categories.destroy');
});