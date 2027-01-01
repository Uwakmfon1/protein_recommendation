<?php

namespace App\Modules\FoodNutrition\Actions;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB; 
use App\Modules\FoodNutrition\Models\Meal;
use App\Modules\FoodNutrition\Models\MealItem;

class CreateMeal
{
    public function handle(int $userId, array $validated)
    {
        return DB::transaction(function() use ($userId, $validated){
          $meal =  Meal::create([...Arr::except($validated, ['items']), 'user_id'=>$userId]);
              
          $meal->mealItems()->createMany($validated['items']);
           
            return $meal->load('mealItems.food');
        });
    }
}