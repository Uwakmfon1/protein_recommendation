<?php

namespace App\Modules\FoodNutrition\Actions;

use App\Modules\FoodNutrition\Models\Meal;

class DeleteMeal
{
    public function handle(Meal $meal): void
    {
        $meal->delete();
    }
}
