<?php

namespace App\Modules\FoodNutrition\Http\Controllers;

use App\Modules\FoodNutrition\Actions\CreateMealItem;
use App\Modules\FoodNutrition\Http\Requests\CreateMealItemRequest;
use Illuminate\Http\JsonResponse;

class CreateMealItemController
{
    public function __invoke(CreateMealItemRequest $request, CreateMealItem $action): JsonResponse
    {
        $mealItem = $action->handle($request->validated());

        return response()->json([
            'message' => 'Meal item created successfully.',
            'data' => $mealItem,
        ], 201);
    }
}