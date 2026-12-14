<?php

declare(strict_types=1);

namespace App\Http\Controllers\ShareLink;

use App\Helper\Auth;
use App\Models\Gallery;
use App\Models\Photo;
use App\Models\ShareLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GenerateShareLink
{
    public function __invoke(Gallery $gallery, Photo $photo): RedirectResponse
    {
        $shareLinkUuid = 'No Share-Link-Uuid exists';

        if ($gallery->exists) {
            $existingShareLinkUuid = DB::table('share_links')
                ->where('gallery_id', $gallery->id)
                ->value('share_link_uuid');

            if ($existingShareLinkUuid === null) {
                $shareLinkUuid = Str::uuid()->toString();
                $shareLink = new ShareLink();
                $shareLink->share_link_uuid = $shareLinkUuid;
                $shareLink->user_id = Auth::getUser()->id;
                $shareLink->gallery_id = $gallery->id;
                $shareLink->save();
            } else {
                $shareLinkUuid = $existingShareLinkUuid;
            }
        }

        if ($photo->exists) {
            $existingShareLinkUuid = DB::table('share_links')
                ->where('photo_id', $photo->id)
                ->value('share_link_uuid');

            if ($existingShareLinkUuid === null) {
                $shareLinkUuid = Str::uuid()->toString();
                $shareLink = new ShareLink();
                $shareLink->share_link_uuid = $shareLinkUuid;
                $shareLink->user_id = Auth::getUser()->id;
                $shareLink->photo_id = $photo->id;
                $shareLink->save();
            } else {
                $shareLinkUuid = $existingShareLinkUuid;
            }
        }

        if (!is_string($shareLinkUuid)) {
            abort(500);
        }

        $shareLinkUrl = request()->getSchemeAndHttpHost() . '/share-link/' . $shareLinkUuid;

        return back()->with([
            'shareLink' => $shareLinkUrl,
        ]);
    }
}
