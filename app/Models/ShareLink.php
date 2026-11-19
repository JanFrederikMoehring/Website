<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property-read int $id
 * @property string $share_link_uuid
 * @property string $user_id
 * @property ?string $gallery_id
 * @property ?string $photo_id
 */
class ShareLink extends Model
{
    protected $table = 'share_links';
}
