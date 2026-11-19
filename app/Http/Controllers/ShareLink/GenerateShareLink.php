<?php

declare(strict_types=1);

namespace App\Http\Controllers\ShareLink;

use App\Helper\Auth;
use App\Models\Gallery;
use App\Models\Photo;
use App\Models\ShareLink;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GenerateShareLink
{
    public function __invoke(Gallery $gallery, Photo $photo)
    {
        $shareLinkUuid = Str::uuid();

        $shareLink = new ShareLink();
        $shareLink->share_link_uuid = $shareLinkUuid;
        $shareLink->user_id = Auth::getUser()->id;

        if ($gallery->id !== null) {
            $shareLink->gallery_id = $gallery->id;
        }

        if ($photo->id !== null) {
            $shareLink->photo_id = $photo->id;
        }

        $shareLink->save();

        if ($gallery->id !== null) {
            DB::table('galleries')
                ->where('id', $gallery->id)
                ->update([
                    'share_link_uuid' => $shareLinkUuid,
                ]);
        }

        if ($photo->id !== null) {
            DB::table('photos')
                ->where('id', $photo->id)
                ->update([
                    'share_link_uuid' => $shareLinkUuid,
                ]);
        }

        $shareLinkUrl = 'http://localhost:8000/share-link/' . $shareLinkUuid;

        return back()->with([
            'shareLink' => $shareLinkUrl,
        ]);
    }
}
