<?php

namespace App\Modules\FoodNutrition\Actions;

use App\Modules\FoodNutrition\Models\MealItem;
use Illuminate\Database\Eloquent\Collection;

class FetchMealItems
{
    public function handle(int $userId): Collection
    {
        return MealItem::whereHas('meal', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->with('food')
            ->latest()
            ->get();
    }
}
