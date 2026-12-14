<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\GalleryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property-read int $id
 * @property ?int $user_id
 * @property int $gallery_id
 * @property string $uuid_name
 * @property string $original_name
 * @property string $cover_name
 * @property string $mime_type
 * @property string $file_size
 * @property string $path
 */
class Photo extends Model
{
    /** @use HasFactory<GalleryFactory> */
    use HasFactory;

    protected $table = 'photos';

    // public $timestamps = false;
}
