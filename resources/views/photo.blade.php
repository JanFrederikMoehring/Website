<x-layout title="{{ $photo->original_name }}">

    <div class="fixed grid grid-cols-4 h-screen w-screen m-3">
        <div class="justify-items-end mx-3">
            <p>Name:</p>
            <p>Format:</p>
            <p>Uploaded:</p>
            <p>File-size:</p>
        </div>
        <div>
            <p>{{ $photo->original_name }}</p>
            <p>{{ $photo->mime_type }}</p>
            <p>{{ $photo->created_at }}</p>
            <p>{{ $photo->file_size }}</p>
            <p>
                <x-button type="link" variant="secondary" href="{{ route('generate.photo.share.link', ['photo' => $photo->uuid_name]) }}">
                    Generate ShareLink
                </x-button>
            </p>
            <p>
                <a class="m-3" target="_blank" href="{{ session('shareLink') }}">{{ session('shareLink') }}</a>
            </p>

        </div>
        <img class="max-h-[87vh] max-w-[44vw] outline-2 outline-offset-4 rounded col-span-2 col-start-3" src="{{ route('original.photos', ['photo' => $photo->uuid_name])  }}">
    </div>

</x-layout>
