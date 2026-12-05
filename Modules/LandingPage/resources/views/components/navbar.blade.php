<nav x-data="{ isScrolled: false, mobileMenuOpen: false }" @scroll.window="isScrolled = (window.pageYOffset > 20)"
    :class="isScrolled ? 'bg-white/95 shadow-sm backdrop-blur-md' : 'bg-white/80 backdrop-blur-sm'"
    class="fixed top-0 left-0 right-0 z-[100] transition-all duration-300 border-b border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between">

        <a href="{{ route('landingpage.index') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="SIRENATA Logo" class="h-8 sm:h-10 w-auto">
            <span class="text-lg sm:text-xl font-extrabold tracking-tight" style="color: #13416B;">SIRENATA</span>
        </a>

        <!-- Menu Desktop -->
        <div class="hidden md:flex items-center gap-2">
            <a href="#features"
                class="text-slate-600 font-medium px-4 py-2 rounded-full hover:text-[#13416B] hover:bg-[#13416B]/10 transition-colors">Layanan</a>
            <a href="#courses"
                class="text-slate-600 font-medium px-4 py-2 rounded-full hover:text-[#13416B] hover:bg-[#13416B]/10 transition-colors">LMS</a>
            <a href="#berita"
                class="text-slate-600 font-medium px-4 py-2 rounded-full hover:text-[#13416B] hover:bg-[#13416B]/10 transition-colors">Berita</a>
            <a href="#galeri"
                class="text-slate-600 font-medium px-4 py-2 rounded-full hover:text-[#13416B] hover:bg-[#13416B]/10 transition-colors">Galeri</a>
            <a href="#faq"
                class="text-slate-600 font-medium px-4 py-2 rounded-full hover:text-[#13416B] hover:bg-[#13416B]/10 transition-colors">FAQ</a>
            <a href="#cta"
                class="text-slate-600 font-medium px-4 py-2 rounded-full hover:text-[#13416B] hover:bg-[#13416B]/10 transition-colors">CTA</a>
        </div>

        <!-- Auth Buttons (Normal Landing Page) -->
        <div class="hidden md:flex items-center gap-3">
            @guest
                <a href="{{ route('login') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-slate-700 bg-white border border-[#00998A]/35 hover:border-[#00998A] hover:bg-teal-50/40 rounded-full shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
                    <img src="{{ asset('images/siapkerja.webp') }}?v=2" alt="" class="w-5 h-5 object-contain shrink-0">
                    <span>Masuk <span class="text-slate-800"><strong class="font-extrabold">SIAP</strong><span class="font-normal">kerja</span></span></span>
                </a>
            @else
                <a href="{{ route(auth()->user()->getRedirectRoute()) }}"
                    class="px-6 py-2.5 font-bold text-white rounded-full shadow-md hover:shadow-lg transition-all"
                    style="background-color: #13416B;">Masuk</a>
            @endguest
        </div>

        <!-- Mobile Toggle -->
        <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 text-slate-600 focus:outline-none">
            <i class="fas fa-bars text-xl" x-show="!mobileMenuOpen"></i>
            <i class="fas fa-times text-xl" x-show="mobileMenuOpen" x-cloak></i>
        </button>
    </div>

    <!-- Mobile Menu -->
    <div x-show="mobileMenuOpen" x-collapse
        class="md:hidden bg-white border-t border-slate-100 shadow-xl absolute w-full">
        <div class="p-4 space-y-2">
            <a href="#features" @click="mobileMenuOpen = false"
                class="block px-4 py-3 rounded-xl font-bold text-slate-700 hover:bg-slate-50 hover:text-[#13416B]">Layanan</a>
            <a href="#courses" @click="mobileMenuOpen = false"
                class="block px-4 py-3 rounded-xl font-bold text-slate-700 hover:bg-slate-50 hover:text-[#13416B]">LMS</a>
            <a href="#berita" @click="mobileMenuOpen = false"
                class="block px-4 py-3 rounded-xl font-bold text-slate-700 hover:bg-slate-50 hover:text-[#13416B]">Berita</a>
            <a href="#galeri" @click="mobileMenuOpen = false"
                class="block px-4 py-3 rounded-xl font-bold text-slate-700 hover:bg-slate-50 hover:text-[#13416B]">Galeri</a>
            <a href="#faq" @click="mobileMenuOpen = false"
                class="block px-4 py-3 rounded-xl font-bold text-slate-700 hover:bg-slate-50 hover:text-[#13416B]">FAQ</a>
            <a href="#cta" @click="mobileMenuOpen = false"
                class="block px-4 py-3 rounded-xl font-bold text-slate-700 hover:bg-slate-50 hover:text-[#13416B]">CTA</a>
            @guest
                <div class="pt-4 mt-2 border-t border-slate-100">
                    <a href="{{ route('login') }}"
                        class="w-full inline-flex items-center justify-center gap-2.5 py-3 px-4 rounded-xl font-medium text-slate-700 bg-white border border-[#00998A]/40 hover:border-[#00998A] hover:bg-teal-50/40 shadow-sm transition-colors">
                        <img src="{{ asset('images/siapkerja.webp') }}?v=2" alt="" class="w-5 h-5 object-contain shrink-0">
                        <span>Masuk dengan <span class="text-slate-800"><strong class="font-extrabold">SIAP</strong><span class="font-normal">kerja</span></span></span>
                    </a>
                </div>
            @else
                <a href="{{ route(auth()->user()->getRedirectRoute()) }}"
                    class="block border-t border-slate-100 pt-4 mt-2 text-center py-3 rounded-xl font-bold text-white"
                    style="background-color: #13416B;">Masuk</a>
            @endguest
        </div>
    </div>
</nav>
