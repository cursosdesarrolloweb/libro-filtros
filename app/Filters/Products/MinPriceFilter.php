<?php

namespace App\Filters\Products;

use App\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class MinPriceFilter extends Filter
{
    protected function apply(Builder $query): void
    {
        $query->where(
            'price', '>=', $this->filter->getCentsValue(),
        );
    }
}
