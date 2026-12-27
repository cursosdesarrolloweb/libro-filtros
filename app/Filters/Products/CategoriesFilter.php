<?php

namespace App\Filters\Products;

use App\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class CategoriesFilter extends Filter
{
    protected function apply(Builder $query): void
    {
        $slugs = $this->filter->getArrayValue();

        $query->whereHas('category', fn (Builder $query) => $query
            ->whereIn('slug', $slugs));
    }
}
