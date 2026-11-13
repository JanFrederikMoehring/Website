<x-layout title="Gallery Overview">

        <form method="POST" action="{{ route('make.gallery') }}" class="w-xs m-3 p-3 border rounded">
            <div class="flex flex-col">
                <x-textinput label="New Gallery" type="text" name="Gallery"/>
                <x-button variant="primary" type="submit">Submit</x-button>
            </div>
        </form>

    <div class="m-3">
        @foreach (\App\Models\Gallery::query()
                ->where('user_id', App\Helper\Auth::getUser()->id)
                ->get() as $gallery)
            <a href="{{ route('gallery', [$gallery]) }}">
                <x-card title="{{ $gallery->gallery_name }}" image="none">

                </x-card>
            </a>
        @endforeach
    </div>
</x-layout>
