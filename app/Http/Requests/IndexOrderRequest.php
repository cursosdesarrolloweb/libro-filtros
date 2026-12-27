<?php

namespace App\Http\Requests;

use App\Enums\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexOrderRequest extends FormRequest
{
    protected $redirectRoute = 'orders.index';

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'status' => [
                'nullable', Rule::enum(OrderStatus::class),
            ],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => [
                'bail', 'nullable', 'date_format:Y-m-d',
                'after_or_equal:from',
            ],
        ];
    }
}
