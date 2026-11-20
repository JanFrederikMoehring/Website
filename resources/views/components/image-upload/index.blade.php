@props(['name'])

<div class="m-3">
    <input class="m-2 border py-2 px-3 rounded-full text-base rounded-full bg-white shadow-md file:hidden" type="file" accept="image/png, image/jpeg" name="{{ $name }}" id="{{ $name }}" multiple>
</div>
