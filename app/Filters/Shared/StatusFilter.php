<?php

namespace App\Filters\Shared;

use App\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class StatusFilter extends Filter
{
    protected function apply(Builder $query): void
    {
        $query->where('status', $this->filter->getStringValue());
    }
}
