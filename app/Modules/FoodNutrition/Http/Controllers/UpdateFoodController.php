<?php

namespace App\Modules\FoodNutrition\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\FoodNutrition\Actions\UpdateFood;
use App\Modules\FoodNutrition\Http\Requests\UpdateFoodRequest;
use App\Modules\FoodNutrition\Models\Food;

class UpdateFoodController extends Controller
{
    public function __invoke(UpdateFoodRequest $request, Food $food, UpdateFood $action)
    {
        $updated = $action->handle($food, $request->validated());

        return response()->json([
            'message' => 'Food updated successfully.',
            'data' => $updated,
        ]);
    }
}
