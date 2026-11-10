<x-layout title="photos">

    <form method="POST" action="{{ route('make.gallery') }}">
        <x-textinput label="Gallery Name" type="text" name="Gallery"/>
        <x-button variant="secondary" type="submit">Submit</x-button>
    </form>

    @foreach (DB::table('galleries')
                ->where('user_id', App\Helper\Auth::getUser()->id)
                ->get() as $gallery)
    <a href="{{ route('gallery', ['galleryname' => $gallery->gallery_slug, 'id' => $gallery->id]) }}">
        <x-card title="{{ $gallery->gallery_name }}" image="none">

        </x-card>
    </a>
    @endforeach

    <div class="grid grid-cols-4 gap-3 m-3">
        @foreach (DB::table('photos')
                    ->where('user_id', App\Helper\Auth::getUser()->id)
                    ->paginate(5) as $photo)
            <x-photo
                cover="{{ route('photos', ['filename' => $photo->cover_name]) }}"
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
