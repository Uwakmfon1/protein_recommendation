<?php



use App\Modules\FoodNutrition\Http\Controllers\FoodNutritionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use League\Uri\Http;

Route::prefix('food-nutrition')->group(function (){
    Route::get('/user/food-records',[FoodNutritionController::class,'foodRecords']);
});