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

    $agendaPayload = $agendaCollection->map(static function ($item) use ($monthMap) {
        $rawDate = $item->event_date ?? $item->created_at ?? now();
        $dateObj = $rawDate instanceof \Carbon\CarbonInterface
            ? $rawDate
            : \Carbon\Carbon::parse($rawDate);

        return [
            'id'         => (string) ($item->id ?? ''),
            'title'      => (string) ($item->title ?? ''),
            'category'   => (string) ($item->category ?? 'Tim Makro'),
            'author'     => (string) ($item->author ?? 'Pusrenaker, SIRENATA'),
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
    })->values();
@endphp

<section id="berita"
    class="relative py-16 sm:py-20 lg:py-24 px-4 sm:px-6 lg:px-8 bg-white border-t border-slate-200 overflow-hidden"
    x-data="{
        agendaItems: @js($agendaPayload),
        agendaPageSize: 10,
        agendaVisibleCount: 10,
        agendaLoadingMore: false,
        activeAgenda: null,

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
        openAgenda(id) {
            const found = this.agendaItems.find(a => a.id === String(id));
            if (found) {
                this.activeAgenda = found;
            }
        }
    }"
    @keydown.escape.window="activeAgenda = null">

    <div class="max-w-7xl mx-auto">
        {{-- Header Section --}}
        <div class="mb-8 md:mb-10 reveal-up">
            <div class="flex flex-col md:flex-row md:justify-between md:items-end gap-4">
                <div class="max-w-2xl">
                    <h2 class="font-['Oswald',sans-serif] text-3xl sm:text-4xl lg:text-[46px] font-semibold text-slate-900 mb-3 leading-[1.18]">
                        Berita &amp; <span class="text-[#13416B]">Agenda</span>
                    </h2>
                    <p class="text-slate-600 text-base sm:text-[17px] leading-relaxed">
                        Ikuti perkembangan informasi terbaru dari Pusrenaker seputar kebijakan perencanaan
                        ketenagakerjaan, bimbingan teknis, serta jadwal agenda kegiatan SIRENATA.
                    </p>
                </div>
                <a href="{{ route('landingpage.news.index') }}"
                    class="hidden md:inline-flex items-center gap-2 min-h-[40px] px-4 py-2 rounded-lg border border-slate-300 bg-white text-sm font-semibold text-[#13416B] hover:border-[#13416B] hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/35 transition-colors shrink-0">
                    <span>Lihat Semua Berita</span>
                    <i class="fas fa-chevron-right text-[11px]" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        {{-- Main 3-Column Grid (2/3 Berita + 1/3 Agenda) --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8 items-stretch">

            {{-- Kolom Kiri (2/3): 1 Berita Utama + 3 Sub-Berita --}}
            <div class="lg:col-span-2 flex flex-col gap-5 reveal-left">
                @if ($mainNews)
                    @php
                        $mainDate = $mainNews->created_at instanceof \Carbon\CarbonInterface
                            ? $mainNews->created_at
                            : \Carbon\Carbon::parse($mainNews->created_at ?? now());
                    @endphp
                    <a href="{{ route('landingpage.news.show', $mainNews->slug) }}"
                        class="group relative rounded-xl overflow-hidden border border-slate-200 shadow-xs h-[280px] sm:h-[360px] md:h-[400px] w-full block text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40">
                        @if (!empty($mainNews->image))
                            <img src="{{ $mainNews->image }}" alt="{{ $mainNews->title }}" loading="lazy"
                                class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.03]" />
                        @else
                            <div class="absolute inset-0 w-full h-full bg-slate-100 flex items-center justify-center">
                                <i class="fas fa-newspaper text-5xl text-slate-400" aria-hidden="true"></i>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/40 to-transparent" aria-hidden="true"></div>
                        <div class="absolute bottom-0 left-0 p-5 sm:p-7 w-full">
                            <span class="font-['Plus_Jakarta_Sans',sans-serif] inline-block px-2.5 py-0.5 mb-2.5 text-xs font-semibold text-white bg-[#0B5CFF] rounded-md">
                                {{ $mainNews->category ?? 'Tim Makro' }}
                            </span>
                            <h3 class="text-lg sm:text-2xl lg:text-[28px] font-bold text-white group-hover:text-blue-200 transition-colors line-clamp-2 leading-snug">
                                {{ $mainNews->title }}
                            </h3>
                            <div class="mt-3.5 flex items-center justify-between text-slate-200 text-xs sm:text-sm tabular-nums">
                                <div class="flex items-center gap-1.5">
                                    <i class="far fa-calendar-alt text-xs" aria-hidden="true"></i>
                                    <span>{{ $mainDate->locale('id')->translatedFormat('d F Y') }}</span>
                                </div>
                                <span class="flex items-center gap-1.5 font-medium">
                                    <i class="far fa-eye text-xs text-slate-300" aria-hidden="true"></i>
                                    <span>{{ number_format((int) ($mainNews->views ?? 0), 0, ',', '.') }}</span>
                                </span>
                            </div>
                        </div>
                    </a>
                @else
                    <div class="h-[280px] sm:h-[360px] md:h-[400px] w-full bg-slate-50 rounded-xl flex items-center justify-center border border-dashed border-slate-300">
                        <span class="text-slate-500 text-sm font-medium">Belum ada berita yang dipublikasikan.</span>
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
                            <a href="{{ route('landingpage.news.show', $item->slug) }}"
                                class="group bg-white rounded-xl overflow-hidden border border-slate-200 hover:border-[#13416B]/40 shadow-2xs flex flex-row sm:flex-col h-full text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/35 transition-colors duration-200 {{ $index === 2 ? 'sm:hidden xl:flex' : '' }}">
                                <div class="w-2/5 sm:w-full min-h-[120px] sm:h-40 overflow-hidden relative shrink-0 bg-slate-100">
                                    @if (!empty($item->image))
                                        <img src="{{ $item->image }}" alt="{{ $item->title }}" loading="lazy"
                                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]" />
                                    @else
                                        <div class="absolute inset-0 w-full h-full flex items-center justify-center">
                                            <i class="fas fa-newspaper text-2xl text-slate-400" aria-hidden="true"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-4 flex flex-col flex-grow justify-center sm:justify-start">
                                    <span class="font-['Plus_Jakarta_Sans',sans-serif] text-xs font-semibold text-[#13416B] mb-1">
                                        {{ $item->category ?? 'Tim Makro' }}
                                    </span>
                                    <h4 class="font-semibold text-slate-900 text-sm sm:text-[15px] mb-3 group-hover:text-[#13416B] transition-colors line-clamp-3 leading-snug">
                                        {{ $item->title }}
                                    </h4>
                                    <div class="mt-auto flex items-center justify-between text-slate-500 text-xs tabular-nums pt-2.5 border-t border-slate-100">
                                        <div class="flex items-center gap-1.5">
                                            <i class="far fa-calendar-alt text-[10px]" aria-hidden="true"></i>
                                            <span>{{ $subDate->locale('id')->translatedFormat('d M Y') }}</span>
                                        </div>
                                        <span class="flex items-center gap-1 font-medium text-slate-600">
                                            <i class="far fa-eye text-[10px] text-slate-400" aria-hidden="true"></i>
                                            <span>{{ number_format((int) ($item->views ?? 0), 0, ',', '.') }}</span>
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif

                {{-- Mobile CTA Berita Lainnya --}}
                <div class="md:hidden pt-1">
                    <a href="{{ route('landingpage.news.index') }}"
                        class="w-full min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-semibold text-[#13416B] hover:border-[#13416B] hover:bg-slate-50 transition-colors">
                        <span>Lihat Semua Berita</span>
                        <i class="fas fa-chevron-right text-[11px]" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            {{-- Kolom Kanan (1/3): Daftar Agenda Kegiatan --}}
            <div class="lg:col-span-1 relative min-h-[460px] lg:min-h-0 lg:h-auto reveal-right">
                <div class="lg:absolute lg:inset-0 flex flex-col h-full">
                    {{-- Header Agenda --}}
                    <div class="pb-3.5 border-b border-slate-200 flex items-baseline justify-between gap-2 shrink-0">
                        <h3 class="text-lg sm:text-xl font-bold text-slate-900">
                            Agenda Kegiatan
                        </h3>
                        @if ($agendaPayload->isNotEmpty())
                            <span class="text-xs font-medium text-slate-500 tabular-nums">
                                {{ $agendaPayload->count() }} agenda
                            </span>
                        @endif
                    </div>

                    {{-- Daftar Agenda (Infinite Scroll per 10 Data) --}}
                    <div @scroll.passive="onAgendaScroll($el)"
                        class="flex-1 min-h-0 overflow-y-auto custom-scrollbar pr-1">
                        <template x-if="visibleAgendas.length > 0">
                            <div class="divide-y divide-slate-200">
                                <template x-for="ag in visibleAgendas" :key="ag.id">
                                    <button type="button" @click="openAgenda(ag.id)"
                                        class="w-full text-left py-4 px-2.5 hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#0B5CFF]/35 transition-colors flex items-stretch gap-4 cursor-pointer group/ag">
                                        {{-- Blok Tanggal Kiri --}}
                                        <div class="w-14 shrink-0 flex flex-col items-center justify-center text-center">
                                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-0.5"
                                                x-text="ag.month_abbr + ' ' + ag.year_num"></span>
                                            <span class="text-2xl font-bold tabular-nums text-slate-900 leading-none group-hover/ag:text-[#13416B] transition-colors"
                                                x-text="ag.day_num"></span>
                                        </div>

                                        {{-- Garis Pemisah Vertikal --}}
                                        <div class="w-px bg-slate-200 self-stretch my-0.5 shrink-0"></div>

                                        {{-- Detail Agenda Kanan --}}
                                        <div class="min-w-0 flex-1 flex flex-col justify-center">
                                            <h4 class="font-semibold text-slate-900 text-sm sm:text-[15px] line-clamp-2 leading-snug group-hover/ag:text-[#13416B] transition-colors"
                                                x-text="ag.title"></h4>
                                            <div class="mt-2 flex flex-col gap-1 text-xs text-slate-600"
                                                x-show="ag.time_label || ag.location">
                                                <span class="inline-flex items-center gap-2 truncate" x-show="ag.time_label">
                                                    <i class="far fa-clock text-[10px] text-slate-400 w-3.5 text-center shrink-0" aria-hidden="true"></i>
                                                    <span class="truncate" x-text="ag.time_label"></span>
                                                </span>
                                                <span class="inline-flex items-center gap-2 truncate" x-show="ag.location">
                                                    <i class="fas fa-map-marker-alt text-[10px] text-slate-400 w-3.5 text-center shrink-0" aria-hidden="true"></i>
                                                    <span class="truncate" x-text="ag.location"></span>
                                                </span>
                                            </div>
                                        </div>
                                    </button>
                                </template>

                                {{-- Indikator Muat Lebih Banyak Saat Scroll --}}
                                <div x-show="agendaLoadingMore" x-cloak class="py-4 text-center text-xs text-slate-500 flex items-center justify-center gap-2">
                                    <i class="fas fa-circle-notch fa-spin text-[#13416B]" aria-hidden="true"></i>
                                    <span>Memuat agenda lainnya...</span>
                                </div>
                                <div x-show="!agendaLoadingMore && hasMoreAgendas" class="py-3 text-center text-xs text-slate-500">
                                    Scroll ke bawah untuk memuat agenda berikutnya
                                </div>
                            </div>
                        </template>

                        <template x-if="visibleAgendas.length === 0">
                            <div class="py-10 text-center text-slate-500 text-sm">
                                Belum ada agenda kegiatan terjadwal.
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL AGENDA --}}
    <div x-show="activeAgenda !== null" x-cloak style="display: none;"
        class="fixed inset-0 z-[1000] flex items-center justify-center p-4 bg-slate-900/60"
        role="dialog" aria-modal="true" aria-labelledby="agenda-modal-title">
        <div @click="activeAgenda = null" class="absolute inset-0"></div>
        <div x-show="activeAgenda !== null"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            class="relative bg-white rounded-xl shadow-xl border border-slate-200 w-full max-w-2xl max-h-[88vh] flex flex-col overflow-hidden">

            <template x-if="activeAgenda">
                <div class="flex flex-col overflow-hidden max-h-[88vh]">
                    <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between gap-3 shrink-0">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#13416B]">
                            Detail Agenda
                        </span>
                        <button type="button" @click="activeAgenda = null"
                            class="w-9 h-9 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-200/70 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 flex items-center justify-center transition-colors cursor-pointer"
                            aria-label="Tutup detail agenda">
                            <i class="fas fa-times" aria-hidden="true"></i>
                        </button>
                    </div>

                    <div class="overflow-y-auto custom-scrollbar p-6 space-y-4">
                        <div>
                            <h3 id="agenda-modal-title"
                                class="font-['Oswald',sans-serif] text-xl sm:text-2xl font-semibold text-slate-900 leading-snug"
                                x-text="activeAgenda.title"></h3>
                            <div class="flex flex-wrap items-center gap-4 text-xs text-slate-600 mt-3 pb-3.5 border-b border-slate-200">
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="far fa-calendar-alt text-[#13416B]" aria-hidden="true"></i>
                                    <span x-text="activeAgenda.date"></span>
                                </span>
                                <template x-if="activeAgenda.time_label">
                                    <span class="inline-flex items-center gap-1.5">
                                        <i class="far fa-clock text-[#13416B]" aria-hidden="true"></i>
                                        <span x-text="activeAgenda.time_label"></span>
                                    </span>
                                </template>
                                <template x-if="activeAgenda.location">
                                    <span class="inline-flex items-center gap-1.5">
                                        <i class="fas fa-map-marker-alt text-[#13416B]" aria-hidden="true"></i>
                                        <span x-text="activeAgenda.location"></span>
                                    </span>
                                </template>
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="far fa-user text-[#13416B]" aria-hidden="true"></i>
                                    <span x-text="activeAgenda.author"></span>
                                </span>
                            </div>
                        </div>

                        <div class="space-y-3 text-sm sm:text-[15px] text-slate-700 leading-relaxed">
                            <template x-for="(p, idx) in activeAgenda.paragraphs" :key="idx">
                                <p x-text="p"></p>
                            </template>
                        </div>
                    </div>

                    <div class="px-6 py-3.5 border-t border-slate-200 bg-slate-50 flex justify-end shrink-0">
                        <button type="button" @click="activeAgenda = null"
                            class="min-h-[40px] px-5 py-2 text-sm font-semibold text-white bg-[#13416B] hover:bg-[#0F3558] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 rounded-lg transition-colors cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</section>
