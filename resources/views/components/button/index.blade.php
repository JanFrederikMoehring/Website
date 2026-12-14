@props(['variant' => 'primary', 'type' => 'button'])

@php
    if ($variant === 'primary') {
        $styling = 'border py-2 px-3 rounded-full font-semibold font-serif bg-white shadow-md w-full min-w-0';
        }

    if ($variant === 'secondary') {
        $styling = 'm-2 border py-2 px-3 rounded-full text-center font-semibold font-serif bg-white shadow-md w-full inline-flex items-center justify-center';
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
    <input class="{{ $styling }}" type="submit" value="{{ $slot }}" {{ $attributes }} />
@endif
