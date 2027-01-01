<?php

namespace App\Modules\FoodNutrition\Models;


// FoodNutrition — What nutrients does the food contain?
// The FoodNutrition model stores the nutritional composition of a food.

// For example:
// food_id	Calories (100g)	Protein (100g)	Carbs (100g)	Fat (100g)
// 1 (Rice)	130	2.7g	28g	0.3g
// 2 (Beans)	127	8.7g	22.8g	0.5g
// 3 (Egg)	155	13g	1.1g	11g

/**
 * Nutritional composition per 100g of food.
 *
 * Measurement units:
 * - calories: kcal
 * - protein: grams (g)
 * - carbohydrates: grams (g)
 * - fat: grams (g)
 */

// The relationship is:
// - Rice is a food.
// - Rice has nutritional information.
// - Beans are a food.
// - Beans have nutritional information.


use Illuminate\Database\Eloquent\Model;
use App\Modules\FoodNutrition\Models\Food;

class FoodNutrition extends Model
{
    protected $table = 'food_nutrition';
    protected $fillable = [
        'food_id',
        'calories',
        'protein',
        'carbs',
        'fat'
    ];

    protected $casts = [
        'calories' => 'decimal:2',
        'protein' => 'decimal:2',
        'carbs' => 'decimal:2',
        'fat' => 'decimal:2',
    ];

    public function food()
    {
        return $this->belongsTo(Food::class);
    }
}
