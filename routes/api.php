<?php

use Illuminate\Support\Facades\Route;

// CONTROLLERS
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\TableController;
use App\Http\Controllers\API\OrderController;
use App\Http\Controllers\API\FoodController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// AUTH
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (SANCTUM)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // AUTH
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // TABLE
    Route::get('/tables', [TableController::class, 'index']);

    // FOOD (🔥 HAPUS DUPLICATE)
    // Route::get('/foods', [FoodController::class, 'index']);
    Route::get('/orders/history', [FoodController::class, 'index']);
    Route::post('/foods', [FoodController::class, 'store']);
    Route::get('/foods', [FoodController::class, 'index']);
    Route::put('/foods/{id}', [FoodController::class, 'update']);
    Route::delete('/foods/{id}', [FoodController::class, 'destroy']);

    // ORDER
    Route::post('/orders/open/{tableId}', [OrderController::class, 'open']);
    Route::get('/orders/by-table/{tableId}', [OrderController::class, 'byTable']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::post('/orders/{id}/add-item', [OrderController::class, 'addItem']);
    Route::post('/orders/{id}/close', [OrderController::class, 'close']);
    Route::get('/orders/history', [OrderController::class, 'history']);
    Route::delete('/orders/{id}', [OrderController::class, 'destroy']);
    Route::get('/orders/historyopen', [OrderController::class, 'historyopen']);
    Route::put('/orders/{id}', [OrderController::class, 'update']);
    Route::get('/orders/{id}/receipt', [OrderController::class, 'receipt']);
    // 🔥 HISTORY (SUDAH BENAR)
    // Route::get('/orders/history', [OrderController::class, 'history']);
});