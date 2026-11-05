<x-layout title="Welcome">

    <form action="{{ route('uploads') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <x-image-upload name="uploads" />

        <x-button type="submit" variant="secondary">
            Upload
        </x-button>

        <x-error name="uploads"/>
        <x-error name="photo"/>
    </form>
</x-layout>
