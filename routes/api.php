<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

    

    use Illuminate\Http\Request;*/

Route::post('login', [\App\Http\Controllers\UserController::class, 'login']);
Route::post('register', [\App\Http\Controllers\UserController::class, 'register']);
Route::get('/products', [\App\Http\Controllers\ProductController::class, 'index']);
Route::post('/upload-file', [\App\Http\Controllers\ProductController::class, 'uploadFile']);
Route::get('/products/{product}', [\App\Http\Controllers\ProductController::class, 'show']);
// Route::get('/orders', [\App\Http\Controllers\OrderController::class, 'store']);

Route::group(['middleware' => 'auth:api'], function () {
    Route::get('/users', [\App\Http\Controllers\UserController::class, 'index']);
    Route::get('users/{user}', [\App\Http\Controllers\UserController::class, 'show']);
    Route::patch('users/{user}', [\App\Http\Controllers\UserController::class, 'update']);
    Route::get('users/{user}/orders', [\App\Http\Controllers\UserController::class, 'showOrders']);
    Route::patch('products/{product}/units/add', [\App\Http\Controllers\ProductController::class, 'updateUnits']);
    Route::patch('orders/{order}/deliver', [\App\Http\Controllers\OrderController::class, 'deliverOrder']);
    Route::resource('orders/', \App\Http\Controllers\OrderController::class);
    Route::resource('/products', \App\Http\Controllers\ProductController::class)->except(['index', 'show']);
});
