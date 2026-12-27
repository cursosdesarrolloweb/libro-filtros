@extends('layout')
@section('content')
    <form class="filter" action="{{ route('products.index') }}">
        <input name="q" placeholder="Buscar" aria-label="Buscar">
        <fieldset>
            <legend>Categorías</legend>
            @foreach ($categories as $slug => $name)
                <label>
                    <input type="checkbox" name="category[]"
                        value="{{ $slug }}">
                    {{ $name }}
                </label>
            @endforeach
        </fieldset>
        <input name="min_price" placeholder="Precio mínimo" aria-label="Precio mínimo">
        <input name="max_price" placeholder="Precio máximo" aria-label="Precio máximo">
        <select name="available" aria-label="Disponibilidad">
            <option value="">Todos los productos</option>
            <option value="1">Disponibles</option>
            <option value="0">No disponibles</option>
        </select>
        <select name="sort" aria-label="Orden">
            @foreach ($sorts as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
        <select name="per_page" aria-label="Productos por página">
            <option value="12">12 por página</option>
            <option value="24">24 por página</option>
        </select>
        <button>Filtrar</button>
    </form>

    <p>Productos: {{ $products->total() }}</p>

    <table>
        <tr><th>Producto</th><th>Categoría</th><th>Precio</th><th>Disponible</th></tr>
        @forelse ($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category?->name ?? 'Sin categoría' }}</td>
                <td><x-price :cents="$product->price" /></td>
                <td>{{ $product->is_available ? 'Sí' : 'No' }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Ningún producto coincide con los filtros.</td></tr>
        @endforelse
    </table>

    {{ $products->links('pagination') }}
@endsection
