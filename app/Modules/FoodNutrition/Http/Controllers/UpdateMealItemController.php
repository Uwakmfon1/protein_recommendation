<?php

namespace App\Modules\FoodNutrition\Http\Controllers;

use App\Modules\FoodNutrition\Actions\UpdateMealItem;
use App\Modules\FoodNutrition\Http\Requests\UpdateMealItemRequest;
use App\Modules\FoodNutrition\Models\MealItem;
use Illuminate\Http\JsonResponse;

class UpdateMealItemController
{
    public function __invoke(
        UpdateMealItemRequest $request,
        MealItem $mealItem,
        UpdateMealItem $action
    ): JsonResponse {
        abort_if((int) $mealItem->meal->user_id !== (int) $request->user()->id, 404);

        $updated = $action->handle($mealItem, $request->validated());

        return response()->json([
            'message' => 'Meal item updated successfully.',
            'data' => $updated,
        ]);
    }
}
