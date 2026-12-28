<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Modules\FoodNutrition\Http\Controllers\CreateFoodController;
use App\Modules\FoodNutrition\Http\Controllers\FetchFoodController;

Route::post('login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum'])->group(function(){
   Route::post('/logout', [AuthController::class, 'logout']);
   
   Route::get('/food', FetchFoodController::class);
   Route::post('/food', CreateFoodController::class);
});


