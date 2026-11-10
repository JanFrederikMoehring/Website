<x-layout title="Gallery Overview">

        <form method="POST" action="{{ route('make.gallery') }}" class="w-xs m-3 p-3 border rounded">
            <div class="flex flex-col">
                <x-textinput label="New Gallery" type="text" name="Gallery"/>
                <x-button variant="primary" type="submit">Submit</x-button>
            </div>
        </form>

    <div class="m-3">
        @foreach (DB::table('galleries')
                ->where('user_id', App\Helper\Auth::getUser()->id)
                ->get() as $gallery)
            <a href="{{ route('gallery', ['galleryname' => $gallery->gallery_slug, 'id' => $gallery->id]) }}">
                <x-card title="{{ $gallery->gallery_name }}" image="none">

                </x-card>
            </a>
        @endforeach
    </div>

</x-layout>
