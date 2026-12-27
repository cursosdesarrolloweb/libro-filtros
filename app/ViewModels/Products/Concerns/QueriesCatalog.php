<?php

namespace App\ViewModels\Products\Concerns;

use App\Enums\Filters\CatalogFilters;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

trait QueriesCatalog
{
    /**
     * @param  array<string, mixed>  $filters
     * @return Builder<Product>
     */
    private function catalog(array $filters): Builder
    {
        return CatalogFilters::apply(
            Product::visible()->with('category'), $filters,
        );
    }
}
