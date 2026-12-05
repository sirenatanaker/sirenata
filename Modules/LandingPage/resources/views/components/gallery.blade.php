@props([
    'videoProfile' => null,
    'galleries' => [],
])

@php
    $galleryCategories = collect($galleries['categories'] ?? [])->values();
    $allPhotos = collect($galleries['all'] ?? [])->values();
    $fourthImage = $galleries['fourthImage'] ?? null;
    $emptyCardsCount = max(0, 3 - $galleryCategories->count());

    $photosPayload = $allPhotos->map(fn ($p) => [
        'id'          => (int) ($p->id ?? 0),
        'title'       => (string) ($p->title ?? ''),
        'category'    => (string) ($p->category ?? 'Kegiatan'),
        'description' => (string) ($p->description ?? ''),
        'image'       => (string) ($p->image ?? ''),
        'date'        => (string) ($p->date ?? ''),
    ])->values();

    $categoryNames = $photosPayload->pluck('category')->filter()->unique()->values();
@endphp

<section id="galeri"
    class="relative py-14 sm:py-18 lg:py-20 px-4 sm:px-6 lg:px-8 bg-slate-900 overflow-hidden bg-center bg-cover md:bg-fixed"
    style="background-image: url('{{ asset('images/gedung_kemnaker_bg.webp') }}');"
    x-data="{
        isVideoPlaying: false,
        photos: @js($photosPayload),
        showGalleryModal: false,
        galleryFilter: 'Semua',
        lightboxPhoto: null,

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
        },

        openGallery(cat = 'Semua') {
            this.galleryFilter = cat;
            this.showGalleryModal = true;
        },
        openLightbox(photo) {
            this.lightboxPhoto = photo;
        },
        get filteredPhotos() {
            if (this.galleryFilter === 'Semua') return this.photos;
            return this.photos.filter(p => p.category === this.galleryFilter);
        },
        navigateLightbox(dir) {
            if (!this.lightboxPhoto) return;
            const list = this.filteredPhotos;
            const idx = list.findIndex(p => p.id === this.lightboxPhoto.id);
            if (idx === -1 || list.length <= 1) return;
            const nextIdx = (idx + dir + list.length) % list.length;
            this.lightboxPhoto = list[nextIdx];
        }
    }"
    @keydown.escape.window="lightboxPhoto ? (lightboxPhoto = null) : (showGalleryModal = false)">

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

        {{-- 3-Column Grid (2 Kolom Video Profil + 1 Kolom 2x2 Galeri Foto) --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8 items-stretch">

            {{-- Kolom Kiri (2/3): Video Interaktif (Thumbnail Bawaan Video) --}}
            <div class="lg:col-span-2 relative group rounded-2xl overflow-hidden shadow-lg h-[280px] sm:h-[400px] md:h-[450px] w-full bg-slate-950 border border-white/10 reveal-left">
                @if (!empty($videoProfile?->video_url))
                    {{-- Elemen Video Langsung (Menampilkan Frame Bawaan Video Sebagai Thumbnail) --}}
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
                        <div class="absolute inset-0 flex items-center justify-center z-20">
                            <div class="w-16 h-16 md:w-20 md:h-20 bg-blue-600/90 group-hover:bg-blue-500 rounded-full flex items-center justify-center text-white shadow-xl backdrop-blur-sm group-hover:scale-110 transition-all duration-300">
                                <i class="fas fa-play text-xl md:text-2xl ml-1"></i>
                            </div>
                        </div>

                        {{-- Teks Bawah Video --}}
                        <div class="absolute bottom-0 left-0 p-5 md:p-8 w-full bg-gradient-to-t from-slate-950/95 via-slate-900/55 to-transparent z-10">
                            <h3 class="text-xl md:text-3xl font-semibold text-white mb-1.5 tracking-wide"
                                style="font-family: 'Oswald', sans-serif;">
                                {{ $videoProfile->title }}
                            </h3>
                            <p class="text-slate-300 text-xs sm:text-sm md:text-base line-clamp-2 max-w-2xl leading-relaxed">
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

            {{-- Kolom Kanan (1/3): Grid 2x2 Galeri Kategori + Kartu "Lihat Galeri" --}}
            <div class="lg:col-span-1 grid grid-cols-2 gap-4 h-[320px] sm:h-[400px] md:h-[450px] reveal-right">
                @foreach ($galleryCategories as $gal)
                    <button type="button" @click="openGallery('{{ $gal->category }}')"
                        class="group relative h-full pt-2.5 block text-left cursor-pointer">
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
                    </button>
                @endforeach

                @for ($i = 0; $i < $emptyCardsCount; $i++)
                    <div class="relative rounded-2xl overflow-hidden shadow-sm h-full bg-slate-800/40 border border-white/10 flex flex-col items-center justify-center text-slate-400">
                        <i class="far fa-image text-2xl mb-2 opacity-60"></i>
                        <span class="text-xs font-semibold">Belum ada foto</span>
                    </div>
                @endfor

                {{-- Kartu ke-4: Lihat Semua Galeri --}}
                <button type="button" @click="openGallery('Semua')"
                    class="group relative rounded-2xl overflow-hidden shadow-md h-full block bg-slate-800/40 border border-white/15 cursor-pointer">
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
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL EXPLORER GALERI FOTO --}}
    <div x-show="showGalleryModal" x-cloak style="display: none;"
        class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-slate-950/75 backdrop-blur-xs"
        role="dialog" aria-modal="true">
        <div @click="showGalleryModal = false" class="absolute inset-0"></div>
        <div x-show="showGalleryModal"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            class="relative bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-5xl max-h-[88vh] flex flex-col overflow-hidden">

            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between gap-3 shrink-0">
                <div>
                    <h3 class="text-lg sm:text-xl font-bold text-slate-800" style="font-family: 'Oswald', sans-serif;">
                        Galeri Kegiatan SIRENATA
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Klik foto untuk melihat pratinjau penuh beserta keterangan kegiatan.</p>
                </div>
                <button type="button" @click="showGalleryModal = false"
                    class="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-200/70 flex items-center justify-center transition-colors cursor-pointer"
                    aria-label="Tutup galeri">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="px-6 py-3 border-b border-slate-100 flex items-center gap-2 overflow-x-auto shrink-0">
                <button type="button" @click="galleryFilter = 'Semua'"
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-colors shrink-0 cursor-pointer"
                    :class="galleryFilter === 'Semua' ? 'bg-[#13416B] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                    Semua Foto
                </button>
                @foreach ($categoryNames as $catName)
                    <button type="button" @click="galleryFilter = '{{ $catName }}'"
                        class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-colors shrink-0 cursor-pointer"
                        :class="galleryFilter === '{{ $catName }}' ? 'bg-[#13416B] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                        {{ $catName }}
                    </button>
                @endforeach
            </div>

            <div class="p-6 overflow-y-auto custom-scrollbar grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <template x-for="photo in filteredPhotos" :key="photo.id">
                    <button type="button" @click="openLightbox(photo)"
                        class="group relative rounded-xl overflow-hidden border border-slate-200 bg-slate-100 aspect-[16/10] text-left shadow-xs hover:shadow-lg transition-all cursor-pointer">
                        <img :src="photo.image" :alt="photo.title" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 p-3.5 w-full">
                            <span class="inline-block px-2 py-0.5 rounded bg-[#13416B] text-white text-[10px] font-bold mb-1" x-text="photo.category"></span>
                            <h4 class="text-white font-bold text-xs sm:text-sm line-clamp-2 leading-snug" x-text="photo.title"></h4>
                        </div>
                    </button>
                </template>
            </div>
        </div>
    </div>

    {{-- LIGHTBOX PRATINJAU FOTO PENUH --}}
    <div x-show="lightboxPhoto !== null" x-cloak style="display: none;"
        class="fixed inset-0 z-[1050] flex items-center justify-center p-4 bg-black/90 backdrop-blur-sm"
        role="dialog" aria-modal="true">
        <div @click="lightboxPhoto = null" class="absolute inset-0"></div>

        <template x-if="lightboxPhoto">
            <div class="relative z-10 w-full max-w-4xl flex flex-col items-center">
                <button type="button" @click="lightboxPhoto = null"
                    class="self-end mb-3 w-9 h-9 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition-colors cursor-pointer"
                    aria-label="Tutup pratinjau">
                    <i class="fas fa-times"></i>
                </button>

                <div class="relative w-full rounded-xl overflow-hidden bg-black border border-white/15 shadow-2xl">
                    <img :src="lightboxPhoto.image" :alt="lightboxPhoto.title" class="w-full max-h-[65vh] object-contain mx-auto bg-black">

                    <button type="button" @click.stop="navigateLightbox(-1)"
                        class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/60 hover:bg-black/85 text-white flex items-center justify-center border border-white/20 transition-colors cursor-pointer"
                        aria-label="Foto sebelumnya">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button type="button" @click.stop="navigateLightbox(1)"
                        class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/60 hover:bg-black/85 text-white flex items-center justify-center border border-white/20 transition-colors cursor-pointer"
                        aria-label="Foto berikutnya">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>

                <div class="mt-4 text-center max-w-2xl px-2">
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-200 text-xs font-semibold mb-1.5"
                        x-text="lightboxPhoto.category + (lightboxPhoto.date ? ' · ' + lightboxPhoto.date : '')"></span>
                    <h4 class="text-white font-bold text-base sm:text-lg" x-text="lightboxPhoto.title"></h4>
                    <p class="text-slate-300 text-xs sm:text-sm mt-1 leading-relaxed" x-text="lightboxPhoto.description"></p>
                </div>
            </div>
        </template>
    </div>
</section>
