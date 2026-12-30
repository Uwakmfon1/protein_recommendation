<?php

namespace App\Modules\FoodNutrition\Actions;

use App\Modules\FoodNutrition\Models\Meal;

class UpdateMeal
{
    public function handle(Meal $meal, array $validated): Meal
    {
        $meal->update($validated);

        return $meal->refresh()->load('mealItems.food');
    }
}
