<x-dashboard::layouts.dashboard title="Dashboard Pembelajaran">
    @push('styles')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
        <style>
            #chartScrollContainer::-webkit-scrollbar,
            .custom-scrollbar::-webkit-scrollbar {
                width: 6px;
                height: 6px;
            }
            #chartScrollContainer::-webkit-scrollbar-track,
            .custom-scrollbar::-webkit-scrollbar-track {
                background: #f8fafc;
                border-radius: 4px;
            }
            #chartScrollContainer::-webkit-scrollbar-thumb,
            .custom-scrollbar::-webkit-scrollbar-thumb {
                background: #cbd5e1;
                border-radius: 4px;
            }
            #chartScrollContainer::-webkit-scrollbar-thumb:hover,
            .custom-scrollbar::-webkit-scrollbar-thumb:hover {
                background: #94a3b8;
            }
        </style>
    @endpush

    @php
        $authUser = auth()->user();
        $needsSectorOnboarding = !$profile || (empty($profile->institution_type) && empty($profile->instansi));
        $displayName = trim((string) ($authUser?->profile?->full_name ?: $authUser?->name ?: 'Peserta'));
        $firstName = explode(' ', $displayName)[0];
    @endphp

    <div class="px-3 py-5 sm:px-7 sm:py-7 lg:px-10 lg:py-9 max-w-full mx-auto">

        @php
            $ganttYear = $userEventGantt['year'] ?? now()->year;
            $ganttEvents = $userEventGantt['events'] ?? [];
            $ganttHasEvents = !empty($ganttEvents);
            $ganttTodayLabel = $userEventGantt['today_label'] ?? now()->translatedFormat('d M Y');
            $calCourses = $enrolledCalendar['courses'] ?? [];
            $hasCalCourses = !empty($calCourses);
            $firstCalCourse = $hasCalCourses ? $calCourses[0] : null;
        @endphp

        <!-- ========================================================= -->
        <!-- 1. LAYOUT 2 KOLOM SEIMBANG: KIRI (8) & KANAN (4)          -->
        <!-- ========================================================= -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 sm:gap-8 lg:gap-9 items-start">

            <!-- ===================================================== -->
            <!-- KOLOM KIRI (8 COLS): AGENDA & JADWAL TERSEDIA         -->
            <!-- ===================================================== -->
            <div class="lg:col-span-8 flex flex-col gap-8 sm:gap-9 min-w-0">

                <!-- SECTION KIRI 1: Agenda Pembelajaran Anda (Kalender Kegiatan Pelatihan Terdaftar) -->
                <section class="flex flex-col min-w-0">
                    <header class="relative z-20 mb-6 flex items-center sm:items-end justify-between gap-3 md:grid md:grid-cols-12 md:items-end md:gap-7 shrink-0">
                        <div class="min-w-0 flex-1 md:col-span-7">
                            <h2 class="text-base sm:text-xl font-medium tracking-wide text-slate-800 leading-snug mb-1" style="font-family: 'Oswald', sans-serif;">
                                Agenda Pembelajaran Anda
                            </h2>
                            <p class="max-w-[90%] text-xs sm:text-sm text-slate-500 leading-snug sm:leading-normal">
                                Rangkaian jadwal agenda, tatap muka, dan evaluasi pelatihan aktif anda
                            </p>
                        </div>

                        @if ($hasCalCourses)
                            {{-- Filter Pelatihan Desktop (di Header Kanan) --}}
                            <div id="calCourseDropdown" data-cal-dropdown class="hidden sm:block relative shrink-0 sm:w-[270px] md:col-span-5 md:w-full">
                                <button type="button" data-cal-dropdown-btn aria-haspopup="listbox" aria-expanded="false"
                                    aria-label="Filter pelatihan" title="Filter pelatihan"
                                    class="w-full px-3 py-2 rounded-md border border-slate-200 bg-white shadow-2xs hover:border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#13416B]/20 focus:border-[#13416B] transition-colors flex items-center justify-between gap-2.5 text-left cursor-pointer">
                                    <span class="block min-w-0 flex-1">
                                        <span data-cal-filter-label class="block text-xs font-semibold text-slate-800 leading-snug line-clamp-2"
                                            title="{{ $firstCalCourse['event_name'] ?? $firstCalCourse['course_name'] }}">
                                            {{ $firstCalCourse['event_name'] ?? $firstCalCourse['course_name'] }}
                                        </span>
                                    </span>
                                    <span class="inline-flex items-center shrink-0">
                                        <i data-cal-filter-chevron class="fas fa-chevron-down text-[11px] text-slate-400 transition-transform duration-150"></i>
                                    </span>
                                </button>

                                <div data-cal-dropdown-menu role="listbox"
                                    class="hidden absolute right-0 mt-1.5 w-[300px] md:w-full bg-white rounded-md border border-slate-200 shadow-lg z-40 py-1 max-h-64 overflow-y-auto custom-scrollbar">
                                    @foreach ($calCourses as $cIdx => $cOpt)
                                        <button type="button" role="option" data-cal-course-id="{{ $cOpt['id'] }}"
                                            class="w-full px-3.5 py-2.5 text-left hover:bg-slate-50 transition-colors block cursor-pointer {{ $cIdx === 0 ? 'bg-[#F4F8FE]' : '' }}">
                                            <span class="block text-xs font-semibold text-slate-800 leading-snug line-clamp-2"
                                                title="{{ $cOpt['event_name'] ?? $cOpt['course_name'] }}">
                                                {{ $cOpt['event_name'] ?? $cOpt['course_name'] }}
                                            </span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </header>

                    <div class="bg-white rounded-lg border border-slate-200 shadow-sm min-w-0">
                        @if ($hasCalCourses)
                            {{-- Filter Pelatihan Mobile (Gaya Desktop, di Bagian Atas Dalam Card Kalender) --}}
                            <div class="sm:hidden px-4 pt-4 pb-3.5 border-b border-slate-100">
                                <div data-cal-dropdown class="relative w-full">
                                    <button type="button" data-cal-dropdown-btn aria-haspopup="listbox" aria-expanded="false"
                                        aria-label="Filter pelatihan" title="Filter pelatihan"
                                        class="w-full px-3 py-2 rounded-md border border-slate-200 bg-white shadow-2xs hover:border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#13416B]/20 focus:border-[#13416B] transition-colors flex items-center justify-between gap-2.5 text-left cursor-pointer">
                                        <span class="block min-w-0 flex-1">
                                            <span data-cal-filter-label class="block text-xs font-semibold text-slate-800 leading-snug line-clamp-2"
                                                title="{{ $firstCalCourse['event_name'] ?? $firstCalCourse['course_name'] }}">
                                                {{ $firstCalCourse['event_name'] ?? $firstCalCourse['course_name'] }}
                                            </span>
                                        </span>
                                        <span class="inline-flex items-center shrink-0">
                                            <i data-cal-filter-chevron class="fas fa-chevron-down text-[11px] text-slate-400 transition-transform duration-150"></i>
                                        </span>
                                    </button>

                                    <div data-cal-dropdown-menu role="listbox"
                                        class="hidden absolute left-0 right-0 mt-1.5 w-full bg-white rounded-md border border-slate-200 shadow-lg z-40 py-1 max-h-64 overflow-y-auto custom-scrollbar">
                                        @foreach ($calCourses as $cIdx => $cOpt)
                                            <button type="button" role="option" data-cal-course-id="{{ $cOpt['id'] }}"
                                                class="w-full px-3.5 py-2.5 text-left hover:bg-slate-50 transition-colors block cursor-pointer {{ $cIdx === 0 ? 'bg-[#F4F8FE]' : '' }}">
                                                <span class="block text-xs font-semibold text-slate-800 leading-snug line-clamp-2"
                                                    title="{{ $cOpt['event_name'] ?? $cOpt['course_name'] }}">
                                                    {{ $cOpt['event_name'] ?? $cOpt['course_name'] }}
                                                </span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="p-5 sm:p-6 grid grid-cols-1 md:grid-cols-12 gap-6 sm:gap-7 items-start">
                                {{-- Panel Kiri: Grid Kalender Bulanan --}}
                                <div class="md:col-span-7 min-w-0">
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <h3 id="calMonthTitle" class="text-sm sm:text-base font-bold text-slate-800 capitalize"></h3>
                                        <div class="flex items-center gap-1.5">
                                            <button type="button" id="calTodayBtn"
                                                class="px-2.5 py-1 rounded-md text-xs font-medium text-[#13416B] bg-slate-100 hover:bg-slate-200 transition-colors cursor-pointer">
                                                Hari Ini
                                            </button>
                                            <button type="button" id="calPrevBtn" aria-label="Bulan sebelumnya"
                                                class="w-8 h-8 rounded-md border border-slate-200 text-slate-600 hover:bg-slate-100 hover:text-slate-900 flex items-center justify-center transition-colors cursor-pointer">
                                                <i class="fas fa-chevron-left text-xs"></i>
                                            </button>
                                            <button type="button" id="calNextBtn" aria-label="Bulan berikutnya"
                                                class="w-8 h-8 rounded-md border border-slate-200 text-slate-600 hover:bg-slate-100 hover:text-slate-900 flex items-center justify-center transition-colors cursor-pointer">
                                                <i class="fas fa-chevron-right text-xs"></i>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Header Hari (Sen - Min) --}}
                                    <div class="grid grid-cols-7 gap-1 text-center text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1.5">
                                        <div class="py-1">Sen</div>
                                        <div class="py-1">Sel</div>
                                        <div class="py-1">Rab</div>
                                        <div class="py-1">Kam</div>
                                        <div class="py-1">Jum</div>
                                        <div class="py-1">Sab</div>
                                        <div class="py-1 text-red-400">Min</div>
                                    </div>

                                    {{-- Grid Tanggal --}}
                                    <div id="calDaysGrid" class="grid grid-cols-7 gap-1"></div>
                                </div>

                                {{-- Panel Kanan: Detail Kegiatan pada Tanggal Terpilih --}}
                                <div class="md:col-span-5 md:border-l md:border-slate-100 md:pl-6 min-w-0 flex flex-col">
                                    <div class="flex items-center justify-between gap-2 pb-3 mb-3.5 border-b border-slate-100">
                                        <div class="min-w-0">
                                            <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Detail Kegiatan</p>
                                            <h4 id="calSelectedDateLabel" class="text-sm font-semibold text-slate-800 truncate mt-0.5"></h4>
                                        </div>
                                        <a id="calCourseDetailLink" href="#"
                                           class="text-xs font-semibold text-[#0B5CFF] hover:underline shrink-0">
                                            Buka Kelas
                                        </a>
                                    </div>

                                    <div id="calSelectedEventsList" class="space-y-3 max-h-[290px] overflow-y-auto custom-scrollbar pr-1"></div>
                                </div>
                            </div>
                        @else
                            <div class="py-12 px-5 text-center">
                                <i class="far fa-calendar-alt text-3xl text-slate-300 mb-3 block"></i>
                                <p class="text-sm sm:text-base font-semibold text-slate-700">Belum Ada Pelatihan Aktif Terdaftar</p>
                                <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-md mx-auto">
                                    Daftar pelatihan yang sedang dibuka agar rangkaian agenda, Live Zoom, dan jadwal evaluasi tampil di kalender ini.
                                </p>
                            </div>
                        @endif
                    </div>
                </section>

                <!-- SECTION KIRI 2: Jadwal Pembelajaran Tersedia (Gantt Chart) -->
                <section class="flex flex-col min-w-0">
                    <header class="mb-8 flex items-center sm:items-end justify-between gap-3 shrink-0">
                        <div class="min-w-0 flex-1">
                            <h2 class="text-base sm:text-xl font-medium tracking-wide text-slate-800 leading-snug mb-1" style="font-family: 'Oswald', sans-serif;">
                                Jadwal Pembelajaran Tersedia
                            </h2>
                            <p class="max-w-[90%] text-xs sm:text-sm text-slate-500 leading-snug sm:leading-normal">
                                Linimasa gelombang pelatihan yang pendaftarannya sedang dibuka di katalog
                            </p>
                        </div>

                        <div class="flex items-center shrink-0">
                            <a href="{{ route('user.catalog.index') }}"
                               aria-label="Jelajahi Katalog" title="Jelajahi Katalog"
                               class="inline-flex items-center justify-center gap-1.5 w-10 h-10 sm:w-auto sm:h-auto sm:px-3.5 sm:py-2 text-xs sm:text-sm font-bold text-white bg-[#0B5CFF] hover:bg-[#094EE0] rounded-md transition-colors shadow-2xs">
                                <span class="hidden sm:inline">Jelajahi Katalog</span>
                                <svg class="w-4 h-4 sm:w-3.5 sm:h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M7 17L17 7" />
                                    <path d="M8 7H17V16" />
                                </svg>
                            </a>
                        </div>
                    </header>

                    <div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden flex flex-col min-w-0">
                        {{-- Legenda Fase Modern (Desktop: Legenda + Jumlah; Mobile: Jumlah Gelombang Ringkas) --}}
                        <div class="px-4 sm:px-6 py-3 sm:py-3.5 border-b border-slate-100 bg-white flex flex-wrap items-center justify-between gap-3 shrink-0">
                            <div class="hidden sm:flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-slate-600 font-medium">
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#13416B]"></span>Pendaftaran
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#5B9BD5]"></span>Pelaksanaan
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-slate-300"></span>Evaluasi
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="inline-block w-4 border-t-2 border-dashed border-rose-500"></span>Hari Ini ({{ $ganttTodayLabel }})
                                </span>
                            </div>

                            <span class="sm:hidden text-[11px] font-medium text-slate-500">
                                Hari Ini: <span class="font-semibold text-rose-600">{{ $ganttTodayLabel }}</span>
                            </span>

                            @if ($ganttHasEvents)
                                <span class="inline-flex items-center px-2.5 py-0.5 sm:py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-medium tabular-nums">
                                    {{ count($ganttEvents) }} Gelombang Dibuka
                                </span>
                            @endif
                        </div>

                        {{-- Kontainer Gantt Chart Modern (Opsi 1: Mobile Daftar Kartu Timeline Ringkas, Desktop Gantt Chart) --}}
                        <div id="userGanttWrapper"
                             class="bg-white {{ $ganttHasEvents ? '' : 'hidden' }}">
                            {{-- Mobile (< sm): Daftar Kartu Timeline Vertikal Tanpa Scroll Samping --}}
                            <div id="userGanttMobileList" class="sm:hidden divide-y divide-slate-100 max-h-[540px] overflow-y-auto custom-scrollbar"></div>

                            {{-- Tablet & Desktop (sm+): Gantt Chart Penuh --}}
                            <div id="userGanttScrollArea" class="hidden sm:block overflow-x-auto overflow-y-auto max-h-[520px] custom-scrollbar relative">
                                <div id="userGanttInner" class="min-w-[800px] relative">
                                    <div id="userGanttHeader" class="sticky top-0 z-30 bg-slate-50/95 backdrop-blur-xs border-b border-slate-200/90"></div>
                                    <div id="userGanttRows" class="divide-y divide-slate-100 relative"></div>
                                </div>
                            </div>
                        </div>

                        {{-- Empty State --}}
                        <div id="userGanttEmptyState"
                             class="flex flex-col items-center justify-center py-12 px-5 text-center {{ $ganttHasEvents ? 'hidden' : '' }}">
                            <i class="fas fa-calendar-xmark text-3xl text-slate-300 mb-3 block"></i>
                            <p class="text-sm sm:text-base font-semibold text-slate-700">Belum Ada Pendaftaran Dibuka</p>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-md mx-auto">Saat ini belum ada gelombang pelatihan baru yang membuka pendaftaran.</p>
                        </div>
                    </div>
                </section>

            </div>

            <!-- ===================================================== -->
            <!-- KOLOM KANAN (4 COLS): SESI TERDEKAT & TERAKHIR DILIHAT -->
            <!-- ===================================================== -->
            <div class="lg:col-span-4 lg:sticky lg:top-24 flex flex-col gap-8 sm:gap-9 min-w-0">

                <!-- SECTION KANAN 1: Sesi Terdekat (Satu Sesi Paling Dekat dari Seluruh Pelatihan Aktif Terdaftar) -->
                <section class="flex flex-col shrink-0 min-w-0">
                    <header class="mb-5">
                        <h2 class="text-base sm:text-xl font-medium tracking-wide text-slate-800 leading-snug" style="font-family: 'Oswald', sans-serif;">Sesi Terdekat</h2>
                        <p class="text-xs sm:text-sm text-slate-500 leading-snug sm:leading-normal">Jadwal sesi atau tenggat terdekat Anda</p>
                    </header>

                    <div class="bg-white rounded-lg p-4 sm:p-5 shadow-sm border border-slate-200">
                        <div id="nsBodyContainer">
                            @if (!empty($nearestSession))
                                @php
                                    $nsKind = $nearestSession['kind'] ?? 'zoom';
                                    $nsCalHeaderBg = 'bg-[#13416B]';
                                    $nsBtnCls = 'bg-[#0B5CFF] hover:bg-[#094EE0] text-white';
                                @endphp
                                <div class="space-y-4">
                                    <div class="flex items-start gap-3 sm:gap-3.5">
                                        {{-- Kotak Tanggal Kalender (Proporsi Persegi 1:1) --}}
                                        <div class="w-14 h-14 sm:w-16 sm:h-16 shrink-0 rounded-lg overflow-hidden border border-slate-200 bg-white shadow-2xs text-center flex flex-col">
                                            <div class="{{ $nsCalHeaderBg }} text-white text-[9px] sm:text-[10px] font-bold uppercase tracking-wider leading-none py-1.5 shrink-0">
                                                {{ $nearestSession['month_short'] ?? strtoupper(now()->locale('id')->translatedFormat('M')) }}
                                            </div>
                                            <div class="flex-1 flex items-center justify-center text-lg sm:text-xl font-bold text-slate-800 leading-none tabular-nums">
                                                {{ $nearestSession['day_number'] ?? now()->format('d') }}
                                            </div>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <h3 class="text-sm sm:text-base font-semibold text-slate-800 leading-snug line-clamp-3" title="{{ $nearestSession['title'] }}">
                                                {{ $nearestSession['title'] }}
                                            </h3>
                                            <div class="mt-1 sm:mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-[11px] sm:text-xs text-slate-500">
                                                <span>{{ $nearestSession['date_label'] }}</span>
                                                @if (!empty($nearestSession['time_label']))
                                                    <span class="text-slate-300" aria-hidden="true">&bull;</span>
                                                    <span class="font-medium text-slate-700">{{ $nearestSession['time_label'] }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    @php
                                        $nsBtnIcon = match ($nsKind) {
                                            'evaluation' => 'fas fa-pen',
                                            'narasumber' => 'fas fa-comment-dots',
                                            'start'      => 'far fa-calendar-alt',
                                            default      => 'fas fa-video',
                                        };
                                    @endphp
                                    <div class="flex justify-end">
                                        <a href="{{ $nearestSession['url'] }}"
                                            class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-md font-semibold transition-colors shadow-2xs text-xs sm:text-sm {{ $nsBtnCls }}">
                                            <i class="{{ $nsBtnIcon }} text-xs"></i>
                                            <span>{{ $nearestSession['action_label'] }}</span>
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="py-6 text-center">
                                    <i class="far fa-calendar-check text-2xl text-slate-300 mb-2 block"></i>
                                    <p class="text-xs sm:text-sm font-semibold text-slate-700">Belum ada sesi terjadwal</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Jadwal sesi atau tenggat pelatihan aktif Anda akan tampil di sini.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

                <!-- SECTION KANAN 2: Terakhir Dilihat (Single Card Tanpa Nested Card & Tanpa Badge Kategori) -->
                <section class="flex flex-col shrink-0 min-w-0">
                    <header class="mb-5">
                        <h2 class="text-base sm:text-xl font-medium tracking-wide text-slate-800 leading-snug" style="font-family: 'Oswald', sans-serif;">Terakhir Dilihat</h2>
                        <p class="text-xs sm:text-sm text-slate-500 leading-snug sm:leading-normal">Koleksi perpustakaan terakhir diakses</p>
                    </header>

                    <div class="bg-white rounded-lg p-4 sm:p-5 shadow-sm border border-slate-200">
                        @if (isset($lastLibrary) && $lastLibrary)
                            <a href="{{ route('user.library.index') }}?open={{ $lastLibrary->id }}"
                                class="flex items-stretch gap-4 group">

                                <div class="w-[84px] h-[116px] rounded-md overflow-hidden shrink-0 shadow-2xs relative bg-slate-50 border border-slate-200 flex items-center justify-center">
                                    @if ($lastLibrary->cover_image)
                                        <img src="{{ $lastLibrary->cover_image_url }}"
                                            alt="{{ $lastLibrary->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        <div class="absolute bottom-1 right-1 w-5 h-5 bg-[#13416B] text-white rounded-full flex items-center justify-center text-[10px] shadow-sm">
                                            <i class="{{ $lastLibrary->icon }}"></i>
                                        </div>
                                    @else
                                        <i class="{{ $lastLibrary->icon }} text-[#547996] text-2xl group-hover:scale-110 transition-transform"></i>
                                    @endif
                                </div>

                                <div class="flex-1 min-w-0 flex flex-col justify-between">
                                    <div>
                                        <h3 class="text-sm font-semibold text-slate-800 leading-snug line-clamp-2 group-hover:text-[#13416B] transition-colors">
                                            {{ $lastLibrary->title }}
                                        </h3>
                                        <p class="line-clamp-2 text-xs text-slate-500 leading-relaxed mt-1">
                                            {{ $lastLibrary->description ?? 'Klik untuk membuka kembali koleksi perpustakaan ini.' }}
                                        </p>
                                    </div>
                                    @if (!empty($lastLibrary->last_accessed_at))
                                        <p class="text-[11px] text-slate-400 mt-2">
                                            Diakses {{ \Carbon\Carbon::parse($lastLibrary->last_accessed_at)->locale('id')->diffForHumans() }}
                                        </p>
                                    @endif
                                </div>
                            </a>
                        @else
                            <div class="py-6 text-center">
                                <i class="fas fa-book-reader text-2xl text-slate-300 mb-2 block"></i>
                                <p class="text-xs sm:text-sm font-semibold text-slate-700 mb-1">Belum ada riwayat baca</p>
                                <a href="{{ route('user.library.index') }}"
                                    class="text-xs font-bold text-[#0B5CFF] hover:text-[#094EE0] hover:underline">
                                    Jelajahi Perpustakaan
                                </a>
                            </div>
                        @endif
                    </div>
                </section>

            </div>
        </div>

        {{-- Floating Tooltip Gantt Chart Modern --}}
        <div id="userGanttTooltip"
             class="fixed z-[100] hidden pointer-events-none w-[290px] bg-[#0F2544]/95 backdrop-blur-md text-white rounded-lg shadow-2xl border border-white/10 p-4 text-xs space-y-2.5">
        </div>

    </div>

    <!-- ===================================== -->
    <!-- 3. MODAL ONBOARDING MINIMALIS         -->
    <!-- ===================================== -->
    @if ($needsSectorOnboarding)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-5 backdrop-blur-xs overflow-y-auto"
            style="background-color: rgba(15, 23, 42, 0.55)"
            x-data="{ selectedSector: '{{ old('sector', 'instansi') }}', submitting: false }">
            <div
                class="relative bg-white rounded-xl sm:rounded-2xl shadow-xl max-w-md sm:max-w-2xl w-full max-h-[calc(100dvh-1.5rem)] overflow-y-auto border border-slate-200 overscroll-contain my-auto overflow-x-hidden">
                <div class="relative p-4 sm:p-7">
                    {{-- Header Rata Kiri dengan Jarak Lega --}}
                    <div class="text-left mb-6 sm:mb-8 relative z-10">
                        <h2 class="text-base sm:text-xl font-extrabold text-[#0F2544] leading-snug">
                            Selamat datang, {{ $firstName }}
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1 leading-relaxed">
                            Pilih latar belakang Anda untuk menyesuaikan katalog pelatihan.
                        </p>
                    </div>

                    <form id="instansiForm" method="POST" action="{{ route('user.update-instansi') }}"
                        @submit="if (!selectedSector) { $event.preventDefault(); return; } submitting = true;"
                        class="relative space-y-5 sm:space-y-6">
                        @csrf

                        @if ($errors->any())
                            <div class="relative z-10 rounded-lg border border-red-200 bg-red-50 p-2.5 sm:p-3 text-xs sm:text-sm text-red-700 text-left" role="alert">
                                Silakan pilih salah satu latar belakang Anda terlebih dahulu.
                            </div>
                        @endif

                        {{-- Wrapper Kartu + Ornamen Gelembung Organik Pastel (Ramping di Atas, Lembut di Sisi Kartu) --}}
                        <div class="relative py-1 sm:py-2">
                            {{-- Ornamen Gelembung Kiri: ramping di atas, memeluk lembut sudut kiri-bawah --}}
                            <svg aria-hidden="true" viewBox="0 0 360 320" fill="none"
                                class="pointer-events-none select-none absolute -left-4 sm:-left-6 -bottom-3 sm:-bottom-5 w-44 sm:w-64 h-auto text-[#E8F1FD] opacity-90 z-0">
                                <path fill="currentColor" d="M244 16C274 10 292 34 284 78C274 134 246 254 156 292C76 326 8 282 10 202C12 132 76 92 152 54C194 33 220 21 244 16Z" />
                            </svg>

                            {{-- Ornamen Gelembung Kanan: ramping/thin di atas, melengkung lembut di sisi kanan --}}
                            <svg aria-hidden="true" viewBox="0 0 340 340" fill="none"
                                class="pointer-events-none select-none absolute -right-4 sm:-right-6 -top-2 sm:-top-3 w-44 sm:w-64 h-auto text-[#E8F1FD] opacity-90 z-0">
                                <path fill="currentColor" d="M254 14C294 6 328 42 330 108C332 184 298 286 238 320C188 348 128 314 108 254C86 190 104 112 154 64C190 29 222 20 254 14Z" />
                            </svg>

                            {{-- 2 Kartu Pilihan Proporsional (Ringkas di Mobile, Normal di Desktop) --}}
                            <div class="relative z-10 grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                                {{-- Kartu 1: Instansi / Lembaga --}}
                                <label @click="selectedSector = 'instansi'"
                                    class="group flex flex-col rounded-xl border-2 bg-white overflow-hidden cursor-pointer transition-all duration-200 select-none text-left"
                                    :class="selectedSector === 'instansi'
                                        ? 'border-[#2563EB] shadow-md ring-2 ring-[#2563EB]/15'
                                        : 'border-slate-200 hover:border-blue-300 shadow-2xs'">
                                    <input type="radio" name="sector" value="instansi" x-model="selectedSector" class="sr-only">

                                    {{-- Ilustrasi Gedung Instansi --}}
                                    <div class="w-full h-28 sm:h-32 bg-[#EEF4FD] overflow-hidden">
                                        <img src="{{ asset('images/onboarding_instansi_bg.jpg') }}"
                                            alt="Ilustrasi Gedung Instansi dan Lembaga"
                                            class="w-full h-full object-fill sm:object-cover sm:object-center" />
                                    </div>

                                    {{-- Konten Radio Normal + Teks Rata Kiri --}}
                                    <div class="flex items-start gap-2.5 p-3 sm:p-3.5 bg-white border-t border-slate-100 flex-1 text-left">
                                        <span class="w-4 h-4 sm:w-5 sm:h-5 rounded-full border-2 flex items-center justify-center shrink-0 mt-0.5 transition-colors"
                                            :class="selectedSector === 'instansi' ? 'border-[#2563EB]' : 'border-slate-300'">
                                            <span class="w-2 h-2 sm:w-2.5 sm:h-2.5 rounded-full bg-[#2563EB] transition-transform duration-150"
                                                :class="selectedSector === 'instansi' ? 'scale-100' : 'scale-0'"></span>
                                        </span>
                                        <div class="min-w-0 text-left">
                                            <span class="block text-sm sm:text-[15px] font-bold text-[#0F2544] leading-snug">
                                                Instansi / Lembaga
                                            </span>
                                            <span class="block text-[11px] sm:text-xs text-slate-500 mt-0.5 sm:mt-1 leading-relaxed">
                                                Pegawai kementerian/lembaga di tingkat pusat maupun instansi pemerintah provinsi dan kabupaten/kota.
                                            </span>
                                        </div>
                                    </div>
                                </label>

                                {{-- Kartu 2: Swasta --}}
                                <label @click="selectedSector = 'swasta'"
                                    class="group flex flex-col rounded-xl border-2 bg-white overflow-hidden cursor-pointer transition-all duration-200 select-none text-left"
                                    :class="selectedSector === 'swasta'
                                        ? 'border-[#2563EB] shadow-md ring-2 ring-[#2563EB]/15'
                                        : 'border-slate-200 hover:border-blue-300 shadow-2xs'">
                                    <input type="radio" name="sector" value="swasta" x-model="selectedSector" class="sr-only">

                                    {{-- Ilustrasi Gedung Swasta --}}
                                    <div class="w-full h-28 sm:h-32 bg-[#EEF4FD] overflow-hidden">
                                        <img src="{{ asset('images/onboarding_swasta_bg.jpg') }}"
                                            alt="Ilustrasi Gedung Perkantoran Swasta"
                                            class="w-full h-full object-fill sm:object-cover sm:object-center" />
                                    </div>

                                    {{-- Konten Radio Normal + Teks Rata Kiri --}}
                                    <div class="flex items-start gap-2.5 p-3 sm:p-3.5 bg-white border-t border-slate-100 flex-1 text-left">
                                        <span class="w-4 h-4 sm:w-5 sm:h-5 rounded-full border-2 flex items-center justify-center shrink-0 mt-0.5 transition-colors"
                                            :class="selectedSector === 'swasta' ? 'border-[#2563EB]' : 'border-slate-300'">
                                            <span class="w-2 h-2 sm:w-2.5 sm:h-2.5 rounded-full bg-[#2563EB] transition-transform duration-150"
                                                :class="selectedSector === 'swasta' ? 'scale-100' : 'scale-0'"></span>
                                        </span>
                                        <div class="min-w-0 text-left">
                                            <span class="block text-sm sm:text-[15px] font-bold text-[#0F2544] leading-snug">
                                                Swasta
                                            </span>
                                            <span class="block text-[11px] sm:text-xs text-slate-500 mt-0.5 sm:mt-1 leading-relaxed">
                                                Karyawan perusahaan, pelaku usaha, atau praktisi profesional di luar instansi pemerintah.
                                            </span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        {{-- Tombol Lanjutkan --}}
                        <div class="relative z-10 pt-1 flex justify-end">
                            <button type="submit" :disabled="!selectedSector || submitting"
                                class="w-auto min-w-[130px] sm:min-w-[150px] bg-[#0B5CFF] text-white py-2 sm:py-2.5 px-5 rounded-lg text-xs sm:text-sm font-bold hover:bg-[#094EE0] transition-colors shadow-xs flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                <span x-show="!submitting">Lanjutkan</span>
                                <span x-show="submitting" x-cloak class="inline-flex items-center gap-2">
                                    <i class="fas fa-spinner fa-spin text-xs"></i> Menyimpan...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @elseif (!empty($showProfileReminderModal))
        <!-- ===================================== -->
        <!-- 3B. POP-UP PENGINGAT PROFIL (1X/SESI) -->
        <!-- ===================================== -->
        <div x-data="{ open: true }"
            x-show="open"
            x-cloak
            @keydown.escape.window="open = false"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 backdrop-blur-xs"
            style="background-color: rgba(15, 23, 42, 0.55)"
            @click.self="open = false">
            <div x-show="open"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                class="relative bg-white rounded-2xl shadow-2xl max-w-[400px] w-full px-6 pt-8 pb-6 sm:px-7 sm:pt-9 sm:pb-7 text-center">

                {{-- Tombol Tutup Minimalis --}}
                <button type="button" @click="open = false"
                    class="absolute top-3.5 right-3.5 w-8 h-8 rounded-full text-slate-400 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer"
                    aria-label="Tutup">
                    <i class="fas fa-times text-xs"></i>
                </button>

                {{-- Ikon Tema Kuning Lembut --}}
                <div class="mx-auto w-14 h-14 rounded-full bg-amber-100 ring-8 ring-amber-50 flex items-center justify-center text-amber-600">
                    <i class="fas fa-id-card text-xl"></i>
                </div>

                {{-- Judul & Pesan Terpusat --}}
                <h3 class="mt-6 text-base sm:text-lg font-extrabold text-slate-900 leading-snug tracking-tight">
                    Informasi pribadi &amp; instansi belum dilengkapi
                </h3>
                <p class="mt-2.5 text-xs sm:text-sm text-slate-500 leading-relaxed">
                    Anda tetap bisa mengikuti pelatihan sekarang. Data ini wajib dilengkapi di menu <strong class="font-semibold text-slate-700">Profil</strong> saat hendak mengklaim sertifikat.
                </p>

                {{-- Aksi Vertikal: Tombol Utama Biru Primary + Dismiss Ringan --}}
                <div class="mt-6 flex flex-col gap-2">
                    <a href="{{ route('user.profile') }}"
                        class="w-full inline-flex items-center justify-center px-5 py-2.5 rounded-lg text-xs sm:text-sm font-bold text-white bg-[#0B5CFF] hover:bg-[#094EE0] transition-colors shadow-xs">
                        Lengkapi Profil
                    </a>
                    <button type="button" @click="open = false"
                        class="w-full py-2 rounded-lg text-xs sm:text-sm font-semibold text-slate-500 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer">
                        Nanti Saja
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- ===================================== -->
    <!-- 4. SCRIPTS SECTION                    -->
    <!-- ===================================== -->
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // =========================================================
                // GANTT CHART JADWAL PELATIHAN USER (LMS BY EVENT)
                // =========================================================
                const UserEventGantt = (() => {
                    const wrapperEl = document.getElementById('userGanttWrapper');
                    const headerEl = document.getElementById('userGanttHeader');
                    const rowsEl = document.getElementById('userGanttRows');
                    const emptyEl = document.getElementById('userGanttEmptyState');
                    const tooltipEl = document.getElementById('userGanttTooltip');

                    if (!wrapperEl || !headerEl || !rowsEl) return;

                    const MONTH_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                    const DAY_MS = 86400000;
                    const data = @json($userEventGantt ?? []);

                    const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (c) => ({
                        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                    }[c]));

                    const parseIsoDate = (iso) => {
                        if (!iso) return null;
                        const [y, m, d] = iso.split('-').map(Number);
                        return Date.UTC(y, m - 1, d);
                    };

                    const formatTick = (ms) => {
                        const dt = new Date(ms);
                        return `${dt.getUTCDate()} ${MONTH_SHORT[dt.getUTCMonth()]}`;
                    };

                    function computeDomain(events, todayMs) {
                        let minMs = Infinity;
                        let maxMs = -Infinity;

                        events.forEach((ev) => {
                            [ev.reg_start, ev.reg_end, ev.exec_start, ev.exec_end, ev.eval_start, ev.eval_end].forEach((d) => {
                                const ms = parseIsoDate(d);
                                if (ms !== null) {
                                    if (ms < minMs) minMs = ms;
                                    if (ms > maxMs) maxMs = ms;
                                }
                            });
                        });

                        if (!isFinite(minMs) || !isFinite(maxMs)) {
                            const y = data.year || new Date().getFullYear();
                            return { minMs: Date.UTC(y, 0, 1), maxMs: Date.UTC(y, 11, 31) };
                        }

                        if (todayMs && todayMs >= minMs - 14 * DAY_MS && todayMs <= maxMs + 14 * DAY_MS) {
                            minMs = Math.min(minMs, todayMs);
                            maxMs = Math.max(maxMs, todayMs);
                        }

                        minMs -= 2 * DAY_MS;
                        maxMs += 3 * DAY_MS;
                        if (maxMs <= minMs) maxMs = minMs + 14 * DAY_MS;

                        return { minMs, maxMs };
                    }

                    function buildTicks(minMs, maxMs) {
                        const totalDays = Math.max(1, Math.round((maxMs - minMs) / DAY_MS));
                        const ticks = [];

                        if (totalDays > 180) {
                            const startDt = new Date(minMs);
                            let y = startDt.getUTCFullYear();
                            let m = startDt.getUTCMonth();
                            while (Date.UTC(y, m, 1) <= maxMs) {
                                const ms = Date.UTC(y, m, 1);
                                if (ms >= minMs) ticks.push({ ms, label: `${MONTH_SHORT[m]} ${y}` });
                                m++;
                                if (m > 11) { m = 0; y++; }
                            }
                        } else {
                            const stepDays = totalDays <= 45 ? 5 : (totalDays <= 110 ? 7 : 14);
                            for (let ms = minMs; ms <= maxMs; ms += stepDays * DAY_MS) {
                                ticks.push({ ms, label: formatTick(ms) });
                            }
                        }

                        const months = [];
                        const sDt = new Date(minMs);
                        let y = sDt.getUTCFullYear();
                        let m = sDt.getUTCMonth();
                        while (Date.UTC(y, m, 1) <= maxMs) {
                            const mStart = Math.max(minMs, Date.UTC(y, m, 1));
                            const nextM = m === 11 ? Date.UTC(y + 1, 0, 1) : Date.UTC(y, m + 1, 1);
                            const mEnd = Math.min(maxMs, nextM);
                            if (mEnd > mStart) {
                                months.push({
                                    label: `${MONTH_SHORT[m]} ${y}`,
                                    leftPct: ((mStart - minMs) / (maxMs - minMs)) * 100,
                                    widthPct: ((mEnd - mStart) / (maxMs - minMs)) * 100,
                                });
                            }
                            m++;
                            if (m > 11) { m = 0; y++; }
                        }

                        return { ticks, months };
                    }

                    function calcSegment(startIso, endIso, minMs, spanMs) {
                        const s = parseIsoDate(startIso);
                        const e = parseIsoDate(endIso);
                        if (s === null || e === null) return null;
                        const endInclusive = Math.max(s + DAY_MS, e + DAY_MS);
                        const clampedS = Math.max(minMs, s);
                        const clampedE = Math.min(minMs + spanMs, endInclusive);
                        if (clampedE <= clampedS) return null;

                        const left = ((clampedS - minMs) / spanMs) * 100;
                        const width = Math.max(1.2, ((clampedE - clampedS) / spanMs) * 100);
                        return { left, width: Math.min(width, 100 - left) };
                    }

                    function positionTooltip(clientX, clientY) {
                        if (!tooltipEl || tooltipEl.classList.contains('hidden')) return;
                        const pad = 14;
                        const rect = tooltipEl.getBoundingClientRect();
                        let x = clientX + pad;
                        let y = clientY + pad;
                        if (x + rect.width > window.innerWidth - 10) x = clientX - rect.width - pad;
                        if (y + rect.height > window.innerHeight - 10) y = clientY - rect.height - pad;
                        tooltipEl.style.left = `${Math.max(8, x)}px`;
                        tooltipEl.style.top = `${Math.max(8, y)}px`;
                    }

                    function calcDaysLeft(ev, todayMs) {
                        const regEndMs = parseIsoDate(ev.reg_end);
                        if (todayMs === null || regEndMs === null) return null;
                        return Math.round((regEndMs - todayMs) / DAY_MS);
                    }

                    function getUrgencyBadge(ev, todayMs) {
                        const daysLeft = calcDaysLeft(ev, todayMs);
                        if (daysLeft === null || daysLeft < 0) return null;
                        if (daysLeft === 0) return { label: 'Tutup Hari Ini', cls: 'bg-rose-100/80 text-rose-700' };
                        if (daysLeft <= 3) return { label: `Sisa ${daysLeft} hari`, cls: 'bg-amber-100/80 text-amber-700' };
                        return { label: `Sisa ${daysLeft} hari`, cls: 'bg-emerald-100/80 text-emerald-700' };
                    }

                    let pinnedMobileTooltip = false;

                    function showTooltip(ev, clientX, clientY, todayMs, isTouchPin = false) {
                        if (!tooltipEl) return;

                        const daysLeft = calcDaysLeft(ev, todayMs);
                        const footerText = daysLeft === 0
                            ? 'Pendaftaran tutup hari ini'
                            : (daysLeft !== null && daysLeft > 0 ? `Pendaftaran tutup ${daysLeft} hari lagi` : 'Klik untuk lihat di Katalog');

                        tooltipEl.innerHTML = `
                            <div class="border-b border-white/10 pb-2.5 flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="text-[11px] font-semibold text-sky-300 leading-tight">${escapeHtml(ev.wave_subtitle || ev.batch_name)}</p>
                                    <p class="font-bold text-white leading-snug mt-0.5 text-[13px]">${escapeHtml(ev.event_name || ev.course_name)}</p>
                                </div>
                                ${isTouchPin ? `<button type="button" data-close-gantt-tip class="shrink-0 w-6 h-6 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer" aria-label="Tutup"><i class="fas fa-times text-[10px]"></i></button>` : ''}
                            </div>
                            <div class="space-y-1.5 text-[11px]">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center gap-1.5 text-slate-300"><span class="w-2 h-2 rounded-full bg-[#13416B] ring-1 ring-white/80"></span>Pendaftaran</span>
                                    <span class="font-semibold text-white tabular-nums">${escapeHtml(ev.reg_label)}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center gap-1.5 text-slate-300"><span class="w-2 h-2 rounded-full bg-[#5B9BD5]"></span>Pelaksanaan</span>
                                    <span class="font-semibold text-white tabular-nums">${escapeHtml(ev.exec_label)}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center gap-1.5 text-slate-300"><span class="w-2 h-2 rounded-full bg-slate-300"></span>Evaluasi</span>
                                    <span class="font-semibold text-white tabular-nums">${escapeHtml(ev.eval_label)}</span>
                                </div>
                            </div>
                            <div class="pt-2 border-t border-white/10 flex items-center justify-between text-[10px] text-sky-200/90 font-medium">
                                <span>${escapeHtml(footerText)}</span>
                                ${isTouchPin
                                    ? `<a href="${escapeHtml(ev.url)}" class="px-2.5 py-1 rounded bg-[#0B5CFF] text-white font-semibold hover:bg-[#094EE0]">Lihat Katalog &rarr;</a>`
                                    : '<span>Klik &rarr;</span>'}
                            </div>`;
                        pinnedMobileTooltip = isTouchPin;
                        tooltipEl.classList.toggle('pointer-events-none', !isTouchPin);
                        tooltipEl.classList.toggle('pointer-events-auto', isTouchPin);
                        tooltipEl.classList.remove('hidden');

                        if (isTouchPin) {
                            const rect = tooltipEl.getBoundingClientRect();
                            tooltipEl.style.left = `${Math.max(12, Math.round((window.innerWidth - rect.width) / 2))}px`;
                            tooltipEl.style.top = `${Math.max(76, Math.min(window.innerHeight - rect.height - 24, clientY - rect.height / 2))}px`;
                            const closeBtn = tooltipEl.querySelector('[data-close-gantt-tip]');
                            if (closeBtn) closeBtn.addEventListener('click', (e) => { e.stopPropagation(); hideTooltip(); });
                        } else {
                            positionTooltip(clientX, clientY);
                        }
                    }

                    function hideTooltip() {
                        pinnedMobileTooltip = false;
                        if (tooltipEl) {
                            tooltipEl.classList.add('hidden', 'pointer-events-none');
                            tooltipEl.classList.remove('pointer-events-auto');
                        }
                    }

                    document.addEventListener('click', (e) => {
                        if (pinnedMobileTooltip && tooltipEl && !tooltipEl.contains(e.target)) {
                            hideTooltip();
                        }
                    });

                    function resolveDisplayStatus(ev, todayMs) {
                        const progress = Number(ev.user_progress || 0);
                        const execEndMs = parseIsoDate(ev.exec_end);
                        const isPastExec = todayMs !== null && execEndMs !== null && todayMs > execEndMs;

                        if (ev.status_key === 'completed' || isPastExec) {
                            if (progress >= 100) {
                                return { key: 'completed', label: 'Selesai', cls: 'bg-emerald-600 text-white' };
                            }
                            return { key: 'evaluation', label: 'Evaluasi', cls: 'bg-slate-200 text-slate-700' };
                        }
                        if (ev.status_key === 'ongoing') {
                            return { key: 'ongoing', label: 'Pelaksanaan', cls: 'bg-[#5B9BD5] text-white' };
                        }
                        if (ev.status_key === 'open_registration') {
                            return { key: 'open_registration', label: 'Pendaftaran', cls: 'bg-[#0B5CFF] text-white' };
                        }
                        return { key: 'other', label: ev.status_label || 'Mendatang', cls: 'bg-slate-400 text-white' };
                    }

                    function render() {
                        const todayMs = parseIsoDate(data.today);
                        const allEvents = Array.isArray(data.events) ? data.events : Object.values(data.events || {});
                        const filtered = allEvents.filter((ev) => {
                            if (ev.user_completed) return false;
                            return resolveDisplayStatus(ev, todayMs).key === 'open_registration';
                        });

                        const hasData = filtered.length > 0;
                        wrapperEl.classList.toggle('hidden', !hasData);
                        if (emptyEl) emptyEl.classList.toggle('hidden', hasData);
                        hideTooltip();
                        if (!hasData) return;

                        const { minMs, maxMs } = computeDomain(filtered, todayMs);
                        const spanMs = maxMs - minMs;
                        const { ticks, months } = buildTicks(minMs, maxMs);

                        const todayInRange = todayMs !== null && todayMs >= minMs && todayMs <= maxMs;
                        const todayPct = todayInRange ? ((todayMs - minMs) / spanMs) * 100 : null;

                        const monthBandsHtml = months.map((m, mIdx) => `
                            <div class="absolute top-0 bottom-0 flex items-center px-3 border-r border-slate-200/70 text-[11px] font-semibold uppercase tracking-wider text-[#13416B] truncate ${mIdx % 2 === 1 ? 'bg-slate-100/50' : ''}"
                                 style="left:${m.leftPct}%;width:${m.widthPct}%">
                                ${escapeHtml(m.label)}
                            </div>`).join('');

                        const monthBgHtml = months.map((m, mIdx) => (
                            mIdx % 2 === 1
                                ? `<div class="absolute top-0 bottom-0 bg-slate-50/55 pointer-events-none" style="left:${m.leftPct}%;width:${m.widthPct}%"></div>`
                                : ''
                        )).join('');

                        const tickLabelsHtml = ticks.map((t) => {
                            const pct = ((t.ms - minMs) / spanMs) * 100;
                            return `
                                <span class="absolute top-1.5 text-[11px] font-normal text-slate-400 -translate-x-1/2 whitespace-nowrap tabular-nums"
                                      style="left:${pct}%">
                                    ${escapeHtml(t.label)}
                                </span>`;
                        }).join('');

                        const todayHeadBadge = todayInRange
                            ? `<div class="absolute top-0 bottom-0 border-l-2 border-dashed border-rose-500/80 z-20 pointer-events-none" style="left:${todayPct}%">
                                   <span class="absolute top-1 left-1.5 px-2 py-0.5 rounded-full bg-rose-500 text-white text-[10px] font-semibold whitespace-nowrap shadow-xs">Hari Ini</span>
                                   <span class="absolute -bottom-1 -left-[5px] w-2 h-2 rounded-full bg-rose-500 ring-2 ring-white"></span>
                               </div>`
                            : '';

                        // Render Daftar Kartu Timeline Ringkas khusus Mobile (< sm)
                        const mobileListEl = document.getElementById('userGanttMobileList');
                        if (mobileListEl) {
                            const phaseDays = (sIso, eIso) => {
                                const s = parseIsoDate(sIso);
                                const e = parseIsoDate(eIso);
                                if (s === null || e === null) return 0;
                                return Math.max(1, Math.round((e - s) / DAY_MS) + 1);
                            };

                            mobileListEl.innerHTML = filtered.map((ev) => {
                                const urgency = getUrgencyBadge(ev, todayMs);
                                const dReg = phaseDays(ev.reg_start, ev.reg_end);
                                const dExec = phaseDays(ev.exec_start, ev.exec_end);
                                const dEval = phaseDays(ev.eval_start, ev.eval_end);
                                const totalD = Math.max(1, dReg + dExec + dEval);

                                const pReg = dReg > 0 ? Math.max(12, Math.round((dReg / totalD) * 100)) : 0;
                                const pExec = dExec > 0 ? Math.max(12, Math.round((dExec / totalD) * 100)) : 0;
                                const pEval = dEval > 0 ? Math.max(10, 100 - pReg - pExec) : 0;

                                return `
                                    <a href="${escapeHtml(ev.url)}" class="block px-4 py-3.5 hover:bg-[#F7FAFF] active:bg-[#F7FAFF] transition-colors">
                                        <div class="flex items-center justify-between gap-2 mb-1">
                                            <span class="text-[11px] font-medium text-[#547996] truncate">${escapeHtml(ev.wave_subtitle || ev.batch_name)}</span>
                                            ${urgency ? `<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold shrink-0 ${urgency.cls}">${escapeHtml(urgency.label)}</span>` : ''}
                                        </div>
                                        <p class="text-[13px] font-semibold text-slate-800 leading-snug line-clamp-2">
                                            ${escapeHtml(ev.event_name || ev.course_name)}
                                        </p>

                                        {{-- Mini Timeline Bar 3 Segmen --}}
                                        <div class="mt-2.5 h-2 w-full rounded-full bg-slate-100 overflow-hidden flex gap-0.5">
                                            ${pReg > 0 ? `<span class="h-full bg-[#13416B] rounded-l-full" style="width:${pReg}%"></span>` : ''}
                                            ${pExec > 0 ? `<span class="h-full bg-[#5B9BD5]" style="width:${pExec}%"></span>` : ''}
                                            ${pEval > 0 ? `<span class="h-full bg-slate-300 rounded-r-full" style="width:${pEval}%"></span>` : ''}
                                        </div>

                                        {{-- Detail Tanggal 3 Fase --}}
                                        <div class="mt-2.5 space-y-1 text-[11px]">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="inline-flex items-center gap-1.5 text-slate-500">
                                                    <span class="w-2 h-2 rounded-full bg-[#13416B] shrink-0"></span>Pendaftaran
                                                </span>
                                                <span class="font-medium text-slate-700 tabular-nums">${escapeHtml(ev.reg_label)}</span>
                                            </div>
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="inline-flex items-center gap-1.5 text-slate-500">
                                                    <span class="w-2 h-2 rounded-full bg-[#5B9BD5] shrink-0"></span>Pelaksanaan
                                                </span>
                                                <span class="font-medium text-slate-700 tabular-nums">${escapeHtml(ev.exec_label)}</span>
                                            </div>
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="inline-flex items-center gap-1.5 text-slate-500">
                                                    <span class="w-2 h-2 rounded-full bg-slate-300 shrink-0"></span>Evaluasi
                                                </span>
                                                <span class="font-medium text-slate-700 tabular-nums">${escapeHtml(ev.eval_label)}</span>
                                            </div>
                                        </div>
                                    </a>`;
                            }).join('');
                        }

                        headerEl.innerHTML = `
                            <div class="grid grid-cols-[260px_1fr] lg:grid-cols-[290px_1fr]">
                                <div class="sticky left-0 z-30 px-5 py-3 border-r border-slate-200/80 flex items-center bg-slate-50/95 backdrop-blur-xs shadow-[4px_0_12px_-6px_rgba(15,23,42,0.08)]">
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Gelombang Pelatihan</span>
                                </div>
                                <div class="relative bg-slate-50/95">
                                    <div class="relative h-8 border-b border-slate-200/70 overflow-hidden">${monthBandsHtml}</div>
                                    <div class="relative h-7 overflow-hidden">${tickLabelsHtml}</div>
                                    ${todayHeadBadge}
                                </div>
                            </div>`;

                        const gridLinesHtml = ticks.map((t) => {
                            const pct = ((t.ms - minMs) / spanMs) * 100;
                            return `<div class="absolute top-0 bottom-0 border-l border-slate-100/90 pointer-events-none" style="left:${pct}%"></div>`;
                        }).join('');

                        const todayLineHtml = todayInRange
                            ? `<div class="absolute top-0 bottom-0 border-l-2 border-dashed border-rose-500/70 z-20 pointer-events-none" style="left:${todayPct}%"></div>`
                            : '';

                        rowsEl.innerHTML = filtered.map((ev, idx) => {
                            const regSeg = calcSegment(ev.reg_start, ev.reg_end, minMs, spanMs);
                            const execSeg = calcSegment(ev.exec_start, ev.exec_end, minMs, spanMs);
                            const evalSeg = calcSegment(ev.eval_start, ev.eval_end, minMs, spanMs);
                            const urgency = getUrgencyBadge(ev, todayMs);

                            const regBar = regSeg
                                ? `<a href="${escapeHtml(ev.url)}" class="absolute top-1/2 -translate-y-1/2 h-7 rounded-full bg-gradient-to-r from-[#13416B] to-[#1D5386] hover:brightness-110 ring-2 ring-white shadow-xs transition-all z-15 flex items-center px-3 overflow-hidden" style="left:${regSeg.left}%;width:${regSeg.width}%">
                                       <span class="text-[11px] font-medium text-white truncate tabular-nums">${regSeg.width >= 11 ? escapeHtml(ev.reg_label) : ''}</span>
                                   </a>`
                                : '';
                            const evalBar = evalSeg
                                ? `<a href="${escapeHtml(ev.url)}" class="absolute top-1/2 -translate-y-1/2 h-7 rounded-full bg-slate-200 hover:bg-slate-300/90 ring-2 ring-white transition-all z-10" style="left:${evalSeg.left}%;width:${evalSeg.width}%"></a>`
                                : '';
                            const execBar = execSeg
                                ? `<a href="${escapeHtml(ev.url)}" class="absolute top-1/2 -translate-y-1/2 h-7 rounded-full bg-gradient-to-r from-[#5B9BD5] to-[#6DA9DE] hover:brightness-105 ring-2 ring-white shadow-2xs transition-all z-10" style="left:${execSeg.left}%;width:${execSeg.width}%"></a>`
                                : '';

                            return `
                                <div class="user-gantt-row group grid grid-cols-[260px_1fr] lg:grid-cols-[290px_1fr] hover:bg-[#F7FAFF] transition-colors" data-idx="${idx}">
                                    <div class="sticky left-0 z-20 bg-white group-hover:bg-[#F7FAFF] transition-colors px-5 py-3.5 border-r border-slate-200/80 shadow-[4px_0_12px_-6px_rgba(15,23,42,0.08)] min-w-0 flex flex-col justify-center gap-1">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="text-[11px] font-medium text-[#547996] truncate" title="${escapeHtml(ev.wave_subtitle || ev.batch_name)}">
                                                ${escapeHtml(ev.wave_subtitle || ev.batch_name)}
                                            </p>
                                            ${urgency ? `<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold shrink-0 ${urgency.cls}">${escapeHtml(urgency.label)}</span>` : ''}
                                        </div>
                                        <a href="${escapeHtml(ev.url)}"
                                           class="text-sm font-semibold text-slate-800 group-hover:text-[#13416B] line-clamp-3 leading-snug transition-colors"
                                           title="${escapeHtml(ev.event_name || ev.course_name)}">
                                            ${escapeHtml(ev.event_name || ev.course_name)}
                                        </a>
                                    </div>
                                    <div class="relative min-h-[76px] overflow-hidden">
                                        ${monthBgHtml}
                                        ${gridLinesHtml}
                                        ${todayLineHtml}
                                        ${evalBar}
                                        ${execBar}
                                        ${regBar}
                                    </div>
                                </div>`;
                        }).join('');

                        rowsEl.querySelectorAll('.user-gantt-row').forEach((rowEl) => {
                            const ev = filtered[Number(rowEl.dataset.idx)];
                            if (!ev) return;
                            rowEl.addEventListener('mouseenter', (e) => showTooltip(ev, e.clientX, e.clientY, todayMs, false));
                            rowEl.addEventListener('mousemove', (e) => positionTooltip(e.clientX, e.clientY));
                            rowEl.addEventListener('mouseleave', hideTooltip);
                        });

                        const scrollArea = document.getElementById('userGanttScrollArea');
                        if (scrollArea && todayInRange && scrollArea.scrollWidth > scrollArea.clientWidth) {
                            const timelineWidth = scrollArea.scrollWidth - 260;
                            const targetX = Math.max(0, (todayPct / 100) * timelineWidth - 80);
                            scrollArea.scrollLeft = targetX;
                        }
                    }

                    render();
                })();

                // =========================================================
                // KALENDER KEGIATAN PELATIHAN TERDAFTAR (INTERAKTIF)
                // =========================================================
                const EnrolledCourseCalendar = (() => {
                    const gridEl = document.getElementById('calDaysGrid');
                    const monthTitleEl = document.getElementById('calMonthTitle');
                    const selectedLabelEl = document.getElementById('calSelectedDateLabel');
                    const eventsListEl = document.getElementById('calSelectedEventsList');
                    const dropdownWraps = Array.from(document.querySelectorAll('[data-cal-dropdown]'));
                    const detailLinkEl = document.getElementById('calCourseDetailLink');
                    const prevBtn = document.getElementById('calPrevBtn');
                    const nextBtn = document.getElementById('calNextBtn');
                    const todayBtn = document.getElementById('calTodayBtn');

                    if (!gridEl || !monthTitleEl || !eventsListEl) return;

                    const calData = @json($enrolledCalendar ?? ['today' => now()->format('Y-m-d'), 'courses' => []]);
                    const courses = Array.isArray(calData.courses) ? calData.courses : Object.values(calData.courses || {});
                    if (courses.length === 0) return;

                    const MONTH_FULL = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    const MONTH_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                    const DAY_FULL = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

                    const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (c) => ({
                        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                    }[c]));

                    const pad2 = (n) => String(n).padStart(2, '0');
                    const toIso = (y, m, d) => `${y}-${pad2(m + 1)}-${pad2(d)}`;
                    const parseIso = (iso) => {
                        const [y, m, d] = String(iso || calData.today).split('-').map(Number);
                        return { y, m: (m || 1) - 1, d: d || 1 };
                    };
                    const formatFullDate = (iso) => {
                        const { y, m, d } = parseIso(iso);
                        const dt = new Date(y, m, d);
                        return `${DAY_FULL[dt.getDay()]}, ${d} ${MONTH_SHORT[m]} ${y}`;
                    };

                    const todayIso = calData.today;
                    let selectedCourse = courses[0];
                    let selectedDate = selectedCourse.focus_date || todayIso;
                    const initParts = parseIso(selectedDate);
                    let viewYear = initParts.y;
                    let viewMonth = initParts.m;

                    const badgeStyleByType = (type) => {
                        if (type === 'zoom') return 'text-[#0B5CFF]';
                        if (type === 'evaluation') return 'text-amber-600';
                        return 'text-[#13416B]';
                    };

                    const dotStyleByType = (type) => {
                        if (type === 'zoom') return 'bg-[#0B5CFF]';
                        if (type === 'evaluation') return 'bg-amber-500';
                        return 'bg-[#13416B]';
                    };

                    function groupItemsByDate(items) {
                        const map = {};
                        (items || []).forEach((item) => {
                            if (!item.date) return;
                            if (!map[item.date]) map[item.date] = [];
                            map[item.date].push(item);
                        });
                        return map;
                    }

                    function renderEventsPanel(itemsByDate) {
                        selectedLabelEl.textContent = formatFullDate(selectedDate);
                        if (detailLinkEl) {
                            detailLinkEl.href = selectedCourse.url || '#';
                        }

                        const dayItems = itemsByDate[selectedDate] || [];
                        if (dayItems.length > 0) {
                            eventsListEl.innerHTML = dayItems.map((item) => `
                                <a href="${escapeHtml(item.url || selectedCourse.url || '#')}"
                                   class="flex items-stretch gap-3 py-2 border-b border-slate-100 last:border-b-0 group">
                                    <span class="w-1 rounded-full shrink-0 my-0.5 ${dotStyleByType(item.type)}"></span>
                                    <span class="min-w-0 flex-1">
                                        <span class="flex items-center justify-between gap-2">
                                            <span class="text-[11px] font-semibold ${badgeStyleByType(item.type)}">
                                                ${escapeHtml(item.badge)}
                                            </span>
                                            ${item.time ? `<span class="text-[11px] font-medium text-slate-400 tabular-nums shrink-0">${escapeHtml(item.time)}</span>` : ''}
                                        </span>
                                        <span class="block text-xs sm:text-[13px] font-semibold text-slate-800 group-hover:text-[#0B5CFF] transition-colors leading-snug mt-0.5">
                                            ${escapeHtml(item.title)}
                                        </span>
                                    </span>
                                </a>
                            `).join('');
                            return;
                        }

                        eventsListEl.innerHTML = `
                            <div class="py-6 text-center">
                                <i class="far fa-calendar text-xl text-slate-300 mb-2 block"></i>
                                <p class="text-xs font-semibold text-slate-600">Tidak ada kegiatan pada tanggal ini</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Pilih tanggal yang memiliki penanda di kalender untuk melihat detail kegiatan.</p>
                            </div>`;
                    }

                    function renderCalendar() {
                        const itemsByDate = groupItemsByDate(selectedCourse.items || []);
                        monthTitleEl.textContent = `${MONTH_FULL[viewMonth]} ${viewYear}`;

                        const firstDay = new Date(viewYear, viewMonth, 1);
                        const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
                        const startWeekday = (firstDay.getDay() + 6) % 7; // Senin = 0 .. Minggu = 6

                        const cells = [];
                        for (let i = 0; i < startWeekday; i++) {
                            cells.push('<div class="h-12 sm:h-14"></div>');
                        }

                        for (let day = 1; day <= daysInMonth; day++) {
                            const iso = toIso(viewYear, viewMonth, day);
                            const dayItems = itemsByDate[iso] || [];
                            const isToday = iso === todayIso;
                            const isSelected = iso === selectedDate;
                            const hasItems = dayItems.length > 0;
                            const uniqueTypes = [...new Set(dayItems.map((it) => it.type))];

                            const cellBgCls = isSelected
                                ? 'rounded-lg bg-slate-50'
                                : 'rounded-lg hover:bg-slate-50';

                            let numCircleCls = 'text-slate-500 font-normal';
                            if (isSelected) {
                                numCircleCls = 'bg-[#13416B] text-white font-semibold shadow-2xs';
                            } else if (isToday) {
                                numCircleCls = 'bg-[#EEF5FF] text-[#0B5CFF] font-bold ring-1 ring-[#0B5CFF]/30';
                            } else if (hasItems) {
                                numCircleCls = 'text-slate-900 font-semibold';
                            }

                            const markerWidthCls = uniqueTypes.length === 1 ? 'w-3.5' : 'w-2';
                            const barsHtml = uniqueTypes.length > 0
                                ? `<span class="flex items-center justify-center gap-0.5 mt-1 h-1.5">
                                       ${uniqueTypes.slice(0, 3).map((t) => `
                                           <span class="${markerWidthCls} h-1 rounded-full ${dotStyleByType(t)}"></span>
                                       `).join('')}
                                   </span>`
                                : '<span class="h-1.5 mt-1 block"></span>';

                            cells.push(`
                                <button type="button" data-cal-date="${iso}"
                                    class="h-12 sm:h-14 flex flex-col items-center justify-center transition-colors cursor-pointer ${cellBgCls}"
                                    title="${hasItems ? escapeHtml(dayItems.map((i) => i.title).join(' | ')) : ''}">
                                    <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full flex items-center justify-center text-xs sm:text-[13px] leading-none tabular-nums transition-colors ${numCircleCls}">${day}</span>
                                    ${barsHtml}
                                </button>
                            `);
                        }

                        gridEl.innerHTML = cells.join('');

                        gridEl.querySelectorAll('[data-cal-date]').forEach((btn) => {
                            btn.addEventListener('click', () => {
                                selectedDate = btn.getAttribute('data-cal-date');
                                renderCalendar();
                            });
                        });

                        renderEventsPanel(itemsByDate);
                    }

                    function setDropdownOpen(targetWrap, isOpen) {
                        dropdownWraps.forEach((wrap) => {
                            const menu = wrap.querySelector('[data-cal-dropdown-menu]');
                            const btn = wrap.querySelector('[data-cal-dropdown-btn]');
                            const chev = wrap.querySelector('[data-cal-filter-chevron]');
                            const shouldOpen = wrap === targetWrap && isOpen;
                            if (menu) menu.classList.toggle('hidden', !shouldOpen);
                            if (btn) btn.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
                            if (chev) chev.classList.toggle('rotate-180', shouldOpen);
                        });
                    }

                    function updateDropdownSelection() {
                        const label = selectedCourse.event_name || selectedCourse.course_name || '';
                        dropdownWraps.forEach((wrap) => {
                            const labelEl = wrap.querySelector('[data-cal-filter-label]');
                            if (labelEl) {
                                labelEl.textContent = label;
                                labelEl.setAttribute('title', label);
                            }
                            wrap.querySelectorAll('[data-cal-course-id]').forEach((optBtn) => {
                                const isActive = String(optBtn.getAttribute('data-cal-course-id')) === String(selectedCourse.id);
                                optBtn.classList.toggle('bg-[#F4F8FE]', isActive);
                            });
                        });
                    }

                    if (dropdownWraps.length > 0) {
                        dropdownWraps.forEach((wrap) => {
                            const btn = wrap.querySelector('[data-cal-dropdown-btn]');
                            const menu = wrap.querySelector('[data-cal-dropdown-menu]');
                            if (!btn || !menu) return;

                            btn.addEventListener('click', (e) => {
                                e.stopPropagation();
                                setDropdownOpen(wrap, menu.classList.contains('hidden'));
                            });

                            menu.querySelectorAll('[data-cal-course-id]').forEach((optBtn) => {
                                optBtn.addEventListener('click', () => {
                                    const found = courses.find((c) => String(c.id) === String(optBtn.getAttribute('data-cal-course-id')));
                                    if (!found) return;
                                    selectedCourse = found;
                                    selectedDate = selectedCourse.focus_date || todayIso;
                                    const p = parseIso(selectedDate);
                                    viewYear = p.y;
                                    viewMonth = p.m;
                                    updateDropdownSelection();
                                    setDropdownOpen(null, false);
                                    renderCalendar();
                                });
                            });
                        });

                        document.addEventListener('click', (e) => {
                            const clickedInside = dropdownWraps.some((wrap) => wrap.contains(e.target));
                            if (!clickedInside) {
                                setDropdownOpen(null, false);
                            }
                        });

                        document.addEventListener('keydown', (e) => {
                            if (e.key === 'Escape') setDropdownOpen(null, false);
                        });
                    }

                    if (prevBtn) {
                        prevBtn.addEventListener('click', () => {
                            viewMonth -= 1;
                            if (viewMonth < 0) { viewMonth = 11; viewYear -= 1; }
                            renderCalendar();
                        });
                    }

                    if (nextBtn) {
                        nextBtn.addEventListener('click', () => {
                            viewMonth += 1;
                            if (viewMonth > 11) { viewMonth = 0; viewYear += 1; }
                            renderCalendar();
                        });
                    }

                    if (todayBtn) {
                        todayBtn.addEventListener('click', () => {
                            selectedDate = todayIso;
                            const p = parseIso(todayIso);
                            viewYear = p.y;
                            viewMonth = p.m;
                            renderCalendar();
                        });
                    }

                    renderCalendar();
                })();
            });
        </script>
    @endpush
</x-dashboard::layouts.dashboard>