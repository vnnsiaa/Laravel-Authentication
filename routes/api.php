<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController as ApiProductController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Cara 1 (disarankan): apiResource
Route::apiResource('products', ApiProductController::class);

// Kalau mau manual, hapus baris apiResource di atas dan pakai ini:
// Route::get('/products', [ApiProductController::class, 'index']);
// Route::get('/products/{id}', [ApiProductController::class, 'show']);
// Route::post('/products', [ApiProductController::class, 'store']);
// Route::put('/products/{id}', [ApiProductController::class, 'update']);
// Route::delete('/products/{id}', [ApiProductController::class, 'destroy']);
