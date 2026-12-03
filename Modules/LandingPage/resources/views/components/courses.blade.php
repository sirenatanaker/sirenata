@props([
    'courses' => collect(),
    'events' => collect(),
])

@php
    $eventList = collect($events)->values();
    $catalogUrl = auth()->check() && auth()->user()->hasRole('user')
        ? route('user.catalog.index')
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
                            <div
                                class="flex flex-row items-stretch gap-3 sm:gap-4 p-4 sm:p-5 rounded-xl bg-white border border-slate-200 hover:border-[#13416B]/35 hover:shadow-md transition-all duration-200 relative group">

                                    {{-- Kolom Kiri Kartu: Blok Tanggal ala Agenda Kota Semarang --}}
                                    <div class="flex flex-col items-center justify-start pt-0.5 w-[72px] sm:w-[92px] shrink-0 text-center overflow-hidden">
                                        <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-widest text-slate-400 mb-1">
                                            {{ $ev->month_label }}
                                        </span>
                                        <span class="text-2xl sm:text-3xl font-light text-slate-800 leading-none tracking-tighter whitespace-nowrap group-hover:text-[#13416B] transition-colors">
                                            {{ $ev->date_block }}
                                        </span>
                                        @if ($ev->agenda_count > 0)
                                            <span class="mt-2 inline-flex items-center px-2 py-0.5 rounded bg-slate-100 text-[10px] font-semibold text-slate-500 whitespace-nowrap">
                                                {{ $ev->agenda_count }} Agenda
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Garis Pemisah Vertikal --}}
                                    <div class="w-px bg-slate-100 self-stretch my-0.5 hidden sm:block"></div>

                                    {{-- Kolom Kanan Kartu: Detail Gelombang Pelatihan --}}
                                    <div class="flex flex-col flex-1 min-w-0">
                                        {{-- Status + Nama Gelombang --}}
                                        <div class="flex flex-wrap items-center gap-2 mb-2">
                                            @if ($ev->is_open)
                                                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wide bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                    {{ $ev->status_label }}
                                                </span>
                                            @elseif (!empty($ev->is_quota_full) && $ev->status === 'open_registration')
                                                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wide bg-rose-50 text-rose-700 border border-rose-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                    {{ $ev->status_label }}
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wide bg-blue-50 text-blue-700 border border-blue-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                                    {{ $ev->status_label }}
                                                </span>
                                            @endif
                                            <span class="text-[11px] font-semibold text-[#547996] truncate" title="{{ $ev->wave_subtitle }}">
                                                {{ $ev->wave_subtitle }}
                                            </span>
                                        </div>

                                        {{-- Judul Event Pelatihan (Nama Event Bebas, maks 3 baris) --}}
                                        <h4 class="font-bold text-[13px] sm:text-sm text-slate-900 leading-snug mb-2.5 group-hover:text-[#13416B] transition-colors line-clamp-3"
                                            title="{{ $ev->event_name ?? $ev->course_name }}">
                                            {{ $ev->event_name ?? $ev->course_name }}
                                        </h4>

                                        {{-- Metadata Jadwal & Media (Tanpa Sisa Kuota) --}}
                                        <div class="flex flex-col gap-1.5 text-xs text-slate-500 font-medium">
                                            <div class="flex items-center gap-2">
                                                <i class="far fa-calendar-check w-3.5 text-center text-slate-400 shrink-0"></i>
                                                <span class="truncate">Pendaftaran: <strong class="font-semibold text-slate-700">{{ $ev->registration_range }}</strong></span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <i class="far fa-clock w-3.5 text-center text-slate-400 shrink-0"></i>
                                                <span class="truncate">Pelaksanaan: <strong class="font-semibold text-slate-700">{{ $ev->execution_range }}</strong></span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <i class="fas fa-video w-3.5 text-center text-slate-400 shrink-0 text-[11px]"></i>
                                                <span>{{ $ev->execution_label }}</span>
                                            </div>
                                        </div>

                                        {{-- Footer Kartu: Audiens & Aksi --}}
                                        <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2">
                                            <span class="text-[11px] font-medium text-slate-400 truncate">
                                                {{ $ev->audience_label }}
                                            </span>
                                            <a href="{{ $catalogUrl }}"
                                                class="inline-flex items-center gap-1 text-xs font-bold text-[#13416B] hover:text-blue-700 transition-colors shrink-0">
                                                <span>{{ $ev->is_open ? 'Daftar di Katalog' : 'Lihat di Katalog' }}</span>
                                                <i class="fas fa-arrow-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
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

        <!-- Kanan: Ilustrasi LMS (Layout Tetap Sama Seperti Sebelumnya) -->
        <div class="order-1 min-w-0 sm:order-2 sm:sticky sm:top-24 sm:pt-4 md:pt-6 lg:pt-8">
            <div class="mb-4 max-w-xl text-left reveal-right sm:mb-5 lg:mb-0">
                <div class="mb-3 flex items-center gap-3">
                    <span class="font-kalam text-lg font-bold text-[#13416B]">
                        LMS Berbasis Event
                    </span>
                    <div class="h-[2px] w-16 bg-[#13416B]/30"></div>
                </div>

                <h2 class="section-title text-slate-900">
                    Tingkatkan Kapasitas <span class="text-[#13416B]">Aparatur Daerah</span>
                </h2>
                <p class="mt-3 max-w-xl text-sm leading-relaxed text-slate-600 md:mt-4 lg:text-lg">
                    Ikuti bimbingan teknis daring berbasis gelombang yang terjadwal—lengkap dengan materi mandiri,
                    sesi tatap muka Zoom, evaluasi, dan e-Sertifikat resmi.
                </p>
            </div>

            <div class="relative hidden h-[320px] items-center justify-center sm:flex sm:h-[380px] lg:h-[520px] reveal-right">
                <div class="absolute left-1/2 top-1/2 h-[190px] w-[190px] -translate-x-1/2 -translate-y-[52%] bg-gradient-to-tr from-amber-400 via-amber-300 to-amber-200 opacity-65 lg:h-[340px] lg:w-[340px]"
                    style="border-radius: 42% 58% 63% 37% / 48% 40% 60% 52%;">
                </div>

                <div
                    class="absolute left-1/2 top-1/2 h-[220px] w-[220px] -translate-x-1/2 -translate-y-1/2 rounded-full border border-[#13416B]/15 border-dashed animate-[spin_45s_linear_infinite] lg:h-[390px] lg:w-[390px]">
                </div>

                <svg class="absolute inset-0 h-full w-full opacity-50" viewBox="0 0 560 620" fill="none"
                    aria-hidden="true">
                    <path d="M72 430C128 205 267 111 469 188" stroke="#13416B" stroke-width="1.5"
                        stroke-dasharray="5 8" />
                    <circle cx="72" cy="430" r="5" fill="#F59E0B" />
                    <circle cx="469" cy="188" r="5" fill="#13416B" />
                </svg>

                <div
                    class="absolute bottom-2 left-3 z-20 w-32 rounded-lg border border-white/80 bg-white/95 p-2.5 shadow-xl transition-all duration-300 hover:scale-105 md:w-32 md:p-2.5 lg:bottom-8 lg:left-6 lg:w-44 lg:rounded-2xl lg:p-4">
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
                    class="absolute bottom-18 right-2 sm:bottom-24 sm:right-3 lg:bottom-30 lg:right-4 z-20 flex items-center gap-2 rounded-xl border border-white/80 bg-[#13416B] px-2.5 py-2 text-white shadow-xl transition-all duration-300 hover:scale-105 md:gap-2.5 md:px-3 md:py-2.5 lg:gap-3.5 lg:px-4 lg:py-3"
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

                <div class="relative z-10 w-full max-w-[430px] lg:max-w-[485px] drop-shadow-2xl">
                    <div class="relative">
                        <img src="{{ asset('images/LMS.webp') }}"
                            alt="Aparatur sedang belajar menggunakan laptop"
                            class="relative z-10 w-full object-contain"
                            style="-webkit-mask-image: linear-gradient(to bottom, black 86%, transparent 100%); mask-image: linear-gradient(to bottom, black 86%, transparent 100%);">
                        <div
                            class="pointer-events-none absolute inset-x-[-8%] bottom-0 h-16 bg-gradient-to-t from-slate-50/90 via-slate-50/45 to-transparent blur-md">
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
