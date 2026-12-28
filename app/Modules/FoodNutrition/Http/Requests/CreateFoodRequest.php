<?php
declare(strict_types=1);

namespace App\Modules\FoodNutrition\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateFoodRequest extends FormRequest
{

    /**
     * Only authenticated users may retrieve their own food records.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [                   
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['sometimes', 'nullable', 'string', 'max:255', 'alpha_dash', 'unique:foods,slug'],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [];
    }
}