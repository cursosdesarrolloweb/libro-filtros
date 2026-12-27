<?php

namespace App\Filters;

use Closure;
use Illuminate\Database\Eloquent\Builder;

abstract class Filter
{
    public function __construct(
        protected readonly FilterValue $filter,
    ) {}

    public function handle(Builder $query, Closure $next): Builder
    {
        if (! $this->filter->isEmpty()) {
            $this->apply($query);
        }

        return $next($query);
    }

    abstract protected function apply(Builder $query): void;
}
