<?php 
namespace App\Modules\FoodNutrition\Actions;

use App\Modules\FoodNutrition\Models\FoodNutrition;

class FoodNutritionRecord
{
    public function handle(array $validated): FoodNutrition
    {
        return FoodNutrition::create($validated)->load('food');
    }
}