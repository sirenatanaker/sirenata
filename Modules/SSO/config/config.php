<?php

return [
    'name' => 'SSO',

    /**
     * Role di SIRENATA yang diizinkan menggunakan jalur SSO Admin.
     * User biasa (peserta LMS) ditolak dari jalur ini.
     */
    'allowed_admin_roles' => [
        'super-admin',
        'admin-pusat',
        'admin-province',
        'admin-kab-kota',
    ],

    /**
     * Masa berlaku token OAuth2 (dalam menit/hari).
     */
    'access_token_ttl_minutes' => (int) env('SSO_ACCESS_TOKEN_TTL_MINUTES', 60),
    'refresh_token_ttl_days' => (int) env('SSO_REFRESH_TOKEN_TTL_DAYS', 7),
];
