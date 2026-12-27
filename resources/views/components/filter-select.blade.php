@props(['name', 'options'])

@php
    $selected = old($name, request($name));
@endphp

<select name="{{ $name }}" {{ $attributes }}>
    {{ $slot }}
    @foreach ($options as $value => $text)
        <option value="{{ $value }}"
            @selected((string) $value === $selected)>
            {{ $text }}
        </option>
    @endforeach
</select>
