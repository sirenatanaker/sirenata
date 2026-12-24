<?php

namespace Modules\SSO\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\SSO\Models\SsoClient;
use Modules\SSO\Services\SsoClientService;

class SsoDemoClientSeeder extends Seeder
{
    public function run(): void
    {
        $scopedRoles = [
            'roles_pusat' => 'admin-ipk-pusat, admin-perencana-ipk, admin-teknis-ipk',
            'roles_provinsi' => 'verifikator-ipk-provinsi, operator-ipk-provinsi',
            'roles_kabkota' => 'operator-ipk-kabkota',
            'roles_all' => '',
        ];

        /** @var SsoClientService $service */
        $service = app(SsoClientService::class);

        $existing = SsoClient::with('profile')
            ->where('name', 'IPK Kemnaker')
            ->where('revoked', false)
            ->first();

        if ($existing) {
            $service->updateClient($existing, array_merge([
                'name' => $existing->name,
                'app_url' => $existing->profile?->app_url ?? 'https://ipk.kemnaker.go.id',
                'redirect_uris' => implode("\n", is_array($existing->redirect_uris) ? $existing->redirect_uris : ['https://ipk.kemnaker.go.id/auth/sirenata/callback']),
                'description' => $existing->profile?->description ?? 'Aplikasi Informasi Pasar Kerja untuk Admin Pusat dan Daerah',
                'auto_approve' => true,
            ], $scopedRoles));

            return;
        }

        $service->createClient(array_merge([
            'name' => 'IPK Kemnaker',
            'app_url' => 'https://ipk.kemnaker.go.id',
            'redirect_uris' => "https://ipk.kemnaker.go.id/auth/sirenata/callback\nhttp://localhost:8001/auth/sirenata/callback",
            'description' => 'Aplikasi Informasi Pasar Kerja untuk Admin Pusat dan Daerah',
            'auto_approve' => true,
        ], $scopedRoles));
    }
}
