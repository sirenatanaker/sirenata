@props([
    'courses' => collect(),
    'events' => collect(),
])

@php
    $eventList = collect($events)->values();
    $catalogUrl = auth()->check()
        ? (auth()->user()->hasRole('user')
            ? route('user.catalog.index')
            : route(auth()->user()->getRedirectRoute()))
        : route('login');
@endphp

<section id="courses"
    class="py-12 sm:py-18 lg:py-16 px-4 sm:px-6 lg:px-8 bg-slate-50/60 border-t border-slate-200 relative overflow-hidden">
    <div
        class="mx-auto grid max-w-7xl grid-cols-1 items-stretch gap-8 sm:grid-cols-[minmax(0,1.1fr)_minmax(0,0.9fr)] sm:gap-6 lg:grid-cols-[minmax(0,1.15fr)_minmax(360px,0.85fr)] lg:gap-16">

        <!-- Kiri: Daftar Agenda Gelombang Pelatihan (LMS by Event - Gaya Agenda Kota Semarang) -->
        <div class="order-2 min-w-0 sm:order-1 reveal-left"
            x-data="{
                atBottom: false,
                checkScroll(el) {
                    this.atBottom = (el.scrollTop + el.clientHeight) >= (el.scrollHeight - 24);
                }
            }">
            @if ($eventList->isNotEmpty())
                <div class="relative h-[560px] sm:h-[580px] md:h-[660px] lg:mt-2 lg:h-[780px]">
                    <div @scroll.passive="checkScroll($el)"
                        class="absolute inset-0 pr-2 pb-16 flex flex-col gap-3.5 overflow-y-auto custom-scrollbar scroll-smooth overscroll-contain">
                        @foreach ($eventList as $ev)
                            <a href="{{ $catalogUrl }}"
                                class="flex flex-row items-stretch gap-3 sm:gap-4 p-4 sm:p-5 rounded-xl bg-white border border-slate-200 hover:border-[#13416B]/35 hover:shadow-md transition-all duration-200 relative group">

                                    {{-- Kolom Kiri Kartu: Blok Tanggal ala Agenda Kota Semarang --}}
                                    <div class="flex flex-col items-center justify-center w-[78px] sm:w-[104px] shrink-0 text-center overflow-hidden">
                                        <span class="text-xs sm:text-[13px] font-bold uppercase tracking-widest text-slate-400 mb-1">
                                            {{ $ev->month_label }}
                                        </span>
                                        <span class="text-3xl sm:text-4xl font-light text-slate-800 leading-none tracking-tighter whitespace-nowrap group-hover:text-[#13416B] transition-colors">
                                            {{ $ev->date_block }}
                                        </span>
                                    </div>

                                    {{-- Garis Pemisah Vertikal --}}
                                    <div class="w-px bg-slate-100 self-stretch my-0.5 hidden sm:block"></div>

                                    {{-- Kolom Kanan Kartu: Detail Gelombang Pelatihan --}}
                                    <div class="flex flex-col flex-1 min-w-0">
                                        {{-- Badge Status --}}
                                        <div class="flex items-center gap-2 mb-2">
                                            @if ($ev->is_open)
                                                <span class="font-kalam inline-flex items-center text-xs sm:text-[13px] lg:text-sm font-bold px-3 py-0.5 rounded-full tracking-wide bg-blue-600 text-white shrink-0">
                                                    {{ $ev->status_label }}
                                                </span>
                                            @elseif (!empty($ev->is_quota_full) && $ev->status === 'open_registration')
                                                <span class="font-kalam inline-flex items-center gap-1.5 text-xs sm:text-[13px] lg:text-sm font-bold px-3 py-0.5 rounded-full tracking-wide bg-rose-50 text-rose-700 border border-rose-200 shrink-0">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                    {{ $ev->status_label }}
                                                </span>
                                            @else
                                                <span class="font-kalam inline-flex items-center text-xs sm:text-[13px] lg:text-sm font-bold px-3 py-0.5 rounded-full tracking-wide bg-amber-500 text-white shrink-0">
                                                    {{ $ev->status_label }}
                                                </span>
                                            @endif
                                        </div>

                                        {{-- Judul Event Pelatihan (Nama Event Bebas, maks 3 baris) --}}
                                        <h4 class="font-bold text-sm sm:text-base lg:text-xl text-slate-900 leading-snug mb-3 group-hover:text-[#13416B] transition-colors line-clamp-3"
                                            title="{{ $ev->event_name ?? $ev->course_name }}">
                                            {{ $ev->event_name ?? $ev->course_name }}
                                        </h4>

                                        {{-- Metadata Jadwal --}}
                                        <div class="flex flex-col gap-2 sm:gap-2.5 text-xs sm:text-sm lg:text-base text-slate-500 font-normal">
                                            <div class="flex items-center gap-2.5">
                                                <i class="far fa-calendar-check w-4 text-center text-slate-400 shrink-0"></i>
                                                <span class="truncate">Pendaftaran {{ $ev->registration_range }}</span>
                                            </div>
                                            <div class="flex items-center gap-2.5">
                                                <i class="far fa-clock w-4 text-center text-slate-400 shrink-0"></i>
                                                <span class="truncate">Pelaksanaan {{ $ev->execution_range }}</span>
                                            </div>
                                        </div>

                                        {{-- Footer Kartu: Audiens (Kiri) & Gelombang (Pojok Kanan) --}}
                                        <div class="mt-3.5 pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2">
                                            <span class="text-xs sm:text-[13px] lg:text-sm font-medium text-slate-400 truncate">
                                                {{ $ev->audience_label }}
                                            </span>
                                            <span class="text-xs sm:text-[13px] lg:text-sm font-medium text-slate-400 shrink-0 text-right" title="{{ $ev->wave_subtitle }}">
                                                {{ $ev->wave_subtitle }}
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        {{-- Fade & Petunjuk Scroll Bawah --}}
                        <div x-show="!atBottom" x-transition.opacity
                            class="absolute bottom-0 left-0 right-2 h-16 bg-gradient-to-t from-slate-50 via-slate-50/85 to-transparent pointer-events-none z-10 flex justify-center items-end pb-2">
                            <span class="text-xs font-semibold text-slate-500 inline-flex items-center gap-1.5 bg-white/95 px-3 py-1 rounded-full border border-slate-200/80 shadow-2xs">
                                <i class="fas fa-arrow-down text-[10px] text-[#13416B] animate-bounce"></i>
                                <span>Scroll untuk lihat jadwal lainnya</span>
                            </span>
                        </div>
                </div>
            @else
                <!-- Empty state: jadwal gelombang belum tersedia -->
                <div class="flex h-full min-h-[320px] flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center lg:mt-2 lg:min-h-[420px]">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#13416B]/10 text-[#13416B] mb-4">
                        <i class="far fa-calendar-alt text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-slate-800 lg:text-lg mb-2">Agenda gelombang pelatihan segera dibuka</h3>
                    <p class="text-sm text-slate-500 max-w-sm leading-relaxed">Tim kami sedang menyiapkan jadwal gelombang bimbingan teknis terbaru. Silakan pantau kembali secara berkala.</p>
                </div>
            @endif
        </div>

        <!-- Kanan: Ilustrasi LMS (Sejajar dengan Bagian Bawah Kolom Kiri) -->
        <div class="order-1 min-w-0 sm:order-2 sm:flex sm:flex-col sm:justify-between sm:pt-4 md:pt-6 lg:pt-8">
            <div class="mb-4 max-w-xl text-left reveal-right sm:mb-5 lg:mb-0">
                <h2 class="section-title text-slate-900">
                    Tingkatkan Kapasitas <span class="text-[#13416B]">Aparatur Daerah</span>
                </h2>
                <p class="mt-3 max-w-xl text-sm leading-relaxed text-slate-600 md:mt-4 lg:text-lg">
                    Ikuti pembelajaran daring berbasis gelombang yang terjadwal lengkap dengan materi mandiri,
                    sesi tatap muka Zoom, evaluasi, dan Sertifikat.
                </p>
            </div>

            <div class="relative hidden h-[360px] items-end justify-center sm:flex sm:flex-1 sm:min-h-[400px] lg:min-h-[540px] reveal-right">
                {{-- Bercak Cat Kuning-Amber Lebar (Selaras dengan Hero) --}}
                <div class="absolute left-1/2 top-[53%] -translate-x-1/2 -translate-y-1/2 w-[300px] h-[255px] md:w-[355px] md:h-[300px] lg:w-[535px] lg:h-[450px] pointer-events-none select-none"
                    aria-hidden="true">
                    <svg viewBox="0 0 640 540" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full overflow-visible">
                        <defs>
                            <filter id="lms-paint-edge" x="-12%" y="-12%" width="124%" height="124%">
                                <feTurbulence type="fractalNoise" baseFrequency="0.022" numOctaves="3" seed="37" result="noise" />
                                <feDisplacementMap in="SourceGraphic" in2="noise" scale="16" xChannelSelector="R" yChannelSelector="G" />
                            </filter>

                            <linearGradient id="lms-paint-base" x1="70" y1="60" x2="570" y2="470" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#FDE047" />
                                <stop offset="48%" stop-color="#FBBF24" />
                                <stop offset="100%" stop-color="#F59E0B" />
                            </linearGradient>

                            <radialGradient id="lms-paint-glow" cx="50%" cy="42%" r="46%">
                                <stop offset="0%" stop-color="#FEF9C3" stop-opacity="0.68" />
                                <stop offset="65%" stop-color="#FDE047" stop-opacity="0.16" />
                                <stop offset="100%" stop-color="#F59E0B" stop-opacity="0" />
                            </radialGradient>

                            <mask id="lms-splash-mask">
                                <g filter="url(#lms-paint-edge)" fill="#FFFFFF">
                                    {{-- Badan utama bercak cat lebih lebar --}}
                                    <path d="M116 156 C158 84, 266 52, 376 70 C468 85, 550 132, 578 210 C606 288, 578 378, 502 424 C426 470, 320 478, 222 460 C134 444, 58 396, 48 318 C38 250, 82 220, 116 156 Z" />
                                    {{-- Sapuan kuas melebar kiri-ke-kanan --}}
                                    <path d="M48 254 C86 184, 198 122, 336 116 C460 110, 576 156, 598 232 C616 294, 554 352, 462 372 C348 396, 166 406, 82 348 C38 318, 30 286, 48 254 Z" />
                                    {{-- Aksen sapuan tepi --}}
                                    <ellipse cx="496" cy="140" rx="78" ry="44" transform="rotate(18 496 140)" />
                                    <ellipse cx="140" cy="400" rx="90" ry="46" transform="rotate(-14 140 400)" />
                                    <ellipse cx="332" cy="88" rx="96" ry="38" transform="rotate(-5 332 88)" />
                                </g>
                            </mask>
                        </defs>

                        <g mask="url(#lms-splash-mask)" opacity="0.9">
                            {{-- Dasar cat kuning-amber --}}
                            <rect x="0" y="0" width="640" height="540" fill="url(#lms-paint-base)" />
                            <ellipse cx="185" cy="175" rx="195" ry="130" fill="#FEF08A" opacity="0.36" transform="rotate(-18 185 175)" />
                            <ellipse cx="475" cy="350" rx="205" ry="135" fill="#D97706" opacity="0.14" transform="rotate(14 475 350)" />
                            <rect x="0" y="0" width="640" height="540" fill="url(#lms-paint-glow)" />
                        </g>

                        {{-- Percikan cat halus di tepi luar --}}
                        <g fill="#FBBF24" opacity="0.86">
                            <circle cx="62" cy="144" r="9.5" />
                            <circle cx="38" cy="176" r="5" />
                            <circle cx="92" cy="102" r="4" />
                            <circle cx="578" cy="122" r="10.5" />
                            <circle cx="606" cy="154" r="5.5" />
                            <circle cx="548" cy="88" r="4.5" />
                            <circle cx="604" cy="356" r="7.5" />
                            <circle cx="578" cy="398" r="4.5" />
                            <circle cx="50" cy="388" r="7" />
                            <circle cx="84" cy="434" r="4" />
                        </g>
                        <g fill="#F59E0B" opacity="0.62">
                            <ellipse cx="106" cy="124" rx="13" ry="6.5" transform="rotate(-30 106 124)" />
                            <ellipse cx="556" cy="144" rx="14" ry="7" transform="rotate(24 556 144)" />
                            <ellipse cx="590" cy="316" rx="10" ry="5" transform="rotate(38 590 316)" />
                        </g>
                    </svg>
                </div>

                <div
                    class="absolute left-1/2 top-[54%] h-[230px] w-[230px] -translate-x-1/2 -translate-y-1/2 rounded-full border border-[#13416B]/15 border-dashed animate-[spin_45s_linear_infinite] lg:h-[420px] lg:w-[420px]">
                </div>

                <svg class="absolute inset-0 h-full w-full opacity-50" viewBox="0 0 560 620" fill="none"
                    aria-hidden="true">
                    <path d="M72 470C128 245 267 151 469 228" stroke="#13416B" stroke-width="1.5"
                        stroke-dasharray="5 8" />
                    <circle cx="72" cy="470" r="5" fill="#F59E0B" />
                    <circle cx="469" cy="228" r="5" fill="#13416B" />
                </svg>

                <div
                    class="absolute bottom-4 left-2 z-20 w-32 rounded-lg border border-white/80 bg-white/95 p-2.5 shadow-xl transition-all duration-300 hover:scale-105 md:w-32 md:p-2.5 lg:bottom-8 lg:left-4 lg:w-44 lg:rounded-2xl lg:p-4">
                    <div class="mb-2 flex items-center justify-between lg:mb-3">
                        <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 lg:text-[10px]">Progres
                            Kursus</span>
                        <i class="fas fa-chart-line text-xs text-emerald-500 lg:text-sm"></i>
                    </div>
                    <div class="mb-2 flex items-end justify-between">
                        <strong class="text-xl font-extrabold text-[#13416B] lg:text-2xl">78%</strong>
                        <span class="text-[9px] font-bold text-emerald-500 lg:text-[10px]">+12%</span>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full w-[78%] rounded-full bg-emerald-400"></div>
                    </div>
                </div>

                <!-- CHAT MESSAGE CARD: Sertifikat Diperoleh (Bentuk message) -->
                <div
                    class="absolute bottom-8 right-2 sm:bottom-10 sm:right-3 lg:bottom-14 lg:right-2 z-20 flex items-center gap-2 rounded-xl border border-white/80 bg-[#13416B] px-2.5 py-2 text-white shadow-xl transition-all duration-300 hover:scale-105 md:gap-2.5 md:px-3 md:py-2.5 lg:gap-3.5 lg:px-4 lg:py-3"
                    style="border-radius: 18px 18px 18px 3px;">
                    <span
                        class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-400 text-[#13416B] shrink-0 md:h-8 md:w-8 lg:h-10 lg:w-10">
                        <i class="fas fa-award text-sm lg:text-base"></i>
                    </span>
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wider text-white/60 lg:text-[10px] mb-0.5">Kursus selesai</p>
                        <p class="text-[10px] font-bold text-white lg:text-sm mb-0">Sertifikat diperoleh</p>
                    </div>
                </div>

                <div class="relative z-10 w-[106%] max-w-[470px] lg:w-[114%] lg:max-w-[565px]">
                    <div class="relative">
                        <img src="{{ asset('images/LMS.webp') }}"
                            alt="Aparatur sedang belajar menggunakan laptop"
                            class="relative z-10 w-full object-contain drop-shadow-[0_14px_20px_rgba(15,23,42,0.14)]"
                            style="-webkit-mask-image: linear-gradient(to bottom, black 82%, transparent 100%); mask-image: linear-gradient(to bottom, black 82%, transparent 100%);">
                        <div
                            class="pointer-events-none absolute inset-x-[-6%] -bottom-2 z-10 h-16 bg-gradient-to-t from-slate-50 via-slate-50/70 to-transparent blur-md">
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
