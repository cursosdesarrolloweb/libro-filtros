<?php

namespace App\Enums\Filters;

use App\Enums\Filters\Concerns\AppliesFilters;
use App\Filters\Filter;
use App\Filters\Shared\DateFromFilter;
use App\Filters\Shared\DateToFilter;
use App\Filters\Shared\StatusFilter;

enum OrderFilters: string
{
    use AppliesFilters;

    case Status = 'status';
    case From = 'from';
    case To = 'to';

    /** @return class-string<Filter> */
    public function filter(): string
    {
        return match ($this) {
            self::Status => StatusFilter::class,
            self::From => DateFromFilter::class,
            self::To => DateToFilter::class,
        };
    }
}
