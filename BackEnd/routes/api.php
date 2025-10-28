<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CustomerController;

//login costumer
Route::post('/customer-signup', [CustomerController::class, 'C_signup']);
Route::post('/customer-signin', [CustomerController::class, 'C_signin']);
//order routes
Route::get('/orders', [OrderController::class, 'index']);
Route::get('/orders/{id}', [OrderController::class, 'show']);
Route::post('/orders', [OrderController::class, 'store']);
Route::put('/orders/{id}', [OrderController::class, 'update']);
Route::delete('/orders/{id}', [OrderController::class, 'destroy']);
//login routes
Route::post('/signup', [LoginController::class, 'signup']);
Route::post('/signin', [LoginController::class, 'signin']);


Route::get('/items', [ItemController::class, 'index']);       // Get all items
Route::get('/items/{id}', [ItemController::class, 'show']);    // Get single item
Route::post('/items', [ItemController::class, 'store']);       // Add item
Route::put('/items/{id}', [ItemController::class, 'update']);  // Update item
Route::delete('/items/{id}', [ItemController::class, 'destroy']); // Delete item


