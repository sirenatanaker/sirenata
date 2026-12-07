<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_gallery_videos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('video_path');
            $table->boolean('is_active')->default(true)->index();
            $table->foreignUuid('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('landing_gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('category', 100)->index();
            $table->string('category_slug', 120)->index();
            $table->string('image_path');
            $table->string('aspect', 40)->default('aspect-[4/3]');
            $table->enum('status', ['draft', 'published'])->default('published')->index();
            $table->date('taken_at')->nullable()->index();
            $table->unsignedBigInteger('likes')->default(0);
            $table->foreignUuid('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_gallery_items');
        Schema::dropIfExists('landing_gallery_videos');
    }
};
