<?php

declare(strict_types=1);

namespace App\Http\Controllers\ShareLink;

use App\Helper\Auth;
use App\Models\Gallery;
use App\Models\Photo;
use App\Models\ShareLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class GenerateShareLink
{
    public function __invoke(Gallery $gallery, Photo $photo): RedirectResponse
    {
        $shareLinkUuid = Str::uuid()->toString();

        $shareLink = new ShareLink();
        $shareLink->share_link_uuid = $shareLinkUuid;
        $shareLink->user_id = Auth::getUser()->id;

        if ($gallery->exists) {
            $shareLink->gallery_id = $gallery->id;
        }

        if ($photo->exists) {
            $shareLink->photo_id = $photo->id;
        }

        $shareLink->save();

        $shareLinkUrl = request()->getSchemeAndHttpHost() . '/share-link/' . $shareLinkUuid;

        return back()->with([
            'shareLink' => $shareLinkUrl,
        ]);
    }
}
