<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_news', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category', 100)->index();
            $table->string('author_name', 120)->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->string('tags')->nullable();
            $table->string('image_path')->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft')->index();
            $table->date('published_at')->nullable()->index();
            $table->unsignedBigInteger('views')->default(0);
            $table->foreignUuid('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_news');
    }
};
