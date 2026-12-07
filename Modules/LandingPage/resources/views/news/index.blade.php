<x-landingpage::layouts.master title="Berita &amp; Informasi - SIRENATA">
    @push('styles')
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Kalam:wght@400;700&family=Oswald:wght@400;600;700&display=swap');

            .font-kalam {
                font-family: 'Kalam', cursive;
            }
        </style>
    @endpush

    {{-- Header Halaman Berita (Responsif Mobile + Searchbar di Dalam Header) --}}
    <section class="relative min-h-[280px] sm:min-h-[380px] lg:min-h-[440px] pt-24 pb-10 sm:pt-32 sm:pb-16 lg:pt-36 lg:pb-20 flex items-center bg-slate-900 overflow-hidden">
        {{-- Background Gedung Kemnaker (Di mobile diturunkan di bawah navbar agar logo KEMNAKER RI terlihat) --}}
        <div class="absolute inset-x-0 top-16 bottom-0 sm:top-20 md:top-0 bg-cover bg-right-top md:bg-center md:bg-fixed pointer-events-none"
            style="background-image: url('{{ asset('images/gedung_kemnaker_bg.webp') }}');"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-[#0B1E36]/90 via-[#13416B]/80 to-slate-900/72 md:from-[#0B1E36]/92 md:via-[#13416B]/88 md:to-slate-900/92"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 text-xs sm:text-sm text-slate-300 mb-3 sm:mb-4" aria-label="Breadcrumb">
                <a href="{{ route('landingpage.index') }}" class="hover:text-white transition-colors">Beranda</a>
                <i class="fas fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-amber-300 font-semibold">Berita</span>
            </nav>

            <div class="max-w-2xl">
                <h1 class="text-2xl sm:text-4xl lg:text-5xl font-bold text-white tracking-wide leading-tight mb-2.5 sm:mb-3.5"
                    style="font-family: 'Oswald', sans-serif;">
                    Berita &amp; <span class="text-amber-400">Informasi</span>
                </h1>
                <p class="text-slate-200/90 text-xs sm:text-base leading-relaxed mb-5 sm:mb-7">
                    Kumpulan informasi terkini seputar perencanaan ketenagakerjaan,
                    pelaksanaan bimbingan teknis, dan pengembangan ekosistem SIRENATA.
                </p>

                {{-- Searchbar Berita di Dalam Header (Live Search Debounced Tanpa Perlu Tekan Enter) --}}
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
                    <div class="relative flex items-center">
                        <i class="fas fa-search absolute left-4 text-slate-400 text-sm pointer-events-none" x-show="!loading"></i>
                        <i class="fas fa-circle-notch fa-spin absolute left-4 text-[#13416B] text-sm pointer-events-none" x-show="loading" x-cloak></i>
                        <input type="text" name="q" x-model="query" @input="scheduleSearch()"
                            placeholder="Cari judul berita..."
                            autocomplete="off"
                            class="w-full pl-11 pr-12 py-3.5 rounded-2xl bg-white/95 text-slate-800 placeholder-slate-400 text-sm border border-white/25 shadow-lg focus:outline-none focus:ring-2 focus:ring-amber-400 transition-all">
                        <button type="button" x-show="query.length > 0" x-cloak @click="clearSearch()"
                            class="absolute right-3.5 w-7 h-7 rounded-full text-slate-400 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer"
                            title="Hapus pencarian" aria-label="Hapus pencarian">
                            <i class="fas fa-times text-xs"></i>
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

                    @if (!empty($activeAuthor) || !empty($activeTag))
                        <div class="mb-5 flex flex-wrap items-center justify-between gap-2 px-4 py-3 rounded-xl bg-white border border-slate-200/80 shadow-2xs text-xs sm:text-sm">
                            <div class="flex flex-wrap items-center gap-2 text-slate-600">
                                <span>Menampilkan berita untuk:</span>
                                @if (!empty($activeAuthor))
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#13416B]/10 text-[#13416B] font-semibold">
                                        <i class="far fa-user text-[11px]"></i> {{ $activeAuthor }}
                                    </span>
                                @endif
                                @if (!empty($activeTag))
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 font-semibold">
                                        #{{ $activeTag }}
                                    </span>
                                @endif
                            </div>
                            <a href="{{ route('landingpage.news.index') }}" class="text-xs font-bold text-[#13416B] hover:underline">
                                Reset Filter
                            </a>
                        </div>
                    @endif

                    {{-- Grid Kartu Berita (2 Kolom di Area Kiri) --}}
                    @if ($news->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            @foreach ($news as $item)
                                @php
                                    $itemDate = $item->created_at instanceof \Carbon\CarbonInterface
                                        ? $item->created_at
                                        : \Carbon\Carbon::parse($item->created_at ?? now());
                                @endphp
                                <a href="{{ route('landingpage.news.show', $item->slug) }}"
                                    class="group bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-xs hover:shadow-lg hover:border-[#13416B]/30 hover:-translate-y-0.5 flex flex-col transition-all duration-300">
                                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100 shrink-0">
                                        @if (!empty($item->image))
                                            <img src="{{ $item->image }}" alt="{{ $item->title }}" loading="lazy"
                                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <i class="fas fa-newspaper text-3xl text-slate-300"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="p-5 flex flex-col flex-1">
                                        <span class="font-kalam text-xs sm:text-[13px] font-bold tracking-wide text-[#13416B] mb-1.5">
                                            {{ $item->category ?? 'Tim Makro' }}
                                        </span>
                                        <h2 class="font-semibold text-slate-900 text-base leading-snug mb-2.5 group-hover:text-[#13416B] transition-colors line-clamp-2">
                                            {{ $item->title }}
                                        </h2>
                                        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed line-clamp-2 mb-4">
                                            {{ $item->excerpt }}
                                        </p>

                                        <div class="mt-auto pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                                            <span class="inline-flex items-center gap-1.5">
                                                <i class="far fa-calendar-alt text-[11px]"></i>
                                                <span>{{ $itemDate->locale('id')->translatedFormat('d F Y') }}</span>
                                            </span>
                                            <span class="inline-flex items-center gap-1.5 font-medium text-slate-500">
                                                <i class="far fa-eye text-[#13416B]/70 text-[11px]"></i>
                                                <span>{{ number_format((int) ($item->views ?? 0), 0, ',', '.') }}</span>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        {{-- Pagination Backend (Sebelumnya di Kiri, Nomor Halaman di Tengah, Berikutnya di Kanan) --}}
                        @if ($news->hasPages())
                            <nav class="mt-10 pt-5 border-t border-slate-200/80 flex items-center justify-between gap-3" aria-label="Navigasi halaman berita">
                                @if ($news->onFirstPage())
                                    <span class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold text-slate-400 bg-white border border-slate-200 cursor-not-allowed inline-flex items-center gap-1.5">
                                        <i class="fas fa-chevron-left text-[10px]"></i>
                                        <span>Sebelumnya</span>
                                    </span>
                                @else
                                    <a href="{{ $news->previousPageUrl() }}"
                                        class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 bg-white border border-slate-200 hover:border-[#13416B] hover:text-[#13416B] transition-colors inline-flex items-center gap-1.5">
                                        <i class="fas fa-chevron-left text-[10px]"></i>
                                        <span>Sebelumnya</span>
                                    </a>
                                @endif

                                <div class="flex items-center gap-1.5">
                                    @for ($p = 1; $p <= $news->lastPage(); $p++)
                                        <a href="{{ $news->url($p) }}"
                                            class="w-9 h-9 rounded-xl text-xs sm:text-sm font-bold flex items-center justify-center transition-colors {{ $p === $news->currentPage() ? 'bg-[#13416B] text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:border-[#13416B] hover:text-[#13416B]' }}">
                                            {{ $p }}
                                        </a>
                                    @endfor
                                </div>

                                @if ($news->hasMorePages())
                                    <a href="{{ $news->nextPageUrl() }}"
                                        class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 bg-white border border-slate-200 hover:border-[#13416B] hover:text-[#13416B] transition-colors inline-flex items-center gap-1.5">
                                        <span>Berikutnya</span>
                                        <i class="fas fa-chevron-right text-[10px]"></i>
                                    </a>
                                @else
                                    <span class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold text-slate-400 bg-white border border-slate-200 cursor-not-allowed inline-flex items-center gap-1.5">
                                        <span>Berikutnya</span>
                                        <i class="fas fa-chevron-right text-[10px]"></i>
                                    </span>
                                @endif
                            </nav>
                        @endif
                    @else
                        {{-- Empty State --}}
                        <div class="bg-white rounded-2xl border border-dashed border-slate-300 py-16 px-6 text-center">
                            <div class="w-14 h-14 rounded-2xl bg-[#13416B]/10 text-[#13416B] flex items-center justify-center mx-auto mb-4">
                                <i class="far fa-newspaper text-2xl"></i>
                            </div>
                            <h2 class="text-lg font-bold text-slate-800 mb-2">Berita tidak ditemukan</h2>
                            <p class="text-sm text-slate-500 mb-5">
                                Tidak ada berita yang cocok dengan kata kunci atau kategori yang dipilih.
                            </p>
                            <a href="{{ route('landingpage.news.index') }}"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#13416B] hover:bg-blue-700 text-white text-xs sm:text-sm font-bold transition-colors">
                                <i class="fas fa-rotate-left text-xs"></i>
                                <span>Tampilkan Semua Berita</span>
                            </a>
                        </div>
                    @endif
                </div>

                {{-- KOLOM KANAN / SIDEBAR (4/12): Kategori Divisi Pusrenaker + Berita Terpopuler --}}
                <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">

                    {{-- Panel 1: Kategori Divisi Pusrenaker (Judul Oswald, Pill Plus Jakarta Sans Gaya Pinterest) --}}
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6">
                        <h2 class="text-lg font-bold text-slate-900 tracking-wide pb-3.5 mb-4 border-b border-slate-100"
                            style="font-family: 'Oswald', sans-serif;">
                            Kategori <span class="text-[#13416B]">Berita</span>
                        </h2>

                        <div class="flex flex-wrap gap-2.5">
                            <a href="{{ route('landingpage.news.index', $search !== '' ? ['q' => $search] : []) }}"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-full border text-xs transition-all {{ $activeCategory === '' ? 'bg-[#13416B] text-white border-[#13416B] font-bold shadow-xs' : 'bg-slate-50/80 text-slate-700 border-slate-200 hover:border-[#13416B]/40 hover:text-[#13416B] font-semibold' }}">
                                <span>Semua</span>
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $activeCategory === '' ? 'bg-white/20 text-white' : 'bg-white text-slate-500 border border-slate-200/80' }}">
                                    {{ $totalAllNews }}
                                </span>
                            </a>
                            @foreach ($categories as $cat)
                                @php
                                    $catParams = array_filter(['kategori' => $cat, 'q' => $search], fn ($v) => $v !== '');
                                    $isCatActive = $activeCategory === $cat;
                                @endphp
                                <a href="{{ route('landingpage.news.index', $catParams) }}"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full border text-xs transition-all {{ $isCatActive ? 'bg-[#13416B] text-white border-[#13416B] font-bold shadow-xs' : 'bg-slate-50/80 text-slate-700 border-slate-200 hover:border-[#13416B]/40 hover:text-[#13416B] font-semibold' }}">
                                    <span>{{ $cat }}</span>
                                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $isCatActive ? 'bg-white/20 text-white' : 'bg-white text-slate-500 border border-slate-200/80' }}">
                                        {{ $categoryCounts[$cat] ?? 0 }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Panel 2: Berita Terpopuler --}}
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6">
                        <h2 class="text-lg font-bold text-slate-900 tracking-wide pb-3.5 mb-4 border-b border-slate-100"
                            style="font-family: 'Oswald', sans-serif;">
                            Berita <span class="text-[#13416B]">Terpopuler</span>
                        </h2>

                        <div class="divide-y divide-slate-100">
                            @foreach ($popularNews as $idx => $pop)
                                @php
                                    $popDate = $pop->created_at instanceof \Carbon\CarbonInterface
                                        ? $pop->created_at
                                        : \Carbon\Carbon::parse($pop->created_at ?? now());
                                @endphp
                                <a href="{{ route('landingpage.news.show', $pop->slug) }}"
                                    class="group flex items-start gap-3.5 py-3.5 first:pt-0 last:pb-0">
                                    <span class="text-2xl font-bold leading-none text-slate-300 group-hover:text-[#13416B] transition-colors w-7 shrink-0 pt-0.5"
                                        style="font-family: 'Oswald', sans-serif;">
                                        {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <span class="font-kalam text-[11px] font-bold tracking-wide text-[#13416B] block mb-0.5">
                                            {{ $pop->category }}
                                        </span>
                                        <h3 class="text-xs sm:text-[13px] font-semibold text-slate-900 group-hover:text-[#13416B] transition-colors line-clamp-2 leading-snug">
                                            {{ $pop->title }}
                                        </h3>
                                        <div class="mt-1.5 flex items-center gap-3 text-[11px] text-slate-400">
                                            <span>{{ $popDate->locale('id')->translatedFormat('d M Y') }}</span>
                                            <span class="inline-flex items-center gap-1 font-medium text-slate-500">
                                                <i class="far fa-eye text-[#13416B]/70 text-[10px]"></i>
                                                <span>{{ number_format((int) ($pop->views ?? 0), 0, ',', '.') }}</span>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                </aside>

            </div>
        </div>
    </section>
</x-landingpage::layouts.master>
