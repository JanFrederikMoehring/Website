<x-layout title="{{ $gallery->gallery_name }}">

    <div class="grid grid-cols-1 gap-2 w-1/4">

        <form action="{{ route('uploads', [$gallery->gallery_slug]) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-2">
            @csrf

            <x-image-upload name="uploads" />

            <x-button type="submit" variant="secondary">
                Upload
            </x-button>

            <x-error name="uploads"/>
            <x-error name="photo"/>
        </form>

        <div>
            <x-button type="link" variant="secondary" href="{{ route('generate.gallery.share.link', ['gallery' => $gallery]) }}">
                Generate ShareLink
            </x-button>
        </div>

    </div>
    <a class="m-3" href="{{ session('shareLink') }}">{{ session('shareLink') }}</a>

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
