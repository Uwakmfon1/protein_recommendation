<?php

namespace App\Modules\FoodNutrition\Http\Controllers;

use App\Modules\FoodNutrition\Actions\UpdateMeal;
use App\Modules\FoodNutrition\Http\Requests\UpdateMealRequest;
use App\Modules\FoodNutrition\Models\Meal;
use Illuminate\Http\JsonResponse;

class UpdateMealController
{
    public function __invoke(UpdateMealRequest $request, Meal $meal, UpdateMeal $action): JsonResponse
    {
        abort_if((int) $meal->user_id !== (int) $request->user()->id, 404);

        $updated = $action->handle($meal, $request->validated());

        return response()->json([
            'message' => 'Meal updated successfully.',
            'data' => $updated,
        ]);
    }
}
