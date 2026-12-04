@php
    $dashboardOrLoginUrl = auth()->check() ? url('/dashboard') : route('login');
    $ipkPortalUrl = config('services.ipk.url', 'https://ipk.kemnaker.go.id');
@endphp

<section id="features" class="relative py-14 sm:py-18 lg:py-24 bg-white overflow-hidden">
    {{-- Latar Ilustrasi Vektor Sisi Kanan Atas (Gaya Section Kemnaker.go.id, Selaras dengan Vektor SIRENATA) --}}
    <div class="hidden lg:block absolute top-0 right-0 w-[64%] xl:w-[62%] h-[400px] xl:h-[440px] pointer-events-none select-none overflow-hidden"
        aria-hidden="true">
        <img src="{{ asset('images/layanan_hero_bg.webp') }}?v=2"
            alt=""
            loading="lazy"
            class="w-full h-full object-cover object-right" />
        {{-- Transisi Halus Sisi Kiri ke Latar Putih --}}
        <div class="absolute inset-y-0 left-0 w-28 bg-gradient-to-r from-white via-white/50 to-transparent"></div>
        {{-- Transisi Halus Sisi Bawah --}}
        <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-white/75 to-transparent"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        {{-- Header Rata Kiri (Menempati Sisi Kiri Bersih di Sebelah Foto Editorial) --}}
        <div class="max-w-xl lg:max-w-[44%] pt-0 lg:pt-6 mb-8 sm:mb-10 lg:mb-14 text-left reveal-left">
            <h2 class="section-title !text-3xl sm:!text-4xl lg:!text-[44px] text-slate-900 mb-3 sm:mb-4 leading-[1.15] tracking-wide">
                Layanan Utama <br class="hidden sm:inline">
                <span class="text-[#13416B]">SIRENATA</span>
            </h2>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                Platform digital terpadu untuk mendukung perencanaan ketenagakerjaan, peningkatan kapasitas aparatur, serta pemantauan kinerja daerah secara transparan dan terukur.
            </p>
        </div>

        {{-- Satu Panel Putih Mengapung (Overlapping Foto Kanan Atas) dengan Pembatas Garis Tipis 2x2 --}}
        <div class="bg-white rounded-2xl border border-slate-200/85 shadow-[0_14px_40px_rgba(15,23,42,0.08)] overflow-hidden reveal-up">
            <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 divide-slate-200/80">

                {{-- Item 1: Penghitungan RTK --}}
                <div class="group flex items-center justify-between gap-5 sm:gap-6 p-6 sm:p-8 lg:p-9 md:border-r md:border-b border-slate-200/80 hover:bg-slate-50/75 transition-colors duration-200">
                    <div class="flex-1 min-w-0 flex flex-col items-start">
                        <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-snug mb-1.5 group-hover:text-[#13416B] transition-colors">
                            Penghitungan RTK
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                            Otomasi perhitungan 9 indikator makro dari data Excel menjadi draf dokumen RTKD siap telaah.
                        </p>
                        <a href="{{ $dashboardOrLoginUrl }}"
                            class="group/btn mt-4 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs sm:text-[13px] font-bold text-blue-600 bg-blue-50/80 hover:bg-blue-600 hover:text-white border border-blue-100 hover:border-blue-600 transition-all duration-200">
                            <span>Buka Layanan</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5 transition-transform duration-200 group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5" aria-hidden="true">
                                <path d="M7 17L17 7M17 7H9M17 7V15" />
                            </svg>
                        </a>
                    </div>
                    <div class="relative w-[74px] h-[78px] shrink-0 pt-1.5 transition-transform duration-300 group-hover:scale-105">
                        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-6 h-2.5 rounded-b-md rounded-t-[2px] bg-gradient-to-b from-blue-600 to-[#13416B] z-10 shadow-2xs"></div>
                        <div class="w-full h-full rounded-xl bg-white border-[1.5px] border-[#13416B]/85 flex flex-col items-center justify-between pt-3 pb-1.5 px-1.5 shadow-2xs">
                            <svg viewBox="0 0 64 64" fill="none" class="w-9 h-9" aria-hidden="true">
                                <rect x="10" y="6" width="38" height="50" rx="8" fill="#EBF3FA" stroke="#13416B" stroke-width="2.4" />
                                <rect x="16" y="13" width="26" height="10" rx="3" fill="#2563EB" />
                                <rect x="20" y="16.5" width="12" height="3" rx="1.5" fill="#FFFFFF" opacity="0.9" />
                                <rect x="16" y="28" width="7" height="6" rx="2" fill="#FFFFFF" stroke="#13416B" stroke-width="1.8" />
                                <rect x="26" y="28" width="7" height="6" rx="2" fill="#FFFFFF" stroke="#13416B" stroke-width="1.8" />
                                <rect x="36" y="28" width="6" height="6" rx="2" fill="#F59E0B" />
                                <rect x="16" y="38" width="7" height="6" rx="2" fill="#FFFFFF" stroke="#13416B" stroke-width="1.8" />
                                <rect x="26" y="38" width="7" height="6" rx="2" fill="#FFFFFF" stroke="#13416B" stroke-width="1.8" />
                                <rect x="36" y="38" width="6" height="12" rx="2" fill="#10B981" />
                                <circle cx="48" cy="48" r="10" fill="#13416B" />
                                <path d="M44 48.2L46.8 51L52.5 45" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span class="text-[8.5px] font-extrabold italic tracking-wider text-[#13416B] uppercase leading-none">RTK</span>
                        </div>
                    </div>
                </div>

                {{-- Item 2: Penilaian IPK (External Portal Link) --}}
                <div class="group flex items-center justify-between gap-5 sm:gap-6 p-6 sm:p-8 lg:p-9 md:border-b border-slate-200/80 hover:bg-slate-50/75 transition-colors duration-200">
                    <div class="flex-1 min-w-0 flex flex-col items-start">
                        <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-snug mb-1.5 group-hover:text-[#13416B] transition-colors">
                            Penilaian IPK
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                            Pengukuran, pemantauan, dan analisis capaian Indeks Pembangunan Ketenagakerjaan daerah.
                        </p>
                        <a href="{{ $ipkPortalUrl }}" target="_blank" rel="noopener noreferrer"
                            class="group/btn mt-4 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs sm:text-[13px] font-bold text-blue-600 bg-blue-50/80 hover:bg-blue-600 hover:text-white border border-blue-100 hover:border-blue-600 transition-all duration-200">
                            <span>Kunjungi Portal IPK</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5 transition-transform duration-200 group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5" aria-hidden="true">
                                <path d="M7 17L17 7M17 7H9M17 7V15" />
                            </svg>
                        </a>
                    </div>
                    <div class="relative w-[74px] h-[78px] shrink-0 pt-1.5 transition-transform duration-300 group-hover:scale-105">
                        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-6 h-2.5 rounded-b-md rounded-t-[2px] bg-gradient-to-b from-blue-600 to-[#13416B] z-10 shadow-2xs"></div>
                        <div class="w-full h-full rounded-xl bg-white border-[1.5px] border-[#13416B]/85 flex flex-col items-center justify-between pt-3 pb-1.5 px-1.5 shadow-2xs">
                            <svg viewBox="0 0 64 64" fill="none" class="w-9 h-9" aria-hidden="true">
                                <rect x="8" y="10" width="46" height="40" rx="8" fill="#EBF3FA" stroke="#13416B" stroke-width="2.4" />
                                <line x1="15" y1="42" x2="47" y2="42" stroke="#13416B" stroke-width="2.2" stroke-linecap="round" />
                                <rect x="17" y="30" width="6" height="12" rx="2" fill="#93C5FD" />
                                <rect x="26" y="24" width="6" height="18" rx="2" fill="#2563EB" />
                                <rect x="35" y="18" width="6" height="24" rx="2" fill="#13416B" />
                                <path d="M18 25L27 19L35 14L44 16" stroke="#F59E0B" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" />
                                <circle cx="44" cy="16" r="3" fill="#F59E0B" />
                                <circle cx="48" cy="46" r="10" fill="#F59E0B" />
                                <path d="M48 40.5L49.7 44L53.5 44.5L50.7 47.2L51.4 51L48 49.1L44.6 51L45.3 47.2L42.5 44.5L46.3 44L48 40.5Z" fill="#FFFFFF" />
                            </svg>
                            <span class="text-[8.5px] font-extrabold italic tracking-wider text-[#13416B] uppercase leading-none">IPK</span>
                        </div>
                    </div>
                </div>

                {{-- Item 3: LMS Terintegrasi --}}
                <div class="group flex items-center justify-between gap-5 sm:gap-6 p-6 sm:p-8 lg:p-9 md:border-r border-slate-200/80 hover:bg-slate-50/75 transition-colors duration-200">
                    <div class="flex-1 min-w-0 flex flex-col items-start">
                        <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-snug mb-1.5 group-hover:text-[#13416B] transition-colors">
                            LMS Terintegrasi
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                            Pembelajaran daring terjadwal dengan materi mandiri, sesi Zoom, evaluasi, dan sertifikat.
                        </p>
                        <a href="#courses"
                            class="group/btn mt-4 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs sm:text-[13px] font-bold text-blue-600 bg-blue-50/80 hover:bg-blue-600 hover:text-white border border-blue-100 hover:border-blue-600 transition-all duration-200">
                            <span>Lihat Agenda</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5 transition-transform duration-200 group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5" aria-hidden="true">
                                <path d="M7 17L17 7M17 7H9M17 7V15" />
                            </svg>
                        </a>
                    </div>
                    <div class="relative w-[74px] h-[78px] shrink-0 pt-1.5 transition-transform duration-300 group-hover:scale-105">
                        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-6 h-2.5 rounded-b-md rounded-t-[2px] bg-gradient-to-b from-blue-600 to-[#13416B] z-10 shadow-2xs"></div>
                        <div class="w-full h-full rounded-xl bg-white border-[1.5px] border-[#13416B]/85 flex flex-col items-center justify-between pt-3 pb-1.5 px-1.5 shadow-2xs">
                            <svg viewBox="0 0 64 64" fill="none" class="w-9 h-9" aria-hidden="true">
                                <rect x="8" y="16" width="44" height="30" rx="6" fill="#EBF3FA" stroke="#13416B" stroke-width="2.4" />
                                <path d="M4 50H56" stroke="#13416B" stroke-width="2.6" stroke-linecap="round" />
                                <path d="M22 46L20 50H40L38 46" fill="#CBD5E1" />
                                <circle cx="30" cy="31" r="8" fill="#2563EB" />
                                <path d="M28 27.5L34 31L28 34.5V27.5Z" fill="#FFFFFF" />
                                <path d="M34 11L47 6L60 11L47 16L34 11Z" fill="#13416B" />
                                <path d="M40 13.5V19C40 20.8 43.1 22 47 22C50.9 22 54 20.8 54 19V13.5" fill="#F59E0B" stroke="#13416B" stroke-width="1.8" />
                                <line x1="58" y1="12" x2="58" y2="20" stroke="#F59E0B" stroke-width="2.2" stroke-linecap="round" />
                            </svg>
                            <span class="text-[8.5px] font-extrabold italic tracking-wider text-[#13416B] uppercase leading-none">LMS</span>
                        </div>
                    </div>
                </div>

                {{-- Item 4: Pelaporan & Arsip --}}
                <div class="group flex items-center justify-between gap-5 sm:gap-6 p-6 sm:p-8 lg:p-9 hover:bg-slate-50/75 transition-colors duration-200">
                    <div class="flex-1 min-w-0 flex flex-col items-start">
                        <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-snug mb-1.5 group-hover:text-[#13416B] transition-colors">
                            Pelaporan &amp; Arsip
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                            Pemantauan dokumen RTKD, verifikasi berjenjang, dan arsip digital aman daerah ke pusat.
                        </p>
                        <a href="{{ $dashboardOrLoginUrl }}"
                            class="group/btn mt-4 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs sm:text-[13px] font-bold text-blue-600 bg-blue-50/80 hover:bg-blue-600 hover:text-white border border-blue-100 hover:border-blue-600 transition-all duration-200">
                            <span>Buka Layanan</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5 transition-transform duration-200 group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5" aria-hidden="true">
                                <path d="M7 17L17 7M17 7H9M17 7V15" />
                            </svg>
                        </a>
                    </div>
                    <div class="relative w-[74px] h-[78px] shrink-0 pt-1.5 transition-transform duration-300 group-hover:scale-105">
                        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-6 h-2.5 rounded-b-md rounded-t-[2px] bg-gradient-to-b from-blue-600 to-[#13416B] z-10 shadow-2xs"></div>
                        <div class="w-full h-full rounded-xl bg-white border-[1.5px] border-[#13416B]/85 flex flex-col items-center justify-between pt-3 pb-1.5 px-1.5 shadow-2xs">
                            <svg viewBox="0 0 64 64" fill="none" class="w-9 h-9" aria-hidden="true">
                                <path d="M8 18C8 14.7 10.7 12 14 12H25L30 17H48C51.3 17 54 19.7 54 23V46C54 49.3 51.3 52 48 52H14C10.7 52 8 49.3 8 46V18Z" fill="#EBF3FA" stroke="#13416B" stroke-width="2.4" />
                                <rect x="16" y="24" width="24" height="3.5" rx="1.75" fill="#2563EB" />
                                <rect x="16" y="31" width="18" height="3" rx="1.5" fill="#94A3B8" />
                                <rect x="16" y="38" width="14" height="3" rx="1.5" fill="#94A3B8" />
                                <path d="M48 34L57 37.5V44.5C57 50.2 53 54.6 48 56C43 54.6 39 50.2 39 44.5V37.5L48 34Z" fill="#10B981" stroke="#FFFFFF" stroke-width="1.8" />
                                <path d="M44.5 45L47 47.5L52 42" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span class="text-[8.5px] font-extrabold italic tracking-wider text-[#13416B] uppercase leading-none">ARSIP</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
