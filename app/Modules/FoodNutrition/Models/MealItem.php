<?php

namespace App\Modules\FoodNutrition\Models;

// MealItem — Which foods and quantities were in the meal?
// The MealItem model connects a meal to the actual foods the user consumed.

// Suppose the user records lunch as:
// meal_id	food_id	quantity
// 2	1 (Rice)	200g
// 2	2 (Beans)	150g
// 2	3 (Egg)	100g

// Each row represents one food item included in that meal.

// This allows one meal to contain multiple foods, and the same food to appear in many different meals.

use Illuminate\Database\Eloquent\Model;

class MealItem extends Model
{
    protected $fillable = [
        'meal_id',
        'food_id',
        'quantity',
        'unit',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
    ];

    public function meal()
    {
        return $this->belongsTo(Meal::class);
    }

    public function food()
    {
        return $this->belongsTo(Food::class);
    }
}
