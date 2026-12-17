<x-layout title="{{ $photo->original_name }}">

    <div class="grid grid-cols-1 md:grid-cols-2 p-3 place-items-center">
        <div>
            <div class="grid grid-cols-2">
                <p class="justify-self-end mx-3 font-bold">Name:</p>
                <p class="justify-self-start font-serif">{{ $photo->original_name }}</p>
                <p class="justify-self-end mx-3 font-bold">Format:</p>
                <p class="justify-self-start font-serif">{{ $photo->mime_type }}</p>
                <p class="justify-self-end mx-3 font-bold">Uploaded:</p>
                <p class="justify-self-start font-serif">{{ $photo->created_at }}</p>
                <p class="justify-self-end mx-3 font-bold">File-size:</p>
                <p class="justify-self-start font-serif">{{ $photo->file_size }}</p>
            </div>
            <p class="p-3 justify-self-center">
                <x-button type="link" variant="primary" href="{{ route('delete.photos', ['photo' => $photo->uuid_name]) }}">
                    Delete Photo
                </x-button>
            </p>
        </div>



        {{-- <p>
            <a class="p-3" target="_blank" href="{{ session('shareLink') }}">{{ session('shareLink') }}</a>
        </p> --}}

        <div>
            <p class="pb-3">
                @if($photo->mime_type === 'image/heic')
                    HEIC images may not be shown in your browser
                @endif
            </p>
            <img class="max-h-[87vh] max-w-[80vw] md:max-w-[44vw] outline-2 outline-offset-4 rounded justify-self-center" src="{{ route('original.photos', ['photo' => $photo->uuid_name]) }}" alt="{{ $photo->original_name }}">
        </div>


        </div>

</x-layout>
