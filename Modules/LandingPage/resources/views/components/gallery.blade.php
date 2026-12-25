@props([
    'videoProfile' => null,
    'galleries' => [],
])

@php
    $galleryCategories = collect($galleries['categories'] ?? [])->take(3)->values();
    $allPhotos = collect($galleries['all'] ?? [])->values();
    $emptyCardsCount = max(0, 3 - $galleryCategories->count());
@endphp

<section id="galeri"
    class="relative py-16 sm:py-20 lg:py-24 px-4 sm:px-6 lg:px-8 bg-[#0E2C49] border-t border-white/10 overflow-hidden">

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
                    class="hidden md:inline-flex items-center gap-2 min-h-[42px] px-4 py-2 rounded-lg border border-white/25 bg-white/5 text-sm font-semibold text-white hover:bg-white/12 hover:border-white/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] transition-colors shrink-0">
                    <span>Lihat Semua Galeri</span>
                    @if ($allPhotos->count() > 0)
                        <span class="text-xs font-medium text-white/70 tabular-nums">({{ $allPhotos->count() }})</span>
                    @endif
                    <i class="fas fa-chevron-right text-[11px] text-white/80" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        {{-- Editorial Showcase: Video Profil (7/12) + Album Dokumentasi Asimetris 1+2 (5/12) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6 items-stretch">

            {{-- Kolom Kiri (7/12): Video Profil --}}
            <div class="lg:col-span-7 reveal-left">
                <x-landingpage::profile-video-player
                    :video="$videoProfile"
                    containerClass="h-[260px] sm:h-[380px] lg:h-[460px]" />
            </div>

            {{-- Kolom Kanan (5/12): 1 Album Utama Lebar + 2 Album Pendamping --}}
            <div class="lg:col-span-5 grid grid-cols-2 grid-rows-2 gap-4 h-[340px] sm:h-[420px] lg:h-[460px] reveal-stagger">
                @foreach ($galleryCategories as $idx => $gal)
                    <a href="{{ route('landingpage.gallery.index', ['kategori' => $gal->slug ?? \Illuminate\Support\Str::slug($gal->category)]) }}"
                        class="group relative h-full w-full rounded-xl overflow-hidden border border-white/15 hover:border-white/35 bg-slate-900 block text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] transition-colors {{ $idx === 0 ? 'col-span-2' : 'col-span-1' }}">
                        <img src="{{ $gal->image }}" alt="{{ $gal->category }}" loading="lazy"
                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]" />
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/30 to-transparent" aria-hidden="true"></div>

                        <div class="absolute inset-x-0 bottom-0 p-4 sm:p-5 flex items-end justify-between gap-3 z-10">
                            <div class="min-w-0">
                                <h3 class="text-white font-semibold leading-snug line-clamp-2 {{ $idx === 0 ? 'text-base sm:text-lg' : 'text-sm sm:text-[15px]' }}">
                                    {{ $gal->category }}
                                </h3>
                                <p class="text-xs text-slate-300 mt-1 tabular-nums">
                                    {{ $gal->count ?? 0 }} dokumentasi
                                </p>
                            </div>
                            <i class="fas fa-chevron-right text-xs text-white/60 group-hover:text-white transition-colors shrink-0 mb-1" aria-hidden="true"></i>
                        </div>
                    </a>
                @endforeach

                @for ($i = 0; $i < $emptyCardsCount; $i++)
                    @php $slotIdx = $galleryCategories->count() + $i; @endphp
                    <div class="relative rounded-xl overflow-hidden h-full bg-white/[0.03] border border-white/10 flex flex-col items-center justify-center text-slate-400 px-4 text-center {{ $slotIdx === 0 ? 'col-span-2' : 'col-span-1' }}">
                        <i class="far fa-image text-lg mb-1.5 opacity-60" aria-hidden="true"></i>
                        <span class="text-xs font-medium">Dokumentasi segera hadir</span>
                    </div>
                @endfor
            </div>
        </div>

        {{-- Mobile CTA Lihat Semua Galeri --}}
        <div class="md:hidden mt-5">
            <a href="{{ route('landingpage.gallery.index') }}"
                class="w-full min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-white/25 bg-white/5 text-sm font-semibold text-white hover:bg-white/12 transition-colors">
                <span>Lihat Semua Galeri</span>
                @if ($allPhotos->count() > 0)
                    <span class="text-xs font-medium text-white/70 tabular-nums">({{ $allPhotos->count() }})</span>
                @endif
                <i class="fas fa-chevron-right text-[11px] text-white/80" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</section>
