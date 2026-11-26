<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::controller(CategoryController::class)->group(function(){
    Route::get('/categories', 'index')->name('api.categories.index');
    Route::get('/categories/{category}', 'show')->name('api.categories.show');
    Route::post('/categories', 'create')->name('api.categories.create');
    Route::put('/categories/{category}', 'update')->name('api.categories.update');
    Route::delete('/categories/{category}', 'destroy')->name('api.categories.destroy');
});