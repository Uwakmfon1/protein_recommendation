<?php

namespace App\Modules\FoodNutrition\Actions;

use App\Modules\FoodNutrition\Models\MealItem;

class DeleteMealItem
{
    public function handle(MealItem $mealItem): void
    {
        $mealItem->delete();
    }
}
