<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryOverviewController
{
    public function __invoke(Gallery $gallery)
    {
        return view('galleryoverview', [
            'galleries' => Gallery::all(),
        ]);
    }

}
