<?php

namespace App\Filters\Shared;

use App\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class DateToFilter extends Filter
{
    protected string $column = 'created_at';

    protected function apply(Builder $query): void
    {
        $date = $this->filter->getDateValue()->endOfDay();

        $query->where(
            $this->column, '<=',
            $date->setTimezone(config('app.timezone')),
        );
    }
}
