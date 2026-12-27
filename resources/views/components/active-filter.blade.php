@props(['name'])

@if (request()->filled($name))
    <li>
        {{ $slot }}
        <a href="{{ request()->fullUrlWithoutQuery([
            $name, 'page',
        ]) }}" aria-label="Quitar {{ $slot }}">Quitar</a>
    </li>
@endif
