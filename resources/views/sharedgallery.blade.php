<x-layout title="{{ $gallery->gallery_name }}" header="no">

    <form action="{{ route('shared.uploads', ['shareLink' => $shareLink->share_link_uuid]) }}" method="POST" enctype="multipart/form-data" class="flex items-center min-w-0 w-1/4 mx-2 my-4 box-border gap-2">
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

    <div class="grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 m-3">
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
