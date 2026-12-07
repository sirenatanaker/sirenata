<?php

namespace Modules\LandingPage\Services;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Modules\LandingPage\Models\LandingGalleryItem;
use Modules\LandingPage\Models\LandingGalleryVideo;
use Modules\LandingPage\Models\LandingNews;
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
     * Daftar kategori berita SIRENATA (divisi resmi Pusrenaker + kategori dinamis dari DB).
     */
    public function getNewsCategories(): array
    {
        $defaults = LandingNews::DEFAULT_CATEGORIES;

        try {
            if (Schema::hasTable('landing_news')) {
                $dbCats = LandingNews::published()
                    ->select('category')
                    ->distinct()
                    ->pluck('category')
                    ->filter()
                    ->all();

                return array_values(array_unique(array_merge($defaults, $dbCats)));
            }
        } catch (\Throwable) {
            // Fallback ke default
        }

        return $defaults;
    }

    /**
     * Hitung jumlah berita terpublikasi untuk masing-masing kategori.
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
     * Seluruh koleksi berita SIRENATA yang berstatus Dipublikasikan (dari database).
     */
    public function getAllNews(): Collection
    {
        try {
            if (Schema::hasTable('landing_news')) {
                return LandingNews::published()
                    ->orderByDesc('published_at')
                    ->orderByDesc('id')
                    ->get()
                    ->map(fn (LandingNews $item) => $this->transformNewsModel($item))
                    ->values();
            }
        } catch (\Throwable) {
            // Fallback bila tabel belum tersedia
        }

        return collect();
    }

    /**
     * Normalisasi model LandingNews ke objek tampilan publik.
     */
    private function transformNewsModel(LandingNews $item): object
    {
        $authorName = filled($item->author_name) ? (string) $item->author_name : 'Pusrenaker · SIRENATA';
        $words = preg_split('/\s+/', trim($authorName)) ?: [];
        $initials = count($words) >= 2
            ? mb_strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1))
            : mb_strtoupper(mb_substr($authorName, 0, 2));

        $plainText = trim(preg_replace('/\s+/', ' ', strip_tags((string) $item->content)) ?? '');
        $wordCount = $plainText === '' ? 0 : str_word_count($plainText);
        $readMinutes = max(1, (int) ceil($wordCount / 200));

        $tagsList = collect(explode(',', (string) ($item->tags ?? '')))
            ->map(fn ($t) => trim($t))
            ->filter()
            ->values()
            ->all();

        return (object) [
            'id'              => $item->id,
            'slug'            => $item->slug,
            'title'           => $item->title,
            'category'        => $item->category,
            'item_type'       => 'news',
            'author'          => $authorName,
            'author_initials' => $initials ?: 'SR',
            'image'           => $item->image_url,
            'views'           => (int) $item->views,
            'tags'            => $item->tags,
            'tags_list'       => $tagsList,
            'status'          => $item->status,
            'is_draft'        => ! $item->isPublished(),
            'created_at'      => $item->display_date,
            'excerpt'         => $item->display_excerpt,
            'content_html'    => (string) $item->content,
            'read_minutes'    => $readMinutes,
        ];
    }

    /**
     * Ambil daftar berita terpaginasi dengan dukungan filter kategori, pencarian, penulis, & tag.
     */
    public function getPaginatedNews(
        ?string $category = null,
        ?string $search = null,
        int $perPage = 6,
        int $page = 1,
        ?string $author = null,
        ?string $tag = null
    ): LengthAwarePaginator {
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

        $author = trim((string) $author);
        if ($author !== '') {
            $a = mb_strtolower($author);
            $items = $items->filter(fn ($item) => mb_strtolower((string) ($item->author ?? '')) === $a);
        }

        $tag = trim((string) $tag);
        if ($tag !== '') {
            $t = mb_strtolower($tag);
            $items = $items->filter(function ($item) use ($t) {
                foreach ($item->tags_list ?? [] as $itemTag) {
                    if (mb_strtolower((string) $itemTag) === $t) {
                        return true;
                    }
                }
                return false;
            });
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
     * Ambil detail 1 berita berdasarkan slug beserta berita terkait, terpopuler, & penulis lainnya.
     */
    public function getNewsDetail(string $slug, bool $allowDraftPreview = false): ?array
    {
        if (! Schema::hasTable('landing_news')) {
            return null;
        }

        $model = LandingNews::query()
            ->where('slug', $slug)
            ->when(! $allowDraftPreview, fn ($q) => $q->published())
            ->first();

        if (! $model) {
            return null;
        }

        // Tambah hitungan tayangan sekali per sesi untuk artikel terpublikasi
        if ($model->isPublished()) {
            $sessionKey = 'viewed_landing_news_' . $model->id;
            if (! session()->has($sessionKey)) {
                $model->increment('views');
                $model->refresh();
                session()->put($sessionKey, true);
            }
        }

        $article = $this->transformNewsModel($model);
        $all = $this->getAllNews();
        $otherNews = $all->filter(fn ($item) => $item->slug !== $slug)->values();

        // Artikel terkait: prioritaskan kategori sama, lalu berita lain (maks 3)
        $sameDivision = $otherNews->filter(fn ($item) => $item->category === $article->category);
        $differentDivision = $otherNews->filter(fn ($item) => $item->category !== $article->category);
        $related = $sameDivision->concat($differentDivision)->take(3)->values();

        // Berita terpopuler selain artikel aktif (maks 3)
        $popular = $otherNews
            ->sortByDesc(fn ($item) => (int) ($item->views ?? 0))
            ->take(3)
            ->values();

        // Penulis / Tim lainnya (maks 4)
        $otherAuthors = $all
            ->groupBy('author')
            ->map(fn ($group, $name) => (object) [
                'name'  => $name,
                'count' => $group->count(),
            ])
            ->filter(fn ($a) => $a->name !== $article->author)
            ->sortByDesc('count')
            ->take(4)
            ->values();

        return [
            'article'      => $article,
            'related'      => $related,
            'popular'      => $popular,
            'otherAuthors' => $otherAuthors,
            'categories'   => $this->getNewsCategories(),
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
        $categories = collect($galleryData['galleries']['allCategories'] ?? $galleryData['galleries']['categories'] ?? [])->values();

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
     * Data video utama & galeri kegiatan dari database untuk landing page dan /galeri.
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

        try {
            if (Schema::hasTable('landing_gallery_videos')) {
                $dbVideo = LandingGalleryVideo::query()
                    ->where('is_active', true)
                    ->latest('id')
                    ->first();

                if ($dbVideo) {
                    $videoProfile = (object) [
                        'title'       => $dbVideo->title,
                        'description' => $dbVideo->description ?? '',
                        'video_url'   => $dbVideo->video_url,
                        'poster_url'  => null,
                        'bg_url'      => asset('images/onboarding_instansi_bg.jpg'),
                    ];
                }
            }
        } catch (\Throwable) {
            // Fallback ke default video
        }

        $allPhotos = collect();
        try {
            if (Schema::hasTable('landing_gallery_items')) {
                $allPhotos = LandingGalleryItem::published()
                    ->orderByDesc('taken_at')
                    ->orderByDesc('id')
                    ->get()
                    ->map(function (LandingGalleryItem $item) {
                        $dateObj = $item->taken_at ?? $item->created_at ?? now();

                        return (object) [
                            'id'            => $item->id,
                            'title'         => $item->category,
                            'category'      => $item->category,
                            'category_slug' => $item->category_slug ?: Str::slug($item->category),
                            'description'   => '',
                            'image'         => $item->image_url,
                            'date'          => $dateObj->locale('id')->translatedFormat('d F Y'),
                            'timestamp'     => $dateObj->timestamp,
                            'likes'         => (int) $item->likes,
                            'aspect'        => $item->aspect ?: 'aspect-[4/3]',
                        ];
                    })
                    ->values();
            }
        } catch (\Throwable) {
            $allPhotos = collect();
        }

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
                'categories'    => $categories->take(3),
                'allCategories' => $categories,
                'fourthImage'   => $allPhotos->get(3)?->image ?? $allPhotos->first()?->image,
                'all'           => $allPhotos,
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
