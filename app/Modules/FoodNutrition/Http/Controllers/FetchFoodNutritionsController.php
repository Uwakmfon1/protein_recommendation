<?php

namespace App\Modules\FoodNutrition\Http\Controllers;

use App\Modules\FoodNutrition\Actions\FetchFoodNutritions;
use Illuminate\Http\JsonResponse;

class FetchFoodNutritionsController
{
    public function __invoke(FetchFoodNutritions $action): JsonResponse
    {
        return response()->json([
            'data' => $action->handle(),
        ]);
    }
}
