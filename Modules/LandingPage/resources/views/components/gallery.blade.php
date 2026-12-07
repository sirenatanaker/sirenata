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
    class="relative py-14 sm:py-18 lg:py-20 px-4 sm:px-6 lg:px-8 bg-slate-900 overflow-hidden bg-center bg-cover md:bg-fixed"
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
    }">

    {{-- Overlay Gelap Tajam (Selaras dengan Section Statistik SIRENATA) --}}
    <div class="absolute inset-0 bg-gradient-to-r from-[#0B1E36]/80 via-slate-900/88 to-slate-900/95"></div>

    <div class="max-w-7xl mx-auto relative z-10">
        {{-- Header Section (Selaras dengan Section Lain di Landing Page) --}}
        <div class="mb-8 md:mb-10 reveal-up">
            <h2 class="section-title !text-3xl sm:!text-4xl lg:!text-[44px] text-white mb-3 tracking-wide">
                Galeri <span class="text-amber-400">Kegiatan</span>
            </h2>
            <p class="text-slate-300 text-sm sm:text-base max-w-2xl leading-relaxed">
                Kenali lebih dekat ekosistem SIRENATA, pelaksanaan bimbingan teknis ketenagakerjaan,
                serta dokumentasi kegiatan bersama aparatur dan praktisi di seluruh Indonesia.
            </p>
        </div>

        {{-- 3-Column Grid (2 Kolom Video + 1 Kolom 2x2 Galeri Foto Menuju /galeri) --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8 items-stretch">

            {{-- Kolom Kiri (2/3): Video Interaktif (Thumbnail Bawaan Video) --}}
            <div class="lg:col-span-2 relative group rounded-2xl overflow-hidden shadow-lg h-[280px] sm:h-[400px] md:h-[450px] w-full bg-slate-950 border border-white/10 reveal-left">
                @if (!empty($videoProfile?->video_url))
                    <video x-ref="galleryVideo"
                        src="{{ $videoProfile->video_url }}#t=0.1"
                        preload="metadata"
                        playsinline
                        :controls="isVideoPlaying"
                        @ended="isVideoPlaying = false"
                        class="absolute inset-0 w-full h-full transition-transform duration-700"
                        :class="isVideoPlaying ? 'object-contain bg-black' : 'object-cover group-hover:scale-105'"></video>

                    {{-- Overlay Play & Judul Sebelum Diputar --}}
                    <div x-show="!isVideoPlaying" @click="playVideo()"
                        class="absolute inset-0 cursor-pointer z-10">
                        <div class="absolute inset-0 bg-black/35 group-hover:bg-black/25 transition-colors"></div>

                        {{-- Tombol Play Tengah --}}
                        <div class="absolute inset-0 flex items-center justify-center z-20 pb-12 sm:pb-0">
                            <div class="w-12 h-12 sm:w-16 sm:h-16 md:w-20 md:h-20 bg-blue-600/90 group-hover:bg-blue-500 rounded-full flex items-center justify-center text-white shadow-xl backdrop-blur-sm group-hover:scale-110 transition-all duration-300">
                                <i class="fas fa-play text-base sm:text-xl md:text-2xl ml-0.5 sm:ml-1"></i>
                            </div>
                        </div>

                        {{-- Teks Bawah Video (Responsif Mobile 2 Line Clamp) --}}
                        <div class="absolute bottom-0 left-0 p-3.5 sm:p-5 md:p-8 w-full bg-gradient-to-t from-slate-950/95 via-slate-900/55 to-transparent z-10">
                            <h3 class="text-base sm:text-xl md:text-3xl font-semibold text-white mb-1 sm:mb-1.5 tracking-wide leading-snug line-clamp-2"
                                style="font-family: 'Oswald', sans-serif;">
                                {{ $videoProfile->title }}
                            </h3>
                            <p class="text-slate-300 text-[11px] sm:text-sm md:text-base line-clamp-2 max-w-2xl leading-snug sm:leading-relaxed">
                                {{ $videoProfile->description }}
                            </p>
                        </div>
                    </div>

                    {{-- Tombol Tutup Saat Video Sedang Diputar --}}
                    <button type="button" x-show="isVideoPlaying" x-cloak @click="stopVideo()"
                        class="absolute top-3 right-3 z-30 w-9 h-9 rounded-full bg-black/65 hover:bg-black/85 text-white flex items-center justify-center border border-white/20 transition-colors cursor-pointer"
                        title="Tutup pemutar video"
                        aria-label="Tutup pemutar video">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                @else
                    <div class="absolute inset-0 flex flex-col items-center justify-center bg-[#13416B]/30 text-slate-300/60">
                        <i class="fas fa-play-circle text-5xl mb-3 opacity-60"></i>
                        <span class="text-base font-semibold">Video Belum Tersedia</span>
                    </div>
                @endif
            </div>

            {{-- Kolom Kanan (1/3): Grid 2x2 Galeri Kategori (Stacked Album) + Kartu "Lihat Galeri" --}}
            <div class="lg:col-span-1 grid grid-cols-2 gap-4 h-[320px] sm:h-[400px] md:h-[450px] reveal-right">
                @foreach ($galleryCategories as $gal)
                    <a href="{{ route('landingpage.gallery.index', ['kategori' => $gal->slug ?? \Illuminate\Support\Str::slug($gal->category)]) }}"
                        class="group relative h-full pt-2.5 block text-left">
                        {{-- Efek Lapisan Tumpukan Foto di Balik Kartu (Stacked Album) --}}
                        <span class="pointer-events-none absolute top-0 inset-x-5 h-6 rounded-t-2xl bg-white/10 border border-white/15 transition-transform duration-300 group-hover:-translate-y-1"
                            aria-hidden="true"></span>
                        <span class="pointer-events-none absolute top-1 inset-x-2.5 h-6 rounded-t-2xl bg-white/18 border border-white/20 transition-transform duration-300 group-hover:-translate-y-0.5"
                            aria-hidden="true"></span>

                        {{-- Kartu Utama Album Foto --}}
                        <div class="relative z-10 h-full w-full rounded-2xl overflow-hidden shadow-lg border border-white/15 bg-slate-900">
                            <img src="{{ $gal->image }}" alt="{{ $gal->category }}" loading="lazy"
                                class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-900/25 to-transparent"></div>

                            {{-- Badge Jumlah Foto di Pojok Kanan Atas --}}
                            <span class="absolute top-2.5 right-2.5 z-20 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-950/65 backdrop-blur-md border border-white/20 text-white text-[10px] sm:text-[11px] font-semibold shadow-sm">
                                <i class="far fa-images text-[10px] text-amber-300"></i>
                                <span>{{ $gal->count ?? 0 }} Foto</span>
                            </span>

                            <div class="absolute bottom-0 left-0 p-3.5 md:p-4 w-full z-20">
                                <h4 class="text-white font-semibold text-sm md:text-base leading-tight group-hover:text-amber-300 transition-colors line-clamp-2">
                                    {{ $gal->category }}
                                </h4>
                            </div>
                        </div>
                    </a>
                @endforeach

                @for ($i = 0; $i < $emptyCardsCount; $i++)
                    <div class="relative rounded-2xl overflow-hidden shadow-sm h-full bg-slate-800/40 border border-white/10 flex flex-col items-center justify-center text-slate-400">
                        <i class="far fa-image text-2xl mb-2 opacity-60"></i>
                        <span class="text-xs font-semibold">Belum ada foto</span>
                    </div>
                @endfor

                {{-- Kartu ke-4: Lihat Semua Galeri (Pindah ke /galeri) --}}
                <a href="{{ route('landingpage.gallery.index') }}"
                    class="group relative rounded-2xl overflow-hidden shadow-md h-full block bg-slate-800/40 border border-white/15">
                    @if ($fourthImage)
                        <img src="{{ $fourthImage }}" alt="Lihat Galeri SIRENATA" loading="lazy"
                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                    @endif
                    <div class="absolute inset-0 flex items-center justify-center bg-slate-950/75 group-hover:bg-[#13416B]/85 transition-colors">
                        <div class="text-center relative z-10 px-2">
                            <div class="bg-white/15 rounded-full w-11 h-11 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform duration-300 border border-white/20">
                                <i class="far fa-images text-lg text-white"></i>
                            </div>
                            <span class="text-white text-xs sm:text-sm font-semibold block">Lihat Galeri</span>
                            @if ($allPhotos->count() > 0)
                                <span class="text-[11px] text-slate-300">{{ $allPhotos->count() }} Dokumentasi</span>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
