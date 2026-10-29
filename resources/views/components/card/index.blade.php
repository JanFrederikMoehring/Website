@props(['title', 'image'])

<div class="border rounded-md w-3xs my-2">
    <p class="flex justify-center font-serif font-semibold m-2">
        {{ $title }}
    </p>
    <img class="mx-auto w-7/8" src="{{ $image }}" alt="">
    <div class="flex justify-center m-2">
        {{ $slot }}
    </div>
</div>
