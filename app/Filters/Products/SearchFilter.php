<?php

namespace App\Filters\Products;

use App\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class SearchFilter extends Filter
{
    protected function apply(Builder $query): void
    {
        $like = '%'.preg_replace(
            '/[!%_]/', '!$0', $this->filter->getStringValue(),
        ).'%';

        $query->where(fn (Builder $query) => $query
            ->whereRaw("name like ? escape '!'", [$like])
            ->orWhereRaw("description like ? escape '!'", [$like]));
    }
}
