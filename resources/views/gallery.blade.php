@php
    $galleryName = DB::table('galleries')
    ->where('id', basename(request()->url()))
    ->value('gallery_name');
@endphp

<x-layout title="{{ $galleryName }}">

    <form action="{{ route('uploads') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <x-image-upload name="uploads" />

        <x-button type="submit" variant="secondary">
            Upload
        </x-button>

        <x-error name="uploads"/>
        <x-error name="photo"/>
    </form>

    <div class="grid grid-cols-4 gap-3 m-3">
        @foreach (DB::table('photos')
                    ->where('user_id', App\Helper\Auth::getUser()->id)
                    ->where('gallery_id', basename(request()->url()))
                    ->paginate(5) as $photo)
            <x-photo
                cover="{{ route('original.photos', ['filename' => $photo->cover_name]) }}"
                image="{{ route('photos', ['filename' => $photo->uuid_name]) }}">
            </x-photo>
        @endforeach
    </div>

    <div class="m-3">
        {{ (DB::table('photos')
        ->where('user_id', App\Helper\Auth::getUser()->id)
        ->paginate(5)
        ->links()) }}
    </div>
</x-layout>
