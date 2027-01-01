<?php

namespace App\Modules\FoodNutrition\Http\Controllers;

use App\Modules\FoodNutrition\Actions\DeleteFoodNutrition;
use App\Modules\FoodNutrition\Models\FoodNutrition;
use Illuminate\Http\JsonResponse;

class DeleteFoodNutritionController
{
    public function __invoke(
        FoodNutrition $foodNutrition,
        DeleteFoodNutrition $action
    ): JsonResponse {
        $action->handle($foodNutrition);

        return response()->json([
            'message' => 'Food nutrition deleted successfully.',
        ]);
    }
}
