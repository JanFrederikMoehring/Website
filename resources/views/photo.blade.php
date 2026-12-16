<x-layout title="{{ $photo->original_name }}">

    <div class="grid grid-cols-1 md:grid-cols-2 p-3 place-items-center">
        <div class="grid grid-cols-2">
            <div class="justify-items-end mx-3 font-bold">
                <p>Name:</p>
                <p>Format:</p>
                <p>Uploaded:</p>
                <p>File-size:</p>
            </div>
            <div class="justify-items-start font-serif">
                <p>{{ $photo->original_name }}</p>
                <p>{{ $photo->mime_type }}</p>
                <p>{{ $photo->created_at }}</p>
                <p>{{ $photo->file_size }}</p>
                <p class="mt-3">
                    <x-button type="link" variant="primary" href="{{ route('delete.photos', ['photo' => $photo->uuid_name]) }}">
                        Delete Photo
                    </x-button>
                </p>

                <p>
                    <a class="p-3" target="_blank" href="{{ session('shareLink') }}">{{ session('shareLink') }}</a>
                </p>
        </div>


        </div>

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
