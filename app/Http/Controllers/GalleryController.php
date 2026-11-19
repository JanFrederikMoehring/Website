<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryController
{
    public function __invoke(Gallery $gallery)
    {
        return view('gallery', [
            'gallery' => $gallery,
            'photos' => $gallery->photos()->paginate(perPage: 10),
        ]);
    }
}
