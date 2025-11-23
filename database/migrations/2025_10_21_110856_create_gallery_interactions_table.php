<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Tabel untuk likes
        Schema::create('gallery_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_id')->constrained()->onDelete('cascade');
            $table->string('user_identifier'); // IP atau session ID untuk guest
            $table->string('user_name')->nullable(); // Nama user guest
            $table->timestamps();
            
            $table->unique(['gallery_id', 'user_identifier']);
        });

        // Tabel untuk comments
        Schema::create('gallery_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_id')->constrained()->onDelete('cascade');
            $table->string('user_name');
            $table->string('user_email')->nullable();
            $table->text('comment');
            $table->string('user_identifier'); // IP atau session ID
            $table->boolean('is_approved')->default(true);
            $table->timestamps();
        });

        // Tabel untuk shares (tracking)
        Schema::create('gallery_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_id')->constrained()->onDelete('cascade');
            $table->string('platform'); // facebook, twitter, whatsapp, etc
            $table->string('user_identifier')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('gallery_shares');
        Schema::dropIfExists('gallery_comments');
        Schema::dropIfExists('gallery_likes');
    }
};