<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->string('gallery_id');
            $table->string('uuid_name');
            $table->string('original_name');
            $table->string('cover_name');
            $table->string('mime_type');
            $table->string('file_size');
            $table->string('path');
            $table->string('share_link_uuid')->nullable();

            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users');
        });
    }
};
