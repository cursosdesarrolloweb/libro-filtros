@props(['name'])

@php
    $value = old($name, request($name));
@endphp

<input name="{{ $name }}" {{ $attributes }}
    value="{{ is_string($value) ? $value : '' }}">
