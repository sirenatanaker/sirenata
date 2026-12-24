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
    class="relative py-16 sm:py-20 lg:py-24 px-4 sm:px-6 lg:px-8 bg-[#0B223B] border-t border-slate-800 overflow-hidden">

    <div class="max-w-7xl mx-auto relative z-10">
        {{-- Header Section --}}
        <div class="mb-8 md:mb-10 reveal-up">
            <div class="flex flex-col md:flex-row md:justify-between md:items-end gap-4">
                <div class="max-w-2xl">
                    <h2 class="font-['Oswald',sans-serif] text-3xl sm:text-4xl lg:text-[46px] font-semibold text-white mb-3 leading-[1.18]">
                        Galeri Kegiatan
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

            {{-- Kolom Kiri (2/3): Komponen Video Profil Khusus Landing Page (dengan Thumbnail & Bebas Seek/Skip) --}}
            <div class="lg:col-span-2 reveal-left">
                <x-landingpage::profile-video-player :video="$videoProfile" />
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
