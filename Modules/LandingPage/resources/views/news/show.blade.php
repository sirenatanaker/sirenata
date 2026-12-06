@php
    $articleDate = $article->created_at instanceof \Carbon\CarbonInterface
        ? $article->created_at
        : \Carbon\Carbon::parse($article->created_at ?? now());

    $paragraphs = is_array($article->content ?? null)
        ? $article->content
        : array_filter([(string) ($article->excerpt ?? '')]);

    $wordCount = str_word_count(implode(' ', $paragraphs));
    $readMinutes = max(1, (int) ceil($wordCount / 180));
    $shareUrl = url()->current();
@endphp

<x-landingpage::layouts.master :title="($article->title ?? 'Detail Berita') . ' - SIRENATA'">
    @push('styles')
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Kalam:wght@400;700&family=Oswald:wght@400;600;700&display=swap');

            .font-kalam {
                font-family: 'Kalam', cursive;
            }
        </style>
    @endpush

    <section class="pt-24 sm:pt-28 pb-16 sm:pb-20 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Breadcrumb & Tombol Kembali --}}
            <div class="flex flex-wrap items-center justify-between gap-3 mb-6 sm:mb-8">
                <nav class="flex items-center gap-2 text-xs sm:text-sm text-slate-500 min-w-0" aria-label="Breadcrumb">
                    <a href="{{ route('landingpage.index') }}" class="hover:text-[#13416B] transition-colors shrink-0">Beranda</a>
                    <i class="fas fa-chevron-right text-[9px] text-slate-400 shrink-0"></i>
                    <a href="{{ route('landingpage.news.index') }}" class="hover:text-[#13416B] transition-colors shrink-0">Berita</a>
                    <i class="fas fa-chevron-right text-[9px] text-slate-400 shrink-0"></i>
                    <a href="{{ route('landingpage.news.index', ['kategori' => $article->category]) }}"
                        class="text-[#13416B] font-semibold truncate">
                        {{ $article->category }}
                    </a>
                </nav>

                <a href="{{ route('landingpage.news.index') }}"
                    class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#13416B] hover:text-blue-700 transition-colors shrink-0">
                    <i class="fas fa-arrow-left text-[11px]"></i>
                    <span>Kembali ke Daftar Berita</span>
                </a>
            </div>

            {{-- Layout 2 Kolom: Artikel Utama (8) + Berita Terkait & Divisi (4) --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

                {{-- Kolom Kiri: Konten Artikel Penuh --}}
                <article class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="p-6 sm:p-8 lg:p-10">
                        {{-- Badge Kategori Divisi Pusrenaker --}}
                        <a href="{{ route('landingpage.news.index', ['kategori' => $article->category]) }}"
                            class="font-kalam inline-block px-3.5 py-0.5 mb-4 text-xs sm:text-sm font-bold tracking-wide text-white bg-[#13416B] hover:bg-blue-700 rounded-full transition-colors">
                            {{ $article->category }}
                        </a>

                        {{-- Judul Artikel --}}
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-slate-900 leading-tight mb-4 tracking-wide"
                            style="font-family: 'Oswald', sans-serif;">
                            {{ $article->title }}
                        </h1>

                        {{-- Metadata Artikel --}}
                        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs sm:text-sm text-slate-500 pb-6 mb-6 border-b border-slate-100">
                            <span class="inline-flex items-center gap-1.5">
                                <i class="far fa-calendar-alt text-[#13416B]"></i>
                                <span>{{ $articleDate->locale('id')->translatedFormat('d F Y') }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <i class="far fa-user text-[#13416B]"></i>
                                <span>{{ $article->author ?? 'Pusrenaker · SIRENATA' }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <i class="far fa-eye text-[#13416B]"></i>
                                <span>{{ number_format((int) ($article->views ?? 0), 0, ',', '.') }} dibaca</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <i class="far fa-clock text-[#13416B]"></i>
                                <span>{{ $readMinutes }} menit baca</span>
                            </span>
                        </div>

                        {{-- Gambar Utama Artikel --}}
                        @if (!empty($article->image))
                            <figure class="mb-7 rounded-2xl overflow-hidden border border-slate-200/70 bg-slate-100 aspect-[16/9]">
                                <img src="{{ $article->image }}" alt="{{ $article->title }}"
                                    class="w-full h-full object-cover" />
                            </figure>
                        @endif

                        {{-- Ringkasan Pembuka --}}
                        @if (!empty($article->excerpt))
                            <p class="text-base sm:text-lg font-medium text-slate-800 leading-relaxed mb-6 pl-4 border-l-4 border-[#13416B]">
                                {{ $article->excerpt }}
                            </p>
                        @endif

                        {{-- Isi Paragraf Artikel --}}
                        <div class="space-y-5 text-sm sm:text-base text-slate-700 leading-relaxed">
                            @foreach ($paragraphs as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>

                        {{-- Bar Bagikan Artikel --}}
                        <div class="mt-9 pt-6 border-t border-slate-200/80 flex flex-wrap items-center justify-between gap-4"
                            x-data="{ copied: false, copyLink() { navigator.clipboard?.writeText(@js($shareUrl)).then(() => { this.copied = true; setTimeout(() => this.copied = false, 2200); }); } }">
                            <span class="text-xs sm:text-sm font-bold text-slate-700">Bagikan berita ini:</span>
                            <div class="flex items-center gap-2">
                                <a href="https://wa.me/?text={{ urlencode($article->title . ' - ' . $shareUrl) }}"
                                    target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white border border-emerald-200/80 transition-colors">
                                    <i class="fab fa-whatsapp text-sm"></i>
                                    <span>WhatsApp</span>
                                </a>
                                <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode($shareUrl) }}"
                                    target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-800 hover:text-white border border-slate-200 transition-colors">
                                    <i class="fab fa-x-twitter text-xs"></i>
                                    <span>X</span>
                                </a>
                                <button type="button" @click="copyLink()"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-[#13416B]/8 text-[#13416B] hover:bg-[#13416B] hover:text-white border border-[#13416B]/15 transition-colors cursor-pointer">
                                    <i class="fas text-xs" :class="copied ? 'fa-check' : 'fa-link'"></i>
                                    <span x-text="copied ? 'Tautan Disalin!' : 'Salin Tautan'"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </article>

                {{-- Kolom Kanan: Sidebar Berita Terkait & Divisi Pusrenaker --}}
                <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">
                    {{-- Berita Terkait --}}
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6">
                        <div class="flex items-center justify-between gap-2 pb-3.5 mb-4 border-b border-slate-100">
                            <h2 class="text-lg font-bold text-slate-900 tracking-wide"
                                style="font-family: 'Oswald', sans-serif;">
                                Berita <span class="text-[#13416B]">Terkait</span>
                            </h2>
                            <a href="{{ route('landingpage.news.index') }}"
                                class="text-xs font-bold text-[#13416B] hover:underline">
                                Semua
                            </a>
                        </div>

                        <div class="divide-y divide-slate-100">
                            @foreach ($related as $rel)
                                @php
                                    $relDate = $rel->created_at instanceof \Carbon\CarbonInterface
                                        ? $rel->created_at
                                        : \Carbon\Carbon::parse($rel->created_at ?? now());
                                @endphp
                                <a href="{{ route('landingpage.news.show', $rel->slug) }}"
                                    class="group flex items-start gap-3.5 py-3.5 first:pt-0 last:pb-0">
                                    <div class="w-20 h-16 rounded-xl overflow-hidden bg-slate-100 shrink-0">
                                        @if (!empty($rel->image))
                                            <img src="{{ $rel->image }}" alt="{{ $rel->title }}" loading="lazy"
                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" />
                                        @endif
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <span class="font-kalam text-[11px] font-bold tracking-wide text-[#13416B] block mb-0.5">
                                            {{ $rel->category }}
                                        </span>
                                        <h3 class="text-xs sm:text-[13px] font-semibold text-slate-900 group-hover:text-[#13416B] transition-colors line-clamp-2 leading-snug">
                                            {{ $rel->title }}
                                        </h3>
                                        <span class="text-[11px] text-slate-400 mt-1 block">
                                            {{ $relDate->locale('id')->translatedFormat('d M Y') }}
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Divisi Pusrenaker --}}
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6">
                        <h2 class="text-lg font-bold text-slate-900 tracking-wide pb-3.5 mb-4 border-b border-slate-100"
                            style="font-family: 'Oswald', sans-serif;">
                            Divisi <span class="text-[#13416B]">Pusrenaker</span>
                        </h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($categories as $cat)
                                <a href="{{ route('landingpage.news.index', ['kategori' => $cat]) }}"
                                    class="font-kalam px-3.5 py-1.5 rounded-full text-xs sm:text-[13px] font-bold tracking-wide transition-colors {{ $article->category === $cat ? 'bg-[#13416B] text-white' : 'bg-slate-100 text-[#13416B] hover:bg-[#13416B] hover:text-white' }}">
                                    {{ $cat }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </aside>

            </div>
        </div>
    </section>
</x-landingpage::layouts.master>
