<?php

namespace App\Http\Requests;

use App\Enums\ProductStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexProductRequest extends FormRequest
{
    protected $redirectRoute = 'panel.products.index';

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'category_id' => ['nullable', 'integer'],
            'status' => [
                'nullable', Rule::enum(ProductStatus::class),
            ],
            'is_available' => ['nullable', 'boolean'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => [
                'bail', 'nullable', 'date_format:Y-m-d',
                'after_or_equal:from',
            ],
        ];
    }
}
