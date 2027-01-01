<?php

use App\Http\Controllers\Auth\AuthController;
use App\Modules\FoodNutrition\Http\Controllers\CreateFoodController;
use App\Modules\FoodNutrition\Http\Controllers\CreateMealController;
use App\Modules\FoodNutrition\Http\Controllers\CreateMealItemController;
use App\Modules\FoodNutrition\Http\Controllers\DeleteMealItemController;
use App\Modules\FoodNutrition\Http\Controllers\DeleteFoodController;
use App\Modules\FoodNutrition\Http\Controllers\DeleteMealController;
use App\Modules\FoodNutrition\Http\Controllers\FetchFoodController;
use App\Modules\FoodNutrition\Http\Controllers\FetchFoodNutritionController;
use App\Modules\FoodNutrition\Http\Controllers\FetchFoodNutritionsController;
use App\Modules\FoodNutrition\Http\Controllers\FetchMealController;
use App\Modules\FoodNutrition\Http\Controllers\FetchMealItemController;
use App\Modules\FoodNutrition\Http\Controllers\UpdateFoodController;
use App\Modules\FoodNutrition\Http\Controllers\UpdateFoodNutritionController;
use App\Modules\FoodNutrition\Http\Controllers\UpdateMealController;
use App\Modules\FoodNutrition\Http\Controllers\UpdateMealItemController;
use App\Modules\FoodNutrition\Http\Controllers\StoreFoodNutritionController;
use App\Modules\FoodNutrition\Http\Controllers\DeleteFoodNutritionController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum'])->group(function(){
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/food', FetchFoodController::class);
Route::post('/food', CreateFoodController::class);
Route::match(['put', 'patch'], '/food/{food}', UpdateFoodController::class);
Route::delete('/food/{food}', DeleteFoodController::class);



    Route::get('/meals', FetchMealController::class);
    Route::post('/meals', CreateMealController::class);
    Route::match(['put', 'patch'], '/meals/{meal}', UpdateMealController::class);
    Route::delete('/meals/{meal}', DeleteMealController::class);


    Route::get('/meal-item', FetchMealItemController::class);
    Route::post('/meal-item', CreateMealItemController::class);
    Route::match(['put', 'patch'], '/meal-item/{mealItem}', UpdateMealItemController::class);
    Route::delete('/meal-item/{mealItem}', DeleteMealItemController::class);

    Route::get('/food-nutrition', FetchFoodNutritionsController::class);
    Route::post('/food-nutrition', StoreFoodNutritionController::class);
    Route::get('/food-nutrition/{foodNutrition}', FetchFoodNutritionController::class);
    Route::match(['put', 'patch'], '/food-nutrition/{foodNutrition}', UpdateFoodNutritionController::class);
    Route::delete('/food-nutrition/{foodNutrition}', DeleteFoodNutritionController::class);
});
