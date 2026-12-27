<?php

namespace App\ViewModels\Products;

use App\Models\Product;
use App\ViewModels\Products\Concerns\QueriesCatalog;
use App\ViewModels\ViewModel;
use Illuminate\Support\LazyCollection;

class ExportProductViewModel extends ViewModel
{
    use QueriesCatalog;

    /** @param  array<string, mixed>  $filters */
    public function __construct(
        private readonly array $filters,
    ) {}

    /** @return list<string> */
    public function headings(): array
    {
        return ['Producto', 'Categoría', 'Precio', 'Disponible'];
    }

    /** @return LazyCollection<int, list<string|null>> */
    public function rows(): LazyCollection
    {
        return $this->catalog($this->filters)->lazy()
            ->map(fn (Product $product) => [
                $product->name,
                $product->category?->name,
                number_format($product->price / 100, 2, ',', ''),
                $product->is_available ? 'Sí' : 'No',
            ]);
    }
}
