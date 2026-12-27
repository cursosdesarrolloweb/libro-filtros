<?php

namespace App\ViewModels\Products;

use App\Enums\ProductSort;
use App\Models\Category;
use App\Models\Product;
use App\ViewModels\ViewModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CatalogProductViewModel extends ViewModel
{
    /** @param  array<string, mixed>  $filters */
    public function __construct(
        private readonly array $filters,
    ) {}

    public function title(): string
    {
        return 'Catálogo';
    }

    /** @return LengthAwarePaginator<int, Product> */
    public function products(): LengthAwarePaginator
    {
        $filters = $this->filters;

        return Product::visible()->with('category')
            ->searchText($filters['q'] ?? null)
            ->inCategories($filters['category'] ?? [])
            ->minPrice($filters['min_price'] ?? null)
            ->maxPrice($filters['max_price'] ?? null)
            ->available($filters['available'] ?? null)
            ->sortedBy($filters['sort'] ?? ProductSort::Name->value)
            ->paginate($filters['per_page'] ?? 12)
            ->withQueryString();
    }

    /** @return array<string, string> */
    public function sorts(): array
    {
        return ProductSort::options();
    }

    /** @return array<string, string> */
    public function categories(): array
    {
        return Category::orderBy('name')->pluck('name', 'slug')->all();
    }
}
