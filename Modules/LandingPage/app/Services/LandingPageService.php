<?php

namespace Modules\LandingPage\Services;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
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
     * Daftar resmi divisi Pusrenaker untuk kategori berita SIRENATA.
     */
    public function getNewsCategories(): array
    {
        return [
            'Tim Makro',
            'Analisis Ketenagakerjaan',
            'Tim Mikro',
        ];
    }

    /**
     * Hitung jumlah berita untuk masing-masing kategori divisi Pusrenaker.
     */
    public function getNewsCategoryCounts(): array
    {
        $grouped = $this->getAllNews()->groupBy('category');
        $counts = [];
        foreach ($this->getNewsCategories() as $cat) {
            $counts[$cat] = $grouped->get($cat, collect())->count();
        }

        return $counts;
    }

    /**
     * Ambil daftar berita terpopuler berdasarkan jumlah dibaca (views) tertinggi.
     */
    public function getPopularNews(int $limit = 5): Collection
    {
        return $this->getAllNews()
            ->sortByDesc(fn ($item) => (int) ($item->views ?? 0))
            ->take($limit)
            ->values();
    }

    /**
     * Seluruh koleksi berita Pusrenaker / SIRENATA.
     */
    public function getAllNews(): Collection
    {
        return collect([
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
                    'Dengan pembekalan yang terstruktur, setiap daerah diharapkan mampu membaca capaian pembangunan ketenagakerjaan secara objektif dan merumuskan intervensi program yang tepat sasaran.',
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
                    'Hasil pemetaan RTK Mikro yang dilaporkan secara berkala turut membantu pemerintah memetakan kebutuhan pelatihan vokasi yang relevan dengan permintaan nyata dunia usaha.',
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
                    'Langkah ini menjadi bagian dari upaya jangka panjang menyelaraskan RPJMD, RTKD, serta kebijakan perluasan kesempatan kerja antarwilayah.',
                ],
            ],
            (object) [
                'id'         => 5,
                'slug'       => 'kajian-dinamika-pasar-kerja-dan-transformasi-ekonomi-hijau-2026',
                'title'      => 'Kajian Dinamika Pasar Kerja dan Kebutuhan Talenta Ekonomi Hijau Indonesia 2026',
                'category'   => 'Analisis Ketenagakerjaan',
                'item_type'  => 'news',
                'author'     => 'Analisis Ketenagakerjaan · Pusrenaker',
                'image'      => asset('images/gedung_kemnaker_bg.webp'),
                'views'      => 612,
                'created_at' => now()->subDays(18),
                'excerpt'    => 'Divisi Analisis Ketenagakerjaan memetakan sektor pertumbuhan baru yang mendorong permintaan tenaga kerja berketerampilan hijau dan digital.',
                'content'    => [
                    'Transisi menuju ekonomi rendah karbon dan percepatan digitalisasi industri menciptakan kebutuhan jabatan baru di bidang energi terbarukan, efisiensi manufaktur, serta layanan berbasis data.',
                    'Kajian yang disusun Divisi Analisis Ketenagakerjaan Pusrenaker merangkum tren penyerapan tenaga kerja per sektor sekaligus rekomendasi penyesuaian kurikulum pelatihan kerja nasional.',
                    'Ringkasan eksekutif dan bahan paparan kajian kini tersedia bagi seluruh pengguna terdaftar di Perpustakaan Digital SIRENATA.',
                ],
            ],
            (object) [
                'id'         => 6,
                'slug'       => 'pendampingan-penyusunan-rtk-mikro-perusahaan-sektor-logistik',
                'title'      => 'Pendampingan Teknis Penyusunan RTK Mikro bagi Perusahaan Sektor Logistik dan Jasa',
                'category'   => 'Tim Mikro',
                'item_type'  => 'news',
                'author'     => 'Tim Mikro · Pusrenaker',
                'image'      => asset('images/onboarding_swasta_bg.jpg'),
                'views'      => 488,
                'created_at' => now()->subDays(22),
                'excerpt'    => 'Tim Mikro Pusrenaker memfasilitasi penyusunan analisis beban kerja dan formasi jabatan bagi pelaku industri logistik dan layanan modern.',
                'content'    => [
                    'Pertumbuhan sektor logistik, pergudangan, dan layanan digital menuntut perusahaan memiliki perencanaan kebutuhan pegawai yang adaptif terhadap fluktuasi permintaan.',
                    'Dalam sesi pendampingan teknis, Tim Mikro memaparkan langkah praktis penyusunan profil kompetensi jabatan, analisis rasio produktivitas, serta mekanisme pelaporan dokumen RTK Mikro.',
                    'Perusahaan peserta juga dibekali akses simulasi template lembar kerja yang dapat langsung diterapkan pada unit SDM masing-masing.',
                ],
            ],
            (object) [
                'id'         => 7,
                'slug'       => 'sinkronisasi-data-rtkd-provinsi-dan-kabupaten-kota-wilayah-timur',
                'title'      => 'Sinkronisasi Data RTKD Provinsi dan Kabupaten/Kota Wilayah Tengah dan Timur',
                'category'   => 'Tim Makro',
                'item_type'  => 'news',
                'author'     => 'Tim Makro · Pusrenaker',
                'image'      => asset('storage/course-images/ilustrasi-perencana-tenaga-kerja.jpg'),
                'views'      => 431,
                'created_at' => now()->subDays(27),
                'excerpt'    => 'Forum koordinasi lintas daerah memperkuat konsistensi indikator demografi, angkatan kerja, dan target penyerapan tenaga kerja daerah.',
                'content'    => [
                    'Tim Makro Pusrenaker menggelar forum sinkronisasi bersama perwakilan dinas ketenagakerjaan provinsi dan kabupaten/kota wilayah tengah dan timur Indonesia.',
                    'Kegiatan berfokus pada penyelarasan sumber data kependudukan, proyeksi PDRB sektoral, serta standardisasi format dokumen RTKD yang diunggah melalui portal SIRENATA.',
                    'Melalui konsolidasi data yang konsisten, pemantauan capaian perencanaan ketenagakerjaan nasional dapat dilakukan lebih cepat dan transparan.',
                ],
            ],
            (object) [
                'id'         => 8,
                'slug'       => 'evaluasi-sembilan-indikator-utama-ipk-semester-berjalan',
                'title'      => 'Evaluasi Sembilan Indikator Utama Indeks Pembangunan Ketenagakerjaan Semester Berjalan',
                'category'   => 'Analisis Ketenagakerjaan',
                'item_type'  => 'news',
                'author'     => 'Analisis Ketenagakerjaan · Pusrenaker',
                'image'      => asset('storage/course-images/ilustrasi-pekerja-industri.jpg'),
                'views'      => 546,
                'created_at' => now()->subDays(33),
                'excerpt'    => 'Pemantauan berkala indikator IPK membantu daerah mengidentifikasi dimensi prioritas peningkatan kualitas dan perlindungan tenaga kerja.',
                'content'    => [
                    'Indeks Pembangunan Ketenagakerjaan (IPK) menjadi tolok ukur komprehensif untuk menilai keberhasilan pembangunan ketenagakerjaan di tingkat nasional maupun provinsi.',
                    'Divisi Analisis Ketenagakerjaan memfasilitasi telaah sembilan dimensi utama mulai dari perencanaan tenaga kerja, penduduk dan tenaga kerja, kesempatan kerja, hingga jaminan sosial tenaga kerja.',
                    'Hasil evaluasi digunakan sebagai masukan strategis bagi penyusunan rencana kerja pemerintah daerah pada periode berikutnya.',
                ],
            ],
            (object) [
                'id'         => 9,
                'slug'       => 'panduan-pemetaan-kompetensi-sdm-industri-manufaktur-berbasis-rtk-mikro',
                'title'      => 'Panduan Pemetaan Kompetensi SDM Industri Manufaktur Berbasis Instrumen RTK Mikro',
                'category'   => 'Tim Mikro',
                'item_type'  => 'news',
                'author'     => 'Tim Mikro · Pusrenaker',
                'image'      => asset('storage/course-images/ilustrasi-tenaga-kerja-terampil.jpg'),
                'views'      => 394,
                'created_at' => now()->subDays(40),
                'excerpt'    => 'Instrumen RTK Mikro membantu perusahaan menyelaraskan rencana rekrutmen, pelatihan internal, dan pengembangan karier tenaga kerja.',
                'content'    => [
                    'Perubahan teknologi produksi di sektor manufaktur memerlukan pemetaan ulang kesenjangan kompetensi tenaga kerja secara berkala agar produktivitas perusahaan tetap terjaga.',
                    'Tim Mikro Pusrenaker menerbitkan panduan operasional yang memadukan standar kompetensi kerja nasional dengan proyeksi formasi jabatan lima tahunan di tingkat perusahaan.',
                    'Panduan lengkap beserta contoh studi kasus dapat dipelajari melalui kursus daring RTK Mikro pada LMS SIRENATA.',
                ],
            ],
        ]);
    }

    /**
     * Ambil daftar berita terpaginasi dengan dukungan filter divisi Pusrenaker & pencarian.
     */
    public function getPaginatedNews(?string $category = null, ?string $search = null, int $perPage = 6, int $page = 1): LengthAwarePaginator
    {
        $items = $this->getAllNews();

        $category = trim((string) $category);
        if ($category !== '' && in_array($category, $this->getNewsCategories(), true)) {
            $items = $items->filter(fn ($item) => $item->category === $category);
        }

        $search = trim((string) $search);
        if ($search !== '') {
            $q = mb_strtolower($search);
            $items = $items->filter(fn ($item) => str_contains(mb_strtolower((string) ($item->title ?? '')), $q));
        }

        $items = $items->values();
        $total = $items->count();
        $page = max(1, $page);
        $slice = $items->forPage($page, $perPage)->values();

        return new LengthAwarePaginator(
            $slice,
            $total,
            $perPage,
            $page,
            [
                'path'  => request()->url(),
                'query' => request()->query(),
            ]
        );
    }

    /**
     * Ambil detail 1 berita berdasarkan slug beserta berita terkait & terbaru.
     */
    public function getNewsDetail(string $slug): ?array
    {
        $all = $this->getAllNews();
        $article = $all->firstWhere('slug', $slug);

        if (! $article) {
            return null;
        }

        $sameDivision = $all
            ->filter(fn ($item) => $item->slug !== $slug && $item->category === $article->category);

        $others = $all
            ->filter(fn ($item) => $item->slug !== $slug && $item->category !== $article->category);

        $related = $sameDivision->concat($others)->take(4)->values();

        return [
            'article'    => $article,
            'related'    => $related,
            'categories' => $this->getNewsCategories(),
        ];
    }

    /**
     * Data berita & agenda kegiatan Pusrenaker untuk landing page SIRENATA.
     * Kategori berita menggunakan divisi Pusrenaker: Tim Makro, Tim Mikro, dan Analisis Ketenagakerjaan.
     */
    private function getNewsAndAnnouncementsData(): array
    {
        $news = $this->getAllNews()->take(4)->values();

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
     * Ambil data lengkap untuk halaman khusus Galeri (/galeri).
     */
    public function getGalleryPageData(string $categorySlug = 'semua', string $sort = 'terbaru'): array
    {
        $galleryData = $this->getVideoAndGalleryData();
        $allPhotos = collect($galleryData['galleries']['all'] ?? [])->values();
        $categories = collect($galleryData['galleries']['categories'] ?? [])->values();

        $normalizedSlug = Str::slug($categorySlug);
        $validSlugs = $categories->pluck('slug')->all();
        if ($normalizedSlug === '' || $normalizedSlug === 'semua' || ! in_array($normalizedSlug, $validSlugs, true)) {
            $normalizedSlug = 'semua';
        }

        return [
            'videoProfile'   => $galleryData['videoProfile'],
            'categories'     => $categories,
            'allPhotos'      => $allPhotos,
            'activeCategory' => $normalizedSlug,
            'activeSort'     => in_array($sort, ['terbaru', 'terpopuler'], true) ? $sort : 'terbaru',
            'totalPhotos'    => $allPhotos->count(),
            'coverAllImage'  => $allPhotos->first()?->image ?? asset('images/gedung_kemnaker_bg.webp'),
        ];
    }

    /**
     * Data video & galeri kegiatan untuk landing page dan halaman khusus Galeri SIRENATA.
     */
    private function getVideoAndGalleryData(): array
    {
        $videoProfile = (object) [
            'title'       => 'Mengenal Ekosistem SIRENATA Kemnaker RI',
            'description' => 'Saksikan pengenalan singkat layanan perencanaan tenaga kerja nasional, bimbingan teknis berbasis gelombang, dan integrasi data ketenagakerjaan daerah.',
            'video_url'   => asset('images/contoh_video.mp4'),
            'poster_url'  => null,
            'bg_url'      => asset('images/onboarding_instansi_bg.jpg'),
        ];

        $rawPhotos = [
            [
                'id'          => 1,
                'title'       => 'Koordinasi Tim Perencana Ketenagakerjaan Daerah',
                'category'    => 'Perencanaan RTK',
                'description' => 'Sesi telaah data proyeksi angkatan kerja dan penyusunan dokumen RTK Makro bersama analis ketenagakerjaan.',
                'image'       => asset('storage/course-images/ilustrasi-perencana-tenaga-kerja.jpg'),
                'days_ago'    => 2,
                'likes'       => 84,
                'aspect'      => 'aspect-[4/3]',
            ],
            [
                'id'          => 2,
                'title'       => 'Kolaborasi Tenaga Kerja Industri & Manufaktur',
                'category'    => 'Tenaga Kerja',
                'description' => 'Dokumentasi pendayagunaan tenaga kerja teknis dan pemantauan produktivitas di sektor industri modern.',
                'image'       => asset('storage/course-images/ilustrasi-pekerja-industri.jpg'),
                'days_ago'    => 4,
                'likes'       => 112,
                'aspect'      => 'aspect-[4/5]',
            ],
            [
                'id'          => 3,
                'title'       => 'Penguatan Kompetensi Tenaga Kerja Terampil',
                'category'    => 'Bimtek & Vokasi',
                'description' => 'Keselarasan standar kompetensi vokasi dan kebutuhan industri pada sektor manufaktur serta logistik.',
                'image'       => asset('storage/course-images/ilustrasi-tenaga-kerja-terampil.jpg'),
                'days_ago'    => 6,
                'likes'       => 96,
                'aspect'      => 'aspect-square',
            ],
            [
                'id'          => 4,
                'title'       => 'Sinergi Instansi Pemerintah Pusat & Daerah',
                'category'    => 'Perencanaan RTK',
                'description' => 'Penguatan tata kelola data ketenagakerjaan lintas instansi pemerintah melalui sistem terintegrasi.',
                'image'       => asset('images/onboarding_instansi_bg.jpg'),
                'days_ago'    => 9,
                'likes'       => 73,
                'aspect'      => 'aspect-[4/5]',
            ],
            [
                'id'          => 5,
                'title'       => 'Kemitraan Sektor Swasta & Perencanaan Mikro',
                'category'    => 'Tenaga Kerja',
                'description' => 'Pemetaan kebutuhan tenaga kerja perusahaan dan sektor korporasi untuk mendukung pertumbuhan ekonomi.',
                'image'       => asset('images/onboarding_swasta_bg.jpg'),
                'days_ago'    => 12,
                'likes'       => 65,
                'aspect'      => 'aspect-[4/3]',
            ],
            [
                'id'          => 6,
                'title'       => 'Pembelajaran Daring & Bimbingan Teknis SIRENATA',
                'category'    => 'Bimtek & Vokasi',
                'description' => 'Pelaksanaan pelatihan daring terstruktur dengan evaluasi komprehensif dan penerbitan e-Sertifikat.',
                'image'       => asset('images/login.jpg'),
                'days_ago'    => 15,
                'likes'       => 128,
                'aspect'      => 'aspect-[4/5]',
            ],
            [
                'id'          => 7,
                'title'       => 'Gedung Kementerian Ketenagakerjaan Republik Indonesia',
                'category'    => 'Perencanaan RTK',
                'description' => 'Pusat koordinasi kebijakan ketenagakerjaan nasional dan pengembangan platform SIRENATA Kemnaker RI.',
                'image'       => asset('images/gedung_kemnaker_bg.webp'),
                'days_ago'    => 18,
                'likes'       => 145,
                'aspect'      => 'aspect-[16/10]',
            ],
            [
                'id'          => 8,
                'title'       => 'Sesi Tatap Muka Daring Bimbingan Teknis Gelombang I',
                'category'    => 'Bimtek & Vokasi',
                'description' => 'Diskusi interaktif antara narasumber Pusrenaker dan aparatur dinas ketenagakerjaan seluruh Indonesia.',
                'image'       => asset('storage/zoom-proofs/demo_zoom_bimtek_screenshot.jpg'),
                'days_ago'    => 21,
                'likes'       => 91,
                'aspect'      => 'aspect-[4/3]',
            ],
            [
                'id'          => 9,
                'title'       => 'Asistensi Keselamatan & Produktivitas Tenaga Kerja',
                'category'    => 'Tenaga Kerja',
                'description' => 'Pemetaan kebutuhan SDM terampil dan standar operasional di lingkungan manufaktur berteknologi tinggi.',
                'image'       => asset('images/cta_pekerja_bg.webp'),
                'days_ago'    => 25,
                'likes'       => 78,
                'aspect'      => 'aspect-square',
            ],
            [
                'id'          => 10,
                'title'       => 'Forum Sinkronisasi Data Proyeksi RTK Daerah',
                'category'    => 'Perencanaan RTK',
                'description' => 'Rekonsiliasi indikator pasar kerja dan proyeksi kesempatan kerja lintas provinsi dan kabupaten/kota.',
                'image'       => asset('storage/course-images/ilustrasi-perencana-tenaga-kerja.jpg'),
                'days_ago'    => 29,
                'likes'       => 59,
                'aspect'      => 'aspect-[4/5]',
            ],
            [
                'id'          => 11,
                'title'       => 'Pendampingan Teknis Penyusunan RTK Mikro Industri',
                'category'    => 'Tenaga Kerja',
                'description' => 'Kolaborasi praktisi SDM perusahaan dalam menyusun proyeksi formasi jabatan lima tahunan.',
                'image'       => asset('storage/course-images/ilustrasi-tenaga-kerja-terampil.jpg'),
                'days_ago'    => 33,
                'likes'       => 67,
                'aspect'      => 'aspect-[4/3]',
            ],
            [
                'id'          => 12,
                'title'       => 'Evaluasi & Sertifikasi Kompetensi Peserta Bimtek',
                'category'    => 'Bimtek & Vokasi',
                'description' => 'Rangkaian evaluasi akhir dan penilaian capaian pembelajaran peserta pelatihan daring SIRENATA.',
                'image'       => asset('images/onboarding_instansi_bg.jpg'),
                'days_ago'    => 38,
                'likes'       => 82,
                'aspect'      => 'aspect-square',
            ],
        ];

        $allPhotos = collect($rawPhotos)->map(function (array $p) {
            $dateObj = now()->subDays($p['days_ago']);

            return (object) [
                'id'            => $p['id'],
                'title'         => $p['title'],
                'category'      => $p['category'],
                'category_slug' => Str::slug($p['category']),
                'description'   => $p['description'],
                'image'         => $p['image'],
                'date'          => $dateObj->locale('id')->translatedFormat('d F Y'),
                'timestamp'     => $dateObj->timestamp,
                'likes'         => $p['likes'],
                'aspect'        => $p['aspect'],
            ];
        })->values();

        // Ambil 3 kategori unik pertama (persis pola 3 kartu kategori + 1 kartu "Lihat Galeri" pada referensi)
        $categories = $allPhotos->groupBy('category')->map(function ($items, $catName) {
            $first = $items->first();
            return (object) [
                'category'    => $catName,
                'slug'        => Str::slug($catName),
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
