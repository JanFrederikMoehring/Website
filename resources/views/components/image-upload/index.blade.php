@props(['name'])

<div class="m-3">
    <input class="border py-2 px-3 rounded" type="file" accept="image/png, image/jpeg" name="{{ $name }}" id="{{ $name }}" multiple>
</div>
