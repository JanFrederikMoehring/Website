@props(['label', 'type' => 'text', 'name'])

<div class="flex my-2 w-full gap-2">
    <label for="{{ $label }}" class="flex-none">{{ $label }}</label>
    <input type="{{ $type }}" id="{{ $label }}" name="{{ $name }}" class="border rounded flex-1 min-w-0 w-[154px]" {{ $attributes }}>
</div>
