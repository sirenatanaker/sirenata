<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('provinces')) {
            Schema::create('provinces', function (Blueprint $table) {
                $table->string('code', 2)->primary();
                $table->string('bps_code', 4)->unique();
                $table->string('name', 150)->index();
                $table->string('bps_url', 255)->nullable();
                $table->timestamp('synced_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('regencies')) {
            Schema::create('regencies', function (Blueprint $table) {
                $table->string('code', 5)->primary();
                $table->string('province_code', 2)->index();
                $table->string('bps_code', 4)->unique();
                $table->string('name', 150)->index();
                $table->string('bps_url', 255)->nullable();
                $table->timestamp('synced_at')->nullable();
                $table->timestamps();

                $table->foreign('province_code')
                    ->references('code')
                    ->on('provinces')
                    ->cascadeOnUpdate()
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('regencies');
        Schema::dropIfExists('provinces');
    }
};
