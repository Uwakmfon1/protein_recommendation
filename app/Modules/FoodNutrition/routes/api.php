<?php


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Modules\FoodNutrition\Http\Controllers\FoodNutritionController;

Route::prefix('food-nutrition')->group(function (){
    Route::get('/user/food-records',[FoodNutritionController::class,'foodRecords']);
});