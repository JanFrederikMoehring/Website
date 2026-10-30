<x-layout title="Welcome">

    <form action="{{ route('image.uploaded') }}" method="POST" enctype="multipart/form-data">
        <x-image-upload name="image_uploads" />
    </form>


</x-layout>
