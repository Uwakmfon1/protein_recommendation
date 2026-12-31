<?php
namespace App\Modules\FoodNutrition\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class CreateMealItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'meal_id' => [
                'required',
                'integer',
                Rule::exists('meals', 'id')->where('user_id', $this->user()->id),
            ],
            'food_id' => ['required', 'integer', Rule::exists('foods', 'id')],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'unit' => ['required', 'string', 'max:50'],
        ];
    }
}