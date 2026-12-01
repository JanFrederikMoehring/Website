<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property-read int $id
 * @property string $share_link_uuid
 * @property int $user_id
 * @property ?int $gallery_id
 * @property ?int $photo_id
 */
class ShareLink extends Model
{
    protected $table = 'share_links';
}
