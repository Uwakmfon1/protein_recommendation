<?php

namespace App\Modules\FoodNutrition\Actions;

use App\Modules\FoodNutrition\Models\FoodNutrition;

class UpdateFoodNutrition
{
    public function handle(FoodNutrition $foodNutrition, array $validated): FoodNutrition
    {
        $foodNutrition->update($validated);

        return $foodNutrition->refresh()->load('food');
    }
}
