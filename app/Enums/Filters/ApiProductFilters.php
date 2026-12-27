<?php

namespace App\Enums\Filters;

use App\Enums\Filters\Concerns\AppliesFilters;
use App\Filters\Filter;
use App\Filters\Products\AvailableFilter;
use App\Filters\Products\CategoryIdFilter;
use App\Filters\Products\SearchFilter;
use App\Filters\Shared\StatusFilter;

enum ApiProductFilters: string
{
    use AppliesFilters;

    case Search = 'q';
    case Category = 'category_id';
    case Status = 'status';
    case Available = 'is_available';

    /** @return class-string<Filter> */
    public function filter(): string
    {
        return match ($this) {
            self::Search => SearchFilter::class,
            self::Category => CategoryIdFilter::class,
            self::Status => StatusFilter::class,
            self::Available => AvailableFilter::class,
        };
    }
}
