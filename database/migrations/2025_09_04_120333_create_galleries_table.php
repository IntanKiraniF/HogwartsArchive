<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image_path');
            $table->string('image_alt')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('post_id')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->integer('position')->default(1);
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // Buat foreign key terpisah biar gak conflict
        Schema::table('galleries', function (Blueprint $table) {
            $table->foreign('category_id', 'gal_cat_fk_v2')->references('id')->on('categories')->onDelete('set null');
            $table->foreign('post_id', 'gal_post_fk_v2')->references('id')->on('posts')->onDelete('set null');
            $table->foreign('user_id', 'gal_user_fk_v2')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('galleries');
    }
};