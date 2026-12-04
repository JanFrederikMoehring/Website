<?php

declare(strict_types=1);

namespace App\Models;

use App\Helper\Auth;
use Database\Factories\GalleryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * @property-read int $id
 * @property string $gallery_name
 * @property string $gallery_slug
 * @property int $user_id
 * @property string $shared_link
 * @property Collection<int, Photo> $photos
 */
class Gallery extends Model
{
    /** @use HasFactory<GalleryFactory> */
    use HasFactory;

    protected $table = 'galleries';

    // public $timestamps = false;

    /**
     * @return HasMany<Photo, $this>
     */
    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }

    public function resolveRouteBinding($value, $field = null)
    {
        return Gallery::query()->where('gallery_slug', $value)->where('user_id', Auth::getUser()->id)->firstOrFail();
    }
}
