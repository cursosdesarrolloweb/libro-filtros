<?php

namespace App\ViewModels\Products;

use App\Enums\Filters\PanelProductFilters;
use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use App\ViewModels\ViewModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class IndexProductViewModel extends ViewModel
{
    /** @param  array<string, mixed>  $filters */
    public function __construct(
        private readonly array $filters,
    ) {}

    public function title(): string
    {
        return 'Productos del panel';
    }

    /** @return LengthAwarePaginator<int, Product> */
    public function products(): LengthAwarePaginator
    {
        return PanelProductFilters::apply(
            Product::with('category'), $this->filters,
        )
            ->latest()
            ->latest('id')
            ->paginate(10)
            ->withQueryString();
    }

    /** @return array<int, string> */
    public function categories(): array
    {
        return Category::options();
    }

    /** @return array<string, string> */
    public function statuses(): array
    {
        return ProductStatus::options();
    }
}
