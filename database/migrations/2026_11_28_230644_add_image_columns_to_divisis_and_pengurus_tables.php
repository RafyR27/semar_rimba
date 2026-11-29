<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('divisis', function (Blueprint $table) {
            $table->string('image_url')->nullable()->after('deskripsi');
            $table->string('image_public_id')->nullable()->after('image_url');
        });

        Schema::table('pengurus', function (Blueprint $table) {
            $table->string('image_url')->nullable()->after('angkatan');
            $table->string('image_public_id')->nullable()->after('image_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('divisis', function (Blueprint $table) {
            $table->dropColumn(['image_url', 'image_public_id']);
        });

        Schema::table('pengurus', function (Blueprint $table) {
            $table->dropColumn(['image_url', 'image_public_id']);
        });
    }
};
