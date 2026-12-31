<?php

namespace App\Modules\FoodNutrition\Http\Controllers;

use App\Modules\FoodNutrition\Actions\DeleteMealItem;
use App\Modules\FoodNutrition\Models\MealItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeleteMealItemController
{
    public function __invoke(Request $request, MealItem $mealItem, DeleteMealItem $action): JsonResponse
    {
        abort_if((int) $mealItem->meal->user_id !== (int) $request->user()->id, 404);

        $action->handle($mealItem);

        return response()->json([
            'message' => 'Meal item deleted successfully.',
        ]);
    }
}
