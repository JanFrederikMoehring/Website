<x-layout title="Gallery Overview">

        <form method="POST" action="{{ route('make.gallery') }}" class="w-xs m-3 p-3 border rounded">
            <div class="flex flex-col">
                <x-textinput label="New Gallery" type="text" name="gallery"/>
                <x-button variant="primary" type="submit">Submit</x-button>
            </div>
        </form>

        <x-error name="gallery"/>

    <div class="m-3">
        @foreach ($galleries as $gallery)
            <a href="{{ route('gallery', [$gallery->gallery_slug]) }}">
                <x-card title="{{ $gallery->gallery_name}}">
                    <x-slot:image>
                        <div class="grid grid-cols-2 gap-1">
                            @foreach($photos->where('gallery_id', $gallery->id) as $key => $photo)
                                @if($key >= 4)
                                    @break
                                @endif
                                <img src="{{ route('original.photos', [$photo->cover_name]) }}" alt="" class="grid grid-cols-4">
                            @endforeach
                        </div>
                    </x-slot:image>
                    <x-button type="link" href="{{ route('gallery.cover', [$gallery->gallery_slug]) }}" >Change Cover</x-button>
                </x-card>
            </a>
        @endforeach
    </div>



</x-layout>
