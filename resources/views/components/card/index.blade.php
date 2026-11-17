@props(['title', 'image'])

<div class="border rounded-md w-3xs my-2">
    <p class="flex justify-center font-serif font-semibold m-2">
        {{ html_entity_decode($title, ENT_QUOTES, 'UTF-8') }}
    </p>

    <div class="mx-3">
        <div class="mx-auto place-self-center" >
            {{ $image }}
        </div>

        <div class="flex justify-center text-center my-2">
            {{ $slot }}
        </div>
    </div>
</div>
