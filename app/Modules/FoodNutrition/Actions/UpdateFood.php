<?php

namespace App\Modules\FoodNutrition\Actions;

use App\Modules\FoodNutrition\Models\Food;

class UpdateFood
{
    public function handle(Food $food, array $validated): Food
    {
        $food->update($validated);

        return $food->refresh();
    }
}
