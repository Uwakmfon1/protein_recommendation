<?php

namespace App\Modules\FoodNutrition\Http\Controllers;

use App\Modules\FoodNutrition\Actions\UpdateFoodNutrition;
use App\Modules\FoodNutrition\Http\Requests\UpdateFoodNutritionRequest;
use App\Modules\FoodNutrition\Models\FoodNutrition;
use Illuminate\Http\JsonResponse;

class UpdateFoodNutritionController
{
    public function __invoke(
        UpdateFoodNutritionRequest $request,
        FoodNutrition $foodNutrition,
        UpdateFoodNutrition $action
    ): JsonResponse {
        $updated = $action->handle($foodNutrition, $request->validated());

        return response()->json([
            'message' => 'Food nutrition updated successfully.',
            'data' => $updated,
        ]);
    }
}
