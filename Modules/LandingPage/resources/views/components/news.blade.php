@props([
    'news' => collect(),
    'announcements' => collect(),
])

@php
    $newsCollection = collect($news)->values();
    $announcementCollection = collect($announcements)->values();
    $mainNews = $newsCollection->first();
    $subNews = $newsCollection->slice(1, 3)->values();

    $monthMap = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agt',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    $serializeArticle = static function ($item) {
        $dateObj = $item->created_at instanceof \Carbon\CarbonInterface
            ? $item->created_at
            : \Carbon\Carbon::parse($item->created_at ?? now());

        return [
            'id'         => (string) ($item->id ?? ''),
            'slug'       => (string) ($item->slug ?? ''),
            'title'      => (string) ($item->title ?? ''),
            'category'   => (string) ($item->category ?? 'Berita'),
            'author'     => (string) ($item->author ?? 'Tim SIRENATA'),
            'image'      => $item->image ?? null,
            'views'      => (int) ($item->views ?? 0),
            'date'       => $dateObj->locale('id')->translatedFormat('d F Y'),
            'excerpt'    => (string) ($item->excerpt ?? ''),
            'paragraphs' => is_array($item->content ?? null) ? $item->content : array_filter([(string) ($item->excerpt ?? '')]),
        ];
    };

    $allArticlesPayload = $newsCollection
        ->concat($announcementCollection)
        ->map($serializeArticle)
        ->values();

    $newsCategories = $allArticlesPayload->pluck('category')->filter()->unique()->values();
@endphp

<section id="berita"
    class="relative py-14 sm:py-18 lg:py-20 px-4 sm:px-6 lg:px-8 bg-white border-t border-slate-200 overflow-hidden"
    x-data="{
        allArticles: @js($allArticlesPayload),
        activeArticle: null,
        showArchiveModal: false,
        archiveFilter: 'Semua',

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
            return this.allArticles.filter(a => a.category === this.archiveFilter);
        }
    }"
    @keydown.escape.window="activeArticle = null; showArchiveModal = false">

    <div class="max-w-7xl mx-auto">
        {{-- Header Section (Mengikuti gaya border-l-4 Oswald dari referensi) --}}
        <div class="mb-6 md:mb-10 border-b border-slate-200 pb-4 md:pb-0 reveal-up">
            <div class="relative block">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-slate-800 pl-4 border-l-4 border-[#13416B] mb-3 sm:mb-2 tracking-tight"
                    style="font-family: 'Oswald', sans-serif;">
                    Berita &amp; Pengumuman
                </h2>
                <div class="flex flex-col md:flex-row md:justify-between md:items-end ml-0 sm:ml-4 gap-4">
                    <p class="text-slate-600 text-sm md:text-base max-w-2xl leading-relaxed md:pb-4">
                        Ikuti perkembangan informasi terbaru seputar kebijakan perencanaan ketenagakerjaan,
                        pelaksanaan bimbingan teknis, dan pengumuman resmi SIRENATA.
                    </p>
                    <button type="button" @click="openArchive('Semua')"
                        class="hidden md:inline-flex items-center text-[#13416B] hover:text-blue-700 text-sm font-semibold transition-colors shrink-0 md:pb-4 md:-mb-px border-b-2 border-transparent hover:border-[#13416B] cursor-pointer">
                        <span>Lihat berita lainnya</span>
                        <i class="fas fa-chevron-right text-[11px] ml-1.5"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Main 3-Column Grid (2 Kolom Berita + 1 Kolom Pengumuman Auto-Scroll) --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-stretch">

            {{-- Kolom Kiri (2/3): 1 Berita Utama + 3 Sub-Berita --}}
            <div class="lg:col-span-2 flex flex-col gap-6 reveal-left">
                @if ($mainNews)
                    @php
                        $mainDate = $mainNews->created_at instanceof \Carbon\CarbonInterface
                            ? $mainNews->created_at
                            : \Carbon\Carbon::parse($mainNews->created_at ?? now());
                    @endphp
                    <button type="button" @click="openArticle('{{ $mainNews->id }}')"
                        class="group relative rounded-xl overflow-hidden shadow-lg h-[280px] sm:h-[350px] md:h-[400px] w-full block text-left transition-all duration-500 cursor-pointer">
                        @if (!empty($mainNews->image))
                            <img src="{{ $mainNews->image }}" alt="{{ $mainNews->title }}" loading="lazy"
                                class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
                        @else
                            <div class="absolute inset-0 w-full h-full bg-slate-200 flex items-center justify-center">
                                <i class="fas fa-newspaper text-5xl text-slate-400 opacity-50"></i>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/45 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 p-5 md:p-8 w-full">
                            <span class="inline-block px-3.5 py-1 mb-3 text-xs sm:text-sm font-bold text-white bg-[#13416B] rounded-full shadow-sm"
                                style="font-family: 'Kalam', cursive;">
                                {{ $mainNews->category ?? 'Kegiatan' }}
                            </span>
                            <h3 class="text-lg sm:text-xl md:text-3xl font-bold text-white mb-1.5 sm:mb-2 group-hover:text-blue-300 transition-colors line-clamp-2 leading-snug">
                                {{ $mainNews->title }}
                            </h3>
                            <p class="text-slate-200 text-xs sm:text-sm md:text-base line-clamp-2 leading-relaxed">
                                {{ $mainNews->excerpt }}
                            </p>
                            <div class="mt-4 flex items-center justify-between text-slate-300 text-xs md:text-sm">
                                <div class="flex items-center gap-1.5">
                                    <i class="far fa-calendar-alt text-xs"></i>
                                    <span>{{ $mainDate->locale('id')->translatedFormat('d F Y') }}</span>
                                </div>
                                <span class="flex items-center gap-1.5 font-medium">
                                    <i class="far fa-eye text-blue-400"></i>
                                    <span>{{ number_format((int) ($mainNews->views ?? 0), 0, ',', '.') }}</span>
                                </span>
                            </div>
                        </div>
                    </button>
                @else
                    <div class="h-[280px] sm:h-[350px] md:h-[400px] w-full bg-slate-100 rounded-xl flex items-center justify-center border border-dashed border-slate-300">
                        <span class="text-slate-400 text-sm font-medium">Berita Belum Tersedia</span>
                    </div>
                @endif

                {{-- 3 Sub-News Cards --}}
                @if ($subNews->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 md:gap-6">
                        @foreach ($subNews as $index => $item)
                            @php
                                $subDate = $item->created_at instanceof \Carbon\CarbonInterface
                                    ? $item->created_at
                                    : \Carbon\Carbon::parse($item->created_at ?? now());
                            @endphp
                            <button type="button" @click="openArticle('{{ $item->id }}')"
                                class="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg border border-slate-200/80 flex flex-row sm:flex-col h-full text-left transition-all duration-300 cursor-pointer {{ $index === 2 ? 'sm:hidden xl:flex' : '' }}">
                                <div class="w-2/5 sm:w-full min-h-[120px] sm:h-40 overflow-hidden relative shrink-0 bg-slate-100">
                                    @if (!empty($item->image))
                                        <img src="{{ $item->image }}" alt="{{ $item->title }}" loading="lazy"
                                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" />
                                    @else
                                        <div class="absolute inset-0 w-full h-full flex items-center justify-center">
                                            <i class="fas fa-newspaper text-2xl text-slate-400 opacity-50"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-3.5 sm:p-4 flex flex-col flex-grow justify-center sm:justify-start">
                                    <span class="text-xs sm:text-sm font-bold tracking-wide text-[#13416B] mb-1"
                                        style="font-family: 'Kalam', cursive;">
                                        {{ $item->category ?? 'Berita' }}
                                    </span>
                                    <h4 class="font-bold text-slate-900 text-sm sm:text-[15px] mb-1.5 group-hover:text-[#13416B] transition-colors line-clamp-2 leading-snug">
                                        {{ $item->title }}
                                    </h4>
                                    <p class="text-xs text-slate-500 line-clamp-2 mb-3 leading-relaxed">
                                        {{ $item->excerpt }}
                                    </p>
                                    <div class="mt-auto flex items-center justify-between text-slate-400 text-[11px] pt-1 border-t border-slate-100">
                                        <div class="flex items-center gap-1">
                                            <i class="far fa-calendar-alt text-[10px]"></i>
                                            <span>{{ $subDate->locale('id')->translatedFormat('d M Y') }}</span>
                                        </div>
                                        <span class="flex items-center gap-1 font-medium text-slate-500">
                                            <i class="far fa-eye text-blue-500 text-[10px]"></i>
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
                    <button type="button" @click="openArchive('Semua')"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#13416B] hover:underline cursor-pointer">
                        <span>Lihat berita lainnya</span>
                        <i class="fas fa-chevron-right text-[11px]"></i>
                    </button>
                </div>
            </div>

            {{-- Kolom Kanan (1/3): Panel Pengumuman Auto-Scroll --}}
            <div class="lg:col-span-1 relative h-[520px] lg:h-auto reveal-right">
                <div class="absolute inset-0 bg-white rounded-xl shadow-md border border-slate-200/80 flex flex-col overflow-hidden">
                    {{-- Header Pengumuman --}}
                    <div class="p-5 md:p-6 border-b border-slate-200/80 bg-slate-50 z-20 flex items-center justify-between shadow-2xs shrink-0">
                        <h3 class="text-base md:text-xl font-bold text-slate-800 flex items-center gap-2.5">
                            <i class="far fa-bell text-[#13416B]"></i>
                            <span>Pengumuman</span>
                        </h3>
                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#13416B]/10 text-[#13416B]">
                            {{ $announcementCollection->count() }} Terbaru
                        </span>
                    </div>

                    {{-- Marquee Auto-Scroll Container --}}
                    <div class="relative flex-1 overflow-hidden group bg-white z-10 min-h-0">
                        @if ($announcementCollection->count() >= 3)
                            <div class="absolute top-0 left-0 w-full h-8 bg-gradient-to-b from-white to-transparent z-20 pointer-events-none"></div>
                            <div class="absolute bottom-0 left-0 w-full h-8 bg-gradient-to-t from-white to-transparent z-20 pointer-events-none"></div>
                        @endif

                        @if ($announcementCollection->isNotEmpty())
                            @php $loopTimes = $announcementCollection->count() >= 3 ? 2 : 1; @endphp
                            <div class="flex flex-col {{ $loopTimes === 2 ? 'animate-scroll-y group-hover:[animation-play-state:paused]' : 'overflow-y-auto custom-scrollbar h-full' }}">
                                @for ($copy = 0; $copy < $loopTimes; $copy++)
                                    <div class="flex flex-col">
                                        @foreach ($announcementCollection as $ann)
                                            @php
                                                $annDate = $ann->created_at instanceof \Carbon\CarbonInterface
                                                    ? $ann->created_at
                                                    : \Carbon\Carbon::parse($ann->created_at ?? now());
                                                $dayStr = $annDate->format('d');
                                                $monthStr = $monthMap[(int) $annDate->format('n')] ?? 'Jan';
                                            @endphp
                                            <button type="button" @click="openArticle('{{ $ann->id }}')"
                                                class="w-full text-left p-4 sm:p-5 border-b border-slate-100 hover:bg-blue-50/60 transition-colors flex items-start gap-3.5 cursor-pointer">
                                                <div class="bg-[#13416B]/10 text-[#13416B] rounded-lg px-2.5 py-2 text-center min-w-[58px] shrink-0"
                                                    style="font-family: 'Kalam', cursive;">
                                                    <span class="block text-xl font-bold leading-none">{{ $dayStr }}</span>
                                                    <span class="block text-xs uppercase mt-1 font-bold">{{ $monthStr }}</span>
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <h4 class="font-bold text-slate-900 text-sm mb-1 line-clamp-2 leading-snug">
                                                        {{ $ann->title }}
                                                    </h4>
                                                    <p class="text-xs text-slate-500 line-clamp-3 leading-relaxed">
                                                        {{ $ann->excerpt }}
                                                    </p>
                                                </div>
                                            </button>
                                        @endforeach
                                    </div>
                                @endfor
                            </div>
                        @else
                            <div class="p-6 text-center text-slate-400 text-sm h-full flex items-center justify-center">
                                Tidak ada pengumuman saat ini.
                            </div>
                        @endif
                    </div>

                    {{-- Footer Pengumuman --}}
                    <div class="p-4 bg-white z-20 border-t border-slate-200/80 text-center shrink-0">
                        <button type="button" @click="openArchive('Pengumuman')"
                            class="text-sm font-semibold text-[#13416B] hover:text-blue-700 transition-colors cursor-pointer">
                            Lihat Semua Pengumuman
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL BERITA / PENGUMUMAN --}}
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
                        <span class="inline-block px-3 py-0.5 text-xs font-bold text-white bg-[#13416B] rounded-full"
                            style="font-family: 'Kalam', cursive;"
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
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="far fa-user text-[#13416B]"></i>
                                    <span x-text="activeArticle.author"></span>
                                </span>
                                <template x-if="activeArticle.views > 0">
                                    <span class="inline-flex items-center gap-1.5">
                                        <i class="far fa-eye text-blue-500"></i>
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

    {{-- MODAL ARSIP BERITA & PENGUMUMAN --}}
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
                        Arsip Berita &amp; Pengumuman SIRENATA
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pilih kategori untuk menelusuri berita atau pengumuman resmi terbaru.</p>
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
                @foreach ($newsCategories as $cat)
                    <button type="button" @click="archiveFilter = '{{ $cat }}'"
                        class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-colors shrink-0 cursor-pointer"
                        :class="archiveFilter === '{{ $cat }}' ? 'bg-[#13416B] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>

            <div class="p-6 overflow-y-auto custom-scrollbar grid grid-cols-1 md:grid-cols-2 gap-4">
                <template x-for="item in filteredArchive" :key="item.id">
                    <button type="button" @click="showArchiveModal = false; openArticle(item.id)"
                        class="group text-left p-4 rounded-xl border border-slate-200 hover:border-[#13416B]/40 hover:shadow-md bg-white transition-all flex flex-col cursor-pointer">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-xs font-bold text-[#13416B]" style="font-family: 'Kalam', cursive;" x-text="item.category"></span>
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
