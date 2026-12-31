<?php

namespace App\Modules\FoodNutrition\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMealItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'meal_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('meals', 'id')->where('user_id', $this->user()->id),
            ],
            'food_id' => ['sometimes', 'required', 'integer', Rule::exists('foods', 'id')],
            'quantity' => ['sometimes', 'required', 'numeric', 'gt:0'],
            'unit' => ['sometimes', 'required', 'string', 'max:50'],
        ];
    }
}
