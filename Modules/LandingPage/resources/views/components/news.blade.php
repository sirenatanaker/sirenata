@props([
    'news' => collect(),
    'announcements' => collect(),
])

@php
    $newsCollection = collect($news)->values();
    $agendaCollection = collect($announcements)->values();
    $mainNews = $newsCollection->first();
    $subNews = $newsCollection->slice(1, 3)->values();

    $monthMap = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agt',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    $serializeArticle = static function ($item, string $defaultType = 'news') use ($monthMap) {
        $rawDate = $item->event_date ?? $item->created_at ?? now();
        $dateObj = $rawDate instanceof \Carbon\CarbonInterface
            ? $rawDate
            : \Carbon\Carbon::parse($rawDate);

        $itemType = (string) ($item->item_type ?? $defaultType);

        return [
            'id'         => (string) ($item->id ?? ''),
            'slug'       => (string) ($item->slug ?? ''),
            'title'      => (string) ($item->title ?? ''),
            'category'   => (string) ($item->category ?? 'Tim Makro'),
            'item_type'  => $itemType,
            'author'     => (string) ($item->author ?? 'Pusrenaker · SIRENATA'),
            'image'      => $item->image ?? null,
            'views'      => (int) ($item->views ?? 0),
            'date'       => $dateObj->locale('id')->translatedFormat('d F Y'),
            'event_date' => $dateObj->format('Y-m-d'),
            'day_num'    => $dateObj->format('d'),
            'month_abbr' => $monthMap[(int) $dateObj->format('n')] ?? 'Jan',
            'year_num'   => $dateObj->format('Y'),
            'time_label' => (string) ($item->time_label ?? ''),
            'location'   => (string) ($item->location ?? ''),
            'excerpt'    => (string) ($item->excerpt ?? ''),
            'paragraphs' => is_array($item->content ?? null) ? $item->content : array_filter([(string) ($item->excerpt ?? '')]),
        ];
    };

    $newsPayload = $newsCollection->map(fn ($item) => $serializeArticle($item, 'news'))->values();
    $agendaPayload = $agendaCollection->map(fn ($item) => $serializeArticle($item, 'agenda'))->values();
    $allArticlesPayload = $newsPayload->concat($agendaPayload)->values();

    $divisionCategories = collect(['Tim Makro', 'Tim Mikro', 'Analisis Ketenagakerjaan']);
@endphp

<section id="berita"
    class="relative py-14 sm:py-18 lg:py-20 px-4 sm:px-6 lg:px-8 bg-white border-t border-slate-200 overflow-hidden"
    x-data="{
        allArticles: @js($allArticlesPayload),
        agendaItems: @js($agendaPayload),
        agendaPageSize: 10,
        agendaVisibleCount: 10,
        agendaLoadingMore: false,
        activeArticle: null,
        showArchiveModal: false,
        archiveFilter: 'Semua',

        get visibleAgendas() {
            return this.agendaItems.slice(0, this.agendaVisibleCount);
        },
        get hasMoreAgendas() {
            return this.agendaVisibleCount < this.agendaItems.length;
        },
        onAgendaScroll(el) {
            if (this.agendaLoadingMore || !this.hasMoreAgendas) return;
            if ((el.scrollTop + el.clientHeight) >= (el.scrollHeight - 48)) {
                this.agendaLoadingMore = true;
                setTimeout(() => {
                    this.agendaVisibleCount = Math.min(this.agendaItems.length, this.agendaVisibleCount + this.agendaPageSize);
                    this.agendaLoadingMore = false;
                }, 220);
            }
        },
        openArticle(id) {
            const found = this.allArticles.find(a => a.id === String(id));
            if (found) {
                this.activeArticle = found;
            }
        },
        openArchive(filter = 'Semua') {
            this.archiveFilter = filter;
            this.showArchiveModal = true;
        },
        get filteredArchive() {
            if (this.archiveFilter === 'Semua') return this.allArticles;
            if (this.archiveFilter === 'Berita') return this.allArticles.filter(a => a.item_type === 'news');
            if (this.archiveFilter === 'Agenda') return this.allArticles.filter(a => a.item_type === 'agenda');
            return this.allArticles.filter(a => a.category === this.archiveFilter);
        }
    }"
    @keydown.escape.window="activeArticle = null; showArchiveModal = false">

    <div class="max-w-7xl mx-auto">
        {{-- Header Section (Selaras dengan Section Lain di Landing Page) --}}
        <div class="mb-8 md:mb-10 reveal-up">
            <div class="flex flex-col md:flex-row md:justify-between md:items-end gap-4">
                <div class="max-w-2xl">
                    <h2 class="section-title !text-3xl sm:!text-4xl lg:!text-[44px] text-slate-900 mb-3 tracking-wide">
                        Berita &amp; <span class="text-[#13416B]">Agenda</span>
                    </h2>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        Ikuti perkembangan informasi terbaru dari divisi Pusrenaker seputar kebijakan perencanaan
                        ketenagakerjaan, bimbingan teknis, serta jadwal agenda kegiatan SIRENATA.
                    </p>
                </div>
                <button type="button" @click="openArchive('Berita')"
                    class="group/btn hidden md:inline-flex items-center gap-1.5 text-sm font-bold text-[#13416B] hover:text-blue-700 transition-colors shrink-0 cursor-pointer">
                    <span>Lihat Berita Lainnya</span>
                    <i class="fas fa-chevron-right text-[11px] transition-transform duration-200 group-hover/btn:translate-x-0.5"></i>
                </button>
            </div>
        </div>

        {{-- Main 3-Column Grid (2 Kolom Berita + 1 Kolom Kalender Agenda) --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8 items-stretch">

            {{-- Kolom Kiri (2/3): 1 Berita Utama + 3 Sub-Berita --}}
            <div class="lg:col-span-2 flex flex-col gap-6 reveal-left">
                @if ($mainNews)
                    @php
                        $mainDate = $mainNews->created_at instanceof \Carbon\CarbonInterface
                            ? $mainNews->created_at
                            : \Carbon\Carbon::parse($mainNews->created_at ?? now());
                    @endphp
                    <button type="button" @click="openArticle('{{ $mainNews->id }}')"
                        class="group relative rounded-2xl overflow-hidden shadow-md border border-slate-200/80 h-[280px] sm:h-[350px] md:h-[400px] w-full block text-left transition-all duration-500 cursor-pointer">
                        @if (!empty($mainNews->image))
                            <img src="{{ $mainNews->image }}" alt="{{ $mainNews->title }}" loading="lazy"
                                class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
                        @else
                            <div class="absolute inset-0 w-full h-full bg-slate-200 flex items-center justify-center">
                                <i class="fas fa-newspaper text-5xl text-slate-400 opacity-50"></i>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/40 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 p-5 md:p-8 w-full">
                            <span class="font-kalam inline-block px-3.5 py-0.5 mb-3 text-xs sm:text-[13px] font-bold tracking-wide text-white bg-[#13416B] rounded-full shadow-xs">
                                {{ $mainNews->category ?? 'Tim Makro' }}
                            </span>
                            <h3 class="text-lg sm:text-xl md:text-2xl lg:text-3xl font-semibold text-white group-hover:text-blue-200 transition-colors line-clamp-2 leading-snug">
                                {{ $mainNews->title }}
                            </h3>
                            <div class="mt-4 flex items-center justify-between text-slate-300 text-xs md:text-sm">
                                <div class="flex items-center gap-1.5">
                                    <i class="far fa-calendar-alt text-xs"></i>
                                    <span>{{ $mainDate->locale('id')->translatedFormat('d F Y') }}</span>
                                </div>
                                <span class="flex items-center gap-1.5 font-medium">
                                    <i class="far fa-eye text-blue-300"></i>
                                    <span>{{ number_format((int) ($mainNews->views ?? 0), 0, ',', '.') }}</span>
                                </span>
                            </div>
                        </div>
                    </button>
                @else
                    <div class="h-[280px] sm:h-[350px] md:h-[400px] w-full bg-slate-100 rounded-2xl flex items-center justify-center border border-dashed border-slate-300">
                        <span class="text-slate-400 text-sm font-medium">Berita Belum Tersedia</span>
                    </div>
                @endif

                {{-- 3 Sub-News Cards --}}
                @if ($subNews->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 md:gap-5">
                        @foreach ($subNews as $index => $item)
                            @php
                                $subDate = $item->created_at instanceof \Carbon\CarbonInterface
                                    ? $item->created_at
                                    : \Carbon\Carbon::parse($item->created_at ?? now());
                            @endphp
                            <button type="button" @click="openArticle('{{ $item->id }}')"
                                class="group bg-white rounded-2xl overflow-hidden shadow-xs hover:shadow-md hover:border-[#13416B]/30 border border-slate-200/80 flex flex-row sm:flex-col h-full text-left transition-all duration-300 cursor-pointer {{ $index === 2 ? 'sm:hidden xl:flex' : '' }}">
                                <div class="w-2/5 sm:w-full min-h-[120px] sm:h-40 overflow-hidden relative shrink-0 bg-slate-100">
                                    @if (!empty($item->image))
                                        <img src="{{ $item->image }}" alt="{{ $item->title }}" loading="lazy"
                                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                                    @else
                                        <div class="absolute inset-0 w-full h-full flex items-center justify-center">
                                            <i class="fas fa-newspaper text-2xl text-slate-400 opacity-50"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-4 flex flex-col flex-grow justify-center sm:justify-start">
                                    <span class="font-kalam text-xs sm:text-[13px] font-bold tracking-wide text-[#13416B] mb-1">
                                        {{ $item->category ?? 'Tim Makro' }}
                                    </span>
                                    <h4 class="font-medium text-slate-900 text-sm sm:text-[15px] mb-3 group-hover:text-[#13416B] transition-colors line-clamp-3 leading-snug">
                                        {{ $item->title }}
                                    </h4>
                                    <div class="mt-auto flex items-center justify-between text-slate-400 text-xs pt-2.5 border-t border-slate-100">
                                        <div class="flex items-center gap-1.5">
                                            <i class="far fa-calendar-alt text-[10px]"></i>
                                            <span>{{ $subDate->locale('id')->translatedFormat('d M Y') }}</span>
                                        </div>
                                        <span class="flex items-center gap-1 font-medium text-slate-500">
                                            <i class="far fa-eye text-[#13416B]/70 text-[10px]"></i>
                                            <span>{{ number_format((int) ($item->views ?? 0), 0, ',', '.') }}</span>
                                        </span>
                                    </div>
                                </div>
                            </button>
                        @endforeach
                    </div>
                @endif

                {{-- Mobile CTA Berita Lainnya --}}
                <div class="md:hidden text-center">
                    <button type="button" @click="openArchive('Berita')"
                        class="inline-flex items-center gap-1.5 text-xs font-bold text-[#13416B] hover:text-blue-700 transition-colors cursor-pointer">
                        <span>Lihat Berita Lainnya</span>
                        <i class="fas fa-chevron-right text-[10px]"></i>
                    </button>
                </div>
            </div>

            {{-- Kolom Kanan (1/3): Daftar Agenda Gaya Event Kota Semarang (Tanpa Card, Infinite Scroll per 10 Data) --}}
            <div class="lg:col-span-1 relative min-h-[480px] lg:min-h-0 lg:h-auto reveal-right">
                <div class="lg:absolute lg:inset-0 flex flex-col h-full">
                    {{-- Header Agenda (Tanpa Card, Tanpa Badge Ikon, Tanpa Tombol Lihat Semua) --}}
                    <div class="pb-3.5 border-b border-slate-200 shrink-0">
                        <h3 class="text-lg sm:text-xl font-bold text-slate-900">
                            Agenda
                        </h3>
                    </div>

                    {{-- Daftar Agenda (Load per 10 Data Saat Di-scroll, Hanya Bulan Berjalan ke Depan) --}}
                    <div @scroll.passive="onAgendaScroll($el)"
                        class="flex-1 min-h-0 overflow-y-auto custom-scrollbar divide-y divide-slate-200/80 pr-1">
                        <template x-if="visibleAgendas.length > 0">
                            <div>
                                <template x-for="ag in visibleAgendas" :key="ag.id">
                                    <button type="button" @click="openArticle(ag.id)"
                                        class="w-full text-left py-5 px-2 hover:bg-slate-50/90 transition-colors flex items-stretch gap-5 cursor-pointer group/ag border-b border-slate-200/80 last:border-b-0">
                                        {{-- Blok Tanggal Kiri ala Event Kota Semarang --}}
                                        <div class="w-16 shrink-0 flex flex-col items-center justify-center text-center">
                                            <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-1.5"
                                                x-text="ag.month_abbr + ' ' + ag.year_num"></span>
                                            <span class="text-3xl font-light text-slate-800 leading-none tracking-tight group-hover/ag:text-[#13416B] transition-colors"
                                                x-text="ag.day_num"></span>
                                        </div>

                                        {{-- Garis Pemisah Vertikal --}}
                                        <div class="w-px bg-slate-200/80 self-stretch my-1 shrink-0"></div>

                                        {{-- Detail Agenda Kanan --}}
                                        <div class="min-w-0 flex-1 flex flex-col justify-center">
                                            <h4 class="font-semibold text-slate-900 text-sm sm:text-[15px] line-clamp-2 leading-snug group-hover/ag:text-[#13416B] transition-colors"
                                                x-text="ag.title"></h4>
                                            <div class="mt-2.5 flex flex-col gap-1.5 text-xs text-slate-500"
                                                x-show="ag.time_label || ag.location">
                                                <span class="inline-flex items-center gap-2 truncate" x-show="ag.time_label">
                                                    <i class="far fa-clock text-[10px] text-slate-400 w-3.5 text-center shrink-0"></i>
                                                    <span class="truncate" x-text="ag.time_label"></span>
                                                </span>
                                                <span class="inline-flex items-center gap-2 truncate" x-show="ag.location">
                                                    <i class="fas fa-map-marker-alt text-[10px] text-slate-400 w-3.5 text-center shrink-0"></i>
                                                    <span class="truncate" x-text="ag.location"></span>
                                                </span>
                                            </div>
                                        </div>
                                    </button>
                                </template>

                                {{-- Indikator Muat Lebih Banyak Saat Scroll --}}
                                <div x-show="agendaLoadingMore" x-cloak class="py-4 text-center text-xs text-slate-400 flex items-center justify-center gap-2">
                                    <i class="fas fa-circle-notch fa-spin text-[#13416B]"></i>
                                    <span>Memuat agenda lainnya...</span>
                                </div>
                                <div x-show="!agendaLoadingMore && hasMoreAgendas" class="py-3 text-center text-[11px] text-slate-400">
                                    Scroll ke bawah untuk memuat agenda berikutnya
                                </div>
                            </div>
                        </template>

                        <template x-if="visibleAgendas.length === 0">
                            <div class="py-10 text-center text-slate-400 text-sm">
                                Belum ada agenda kegiatan terjadwal.
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL BERITA / AGENDA --}}
    <div x-show="activeArticle !== null" x-cloak style="display: none;"
        class="fixed inset-0 z-[1000] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
        role="dialog" aria-modal="true">
        <div @click="activeArticle = null" class="absolute inset-0"></div>
        <div x-show="activeArticle !== null"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            class="relative bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-2xl max-h-[88vh] flex flex-col overflow-hidden">

            <template x-if="activeArticle">
                <div class="flex flex-col overflow-hidden max-h-[88vh]">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between gap-3 shrink-0">
                        <span class="font-kalam inline-block px-3.5 py-0.5 text-xs sm:text-[13px] font-bold tracking-wide text-white bg-[#13416B] rounded-full"
                            x-text="activeArticle.category"></span>
                        <button type="button" @click="activeArticle = null"
                            class="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-200/70 flex items-center justify-center transition-colors cursor-pointer"
                            aria-label="Tutup">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <div class="overflow-y-auto custom-scrollbar p-6 space-y-4">
                        <template x-if="activeArticle.image">
                            <div class="rounded-xl overflow-hidden border border-slate-200/70 aspect-[16/9] bg-slate-100">
                                <img :src="activeArticle.image" :alt="activeArticle.title" class="w-full h-full object-cover">
                            </div>
                        </template>

                        <div>
                            <h3 class="text-xl sm:text-2xl font-bold text-slate-900 leading-snug"
                                style="font-family: 'Oswald', sans-serif;"
                                x-text="activeArticle.title"></h3>
                            <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500 mt-2.5 pb-3 border-b border-slate-100">
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="far fa-calendar-alt text-[#13416B]"></i>
                                    <span x-text="activeArticle.date"></span>
                                </span>
                                <template x-if="activeArticle.time_label">
                                    <span class="inline-flex items-center gap-1.5">
                                        <i class="far fa-clock text-[#13416B]"></i>
                                        <span x-text="activeArticle.time_label"></span>
                                    </span>
                                </template>
                                <template x-if="activeArticle.location">
                                    <span class="inline-flex items-center gap-1.5">
                                        <i class="fas fa-map-marker-alt text-[#13416B]"></i>
                                        <span x-text="activeArticle.location"></span>
                                    </span>
                                </template>
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="far fa-user text-[#13416B]"></i>
                                    <span x-text="activeArticle.author"></span>
                                </span>
                                <template x-if="activeArticle.views > 0">
                                    <span class="inline-flex items-center gap-1.5">
                                        <i class="far fa-eye text-[#13416B]"></i>
                                        <span x-text="activeArticle.views.toLocaleString('id-ID') + ' dibaca'"></span>
                                    </span>
                                </template>
                            </div>
                        </div>

                        <div class="space-y-3 text-sm sm:text-[15px] text-slate-600 leading-relaxed">
                            <template x-for="(p, idx) in activeArticle.paragraphs" :key="idx">
                                <p x-text="p"></p>
                            </template>
                        </div>
                    </div>

                    <div class="px-6 py-3.5 border-t border-slate-100 bg-slate-50 flex justify-end shrink-0">
                        <button type="button" @click="activeArticle = null"
                            class="px-5 py-2 text-xs sm:text-sm font-bold text-white bg-[#13416B] hover:bg-[#0f3354] rounded-xl transition-colors cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- MODAL ARSIP BERITA & AGENDA --}}
    <div x-show="showArchiveModal" x-cloak style="display: none;"
        class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
        role="dialog" aria-modal="true">
        <div @click="showArchiveModal = false" class="absolute inset-0"></div>
        <div x-show="showArchiveModal"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            class="relative bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-4xl max-h-[88vh] flex flex-col overflow-hidden">

            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between gap-3 shrink-0">
                <div>
                    <h3 class="text-lg sm:text-xl font-bold text-slate-800" style="font-family: 'Oswald', sans-serif;">
                        Arsip Berita &amp; Agenda SIRENATA
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pilih divisi Pusrenaker atau jenis informasi untuk menelusuri berita dan agenda kegiatan.</p>
                </div>
                <button type="button" @click="showArchiveModal = false"
                    class="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-200/70 flex items-center justify-center transition-colors cursor-pointer"
                    aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="px-6 py-3 border-b border-slate-100 flex items-center gap-2 overflow-x-auto shrink-0">
                <button type="button" @click="archiveFilter = 'Semua'"
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-colors shrink-0 cursor-pointer"
                    :class="archiveFilter === 'Semua' ? 'bg-[#13416B] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                    Semua
                </button>
                <button type="button" @click="archiveFilter = 'Berita'"
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-colors shrink-0 cursor-pointer"
                    :class="archiveFilter === 'Berita' ? 'bg-[#13416B] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                    Berita
                </button>
                <button type="button" @click="archiveFilter = 'Agenda'"
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-colors shrink-0 cursor-pointer"
                    :class="archiveFilter === 'Agenda' ? 'bg-[#13416B] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                    Agenda
                </button>
                @foreach ($divisionCategories as $cat)
                    <button type="button" @click="archiveFilter = '{{ $cat }}'"
                        class="font-kalam px-3.5 py-1 rounded-full text-xs sm:text-[13px] font-bold tracking-wide transition-colors shrink-0 cursor-pointer"
                        :class="archiveFilter === '{{ $cat }}' ? 'bg-[#13416B] text-white' : 'bg-slate-100 text-[#13416B] hover:bg-slate-200'">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>

            <div class="p-6 overflow-y-auto custom-scrollbar grid grid-cols-1 md:grid-cols-2 gap-4">
                <template x-for="item in filteredArchive" :key="item.id">
                    <button type="button" @click="showArchiveModal = false; openArticle(item.id)"
                        class="group text-left p-4 rounded-xl border border-slate-200 hover:border-[#13416B]/40 hover:shadow-md bg-white transition-all flex flex-col cursor-pointer">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="font-kalam text-xs sm:text-[13px] font-bold tracking-wide text-[#13416B]"
                                x-text="item.category"></span>
                            <span class="text-[11px] text-slate-400" x-text="item.date"></span>
                        </div>
                        <h4 class="font-bold text-slate-900 text-sm sm:text-base group-hover:text-[#13416B] transition-colors line-clamp-2 leading-snug mb-1.5"
                            x-text="item.title"></h4>
                        <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed" x-text="item.excerpt"></p>
                    </button>
                </template>
            </div>
        </div>
    </div>
</section>
