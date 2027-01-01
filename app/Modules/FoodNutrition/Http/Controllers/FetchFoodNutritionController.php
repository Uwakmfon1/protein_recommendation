<?php

namespace App\Modules\FoodNutrition\Http\Controllers;

use App\Modules\FoodNutrition\Models\FoodNutrition;
use Illuminate\Http\JsonResponse;

class FetchFoodNutritionController
{
    public function __invoke(FoodNutrition $foodNutrition): JsonResponse
    {
        return response()->json([
            'data' => $foodNutrition->load('food'),
        ]);
    }
}
