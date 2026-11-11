@php
    $photoName = DB::table('photos')
    ->where('uuid_name', basename(request()->url()))
    ->value('original_name');
@endphp


<x-layout title="{{ $photoName }}">

    <div class="fixed inset-0 grid grid-cols-2 h-screen w-screen">
        <div>
            <p class="self-center place-self-end">Hallo</p>
        </div>
        <img class="self-center place-self-start max-h-[90vh] max-w-[44vw] outline-2 outline-offset-4 rounded" src="{{ route('original.photos', ['filename' => basename(request()->url())])  }}">
    </div>

</x-layout>
