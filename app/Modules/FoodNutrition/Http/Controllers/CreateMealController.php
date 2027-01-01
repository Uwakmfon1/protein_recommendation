<?php

namespace App\Modules\FoodNutrition\Http\Controllers;

use App\Modules\FoodNutrition\Actions\CreateMeal;
use App\Modules\FoodNutrition\Http\Requests\CreateMealRequest;
use Illuminate\Http\JsonResponse;

class CreateMealController
{
    public function __invoke(CreateMealRequest $request, CreateMeal $action): JsonResponse
    {        
        $meal = $action->handle(
            (int) $request->user()->id,
            $request->validated()
        );

        return response()->json([
            'message' => 'Meal created successfully.',
            'data' => $meal->load('mealItems.food'),
        ], 201);
    }
}
