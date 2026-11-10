@props(['variant' => 'primary', 'type' => 'button'])

@php
    if ($variant === 'primary') {
        $styling = 'm-2 border py-3 px-5 rounded-full';
        }

    if ($variant === 'secondary') {
        $styling = 'm-2 border py-2 px-3 rounded-full font-semibold font-serif bg-white';
    }

@endphp


@if ($type === 'button')
    <button class="{{ $styling }}" {{ $attributes }}>
        {{ $slot }}
    </button>
@endif

@if ($type === 'link')
    <a class="{{ $styling }}" {{ $attributes }}>
        {{ $slot }}
    </a>
@endif

@if($type === 'submit')
    <input class="{{ $styling }}" type="submit" value="{{ $slot }}" />
@endif
