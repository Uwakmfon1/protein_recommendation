<?php

namespace App\Modules\FoodNutrition\Http\Controllers;

use App\Modules\FoodNutrition\Actions\FetchMeals;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FetchMealController
{
    public function __invoke(Request $request, FetchMeals $action): JsonResponse
    {
        return response()->json([
            'data' => $action->handle((int) $request->user()->id),
        ]);
    }
}
