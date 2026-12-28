<?php

namespace App\Modules\FoodNutrition\Actions;

use App\Modules\FoodNutrition\Models\Food;


class CreateFood
{
    public function handle(array $validated): Food
    {

        $created = Food::create($validated);
        return $created;
    }
}
