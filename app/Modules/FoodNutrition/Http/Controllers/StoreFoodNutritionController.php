<?php

namespace App\Modules\FoodNutrition\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\FoodNutrition\Actions\FoodNutritionRecord;
use App\Modules\FoodNutrition\Http\Requests\FoodNutritionRequest;
use Illuminate\Http\JsonResponse;

class StoreFoodNutritionController extends Controller
{
    public function __invoke(FoodNutritionRequest $request, FoodNutritionRecord $action): JsonResponse
    {
        $foodNutrition = $action->handle($request->validated());

        return response()->json([
            'message' => 'Food nutrition created successfully.',
            'data' => $foodNutrition,
        ], 201);
    }
}