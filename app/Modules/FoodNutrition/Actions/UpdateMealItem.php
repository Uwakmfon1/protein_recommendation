<?php

namespace App\Modules\FoodNutrition\Actions;

use App\Modules\FoodNutrition\Models\MealItem;

class UpdateMealItem
{
    public function handle(MealItem $mealItem, array $validated): MealItem
    {
        $mealItem->update($validated);

        return $mealItem->refresh()->load('food');
    }
}
