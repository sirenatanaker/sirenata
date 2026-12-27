<?php

namespace Modules\MasterData\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\MasterData\Models\Institution;

class MasterDataDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $centralInstitutions = [
            // Kementerian Koordinator (7)
            'Kementerian Koordinator Bidang Politik dan Keamanan',
            'Kementerian Koordinator Bidang Hukum, Hak Asasi Manusia, Imigrasi, dan Pemasyarakatan',
            'Kementerian Koordinator Bidang Perekonomian',
            'Kementerian Koordinator Bidang Pembangunan Manusia dan Kebudayaan',
            'Kementerian Koordinator Bidang Infrastruktur dan Pembangunan Kewilayahan',
            'Kementerian Koordinator Bidang Pemberdayaan Masyarakat',
            'Kementerian Koordinator Bidang Pangan',

            // Kementerian (41)
            'Kementerian Sekretariat Negara',
            'Kementerian Dalam Negeri',
            'Kementerian Luar Negeri',
            'Kementerian Pertahanan',
            'Kementerian Agama',
            'Kementerian Hukum',
            'Kementerian Hak Asasi Manusia',
            'Kementerian Imigrasi dan Pemasyarakatan',
            'Kementerian Keuangan',
            'Kementerian Pendidikan Dasar dan Menengah',
            'Kementerian Pendidikan Tinggi, Sains, dan Teknologi',
            'Kementerian Kebudayaan',
            'Kementerian Kesehatan',
            'Kementerian Sosial',
            'Kementerian Ketenagakerjaan',
            'Kementerian Pelindungan Pekerja Migran Indonesia/Badan Pelindungan Pekerja Migran Indonesia',
            'Kementerian Perindustrian',
            'Kementerian Perdagangan',
            'Kementerian Energi dan Sumber Daya Mineral',
            'Kementerian Pekerjaan Umum',
            'Kementerian Perumahan dan Kawasan Permukiman',
            'Kementerian Desa dan Pembangunan Daerah Tertinggal',
            'Kementerian Transmigrasi',
            'Kementerian Perhubungan',
            'Kementerian Komunikasi dan Digital',
            'Kementerian Pertanian',
            'Kementerian Kehutanan',
            'Kementerian Kelautan dan Perikanan',
            'Kementerian Agraria dan Tata Ruang/Badan Pertanahan Nasional',
            'Kementerian Perencanaan Pembangunan Nasional/Badan Perencanaan Pembangunan Nasional',
            'Kementerian Pendayagunaan Aparatur Negara dan Reformasi Birokrasi',
            'Kementerian Badan Usaha Milik Negara',
            'Kementerian Kependudukan dan Pembangunan Keluarga/Badan Kependudukan dan Keluarga Berencana Nasional',
            'Kementerian Lingkungan Hidup/Badan Pengendalian Lingkungan Hidup',
            'Kementerian Investasi dan Hilirisasi/Badan Koordinasi Penanaman Modal',
            'Kementerian Koperasi',
            'Kementerian Usaha Mikro, Kecil, dan Menengah',
            'Kementerian Pariwisata',
            'Kementerian Ekonomi Kreatif/Badan Ekonomi Kreatif',
            'Kementerian Pemberdayaan Perempuan dan Perlindungan Anak',
            'Kementerian Pemuda dan Olahraga',

            // Lembaga Pemerintah Non-Kementerian (LPNK) & Badan Pusat
            'Badan Pusat Statistik (BPS)',
            'Badan Kepegawaian Negara (BKN)',
            'Lembaga Administrasi Negara (LAN)',
            'Arsip Nasional Republik Indonesia (ANRI)',
            'Badan Pengawasan Keuangan dan Pembangunan (BPKP)',
            'Badan Riset dan Inovasi Nasional (BRIN)',
            'Badan Meteorologi, Klimatologi, dan Geofisika (BMKG)',
            'Badan Informasi Geospasial (BIG)',
            'Badan Nasional Penanggulangan Bencana (BNPB)',
            'Badan Pengawas Obat dan Makanan (BPOM)',
            'Badan Standardisasi Nasional (BSN)',
            'Badan Siber dan Sandi Negara (BSSN)',
            'Badan Nasional Penanggulangan Terorisme (BNPT)',
            'Badan Narkotika Nasional (BNN)',
            'Badan Nasional Pencarian dan Pertolongan (Basarnas)',
            'Badan Pengawas Tenaga Nuklir (BAPETEN)',
            'Badan Pangan Nasional (Bapanas)',
            'Badan Gizi Nasional (BGN)',
            'Badan Nasional Sertifikasi Profesi (BNSP)',
            'Lembaga Kebijakan Pengadaan Barang/Jasa Pemerintah (LKPP)',
            'Perpustakaan Nasional Republik Indonesia',
            'Badan Penyelenggara Jaminan Sosial (BPJS) Ketenagakerjaan',
            'Badan Penyelenggara Jaminan Sosial (BPJS) Kesehatan',

            // Lembaga Negara & Instansi Pusat Lainnya
            'Sekretariat Kabinet Republik Indonesia',
            'Kantor Staf Presiden Republik Indonesia',
            'Badan Pemeriksa Keuangan (BPK)',
            'Bank Indonesia (BI)',
            'Otoritas Jasa Keuangan (OJK)',
            'Komisi Pemberantasan Korupsi (KPK)',
            'Kejaksaan Agung Republik Indonesia',
            'Kepolisian Negara Republik Indonesia (Polri)',
            'Tentara Nasional Indonesia (TNI)',
            'Mahkamah Agung Republik Indonesia',
            'Dewan Perwakilan Rakyat Republik Indonesia (DPR RI)',
            'Dewan Perwakilan Daerah Republik Indonesia (DPD RI)',
            'Majelis Permusyawaratan Rakyat Republik Indonesia (MPR RI)',
        ];

        foreach ($centralInstitutions as $name) {
            Institution::firstOrCreate(
                [
                    'name' => $name,
                    'type' => 'pusat',
                ],
                [
                    'is_active' => true,
                ]
            );
        }
    }
}
