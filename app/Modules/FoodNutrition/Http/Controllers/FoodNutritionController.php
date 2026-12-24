<?php

namespace App\Modules\FoodNutrition\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\FoodNutrition\Http\Requests\FoodRecordUserRequest;
use App\Modules\FoodNutrition\Models\Meal;
use Illuminate\Http\JsonResponse;

class FoodNutritionController extends Controller
{

    public function foodRecords(FoodRecordUserRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $meals = Meal::where('user_id', $request->user()->id)
            ->whereDate('eaten_at', $validated['date'])
            ->with('mealItems.food')
            ->get();

        return response()->json([
            'date'  => $validated['date'],
            'meals' => $meals,
        ]);
    }


}
