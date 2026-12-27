<?php

namespace App\Filters\Products;

use App\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class AvailableFilter extends Filter
{
    protected function apply(Builder $query): void
    {
        $query->where(
            'is_available', $this->filter->getBooleanValue(),
        );
    }
}
