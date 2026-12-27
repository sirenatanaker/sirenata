@php
    $isHome = request()->routeIs('landingpage.index');
    $sectionPrefix = $isHome ? '' : route('landingpage.index');
    $isNewsPage = request()->routeIs('landingpage.news.*');
    $isGalleryPage = request()->routeIs('landingpage.gallery.*');
    $authTarget = auth()->check() ? route(auth()->user()->getRedirectRoute()) : route('login');
@endphp

<header x-data="{ isScrolled: false, mobileMenuOpen: false }"
    @scroll.window="isScrolled = (window.pageYOffset > 16)"
    @keydown.escape.window="mobileMenuOpen = false"
    :class="isScrolled ? 'shadow-xs border-slate-200' : 'border-slate-200/80'"
    class="fixed top-0 left-0 right-0 z-[100] bg-white border-b transition-shadow duration-200">
    <nav aria-label="Navigasi utama" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-[76px] flex items-center justify-between gap-4">
        {{-- Identitas Brand --}}
        <a href="{{ route('landingpage.index') }}"
            class="flex items-center gap-2 sm:gap-2.5 lg:gap-3 min-w-0 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40">
            <img src="{{ asset('images/logo.png') }}" alt="Logo SIRENATA" width="40" height="40" class="h-8 md:h-9 lg:h-10 w-auto shrink-0">
            <div class="leading-tight min-w-0">
                <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-base md:text-lg lg:text-xl font-bold tracking-[0.03em] text-[#13416B]">SIRENATA</span>
                <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-[10px] lg:text-[11px] font-medium text-slate-500 truncate">Kementerian Ketenagakerjaan RI</span>
            </div>
        </a>

        {{-- Menu Desktop & Tablet --}}
        <div class="hidden md:flex items-center gap-0.5 lg:gap-2">
            <a href="{{ $sectionPrefix }}#features"
                class="px-2.5 lg:px-3.5 py-2 text-sm lg:text-base font-medium text-slate-700 hover:text-[#13416B] rounded-md hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 transition-colors">
                Layanan
            </a>
            <a href="{{ $sectionPrefix }}#courses"
                class="px-2.5 lg:px-3.5 py-2 text-sm lg:text-base font-medium text-slate-700 hover:text-[#13416B] rounded-md hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 transition-colors">
                Pelatihan
            </a>
            <a href="{{ $isHome ? '#berita' : route('landingpage.news.index') }}"
                @if ($isNewsPage) aria-current="page" @endif
                class="px-2.5 lg:px-3.5 py-2 text-sm lg:text-base rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 transition-colors {{ $isNewsPage ? 'font-semibold text-[#13416B] bg-slate-100' : 'font-medium text-slate-700 hover:text-[#13416B] hover:bg-slate-50' }}">
                Berita
            </a>
            <a href="{{ $isHome ? '#galeri' : route('landingpage.gallery.index') }}"
                @if ($isGalleryPage) aria-current="page" @endif
                class="px-2.5 lg:px-3.5 py-2 text-sm lg:text-base rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 transition-colors {{ $isGalleryPage ? 'font-semibold text-[#13416B] bg-slate-100' : 'font-medium text-slate-700 hover:text-[#13416B] hover:bg-slate-50' }}">
                Galeri
            </a>
            <a href="{{ $sectionPrefix }}#faq"
                class="px-2.5 lg:px-3.5 py-2 text-sm lg:text-base font-medium text-slate-700 hover:text-[#13416B] rounded-md hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 transition-colors">
                FAQ
            </a>
        </div>

        {{-- Aksi Masuk Desktop & Tablet --}}
        <div class="hidden md:flex items-center shrink-0">
            <a href="{{ $authTarget }}"
                class="inline-flex items-center gap-1.5 lg:gap-2 min-h-[38px] lg:min-h-[42px] px-3.5 lg:px-5 py-1.5 lg:py-2 text-[13px] lg:text-[15px] font-semibold text-[#13416B] bg-white border border-slate-300 hover:border-slate-400 hover:bg-slate-50 rounded-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 transition-colors whitespace-nowrap">
                <img src="{{ asset('images/siapkerja.webp') }}?v=2" alt="" aria-hidden="true" width="20" height="20" class="w-4 h-4 lg:w-5 lg:h-5 object-contain shrink-0">
                <span>Masuk <strong class="font-bold">SIAP</strong><span class="font-normal">kerja</span></span>
            </a>
        </div>

        {{-- Toggle Menu Mobile --}}
        <button type="button"
            @click="mobileMenuOpen = !mobileMenuOpen"
            :aria-expanded="mobileMenuOpen.toString()"
            aria-controls="landing-mobile-menu"
            aria-label="Buka atau tutup menu navigasi"
            class="md:hidden w-11 h-11 inline-flex items-center justify-center rounded-lg text-slate-700 hover:text-[#13416B] hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 transition-colors cursor-pointer shrink-0">
            <i class="fas fa-bars text-lg" x-show="!mobileMenuOpen" aria-hidden="true"></i>
            <i class="fas fa-times text-lg" x-show="mobileMenuOpen" x-cloak aria-hidden="true"></i>
        </button>
    </nav>

    {{-- Drawer Menu Mobile --}}
    <div id="landing-mobile-menu" x-show="mobileMenuOpen" x-cloak x-collapse
        class="md:hidden bg-white border-t border-slate-200 shadow-lg absolute w-full">
        <div class="px-4 py-4 space-y-1">
            <a href="{{ $sectionPrefix }}#features" @click="mobileMenuOpen = false"
                class="block px-3.5 py-2.5 min-h-[44px] rounded-lg text-[15px] font-semibold text-slate-700 hover:bg-slate-50 hover:text-[#13416B]">Layanan</a>
            <a href="{{ $sectionPrefix }}#courses" @click="mobileMenuOpen = false"
                class="block px-3.5 py-2.5 min-h-[44px] rounded-lg text-[15px] font-semibold text-slate-700 hover:bg-slate-50 hover:text-[#13416B]">Pelatihan</a>
            <a href="{{ $isHome ? '#berita' : route('landingpage.news.index') }}" @click="mobileMenuOpen = false"
                class="block px-3.5 py-2.5 min-h-[44px] rounded-lg text-[15px] font-semibold {{ $isNewsPage ? 'bg-slate-100 text-[#13416B]' : 'text-slate-700 hover:bg-slate-50 hover:text-[#13416B]' }}">Berita</a>
            <a href="{{ $isHome ? '#galeri' : route('landingpage.gallery.index') }}" @click="mobileMenuOpen = false"
                class="block px-3.5 py-2.5 min-h-[44px] rounded-lg text-[15px] font-semibold {{ $isGalleryPage ? 'bg-slate-100 text-[#13416B]' : 'text-slate-700 hover:bg-slate-50 hover:text-[#13416B]' }}">Galeri</a>
            <a href="{{ $sectionPrefix }}#faq" @click="mobileMenuOpen = false"
                class="block px-3.5 py-2.5 min-h-[44px] rounded-lg text-[15px] font-semibold text-slate-700 hover:bg-slate-50 hover:text-[#13416B]">FAQ</a>

            <div class="pt-3 mt-2 border-t border-slate-200">
                <a href="{{ $authTarget }}"
                    class="w-full min-h-[44px] inline-flex items-center justify-center gap-2.5 py-2.5 px-5 rounded-full text-[15px] font-medium text-slate-800 bg-white border border-slate-300 hover:border-slate-400 hover:bg-slate-50 shadow-xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/35 transition-colors">
                    <img src="{{ asset('images/siapkerja.webp') }}?v=2" alt="" aria-hidden="true" width="20" height="20" class="w-5 h-5 object-contain shrink-0">
                    <span>Masuk dengan <strong class="font-bold text-slate-900">SIAP</strong><span class="font-normal text-slate-800">kerja</span></span>
                </a>
            </div>
        </div>
    </div>
</header>
