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
            Storage::delete('Images/' . $photo->uuid_name);
            Storage::delete('Images/' . $photo->cover_name);
            $photo->delete();
        }

        $gallery->delete();

        return to_route('gallery.overview');
    }
}
