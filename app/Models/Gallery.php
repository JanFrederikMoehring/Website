<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read int $id
 * @property string $gallery_name
 * @property string $gallery_slug
 * @property string $user_id
 * @property string $shared_link
 * @property string $share_link_uuid
 */
class Gallery extends Model
{
    protected $table = 'galleries';

    // public $timestamps = false;

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }
}
