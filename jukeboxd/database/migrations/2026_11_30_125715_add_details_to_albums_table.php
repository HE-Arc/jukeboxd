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
        Schema::table('albums', function (Blueprint $table) {
            $table->string('album_type')->nullable();
            $table->unsignedInteger('total_tracks')->nullable();
            $table->string('label')->nullable();
            $table->unsignedTinyInteger('popularity')->nullable();
            $table->string('spotify_url')->nullable();
            $table->text('copyrights')->nullable();
            $table->json('tracks')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('albums', 'album_type')) {
            Schema::table('albums', function (Blueprint $table) {
                $table->dropColumn([
                    'album_type',
                    'total_tracks',
                    'label',
                    'popularity',
                    'spotify_url',
                    'copyrights',
                    'tracks',
                ]);
            });
        }
    }
};
