<?php

namespace App\Modules\FoodNutrition\Http\Controllers;

use App\Modules\FoodNutrition\Actions\DeleteMeal;
use App\Modules\FoodNutrition\Models\Meal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeleteMealController
{
    public function __invoke(Request $request, Meal $meal, DeleteMeal $action): JsonResponse
    {
        abort_if((int) $meal->user_id !== (int) $request->user()->id, 404);

        $action->handle($meal);

        return response()->json([
            'message' => 'Meal deleted successfully.',
        ]);
    }
}
