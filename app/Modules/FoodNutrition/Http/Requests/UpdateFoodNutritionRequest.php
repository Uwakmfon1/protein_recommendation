<?php

declare(strict_types=1);

namespace App\Modules\FoodNutrition\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFoodNutritionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $foodNutrition = $this->route('foodNutrition');

        return [
            'food_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('foods', 'id'),
                Rule::unique('food_nutrition', 'food_id')->ignore($foodNutrition),
            ],
            'calories' => ['sometimes', 'required', 'numeric', 'decimal:0,2', 'min:0'],
            'protein' => ['sometimes', 'required', 'numeric', 'decimal:0,2', 'min:0'],
            'carbs' => ['sometimes', 'required', 'numeric', 'decimal:0,2', 'min:0'],
            'fat' => ['sometimes', 'required', 'numeric', 'decimal:0,2', 'min:0'],
        ];
    }
}
