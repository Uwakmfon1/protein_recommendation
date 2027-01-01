<?php

declare(strict_types=1);

namespace App\Modules\FoodNutrition\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FoodNutritionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'food_id' => ['required', 'integer', Rule::exists('foods', 'id'), Rule::unique('food_nutrition', 'food_id')],
            'calories' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'protein' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'carbs' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'fat' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
        ];
    }
}