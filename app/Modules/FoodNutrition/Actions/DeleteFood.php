<?php

namespace App\Modules\FoodNutrition\Actions;

use App\Modules\FoodNutrition\Models\Food;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class DeleteFood
{
    public function handle(Food $food): void
    {
        if ($food->mealItems()->exists()) {
            throw new ConflictHttpException('Food cannot be deleted because it is used in meal records.');
        }

        $food->delete();
    }
}
