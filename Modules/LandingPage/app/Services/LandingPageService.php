<?php

namespace Modules\LandingPage\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\LMS\Models\BimtekEvent;
use Modules\LMS\Models\Course;
use Modules\MasterData\Models\Province;
use Modules\MasterData\Models\Regency;
use Modules\RTK\Models\RencanaTenagaKerja;

class LandingPageService
{
    /**
     * Get all dynamic data required for the landing page.
     */
    public function getLandingPageData(): array
    {
        $realParticipantCount = $this->safeDistinctCount('course_student', 'user_id');

        $stats = [
            'provinces'    => $this->safeModelCount(Province::class),
            'regencies'    => $this->safeModelCount(Regency::class),
            'courses'      => $this->safeModelCount(Course::class),
            'rtk'          => $this->safeModelCount(RencanaTenagaKerja::class),
            'participants' => $realParticipantCount >= 1000 ? $realParticipantCount : 1200,
        ];

        $courses = $this->safeLatestCourses();
        $events = $this->safeActiveEvents();

        $lmsStats = [
            'courseCount'      => $courses->count(),
            'moduleCount'      => (int) $courses->sum(
                fn($course) => $course->sections_count ?? (isset($course->sections) ? count($course->sections) : 0)
            ),
            'eventCount'       => $this->safeModelCount(BimtekEvent::class),
            'participantCount' => $stats['participants'],
        ];

        $newsData = $this->getNewsAndAnnouncementsData();
        $galleryData = $this->getVideoAndGalleryData();

        return [
            'stats'         => $stats,
            'courses'       => $courses,
            'events'        => $events,
            'lmsStats'      => $lmsStats,
            'news'          => $newsData['news'],
            'announcements' => $newsData['announcements'],
            'videoProfile'  => $galleryData['videoProfile'],
            'galleries'     => $galleryData['galleries'],
        ];
    }

    /**
     * Ambil daftar gelombang pelatihan (LMS by Event) aktif untuk tampilan Agenda di Landing Page.
     */
    private function safeActiveEvents(): Collection
    {
        try {
            if (! class_exists(BimtekEvent::class) || ! Schema::hasTable('bimtek_events')) {
                return collect();
            }

            $events = BimtekEvent::with(['course.sections', 'sessions'])
                ->notCompleted()
                ->orderByRaw("CASE WHEN status = 'open_registration' THEN 0 ELSE 1 END")
                ->orderBy('start_date')
                ->get();

            if ($events->isEmpty()) {
                return collect();
            }

            $participantCounts = Schema::hasTable('course_student')
                ? DB::table('course_student')
                    ->select('bimtek_event_id', DB::raw('COUNT(DISTINCT user_id) as total'))
                    ->whereIn('bimtek_event_id', $events->pluck('id'))
                    ->groupBy('bimtek_event_id')
                    ->pluck('total', 'bimtek_event_id')
                : collect();

            $shortMonths = [
                1 => 'JAN', 2 => 'FEB', 3 => 'MAR', 4 => 'APR',
                5 => 'MEI', 6 => 'JUN', 7 => 'JUL', 8 => 'AGT',
                9 => 'SEP', 10 => 'OKT', 11 => 'NOV', 12 => 'DES',
            ];

            return $events->map(function (BimtekEvent $ev) use ($participantCounts, $shortMonths) {
                $start = $ev->start_date;
                $end = $ev->end_date;
                $regStart = $ev->registration_start_at;
                $regEnd = $ev->registration_end_at;

                $monthLabel = $start
                    ? (($shortMonths[(int) $start->format('n')] ?? strtoupper($start->format('M'))) . ' ' . $start->format('Y'))
                    : now()->format('M Y');

                if ($start && $end) {
                    if ($start->isSameDay($end)) {
                        $dateBlock = $start->format('d');
                    } elseif ($start->month === $end->month && $start->year === $end->year) {
                        $dateBlock = $start->format('d') . '–' . $end->format('d');
                    } else {
                        $dateBlock = $start->format('d') . '–' . $end->format('d');
                        $monthLabel = ($shortMonths[(int) $start->format('n')] ?? '') . '–' . ($shortMonths[(int) $end->format('n')] ?? '');
                    }

                    $execRange = $start->month === $end->month && $start->year === $end->year
                        ? $start->format('d') . ' – ' . $end->locale('id')->translatedFormat('d M Y')
                        : $start->locale('id')->translatedFormat('d M') . ' – ' . $end->locale('id')->translatedFormat('d M Y');
                } elseif ($start) {
                    $dateBlock = $start->format('d');
                    $execRange = $start->locale('id')->translatedFormat('d M Y');
                } else {
                    $dateBlock = '--';
                    $execRange = 'Jadwal menyusul';
                }

                $regRange = ($regStart && $regEnd)
                    ? ($regStart->month === $regEnd->month && $regStart->year === $regEnd->year
                        ? $regStart->format('d') . ' – ' . $regEnd->locale('id')->translatedFormat('d M Y')
                        : $regStart->locale('id')->translatedFormat('d M') . ' – ' . $regEnd->locale('id')->translatedFormat('d M Y'))
                    : ($regEnd ? 's/d ' . $regEnd->locale('id')->translatedFormat('d M Y') : 'Sesuai jadwal');

                $enrolled = (int) ($participantCounts[$ev->id] ?? 0);
                $quota = (int) ($ev->quota ?? 0);
                $quotaText = $quota > 0
                    ? "{$enrolled} / {$quota} peserta"
                    : ($enrolled > 0 ? "{$enrolled} peserta · Tanpa batas kuota" : 'Tanpa batas kuota');

                $execType = strtolower((string) ($ev->execution_type ?? 'online'));
                $executionLabel = match ($execType) {
                    'offline' => $ev->location_name ? "Tatap Muka ({$ev->location_name})" : 'Tatap Muka',
                    'hybrid'  => 'Hybrid (Zoom & Tatap Muka)',
                    default   => 'Daring (Zoom Meeting)',
                };

                $target = strtolower((string) ($ev->course?->target_audience ?? 'all'));
                $audienceLabel = match ($target) {
                    'government', 'instansi' => 'Instansi Pemerintah',
                    'private', 'swasta'      => 'Perusahaan & Swasta',
                    default                  => 'Instansi & Umum',
                };

                $isQuotaFull = ($quota > 0 && $enrolled >= $quota);
                $isOpen = ($ev->status === 'open_registration') && !$isQuotaFull;
                $statusLabel = $isOpen
                    ? 'Pendaftaran Buka'
                    : (($ev->status === 'open_registration' && $isQuotaFull) ? 'Pendaftaran Ditutup' : 'Sedang Berlangsung');

                return (object) [
                    'id'                 => $ev->id,
                    'status'             => $ev->status,
                    'is_open'            => $isOpen,
                    'is_quota_full'      => $isQuotaFull,
                    'status_label'       => $statusLabel,
                    'wave_subtitle'      => $ev->formatted_wave_subtitle,
                    'wave_number_label'  => $ev->wave_number_label,
                    'wave_year_label'    => $ev->wave_year_label,
                    'event_name'         => $ev->display_event_name,
                    'course_name'        => $ev->course?->name ?? 'Bimbingan Teknis SIRENATA',
                    'course_slug'        => $ev->course?->slug,
                    'agenda_count'       => (int) ($ev->course?->sections?->count() ?? 0),
                    'month_label'        => $monthLabel,
                    'date_block'         => $dateBlock,
                    'execution_range'    => $execRange,
                    'registration_range' => $regRange,
                    'quota_text'         => $quotaText,
                    'execution_label'    => $executionLabel,
                    'audience_label'     => $audienceLabel,
                ];
            })->values();
        } catch (\Throwable) {
            return collect();
        }
    }

    /**
     * Data berita & pengumuman untuk landing page SIRENATA.
     * Menggabungkan pengumuman jadwal gelombang aktif dengan berita resmi Kemnaker/SIRENATA.
     */
    private function getNewsAndAnnouncementsData(): array
    {
        $news = collect([
            (object) [
                'id'         => 1,
                'slug'       => 'kemnaker-perkuat-sinergi-penyusunan-rtk-makro-daerah-2026',
                'title'      => 'Kemnaker Perkuat Sinergi Penyusunan Rencana Tenaga Kerja Makro Daerah Tahun 2026',
                'category'   => 'Kegiatan',
                'author'     => 'Humas Pusat Perencanaan Ketenagakerjaan',
                'image'      => asset('storage/course-images/ilustrasi-perencana-tenaga-kerja.jpg'),
                'views'      => 1284,
                'created_at' => now()->subDays(2),
                'excerpt'    => 'Kementerian Ketenagakerjaan RI mendorong percepatan penyusunan RTK Makro Provinsi dan Kabupaten/Kota berbasis data terintegrasi melalui platform SIRENATA.',
                'content'    => [
                    'Kementerian Ketenagakerjaan Republik Indonesia melalui Pusat Perencanaan Ketenagakerjaan terus memperkuat kolaborasi bersama pemerintah daerah provinsi dan kabupaten/kota dalam menyusun dokumen Rencana Tenaga Kerja Makro (RTK Makro) lima tahunan yang akurat dan berbasis bukti.',
                    'Melalui ekosistem digital SIRENATA, aparatur perencana di daerah kini dapat memetakan proyeksi persediaan tenaga kerja, kebutuhan kesempatan kerja sektoral, hingga neraca tenaga kerja secara terstandar dan terintegrasi langsung dengan data nasional.',
                    'Selain modul pelaporan perencanaan, SIRENATA juga menyediakan layanan Bimbingan Teknis daring berbasis gelombang (LMS by Event) untuk memastikan setiap perencana daerah menguasai metodologi penghitungan indikator ketenagakerjaan terkini.',
                ],
            ],
            (object) [
                'id'         => 2,
                'slug'       => 'bimtek-nasional-pengukuran-ipk-untuk-aparatur-provinsi',
                'title'      => 'Bimbingan Teknis Nasional Pengukuran Indeks Pembangunan Ketenagakerjaan (IPK)',
                'category'   => 'Pelatihan',
                'author'     => 'Tim LMS SIRENATA',
                'image'      => asset('storage/course-images/ilustrasi-pekerja-industri.jpg'),
                'views'      => 842,
                'created_at' => now()->subDays(5),
                'excerpt'    => 'Ratusan peserta dari dinas ketenagakerjaan seluruh Indonesia mengikuti sesi tatap muka daring dan simulasi penghitungan indikator utama IPK.',
                'content'    => [
                    'Pelaksanaan Bimbingan Teknis Nasional Pengukuran Indeks Pembangunan Ketenagakerjaan (IPK) resmi dibuka melalui platform LMS SIRENATA dengan diikuti oleh perwakilan dinas ketenagakerjaan dari berbagai provinsi dan kabupaten/kota.',
                    'Materi pelatihan mencakup pemetaan sembilan indikator utama pembangunan ketenagakerjaan, validasi data sektoral, serta studi kasus penyusunan rekomendasi kebijakan peningkatan produktivitas tenaga kerja daerah.',
                ],
            ],
            (object) [
                'id'         => 3,
                'slug'       => 'transformasi-digital-pelatihan-perencanaan-tenaga-kerja-mikro',
                'title'      => 'Transformasi Digital Pelatihan Perencanaan Tenaga Kerja Mikro bagi Sektor Industri',
                'category'   => 'Inovasi',
                'author'     => 'Redaksi SIRENATA',
                'image'      => asset('storage/course-images/ilustrasi-tenaga-kerja-terampil.jpg'),
                'views'      => 675,
                'created_at' => now()->subDays(9),
                'excerpt'    => 'Kolaborasi antara instansi pemerintah dan praktisi SDM perusahaan mempercepat pemetaan kebutuhan kompetensi tenaga kerja terampil di sektor manufaktur.',
                'content'    => [
                    'Penerapan Perencanaan Tenaga Kerja Mikro (RTK Mikro) menjadi langkah strategis bagi perusahaan dan instansi dalam memproyeksikan kebutuhan SDM secara terukur di tengah perubahan struktur industri dan adopsi teknologi.',
                    'Melalui kelas daring SIRENATA, peserta dari unsur perusahaan swasta dan BUMN memperoleh panduan praktis penyusunan neraca kompetensi internal serta akses ke Perpustakaan Digital Kemnaker.',
                ],
            ],
            (object) [
                'id'         => 4,
                'slug'       => 'integrasi-verifikasi-sertifikat-elektronik-berbasis-qr-code',
                'title'      => 'Integrasi Verifikasi e-Sertifikat Pelatihan Berbasis QR Code pada SIRENATA',
                'category'   => 'Pembaruan',
                'author'     => 'Tim Teknis SIRENATA',
                'image'      => asset('images/onboarding_instansi_bg.jpg'),
                'views'      => 519,
                'created_at' => now()->subDays(14),
                'excerpt'    => 'Setiap lulusan bimbingan teknis kini dapat memverifikasi keaslian sertifikat kelulusan secara instan melalui kode kredensial unik dan pemindaian QR Code.',
                'content'    => [
                    'Sebagai wujud transparansi dan kemudahan administrasi kepegawaian, SIRENATA menghadirkan mekanisme verifikasi e-Sertifikat publik berbasis kode kredensial unik dan QR Code yang dapat diakses langsung oleh instansi pengirim.',
                    'Peserta yang menuntaskan seluruh agenda pembelajaran mandiri, kehadiran sesi tatap muka, evaluasi akhir, serta evaluasi narasumber dapat langsung memantau status penerbitan sertifikat melalui halaman Detail Kursus.',
                ],
            ],
        ]);

        // Ambil jadwal gelombang bimtek yang sedang membuka pendaftaran sebagai pengumuman dinamis
        $announcements = collect();
        try {
            if (class_exists(BimtekEvent::class) && Schema::hasTable('bimtek_events')) {
                $openEvents = BimtekEvent::with('course')
                    ->whereIn('status', ['open_registration', 'ongoing'])
                    ->orderByRaw("CASE WHEN status = 'open_registration' THEN 0 ELSE 1 END")
                    ->orderBy('start_date')
                    ->take(3)
                    ->get();

                foreach ($openEvents as $idx => $ev) {
                    $courseName = $ev->course?->name ?? 'Bimbingan Teknis SIRENATA';
                    $waveName = $ev->formatted_wave_subtitle;
                    $regEnd = $ev->registration_end_at
                        ? $ev->registration_end_at->locale('id')->translatedFormat('d F Y')
                        : 'sesuai jadwal katalog';

                    $announcements->push((object) [
                        'id'         => 'ev-' . $ev->id,
                        'slug'       => 'pengumuman-gelombang-' . ($idx + 1),
                        'title'      => ($ev->status === 'open_registration' ? 'Pendaftaran Dibuka: ' : 'Sedang Berlangsung: ') . $courseName . ' (' . $waveName . ')',
                        'category'   => 'Pengumuman',
                        'author'     => 'Panitia Penyelenggara Bimtek',
                        'created_at' => $ev->registration_start_at ?? $ev->created_at ?? now(),
                        'excerpt'    => "Pendaftaran peserta dibuka hingga {$regEnd}. Masuk dengan akun SIAPKerja untuk mendaftar melalui menu Katalog Pelatihan.",
                        'content'    => [
                            "Pelatihan {$courseName} ({$waveName}) telah dijadwalkan pada Katalog Pelatihan SIRENATA.",
                            "Batas akhir pendaftaran peserta adalah {$regEnd}. Peserta diharapkan melengkapi data profil dan mengikuti seluruh tahapan agenda pembelajaran mandiri, sesi tatap muka Zoom, serta evaluasi akhir sesuai jadwal yang ditetapkan.",
                        ],
                    ]);
                }
            }
        } catch (\Throwable) {
            // Fallback ke pengumuman statis di bawah
        }

        $staticAnnouncements = collect([
            (object) [
                'id'         => 'ann-1',
                'slug'       => 'jadwal-pemutakhiran-data-rtk-daerah-semester-ii',
                'title'      => 'Batas Akhir Pengunggahan Dokumen RTK Daerah & Evaluasi Semester II',
                'category'   => 'Pengumuman',
                'author'     => 'Admin Pusat Kemnaker RI',
                'created_at' => now()->subDays(1),
                'excerpt'    => 'Seluruh admin instansi provinsi dan kabupaten/kota dimohon menyelesaikan validasi dokumen perencanaan tenaga kerja sebelum penutupan periode pelaporan.',
                'content'    => [
                    'Kepada seluruh Admin Instansi Provinsi dan Kabupaten/Kota, dimohon untuk memastikan kelengkapan dokumen Rencana Tenaga Kerja Daerah (RTKD) serta verifikasi data pendukung melalui dashboard instansi sebelum batas akhir periode semester berjalan.',
                    'Apabila mengalami kendala teknis selama proses pengunggahan, silakan menghubungi layanan bantuan SIRENATA atau Pusat Bantuan Kemnaker.',
                ],
            ],
            (object) [
                'id'         => 'ann-2',
                'slug'       => 'ketentuan-presensi-dan-bukti-hadir-zoom-bimtek',
                'title'      => 'Ketentuan Presensi & Pengunggahan Bukti Kehadiran Sesi Zoom Bimtek',
                'category'   => 'Pengumuman',
                'author'     => 'Panitia Penyelenggara Bimtek',
                'created_at' => now()->subDays(4),
                'excerpt'    => 'Peserta diwajibkan menyelesaikan materi mandiri terlebih dahulu sebelum mengikuti sesi tatap muka Zoom dan mengunggah tangkapan layar kehadiran pada tiap agenda.',
                'content'    => [
                    'Dalam rangka menjaga kualitas pelaksanaan Bimbingan Teknis berbasis gelombang, tahapan belajar pada setiap agenda dibuka secara berurutan dimulai dari Pembelajaran Mandiri, Sesi Tatap Muka Online (Zoom), pengunggahan Bukti Pendukung Presensi, hingga Evaluasi Harian.',
                    'Pastikan nama tampilan Zoom sesuai dengan nama lengkap terdaftar agar proses verifikasi kehadiran oleh panitia berjalan lancar.',
                ],
            ],
            (object) [
                'id'         => 'ann-3',
                'slug'       => 'pembaruan-koleksi-perpustakaan-digital-sirenata',
                'title'      => 'Penambahan Modul & Regulasi Terbaru di Perpustakaan Digital SIRENATA',
                'category'   => 'Pengumuman',
                'author'     => 'Pengelola Perpustakaan Digital',
                'created_at' => now()->subDays(8),
                'excerpt'    => 'Tersedia koleksi modul pedoman teknis RTK Makro, RTK Mikro, IPK, serta laporan analisis pasar kerja nasional yang dapat diakses langsung oleh seluruh peserta.',
                'content'    => [
                    'Perpustakaan Digital SIRENATA telah diperbarui dengan kumpulan regulasi ketenagakerjaan terbaru, buku pedoman penyusunan RTK Makro dan Mikro, serta laporan kajian tren pasar kerja nasional.',
                    'Seluruh literatur tersebut juga telah ditautkan langsung pada bagian Referensi & Bahan Bacaan di masing-masing topik pelatihan.',
                ],
            ],
        ]);

        $mergedAnnouncements = $announcements->concat($staticAnnouncements)->take(6)->values();

        return [
            'news'          => $news,
            'announcements' => $mergedAnnouncements,
        ];
    }

    /**
     * Data video profil & galeri kegiatan untuk landing page SIRENATA.
     */
    private function getVideoAndGalleryData(): array
    {
        $videoProfile = (object) [
            'title'       => 'Mengenal Ekosistem SIRENATA Kemnaker RI',
            'description' => 'Saksikan pengenalan singkat layanan perencanaan tenaga kerja nasional, bimbingan teknis berbasis gelombang, dan integrasi data ketenagakerjaan daerah.',
            'video_url'   => asset('storage/course-videos/FAEDDLbhamrtTS1uaYH2J8ZynMym5IvfcE3KBps3.mp4'),
            'poster_url'  => asset('storage/course-images/ilustrasi-perencana-tenaga-kerja.jpg'),
            'bg_url'      => asset('images/onboarding_instansi_bg.jpg'),
        ];

        $allPhotos = collect([
            (object) [
                'id'          => 1,
                'title'       => 'Koordinasi Tim Perencana Ketenagakerjaan Daerah',
                'category'    => 'Perencanaan RTK',
                'description' => 'Sesi telaah data proyeksi angkatan kerja dan penyusunan dokumen RTK Makro bersama analis ketenagakerjaan.',
                'image'       => asset('storage/course-images/ilustrasi-perencana-tenaga-kerja.jpg'),
                'date'        => now()->subDays(3)->translatedFormat('d F Y'),
            ],
            (object) [
                'id'          => 2,
                'title'       => 'Kolaborasi Tenaga Kerja Industri & Manufaktur',
                'category'    => 'Tenaga Kerja',
                'description' => 'Dokumentasi pendayagunaan tenaga kerja teknis dan pemantauan produktivitas di sektor industri modern.',
                'image'       => asset('storage/course-images/ilustrasi-pekerja-industri.jpg'),
                'date'        => now()->subDays(6)->translatedFormat('d F Y'),
            ],
            (object) [
                'id'          => 3,
                'title'       => 'Penguatan Kompetensi Tenaga Kerja Terampil',
                'category'    => 'Bimtek & Vokasi',
                'description' => 'Keselarasan standar kompetensi vokasi dan kebutuhan industri pada sektor manufaktur serta logistik.',
                'image'       => asset('storage/course-images/ilustrasi-tenaga-kerja-terampil.jpg'),
                'date'        => now()->subDays(10)->translatedFormat('d F Y'),
            ],
            (object) [
                'id'          => 4,
                'title'       => 'Sinergi Instansi Pemerintah Pusat & Daerah',
                'category'    => 'Perencanaan RTK',
                'description' => 'Penguatan tata kelola data ketenagakerjaan lintas instansi pemerintah melalui sistem terintegrasi.',
                'image'       => asset('images/onboarding_instansi_bg.jpg'),
                'date'        => now()->subDays(14)->translatedFormat('d F Y'),
            ],
            (object) [
                'id'          => 5,
                'title'       => 'Kemitraan Sektor Swasta & Perencanaan Mikro',
                'category'    => 'Tenaga Kerja',
                'description' => 'Pemetaan kebutuhan tenaga kerja perusahaan dan sektor korporasi untuk mendukung pertumbuhan ekonomi.',
                'image'       => asset('images/onboarding_swasta_bg.jpg'),
                'date'        => now()->subDays(18)->translatedFormat('d F Y'),
            ],
            (object) [
                'id'          => 6,
                'title'       => 'Pembelajaran Daring & Bimbingan Teknis SIRENATA',
                'category'    => 'Bimtek & Vokasi',
                'description' => 'Pelaksanaan pelatihan daring terstruktur dengan evaluasi komprehensif dan penerbitan e-Sertifikat.',
                'image'       => asset('images/login.jpg'),
                'date'        => now()->subDays(22)->translatedFormat('d F Y'),
            ],
        ]);

        // Ambil 3 kategori unik pertama (persis pola 3 kartu kategori + 1 kartu "Lihat Galeri" pada referensi)
        $categories = $allPhotos->groupBy('category')->map(function ($items, $catName) {
            $first = $items->first();
            return (object) [
                'category'    => $catName,
                'image'       => $first->image,
                'count'       => $items->count(),
                'description' => 'Dokumentasi kegiatan ' . strtolower($catName) . ' pada ekosistem SIRENATA.',
            ];
        })->values();

        return [
            'videoProfile' => $videoProfile,
            'galleries'    => [
                'categories'  => $categories->take(3),
                'fourthImage' => $allPhotos->get(3)?->image ?? $allPhotos->first()?->image,
                'all'         => $allPhotos,
            ],
        ];
    }

    /**
     * Safely count distinct values from a table.
     */
    private function safeDistinctCount(string $table, string $column): int
    {
        try {
            if (! Schema::hasTable($table)) {
                return 0;
            }

            return (int) DB::table($table)->distinct()->count($column);
        } catch (\Throwable) {
            return 0;
        }
    }

    /**
     * Safely count total records for a model class.
     */
    private function safeModelCount(string $model): int
    {
        try {
            if (! class_exists($model)) {
                return 0;
            }

            return (int) $model::count();
        } catch (\Throwable) {
            return 0;
        }
    }

    /**
     * Safely retrieve latest courses with relations.
     */
    private function safeLatestCourses(): Collection
    {
        try {
            if (! class_exists(Course::class)) {
                return collect();
            }

            return Course::with(['sections.contents'])
                ->latest()
                ->get();
        } catch (\Throwable) {
            return collect();
        }
    }
}
