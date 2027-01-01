<?php

namespace App\Modules\FoodNutrition\Actions;

use App\Modules\FoodNutrition\Models\FoodNutrition;
use Illuminate\Database\Eloquent\Collection;

class FetchFoodNutritions
{
    public function handle(): Collection
    {
        return FoodNutrition::with('food')->latest()->get();
    }
}
