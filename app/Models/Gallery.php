<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property-read int $id
 * @property string $gallery_name
 * @property string $gallery_slug
 * @property string $user_id
 */
class Gallery extends Model
{
    protected $table = 'galleries';

    #public $timestamps = false;
}
