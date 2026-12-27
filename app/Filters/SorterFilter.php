<?php

namespace App\Filters;

use Closure;
use Illuminate\Database\Eloquent\Builder;

abstract class SorterFilter extends Filter
{
    /** @var list<string> */
    protected array $columns = [];

    protected string $default = '';

    public function handle(Builder $query, Closure $next): Builder
    {
        $this->apply($query);

        return $next($query);
    }

    protected function apply(Builder $query): void
    {
        $sort = $this->filter->isEmpty()
            ? $this->default
            : $this->filter->getStringValue();
        $column = ltrim($sort, '-');
        $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';

        if (in_array($column, $this->columns, true)) {
            $query->orderBy($column, $direction);
        }

        $query->orderBy('id');
    }
}
