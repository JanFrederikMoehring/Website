<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DeleteGalleryController
{
    public function __invoke(Gallery $gallery)
    {

        foreach ($gallery->photos as $photo) {
            Storage::delete('Images/' . $photo->uuid_name);
            Storage::delete('Images/' . $photo->cover_name);
            $photo->delete();
        }

        $gallery->delete();

        return back();
    }
}
