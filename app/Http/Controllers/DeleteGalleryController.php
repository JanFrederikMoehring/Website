<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class DeleteGalleryController
{
    public function __invoke(Gallery $gallery): RedirectResponse
    {
        foreach ($gallery->photos as $photo) {
            if (Storage::delete('Images/' . $photo->uuid_name) === false) {
                abort(500);
            }
            if (Storage::delete('Images/' . $photo->cover_name) === false) {
                abort(500);
            }
            if ($photo->delete() === false) {
                abort(500);
            }
        }

        if ($gallery->delete() === false) {
            abort(500);
        }

        return to_route('gallery.overview');
    }
}
