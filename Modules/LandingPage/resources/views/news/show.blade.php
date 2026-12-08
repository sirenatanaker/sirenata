@php
    $articleDate = $article->created_at instanceof \Carbon\CarbonInterface
        ? $article->created_at
        : \Carbon\Carbon::parse($article->created_at ?? now());

    $readMinutes = (int) ($article->read_minutes ?? 1);
    $shareUrl = url()->current();
    $breadcrumbTitle = \Illuminate\Support\Str::limit($article->title ?? 'Artikel', 45);
@endphp

<x-landingpage::layouts.master :title="($article->title ?? 'Detail Berita') . ' - SIRENATA'">
    @push('styles')
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Kalam:wght@400;700&family=Oswald:wght@400;600;700&display=swap');

            .font-kalam {
                font-family: 'Kalam', cursive;
            }

            .article-content p {
                margin-bottom: 1.1rem;
                line-height: 1.85;
            }
            .article-content p:last-child {
                margin-bottom: 0;
            }
            .article-content h1,
            .article-content h2,
            .article-content h3,
            .article-content h4 {
                font-weight: 700;
                margin-top: 1.75rem;
                margin-bottom: 0.75rem;
                color: #0f172a;
                line-height: 1.35;
            }
            .article-content h1 { font-size: 1.75rem; }
            .article-content h2 { font-size: 1.45rem; }
            .article-content h3 { font-size: 1.2rem; }
            .article-content ul {
                list-style-type: disc;
                padding-left: 1.5rem;
                margin-bottom: 1.1rem;
            }
            .article-content ol {
                list-style-type: decimal;
                padding-left: 1.5rem;
                margin-bottom: 1.1rem;
            }
            .article-content li {
                margin-bottom: 0.35rem;
                line-height: 1.75;
            }
            .article-content img {
                border-radius: 0.75rem;
                max-width: 100%;
                height: auto;
                margin: 1.5rem auto;
                box-shadow: 0 4px 12px -2px rgb(15 23 42 / 0.12);
            }
            .article-content a {
                color: #13416B;
                text-decoration: underline;
                font-weight: 500;
            }
            .article-content a:hover {
                color: #1d4ed8;
            }
            .article-content blockquote {
                border-left: 4px solid #13416B;
                background-color: #f8fafc;
                padding: 0.9rem 1.15rem;
                border-radius: 0 0.5rem 0.5rem 0;
                font-style: italic;
                color: #475569;
                margin: 1.5rem 0;
            }
            .article-content .ql-align-center { text-align: center; }
            .article-content .ql-align-right { text-align: right; }
            .article-content .ql-align-justify { text-align: justify; }
        </style>
    @endpush

    <section class="pt-24 sm:pt-28 pb-6 lg:pb-16 bg-slate-50 min-h-screen"
        x-data="{
            isShareModalOpen: false,
            showToast: false,
            toastTimer: null,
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
            copyLink() {
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(this.shareUrl).then(() => {
                        this.showToast = true;
                        clearTimeout(this.toastTimer);
                        this.toastTimer = setTimeout(() => { this.showToast = false; }, 3800);
                    });
                }
            }
        }"
        @keydown.escape.window="if (isShareModalOpen) closeShareModal()">

        <div class="max-w-7xl mx-auto px-0 lg:px-8">

            {{-- Banner Pratinjau Draft (Hanya tampil jika Super Admin membuka preview draft) --}}
            @if (!empty($article->is_draft))
                <div class="mx-4 lg:mx-0 mb-5 px-4 py-3 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 flex flex-wrap items-center justify-between gap-3 shadow-xs">
                    <div class="flex items-center gap-2.5 text-xs sm:text-sm font-medium">
                        <span class="w-7 h-7 rounded-full bg-amber-200 text-amber-800 flex items-center justify-center shrink-0">
                            <i class="fas fa-file-pen text-xs"></i>
                        </span>
                        <span><strong>Mode Pratinjau Draft:</strong> Berita ini belum dipublikasikan dan tidak terlihat oleh pengunjung umum.</span>
                    </div>
                    <a href="{{ route('super-admin.news.edit', $article->id) }}"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold transition-colors">
                        <i class="fas fa-edit"></i> Kembali ke Editor
                    </a>
                </div>
            @endif

            {{-- Breadcrumb --}}
            <div class="mb-5 md:mb-7 px-4 lg:px-0">
                <nav class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-slate-500" aria-label="Breadcrumb">
                    <a href="{{ route('landingpage.news.index') }}" class="hover:text-[#13416B] transition-colors">Berita</a>
                    <i class="fas fa-chevron-right text-[9px] text-slate-400"></i>
                    <span class="text-slate-800 font-semibold truncate max-w-[220px] sm:max-w-md">{{ $breadcrumbTitle }}</span>
                </nav>
            </div>

            {{-- Layout 2 Kolom Persis Referensi: Kiri 2/3 (Konten Artikel) + Kanan 1/3 (Sidebar Menyatu) --}}
            <div class="flex flex-col lg:flex-row gap-0 lg:gap-8 items-start">

                {{-- KIRI: Konten Utama Artikel --}}
                <main class="w-full lg:w-2/3 bg-white rounded-none lg:rounded-xl shadow-xs border-y border-x-0 lg:border-x border-slate-200/80 overflow-hidden relative z-10">

                    {{-- Header Artikel --}}
                    <div class="p-6 md:p-10 border-b border-slate-100">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <div class="flex flex-wrap items-center gap-3">
                                <a href="{{ route('landingpage.news.index', ['kategori' => $article->category]) }}"
                                    class="px-3 py-1 bg-[#13416B] hover:bg-[#0f3457] text-white text-xs font-bold rounded-md uppercase tracking-wider shadow-xs transition-colors">
                                    {{ $article->category }}
                                </a>
                                <span class="text-xs sm:text-sm text-slate-500 inline-flex items-center gap-1.5">
                                    <i class="far fa-clock text-xs"></i>
                                    <span>{{ $readMinutes }} menit baca</span>
                                </span>
                            </div>

                            {{-- Tombol Bagikan (Mobile) --}}
                            <button type="button" @click="openShareModal()"
                                class="sm:hidden shrink-0 w-9 h-9 rounded-full bg-slate-100 text-slate-600 hover:bg-[#13416B]/10 hover:text-[#13416B] flex items-center justify-center transition-colors cursor-pointer"
                                title="Bagikan berita" aria-label="Bagikan berita">
                                <i class="fas fa-share-nodes text-sm"></i>
                            </button>
                        </div>

                        <h1 class="text-2xl md:text-4xl font-extrabold text-slate-900 leading-tight mb-6">
                            {{ $article->title }}
                        </h1>

                        <div class="flex flex-wrap items-center justify-between gap-4">
                            {{-- Tanggal & Tayangan --}}
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs sm:text-sm text-slate-500">
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="far fa-calendar-alt text-xs text-[#13416B]"></i>
                                    <span>{{ $articleDate->locale('id')->translatedFormat('d F Y') }}</span>
                                </span>
                                <span class="text-slate-300">&bull;</span>
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="far fa-eye text-xs text-[#13416B]"></i>
                                    <span>{{ number_format((int) ($article->views ?? 0), 0, ',', '.') }} Tayangan</span>
                                </span>
                            </div>

                            {{-- Tombol Bagikan (Desktop) --}}
                            <div class="hidden sm:flex items-center gap-2">
                                <button type="button" @click="openShareModal()"
                                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-slate-100 text-slate-600 hover:bg-[#13416B]/10 hover:text-[#13416B] text-xs font-semibold transition-colors cursor-pointer"
                                    title="Bagikan berita">
                                    <i class="fas fa-share-nodes text-sm"></i>
                                    <span>Bagikan</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Featured Image --}}
                    @if (!empty($article->image))
                        <div class="w-full h-64 sm:h-80 md:h-[420px] relative bg-slate-200 overflow-hidden">
                            <img src="{{ $article->image }}" alt="{{ $article->title }}"
                                class="w-full h-full object-cover" />
                        </div>
                    @endif

                    {{-- Isi Artikel (Hasil Teks Editor Rich HTML) --}}
                    <article class="p-6 md:p-10 text-slate-700 text-base md:text-[17px] text-justify article-content">
                        {!! $article->content_html ?? '' !!}
                    </article>
                </main>

                {{-- KANAN: Sidebar Sticky (Berita Terpopuler Bernomor 01-05 Tanpa Thumbnail + Kategori Berita) --}}
                <aside class="w-full lg:w-1/3 flex flex-col gap-0 lg:gap-6 -mt-px lg:mt-0 px-0 lg:sticky lg:top-24">

                    {{-- Panel 1: Berita Terpopuler (Poin 1: Daftar Bernomor Tanpa Thumbnail, Konsisten dengan /berita) --}}
                    @if (isset($popular) && $popular->count() > 0)
                        <div class="bg-white rounded-none lg:rounded-2xl border-y border-x-0 lg:border-x border-slate-200/80 shadow-none lg:shadow-xs p-5 sm:p-6">
                            <h2 class="text-lg font-bold text-slate-900 tracking-wide pb-3.5 mb-4 border-b border-slate-100"
                                style="font-family: 'Oswald', sans-serif;">
                                Berita <span class="text-[#13416B]">Terpopuler</span>
                            </h2>
                            <div class="divide-y divide-slate-100">
                                @foreach ($popular as $idx => $pop)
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
                    @endif

                    {{-- Panel 2: Kategori Berita --}}
                    @if (isset($categories) && count($categories) > 0)
                        <div class="bg-white rounded-none lg:rounded-2xl border-y border-x-0 lg:border-x border-slate-200/80 shadow-none lg:shadow-xs -mt-px lg:mt-0 p-5 sm:p-6">
                            <h2 class="text-lg font-bold text-slate-900 tracking-wide pb-3.5 mb-4 border-b border-slate-100"
                                style="font-family: 'Oswald', sans-serif;">
                                Kategori <span class="text-[#13416B]">Berita</span>
                            </h2>
                            <div class="flex flex-wrap gap-2.5">
                                <a href="{{ route('landingpage.news.index') }}"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full border text-xs transition-all bg-slate-50/80 text-slate-700 border-slate-200 hover:border-[#13416B]/40 hover:text-[#13416B] font-semibold">
                                    <span>Semua</span>
                                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-white text-slate-500 border border-slate-200/80">
                                        {{ $totalAllNews ?? 0 }}
                                    </span>
                                </a>
                                @foreach ($categories as $cat)
                                    @php
                                        $isCurrentCat = ($article->category ?? '') === $cat;
                                    @endphp
                                    <a href="{{ route('landingpage.news.index', ['kategori' => $cat]) }}"
                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full border text-xs transition-all {{ $isCurrentCat ? 'bg-[#13416B] text-white border-[#13416B] font-bold shadow-xs' : 'bg-slate-50/80 text-slate-700 border-slate-200 hover:border-[#13416B]/40 hover:text-[#13416B] font-semibold' }}">
                                        <span>{{ $cat }}</span>
                                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $isCurrentCat ? 'bg-white/20 text-white' : 'bg-white text-slate-500 border border-slate-200/80' }}">
                                            {{ $categoryCounts[$cat] ?? 0 }}
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </aside>
            </div>

            {{-- BAWAH ARTIKEL (Pola A): Berita Terkait dalam Grid 3 Kartu dengan Thumbnail 16:10 --}}
            @if (isset($related) && $related->count() > 0)
                <div class="-mt-px lg:mt-14 pt-0 lg:pt-10 lg:border-t lg:border-slate-200/80 px-0">
                    <div class="flex items-center justify-between gap-4 bg-white lg:bg-transparent border-y border-slate-200/80 lg:border-y-0 px-5 sm:px-6 lg:px-0 py-4 lg:py-0 mb-0 lg:mb-6">
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-wide"
                            style="font-family: 'Oswald', sans-serif;">
                            Berita <span class="text-[#13416B]">Terkait</span>
                        </h2>
                        <a href="{{ route('landingpage.news.index') }}"
                            class="group/btn inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#13416B] hover:text-blue-700 transition-colors shrink-0">
                            <span>Lihat Semua Berita</span>
                            <i class="fas fa-chevron-right text-[10px] transition-transform duration-200 group-hover/btn:translate-x-0.5"></i>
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
                                class="group bg-white rounded-none lg:rounded-2xl overflow-hidden border-y border-x-0 sm:border-r lg:border-x border-slate-200/80 shadow-none lg:shadow-xs lg:hover:shadow-lg hover:border-[#13416B]/30 lg:hover:-translate-y-0.5 flex flex-col transition-all duration-300 -mt-px lg:mt-0">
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
                                    <h3 class="font-semibold text-slate-900 text-base leading-snug mb-4 group-hover:text-[#13416B] transition-colors line-clamp-2">
                                        {{ $item->title }}
                                    </h3>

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
                </div>
            @endif
        </div>

        {{-- Share Modal (Adaptasi ShareModal.vue Referensi) --}}
        <div x-show="isShareModalOpen" x-cloak style="display: none;"
            x-transition:enter="transition-opacity duration-250" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[1050] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4"
            @click="closeShareModal()">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden" @click.stop>
                <div class="p-5 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800">Bagikan Berita</h3>
                    <button type="button" @click="closeShareModal()"
                        class="text-slate-400 hover:text-slate-600 transition-colors cursor-pointer" aria-label="Tutup">
                        <i class="fas fa-times text-base"></i>
                    </button>
                </div>
                <div class="p-6">
                    <p class="text-sm text-slate-600 mb-5 font-medium line-clamp-2">"{{ $article->title }}"</p>
                    <div class="flex gap-4 justify-center mb-6">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}"
                            target="_blank" rel="noopener noreferrer"
                            class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-200 transition-colors"
                            title="Bagikan ke Facebook">
                            <i class="fab fa-facebook-f text-base"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode($shareUrl) }}"
                            target="_blank" rel="noopener noreferrer"
                            class="w-12 h-12 rounded-full bg-slate-100 text-slate-800 flex items-center justify-center hover:bg-slate-200 transition-colors"
                            title="Bagikan ke X">
                            <i class="fab fa-x-twitter text-base"></i>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($article->title . ' - ' . $shareUrl) }}"
                            target="_blank" rel="noopener noreferrer"
                            class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center hover:bg-emerald-200 transition-colors"
                            title="Bagikan ke WhatsApp">
                            <i class="fab fa-whatsapp text-lg"></i>
                        </a>
                        <button type="button" @click="copyLink()"
                            class="w-12 h-12 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center hover:bg-slate-200 transition-colors cursor-pointer"
                            title="Salin Tautan">
                            <i class="fas fa-link text-base"></i>
                        </button>
                    </div>
                    <button type="button" @click="closeShareModal()"
                        class="w-full py-2.5 rounded-xl bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200 transition-colors cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>

        {{-- Toast Notification saat Tautan Disalin --}}
        <div x-show="showToast" x-cloak style="display: none;"
            x-transition:enter="transition duration-300 ease-out transform" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition duration-200 ease-in transform" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4"
            class="fixed top-24 right-4 sm:right-8 z-[1100] flex items-center p-4 w-full max-w-xs bg-white rounded-xl shadow-2xl border-l-4 border-[#13416B]"
            role="alert">
            <div class="inline-flex items-center justify-center shrink-0 w-9 h-9 text-[#13416B] bg-[#13416B]/10 rounded-lg">
                <i class="fas fa-check-circle text-lg"></i>
            </div>
            <div class="ml-3">
                <span class="text-sm font-bold text-slate-900 block">Tautan Disalin!</span>
                <div class="text-xs text-slate-500">Tautan berita berhasil disalin ke clipboard.</div>
            </div>
            <button type="button" @click="showToast = false"
                class="ml-auto text-slate-400 hover:text-slate-700 p-1 cursor-pointer" aria-label="Tutup notifikasi">
                <i class="fas fa-times text-xs"></i>
            </button>
        </div>
    </section>
</x-landingpage::layouts.master>
