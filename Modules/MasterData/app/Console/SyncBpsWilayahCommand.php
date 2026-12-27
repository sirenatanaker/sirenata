<?php

namespace Modules\MasterData\Console;

use Illuminate\Console\Command;
use Modules\MasterData\Services\BpsWilayahSyncService;
use Throwable;

class SyncBpsWilayahCommand extends Command
{
    protected $signature = 'wilayah:sync-bps';

    protected $description = 'Sinkronisasi data provinsi dan kabupaten/kota dari WebAPI resmi BPS ke database lokal';

    public function handle(BpsWilayahSyncService $syncService): int
    {
        $this->info('Mengambil data wilayah dari WebAPI BPS...');

        try {
            $result = $syncService->sync();

            $this->info(sprintf(
                'Sinkronisasi selesai: %d provinsi dan %d kabupaten/kota tersimpan pada %s.',
                $result['provinces_count'],
                $result['regencies_count'],
                $result['synced_at']->format('d M Y H:i:s')
            ));

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }
    }
}
