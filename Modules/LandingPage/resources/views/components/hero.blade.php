<section class="pt-36 pb-24 min-h-[540px] sm:min-h-0 sm:pt-28 sm:pb-12 md:pt-28 md:pb-12 lg:pt-32 lg:pb-16 lg:min-h-screen flex items-center relative overflow-hidden bg-slate-50/50" id="home">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full grid grid-cols-1 sm:grid-cols-[1fr_1fr] md:grid-cols-2 lg:grid-cols-2 gap-8 sm:gap-4 md:gap-6 lg:gap-16 items-center relative z-10">

        <!-- Kiri: Teks & CTA -->
        <div class="reveal-left min-w-0">
            <!-- Title dengan Oswald -->
            <h1 class="text-3xl sm:text-4xl lg:text-6xl font-extrabold text-slate-900 leading-[1.15] mb-4 lg:mb-6"
                style="font-family: 'Oswald', sans-serif;">
                Rencanakan Lebih Tepat, <span class="text-[#13416B]">Kembangkan Lebih Hebat</span>.
            </h1>
            <p class="text-base lg:text-[18px] text-slate-600 mb-6 lg:mb-8 leading-relaxed max-w-lg">
                Platform terpadu untuk manajemen Rencana Tenaga Kerja, dilengkapi
                fasilitas pelatihan yang berkelanjutan dari pusat ke daerah.
            </p>

            <div class="flex flex-col sm:flex-row sm:items-center gap-3 mb-5 lg:mb-6">
                <a href="{{ auth()->check() ? route(auth()->user()->getRedirectRoute()) : route('login') }}"
                    class="inline-flex justify-center items-center gap-2.5 min-h-[48px] px-7 py-3 rounded-full bg-white text-slate-800 text-[15px] font-medium border border-slate-300 hover:border-slate-400 hover:bg-slate-50 shadow-xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/35 focus-visible:ring-offset-2 transition-colors">
                    <img src="{{ asset('images/siapkerja.webp') }}?v=2" alt="" aria-hidden="true" width="22" height="22" class="w-[22px] h-[22px] object-contain shrink-0">
                    <span>Masuk dengan <strong class="font-bold text-slate-900">SIAP</strong><span class="font-normal text-slate-800">kerja</span></span>
                </a>
                <a href="#features"
                    class="inline-flex justify-center items-center min-h-[48px] px-7 py-3 rounded-full border border-slate-200 bg-slate-100/80 text-slate-700 text-[15px] font-semibold hover:bg-slate-200/70 hover:text-slate-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/35 transition-colors">
                    Lihat Layanan
                </a>
            </div>

            <!-- Tautan Daftar SIAPkerja -->
            @guest
                @unless (session('logged_out'))
                    <p class="text-sm text-slate-600">
                        Belum punya akun?
                        <a href="{{ config('services.siapkerja.register_url') }}"
                            class="font-semibold text-[#13416B] hover:text-[#0B5CFF] underline underline-offset-4 decoration-slate-300 hover:decoration-[#0B5CFF] transition-colors">
                            Daftar <strong class="font-bold">SIAP</strong><span class="font-normal">kerja</span>
                        </a>
                    </p>
                @endunless
            @endguest
        </div>

        <!-- Kanan: Floating Cards & Orang (Dinaikkan sedikit lg:translate-y-3) -->
        <div class="relative hidden h-[360px] sm:block sm:h-[420px] md:h-[480px] lg:h-[560px] translate-y-0 sm:translate-y-0 lg:translate-y-3 reveal-right" style="transition-delay: 0.2s;">
            <!-- Lingkaran Garis Putar Dasar -->
            <div
                class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[240px] h-[240px] sm:w-[280px] sm:h-[280px] md:w-[330px] md:h-[330px] lg:w-[405px] lg:h-[405px] rounded-full border border-slate-200/60 animate-[spin_60s_linear_infinite] z-0">
            </div>

            <!-- BERCAK CAT KUNING BESAR + SILUET PERKOTAAN BLEND (z-0) -->
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-[47%] w-[320px] h-[280px] sm:w-[370px] sm:h-[325px] md:w-[440px] md:h-[385px] lg:w-[560px] lg:h-[480px] pointer-events-none select-none z-0"
                aria-hidden="true">
                <svg viewBox="0 0 640 540" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full overflow-visible">
                    <defs>
                        {{-- Filter tepi bercak cat organik (sapuan kuas/cat air) --}}
                        <filter id="hero-paint-edge" x="-12%" y="-12%" width="124%" height="124%">
                            <feTurbulence type="fractalNoise" baseFrequency="0.022" numOctaves="3" seed="11" result="noise" />
                            <feDisplacementMap in="SourceGraphic" in2="noise" scale="16" xChannelSelector="R" yChannelSelector="G" />
                        </filter>

                        {{-- Gradasi cat kuning-amber hangat --}}
                        <linearGradient id="hero-paint-base" x1="80" y1="60" x2="560" y2="470" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#FDE047" />
                            <stop offset="45%" stop-color="#FBBF24" />
                            <stop offset="100%" stop-color="#F59E0B" />
                        </linearGradient>

                        <radialGradient id="hero-paint-glow" cx="50%" cy="38%" r="48%">
                            <stop offset="0%" stop-color="#FEF9C3" stop-opacity="0.7" />
                            <stop offset="65%" stop-color="#FDE047" stop-opacity="0.18" />
                            <stop offset="100%" stop-color="#F59E0B" stop-opacity="0" />
                        </radialGradient>

                        {{-- Gradasi siluet perkotaan belakang (blend lembut) --}}
                        <linearGradient id="hero-city-back" x1="0" y1="165" x2="0" y2="470" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#B45309" stop-opacity="0.24" />
                            <stop offset="65%" stop-color="#D97706" stop-opacity="0.16" />
                            <stop offset="100%" stop-color="#F59E0B" stop-opacity="0.03" />
                        </linearGradient>

                        {{-- Gradasi siluet perkotaan depan (blend emas-amber) --}}
                        <linearGradient id="hero-city-front" x1="0" y1="200" x2="0" y2="480" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#92400E" stop-opacity="0.34" />
                            <stop offset="65%" stop-color="#B45309" stop-opacity="0.24" />
                            <stop offset="100%" stop-color="#D97706" stop-opacity="0.06" />
                        </linearGradient>

                        {{-- Mask bentuk bercak cat besar yang organik --}}
                        <mask id="hero-splash-mask">
                            <g filter="url(#hero-paint-edge)" fill="#FFFFFF">
                                {{-- Badan utama sapuan bercak cat --}}
                                <path d="M126 164 C162 94, 260 54, 366 68 C452 79, 536 122, 566 198 C596 274, 574 368, 502 418 C432 466, 336 476, 240 462 C152 448, 72 406, 58 326 C46 258, 90 232, 126 164 Z" />
                                {{-- Sapuan kuas melebar diagonal kiri-atas ke kanan-bawah --}}
                                <path d="M62 248 C96 186, 198 124, 326 116 C446 108, 562 154, 586 226 C606 286, 548 344, 460 364 C350 388, 174 402, 92 346 C48 316, 42 284, 62 248 Z" />
                                {{-- Aksen sapuan tambahan kanan atas & kiri bawah --}}
                                <ellipse cx="486" cy="142" rx="74" ry="44" transform="rotate(18 486 142)" />
                                <ellipse cx="148" cy="396" rx="86" ry="46" transform="rotate(-14 148 396)" />
                                <ellipse cx="332" cy="92" rx="92" ry="38" transform="rotate(-6 332 92)" />
                            </g>
                        </mask>
                    </defs>

                    {{-- Layer utama bercak cat + siluet perkotaan yang ter-blend di dalamnya --}}
                    <g mask="url(#hero-splash-mask)">
                        {{-- 1. Dasar cat kuning-amber --}}
                        <rect x="0" y="0" width="640" height="540" fill="url(#hero-paint-base)" />

                        {{-- 2. Sapuan tonal cat air halus untuk kedalaman --}}
                        <ellipse cx="185" cy="180" rx="190" ry="130" fill="#FEF08A" opacity="0.35" transform="rotate(-18 185 180)" />
                        <ellipse cx="475" cy="340" rx="200" ry="135" fill="#D97706" opacity="0.14" transform="rotate(14 475 340)" />

                        {{-- 3. Siluet Perkotaan Lapisan Belakang (lebih jauh & lembut) --}}
                        <g fill="url(#hero-city-back)">
                            {{-- Sisi kiri --}}
                            <rect x="52" y="278" width="28" height="210" rx="2" />
                            <path d="M84 488 V238 L100 226 L116 238 V488 Z" />
                            <rect x="120" y="210" width="32" height="278" rx="2" />
                            <rect x="134" y="186" width="4" height="26" />
                            <rect x="158" y="246" width="38" height="242" rx="2" />
                            <path d="M202 488 V224 L236 206 V488 Z" />
                            {{-- Tengah belakang (mengintip halus di atas bahu) --}}
                            <rect x="252" y="236" width="34" height="252" rx="2" />
                            <rect x="356" y="228" width="36" height="260" rx="2" />
                            {{-- Sisi kanan --}}
                            <path d="M402 488 V196 L422 174 L442 196 V488 Z" />
                            <rect x="421" y="152" width="2.5" height="24" />
                            <rect x="448" y="220" width="38" height="268" rx="2" />
                            <path d="M492 488 V204 L528 220 V488 Z" />
                            <rect x="534" y="248" width="34" height="240" rx="2" />
                            <rect x="572" y="282" width="28" height="206" rx="2" />
                        </g>

                        {{-- 4. Siluet Perkotaan Lapisan Depan (gedung perkantoran modern & aksen jendela halus) --}}
                        <g fill="url(#hero-city-front)">
                            {{-- Gugus gedung kiri --}}
                            <rect x="64" y="314" width="34" height="180" rx="2" />
                            <rect x="104" y="264" width="42" height="230" rx="2" />
                            <rect x="114" y="252" width="22" height="12" rx="1.5" />
                            <path d="M152 494 V288 L194 272 V494 Z" />
                            <rect x="200" y="310" width="38" height="184" rx="2" />

                            {{-- Gugus gedung kanan (terlihat jelas di belakang bahu kanan & di bawah chat bubble kanan) --}}
                            <rect x="412" y="268" width="36" height="226" rx="2" />
                            <path d="M454 494 V234 L478 224 L500 234 V494 Z" />
                            <rect x="466" y="212" width="22" height="12" rx="1.5" />
                            <rect x="506" y="276" width="40" height="218" rx="2" />
                            <rect x="550" y="316" width="32" height="178" rx="2" />
                        </g>

                        {{-- 5. Aksen jendela gedung super halus agar terasa siluet kota modern --}}
                        <g fill="#FEF9C3" opacity="0.26">
                            {{-- Jendela gedung kiri --}}
                            <rect x="112" y="278" width="5" height="5" rx="1" />
                            <rect x="122" y="278" width="5" height="5" rx="1" />
                            <rect x="132" y="278" width="5" height="5" rx="1" />
                            <rect x="112" y="290" width="5" height="5" rx="1" />
                            <rect x="122" y="290" width="5" height="5" rx="1" />
                            <rect x="132" y="290" width="5" height="5" rx="1" />
                            <rect x="112" y="302" width="5" height="5" rx="1" />
                            <rect x="122" y="302" width="5" height="5" rx="1" />
                            <rect x="162" y="296" width="20" height="3" rx="1" />
                            <rect x="162" y="306" width="20" height="3" rx="1" />
                            <rect x="162" y="316" width="20" height="3" rx="1" />

                            {{-- Jendela gedung kanan --}}
                            <rect x="464" y="246" width="24" height="3" rx="1" />
                            <rect x="464" y="256" width="24" height="3" rx="1" />
                            <rect x="464" y="266" width="24" height="3" rx="1" />
                            <rect x="464" y="276" width="24" height="3" rx="1" />
                            <rect x="464" y="286" width="24" height="3" rx="1" />
                            <rect x="514" y="290" width="6" height="5" rx="1" />
                            <rect x="524" y="290" width="6" height="5" rx="1" />
                            <rect x="534" y="290" width="6" height="5" rx="1" />
                            <rect x="514" y="302" width="6" height="5" rx="1" />
                            <rect x="524" y="302" width="6" height="5" rx="1" />
                            <rect x="534" y="302" width="6" height="5" rx="1" />
                        </g>

                        {{-- 6. Cahaya halo hangat di tengah atas agar figur utama tetap menonjol tajam --}}
                        <rect x="0" y="0" width="640" height="540" fill="url(#hero-paint-glow)" />
                    </g>

                    {{-- Percikan cat kecil artistik di pinggir bercak --}}
                    <g fill="#FBBF24" opacity="0.88">
                        <circle cx="72" cy="146" r="10" />
                        <circle cx="48" cy="176" r="5" />
                        <circle cx="96" cy="108" r="4" />
                        <circle cx="568" cy="118" r="11" />
                        <circle cx="596" cy="148" r="5.5" />
                        <circle cx="542" cy="86" r="4.5" />
                        <circle cx="598" cy="356" r="7.5" />
                        <circle cx="574" cy="396" r="4.5" />
                        <circle cx="56" cy="388" r="7" />
                        <circle cx="88" cy="434" r="4" />
                    </g>
                    <g fill="#F59E0B" opacity="0.65">
                        <ellipse cx="114" cy="126" rx="13" ry="7" transform="rotate(-32 114 126)" />
                        <ellipse cx="552" cy="142" rx="14" ry="7" transform="rotate(26 552 142)" />
                        <ellipse cx="586" cy="314" rx="10" ry="5" transform="rotate(42 586 314)" />
                    </g>
                </svg>
            </div>

            <!-- ILUSTRASI ORANG DI TENGAH (z-20) -->
            <div
                class="absolute bottom-0 left-1/2 transform -translate-x-1/2 z-20 w-full max-w-[270px] pointer-events-none drop-shadow-2xl sm:max-w-[300px] md:max-w-[350px] lg:max-w-[430px]">
                <div class="relative">
                    <img src="{{ asset('images/Header.webp') }}?v=2" alt="Ilustrasi Perencana"
                        class="relative z-10 w-full h-auto object-contain"
                        style="-webkit-mask-image: linear-gradient(to bottom, black 86%, transparent 100%); mask-image: linear-gradient(to bottom, black 86%, transparent 100%);">
                    <div
                        class="pointer-events-none absolute inset-x-[-8%] bottom-0 h-16 bg-gradient-to-t from-slate-50/90 via-slate-50/45 to-transparent blur-md">
                    </div>
                </div>
            </div>

            <!-- DEKORASI TITIK-TITIK MATRIX (SVG GRID PATTERN - Diturunkan) -->
            <div class="hidden lg:block absolute bottom-8 right-4 z-10 w-10 h-24 pointer-events-none opacity-40">
                <svg width="100%" height="100%">
                    <pattern id="dot-grid" x="0" y="0" width="12" height="12" patternUnits="userSpaceOnUse">
                        <circle cx="2" cy="2" r="1.5" class="fill-yellow-600" />
                    </pattern>
                    <rect width="100%" height="100%" fill="url(#dot-grid)" />
                </svg>
            </div>

            <!-- CHAT BUBBLE 2: Kiri Atas - Indeks IPK -->
            <div
                class="hidden lg:flex items-start gap-3 absolute bottom-32 sm:bottom-36 lg:bottom-42 -left-3 sm:-left-5 lg:-left-10 w-[230px] sm:w-[245px] lg:w-[260px] bg-white/95 backdrop-blur-md border border-slate-200/80 shadow-lg shadow-slate-900/5 p-3 sm:p-3.5 z-20 transition-all duration-300 hover:scale-105 hover:shadow-xl"
                style="border-radius: 16px 16px 2px 16px;">
                <div class="w-8 h-8 rounded-full bg-amber-500 text-white flex items-center justify-center text-xs shrink-0 shadow-sm mt-0.5">
                    <i class="fas fa-gauge-high text-[12px]"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-1 mb-1">
                        <span class="text-xs sm:text-[13px] font-bold text-slate-800 truncate">Indeks IPK</span>
                        <span class="text-[9.5px] font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200/60 leading-none">Evaluasi</span>
                    </div>
                    <p class="text-[11px] text-slate-600 leading-snug mb-0">
                        Pengukuran capaian pembangunan ketenagakerjaan daerah.
                    </p>
                </div>
            </div>

            <!-- CHAT BUBBLE 1: Kiri Bawah - RTK Makro -->
            <div
                class="hidden lg:flex items-start gap-3 absolute bottom-5 sm:bottom-7 lg:bottom-9 -left-2 sm:-left-3 lg:-left-6 w-[235px] sm:w-[250px] lg:w-[265px] bg-white/95 backdrop-blur-md border border-slate-200/80 shadow-xl shadow-slate-900/10 p-3 sm:p-3.5 z-30 transition-all duration-300 hover:scale-105 hover:shadow-2xl"
                style="border-radius: 16px 16px 2px 16px;">
                <div class="w-8 h-8 rounded-full bg-[#13416B] text-white flex items-center justify-center text-xs shrink-0 shadow-sm mt-0.5">
                    <i class="fas fa-arrow-trend-up text-[12px]"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-1 mb-1">
                        <span class="text-xs sm:text-[13px] font-bold text-slate-800 truncate">RTK Makro</span>
                        <span class="text-[9.5px] font-bold text-[#13416B] bg-blue-50 px-2 py-0.5 rounded-full border border-blue-200/60 leading-none">Pusat &amp; Daerah</span>
                    </div>
                    <p class="text-[11px] text-slate-600 leading-snug mb-0">
                        Penyusunan proyeksi kebutuhan naker berbasis ekonomi makro.
                    </p>
                </div>
            </div>

            <!-- CHAT BUBBLE 3: Kanan - RTK Mikro (Digeser ke kiri sejajar dengan dekorasi titik-titik right-4) -->
            <div
                class="hidden lg:flex items-start gap-3 absolute bottom-32 sm:bottom-36 md:bottom-40 lg:bottom-44 right-2 sm:right-3 lg:right-4 w-[230px] sm:w-[245px] lg:w-[260px] bg-white/95 backdrop-blur-md border border-slate-200/80 shadow-lg shadow-slate-900/5 p-3 sm:p-3.5 z-20 transition-all duration-300 hover:scale-105 hover:shadow-xl"
                style="border-radius: 16px 16px 16px 2px;">
                <div class="w-8 h-8 rounded-full bg-[#507A9E] text-white flex items-center justify-center text-xs shrink-0 shadow-sm mt-0.5">
                    <i class="fas fa-users-gear text-[12px]"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-1 mb-1">
                        <span class="text-xs sm:text-[13px] font-bold text-slate-800 truncate">RTK Mikro</span>
                        <span class="text-[9.5px] font-bold text-slate-700 bg-slate-100 px-2 py-0.5 rounded-full border border-slate-200/60 leading-none">Perusahaan</span>
                    </div>
                    <p class="text-[11px] text-slate-600 leading-snug mb-0">
                        Perencanaan formasi dan analisis kebutuhan naker perusahaan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
