<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property-read int $id
 * @property string $user_id
 * @property string $gallery_id
 * @property string $uuid_name
 * @property string $original_name
 * @property string $cover_name
 * @property string $mime_type
 * @property string $file_size
 * @property string $path
 * @property string $share_link_uuid
 */
class Photo extends Model
{
    protected $table = 'photos';

    // public $timestamps = false;
}
