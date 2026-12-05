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

                if ($start && $end) {
                    $execRange = $start->month === $end->month && $start->year === $end->year
                        ? $start->format('d') . ' – ' . $end->locale('id')->translatedFormat('d M Y')
                        : $start->locale('id')->translatedFormat('d M') . ' – ' . $end->locale('id')->translatedFormat('d M Y');
                } elseif ($start) {
                    $execRange = $start->locale('id')->translatedFormat('d M Y');
                } else {
                    $execRange = 'Jadwal menyusul';
                }

                $regRange = ($regStart && $regEnd)
                    ? ($regStart->month === $regEnd->month && $regStart->year === $regEnd->year
                        ? $regStart->format('d') . ' – ' . $regEnd->locale('id')->translatedFormat('d M Y')
                        : $regStart->locale('id')->translatedFormat('d M') . ' – ' . $regEnd->locale('id')->translatedFormat('d M Y'))
                    : ($regEnd ? 's/d ' . $regEnd->locale('id')->translatedFormat('d M Y') : 'Sesuai jadwal');

                // Sesuaikan blok tanggal kiri dengan status saat ini:
                // - Jika fase pendaftaran (open_registration): highlight tanggal pendaftaran
                // - Jika sedang berlangsung: highlight tanggal pelaksanaan
                $isRegistrationPhase = ($ev->status === 'open_registration') && ($regStart || $regEnd);
                $hlStart = $isRegistrationPhase ? ($regStart ?? $regEnd) : $start;
                $hlEnd = $isRegistrationPhase ? ($regEnd ?? $regStart) : $end;

                $monthLabel = $hlStart
                    ? (($shortMonths[(int) $hlStart->format('n')] ?? strtoupper($hlStart->format('M'))) . ' ' . $hlStart->format('Y'))
                    : now()->format('M Y');

                if ($hlStart && $hlEnd) {
                    if ($hlStart->isSameDay($hlEnd)) {
                        $dateBlock = $hlStart->format('d');
                    } elseif ($hlStart->month === $hlEnd->month && $hlStart->year === $hlEnd->year) {
                        $dateBlock = $hlStart->format('d') . '–' . $hlEnd->format('d');
                    } else {
                        $dateBlock = $hlStart->format('d') . '–' . $hlEnd->format('d');
                        $monthLabel = ($shortMonths[(int) $hlStart->format('n')] ?? '') . '–' . ($shortMonths[(int) $hlEnd->format('n')] ?? '');
                    }
                } elseif ($hlStart) {
                    $dateBlock = $hlStart->format('d');
                } else {
                    $dateBlock = '--';
                }

                $enrolled = (int) ($participantCounts[$ev->id] ?? 0);
                $quota = (int) ($ev->quota ?? 0);
                $quotaText = $quota > 0
                    ? "{$enrolled} / {$quota} peserta"
                    : ($enrolled > 0 ? "{$enrolled} peserta · Tanpa batas kuota" : 'Tanpa batas kuota');

                $execType = strtolower((string) ($ev->execution_type ?? 'online'));
                $executionLabel = match ($execType) {
                    'offline' => 'Belajar Mandiri & Tatap Muka',
                    'hybrid'  => 'Belajar Mandiri & Tatap Muka Hybrid',
                    default   => 'Belajar Mandiri & Tatap Muka Daring',
                };

                $target = strtolower((string) ($ev->course?->audience ?? 'instansi'));
                $audienceLabel = match ($target) {
                    'private', 'swasta' => 'Swasta & Instansi',
                    default             => 'Instansi / Lembaga',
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
     * Data berita & agenda kegiatan Pusrenaker untuk landing page SIRENATA.
     * Kategori berita menggunakan divisi Pusrenaker: Tim Makro, Tim Mikro, dan Analisis Ketenagakerjaan.
     */
    private function getNewsAndAnnouncementsData(): array
    {
        $news = collect([
            (object) [
                'id'         => 1,
                'slug'       => 'kemnaker-perkuat-sinergi-penyusunan-rtk-makro-daerah-2026',
                'title'      => 'Kemnaker Perkuat Sinergi Penyusunan Rencana Tenaga Kerja Makro Daerah Tahun 2026',
                'category'   => 'Tim Makro',
                'item_type'  => 'news',
                'author'     => 'Tim Makro · Pusrenaker',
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
                'category'   => 'Analisis Ketenagakerjaan',
                'item_type'  => 'news',
                'author'     => 'Analisis Ketenagakerjaan · Pusrenaker',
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
                'category'   => 'Tim Mikro',
                'item_type'  => 'news',
                'author'     => 'Tim Mikro · Pusrenaker',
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
                'slug'       => 'pemutakhiran-proyeksi-kebutuhan-tenaga-kerja-sektoral-nasional',
                'title'      => 'Pemutakhiran Proyeksi Kebutuhan Tenaga Kerja Sektoral Nasional pada Platform SIRENATA',
                'category'   => 'Tim Makro',
                'item_type'  => 'news',
                'author'     => 'Tim Makro · Pusrenaker',
                'image'      => asset('images/onboarding_instansi_bg.jpg'),
                'views'      => 519,
                'created_at' => now()->subDays(14),
                'excerpt'    => 'Pemutakhiran proyeksi kebutuhan tenaga kerja lintas sektor mendukung keselarasan perencanaan ketenagakerjaan pusat dan daerah.',
                'content'    => [
                    'Pusat Perencanaan Ketenagakerjaan (Pusrenaker) memperbarui kerangka proyeksi kebutuhan tenaga kerja sektoral nasional untuk membantu pemerintah daerah dalam menyusun dokumen Rencana Tenaga Kerja Daerah (RTKD) secara lebih presisi.',
                    'Data proyeksi tersebut juga terhubung dengan katalog pembelajaran dan Perpustakaan Digital SIRENATA agar aparatur daerah dapat langsung mengakses pedoman metodologi terbaru.',
                ],
            ],
        ]);

        // Ambil jadwal gelombang bimtek aktif mulai bulan berjalan ke depan (tanpa bulan sebelumnya)
        $monthStart = now()->startOfMonth()->startOfDay();
        $monthStartStr = $monthStart->format('Y-m-d');

        $agendas = collect();
        try {
            if (class_exists(BimtekEvent::class) && Schema::hasTable('bimtek_events')) {
                $openEvents = BimtekEvent::with('course')
                    ->whereIn('status', ['open_registration', 'ongoing'])
                    ->whereDate('start_date', '>=', $monthStartStr)
                    ->orderBy('start_date')
                    ->get();

                foreach ($openEvents as $idx => $ev) {
                    $courseName = $ev->course?->name ?? 'Bimbingan Teknis SIRENATA';
                    $eventTitle = $ev->display_event_name ?: $courseName;
                    $waveName = $ev->formatted_wave_subtitle;
                    $eventDateObj = $ev->start_date ?? now();
                    $regEnd = $ev->registration_end_at
                        ? $ev->registration_end_at->locale('id')->translatedFormat('d F Y')
                        : 'sesuai jadwal katalog';

                    $lowerTitle = strtolower($courseName . ' ' . $eventTitle);
                    $division = str_contains($lowerTitle, 'mikro')
                        ? 'Tim Mikro'
                        : ((str_contains($lowerTitle, 'ipk') || str_contains($lowerTitle, 'analisis') || str_contains($lowerTitle, 'indeks'))
                            ? 'Analisis Ketenagakerjaan'
                            : 'Tim Makro');

                    $execType = strtolower((string) ($ev->execution_type ?? 'online'));
                    $locationLabel = match ($execType) {
                        'offline' => $ev->location_name ?: 'Tatap Muka',
                        'hybrid'  => 'Hybrid (Zoom & Tatap Muka)',
                        default   => 'Daring (Zoom Meeting)',
                    };

                    $agendas->push((object) [
                        'id'         => 'ev-' . $ev->id,
                        'slug'       => 'agenda-gelombang-' . ($idx + 1),
                        'title'      => $eventTitle,
                        'category'   => $division,
                        'item_type'  => 'agenda',
                        'author'     => $division . ' · Pusrenaker',
                        'created_at' => $eventDateObj,
                        'event_date' => $eventDateObj->format('Y-m-d'),
                        'time_label' => '08.30 – 16.00 WIB',
                        'location'   => $locationLabel,
                        'excerpt'    => "Pelaksanaan {$waveName}. Batas pendaftaran hingga {$regEnd}.",
                        'content'    => [
                            "Agenda pelatihan {$eventTitle} ({$waveName}) dilaksanakan melalui {$locationLabel}.",
                            "Batas akhir pendaftaran peserta adalah {$regEnd}. Peserta diharapkan mengikuti seluruh rangkaian pembelajaran mandiri, sesi tatap muka, dan evaluasi akhir sesuai jadwal pada Katalog Pelatihan SIRENATA.",
                        ],
                    ]);
                }
            }
        } catch (\Throwable) {
            // Fallback ke agenda statis Pusrenaker di bawah
        }

        // Agenda kegiatan divisi Pusrenaker mulai bulan berjalan ke depan (untuk demonstrasi load per 10 data saat scroll)
        $baseToday = now()->startOfDay();
        $staticAgendaDefs = [
            [
                'offset'   => 0,
                'slug'     => 'rapat-koordinasi-validasi-rtkd-provinsi',
                'title'    => 'Rapat Koordinasi Validasi Dokumen RTKD Provinsi & Kabupaten/Kota',
                'category' => 'Tim Makro',
                'time'     => '09.00 – 12.00 WIB',
                'location' => 'Daring (Zoom Meeting)',
                'excerpt'  => 'Sinkronisasi dan validasi kelengkapan dokumen Rencana Tenaga Kerja Daerah semester berjalan bersama dinas ketenagakerjaan provinsi.',
                'content'  => [
                    'Tim Makro Pusat Perencanaan Ketenagakerjaan menyelenggarakan rapat koordinasi validasi dokumen Rencana Tenaga Kerja Daerah (RTKD) bersama Admin Instansi Provinsi dan Kabupaten/Kota.',
                    'Agenda mencakup penelaahan proyeksi persediaan dan kebutuhan tenaga kerja daerah serta jadwal pengunggahan dokumen final melalui dashboard SIRENATA.',
                ],
            ],
            [
                'offset'   => 2,
                'slug'     => 'asistensi-penyusunan-rtk-mikro-sektor-manufaktur',
                'title'    => 'Asistensi Penyusunan RTK Mikro bagi Perusahaan Sektor Industri',
                'category' => 'Tim Mikro',
                'time'     => '13.30 – 16.00 WIB',
                'location' => 'Hybrid · Gedung Kemnaker RI',
                'excerpt'  => 'Pendampingan teknis pemetaan formasi jabatan dan proyeksi kebutuhan SDM perusahaan menggunakan instrumen RTK Mikro.',
                'content'  => [
                    'Tim Mikro Pusrenaker mengadakan sesi asistensi teknis penyusunan Rencana Tenaga Kerja Mikro bagi perwakilan HRD dan perencana SDM perusahaan sektor manufaktur dan jasa.',
                    'Peserta akan mempraktikkan pengisian neraca tenaga kerja perusahaan serta pemetaan kesenjangan kompetensi tenaga kerja.',
                ],
            ],
            [
                'offset'   => 5,
                'slug'     => 'diseminasi-hasil-analisis-pasar-kerja-dan-ipk',
                'title'    => 'Diseminasi Hasil Analisis Pasar Kerja & Capaian IPK Daerah',
                'category' => 'Analisis Ketenagakerjaan',
                'time'     => '09.30 – 12.00 WIB',
                'location' => 'Daring (Zoom Meeting)',
                'excerpt'  => 'Pemaparan hasil kajian dinamika pasar kerja nasional serta evaluasi 9 indikator utama Indeks Pembangunan Ketenagakerjaan.',
                'content'  => [
                    'Divisi Analisis Ketenagakerjaan Pusrenaker memaparkan temuan terbaru terkait dinamika penawaran dan permintaan tenaga kerja serta tren produktivitas sektoral di berbagai wilayah Indonesia.',
                    'Kegiatan ini terbuka bagi perencana daerah, akademisi, dan praktisi ketenagakerjaan sebagai rujukan penyusunan rekomendasi kebijakan daerah.',
                ],
            ],
            [
                'offset'   => 8,
                'slug'     => 'klinik-konsultasi-metodologi-proyeksi-ketenagakerjaan',
                'title'    => 'Klinik Konsultasi Metodologi Proyeksi & Indikator Ketenagakerjaan',
                'category' => 'Analisis Ketenagakerjaan',
                'time'     => '10.00 – 15.00 WIB',
                'location' => 'Pusrenaker · Kemnaker RI',
                'excerpt'  => 'Sesi konsultasi terbuka mengenai pengolahan data Sakernas, penghitungan elastisitas kesempatan kerja, dan penyusunan indikator IPK.',
                'content'  => [
                    'Klinik konsultasi ini memfasilitasi aparatur perencana daerah yang membutuhkan pendampingan langsung dalam pengolahan data ketenagakerjaan dan penyusunan proyeksi sektoral.',
                    'Seluruh bahan paparan dan template lembar kerja dapat diunduh melalui menu Perpustakaan Digital SIRENATA.',
                ],
            ],
            [
                'offset'   => 11,
                'slug'     => 'desk-verifikasi-rtk-makro-wilayah-sumatera-kalimantan',
                'title'    => 'Desk Verifikasi Dokumen RTK Makro Wilayah Sumatera & Kalimantan',
                'category' => 'Tim Makro',
                'time'     => '08.30 – 16.00 WIB',
                'location' => 'Daring (Zoom Meeting)',
                'excerpt'  => 'Penelaahan teknis rancangan dokumen RTK Makro provinsi dan kabupaten/kota wilayah Sumatera serta Kalimantan.',
                'content'  => [
                    'Tim Makro melaksanakan desk verifikasi untuk memastikan konsistensi data angkatan kerja, PDRB sektoral, dan target penyerapan tenaga kerja daerah.',
                ],
            ],
            [
                'offset'   => 14,
                'slug'     => 'workshop-pemetaan-kebutuhan-kompetensi-rtk-mikro',
                'title'    => 'Workshop Pemetaan Kebutuhan Kompetensi & Formasi Jabatan RTK Mikro',
                'category' => 'Tim Mikro',
                'time'     => '09.00 – 15.00 WIB',
                'location' => 'Hybrid · Gedung Kemnaker RI',
                'excerpt'  => 'Pelatihan praktis pemetaan profil kompetensi jabatan dan penyusunan proyeksi kebutuhan SDM perusahaan menengah-besar.',
                'content'  => [
                    'Workshop ini membekali praktisi SDM perusahaan dan pembina daerah dengan langkah operasional pemetaan jabatan serta pelaporan RTK Mikro melalui SIRENATA.',
                ],
            ],
            [
                'offset'   => 18,
                'slug'     => 'forum-sinkronisasi-data-indeks-pembangunan-ketenagakerjaan',
                'title'    => 'Forum Sinkronisasi Data Indeks Pembangunan Ketenagakerjaan Nasional',
                'category' => 'Analisis Ketenagakerjaan',
                'time'     => '09.00 – 12.30 WIB',
                'location' => 'Daring (Zoom Meeting)',
                'excerpt'  => 'Rekonsiliasi indikator pembentuk IPK lintas kementerian/lembaga dan dinas ketenagakerjaan provinsi.',
                'content'  => [
                    'Forum sinkronisasi memastikan kelengkapan dan kesesuaian data 9 indikator utama IPK sebagai dasar evaluasi pembangunan ketenagakerjaan tahun berjalan.',
                ],
            ],
            [
                'offset'   => 21,
                'slug'     => 'monitoring-evaluasi-implementasi-rtkd-wilayah-timur',
                'title'    => 'Monitoring & Evaluasi Implementasi RTKD Wilayah Tengah & Timur',
                'category' => 'Tim Makro',
                'time'     => '09.00 – 14.00 WIB',
                'location' => 'Daring (Zoom Meeting)',
                'excerpt'  => 'Evaluasi capaian implementasi dokumen Rencana Tenaga Kerja Daerah serta identifikasi kendala pelaporan di daerah.',
                'content'  => [
                    'Tim Makro bersama pemerintah daerah wilayah tengah dan timur meninjau progres pelaksanaan program ketenagakerjaan yang tertuang dalam dokumen RTKD.',
                ],
            ],
            [
                'offset'   => 25,
                'slug'     => 'sosialisasi-pedoman-rtk-mikro-sektor-logistik-dan-jasa',
                'title'    => 'Sosialisasi Pedoman RTK Mikro Sektor Logistik, Perdagangan & Jasa',
                'category' => 'Tim Mikro',
                'time'     => '13.00 – 16.00 WIB',
                'location' => 'Daring (Zoom Meeting)',
                'excerpt'  => 'Pengenalan pedoman teknis perencanaan tenaga kerja mikro bagi perusahaan sektor logistik, ritel, dan layanan digital.',
                'content'  => [
                    'Sosialisasi membahas adaptasi perencanaan tenaga kerja mikro terhadap dinamika sektor logistik, perdagangan, dan jasa berbasis digital.',
                ],
            ],
            [
                'offset'   => 29,
                'slug'     => 'bedah-kajian-proyeksi-tenaga-kerja-ekonomi-hijau',
                'title'    => 'Bedah Kajian Proyeksi Kebutuhan Tenaga Kerja Ekonomi Hijau & Digital',
                'category' => 'Analisis Ketenagakerjaan',
                'time'     => '09.30 – 12.00 WIB',
                'location' => 'Hybrid · Pusrenaker Kemnaker RI',
                'excerpt'  => 'Diskusi hasil riset kebutuhan talenta baru pada sektor energi terbarukan, ekonomi hijau, dan transformasi digital.',
                'content'  => [
                    'Divisi Analisis Ketenagakerjaan memaparkan proyeksi kebutuhan kompetensi masa depan untuk mendukung penyelarasan kurikulum pelatihan dan kebijakan perencanaan nasional.',
                ],
            ],
            [
                'offset'   => 34,
                'slug'     => 'bimbingan-teknis-penyusunan-neraca-tenaga-kerja-daerah',
                'title'    => 'Bimbingan Teknis Penyusunan Neraca Tenaga Kerja Daerah Tahun 2027',
                'category' => 'Tim Makro',
                'time'     => '08.30 – 16.00 WIB',
                'location' => 'Daring (Zoom Meeting)',
                'excerpt'  => 'Pembekalan teknis penyusunan neraca penawaran dan kebutuhan tenaga kerja daerah sebagai bahan perencanaan tahun berikutnya.',
                'content'  => [
                    'Bimbingan teknis ini membantu aparatur perencana daerah menyusun proyeksi neraca tenaga kerja secara akurat berbasis data sektoral terkini.',
                ],
            ],
            [
                'offset'   => 39,
                'slug'     => 'pendampingan-pelaporan-rtk-mikro-bumn-dan-swasta',
                'title'    => 'Pendampingan Pelaporan RTK Mikro bagi Perusahaan BUMN & Swasta',
                'category' => 'Tim Mikro',
                'time'     => '09.00 – 15.00 WIB',
                'location' => 'Daring (Zoom Meeting)',
                'excerpt'  => 'Asistensi tata cara pengisian, verifikasi, dan pelaporan berkala dokumen RTK Mikro perusahaan melalui portal SIRENATA.',
                'content'  => [
                    'Tim Mikro memberikan pendampingan langsung terkait format baku dokumen RTK Mikro dan mekanisme integrasi data perusahaan.',
                ],
            ],
        ];

        $staticAgendas = collect($staticAgendaDefs)->map(function (array $def, int $idx) use ($baseToday) {
            $d = $baseToday->copy()->addDays($def['offset']);

            return (object) [
                'id'         => 'ag-' . ($idx + 1),
                'slug'       => $def['slug'],
                'title'      => $def['title'],
                'category'   => $def['category'],
                'item_type'  => 'agenda',
                'author'     => $def['category'] . ' · Pusrenaker',
                'created_at' => $d,
                'event_date' => $d->format('Y-m-d'),
                'time_label' => $def['time'],
                'location'   => $def['location'],
                'excerpt'    => $def['excerpt'],
                'content'    => $def['content'],
            ];
        });

        // Hanya tampilkan agenda mulai bulan berjalan ke depan (bulan sebelumnya tidak ditampilkan)
        $todayStr = now()->format('Y-m-d');
        $mergedAgendas = $agendas
            ->concat($staticAgendas)
            ->filter(fn ($item) => (string) ($item->event_date ?? '') >= $monthStartStr)
            ->sort(function ($a, $b) use ($todayStr) {
                $aUpcoming = ($a->event_date ?? '') >= $todayStr;
                $bUpcoming = ($b->event_date ?? '') >= $todayStr;
                if ($aUpcoming !== $bUpcoming) {
                    return $aUpcoming ? -1 : 1;
                }
                return strcmp((string) $a->event_date, (string) $b->event_date);
            })
            ->values();

        return [
            'news'          => $news,
            'announcements' => $mergedAgendas,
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
