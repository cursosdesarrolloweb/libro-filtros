<?php

namespace App\ViewModels\Products;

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
            ->when(
                $filters['q'] ?? null,
                fn ($query, $text) => $query
                    ->where('name', 'like', "%{$text}%"),
            )
            ->when(
                $filters['category'] ?? null,
                fn ($query, $slug) => $query
                    ->whereRelation('category', 'slug', '=', $slug),
            )
            ->when(
                $filters['min_price'] ?? null,
                fn ($query, $price) => $query
                    ->where('price', '>=', (int) ($price * 100)),
            )
            ->when(
                $filters['max_price'] ?? null,
                fn ($query, $price) => $query
                    ->where('price', '<=', (int) ($price * 100)),
            )
            ->when(
                $filters['available'] ?? null,
                fn ($query, $available) => $query
                    ->where('is_available', $available),
            )
            ->orderBy($filters['sort'] ?? 'name')
            ->paginate($filters['per_page'] ?? 12);
    }

    /** @return array<string, string> */
    public function categories(): array
    {
        return Category::orderBy('name')->pluck('name', 'slug')->all();
    }
}
