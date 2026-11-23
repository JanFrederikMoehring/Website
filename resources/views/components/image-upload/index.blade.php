@props(['name'])

<div class="">
    <input class="border py-2 px-3 w-full min-w-0 rounded-full box-border text-base bg-white shadow-md file:hidden" type="file" accept="image/png, image/jpeg" name="{{ $name }}" id="{{ $name }}" multiple>
</div>
