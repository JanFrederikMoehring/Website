<?php

declare(strict_types=1);

namespace App\Http\Controllers\ShareLink;

use App\Models\Photo;
use App\Models\ShareLink;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class ShareCoverOriginalController
{
    public function __invoke(ShareLink $shareLink, Photo $photo): Response
    {
        $photos = $this->getPhotos($shareLink);

        $found = false;

        foreach ($photos as $availablePhoto) {
            if ($photo->id === $availablePhoto->id) {
                $found = true;
                break;
            }
        }

        if ($found === false) {
            abort(403);
        }

        return Storage::disk('local')->response('Images/' . $photo->cover_name);
    }

    /**
     * @return array<int, Photo>
     */
    private function getPhotos(ShareLink $shareLink): array
    {
        $photos = [];

        if ($shareLink->photo_id !== null) {
            $photo = Photo::query()->where('id', '=', $shareLink->photo_id)->firstOrFail();

            $photos[] = $photo;
        }

        if ($shareLink->gallery_id !== null) {
            $galleryPhotos = Photo::query()->where('gallery_id', '=', $shareLink->gallery_id)->get();

            foreach ($galleryPhotos as $galleryPhoto) {
                $photos[] = $galleryPhoto;
            }
        }

        return $photos;
    }
}
