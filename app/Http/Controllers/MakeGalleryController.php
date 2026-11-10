<?php

namespace App\Http\Controllers;

use App\Helper\Auth;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class MakeGalleryController
{
    public function __invoke(Request $request): \Illuminate\Http\RedirectResponse
    {
        $galleryName = $request->Gallery;

        $userID = Auth::getUser()->id;

        $gallery = new Gallery();

        $gallery->gallery_name = $galleryName;
        $gallery->user_id = $userID;

        $gallery->save();

        return redirect()->back();

    }
}
