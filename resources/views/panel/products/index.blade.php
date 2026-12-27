@extends('layout')
@section('content')
    <form class="filter" action="{{ route('panel.products.index') }}">
        <select name="category_id">
            <option value="">Todas las categorías</option>
            @foreach ($categories as $id => $name)
                <option value="{{ $id }}"
                    @selected($filters->categoryId === $id)>
                    {{ $name }}
                </option>
            @endforeach
        </select>
        <select name="status">
            <option value="">Todos los estados</option>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}"
                    @selected($filters->status?->value === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        <select name="is_available">
            <option value="">A la venta o retirados</option>
            <option value="1"
                @selected($filters->isAvailable === true)>
                A la venta
            </option>
            <option value="0"
                @selected($filters->isAvailable === false)>
                Retirados
            </option>
        </select>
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
