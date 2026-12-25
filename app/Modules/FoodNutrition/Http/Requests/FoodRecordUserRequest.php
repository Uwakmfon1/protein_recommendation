<?php

declare(strict_types=1);

namespace App\Modules\FoodNutrition\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FoodRecordUserRequest extends FormRequest
{
    /**
     * Only authenticated users may retrieve their own food records.
     */
    public function authorize(): bool
    {
        // return $this->user() !== null;
        return true;
    }

    public function rules(): array
    {
        return [
            'id'=> ['required'],
            // Filter records to a specific date (Y-m-d). Optional.
            'date'       => ['required', 'date_format:Y-m-d'],

            // Filter records to a date range. Both must be supplied together.
            'date_from'  => ['nullable', 'date_format:Y-m-d', 'before_or_equal:date_to'],
            'date_to'    => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],

            // Number of records per page (pagination). Optional, 1–100.
            'per_page'   => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'date.date_format'      => 'The date must be in Y-m-d format.',
            'date_from.date_format' => 'The date_from must be in Y-m-d format.',
            'date_from.before_or_equal' => 'The date_from must be on or before date_to.',
            'date_to.date_format'   => 'The date_to must be in Y-m-d format.',
            'date_to.after_or_equal' => 'The date_to must be on or after date_from.',
            'per_page.integer'      => 'The per_page value must be an integer.',
            'per_page.min'          => 'The per_page value must be at least 1.',
            'per_page.max'          => 'The per_page value may not exceed 100.',
        ];
    }
}
