<?php

namespace App\Modules\FoodNutrition\Models;

// Food — What is the food?
// The Food model represents the actual food item in your application's catalogue.

// For example:
// id	name
// 1	Rice
// 2	Beans
// 3	Egg

// Think of this as your food catalogue.

// A food record identifies a food. It doesn't necessarily contain all its nutritional information or indicate that someone has eaten it.  

use Illuminate\Database\Eloquent\Model;
use App\Modules\FoodNutrition\Models\FoodNutrition;
use App\Modules\FoodNutrition\Models\MealItem;
class Food extends Model
{
    protected $table = 'foods';
    protected $guarded = [];
    protected $primaryKey = 'id';

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function nutrition()
    {
        return $this->hasOne(FoodNutrition::class);
    }

    public function mealItems()
    {
        return $this->hasMany(MealItem::class);
    }
}
