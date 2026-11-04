@props(['title', 'image'])

<div class="border rounded-md w-3xs my-2">
    <p class="flex justify-center font-serif font-semibold m-2">
        {{ $title }}
    </p>

    <div class="mx-3">
        <img class="mx-auto" src="{{ $image }}" alt="">

        <div class="flex justify-center text-center my-2">
            {{ $slot }}
        </div>
    </div>
</div>
