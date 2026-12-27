<x-landingpage::layouts.master
    title="Berita &amp; Informasi - SIRENATA"
    metaDescription="Kumpulan berita dan informasi terkini Pusrenaker Kemnaker RI seputar perencanaan tenaga kerja, RTK daerah, IPK, dan bimbingan teknis SIRENATA.">
    {{-- Header Halaman Berita --}}
    <section class="relative min-h-[280px] sm:min-h-[360px] lg:min-h-[410px] pt-24 pb-10 sm:pt-32 sm:pb-14 lg:pt-36 lg:pb-16 flex items-center bg-[#0E2C49] overflow-hidden">
        <div class="absolute inset-x-0 top-16 bottom-0 sm:top-20 md:top-0 bg-cover bg-no-repeat md:bg-fixed motion-reduce:bg-scroll pointer-events-none"
            style="background-image: url('{{ asset('images/gedung_kemnaker_bg.webp') }}'); background-position: 78% 18%;"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-[#0E2C49] via-[#0E2C49]/92 to-[#0E2C49]/65 md:from-[#0E2C49] md:via-[#0E2C49]/88 md:to-[#0E2C49]/55"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
            <nav class="flex items-center gap-2 text-xs sm:text-sm text-white/70 mb-3 sm:mb-4" aria-label="Breadcrumb">
                <a href="{{ route('landingpage.index') }}"
                    class="hover:text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] rounded-xs">
                    Beranda
                </a>
                <i class="fas fa-chevron-right text-[9px] text-white/45" aria-hidden="true"></i>
                <span class="text-white font-medium" aria-current="page">Berita</span>
            </nav>

            <div class="max-w-2xl">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-semibold text-white tracking-[0.01em] leading-[1.12] mb-3"
                    style="font-family: 'Oswald', sans-serif;">
                    Berita &amp; Informasi
                </h1>
                <p class="text-white/80 text-sm sm:text-base leading-relaxed max-w-xl mb-6 sm:mb-7">
                    Kumpulan informasi terkini seputar perencanaan ketenagakerjaan,
                    pelaksanaan bimbingan teknis, dan pengembangan ekosistem SIRENATA.
                </p>

                {{-- Live Search Berita --}}
                <form action="{{ route('landingpage.news.index') }}" method="GET"
                    class="max-w-xl"
                    x-data="{
                        query: @js($search),
                        activeCategory: @js($activeCategory),
                        baseUrl: @js(route('landingpage.news.index')),
                        loading: false,
                        timer: null,
                        abortCtrl: null,
                        scheduleSearch() {
                            clearTimeout(this.timer);
                            this.timer = setTimeout(() => this.runSearch(), 300);
                        },
                        clearSearch() {
                            this.query = '';
                            clearTimeout(this.timer);
                            this.runSearch();
                        },
                        async runSearch() {
                            const url = new URL(this.baseUrl, window.location.origin);
                            if (this.activeCategory) url.searchParams.set('kategori', this.activeCategory);
                            const trimmed = this.query.trim();
                            if (trimmed) url.searchParams.set('q', trimmed);

                            if (this.abortCtrl) this.abortCtrl.abort();
                            this.abortCtrl = new AbortController();
                            this.loading = true;

                            try {
                                const res = await fetch(url.toString(), {
                                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                                    signal: this.abortCtrl.signal,
                                });
                                if (!res.ok) return;
                                const html = await res.text();
                                const doc = new DOMParser().parseFromString(html, 'text/html');
                                const nextWrapper = doc.getElementById('news-list-wrapper');
                                const currentWrapper = document.getElementById('news-list-wrapper');
                                if (nextWrapper && currentWrapper) {
                                    currentWrapper.innerHTML = nextWrapper.innerHTML;
                                }
                                window.history.replaceState({}, '', url.toString());
                            } catch (e) {
                                if (e.name !== 'AbortError') console.error(e);
                            } finally {
                                this.loading = false;
                            }
                        }
                    }"
                    @submit.prevent="clearTimeout(timer); runSearch()">
                    @if ($activeCategory !== '')
                        <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                    @endif
                    <label for="news-search-input" class="sr-only">Cari judul berita</label>
                    <div class="relative flex items-center">
                        <i class="fas fa-search absolute left-4 text-slate-400 text-sm pointer-events-none" x-show="!loading" aria-hidden="true"></i>
                        <i class="fas fa-circle-notch fa-spin absolute left-4 text-[#13416B] text-sm pointer-events-none" x-show="loading" x-cloak aria-hidden="true"></i>
                        <input id="news-search-input" type="search" name="q" x-model="query" @input="scheduleSearch()"
                            placeholder="Cari judul berita..."
                            autocomplete="off"
                            class="w-full min-h-[46px] pl-11 pr-12 py-3 rounded-lg bg-white text-slate-900 placeholder:text-slate-500 text-base sm:text-sm border border-white/20 shadow-xs focus:outline-none focus:ring-2 focus:ring-[#0B5CFF] focus:ring-offset-2 focus:ring-offset-[#0E2C49] transition-shadow">
                        <button type="button" x-show="query.length > 0" x-cloak @click="clearSearch()"
                            class="absolute right-2 w-9 h-9 rounded-md text-slate-500 hover:text-slate-800 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                            title="Hapus pencarian" aria-label="Hapus pencarian">
                            <i class="fas fa-times text-xs" aria-hidden="true"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    {{-- Konten Utama 2 Kolom: Kiri (Grid Berita) & Kanan (Kategori + Terpopuler) --}}
    <section class="py-10 sm:py-14 bg-slate-50 min-h-[60vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

                {{-- KOLOM KIRI (8/12): Grid Berita --}}
                <div id="news-list-wrapper" class="lg:col-span-8 min-w-0">

                    @if ($news->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            @foreach ($news as $item)
                                @php
                                    $itemDate = $item->created_at instanceof \Carbon\CarbonInterface
                                        ? $item->created_at
                                        : \Carbon\Carbon::parse($item->created_at ?? now());
                                @endphp
                                <a href="{{ route('landingpage.news.show', $item->slug) }}"
                                    class="group bg-white rounded-xl overflow-hidden border border-slate-200 hover:border-[#13416B]/40 shadow-2xs hover:shadow-sm flex flex-col transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] focus-visible:ring-offset-2">
                                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100 shrink-0">
                                        @if (!empty($item->image))
                                            <img src="{{ $item->image }}" alt="{{ $item->title }}" loading="lazy"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]" />
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <i class="far fa-newspaper text-3xl text-slate-300" aria-hidden="true"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="p-5 flex flex-col flex-1">
                                        <span class="text-xs font-medium text-slate-500 mb-1.5">
                                            {{ $item->category ?? 'Tim Makro' }}
                                        </span>
                                        <h2 class="font-semibold text-slate-900 text-base leading-snug mb-2 group-hover:text-[#13416B] transition-colors line-clamp-2">
                                            {{ $item->title }}
                                        </h2>
                                        <p class="text-sm text-slate-600 leading-relaxed line-clamp-2 mb-4">
                                            {{ $item->excerpt }}
                                        </p>

                                        <div class="mt-auto pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500 tabular-nums">
                                            <time datetime="{{ $itemDate->toDateString() }}" class="inline-flex items-center gap-1.5">
                                                <i class="far fa-calendar-alt text-[11px] text-slate-400" aria-hidden="true"></i>
                                                <span>{{ $itemDate->locale('id')->translatedFormat('d F Y') }}</span>
                                            </time>
                                            <span class="inline-flex items-center gap-1.5 font-medium text-slate-600">
                                                <i class="far fa-eye text-[11px] text-slate-400" aria-hidden="true"></i>
                                                <span>{{ number_format((int) ($item->views ?? 0), 0, ',', '.') }}</span>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        {{-- Pagination Backend --}}
                        @if ($news->hasPages())
                            <nav class="mt-10 pt-5 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3" aria-label="Navigasi halaman berita">
                                @if ($news->onFirstPage())
                                    <span aria-disabled="true"
                                        class="min-h-[40px] px-3.5 py-2 rounded-lg text-xs sm:text-sm font-semibold text-slate-400 bg-white border border-slate-200 cursor-not-allowed inline-flex items-center gap-1.5">
                                        <i class="fas fa-chevron-left text-[10px]" aria-hidden="true"></i>
                                        <span>Sebelumnya</span>
                                    </span>
                                @else
                                    <a href="{{ $news->previousPageUrl() }}"
                                        class="min-h-[40px] px-3.5 py-2 rounded-lg text-xs sm:text-sm font-semibold text-slate-700 bg-white border border-slate-200 hover:border-[#13416B] hover:text-[#13416B] transition-colors inline-flex items-center gap-1.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]">
                                        <i class="fas fa-chevron-left text-[10px]" aria-hidden="true"></i>
                                        <span>Sebelumnya</span>
                                    </a>
                                @endif

                                <div class="flex items-center gap-1.5 tabular-nums">
                                    @for ($p = 1; $p <= $news->lastPage(); $p++)
                                        @if ($p === $news->currentPage())
                                            <span aria-current="page"
                                                class="min-w-[40px] h-10 px-2 rounded-lg text-xs sm:text-sm font-semibold flex items-center justify-center bg-[#13416B] text-white">
                                                {{ $p }}
                                            </span>
                                        @else
                                            <a href="{{ $news->url($p) }}"
                                                class="min-w-[40px] h-10 px-2 rounded-lg text-xs sm:text-sm font-semibold flex items-center justify-center bg-white text-slate-700 border border-slate-200 hover:border-[#13416B] hover:text-[#13416B] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]">
                                                {{ $p }}
                                            </a>
                                        @endif
                                    @endfor
                                </div>

                                @if ($news->hasMorePages())
                                    <a href="{{ $news->nextPageUrl() }}"
                                        class="min-h-[40px] px-3.5 py-2 rounded-lg text-xs sm:text-sm font-semibold text-slate-700 bg-white border border-slate-200 hover:border-[#13416B] hover:text-[#13416B] transition-colors inline-flex items-center gap-1.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]">
                                        <span>Berikutnya</span>
                                        <i class="fas fa-chevron-right text-[10px]" aria-hidden="true"></i>
                                    </a>
                                @else
                                    <span aria-disabled="true"
                                        class="min-h-[40px] px-3.5 py-2 rounded-lg text-xs sm:text-sm font-semibold text-slate-400 bg-white border border-slate-200 cursor-not-allowed inline-flex items-center gap-1.5">
                                        <span>Berikutnya</span>
                                        <i class="fas fa-chevron-right text-[10px]" aria-hidden="true"></i>
                                    </span>
                                @endif
                            </nav>
                        @endif
                    @else
                        {{-- Empty State --}}
                        <div class="bg-white rounded-xl border border-slate-200 py-14 px-6 text-center">
                            <i class="far fa-newspaper text-3xl text-slate-300 mb-3 block" aria-hidden="true"></i>
                            <h2 class="text-lg font-semibold text-slate-900 mb-1.5">Berita tidak ditemukan</h2>
                            <p class="text-sm text-slate-600 max-w-md mx-auto mb-6">
                                Tidak ada berita yang cocok dengan kata kunci atau kategori yang dipilih.
                            </p>
                            <a href="{{ route('landingpage.news.index') }}"
                                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-lg bg-[#13416B] hover:bg-[#0F3558] text-white text-sm font-semibold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] focus-visible:ring-offset-2">
                                <i class="fas fa-rotate-left text-xs" aria-hidden="true"></i>
                                <span>Tampilkan Semua Berita</span>
                            </a>
                        </div>
                    @endif
                </div>

                {{-- KOLOM KANAN / SIDEBAR (4/12): Kategori Berita + Berita Terpopuler --}}
                <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">

                    {{-- Panel 1: Kategori Berita --}}
                    <div class="bg-white rounded-xl border border-slate-200 shadow-2xs p-5 sm:p-6">
                        <h2 class="text-lg font-semibold text-slate-900 pb-3 mb-4 border-b border-slate-100"
                            style="font-family: 'Oswald', sans-serif;">
                            Kategori Berita
                        </h2>

                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('landingpage.news.index', $search !== '' ? ['q' => $search] : []) }}"
                                @if ($activeCategory === '') aria-current="true" @endif
                                class="inline-flex items-center gap-2 min-h-[38px] px-3 py-1.5 rounded-lg border text-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] {{ $activeCategory === '' ? 'bg-[#13416B] text-white border-[#13416B] font-semibold' : 'bg-white text-slate-700 border-slate-200 hover:border-[#13416B]/50 hover:text-[#13416B] font-medium' }}">
                                <span>Semua</span>
                                <span class="tabular-nums text-[11px] {{ $activeCategory === '' ? 'text-white/80' : 'text-slate-500' }}">
                                    {{ $totalAllNews }}
                                </span>
                            </a>
                            @foreach ($categories as $cat)
                                @php
                                    $catParams = array_filter(['kategori' => $cat, 'q' => $search], fn ($v) => $v !== '');
                                    $isCatActive = $activeCategory === $cat;
                                @endphp
                                <a href="{{ route('landingpage.news.index', $catParams) }}"
                                    @if ($isCatActive) aria-current="true" @endif
                                    class="inline-flex items-center gap-2 min-h-[38px] px-3 py-1.5 rounded-lg border text-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] {{ $isCatActive ? 'bg-[#13416B] text-white border-[#13416B] font-semibold' : 'bg-white text-slate-700 border-slate-200 hover:border-[#13416B]/50 hover:text-[#13416B] font-medium' }}">
                                    <span>{{ $cat }}</span>
                                    <span class="tabular-nums text-[11px] {{ $isCatActive ? 'text-white/80' : 'text-slate-500' }}">
                                        {{ $categoryCounts[$cat] ?? 0 }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Panel 2: Berita Terpopuler --}}
                    <div class="bg-white rounded-xl border border-slate-200 shadow-2xs p-5 sm:p-6">
                        <h2 class="text-lg font-semibold text-slate-900 pb-3 mb-4 border-b border-slate-100"
                            style="font-family: 'Oswald', sans-serif;">
                            Berita Terpopuler
                        </h2>

                        <ol class="divide-y divide-slate-100">
                            @foreach ($popularNews as $idx => $pop)
                                @php
                                    $popDate = $pop->created_at instanceof \Carbon\CarbonInterface
                                        ? $pop->created_at
                                        : \Carbon\Carbon::parse($pop->created_at ?? now());
                                @endphp
                                <li class="py-3.5 first:pt-0 last:pb-0">
                                    <a href="{{ route('landingpage.news.show', $pop->slug) }}"
                                        class="group flex items-start gap-3.5 rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]">
                                        <span class="text-2xl font-semibold leading-none tabular-nums text-slate-300 group-hover:text-[#13416B] transition-colors w-7 shrink-0 pt-0.5"
                                            style="font-family: 'Oswald', sans-serif;" aria-hidden="true">
                                            {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <span class="text-xs font-medium text-slate-500 block mb-0.5">
                                                {{ $pop->category }}
                                            </span>
                                            <h3 class="text-sm font-semibold text-slate-900 group-hover:text-[#13416B] transition-colors line-clamp-2 leading-snug">
                                                {{ $pop->title }}
                                            </h3>
                                            <div class="mt-1.5 flex items-center gap-3 text-xs text-slate-500 tabular-nums">
                                                <time datetime="{{ $popDate->toDateString() }}">{{ $popDate->locale('id')->translatedFormat('d M Y') }}</time>
                                                <span class="inline-flex items-center gap-1 font-medium text-slate-600">
                                                    <i class="far fa-eye text-[10px] text-slate-400" aria-hidden="true"></i>
                                                    <span>{{ number_format((int) ($pop->views ?? 0), 0, ',', '.') }}</span>
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                </aside>

            </div>
        </div>
    </section>
</x-landingpage::layouts.master>
