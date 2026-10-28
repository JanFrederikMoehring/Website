@props(['variant' => 'primary', 'type' => 'button', 'label' => 'no label set'])

@php
    if ($variant === 'primary') {
        $styling = 'bg-radial from-sky-200 to-blue-400 hover:bg-radial hover:from-sky-200 hover:from-30% hover:to-blue-400 py-3 px-5 rounded-full';
        }

    if ($variant === 'secondary') {
        $styling = 'bg-linear-to-r/hsl from-indigo-500 to-teal-400 py-3 px-5 rounded-sm outline-2';
    }

@endphp


@if ($type === 'button')
    <label for="{{ $label }}">{{ $label }}</label>
    <button id="{{ $label }}" class="{{ $styling }}">
        {{ $slot }}
    </button>
@endif

@if ($type === 'link')
    <label for="{{ $label }}">{{ $label }}</label>
    <a id="{{ $label }}" class="{{ $styling }}">
        {{ $slot }}
    </a>
@endif
