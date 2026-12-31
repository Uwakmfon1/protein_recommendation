<?php

namespace App\Modules\FoodNutrition\Actions;

use App\Modules\FoodNutrition\Models\MealItem;

class CreateMealItem
{
    public function handle(array $validated): MealItem
    {
        return MealItem::create($validated)->load('food');
    }
}
