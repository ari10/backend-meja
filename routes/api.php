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

// 🔥 TABLE (BIAR BISA DIAKSES TANPA LOGIN)
Route::get('/tables', [TableController::class, 'index']);


/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (SANCTUM)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // AUTH
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // FOOD
    // Route::get('/foods', [FoodController::class, 'index']);
    Route::get('/foods',  [FoodController::class, 'index']);
    Route::post('/foods', [FoodController::class, 'store']);
    Route::put('/foods/{id}', [FoodController::class, 'update']);
    Route::delete('/foods/{id}', [FoodController::class, 'destroy']);

    // ORDER
    Route::post('/orders/open/{tableId}', [OrderController::class, 'open']);
    Route::get('/orders/by-table/{tableId}', [OrderController::class, 'byTable']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::post('/orders/{id}/add-item', [OrderController::class, 'addItem']);
    Route::post('/orders/{id}/close', [OrderController::class, 'close']);
    Route::post('/orders/{id}/process', [OrderController::class, 'process']);

    // HISTORY  
    Route::get('/orders/history', [OrderController::class, 'history']);
    Route::get('/history', [OrderController::class, 'history']);
    Route::get('/orders/historyopen', [OrderController::class, 'historyopen']);

    // CRUD tambahan
    Route::put('/orders/{id}', [OrderController::class, 'update']);
    Route::delete('/orders/{id}', [OrderController::class, 'destroy']);

    // RECEIPT PDF
    Route::get('/orders/{id}/receipt', [OrderController::class, 'receipt']);

});