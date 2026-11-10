<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property-read int $id
 * @property string $uuid_name
 * @property string $original_name
 * @property string $cover_name
 * @property string $mime_type
 * @property string $path
 * @property string $user_id
 * @property string $gallery_id
 */
class Photo extends Model
{
    protected $table = 'photos';

    #public $timestamps = false;
}
