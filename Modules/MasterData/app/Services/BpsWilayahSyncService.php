<?php

namespace Modules\MasterData\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Modules\MasterData\Models\Province;
use Modules\MasterData\Models\Regency;
use RuntimeException;

class BpsWilayahSyncService
{
    /**
     * Tarik daftar provinsi & kabupaten/kota dari WebAPI BPS lalu simpan (upsert) ke database lokal.
     *
     * @return array{provinces_count: int, regencies_count: int, synced_at: \Illuminate\Support\Carbon}
     */
    public function sync(?string $apiKeyOverride = null): array
    {
        $apiKey = trim((string) ($apiKeyOverride ?? config('services.bps.api_key')));
        if ($apiKey === '') {
            throw new RuntimeException(
                'BPS_API_KEY belum diatur. Tambahkan BPS_API_KEY di file .env lalu jalankan sinkronisasi ulang.'
            );
        }

        $baseUrl = rtrim((string) config('services.bps.base_url', 'https://webapi.bps.go.id/v1/api'), '/');
        $timeout = max(5, (int) config('services.bps.timeout', 30));

        $domains = $this->fetchAllDomains($baseUrl, $apiKey, $timeout);

        if ($domains === []) {
            throw new RuntimeException('Data wilayah dari WebAPI BPS kosong. Periksa kembali API Key Anda.');
        }

        $now = now();
        $provinces = [];
        $regencies = [];

        foreach ($domains as $item) {
            $domainId = trim((string) ($item['domain_id'] ?? ''));
            $domainName = trim((string) ($item['domain_name'] ?? ''));
            $domainUrl = trim((string) ($item['domain_url'] ?? ''));

            if (!preg_match('/^\d{4}$/', $domainId) || $domainName === '' || $domainId === '0000') {
                continue;
            }

            $provPrefix = substr($domainId, 0, 2);
            $kabSuffix = substr($domainId, 2, 2);

            if ($kabSuffix === '00') {
                $provinces[$provPrefix] = [
                    'code'       => $provPrefix,
                    'bps_code'   => $domainId,
                    'name'       => $domainName,
                    'bps_url'    => $domainUrl !== '' ? $domainUrl : null,
                    'synced_at'  => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            } else {
                $regencyCode = $provPrefix . '.' . $kabSuffix;
                $regencies[$regencyCode] = [
                    'code'          => $regencyCode,
                    'province_code' => $provPrefix,
                    'bps_code'      => $domainId,
                    'name'          => $domainName,
                    'bps_url'       => $domainUrl !== '' ? $domainUrl : null,
                    'synced_at'     => $now,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ];
            }
        }

        if ($provinces === []) {
            throw new RuntimeException('Tidak ada data provinsi yang valid dari respons WebAPI BPS.');
        }

        // Pastikan setiap kab/kota memiliki referensi provinsi yang valid
        $regencies = array_values(array_filter(
            $regencies,
            static fn (array $row): bool => isset($provinces[$row['province_code']])
        ));
        $provincesList = array_values($provinces);

        DB::transaction(function () use ($provincesList, $regencies): void {
            foreach (array_chunk($provincesList, 200) as $chunk) {
                Province::upsert(
                    $chunk,
                    ['code'],
                    ['bps_code', 'name', 'bps_url', 'synced_at', 'updated_at']
                );
            }

            foreach (array_chunk($regencies, 200) as $chunk) {
                Regency::upsert(
                    $chunk,
                    ['code'],
                    ['province_code', 'bps_code', 'name', 'bps_url', 'synced_at', 'updated_at']
                );
            }
        });

        return [
            'provinces_count' => count($provincesList),
            'regencies_count' => count($regencies),
            'synced_at'       => $now,
        ];
    }

    /**
     * Ambil seluruh daftar domain (provinsi + kab/kota) dari WebAPI BPS, mendukung paginasi jika lebih dari 1 halaman.
     *
     * @return array<int, array<string, mixed>>
     */
    private function fetchAllDomains(string $baseUrl, string $apiKey, int $timeout): array
    {
        $allItems = [];
        $page = 1;
        $totalPages = 1;

        do {
            $url = $page === 1
                ? "{$baseUrl}/domain/type/all/key/{$apiKey}/"
                : "{$baseUrl}/domain/type/all/page/{$page}/key/{$apiKey}/";

            $response = Http::acceptJson()
                ->timeout($timeout)
                ->retry(2, 500)
                ->get($url);

            if (!$response->successful()) {
                throw new RuntimeException(
                    "Gagal menghubungi WebAPI BPS (HTTP {$response->status()}). Pastikan BPS_API_KEY valid dan server BPS dapat diakses."
                );
            }

            $payload = $response->json();
            if (!is_array($payload) || ($payload['status'] ?? null) !== 'OK') {
                $msg = is_array($payload) ? (string) ($payload['message'] ?? 'Respons tidak valid') : 'Respons bukan JSON';
                throw new RuntimeException("WebAPI BPS menolak permintaan: {$msg}");
            }

            $data = $payload['data'] ?? null;
            if (!is_array($data) || !isset($data[1]) || !is_array($data[1])) {
                break;
            }

            $meta = is_array($data[0] ?? null) ? $data[0] : [];
            $totalPages = max(1, (int) ($meta['pages'] ?? 1));

            foreach ($data[1] as $item) {
                if (is_array($item)) {
                    $allItems[] = $item;
                }
            }

            $page++;
        } while ($page <= $totalPages);

        return $allItems;
    }
}
