<?php

namespace App\Modules\FoodNutrition\Actions;

use App\Modules\FoodNutrition\Models\FoodNutrition;

class DeleteFoodNutrition
{
    public function handle(FoodNutrition $foodNutrition): void
    {
        $foodNutrition->delete();
    }
}
