<?php

namespace App\Http\Requests;

use App\Enums\ProductSort;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CatalogProductRequest extends FormRequest
{
    protected $redirectRoute = 'products.index';

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'array', 'max:10'],
            'category.*' => ['string', 'max:255'],
            'min_price' => [
                'nullable', 'numeric', 'decimal:0,2',
                'between:0,100000',
            ],
            'max_price' => [
                'nullable', 'numeric', 'decimal:0,2',
                'between:0,100000',
                Rule::when(
                    $this->filled('min_price'), 'gte:min_price',
                ),
            ],
            'available' => ['nullable', 'boolean'],
            'sort' => ['nullable', Rule::enum(ProductSort::class)],
            'per_page' => ['nullable', 'integer', 'between:1,100'],
        ];
    }

    protected function prepareForValidation(): void
    {
        foreach (['min_price', 'max_price'] as $field) {
            $price = $this->input($field);

            if (is_string($price)) {
                $this->merge([
                    $field => str_replace(',', '.', $price),
                ]);
            }
        }

        $category = $this->input('category');

        if (is_string($category)) {
            $this->merge(['category' => [$category]]);
        }
    }
}
