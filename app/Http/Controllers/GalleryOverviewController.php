<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Helper\Auth;
use App\Models\Gallery;
use App\Models\Photo;
use Illuminate\Contracts\View\View;

class GalleryOverviewController
{
    public function __invoke(Gallery $gallery, Photo $photo): View
    {
        return view('galleryoverview', [
            'galleries' => Gallery::where('user_id', Auth::getUser()->id)->get(),
            'photos' => Photo::where('user_id', Auth::getUser()->id)->get(),
        ]);
    }
}
