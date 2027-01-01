<?php

declare(strict_types=1);

namespace App\Modules\FoodNutrition\Http\Requests;

use App\Enums\FoodUnit;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class CreateMealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'eaten_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
            "items"=>["required","array","min:1"],
            'items.*.food_id' => ['required', 'integer','distinct', 'exists:foods,id'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit' => ['required', Rule::enum(FoodUnit::class),],
        ];
    }
}
