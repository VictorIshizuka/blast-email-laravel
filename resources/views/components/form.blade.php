@props([
    'post' => null,
    'delete' => null,
    'update' => null,
    'flat' => false,
])

@php
    $method = ($post or $delete or $update) ? 'POST' : 'GET';
@endphp

<form {{ $attributes->class(['flex flex-col gap-4' => !$flat]) }} method="{{ $method }}">
    @if ($method != 'GET')
        @csrf
    @endif

    @if ($delete)
        @method('DELETE')
    @endif

    @if ($update)
        @method('UPDATE')
    @endif

    {{ $slot }}
</form>
