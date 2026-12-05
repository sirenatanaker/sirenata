@props([
    'stats' => [],
])

<section id="cta" class="py-20 sm:py-24 md:py-28 lg:py-36 px-4 md:px-16 relative overflow-hidden bg-slate-900">
    <!-- Parallax Background Pekerja Industri Indonesia -->
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat md:bg-fixed opacity-45 pointer-events-none"
        style="background-image: url('{{ asset('images/cta_pekerja_bg.webp') }}');"
        aria-hidden="true"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-[#0B1E36]/95 via-[#13416B]/85 to-[#0B1E36]/60 pointer-events-none"
        aria-hidden="true"></div>

    <!-- Ornamen SVG Tipis -->
    <div class="absolute -left-[50%] sm:-left-[20%] top-1/2 -translate-y-1/2 w-[1200px] h-[1200px] lg:w-[2200px] lg:h-[2200px] text-white opacity-[0.04] pointer-events-none z-0 transition-transform duration-1000"
        aria-hidden="true">
        <svg viewBox="0 0 1600 1600" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
            <polyline points="300,200 900,800 300,1400" stroke="currentColor" stroke-width="260"
                stroke-linecap="round" stroke-linejoin="miter" />
        </svg>
    </div>

    <div class="max-w-7xl mx-auto relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">

            <!-- Kolom Kiri: Teks & Tombol -->
            <div class="text-left reveal-left lg:col-span-7 xl:col-span-8 lg:pr-10">
                <h2 class="section-title section-title-cta text-white mb-4 lg:mb-6 drop-shadow-sm">
                    Siap Memulai Perencanaan?
                </h2>
                <p class="text-slate-200 mb-7 lg:mb-10 max-w-2xl text-base lg:text-xl leading-relaxed">
                    Tingkatkan efisiensi dan akurasi data dengan bergabung bersama
                    <span class="text-yellow-300 font-extrabold stat-counter"
                        data-target="{{ $stats['regencies'] ?? 514 }}" data-suffix="+">0</span> daerah lain di
                    seluruh Indonesia menggunakan <span class="text-yellow-300 font-extrabold">SIRENATA</span>.
                </p>

                <div class="flex flex-col items-start gap-4 reveal-up"
                    style="transition-delay: 0.2s;">
                    @guest
                        <a href="{{ route('login') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-7 py-3.5 lg:px-8 lg:py-4 bg-white hover:bg-teal-50 text-slate-700 font-medium rounded-full shadow-xl shadow-slate-950/30 hover:shadow-2xl hover:-translate-y-0.5 transition-all text-sm lg:text-lg">
                            <img src="{{ asset('images/siapkerja.webp') }}?v=2" alt="" class="w-6 h-6 lg:w-7 lg:h-7 object-contain shrink-0">
                            <span>Masuk dengan <span class="text-slate-800"><strong class="font-extrabold">SIAP</strong><span class="font-normal">kerja</span></span></span>
                        </a>
                        @unless (session('logged_out'))
                            <p class="text-sm text-slate-300">
                                Belum punya akun <strong class="font-bold text-white">SIAP</strong><span class="font-normal text-white">kerja</span>?
                                <a href="{{ config('services.siapkerja.register_url') }}"
                                    class="font-semibold text-teal-300 hover:text-teal-200 underline underline-offset-4 transition-colors">
                                    Daftar di sini
                                </a>
                            </p>
                        @endunless
                    @else
                        <a href="{{ route(auth()->user()->getRedirectRoute()) }}"
                            class="w-full sm:w-auto px-6 py-3 lg:px-8 lg:py-4 bg-white font-bold rounded-full shadow-lg text-sm lg:text-lg text-center"
                            style="color: #13416B;">
                            Masuk
                        </a>
                    @endguest
                </div>
            </div>

        </div>
    </div>
</section>
