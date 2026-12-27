<?php

namespace App\Enums\Filters;

use App\Enums\Filters\Concerns\AppliesFilters;
use App\Filters\Filter;
use App\Filters\Products\AvailableFilter;
use App\Filters\Products\CategoriesFilter;
use App\Filters\Products\MaxPriceFilter;
use App\Filters\Products\MinPriceFilter;
use App\Filters\Products\ProductSorterFilter;
use App\Filters\Products\SearchFilter;

enum CatalogFilters: string
{
    use AppliesFilters;

    case Search = 'q';
    case Category = 'category';
    case MinPrice = 'min_price';
    case MaxPrice = 'max_price';
    case Available = 'available';
    case Sort = 'sort';

    /** @return class-string<Filter> */
    public function filter(): string
    {
        return match ($this) {
            self::Search => SearchFilter::class,
            self::Category => CategoriesFilter::class,
            self::MinPrice => MinPriceFilter::class,
            self::MaxPrice => MaxPriceFilter::class,
            self::Available => AvailableFilter::class,
            self::Sort => ProductSorterFilter::class,
        };
    }
}
