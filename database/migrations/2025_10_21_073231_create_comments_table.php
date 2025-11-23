<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Guest name
            $table->string('email'); // Guest email
            $table->text('comment');
            $table->string('ip_address', 45);
            $table->string('user_agent')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            
            // 🌸 Tambahan kolom untuk moderasi otomatis
            $table->boolean('is_approved')->default(false);
            
            $table->timestamps();

            $table->index('gallery_id');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('comments');
    }
};
