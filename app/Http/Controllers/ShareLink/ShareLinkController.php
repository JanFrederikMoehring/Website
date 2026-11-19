<?php

namespace App\Http\Controllers\ShareLink;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ShareLinkController
{
    public function __invoke(Request $request, string $shareLink, Gallery $gallery) {

        $photos =
            DB::table('photos')
                ->where('share_link_uuid', $shareLink)
                ->first();


        if ($photos !== null) {
            return view('sharedphoto', [
                'photo' => $photos,
                'shareLink' => $shareLink,
            ]);
        }

        $gallery = Gallery::where('share_link_uuid', $shareLink)->first();

        if ($gallery !== null) {
            return view('sharedgallery', [
                'gallery' => $gallery,
                'photos' => $gallery->photos()->paginate(perPage: 2),
                'shareLink' => $shareLink,
            ]);
        }

        abort(404);

    }
}
