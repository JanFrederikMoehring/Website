<x-layout title="{{ $gallery->gallery_name }}">

    <form action="{{ route('uploads', [$gallery->gallery_slug]) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <x-image-upload name="uploads" />

        <x-button type="submit" variant="secondary">
            Upload
        </x-button>

        <x-error name="uploads"/>
        <x-error name="photo"/>
    </form>

    <x-button type="link" variant="secondary" href="{{ route('generate.gallery.share.link', ['gallery' => $gallery]) }}">
        Generate ShareLink
    </x-button>

    <div class="grid grid-cols-4 gap-3 m-3">
        @foreach ($photos as $photo)
            <x-photo
                cover="{{ route('original.photos', ['photo' => $photo->cover_name]) }}"
                image="{{ route('photos', ['photo' => $photo->uuid_name]) }}">
            </x-photo>
        @endforeach
    </div>

    <div class="m-3">
        {{ $photos }}
    </div>
</x-layout>
