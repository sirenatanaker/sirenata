<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bimtek_events', function (Blueprint $table) {
            if (!Schema::hasColumn('bimtek_events', 'wave_number')) {
                $table->unsignedSmallInteger('wave_number')->nullable()->after('batch_code');
            }
            if (!Schema::hasColumn('bimtek_events', 'wave_year')) {
                $table->unsignedSmallInteger('wave_year')->nullable()->after('wave_number');
            }
        });

        // Backfill wave_number & wave_year untuk data eksisting
        $romanToInt = [
            'I' => 1, 'II' => 2, 'III' => 3, 'IV' => 4, 'V' => 5,
            'VI' => 6, 'VII' => 7, 'VIII' => 8, 'IX' => 9, 'X' => 10,
        ];

        $events = DB::table('bimtek_events')->select('id', 'batch_name', 'batch_code', 'start_date', 'wave_number', 'wave_year')->get();
        foreach ($events as $ev) {
            $rawName = trim((string) ($ev->batch_name ?? ''));
            $rawCode = trim((string) ($ev->batch_code ?? ''));

            $waveNumber = $ev->wave_number;
            if (is_null($waveNumber)) {
                if (preg_match('/\b(?:Gelombang|Batch|Angkatan)\s+([0-9]+|[IVX]+)\b/i', $rawName, $m)) {
                    $tok = strtoupper($m[1]);
                    $waveNumber = is_numeric($tok) ? (int) $tok : ($romanToInt[$tok] ?? 1);
                } elseif (preg_match('/(?:[-_](?:B|A|G)([0-9]+)|[-_](I{1,3}|IV|VI{0,3}|IX|X))$/i', $rawCode, $m)) {
                    $tok = strtoupper(!empty($m[1]) ? $m[1] : $m[2]);
                    $waveNumber = is_numeric($tok) ? (int) $tok : ($romanToInt[$tok] ?? 1);
                } else {
                    $waveNumber = 1;
                }
            }

            $waveYear = $ev->wave_year;
            if (is_null($waveYear)) {
                if (preg_match('/\b(20\d{2})\b/', $rawName, $m)) {
                    $waveYear = (int) $m[1];
                } elseif (!empty($ev->start_date)) {
                    $waveYear = (int) date('Y', strtotime($ev->start_date));
                } else {
                    $waveYear = (int) date('Y');
                }
            }

            DB::table('bimtek_events')
                ->where('id', $ev->id)
                ->update([
                    'wave_number' => $waveNumber,
                    'wave_year'   => $waveYear,
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('bimtek_events', function (Blueprint $table) {
            if (Schema::hasColumn('bimtek_events', 'wave_year')) {
                $table->dropColumn('wave_year');
            }
            if (Schema::hasColumn('bimtek_events', 'wave_number')) {
                $table->dropColumn('wave_number');
            }
        });
    }
};
