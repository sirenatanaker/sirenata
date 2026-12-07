@php
    $photosPayload = collect($allPhotos)->map(fn ($p) => [
        'id'            => (int) ($p->id ?? 0),
        'title'         => (string) ($p->title ?? ''),
        'category'      => (string) ($p->category ?? 'Kegiatan'),
        'category_slug' => (string) ($p->category_slug ?? 'kegiatan'),
        'description'   => (string) ($p->description ?? ''),
        'image'         => (string) ($p->image ?? ''),
        'date'          => (string) ($p->date ?? ''),
        'timestamp'     => (int) ($p->timestamp ?? 0),
        'likes'         => (int) ($p->likes ?? 0),
        'aspect'        => (string) ($p->aspect ?? 'aspect-[4/3]'),
    ])->values();

    $categoryCardsPayload = collect([
        [
            'slug'  => 'semua',
            'name'  => 'Semua Foto',
            'count' => (int) ($totalPhotos ?? $photosPayload->count()),
            'image' => (string) ($coverAllImage ?? ''),
        ],
    ])->concat(
        collect($categories)->map(fn ($c) => [
            'slug'  => (string) ($c->slug ?? ''),
            'name'  => (string) ($c->category ?? ''),
            'count' => (int) ($c->count ?? 0),
            'image' => (string) ($c->image ?? ''),
        ])
    )->values();
@endphp

<x-landingpage::layouts.master title="Galeri Kegiatan - SIRENATA">
    @push('styles')
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Kalam:wght@400;700&family=Oswald:wght@400;600;700&display=swap');

            @keyframes bounceHeart {
                0% { transform: scale(1); }
                40% { transform: scale(1.38); }
                100% { transform: scale(1); }
            }

            .animate-bounce-heart {
                animation: bounceHeart 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            }
        </style>
    @endpush

    {{-- Header Halaman Galeri (Responsif Mobile & Selaras dengan Halaman Berita) --}}
    <section class="relative min-h-[260px] sm:min-h-[380px] lg:min-h-[440px] pt-24 pb-10 sm:pt-32 sm:pb-16 lg:pt-36 lg:pb-20 flex items-center bg-slate-900 overflow-hidden">
        {{-- Background Gedung Kemnaker (Di mobile diturunkan di bawah navbar agar logo KEMNAKER RI terlihat) --}}
        <div class="absolute inset-x-0 top-16 bottom-0 sm:top-20 md:top-0 bg-cover bg-right-top md:bg-center md:bg-fixed pointer-events-none"
            style="background-image: url('{{ asset('images/gedung_kemnaker_bg.webp') }}');"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-[#0B1E36]/90 via-[#13416B]/80 to-slate-900/72 md:from-[#0B1E36]/92 md:via-[#13416B]/88 md:to-slate-900/92"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 text-xs sm:text-sm text-slate-300 mb-3 sm:mb-4" aria-label="Breadcrumb">
                <a href="{{ route('landingpage.index') }}" class="hover:text-white transition-colors">Beranda</a>
                <i class="fas fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-amber-300 font-semibold">Galeri</span>
            </nav>

            <div class="max-w-2xl">
                <h1 class="text-2xl sm:text-4xl lg:text-5xl font-bold text-white tracking-wide leading-tight mb-2.5 sm:mb-3.5"
                    style="font-family: 'Oswald', sans-serif;">
                    Galeri <span class="text-amber-400">Kegiatan</span>
                </h1>
                <p class="text-slate-200/90 text-xs sm:text-base leading-relaxed">
                    Dokumentasi visual kegiatan perencanaan ketenagakerjaan, pelaksanaan bimbingan teknis,
                    serta kolaborasi aparatur daerah bersama Kemnaker RI.
                </p>
            </div>
        </div>
    </section>

    {{-- Konten Utama Galeri --}}
    <section class="py-8 md:py-12 bg-slate-50 min-h-screen"
        x-data="{
            isVideoPlaying: false,
            categories: @js($categoryCardsPayload),
            photos: @js($photosPayload),
            activeCategory: @js($activeCategory),
            activeTab: @js($activeSort),
            pageSize: 8,
            visibleCount: 8,
            loadingMore: false,
            likedIds: [],
            lightboxIndex: null,
            observer: null,

            init() {
                try {
                    const saved = JSON.parse(localStorage.getItem('sirenata_liked_galleries') || '[]');
                    if (Array.isArray(saved)) this.likedIds = saved;
                } catch (e) {}

                this.$nextTick(() => {
                    if (this.$refs.loadMoreSentinel && 'IntersectionObserver' in window) {
                        this.observer = new IntersectionObserver((entries) => {
                            if (entries[0].isIntersecting && this.hasMore && !this.loadingMore) {
                                this.loadMore();
                            }
                        }, { rootMargin: '0px 0px 180px 0px' });
                        this.observer.observe(this.$refs.loadMoreSentinel);
                    }
                });
            },

            playVideo() {
                this.isVideoPlaying = true;
                this.$nextTick(() => {
                    const v = this.$refs.galleryMainVideo;
                    if (v) {
                        if (v.currentTime < 0.5) v.currentTime = 0;
                        v.play().catch(() => {});
                    }
                });
            },
            stopVideo() {
                const v = this.$refs.galleryMainVideo;
                if (v) v.pause();
                this.isVideoPlaying = false;
            },

            selectCategory(slug) {
                this.activeCategory = slug;
                this.visibleCount = this.pageSize;
                this.syncUrl();
            },
            selectTab(tab) {
                this.activeTab = tab;
                this.visibleCount = this.pageSize;
                this.syncUrl();
            },
            syncUrl() {
                const url = new URL(window.location.href);
                if (this.activeCategory && this.activeCategory !== 'semua') {
                    url.searchParams.set('kategori', this.activeCategory);
                } else {
                    url.searchParams.delete('kategori');
                }
                if (this.activeTab && this.activeTab !== 'terbaru') {
                    url.searchParams.set('urut', this.activeTab);
                } else {
                    url.searchParams.delete('urut');
                }
                window.history.replaceState({}, '', url.toString());
            },

            isLiked(id) {
                return this.likedIds.includes(id);
            },
            getLikesCount(photo) {
                return photo.likes + (this.isLiked(photo.id) ? 1 : 0);
            },
            toggleLike(photo) {
                const idx = this.likedIds.indexOf(photo.id);
                if (idx > -1) {
                    this.likedIds.splice(idx, 1);
                } else {
                    this.likedIds.push(photo.id);
                }
                try {
                    localStorage.setItem('sirenata_liked_galleries', JSON.stringify(this.likedIds));
                } catch (e) {}
            },

            get filteredPhotos() {
                let list = this.activeCategory === 'semua'
                    ? [...this.photos]
                    : this.photos.filter(p => p.category_slug === this.activeCategory);

                if (this.activeTab === 'terpopuler') {
                    list.sort((a, b) => this.getLikesCount(b) - this.getLikesCount(a));
                } else {
                    list.sort((a, b) => b.timestamp - a.timestamp);
                }
                return list;
            },
            get visiblePhotos() {
                return this.filteredPhotos.slice(0, this.visibleCount);
            },
            get pinnedCount() {
                return @js(!empty($videoProfile?->video_url) ? 2 : 0);
            },
            get pinnedPhotos() {
                return this.visiblePhotos.slice(0, this.pinnedCount);
            },
            get remainingPhotos() {
                return this.visiblePhotos.slice(this.pinnedCount);
            },
            get hasMore() {
                return this.visibleCount < this.filteredPhotos.length;
            },
            loadMore() {
                if (this.loadingMore || !this.hasMore) return;
                this.loadingMore = true;
                setTimeout(() => {
                    this.visibleCount = Math.min(this.filteredPhotos.length, this.visibleCount + this.pageSize);
                    this.loadingMore = false;
                }, 260);
            },

            openLightbox(idx) {
                this.lightboxIndex = idx;
                document.body.style.overflow = 'hidden';
            },
            closeLightbox() {
                this.lightboxIndex = null;
                document.body.style.overflow = '';
            },
            get currentLightboxPhoto() {
                if (this.lightboxIndex === null) return null;
                return this.filteredPhotos[this.lightboxIndex] || null;
            },
            prevLightbox() {
                const len = this.filteredPhotos.length;
                if (len <= 1 || this.lightboxIndex === null) return;
                this.lightboxIndex = (this.lightboxIndex - 1 + len) % len;
            },
            nextLightbox() {
                const len = this.filteredPhotos.length;
                if (len <= 1 || this.lightboxIndex === null) return;
                this.lightboxIndex = (this.lightboxIndex + 1) % len;
            },

            downloadPhoto(photo) {
                if (!photo || !photo.image) return;
                const a = document.createElement('a');
                a.href = photo.image;
                const safeTitle = (photo.title || 'foto_galeri').replace(/[^a-z0-9]+/gi, '_').toLowerCase();
                const ext = (photo.image.split('.').pop() || 'jpg').split(/[?#]/)[0];
                a.download = safeTitle + '.' + ext;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
            }
        }"
        @keydown.escape.window="if (lightboxIndex !== null) closeLightbox()"
        @keydown.arrow-left.window="if (lightboxIndex !== null) prevLightbox()"
        @keydown.arrow-right.window="if (lightboxIndex !== null) nextLightbox()">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- 1. Kartu Kategori Galeri Mendatar (Flexible Wrap — Aman untuk 3, 6, 7+ Kategori) --}}
            <div class="flex flex-wrap gap-2.5 md:gap-4 mb-5 md:mb-7">
                <template x-for="cat in categories" :key="cat.slug">
                    <button type="button" @click="selectCategory(cat.slug)"
                        class="flex-grow basis-[135px] sm:basis-[180px] lg:basis-[200px] max-w-full relative rounded-xl overflow-hidden h-24 md:h-32 cursor-pointer group shadow-sm hover:shadow-md transition-all duration-300 border-2 text-center"
                        :class="activeCategory === cat.slug
                            ? 'border-[#13416B] ring-4 ring-[#13416B]/20'
                            : 'border-transparent'">
                        <img :src="cat.image" :alt="cat.name" loading="lazy"
                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" />
                        <div class="absolute inset-0 transition-colors duration-300"
                            :class="activeCategory === cat.slug ? 'bg-[#0B1E36]/60' : 'bg-black/50 group-hover:bg-black/40'"></div>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-white p-3.5 text-center">
                            <span class="font-bold text-sm md:text-base drop-shadow-md leading-tight" x-text="cat.name"></span>
                            <span class="text-[10px] md:text-xs font-semibold opacity-95 mt-1.5 bg-white/20 px-2.5 py-0.5 rounded-full backdrop-blur-sm"
                                x-text="cat.count + ' Foto'"></span>
                        </div>
                    </button>
                </template>
            </div>

            {{-- 2. Bar Heading & Tab Urutan (Terbaru / Terpopuler) --}}
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 sm:gap-4 mb-5 md:mb-7 p-4 rounded-xl shadow-md bg-gradient-to-br from-[#13416B] to-[#0B1E36]">
                <h2 class="text-base sm:text-lg font-bold text-white tracking-wide"
                    style="font-family: 'Oswald', sans-serif;">
                    Koleksi Galeri
                </h2>
                <div class="flex bg-white/15 p-1 rounded-xl shadow-inner border border-white/20">
                    <button type="button" @click="selectTab('terbaru')"
                        class="px-5 py-1.5 rounded-lg text-xs sm:text-sm font-semibold transition-all duration-200 cursor-pointer"
                        :class="activeTab === 'terbaru' ? 'bg-white text-[#13416B] shadow-md' : 'text-blue-100 hover:text-white'">
                        Terbaru
                    </button>
                    <button type="button" @click="selectTab('terpopuler')"
                        class="px-5 py-1.5 rounded-lg text-xs sm:text-sm font-semibold transition-all duration-200 cursor-pointer"
                        :class="activeTab === 'terpopuler' ? 'bg-white text-[#13416B] shadow-md' : 'text-blue-100 hover:text-white'">
                        Terpopuler
                    </button>
                </div>
            </div>

            {{-- 3. Baris Pinned Teratas: Video Sorotan (2 Kolom Kiri) + 2 Foto Pertama (2 Kolom Kanan) --}}
            @if (!empty($videoProfile?->video_url))
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4 md:gap-6 mb-2.5 sm:mb-4 md:mb-6 items-stretch">
                    {{-- Kartu Video Pinned (Selalu di Kiri Atas, Lebar 2 Kolom) --}}
                    <div class="col-span-2 relative group rounded-xl overflow-hidden shadow-md aspect-video lg:aspect-auto lg:min-h-[320px] xl:min-h-[350px] w-full bg-slate-950 border border-slate-200/70">
                        <video x-ref="galleryMainVideo"
                            src="{{ $videoProfile->video_url }}#t=0.1"
                            preload="metadata"
                            playsinline
                            :controls="isVideoPlaying"
                            @ended="isVideoPlaying = false"
                            class="absolute inset-0 w-full h-full transition-transform duration-700"
                            :class="isVideoPlaying ? 'object-contain bg-black' : 'object-cover group-hover:scale-105'"></video>

                        <div x-show="!isVideoPlaying" @click="playVideo()" class="absolute inset-0 cursor-pointer z-10">
                            <div class="absolute inset-0 bg-black/35 group-hover:bg-black/25 transition-colors"></div>

                            {{-- Tombol Play Tengah --}}
                            <div class="absolute inset-0 flex items-center justify-center z-20 pb-12 sm:pb-0">
                                <div class="w-11 h-11 sm:w-14 sm:h-14 md:w-16 md:h-16 bg-blue-600/90 group-hover:bg-blue-500 rounded-full flex items-center justify-center text-white backdrop-blur-sm group-hover:scale-110 transition-all shadow-[0_0_26px_rgba(37,99,235,0.55)]">
                                    <i class="fas fa-play text-sm sm:text-lg md:text-xl ml-0.5 sm:ml-1"></i>
                                </div>
                            </div>

                            {{-- Judul & Deskripsi Bawah Video (Responsif Mobile 2 Line Clamp) --}}
                            <div class="absolute bottom-0 left-0 p-3 sm:p-4 md:p-6 w-full bg-gradient-to-t from-slate-950/95 via-slate-900/55 to-transparent z-10">
                                <h3 class="text-sm sm:text-lg md:text-2xl font-bold text-white mb-0.5 sm:mb-1 tracking-wide leading-snug line-clamp-2"
                                    style="font-family: 'Oswald', sans-serif;">
                                    {{ $videoProfile->title }}
                                </h3>
                                <p class="text-slate-200 text-[11px] sm:text-xs md:text-sm line-clamp-2 leading-snug max-w-xl">
                                    {{ $videoProfile->description }}
                                </p>
                            </div>
                        </div>

                        <button type="button" x-show="isVideoPlaying" x-cloak @click="stopVideo()"
                            class="absolute top-3 right-3 z-30 w-9 h-9 rounded-full bg-black/65 hover:bg-black/85 text-white flex items-center justify-center border border-white/20 transition-colors cursor-pointer"
                            title="Tutup pemutar video" aria-label="Tutup pemutar video">
                            <i class="fas fa-times text-sm"></i>
                        </button>
                    </div>

                    {{-- 2 Foto Pertama Berdampingan di Sebelah Kanan Video --}}
                    <template x-for="(item, idx) in pinnedPhotos" :key="'pin-' + item.id">
                        <div @click="openLightbox(idx)"
                            class="col-span-1 group relative overflow-hidden rounded-xl cursor-pointer shadow-sm hover:shadow-xl transition-all duration-500 bg-slate-200 min-h-[190px] sm:min-h-[250px] lg:min-h-[320px] xl:min-h-[350px]">
                            <img :src="item.image" :alt="item.category" loading="lazy"
                                class="absolute inset-0 w-full h-full object-cover block transition-transform duration-700 group-hover:scale-105" />

                            <div class="absolute inset-0 bg-gradient-to-b from-black/35 via-transparent to-black/55 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                            <div class="absolute top-3 right-3 flex flex-col gap-2 opacity-100 md:opacity-0 group-hover:opacity-100 transition-all duration-300 translate-x-0 md:translate-x-2 group-hover:translate-x-0 z-20">
                                <button type="button" @click.stop="toggleLike(item)"
                                    class="h-8 sm:h-9 px-2.5 sm:px-3 rounded-lg bg-white/92 hover:bg-white flex items-center justify-center shadow-sm transition-colors font-semibold text-xs gap-1.5 cursor-pointer"
                                    :class="isLiked(item.id) ? 'text-rose-500' : 'text-slate-700 hover:text-rose-500'"
                                    title="Suka">
                                    <i class="text-xs sm:text-sm"
                                        :class="isLiked(item.id) ? 'fas fa-heart animate-bounce-heart' : 'far fa-heart'"></i>
                                    <span x-text="getLikesCount(item)"></span>
                                </button>
                                <button type="button" @click.stop="downloadPhoto(item)"
                                    class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-white/92 hover:bg-white text-slate-700 hover:text-[#13416B] hidden md:flex items-center justify-center shadow-sm transition-colors cursor-pointer"
                                    title="Unduh Foto">
                                    <i class="fas fa-download text-xs"></i>
                                </button>
                            </div>

                            {{-- Label Kecil Kategori Foto --}}
                            <div class="absolute bottom-0 left-0 p-2.5 md:p-3.5 w-full z-20 opacity-100 md:opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-0 md:translate-y-2 group-hover:translate-y-0">
                                <span class="inline-block max-w-full truncate px-2.5 py-0.5 rounded-full bg-black/55 backdrop-blur-sm border border-white/15 text-white text-[10px] sm:text-[11px] font-medium tracking-wide shadow-sm"
                                    x-text="item.category"></span>
                            </div>
                        </div>
                    </template>
                </div>
            @endif

            {{-- 4. Sisa Foto dalam True Masonry Grid (CSS Columns 4 Kolom di Desktop) --}}
            <template x-if="remainingPhotos.length > 0">
                <div class="columns-2 md:columns-3 lg:columns-4 gap-2.5 sm:gap-4 md:gap-6 w-full">
                    <template x-for="(item, rIdx) in remainingPhotos" :key="item.id">
                        <div @click="openLightbox(rIdx + pinnedCount)"
                            class="group relative overflow-hidden rounded-xl cursor-pointer shadow-sm hover:shadow-xl transition-all duration-500 bg-slate-200 block break-inside-avoid mb-2.5 sm:mb-4 md:mb-6"
                            :class="item.aspect">
                            <img :src="item.image" :alt="item.category" loading="lazy"
                                class="w-full h-full object-cover block transition-transform duration-700 group-hover:scale-105" />

                            {{-- Dark Gradient Overlay saat Hover --}}
                            <div class="absolute inset-0 bg-gradient-to-b from-black/35 via-transparent to-black/55 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                            {{-- Tombol Aksi Kanan Atas (Suka & Unduh) --}}
                            <div class="absolute top-3 right-3 flex flex-col gap-2 opacity-100 md:opacity-0 group-hover:opacity-100 transition-all duration-300 translate-x-0 md:translate-x-2 group-hover:translate-x-0 z-20">
                                <button type="button" @click.stop="toggleLike(item)"
                                    class="h-8 sm:h-9 px-2.5 sm:px-3 rounded-lg bg-white/92 hover:bg-white flex items-center justify-center shadow-sm transition-colors font-semibold text-xs gap-1.5 cursor-pointer"
                                    :class="isLiked(item.id) ? 'text-rose-500' : 'text-slate-700 hover:text-rose-500'"
                                    title="Suka">
                                    <i class="text-xs sm:text-sm"
                                        :class="isLiked(item.id) ? 'fas fa-heart animate-bounce-heart' : 'far fa-heart'"></i>
                                    <span x-text="getLikesCount(item)"></span>
                                </button>
                                <button type="button" @click.stop="downloadPhoto(item)"
                                    class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-white/92 hover:bg-white text-slate-700 hover:text-[#13416B] hidden md:flex items-center justify-center shadow-sm transition-colors cursor-pointer"
                                    title="Unduh Foto">
                                    <i class="fas fa-download text-xs"></i>
                                </button>
                            </div>

                            {{-- Label Kecil Kategori Foto --}}
                            <div class="absolute bottom-0 left-0 p-2.5 md:p-3.5 w-full z-20 opacity-100 md:opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-0 md:translate-y-2 group-hover:translate-y-0">
                                <span class="inline-block max-w-full truncate px-2.5 py-0.5 rounded-full bg-black/55 backdrop-blur-sm border border-white/15 text-white text-[10px] sm:text-[11px] font-medium tracking-wide shadow-sm"
                                    x-text="item.category"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </template>

            {{-- Sentinel Infinite Scroll --}}
            <div x-ref="loadMoreSentinel" class="w-full flex justify-center items-center h-10 mt-6 mb-2">
                <div x-show="hasMore || loadingMore" x-cloak class="flex items-center text-slate-400 gap-2 text-sm font-medium">
                    <i class="fas fa-circle-notch fa-spin text-[#13416B]"></i>
                    <span>Memuat foto lainnya...</span>
                </div>
            </div>

            {{-- Empty State --}}
            <template x-if="visiblePhotos.length === 0">
                <div class="py-20 text-center bg-white rounded-2xl border border-dashed border-slate-300 shadow-xs mt-4">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 mb-4 text-slate-400">
                        <i class="far fa-image text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Tidak Ada Foto</h3>
                    <p class="text-slate-500 text-sm mt-1">Koleksi galeri untuk kategori ini belum tersedia.</p>
                </div>
            </template>
        </div>

        {{-- 5. Fullscreen Lightbox Modal --}}
        <div x-show="lightboxIndex !== null" x-cloak style="display: none;"
            x-transition:enter="transition-opacity ease-out duration-250" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[1050] flex items-center justify-center bg-black/95 backdrop-blur-sm p-4"
            role="dialog" aria-modal="true"
            @click="closeLightbox()">

            <template x-if="currentLightboxPhoto">
                <div class="contents">
                    {{-- Tombol Aksi Kanan Atas --}}
                    <div class="absolute top-4 right-4 md:top-6 md:right-6 flex items-center gap-3 z-50">
                        <button type="button" @click.stop="downloadPhoto(currentLightboxPhoto)"
                            class="w-10 h-10 md:w-12 md:h-12 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white transition-colors cursor-pointer"
                            title="Unduh Foto" aria-label="Unduh Foto">
                            <i class="fas fa-download text-sm md:text-base"></i>
                        </button>
                        <button type="button" @click.stop="closeLightbox()"
                            class="w-10 h-10 md:w-12 md:h-12 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white transition-colors cursor-pointer"
                            title="Tutup" aria-label="Tutup">
                            <i class="fas fa-times text-base md:text-lg"></i>
                        </button>
                    </div>

                    {{-- Navigasi Kiri & Kanan --}}
                    <button type="button" x-show="filteredPhotos.length > 1" @click.stop="prevLightbox()"
                        class="absolute left-2 md:left-6 text-white/75 hover:text-white transition-colors z-50 w-11 h-11 md:w-12 md:h-12 flex items-center justify-center hover:bg-white/10 rounded-full cursor-pointer"
                        aria-label="Foto sebelumnya">
                        <i class="fas fa-chevron-left text-xl md:text-2xl"></i>
                    </button>
                    <button type="button" x-show="filteredPhotos.length > 1" @click.stop="nextLightbox()"
                        class="absolute right-2 md:right-6 text-white/75 hover:text-white transition-colors z-50 w-11 h-11 md:w-12 md:h-12 flex items-center justify-center hover:bg-white/10 rounded-full cursor-pointer"
                        aria-label="Foto berikutnya">
                        <i class="fas fa-chevron-right text-xl md:text-2xl"></i>
                    </button>

                    {{-- Konten Foto & Label Kategori --}}
                    <div class="relative max-w-5xl w-full flex flex-col items-center" @click.stop>
                        <img :src="currentLightboxPhoto.image" :alt="currentLightboxPhoto.category"
                            class="w-full max-h-[80vh] object-contain rounded-xl shadow-2xl" />
                        <div class="mt-4 flex flex-wrap items-center justify-center gap-2 px-2">
                            <span class="inline-block px-3 py-1 rounded-full bg-white/10 border border-white/15 text-white/90 text-xs font-medium tracking-wide"
                                x-text="currentLightboxPhoto.category"></span>
                            <span x-show="filteredPhotos.length > 1"
                                class="text-white/75 text-xs font-semibold bg-white/10 px-3 py-1 rounded-full"
                                x-text="(lightboxIndex + 1) + ' / ' + filteredPhotos.length"></span>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </section>
</x-landingpage::layouts.master>
