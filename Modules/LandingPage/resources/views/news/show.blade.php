@php
    $articleDate = $article->created_at instanceof \Carbon\CarbonInterface
        ? $article->created_at
        : \Carbon\Carbon::parse($article->created_at ?? now());

    $readMinutes = (int) ($article->read_minutes ?? 1);
    $shareUrl = url()->current();
    $shareHost = parse_url($shareUrl, PHP_URL_HOST) ?: 'sirenata.kemnaker.go.id';
    $breadcrumbTitle = \Illuminate\Support\Str::limit($article->title ?? 'Artikel', 48);
@endphp

<x-landingpage::layouts.master
    :title="($article->title ?? 'Detail Berita') . ' - SIRENATA'"
    :metaDescription="\Illuminate\Support\Str::limit(strip_tags((string) ($article->excerpt ?? $article->title ?? '')), 155)"
    :ogImage="!empty($article->image) ? $article->image : null"
    ogType="article">
    @push('styles')
        <style>
            .article-content p {
                margin-bottom: 1.15rem;
                line-height: 1.82;
            }
            .article-content p:last-child {
                margin-bottom: 0;
            }
            .article-content h1,
            .article-content h2,
            .article-content h3,
            .article-content h4 {
                font-weight: 700;
                margin-top: 1.85rem;
                margin-bottom: 0.75rem;
                color: #0f172a;
                line-height: 1.35;
            }
            .article-content h1 { font-size: 1.65rem; }
            .article-content h2 { font-size: 1.4rem; }
            .article-content h3 { font-size: 1.15rem; }
            .article-content ul {
                list-style-type: disc;
                padding-left: 1.5rem;
                margin-bottom: 1.15rem;
            }
            .article-content ol {
                list-style-type: decimal;
                padding-left: 1.5rem;
                margin-bottom: 1.15rem;
            }
            .article-content li {
                margin-bottom: 0.4rem;
                line-height: 1.75;
            }
            .article-content img {
                border-radius: 0.75rem;
                max-width: 100%;
                height: auto;
                margin: 1.5rem auto;
                border: 1px solid #e2e8f0;
            }
            .article-content a {
                color: #13416B;
                text-decoration: underline;
                text-underline-offset: 2px;
                font-weight: 500;
            }
            .article-content a:hover {
                color: #0B5CFF;
            }
            .article-content blockquote {
                border-left: 3px solid #13416B;
                background-color: #f8fafc;
                padding: 0.9rem 1.2rem;
                border-radius: 0 0.5rem 0.5rem 0;
                color: #475569;
                margin: 1.5rem 0;
            }
            .article-content .ql-align-center { text-align: center; }
            .article-content .ql-align-right { text-align: right; }
            .article-content .ql-align-justify { text-align: justify; }
        </style>
    @endpush

    <section class="pt-24 sm:pt-28 pb-10 lg:pb-16 bg-slate-50 min-h-screen"
        x-data="{
            isShareModalOpen: false,
            showToast: false,
            copied: false,
            toastTimer: null,
            copiedTimer: null,
            canNativeShare: typeof navigator !== 'undefined' && !!navigator.share,
            shareUrl: @js($shareUrl),
            shareTitle: @js($article->title ?? ''),
            openShareModal() {
                this.isShareModalOpen = true;
                document.body.style.overflow = 'hidden';
            },
            closeShareModal() {
                this.isShareModalOpen = false;
                document.body.style.overflow = '';
            },
            async triggerNativeShare() {
                if (!this.canNativeShare) return;
                try {
                    await navigator.share({ title: this.shareTitle, url: this.shareUrl });
                    this.closeShareModal();
                } catch (e) {}
            },
            copyLink() {
                const onCopied = () => {
                    this.copied = true;
                    this.showToast = true;
                    clearTimeout(this.copiedTimer);
                    clearTimeout(this.toastTimer);
                    this.copiedTimer = setTimeout(() => { this.copied = false; }, 2400);
                    this.toastTimer = setTimeout(() => { this.showToast = false; }, 3500);
                };

                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(this.shareUrl).then(onCopied);
                } else {
                    const input = document.createElement('input');
                    input.value = this.shareUrl;
                    document.body.appendChild(input);
                    input.select();
                    document.execCommand('copy');
                    document.body.removeChild(input);
                    onCopied();
                }
            }
        }"
        @keydown.escape.window="if (isShareModalOpen) closeShareModal()">

        <div class="max-w-7xl mx-auto px-0 lg:px-8">

            {{-- Banner Pratinjau Draft (Khusus Super Admin) --}}
            @if (!empty($article->is_draft))
                <div class="mx-4 lg:mx-0 mb-5 px-4 py-3 rounded-xl bg-amber-50 border border-amber-300 text-amber-950 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 text-xs sm:text-sm font-medium">
                        <i class="fas fa-file-pen text-amber-700 shrink-0" aria-hidden="true"></i>
                        <span><strong>Mode Pratinjau Draft:</strong> Berita ini belum dipublikasikan dan tidak terlihat oleh pengunjung umum.</span>
                    </div>
                    <a href="{{ route('super-admin.news.edit', $article->id) }}"
                        class="inline-flex items-center gap-1.5 min-h-[36px] px-3.5 py-1.5 rounded-lg bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]">
                        <i class="fas fa-edit" aria-hidden="true"></i>
                        <span>Kembali ke Editor</span>
                    </a>
                </div>
            @endif

            {{-- Breadcrumb --}}
            <div class="mb-5 md:mb-6 px-4 lg:px-0">
                <nav class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-slate-500" aria-label="Breadcrumb">
                    <a href="{{ route('landingpage.index') }}"
                        class="hover:text-[#13416B] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] rounded-xs">
                        Beranda
                    </a>
                    <i class="fas fa-chevron-right text-[9px] text-slate-400" aria-hidden="true"></i>
                    <a href="{{ route('landingpage.news.index') }}"
                        class="hover:text-[#13416B] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] rounded-xs">
                        Berita
                    </a>
                    <i class="fas fa-chevron-right text-[9px] text-slate-400" aria-hidden="true"></i>
                    <span class="text-slate-900 font-medium truncate max-w-[200px] sm:max-w-md" aria-current="page">
                        {{ $breadcrumbTitle }}
                    </span>
                </nav>
            </div>

            {{-- Layout 2 Kolom: Kiri (8/12 Artikel) + Kanan (4/12 Sidebar Sticky) --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-0 lg:gap-8 items-start">

                {{-- KIRI: Konten Utama Artikel --}}
                <main class="lg:col-span-8 min-w-0 bg-white rounded-none lg:rounded-xl border-y lg:border border-slate-200 shadow-2xs overflow-hidden">

                    {{-- Header Artikel --}}
                    <header class="p-6 sm:p-8 md:p-10 border-b border-slate-100">
                        <div class="flex items-center justify-between gap-3 mb-3.5">
                            <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs sm:text-sm text-slate-500 tabular-nums">
                                @if (!empty($article->category))
                                    <span class="font-medium text-slate-600">{{ $article->category }}</span>
                                    <span class="text-slate-300" aria-hidden="true">&bull;</span>
                                @endif
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="far fa-clock text-[11px] text-slate-400" aria-hidden="true"></i>
                                    <span>{{ $readMinutes }} menit baca</span>
                                </span>
                            </div>

                            {{-- Tombol Bagikan (Mobile) --}}
                            <button type="button" @click="openShareModal()"
                                class="sm:hidden shrink-0 inline-flex items-center gap-1.5 min-h-[36px] px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-700 hover:border-[#13416B] hover:text-[#13416B] text-xs font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                                aria-label="Bagikan berita">
                                <i class="fas fa-share-nodes text-[11px]" aria-hidden="true"></i>
                                <span>Bagikan</span>
                            </button>
                        </div>

                        <h1 class="text-2xl sm:text-3xl lg:text-[36px] font-bold text-slate-900 leading-[1.22] tracking-[-0.01em] mb-5">
                            {{ $article->title }}
                        </h1>

                        <div class="flex flex-wrap items-center justify-between gap-4">
                            {{-- Tanggal & Tayangan --}}
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs sm:text-sm text-slate-500 tabular-nums">
                                <time datetime="{{ $articleDate->toDateString() }}" class="inline-flex items-center gap-1.5">
                                    <i class="far fa-calendar-alt text-xs text-slate-400" aria-hidden="true"></i>
                                    <span>{{ $articleDate->locale('id')->translatedFormat('d F Y') }}</span>
                                </time>
                                <span class="text-slate-300" aria-hidden="true">&bull;</span>
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="far fa-eye text-xs text-slate-400" aria-hidden="true"></i>
                                    <span>{{ number_format((int) ($article->views ?? 0), 0, ',', '.') }} tayangan</span>
                                </span>
                            </div>

                            {{-- Tombol Bagikan (Desktop) --}}
                            <button type="button" @click="openShareModal()"
                                class="hidden sm:inline-flex items-center gap-2 min-h-[38px] px-4 py-2 rounded-lg bg-white border border-slate-200 text-slate-700 hover:border-[#13416B] hover:text-[#13416B] hover:bg-slate-50 text-xs font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]">
                                <i class="fas fa-share-nodes text-xs" aria-hidden="true"></i>
                                <span>Bagikan</span>
                            </button>
                        </div>
                    </header>

                    {{-- Featured Image --}}
                    @if (!empty($article->image))
                        <figure class="w-full h-64 sm:h-80 md:h-[420px] relative bg-slate-100 overflow-hidden border-b border-slate-100">
                            <img src="{{ $article->image }}" alt="{{ $article->title }}"
                                class="w-full h-full object-cover" />
                        </figure>
                    @endif

                    {{-- Isi Artikel (Rich HTML) --}}
                    <article class="p-6 sm:p-8 md:p-10 text-slate-700 text-base md:text-[17px] leading-[1.82] article-content">
                        {!! $article->content_html ?? '' !!}
                    </article>
                </main>

                {{-- KANAN: Sidebar Sticky (Berita Terpopuler + Kategori Berita) --}}
                <aside class="lg:col-span-4 min-w-0 flex flex-col gap-0 lg:gap-6 -mt-px lg:mt-0 lg:sticky lg:top-24">

                    {{-- Panel 1: Berita Terpopuler --}}
                    @if (isset($popular) && $popular->count() > 0)
                        <div class="bg-white rounded-none lg:rounded-xl border-y lg:border border-slate-200 shadow-2xs p-5 sm:p-6">
                            <h2 class="text-lg font-semibold text-slate-900 pb-3 mb-4 border-b border-slate-100"
                                style="font-family: 'Oswald', sans-serif;">
                                Berita Terpopuler
                            </h2>
                            <ol class="divide-y divide-slate-100">
                                @foreach ($popular as $idx => $pop)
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
                    @endif

                    {{-- Panel 2: Kategori Berita --}}
                    @if (isset($categories) && count($categories) > 0)
                        <div class="bg-white rounded-none lg:rounded-xl border-y lg:border border-slate-200 shadow-2xs -mt-px lg:mt-0 p-5 sm:p-6">
                            <h2 class="text-lg font-semibold text-slate-900 pb-3 mb-4 border-b border-slate-100"
                                style="font-family: 'Oswald', sans-serif;">
                                Kategori Berita
                            </h2>
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('landingpage.news.index') }}"
                                    class="inline-flex items-center gap-2 min-h-[38px] px-3 py-1.5 rounded-lg border text-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] bg-white text-slate-700 border-slate-200 hover:border-[#13416B]/50 hover:text-[#13416B] font-medium">
                                    <span>Semua</span>
                                    <span class="tabular-nums text-[11px] text-slate-500">
                                        {{ $totalAllNews ?? 0 }}
                                    </span>
                                </a>
                                @foreach ($categories as $cat)
                                    @php
                                        $isCurrentCat = ($article->category ?? '') === $cat;
                                    @endphp
                                    <a href="{{ route('landingpage.news.index', ['kategori' => $cat]) }}"
                                        @if ($isCurrentCat) aria-current="true" @endif
                                        class="inline-flex items-center gap-2 min-h-[38px] px-3 py-1.5 rounded-lg border text-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] {{ $isCurrentCat ? 'bg-[#13416B] text-white border-[#13416B] font-semibold' : 'bg-white text-slate-700 border-slate-200 hover:border-[#13416B]/50 hover:text-[#13416B] font-medium' }}">
                                        <span>{{ $cat }}</span>
                                        <span class="tabular-nums text-[11px] {{ $isCurrentCat ? 'text-white/80' : 'text-slate-500' }}">
                                            {{ $categoryCounts[$cat] ?? 0 }}
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </aside>
            </div>

            {{-- BAWAH ARTIKEL: Berita Terkait --}}
            @if (isset($related) && $related->count() > 0)
                <section class="-mt-px lg:mt-14 pt-0 lg:pt-10 lg:border-t lg:border-slate-200 px-0" aria-labelledby="related-news-heading">
                    <div class="flex items-center justify-between gap-4 bg-white lg:bg-transparent border-y border-slate-200 lg:border-y-0 px-5 sm:px-6 lg:px-0 py-4 lg:py-0 mb-0 lg:mb-6">
                        <h2 id="related-news-heading"
                            class="text-xl sm:text-2xl font-semibold text-slate-900"
                            style="font-family: 'Oswald', sans-serif;">
                            Berita Terkait
                        </h2>
                        <a href="{{ route('landingpage.news.index') }}"
                            class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-[#13416B] hover:text-[#0F3558] transition-colors shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] rounded-xs">
                            <span>Lihat Semua Berita</span>
                            <i class="fas fa-chevron-right text-[10px]" aria-hidden="true"></i>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-0 lg:gap-6 -mt-px lg:mt-0">
                        @foreach ($related as $item)
                            @php
                                $itemDate = $item->created_at instanceof \Carbon\CarbonInterface
                                    ? $item->created_at
                                    : \Carbon\Carbon::parse($item->created_at ?? now());
                            @endphp
                            <a href="{{ route('landingpage.news.show', $item->slug) }}"
                                class="group bg-white rounded-none lg:rounded-xl overflow-hidden border-y border-x-0 sm:border-r lg:border-x border-slate-200 shadow-2xs hover:border-[#13416B]/40 hover:shadow-sm flex flex-col transition-all duration-200 -mt-px lg:mt-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]">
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
                                    <h3 class="font-semibold text-slate-900 text-base leading-snug mb-4 group-hover:text-[#13416B] transition-colors line-clamp-2">
                                        {{ $item->title }}
                                    </h3>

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
                </section>
            @endif
        </div>

        {{-- Share Modal --}}
        <div x-show="isShareModalOpen" x-cloak style="display: none;"
            x-transition:enter="transition-opacity ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[1050] flex items-end sm:items-center justify-center bg-slate-950/60 p-0 sm:p-4"
            @click="closeShareModal()" role="dialog" aria-modal="true" aria-labelledby="share-modal-title">

            <div x-show="isShareModalOpen"
                x-transition:enter="transition ease-out duration-200 transform"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-2 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-150 transform"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-2 sm:scale-95"
                class="bg-white rounded-t-2xl sm:rounded-xl shadow-xl border border-slate-200 w-full sm:max-w-lg overflow-hidden"
                @click.stop>

                {{-- Handle Mobile --}}
                <div class="sm:hidden flex justify-center pt-3 pb-1">
                    <span class="w-10 h-1 rounded-full bg-slate-200" aria-hidden="true"></span>
                </div>

                {{-- Header Modal --}}
                <div class="px-6 pt-4 sm:pt-5 pb-4 border-b border-slate-100 flex items-start justify-between gap-4">
                    <div>
                        <h3 id="share-modal-title" class="text-base sm:text-lg font-semibold text-slate-900">
                            Bagikan Berita
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Sebarkan informasi ini ke rekan atau media sosial Anda.
                        </p>
                    </div>
                    <button type="button" @click="closeShareModal()"
                        class="w-9 h-9 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 flex items-center justify-center transition-colors shrink-0 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                        aria-label="Tutup dialog bagikan">
                        <i class="fas fa-times text-sm" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="p-6 space-y-5">
                    {{-- Pratinjau Mini Artikel --}}
                    <div class="flex items-center gap-3.5 p-3 rounded-lg bg-slate-50 border border-slate-200">
                        @if (!empty($article->image))
                            <div class="w-20 h-14 rounded-md overflow-hidden bg-slate-200 shrink-0">
                                <img src="{{ $article->image }}" alt="{{ $article->title }}" class="w-full h-full object-cover" />
                            </div>
                        @else
                            <div class="w-14 h-14 rounded-md bg-slate-200/70 text-slate-500 flex items-center justify-center shrink-0">
                                <i class="far fa-newspaper text-lg" aria-hidden="true"></i>
                            </div>
                        @endif
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-slate-500 truncate">{{ $shareHost }}</p>
                            <p class="text-sm font-semibold text-slate-900 leading-snug line-clamp-2 mt-0.5">
                                {{ $article->title }}
                            </p>
                        </div>
                    </div>

                    {{-- Daftar Platform Media Sosial --}}
                    <div>
                        <p class="text-xs font-semibold text-slate-600 mb-3">
                            Bagikan ke Platform
                        </p>
                        <div class="grid grid-cols-5 gap-2">
                            <a href="https://wa.me/?text={{ urlencode($article->title . ' - ' . $shareUrl) }}"
                                target="_blank" rel="noopener noreferrer"
                                class="group flex flex-col items-center gap-1.5 py-2 px-1 rounded-lg hover:bg-slate-50 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]">
                                <span class="w-11 h-11 rounded-xl bg-emerald-600 text-white flex items-center justify-center">
                                    <i class="fab fa-whatsapp text-lg" aria-hidden="true"></i>
                                </span>
                                <span class="text-[11px] font-medium text-slate-600 group-hover:text-slate-900">WhatsApp</span>
                            </a>

                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}"
                                target="_blank" rel="noopener noreferrer"
                                class="group flex flex-col items-center gap-1.5 py-2 px-1 rounded-lg hover:bg-slate-50 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]">
                                <span class="w-11 h-11 rounded-xl bg-[#1877F2] text-white flex items-center justify-center">
                                    <i class="fab fa-facebook-f text-base" aria-hidden="true"></i>
                                </span>
                                <span class="text-[11px] font-medium text-slate-600 group-hover:text-slate-900">Facebook</span>
                            </a>

                            <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode($shareUrl) }}"
                                target="_blank" rel="noopener noreferrer"
                                class="group flex flex-col items-center gap-1.5 py-2 px-1 rounded-lg hover:bg-slate-50 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]">
                                <span class="w-11 h-11 rounded-xl bg-slate-900 text-white flex items-center justify-center">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                    </svg>
                                </span>
                                <span class="text-[11px] font-medium text-slate-600 group-hover:text-slate-900">X</span>
                            </a>

                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($shareUrl) }}"
                                target="_blank" rel="noopener noreferrer"
                                class="group flex flex-col items-center gap-1.5 py-2 px-1 rounded-lg hover:bg-slate-50 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]">
                                <span class="w-11 h-11 rounded-xl bg-[#0A66C2] text-white flex items-center justify-center">
                                    <i class="fab fa-linkedin-in text-base" aria-hidden="true"></i>
                                </span>
                                <span class="text-[11px] font-medium text-slate-600 group-hover:text-slate-900">LinkedIn</span>
                            </a>

                            <a href="mailto:?subject={{ rawurlencode($article->title) }}&body={{ rawurlencode($article->title . "\n\n" . $shareUrl) }}"
                                class="group flex flex-col items-center gap-1.5 py-2 px-1 rounded-lg hover:bg-slate-50 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]">
                                <span class="w-11 h-11 rounded-xl bg-slate-100 text-slate-700 border border-slate-200 group-hover:bg-[#13416B] group-hover:text-white group-hover:border-[#13416B] flex items-center justify-center transition-colors">
                                    <i class="far fa-envelope text-base" aria-hidden="true"></i>
                                </span>
                                <span class="text-[11px] font-medium text-slate-600 group-hover:text-slate-900">Email</span>
                            </a>
                        </div>
                    </div>

                    {{-- Kolom Salin Tautan --}}
                    <div>
                        <label for="share-link-input" class="block text-xs font-semibold text-slate-600 mb-2">
                            Salin Tautan
                        </label>
                        <div class="flex items-center gap-2 p-1.5 pl-3 rounded-lg bg-slate-50 border border-slate-200 focus-within:border-[#13416B] focus-within:bg-white transition-colors">
                            <i class="fas fa-link text-xs text-slate-400 shrink-0" aria-hidden="true"></i>
                            <input id="share-link-input" type="text" readonly :value="shareUrl" @click="$event.target.select()"
                                class="w-full bg-transparent border-0 text-xs sm:text-sm text-slate-700 focus:ring-0 p-0 truncate select-all" />
                            <button type="button" @click="copyLink()"
                                :class="copied ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-[#13416B] hover:bg-[#0F3558]'"
                                class="shrink-0 inline-flex items-center gap-1.5 min-h-[38px] px-4 py-2 rounded-md text-white text-xs font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]">
                                <i class="fas fa-check text-[11px]" x-show="copied" x-cloak aria-hidden="true"></i>
                                <i class="far fa-copy text-[11px]" x-show="!copied" aria-hidden="true"></i>
                                <span x-text="copied ? 'Tersalin' : 'Salin'"></span>
                            </button>
                        </div>
                    </div>

                    {{-- Tombol Bagikan Bawaan Perangkat --}}
                    <button type="button" x-show="canNativeShare" x-cloak @click="triggerNativeShare()"
                        class="w-full min-h-[42px] inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]">
                        <i class="fas fa-ellipsis-h text-xs text-slate-400" aria-hidden="true"></i>
                        <span>Bagikan lewat aplikasi lain di perangkat ini</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Toast Notification saat Tautan Disalin --}}
        <div x-show="showToast" x-cloak style="display: none;"
            x-transition:enter="transition duration-200 ease-out transform" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition duration-150 ease-in transform" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
            class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[1100] inline-flex items-center gap-2.5 px-4 py-2.5 rounded-lg bg-slate-900 text-white shadow-lg border border-white/10 text-xs sm:text-sm font-medium whitespace-nowrap"
            role="status" aria-live="polite">
            <i class="fas fa-check text-emerald-400 text-xs" aria-hidden="true"></i>
            <span>Tautan berita berhasil disalin</span>
        </div>
    </section>
</x-landingpage::layouts.master>
