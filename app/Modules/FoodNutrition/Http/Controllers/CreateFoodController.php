<?php
namespace App\Modules\FoodNutrition\Http\Controllers;

use Illuminate\Http\Request;
use App\Modules\FoodNutrition\Actions\CreateFood;
use App\Modules\FoodNutrition\Http\Requests\CreateFoodRequest;

class CreateFoodController
{

    public function __invoke(CreateFoodRequest $request, CreateFood $action)
    {
        $validated = $request->validated();
        $created = $action->handle($validated);

        return response()->json([
            'message' => 'Food created successfully.',
            'data' => $created,
        ], 201);
    }
}
