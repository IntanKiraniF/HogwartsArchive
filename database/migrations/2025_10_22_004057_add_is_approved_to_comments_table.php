<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
{
    Schema::table('comments', function (Blueprint $table) {
        if (!Schema::hasColumn('comments', 'is_approved')) {
            $table->boolean('is_approved')
                ->default(false)
                ->after('comment');
        }
    });
}

    public function down()
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropColumn('is_approved');
        });
    }
};
