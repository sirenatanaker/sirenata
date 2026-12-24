@props([
    'videoProfile' => null,
    'galleries' => [],
])

@php
    $galleryCategories = collect($galleries['categories'] ?? [])->values();
    $allPhotos = collect($galleries['all'] ?? [])->values();
    $fourthImage = $galleries['fourthImage'] ?? null;
    $emptyCardsCount = max(0, 3 - $galleryCategories->count());
@endphp

<section id="galeri"
    class="relative py-16 sm:py-20 lg:py-24 px-4 sm:px-6 lg:px-8 bg-slate-900 overflow-hidden bg-center bg-cover md:bg-fixed"
    style="background-image: url('{{ asset('images/gedung_kemnaker_bg.webp') }}');"
    x-data="{
        isVideoPlaying: false,

        playVideo() {
            this.isVideoPlaying = true;
            this.$nextTick(() => {
                const v = this.$refs.galleryVideo;
                if (v) {
                    if (v.currentTime < 0.5) v.currentTime = 0;
                    v.play().catch(() => {});
                }
            });
        },
        stopVideo() {
            const v = this.$refs.galleryVideo;
            if (v) v.pause();
            this.isVideoPlaying = false;
        }
    }"
    @keydown.escape.window="if (isVideoPlaying) stopVideo()">

    {{-- Overlay Gelap Tajam --}}
    <div class="absolute inset-0 bg-gradient-to-r from-[#0B1E36]/85 via-slate-900/90 to-slate-900/95" aria-hidden="true"></div>

    <div class="max-w-7xl mx-auto relative z-10">
        {{-- Header Section --}}
        <div class="mb-8 md:mb-10 reveal-up">
            <div class="flex flex-col md:flex-row md:justify-between md:items-end gap-4">
                <div class="max-w-2xl">
                    <h2 class="font-['Oswald',sans-serif] text-3xl sm:text-4xl lg:text-[46px] font-semibold text-white mb-3 leading-[1.18]">
                        Galeri <span class="text-amber-400">Kegiatan</span>
                    </h2>
                    <p class="text-slate-300 text-base sm:text-[17px] leading-relaxed">
                        Kenali lebih dekat ekosistem SIRENATA, pelaksanaan bimbingan teknis ketenagakerjaan,
                        serta dokumentasi kegiatan bersama aparatur dan praktisi di seluruh Indonesia.
                    </p>
                </div>
                <a href="{{ route('landingpage.gallery.index') }}"
                    class="hidden md:inline-flex items-center gap-2 min-h-[40px] px-4 py-2 rounded-lg border border-white/25 bg-white/5 text-sm font-semibold text-white hover:bg-white/15 hover:border-white/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 transition-colors shrink-0">
                    <span>Lihat Semua Galeri</span>
                    <i class="fas fa-chevron-right text-[11px]" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        {{-- 3-Column Grid (2/3 Video + 1/3 Grid Album 2x2) --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8 items-stretch">

            {{-- Kolom Kiri (2/3): Video Profil Interaktif --}}
            <div class="lg:col-span-2 relative group rounded-xl overflow-hidden border border-white/15 h-[280px] sm:h-[400px] md:h-[450px] w-full bg-slate-950 reveal-left">
                @if (!empty($videoProfile?->video_url))
                    <video x-ref="galleryVideo"
                        src="{{ $videoProfile->video_url }}#t=0.1"
                        preload="metadata"
                        playsinline
                        :controls="isVideoPlaying"
                        @ended="isVideoPlaying = false"
                        class="absolute inset-0 w-full h-full transition-transform duration-500"
                        :class="isVideoPlaying ? 'object-contain bg-black' : 'object-cover group-hover:scale-[1.02]'"></video>

                    {{-- Overlay Tombol Play & Judul Sebelum Diputar --}}
                    <button type="button" x-show="!isVideoPlaying" @click="playVideo()"
                        aria-label="Putar video {{ $videoProfile->title }}"
                        class="absolute inset-0 w-full h-full text-left cursor-pointer z-10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-amber-400">
                        <div class="absolute inset-0 bg-slate-950/35 group-hover:bg-slate-950/25 transition-colors" aria-hidden="true"></div>

                        {{-- Tombol Play Tengah --}}
                        <div class="absolute inset-0 flex items-center justify-center z-20 pb-14 sm:pb-0">
                            <span class="w-14 h-14 sm:w-16 sm:h-16 md:w-[72px] md:h-[72px] bg-[#0B5CFF] group-hover:bg-[#094EE0] rounded-full flex items-center justify-center text-white shadow-lg transition-colors duration-200">
                                <i class="fas fa-play text-base sm:text-xl ml-1" aria-hidden="true"></i>
                            </span>
                        </div>

                        {{-- Teks Bawah Video --}}
                        <div class="absolute bottom-0 left-0 p-4 sm:p-6 md:p-8 w-full bg-gradient-to-t from-slate-950/95 via-slate-950/55 to-transparent z-10">
                            <h3 class="font-['Oswald',sans-serif] text-lg sm:text-2xl md:text-[28px] font-semibold text-white mb-1 sm:mb-1.5 leading-snug line-clamp-2">
                                {{ $videoProfile->title }}
                            </h3>
                            <p class="text-slate-200 text-xs sm:text-sm md:text-[15px] line-clamp-2 max-w-2xl leading-relaxed">
                                {{ $videoProfile->description }}
                            </p>
                        </div>
                    </button>

                    {{-- Tombol Tutup Saat Video Sedang Diputar --}}
                    <button type="button" x-show="isVideoPlaying" x-cloak @click="stopVideo()"
                        class="absolute top-3 right-3 z-30 w-10 h-10 rounded-lg bg-slate-950/80 hover:bg-slate-950 text-white flex items-center justify-center border border-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 transition-colors cursor-pointer"
                        title="Tutup pemutar video"
                        aria-label="Tutup pemutar video">
                        <i class="fas fa-times text-sm" aria-hidden="true"></i>
                    </button>
                @else
                    <div class="absolute inset-0 flex flex-col items-center justify-center bg-[#13416B]/25 text-slate-300">
                        <i class="fas fa-play-circle text-4xl mb-2.5 text-slate-400" aria-hidden="true"></i>
                        <span class="text-sm font-semibold">Video profil belum tersedia</span>
                    </div>
                @endif
            </div>

            {{-- Kolom Kanan (1/3): Grid 2x2 Album Kategori + Lihat Galeri --}}
            <div class="lg:col-span-1 grid grid-cols-2 gap-4 h-[320px] sm:h-[400px] md:h-[450px] reveal-right">
                @foreach ($galleryCategories as $gal)
                    <a href="{{ route('landingpage.gallery.index', ['kategori' => $gal->slug ?? \Illuminate\Support\Str::slug($gal->category)]) }}"
                        class="group relative h-full pt-2 block text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 rounded-xl">
                        {{-- Efek Lapisan Album Halus --}}
                        <span class="pointer-events-none absolute top-0 inset-x-4 h-5 rounded-t-xl bg-white/10 border border-white/15" aria-hidden="true"></span>
                        <span class="pointer-events-none absolute top-1 inset-x-2 h-5 rounded-t-xl bg-white/15 border border-white/20" aria-hidden="true"></span>

                        {{-- Kartu Utama Album --}}
                        <div class="relative z-10 h-full w-full rounded-xl overflow-hidden border border-white/15 bg-slate-900">
                            <img src="{{ $gal->image }}" alt="{{ $gal->category }}" loading="lazy"
                                class="absolute inset-0 w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]" />
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/25 to-transparent" aria-hidden="true"></div>

                            {{-- Badge Jumlah Foto --}}
                            <span class="absolute top-2.5 right-2.5 z-20 inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-slate-950/75 border border-white/15 text-white text-[11px] font-semibold tabular-nums">
                                <i class="far fa-images text-[10px]" aria-hidden="true"></i>
                                <span>{{ $gal->count ?? 0 }}</span>
                            </span>

                            <div class="absolute bottom-0 left-0 p-3.5 w-full z-20">
                                <h4 class="text-white font-semibold text-sm sm:text-[15px] leading-snug group-hover:text-amber-300 transition-colors line-clamp-2">
                                    {{ $gal->category }}
                                </h4>
                            </div>
                        </div>
                    </a>
                @endforeach

                @for ($i = 0; $i < $emptyCardsCount; $i++)
                    <div class="relative rounded-xl overflow-hidden h-full bg-slate-800/40 border border-white/10 flex flex-col items-center justify-center text-slate-400">
                        <i class="far fa-image text-xl mb-1.5 opacity-70" aria-hidden="true"></i>
                        <span class="text-xs font-medium">Belum ada foto</span>
                    </div>
                @endfor

                {{-- Kartu ke-4: Lihat Semua Galeri --}}
                <a href="{{ route('landingpage.gallery.index') }}"
                    class="group relative rounded-xl overflow-hidden h-full block bg-slate-800/50 border border-white/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
                    @if ($fourthImage)
                        <img src="{{ $fourthImage }}" alt="Lihat seluruh dokumentasi galeri SIRENATA" loading="lazy"
                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]" />
                    @endif
                    <div class="absolute inset-0 flex items-center justify-center bg-slate-950/75 group-hover:bg-[#13416B]/85 transition-colors">
                        <div class="text-center relative z-10 px-3">
                            <div class="bg-white/15 rounded-lg w-10 h-10 flex items-center justify-center mx-auto mb-2 border border-white/20">
                                <i class="far fa-images text-base text-white" aria-hidden="true"></i>
                            </div>
                            <span class="text-white text-sm font-semibold block">Lihat Galeri</span>
                            @if ($allPhotos->count() > 0)
                                <span class="text-xs text-slate-300 tabular-nums">{{ $allPhotos->count() }} Dokumentasi</span>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
