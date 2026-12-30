<?php

namespace App\Modules\FoodNutrition\Models;

// Meal — What did the user eat at a particular time?
// The Meal model represents a meal recorded by a user.

// For example:
// id	user_id	name	eaten_at
// 1	15	Breakfast	2026-12-06 08:00
// 2	15	Lunch	2026-12-06 13:00

// The Meal model tells you that a user ate breakfast or lunch at a particular time.

// It doesn't directly tell you which foods were eaten.

// That's where MealItem comes in.

use Illuminate\Database\Eloquent\Model;
use App\Modules\FoodNutrition\Models\MealItem;

class Meal extends Model
{
    protected $fillable = ['user_id','name','eaten_at','notes'];

    public function mealItems()
    {
        return $this->hasMany(MealItem::class);
    }

}
