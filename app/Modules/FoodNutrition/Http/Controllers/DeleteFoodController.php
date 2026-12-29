<?php

namespace App\Modules\FoodNutrition\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\FoodNutrition\Actions\DeleteFood;
use App\Modules\FoodNutrition\Models\Food;
use Illuminate\Http\JsonResponse;

class DeleteFoodController extends Controller
{
    public function __invoke(Food $food, DeleteFood $action): JsonResponse
    {
        $action->handle($food);

        return response()->json([
            'message' => 'Food deleted successfully.',
        ]);
    }
}
