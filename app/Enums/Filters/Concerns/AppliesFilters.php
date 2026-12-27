<?php

namespace App\Enums\Filters\Concerns;

use App\Filters\FilterValue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Pipeline;

trait AppliesFilters
{
    /** @param  array<string, mixed>  $values */
    public static function apply(
        Builder $query, array $values,
    ): Builder {
        $filters = array_map(function (self $case) use ($values) {
            $class = $case->filter();

            return new $class(
                new FilterValue($values[$case->value] ?? null),
            );
        }, self::cases());

        return Pipeline::send($query)
            ->through($filters)
            ->thenReturn();
    }
}
