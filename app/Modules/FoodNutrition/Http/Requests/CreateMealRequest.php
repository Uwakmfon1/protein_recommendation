<?php

declare(strict_types=1);

namespace App\Modules\FoodNutrition\Http\Requests;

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
        ];
    }
}
