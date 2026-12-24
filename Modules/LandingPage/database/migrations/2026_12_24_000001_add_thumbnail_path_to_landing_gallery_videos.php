<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('landing_gallery_videos') && ! Schema::hasColumn('landing_gallery_videos', 'thumbnail_path')) {
            Schema::table('landing_gallery_videos', function (Blueprint $table) {
                $table->string('thumbnail_path')->nullable()->after('video_path');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('landing_gallery_videos') && Schema::hasColumn('landing_gallery_videos', 'thumbnail_path')) {
            Schema::table('landing_gallery_videos', function (Blueprint $table) {
                $table->dropColumn('thumbnail_path');
            });
        }
    }
};
