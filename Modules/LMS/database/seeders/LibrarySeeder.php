<?php

namespace Modules\LMS\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Modules\LMS\Models\Library;
use Modules\LMS\Models\LibraryCategory;

class LibrarySeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::first();
        $userId = $adminUser ? $adminUser->id : null;

        $catPeraturan = LibraryCategory::firstOrCreate(
            ['name' => 'Peraturan & Regulasi']
        );

        $catModul = LibraryCategory::firstOrCreate(
            ['name' => 'Modul Pembelajaran']
        );

        $catKajian = LibraryCategory::firstOrCreate(
            ['name' => 'Kajian & Analisis']
        );

        $libraries = [
            [
                'library_category_id' => $catPeraturan->id,
                'category_label'      => 'PERATURAN & REGULASI',
                'title'               => 'Undang-Undang Cipta Kerja Klaster Ketenagakerjaan',
                'description'         => 'Dokumen resmi regulasi ketenagakerjaan nasional yang menjadi acuan dasar dalam penyusunan kebijakan makro dan mikro.',
                'external_link'       => 'https://www.dpr.go.id/dokjdih/document/uu/UU_2020_11.pdf',
                'cover_file'          => 'library-covers/uu-cipta-kerja.svg',
                'cover_title_1'       => 'UU Cipta Kerja',
                'cover_title_2'       => 'Klaster Ketenagakerjaan',
                'cover_subtitle'      => 'Himpunan Regulasi Ketenagakerjaan Nasional',
                'cover_footer'        => 'KEMENTERIAN KETENAGAKERJAAN RI',
                'cover_bg'            => '#13416B',
                'cover_bg_dark'       => '#0C2D4A',
                'cover_accent'        => '#F59E0B',
                'cover_motif'         => 'pillars',
            ],
            [
                'library_category_id' => $catPeraturan->id,
                'category_label'      => 'PERATURAN & REGULASI',
                'title'               => 'Peraturan Menteri Ketenagakerjaan tentang Penyusunan Rencana Tenaga Kerja',
                'description'         => 'Panduan yuridis dan teknis bagi instansi pusat maupun daerah dalam menyusun dokumen Rencana Tenaga Kerja (RTK) Makro dan Mikro.',
                'external_link'       => 'https://jdih.kemnaker.go.id/',
                'cover_file'          => 'library-covers/permenaker-rtk.svg',
                'cover_title_1'       => 'Permenaker RI',
                'cover_title_2'       => 'Penyusunan RTK',
                'cover_subtitle'      => 'Pedoman Yuridis Rencana Tenaga Kerja',
                'cover_footer'        => 'JDIH KEMNAKER RI',
                'cover_bg'            => '#1E3A5F',
                'cover_bg_dark'       => '#132640',
                'cover_accent'        => '#38BDF8',
                'cover_motif'         => 'lines',
            ],
            [
                'library_category_id' => $catModul->id,
                'category_label'      => 'MODUL PEMBELAJARAN',
                'title'               => 'Modul Utama Penyusunan Rencana Tenaga Kerja Makro (RTK Makro)',
                'description'         => 'Modul komprehensif mengenai metodologi proyeksi angkatan kerja, penyerapan tenaga kerja sektoral, dan indikator demografi nasional.',
                'external_link'       => 'https://www.kemnaker.go.id/',
                'cover_file'          => 'library-covers/modul-rtk-makro.svg',
                'cover_title_1'       => 'Modul Utama',
                'cover_title_2'       => 'RTK Makro',
                'cover_subtitle'      => 'Metodologi Proyeksi & Demografi Sektoral',
                'cover_footer'        => 'SIRENATA • BARENBANGNAKER',
                'cover_bg'            => '#0F4C5C',
                'cover_bg_dark'       => '#093440',
                'cover_accent'        => '#FBBF24',
                'cover_motif'         => 'bars',
            ],
            [
                'library_category_id' => $catModul->id,
                'category_label'      => 'MODUL PEMBELAJARAN',
                'title'               => 'Panduan Teknis Analisis Kebutuhan Tenaga Kerja Mikro (RTK Mikro)',
                'description'         => 'Buku pegangan operasional untuk menganalisis formasi jabatan, produktivitas, serta perencanaan pegawai di level instansi dan perusahaan.',
                'external_link'       => 'https://www.kemnaker.go.id/',
                'cover_file'          => 'library-covers/panduan-rtk-mikro.svg',
                'cover_title_1'       => 'Panduan Teknis',
                'cover_title_2'       => 'RTK Mikro',
                'cover_subtitle'      => 'Analisis Formasi & Kebutuhan Pegawai',
                'cover_footer'        => 'SIRENATA • BARENBANGNAKER',
                'cover_bg'            => '#1B4332',
                'cover_bg_dark'       => '#112D21',
                'cover_accent'        => '#52B788',
                'cover_motif'         => 'grid',
            ],
            [
                'library_category_id' => $catKajian->id,
                'category_label'      => 'KAJIAN & ANALISIS',
                'title'               => 'Buku Panduan Pengukuran Indeks Pembangunan Ketenagakerjaan (IPK)',
                'description'         => 'Kajian mendalam mengenai indikator komposit penilainya performa pembangunan ketenagakerjaan daerah dari 9 dimensi utama.',
                'external_link'       => 'https://www.bps.go.id/',
                'cover_file'          => 'library-covers/panduan-ipk.svg',
                'cover_title_1'       => 'Panduan Pengukuran',
                'cover_title_2'       => 'Indeks IPK',
                'cover_subtitle'      => '9 Dimensi Pembangunan Ketenagakerjaan',
                'cover_footer'        => 'PUBLIKASI KAITAN DATA • KEMNAKER',
                'cover_bg'            => '#2B3A67',
                'cover_bg_dark'       => '#1D2847',
                'cover_accent'        => '#F4A261',
                'cover_motif'         => 'rings',
            ],
            [
                'library_category_id' => $catKajian->id,
                'category_label'      => 'KAJIAN & ANALISIS',
                'title'               => 'Laporan Analisis Tren Pasar Kerja dan Produktivitas Nasional',
                'description'         => 'Hasil riset berkala terkait dinamika penawaran dan permintaan tenaga kerja (supply & demand) serta tantangan bonus demografi.',
                'external_link'       => 'https://bappenas.go.id/',
                'cover_file'          => 'library-covers/analisis-pasar-kerja.svg',
                'cover_title_1'       => 'Analisis Tren',
                'cover_title_2'       => 'Pasar Kerja',
                'cover_subtitle'      => 'Dinamika Supply-Demand & Produktivitas',
                'cover_footer'        => 'RISET KETENAGAKERJAAN • 2026',
                'cover_bg'            => '#1F2937',
                'cover_bg_dark'       => '#111827',
                'cover_accent'        => '#3B82F6',
                'cover_motif'         => 'curve',
            ],
        ];

        foreach ($libraries as $item) {
            $svg = $this->buildPublicationCoverSvg($item);
            Storage::disk('public')->put($item['cover_file'], $svg);

            Library::updateOrCreate(
                ['title' => $item['title']],
                [
                    'library_category_id' => $item['library_category_id'],
                    'description'         => $item['description'],
                    'external_link'       => $item['external_link'],
                    'cover_image'         => $item['cover_file'],
                    'created_by'          => $userId,
                ]
            );
        }

        $this->command->info('LibrarySeeder berhasil dijalankan dengan sampul publikasi resmi di storage/app/public/library-covers.');
    }

    private function buildPublicationCoverSvg(array $item): string
    {
        $bg = $item['cover_bg'];
        $bgDark = $item['cover_bg_dark'];
        $accent = $item['cover_accent'];
        $cat = htmlspecialchars($item['category_label'], ENT_XML1, 'UTF-8');
        $t1 = htmlspecialchars($item['cover_title_1'], ENT_XML1, 'UTF-8');
        $t2 = htmlspecialchars($item['cover_title_2'], ENT_XML1, 'UTF-8');
        $sub = htmlspecialchars($item['cover_subtitle'], ENT_XML1, 'UTF-8');
        $footer = htmlspecialchars($item['cover_footer'], ENT_XML1, 'UTF-8');

        $motifSvg = match ($item['cover_motif']) {
            'bars' => <<<SVG
                <rect x="44" y="346" width="26" height="58" rx="3" fill="{$accent}" fill-opacity="0.28"/>
                <rect x="82" y="322" width="26" height="82" rx="3" fill="{$accent}" fill-opacity="0.42"/>
                <rect x="120" y="294" width="26" height="110" rx="3" fill="{$accent}" fill-opacity="0.62"/>
                <rect x="158" y="310" width="26" height="94" rx="3" fill="#FFFFFF" fill-opacity="0.2"/>
                <rect x="196" y="276" width="26" height="128" rx="3" fill="{$accent}" fill-opacity="0.82"/>
                <line x1="40" y1="408" x2="356" y2="408" stroke="#FFFFFF" stroke-opacity="0.22" stroke-width="1.5"/>
            SVG,
            'grid' => <<<SVG
                <g stroke="#FFFFFF" stroke-opacity="0.14" stroke-width="1">
                    <rect x="44" y="296" width="88" height="44" rx="4" fill="#FFFFFF" fill-opacity="0.06"/>
                    <rect x="144" y="296" width="88" height="44" rx="4" fill="{$accent}" fill-opacity="0.22"/>
                    <rect x="244" y="296" width="112" height="44" rx="4" fill="#FFFFFF" fill-opacity="0.06"/>
                    <rect x="44" y="352" width="140" height="44" rx="4" fill="{$accent}" fill-opacity="0.18"/>
                    <rect x="196" y="352" width="160" height="44" rx="4" fill="#FFFFFF" fill-opacity="0.08"/>
                </g>
            SVG,
            'rings' => <<<SVG
                <circle cx="290" cy="348" r="76" fill="none" stroke="{$accent}" stroke-opacity="0.35" stroke-width="2"/>
                <circle cx="290" cy="348" r="52" fill="none" stroke="#FFFFFF" stroke-opacity="0.25" stroke-width="1.5"/>
                <circle cx="290" cy="348" r="26" fill="{$accent}" fill-opacity="0.28"/>
                <line x1="44" y1="348" x2="196" y2="348" stroke="{$accent}" stroke-opacity="0.55" stroke-width="2"/>
                <line x1="44" y1="366" x2="156" y2="366" stroke="#FFFFFF" stroke-opacity="0.25" stroke-width="1.5"/>
            SVG,
            'curve' => <<<SVG
                <path d="M44 388 C100 382, 132 332, 186 340 C240 348, 286 284, 356 274" fill="none" stroke="{$accent}" stroke-width="3.5" stroke-linecap="round"/>
                <path d="M44 388 C100 382, 132 332, 186 340 C240 348, 286 284, 356 274 L356 406 L44 406 Z" fill="{$accent}" fill-opacity="0.14"/>
                <circle cx="186" cy="340" r="4.5" fill="#FFFFFF"/>
                <circle cx="356" cy="274" r="5" fill="{$accent}"/>
            SVG,
            'lines' => <<<SVG
                <line x1="44" y1="312" x2="356" y2="312" stroke="{$accent}" stroke-opacity="0.65" stroke-width="2.5"/>
                <line x1="44" y1="332" x2="296" y2="332" stroke="#FFFFFF" stroke-opacity="0.28" stroke-width="1.5"/>
                <line x1="44" y1="350" x2="240" y2="350" stroke="#FFFFFF" stroke-opacity="0.2" stroke-width="1.5"/>
                <rect x="44" y="372" width="96" height="24" rx="4" fill="{$accent}" fill-opacity="0.25"/>
            SVG,
            default => <<<SVG
                <rect x="44" y="302" width="10" height="96" rx="2" fill="{$accent}" fill-opacity="0.85"/>
                <rect x="64" y="318" width="10" height="80" rx="2" fill="#FFFFFF" fill-opacity="0.28"/>
                <rect x="84" y="334" width="10" height="64" rx="2" fill="#FFFFFF" fill-opacity="0.18"/>
                <line x1="112" y1="398" x2="356" y2="398" stroke="#FFFFFF" stroke-opacity="0.22" stroke-width="1.5"/>
            SVG,
        };

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 500" width="400" height="500">
  <defs>
    <linearGradient id="bgGrad" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$bg}"/>
      <stop offset="100%" stop-color="{$bgDark}"/>
    </linearGradient>
  </defs>
  <rect width="400" height="500" fill="url(#bgGrad)"/>
  <rect x="0" y="0" width="400" height="8" fill="{$accent}"/>
  <rect x="44" y="48" width="42" height="3" fill="{$accent}"/>
  <text x="44" y="76" font-family="system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif" font-size="11" font-weight="700" letter-spacing="1.6" fill="#FFFFFF" fill-opacity="0.82">{$cat}</text>
  <text x="44" y="148" font-family="system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif" font-size="31" font-weight="700" fill="#FFFFFF">{$t1}</text>
  <text x="44" y="188" font-family="system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif" font-size="31" font-weight="700" fill="{$accent}">{$t2}</text>
  <text x="44" y="224" font-family="system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif" font-size="13" font-weight="500" fill="#FFFFFF" fill-opacity="0.8">{$sub}</text>
  {$motifSvg}
  <line x1="44" y1="436" x2="356" y2="436" stroke="#FFFFFF" stroke-opacity="0.18" stroke-width="1"/>
  <text x="44" y="462" font-family="system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif" font-size="10.5" font-weight="600" letter-spacing="1.2" fill="#FFFFFF" fill-opacity="0.72">{$footer}</text>
</svg>
SVG;
    }
}
