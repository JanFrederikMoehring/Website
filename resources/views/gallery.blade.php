<x-layout title="photos">

    <div class="grid grid-cols-3">
        @foreach (DB::table('photos')->where('user_id', App\Helper\Auth::getUser()->id)->get() as $photo)
            <x-photo image="{{ route('photos', ['filename' => $photo->uuid_name]) }}"></x-photo>
        @endforeach
    </div>

</x-layout>
