<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sso_client_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('client_id', 100)->unique();
            $table->string('app_url')->nullable();
            $table->text('description')->nullable();
            $table->json('available_roles')->nullable();
            $table->boolean('auto_approve')->default(true);
            $table->string('created_by', 36)->nullable()->index();
            $table->timestamps();
        });

        Schema::create('sso_user_client_roles', function (Blueprint $table) {
            $table->id();
            $table->string('user_id', 36)->index();
            $table->string('client_id', 100)->index();
            $table->json('roles');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['user_id', 'client_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sso_user_client_roles');
        Schema::dropIfExists('sso_client_profiles');
    }
};
