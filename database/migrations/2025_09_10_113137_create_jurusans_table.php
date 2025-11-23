<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('jurusans', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama jurusan
            $table->foreignId('category_id')
                ->constrained('categories')
                ->onDelete('cascade'); // Relasi ke tabel categories
            $table->text('description');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::table('jurusans', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
