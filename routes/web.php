<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('api.token')->prefix('api')->group(function () {
    Route::apiResource('products', ProductController::class);
});

Route::get('/products-view', function () {
    return view('products');
});
