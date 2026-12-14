<x-layout title="{{ $gallery->gallery_name }}">

    <div class="grid grid-cols-1 gap-2 w-1/4 min-w-75 sm:mx-2 mt-5 mx-auto">

        <form action="{{ route('uploads', [$gallery->gallery_slug]) }}" method="POST" enctype="multipart/form-data" class="flex items-center w-full min-w-0 box-border gap-2">
            @csrf

            <div class="flex-1 min-w-0">
                <x-image-upload name="uploads" />
            </div>

            <div class="shrink-0 min-w-0">
                <x-button type="submit" variant="primary">
                    Upload
                </x-button>
            </div>

            <x-error name="uploads"/>
            <x-error name="photo"/>
        </form>

        <div class="flex w-full">
            <x-button type="link" variant="primary" href="{{ route('generate.gallery.share.link', ['gallery' => $gallery]) }}">
                Generate ShareLink
            </x-button>
        </div>

        <div class="flex w-full">
            <x-button type="link" variant="primary" href="{{ route('delete.gallery', ['gallery' => $gallery]) }}">
                Delete Gallery
            </x-button>
        </div>

    </div>
    <a class="m-2" href="{{ session('shareLink') }}">{{ session('shareLink') }}</a>

    {{-- @php
    foreach ($photos as $photo) {
        echo $photo->cover_name;
    }
@endphp --}}

    <div class="grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 m-3">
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
