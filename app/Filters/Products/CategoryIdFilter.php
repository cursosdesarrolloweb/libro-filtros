<?php

namespace App\Filters\Products;

use App\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class CategoryIdFilter extends Filter
{
    protected function apply(Builder $query): void
    {
        $query->where('category_id', $this->filter->getStringValue());
    }
}
