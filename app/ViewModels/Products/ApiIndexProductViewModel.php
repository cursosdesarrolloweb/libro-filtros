<?php

namespace App\ViewModels\Products;

use App\Enums\Filters\PanelProductFilters;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\ViewModels\ViewModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ApiIndexProductViewModel extends ViewModel
{
    /** @param  array<string, mixed>  $filters */
    public function __construct(
        private readonly array $filters,
    ) {}

    /** @return LengthAwarePaginator<int, ProductResource> */
    public function products(): LengthAwarePaginator
    {
        $products = PanelProductFilters::apply(
            Product::with('category'), $this->filters,
        )
            ->latest()
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return ProductResource::collection($products)->resource;
    }
}
