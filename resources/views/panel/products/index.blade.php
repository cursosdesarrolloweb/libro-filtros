@extends('layout')
@section('content')
    <form class="filter" action="{{ route('panel.products.index') }}">
        <x-filter-select name="category_id" aria-label="Categoría"
            :options="$categories">
            <option value="">Todas las categorías</option>
        </x-filter-select>
        <x-filter-select name="status" aria-label="Estado"
            :options="$statuses">
            <option value="">Todos los estados</option>
        </x-filter-select>
        <x-filter-select name="is_available" aria-label="A la venta"
            :options="['1' => 'A la venta', '0' => 'Retirados']">
            <option value="">A la venta o retirados</option>
        </x-filter-select>
        <x-filter-input type="date" name="from"
            aria-label="Se publica desde" />
        <x-filter-input type="date" name="to"
            aria-label="Se publica hasta" />
        <button>Filtrar</button>
    </form>

    <p>Productos: {{ $products->total() }}</p>

    <table>
        <tr><th>Producto</th><th>Categoría</th><th>Precio</th><th>Se publica</th><th>Estado</th><th>A la venta</th></tr>
        @forelse ($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category?->name ?? 'Sin categoría' }}</td>
                <td><x-price :cents="$product->price" /></td>
                <td><x-date :value="$product->available_from" /></td>
                <td><x-status :status="$product->status" /></td>
                <td>{{ $product->is_available ? 'Sí' : 'No' }}</td>
            </tr>
        @empty
            <tr><td colspan="6">Ningún producto coincide con los filtros.</td></tr>
        @endforelse
    </table>

    {{ $products->links('pagination') }}
@endsection
