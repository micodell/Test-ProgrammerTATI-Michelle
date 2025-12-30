<?php

use App\Http\Controllers\Api\ProvinceController;
use Illuminate\Support\Facades\Route;

Route::get('/provinsi', [ProvinceController::class, 'index']);
Route::get('/provinsi/{id}', [ProvinceController::class, 'indexDetailed']);
Route::post('/provinsi', [ProvinceController::class, 'store']);
Route::put('/provinsi/{id}', [ProvinceController::class, 'update']);
Route::delete('/provinsi/{id}', [ProvinceController::class, 'destroy']);