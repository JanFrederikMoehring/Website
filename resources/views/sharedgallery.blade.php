<x-layout title="{{ $gallery->gallery_name }}" header="no">

    <form action="{{ route('uploads', [$gallery->gallery_slug]) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <x-image-upload name="uploads" />

        <x-button type="submit" variant="secondary">
            Upload
        </x-button>

        <x-error name="uploads"/>
        <x-error name="photo"/>
    </form>

    <div class="grid grid-cols-4 gap-3 m-3">
        @foreach ($photos as $photo)
            <x-photo
                cover="{{ route('shared.original.covers', ['shareLink' => $shareLink, 'photo' => $photo->cover_name]) }}"
                image="{{ route('shared.original.photos', ['shareLink' => $shareLink, 'photo' => $photo->uuid_name]) }}">
            </x-photo>
        @endforeach
    </div>

    <div class="m-3">
        {{ $photos }}
    </div>
</x-layout>
