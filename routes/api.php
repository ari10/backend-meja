<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// 🔐 CONTROLLERS
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\TableController;
use App\Http\Controllers\API\OrderController;
use App\Http\Controllers\API\FoodController;

// 🔐 MODELS
use App\Models\Food;

/*
|--------------------------------------------------------------------------
| Public Routes (No Auth)
|--------------------------------------------------------------------------
*/

// AUTH
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


/*
|--------------------------------------------------------------------------
| Protected Routes (Auth Sanctum)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // AUTH
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // TABLES
    Route::get('/tables', [TableController::class, 'index']);

    // FOODS
    Route::get('/foods', function () {
        return Food::all();
    });
    Route::get('/foods', [FoodController::class, 'index']);
    Route::post('/foods', [FoodController::class, 'store']);
    Route::put('/foods/{id}', [FoodController::class, 'update']);
    Route::delete('/foods/{id}', [FoodController::class, 'destroy']);
    
    // ORDERS
    Route::post('/orders/open/{tableId}', [OrderController::class, 'open']);
    Route::post('/orders/{id}/add-item', [OrderController::class, 'addItem']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::post('/orders/{id}/close', [OrderController::class, 'close']);

});