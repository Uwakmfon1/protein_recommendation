<?php

use App\Http\Controllers\Auth\AuthController;
use App\Modules\FoodNutrition\Http\Controllers\CreateFoodController;
use App\Modules\FoodNutrition\Http\Controllers\CreateMealController;
use App\Modules\FoodNutrition\Http\Controllers\DeleteFoodController;
use App\Modules\FoodNutrition\Http\Controllers\DeleteMealController;
use App\Modules\FoodNutrition\Http\Controllers\FetchFoodController;
use App\Modules\FoodNutrition\Http\Controllers\FetchMealController;
use App\Modules\FoodNutrition\Http\Controllers\UpdateFoodController;
use App\Modules\FoodNutrition\Http\Controllers\UpdateMealController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);

// Route::middleware(['auth:sanctum'])->group(function(){
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/food', FetchFoodController::class);
Route::post('/food', CreateFoodController::class);
Route::match(['put', 'patch'], '/food/{food}', UpdateFoodController::class);
Route::delete('/food/{food}', DeleteFoodController::class);
// });

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/meals', FetchMealController::class);
    Route::post('/meals', CreateMealController::class);
    Route::match(['put', 'patch'], '/meals/{meal}', UpdateMealController::class);
    Route::delete('/meals/{meal}', DeleteMealController::class);
});
