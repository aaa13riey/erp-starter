<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\TransactionController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/products', [ProductController::class, 'index']);

Route::get('/products/search', [ProductController::class, 'search']);

Route::get('/products/filter-stock', [ProductController::class, 'filterStock']);

Route::get('/products/max-price', [ProductController::class, 'maxPrice']);

Route::get('/products/min-stock', [ProductController::class, 'minStock']);

Route::get('/products/{id}', [ProductController::class, 'show']);

Route::get('/customers', [CustomerController::class, 'index']);

Route::get('/transactions', [TransactionController::class, 'index']);

