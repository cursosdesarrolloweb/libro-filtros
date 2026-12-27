<?php

namespace App\Enums\Filters;

use App\Enums\Filters\Concerns\AppliesFilters;
use App\Filters\Filter;
use App\Filters\Products\AvailableFilter;
use App\Filters\Products\AvailableFromFilter;
use App\Filters\Products\AvailableToFilter;
use App\Filters\Products\CategoryIdFilter;
use App\Filters\Shared\StatusFilter;

enum PanelProductFilters: string
{
    use AppliesFilters;

    case Category = 'category_id';
    case Status = 'status';
    case Available = 'is_available';
    case From = 'from';
    case To = 'to';

    /** @return class-string<Filter> */
    public function filter(): string
    {
        return match ($this) {
            self::Category => CategoryIdFilter::class,
            self::Status => StatusFilter::class,
            self::Available => AvailableFilter::class,
            self::From => AvailableFromFilter::class,
            self::To => AvailableToFilter::class,
        };
    }
}
