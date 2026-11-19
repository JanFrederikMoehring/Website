<?php

declare(strict_types=1);

namespace App\Http\Controllers\ShareLink;

use App\Models\Gallery;
use App\Models\Photo;
use App\Models\ShareLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShareLinkController
{
    public function __invoke(ShareLink $shareLink)
    {
        if ($shareLink->photo_id !== null) {
            $photo = Photo::query()->where('id', $shareLink->photo_id)->firstOrFail();

            return view('sharedphoto', [
                'photo' => $photo,
                'shareLink' => $shareLink,
            ]);
        }

        if ($shareLink->gallery_id !== null) {
            $gallery = Gallery::query()->where('id', '=', $shareLink->gallery_id)->firstOrFail();

            $photos = $gallery->photos()->paginate(perPage: 10);


            return view('sharedgallery', [
                'gallery' => $gallery,
                'photos' => $photos,
                'shareLink' => $shareLink,
            ]);
        }

        abort(500);
    }
}
