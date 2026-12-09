<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('project_members')) {
            Schema::create('project_members', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
                $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('role', 20)->default('member')->comment('leader | member');
                $table->timestamps();

                $table->unique(['project_id', 'user_id'], 'uq_project_members_project_user');
                $table->index(['user_id', 'role'], 'idx_project_members_user_role');
            });
        }

        if (Schema::hasTable('project_rtk_data') && ! Schema::hasColumn('project_rtk_data', 'updated_by')) {
            Schema::table('project_rtk_data', function (Blueprint $table) {
                $table->foreignUuid('updated_by')
                    ->nullable()
                    ->after('size_bytes')
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }

        // Backfill data proyek yang sudah ada dari kolom team_leader & team_members (JSON) ke pivot project_members
        if (Schema::hasTable('projects') && Schema::hasTable('users')) {
            $existingUserIds = DB::table('users')->pluck('id')->flip();
            $now = now();

            DB::table('projects')
                ->select('id', 'team_leader', 'team_members')
                ->orderBy('id')
                ->chunk(100, function ($projects) use ($existingUserIds, $now) {
                    $rows = [];

                    foreach ($projects as $project) {
                        $leaderId = $project->team_leader ? (string) $project->team_leader : null;

                        if ($leaderId && isset($existingUserIds[$leaderId])) {
                            $rows[] = [
                                'project_id' => $project->id,
                                'user_id'    => $leaderId,
                                'role'       => 'leader',
                                'created_at' => $now,
                                'updated_at' => $now,
                            ];
                        }

                        $rawMembers = is_string($project->team_members)
                            ? json_decode($project->team_members, true)
                            : $project->team_members;

                        if (is_array($rawMembers)) {
                            $seen = [];
                            foreach ($rawMembers as $memberId) {
                                $memberId = (string) $memberId;
                                if (
                                    $memberId === ''
                                    || $memberId === $leaderId
                                    || isset($seen[$memberId])
                                    || ! isset($existingUserIds[$memberId])
                                ) {
                                    continue;
                                }

                                $seen[$memberId] = true;
                                $rows[] = [
                                    'project_id' => $project->id,
                                    'user_id'    => $memberId,
                                    'role'       => 'member',
                                    'created_at' => $now,
                                    'updated_at' => $now,
                                ];
                            }
                        }
                    }

                    if (! empty($rows)) {
                        DB::table('project_members')->upsert(
                            $rows,
                            ['project_id', 'user_id'],
                            ['role', 'updated_at']
                        );
                    }
                });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('project_rtk_data') && Schema::hasColumn('project_rtk_data', 'updated_by')) {
            Schema::table('project_rtk_data', function (Blueprint $table) {
                $table->dropConstrainedForeignId('updated_by');
            });
        }

        Schema::dropIfExists('project_members');
    }
};
