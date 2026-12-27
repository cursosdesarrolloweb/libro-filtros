<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CatalogProductRequest extends FormRequest
{
    protected $redirectRoute = 'products.index';

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:255'],
            'min_price' => [
                'nullable', 'numeric', 'between:0,100000',
            ],
            'max_price' => [
                'nullable', 'numeric', 'between:0,100000',
            ],
            'available' => ['nullable', 'boolean'],
            'sort' => ['nullable', 'in:name,price'],
            'per_page' => ['nullable', 'integer', 'between:1,100'],
        ];
    }
}
