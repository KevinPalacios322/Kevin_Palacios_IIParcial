<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;



Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/productos', [App\Http\Controllers\ProductoController::class, 'index'])->name('/produtos');
    Route::get('/producto/{id}', [App\Http\Controllers\ProductoController::class, 'search'])->WhereNumber('id')->name('/producto/{id}');
    Route::post('/producto', [App\Http\Controllers\ProductoController::class, 'store'])->name('/producto');
    Route::put('/producto/{id}', [App\Http\Controllers\ProductoController::class, 'update'])->WhereNumber('id')->name('/producto/{id}');
    Route::delete('/producto/{id}', [App\Http\Controllers\ProductoController::class, 'destroy'])->WhereNumber('id')->name('/producto/{id}');
});



    
  
