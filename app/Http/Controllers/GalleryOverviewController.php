<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Photo;

class GalleryOverviewController
{
    public function __invoke(Gallery $gallery, Photo $photo)
    {
        return view('galleryoverview', [
            'galleries' => Gallery::all(),
            'photos' => Photo::all(),
        ]);
    }

}
