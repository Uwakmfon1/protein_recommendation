<?php

namespace App\Modules\FoodNutrition\Http\Controllers;

use App\Modules\FoodNutrition\Actions\FetchMealItems;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FetchMealItemController
{
    public function __invoke(Request $request, FetchMealItems $action): JsonResponse
    {
        return response()->json([
            'data' => $action->handle((int) $request->user()->id),
        ]);
    }
}