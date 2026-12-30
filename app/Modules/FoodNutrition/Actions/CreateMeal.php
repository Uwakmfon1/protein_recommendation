<?php

namespace App\Modules\FoodNutrition\Actions;

use App\Modules\FoodNutrition\Models\Meal;

class CreateMeal
{
    public function handle(int $userId, array $validated): Meal
    {
        return Meal::create([
            ...$validated,
            'user_id' => $userId,
        ]);
    }
}
