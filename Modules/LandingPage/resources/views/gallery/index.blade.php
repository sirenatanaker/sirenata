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
            @keyframes bounceHeart {
                0% { transform: scale(1); }
                40% { transform: scale(1.25); }
                100% { transform: scale(1); }
            }

            .animate-bounce-heart {
                animation: bounceHeart 0.35s ease-out;
            }

            @media (prefers-reduced-motion: reduce) {
                .animate-bounce-heart {
                    animation: none;
                }
            }
        </style>
    @endpush

    {{-- Header Halaman Galeri (Selaras dengan /berita) --}}
    <section class="relative min-h-[260px] sm:min-h-[340px] lg:min-h-[390px] pt-24 pb-10 sm:pt-32 sm:pb-14 lg:pt-36 lg:pb-16 flex items-center bg-[#0E2C49] overflow-hidden">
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
                <span class="text-white font-medium" aria-current="page">Galeri</span>
            </nav>

            <div class="max-w-2xl">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-semibold text-white tracking-[0.01em] leading-[1.12] mb-3"
                    style="font-family: 'Oswald', sans-serif;">
                    Galeri Kegiatan
                </h1>
                <p class="text-white/80 text-sm sm:text-base leading-relaxed max-w-xl">
                    Dokumentasi visual kegiatan perencanaan ketenagakerjaan, pelaksanaan bimbingan teknis,
                    serta kolaborasi aparatur daerah bersama Kemnaker RI.
                </p>
            </div>
        </div>
    </section>

    {{-- Konten Utama Galeri --}}
    <section class="py-10 sm:py-14 bg-slate-50 min-h-screen"
        x-data="{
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

            {{-- 1. Pemilih Album Kategori --}}
            <div class="flex flex-wrap gap-3 mb-8" role="group" aria-label="Filter kategori galeri">
                <template x-for="cat in categories" :key="cat.slug">
                    <button type="button" @click="selectCategory(cat.slug)"
                        :aria-pressed="activeCategory === cat.slug"
                        class="flex-grow basis-[145px] sm:basis-[185px] lg:basis-[200px] max-w-full relative rounded-xl overflow-hidden h-22 sm:h-28 cursor-pointer group border-2 text-left transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] focus-visible:ring-offset-2"
                        :class="activeCategory === cat.slug
                            ? 'border-[#13416B]'
                            : 'border-slate-200 hover:border-slate-300'">
                        <img :src="cat.image" :alt="cat.name" loading="lazy"
                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]" />
                        <div class="absolute inset-0 transition-colors duration-200"
                            :class="activeCategory === cat.slug ? 'bg-[#0E2C49]/75' : 'bg-slate-950/60 group-hover:bg-slate-950/50'"></div>
                        <div class="absolute inset-0 flex flex-col justify-end text-white p-3.5 sm:p-4">
                            <span class="font-semibold text-sm sm:text-[15px] leading-snug line-clamp-1" x-text="cat.name"></span>
                            <span class="text-xs text-white/80 mt-0.5 tabular-nums" x-text="cat.count + ' foto'"></span>
                        </div>
                    </button>
                </template>
            </div>

            {{-- 2. Toolbar Koleksi & Urutan --}}
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 pb-4 mb-6 border-b border-slate-200">
                <div class="flex items-baseline gap-2.5">
                    <h2 class="text-xl sm:text-2xl font-semibold text-slate-900"
                        style="font-family: 'Oswald', sans-serif;">
                        Koleksi Galeri
                    </h2>
                    <span class="text-xs sm:text-sm text-slate-500 tabular-nums"
                        x-text="filteredPhotos.length + ' dokumentasi'"></span>
                </div>

                <div class="inline-flex bg-white p-1 rounded-lg border border-slate-200" role="tablist" aria-label="Urutkan galeri">
                    <button type="button" role="tab" :aria-selected="activeTab === 'terbaru'" @click="selectTab('terbaru')"
                        class="min-h-[36px] px-4 py-1.5 rounded-md text-xs sm:text-sm font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                        :class="activeTab === 'terbaru' ? 'bg-[#13416B] text-white' : 'text-slate-600 hover:text-slate-900'">
                        Terbaru
                    </button>
                    <button type="button" role="tab" :aria-selected="activeTab === 'terpopuler'" @click="selectTab('terpopuler')"
                        class="min-h-[36px] px-4 py-1.5 rounded-md text-xs sm:text-sm font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                        :class="activeTab === 'terpopuler' ? 'bg-[#13416B] text-white' : 'text-slate-600 hover:text-slate-900'">
                        Terpopuler
                    </button>
                </div>
            </div>

            {{-- 3. Baris Sorotan: Video Profil (2 Kolom Kiri) + 2 Foto Pertama (2 Kolom Kanan) --}}
            @if (!empty($videoProfile?->video_url))
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-5 mb-3 sm:mb-4 md:mb-5 items-stretch">
                    <div class="col-span-2">
                        <x-landingpage::profile-video-player
                            :video="$videoProfile"
                            container-class="aspect-video lg:aspect-auto lg:h-full lg:min-h-[320px] xl:min-h-[350px] border-slate-200" />
                    </div>

                    <template x-for="(item, idx) in pinnedPhotos" :key="'pin-' + item.id">
                        <div @click="openLightbox(idx)"
                            class="col-span-1 group relative overflow-hidden rounded-xl border border-slate-200 cursor-pointer bg-slate-200 min-h-[190px] sm:min-h-[250px] lg:min-h-[320px] xl:min-h-[350px]">
                            <img :src="item.image" :alt="item.title || item.category" loading="lazy"
                                class="absolute inset-0 w-full h-full object-cover block transition-transform duration-300 group-hover:scale-[1.03]" />

                            <div class="absolute inset-0 bg-gradient-to-b from-slate-950/30 via-transparent to-slate-950/65 opacity-0 group-hover:opacity-100 transition-opacity duration-200" aria-hidden="true"></div>

                            <div class="absolute top-2.5 right-2.5 flex flex-col gap-1.5 opacity-100 md:opacity-0 group-hover:opacity-100 transition-opacity duration-200 z-20">
                                <button type="button" @click.stop="toggleLike(item)"
                                    class="min-h-[34px] px-2.5 rounded-lg bg-white/95 hover:bg-white border border-slate-200/80 flex items-center justify-center shadow-2xs transition-colors font-semibold text-xs gap-1.5 tabular-nums cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                                    :class="isLiked(item.id) ? 'text-rose-600' : 'text-slate-700 hover:text-rose-600'"
                                    :aria-label="'Sukai foto ' + (item.title || item.category)">
                                    <i class="text-xs"
                                        :class="isLiked(item.id) ? 'fas fa-heart animate-bounce-heart' : 'far fa-heart'" aria-hidden="true"></i>
                                    <span x-text="getLikesCount(item)"></span>
                                </button>
                                <button type="button" @click.stop="downloadPhoto(item)"
                                    class="w-[34px] h-[34px] rounded-lg bg-white/95 hover:bg-white border border-slate-200/80 text-slate-700 hover:text-[#13416B] hidden md:flex items-center justify-center shadow-2xs transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                                    title="Unduh foto" :aria-label="'Unduh foto ' + (item.title || item.category)">
                                    <i class="fas fa-download text-xs" aria-hidden="true"></i>
                                </button>
                            </div>

                            <div class="absolute inset-x-0 bottom-0 p-2.5 md:p-3 z-20 opacity-100 md:opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                <span class="inline-block max-w-full truncate px-2.5 py-1 rounded-md bg-slate-950/75 text-white text-[11px] font-medium"
                                    x-text="item.category"></span>
                            </div>
                        </div>
                    </template>
                </div>
            @endif

            {{-- 4. Masonry Grid Foto --}}
            <template x-if="remainingPhotos.length > 0">
                <div class="columns-2 md:columns-3 lg:columns-4 gap-3 sm:gap-4 md:gap-5 w-full">
                    <template x-for="(item, rIdx) in remainingPhotos" :key="item.id">
                        <div @click="openLightbox(rIdx + pinnedCount)"
                            class="group relative overflow-hidden rounded-xl border border-slate-200 cursor-pointer bg-slate-200 block break-inside-avoid mb-3 sm:mb-4 md:mb-5"
                            :class="item.aspect">
                            <img :src="item.image" :alt="item.title || item.category" loading="lazy"
                                class="w-full h-full object-cover block transition-transform duration-300 group-hover:scale-[1.03]" />

                            <div class="absolute inset-0 bg-gradient-to-b from-slate-950/30 via-transparent to-slate-950/65 opacity-0 group-hover:opacity-100 transition-opacity duration-200" aria-hidden="true"></div>

                            <div class="absolute top-2.5 right-2.5 flex flex-col gap-1.5 opacity-100 md:opacity-0 group-hover:opacity-100 transition-opacity duration-200 z-20">
                                <button type="button" @click.stop="toggleLike(item)"
                                    class="min-h-[34px] px-2.5 rounded-lg bg-white/95 hover:bg-white border border-slate-200/80 flex items-center justify-center shadow-2xs transition-colors font-semibold text-xs gap-1.5 tabular-nums cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                                    :class="isLiked(item.id) ? 'text-rose-600' : 'text-slate-700 hover:text-rose-600'"
                                    :aria-label="'Sukai foto ' + (item.title || item.category)">
                                    <i class="text-xs"
                                        :class="isLiked(item.id) ? 'fas fa-heart animate-bounce-heart' : 'far fa-heart'" aria-hidden="true"></i>
                                    <span x-text="getLikesCount(item)"></span>
                                </button>
                                <button type="button" @click.stop="downloadPhoto(item)"
                                    class="w-[34px] h-[34px] rounded-lg bg-white/95 hover:bg-white border border-slate-200/80 text-slate-700 hover:text-[#13416B] hidden md:flex items-center justify-center shadow-2xs transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                                    title="Unduh foto" :aria-label="'Unduh foto ' + (item.title || item.category)">
                                    <i class="fas fa-download text-xs" aria-hidden="true"></i>
                                </button>
                            </div>

                            <div class="absolute inset-x-0 bottom-0 p-2.5 md:p-3 z-20 opacity-100 md:opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                <span class="inline-block max-w-full truncate px-2.5 py-1 rounded-md bg-slate-950/75 text-white text-[11px] font-medium"
                                    x-text="item.category"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </template>

            {{-- Sentinel Infinite Scroll --}}
            <div x-ref="loadMoreSentinel" class="w-full flex justify-center items-center h-10 mt-6 mb-2">
                <div x-show="hasMore || loadingMore" x-cloak class="flex items-center text-slate-500 gap-2 text-sm font-medium">
                    <i class="fas fa-circle-notch fa-spin text-[#13416B]" aria-hidden="true"></i>
                    <span>Memuat foto lainnya...</span>
                </div>
            </div>

            {{-- Empty State --}}
            <template x-if="visiblePhotos.length === 0">
                <div class="py-16 px-6 text-center bg-white rounded-xl border border-slate-200 mt-4">
                    <i class="far fa-image text-3xl text-slate-300 mb-3 block" aria-hidden="true"></i>
                    <h3 class="text-lg font-semibold text-slate-900">Belum ada dokumentasi foto</h3>
                    <p class="text-slate-600 text-sm mt-1">Koleksi galeri untuk kategori ini belum tersedia.</p>
                </div>
            </template>
        </div>

        {{-- 5. Fullscreen Lightbox Modal --}}
        <div x-show="lightboxIndex !== null" x-cloak style="display: none;"
            x-transition:enter="transition-opacity ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[1050] flex items-center justify-center bg-slate-950/95 p-4"
            role="dialog" aria-modal="true" aria-label="Pratinjau foto galeri"
            @click="closeLightbox()">

            <template x-if="currentLightboxPhoto">
                <div class="contents">
                    {{-- Tombol Aksi Kanan Atas --}}
                    <div class="absolute top-4 right-4 md:top-6 md:right-6 flex items-center gap-2 z-50">
                        <button type="button" @click.stop="downloadPhoto(currentLightboxPhoto)"
                            class="w-10 h-10 md:w-11 md:h-11 flex items-center justify-center rounded-lg bg-white/10 hover:bg-white/20 border border-white/15 text-white transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                            title="Unduh Foto" aria-label="Unduh Foto">
                            <i class="fas fa-download text-sm" aria-hidden="true"></i>
                        </button>
                        <button type="button" @click.stop="closeLightbox()"
                            class="w-10 h-10 md:w-11 md:h-11 flex items-center justify-center rounded-lg bg-white/10 hover:bg-white/20 border border-white/15 text-white transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                            title="Tutup" aria-label="Tutup pratinjau">
                            <i class="fas fa-times text-base" aria-hidden="true"></i>
                        </button>
                    </div>

                    {{-- Navigasi Kiri & Kanan --}}
                    <button type="button" x-show="filteredPhotos.length > 1" @click.stop="prevLightbox()"
                        class="absolute left-2 md:left-6 text-white/80 hover:text-white transition-colors z-50 w-11 h-11 flex items-center justify-center bg-white/10 hover:bg-white/20 border border-white/15 rounded-lg cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                        aria-label="Foto sebelumnya">
                        <i class="fas fa-chevron-left text-base" aria-hidden="true"></i>
                    </button>
                    <button type="button" x-show="filteredPhotos.length > 1" @click.stop="nextLightbox()"
                        class="absolute right-2 md:right-6 text-white/80 hover:text-white transition-colors z-50 w-11 h-11 flex items-center justify-center bg-white/10 hover:bg-white/20 border border-white/15 rounded-lg cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]"
                        aria-label="Foto berikutnya">
                        <i class="fas fa-chevron-right text-base" aria-hidden="true"></i>
                    </button>

                    {{-- Konten Foto & Keterangan --}}
                    <div class="relative max-w-5xl w-full flex flex-col items-center" @click.stop>
                        <img :src="currentLightboxPhoto.image" :alt="currentLightboxPhoto.title || currentLightboxPhoto.category"
                            class="w-full max-h-[80vh] object-contain rounded-xl" />
                        <div class="mt-4 flex flex-wrap items-center justify-center gap-2.5 px-2 text-xs text-white/85">
                            <span class="px-2.5 py-1 rounded-md bg-white/10 border border-white/15 font-medium"
                                x-text="currentLightboxPhoto.category"></span>
                            <span x-show="filteredPhotos.length > 1"
                                class="text-white/75 font-medium tabular-nums"
                                x-text="(lightboxIndex + 1) + ' / ' + filteredPhotos.length"></span>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </section>
</x-landingpage::layouts.master>
