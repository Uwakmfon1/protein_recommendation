<?php

namespace App\Modules\FoodNutrition\Actions;

use App\Modules\FoodNutrition\Models\Meal;
use Illuminate\Database\Eloquent\Collection;

class FetchMeals
{
    public function handle(int $userId): Collection
    {
        return Meal::where('user_id', $userId)
            ->with('mealItems.food')
            ->latest('eaten_at')
            ->get();
    }
}
