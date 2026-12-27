<?php

namespace App\Filters\Products;

use App\Enums\OrderStatus;
use App\Filters\SorterFilter;
use Illuminate\Database\Eloquent\Builder;

class ProductSorterFilter extends SorterFilter
{
    protected array $columns = [
        'name', 'price', 'created_at', 'units_sold',
    ];

    protected string $default = 'name';

    protected function apply(Builder $query): void
    {
        $sort = $this->filter->getStringValue();

        if (ltrim($sort, '-') === 'units_sold') {
            $sold = fn (Builder $query) => $query->whereIn('status', [
                OrderStatus::Paid, OrderStatus::Shipped,
            ]);

            $query->withSum([
                'orderItems as units_sold' => fn ($query) => $query
                    ->whereHas('order', $sold),
            ], 'quantity');
        }

        parent::apply($query);
    }
}
