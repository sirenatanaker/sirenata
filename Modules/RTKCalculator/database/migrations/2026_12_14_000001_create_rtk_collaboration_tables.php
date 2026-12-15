<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('project_rtk_data')) {
            Schema::table('project_rtk_data', function (Blueprint $table) {
                if (! Schema::hasColumn('project_rtk_data', 'computed_data')) {
                    $table->longText('computed_data')->nullable()->after('data');
                }
                if (! Schema::hasColumn('project_rtk_data', 'revision')) {
                    $table->unsignedBigInteger('revision')->default(1)->after('size_bytes');
                }
                if (! Schema::hasColumn('project_rtk_data', 'last_edited_at')) {
                    $table->timestamp('last_edited_at')->nullable()->after('updated_by');
                }
            });
        }

        Schema::dropIfExists('rtk_activity_logs');
        Schema::dropIfExists('rtk_comments');

        Schema::create('rtk_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('rtk_data_id')->nullable()->constrained('project_rtk_data')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('rtk_comments')->cascadeOnDelete();
            $table->string('indicator_id', 40)->default('general');
            $table->string('characteristic_id', 40)->nullable();
            $table->string('table_code', 32)->nullable();
            $table->string('row_label', 180)->nullable();
            $table->smallInteger('year')->nullable();
            $table->text('body');
            $table->string('status', 20)->default('open');
            $table->foreignUuid('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'status'], 'idx_rtk_comments_project_status');
            $table->index(['project_id', 'indicator_id', 'table_code'], 'idx_rtk_comments_anchor');
        });

        Schema::create('rtk_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('rtk_data_id')->nullable()->constrained('project_rtk_data')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('action', 50);
            $table->string('summary', 255);
            $table->json('meta')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['project_id', 'created_at'], 'idx_rtk_activity_project_time');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rtk_activity_logs');
        Schema::dropIfExists('rtk_comments');

        if (Schema::hasTable('project_rtk_data')) {
            Schema::table('project_rtk_data', function (Blueprint $table) {
                $cols = array_filter(['computed_data', 'revision', 'last_edited_at'], fn ($c) => Schema::hasColumn('project_rtk_data', $c));
                if (! empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
