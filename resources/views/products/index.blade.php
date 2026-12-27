@extends('layout')
@section('content')
    <form class="filter" action="{{ route('products.index') }}">
        <x-filter-input name="q" placeholder="Buscar"
            aria-label="Buscar" />
        <fieldset>
            <legend>Categorías</legend>
            @foreach ($categories as $slug => $name)
                <label>
                    <input type="checkbox" name="category[]"
                        value="{{ $slug }}"
                        @checked(in_array($slug, (array) old(
                            'category', request('category'),
                        )))>
                    {{ $name }}
                </label>
            @endforeach
        </fieldset>
        <x-filter-input name="min_price"
            placeholder="Precio mínimo" aria-label="Precio mínimo" />
        <x-filter-input name="max_price"
            placeholder="Precio máximo" aria-label="Precio máximo" />
        <x-filter-select name="available" aria-label="Disponibilidad"
            :options="['1' => 'Disponibles', '0' => 'No disponibles']">
            <option value="">Todos los productos</option>
        </x-filter-select>
        <x-filter-select name="sort" aria-label="Orden"
            :options="$sorts" />
        <x-filter-select name="per_page"
            aria-label="Productos por página"
            :options="['12' => '12 por página', '24' => '24 por página']" />
        <button>Filtrar</button>
    </form>

    <ul>
        <x-active-filter name="q">
            Texto: {{ request('q') }}
        </x-active-filter>
        @foreach ((array) request('category') as $slug)
            <li>
                {{ $categories[$slug] ?? $slug }}
                <a href="{{ request()->fullUrlWithQuery([
                    'category' => array_diff(
                        (array) request('category'), [$slug],
                    ),
                    'page' => null,
                ]) }}"
                    aria-label="Quitar {{ $categories[$slug] ?? $slug }}">
                    Quitar
                </a>
            </li>
        @endforeach
        <x-active-filter name="min_price">
            Desde {{ request('min_price') }} €
        </x-active-filter>
        <x-active-filter name="max_price">
            Hasta {{ request('max_price') }} €
        </x-active-filter>
        <x-active-filter name="available">
            {{ request('available')
                ? 'Disponibles' : 'No disponibles' }}
        </x-active-filter>
    </ul>

    <p>Productos: {{ $products->total() }}</p>

    <p>
        <a href="{{ route(
            'products.export', request()->except('page', 'per_page'),
        ) }}">Descargar en CSV</a>
    </p>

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
