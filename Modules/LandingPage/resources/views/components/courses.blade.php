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
    class="py-14 sm:py-18 lg:py-24 px-4 sm:px-6 lg:px-8 bg-[#0E2C49] border-t border-white/10 relative overflow-hidden">
    <div
        class="mx-auto grid max-w-7xl grid-cols-1 items-stretch gap-8 md:grid-cols-[minmax(0,1.08fr)_minmax(0,0.92fr)] md:gap-8 lg:grid-cols-[minmax(0,1.15fr)_minmax(360px,0.85fr)] lg:gap-16">

        {{-- Kiri: Daftar Agenda Gelombang Pelatihan --}}
        <div class="order-2 min-w-0 md:order-1 reveal-left"
            x-data="{
                atBottom: false,
                checkScroll(el) {
                    this.atBottom = (el.scrollTop + el.clientHeight) >= (el.scrollHeight - 24);
                }
            }">
            @if ($eventList->isNotEmpty())
                <div class="relative h-[460px] md:h-[500px] lg:h-[560px]">
                    <div @scroll.passive="checkScroll($el)"
                        class="absolute inset-0 pr-2 pb-12 flex flex-col gap-3 lg:gap-3.5 overflow-y-auto custom-scrollbar scroll-smooth overscroll-contain">
                        @foreach ($eventList as $ev)
                            <a href="{{ $catalogUrl }}"
                                class="flex flex-row items-stretch gap-3.5 md:gap-4 lg:gap-5 p-3.5 md:p-4 lg:p-5 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 transition-colors duration-200 relative group">

                                {{-- Kolom Kiri Kartu: Blok Tanggal --}}
                                <div class="flex flex-col items-center justify-center w-[62px] md:w-[70px] lg:w-[86px] shrink-0 text-center overflow-hidden">
                                    <span class="text-[10px] lg:text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">
                                        {{ $ev->month_label }}
                                    </span>
                                    <span class="text-xl md:text-2xl lg:text-[28px] font-bold tabular-nums text-slate-900 leading-none whitespace-nowrap">
                                        {{ $ev->date_block }}
                                    </span>
                                </div>

                                {{-- Garis Pemisah Vertikal --}}
                                <div class="w-px bg-slate-200/70 self-stretch my-1 hidden sm:block"></div>

                                {{-- Kolom Kanan Kartu: Detail Gelombang Pelatihan --}}
                                <div class="flex flex-col flex-1 min-w-0">
                                    {{-- Badge Status (Font Kalam Solid) --}}
                                    <div class="flex items-center gap-2 mb-1.5">
                                        @if ($ev->is_open)
                                            <span class="font-kalam inline-flex items-center text-[11px] lg:text-[13px] font-bold px-2 lg:px-2.5 py-0.5 rounded-md bg-[#0B5CFF] text-white shrink-0">
                                                {{ $ev->status_label }}
                                            </span>
                                        @elseif (!empty($ev->is_quota_full) && $ev->status === 'open_registration')
                                            <span class="font-kalam inline-flex items-center text-[11px] lg:text-[13px] font-bold px-2 lg:px-2.5 py-0.5 rounded-md bg-rose-600 text-white shrink-0">
                                                {{ $ev->status_label }}
                                            </span>
                                        @else
                                            <span class="font-kalam inline-flex items-center text-[11px] lg:text-[13px] font-bold px-2 lg:px-2.5 py-0.5 rounded-md bg-amber-500 text-white shrink-0">
                                                {{ $ev->status_label }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Judul Event Pelatihan --}}
                                    <h3 class="font-bold text-sm md:text-[15px] lg:text-base text-slate-900 leading-snug mb-1.5 lg:mb-2 group-hover:text-[#13416B] transition-colors line-clamp-2"
                                        title="{{ $ev->event_name ?? $ev->course_name }}">
                                        {{ $ev->event_name ?? $ev->course_name }}
                                    </h3>

                                    {{-- Metadata Jadwal --}}
                                    <div class="flex flex-col gap-1 text-xs lg:text-[13px] text-slate-600">
                                        <div class="flex items-center gap-2">
                                            <i class="far fa-calendar-check w-3.5 text-center text-slate-400 shrink-0" aria-hidden="true"></i>
                                            <span class="truncate">Pendaftaran {{ $ev->registration_range }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <i class="far fa-clock w-3.5 text-center text-slate-400 shrink-0" aria-hidden="true"></i>
                                            <span class="truncate">Pelaksanaan {{ $ev->execution_range }}</span>
                                        </div>
                                    </div>

                                    {{-- Footer Kartu: Audiens & Penanda Aksi Halus --}}
                                    <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2">
                                        <span class="text-xs font-medium text-slate-500 truncate">
                                            {{ $ev->audience_label }}
                                        </span>
                                        <i class="fas fa-chevron-right text-[10px] text-slate-400 group-hover:text-[#13416B] transition-colors shrink-0" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    {{-- Fade Multi-Stop Sangat Halus di Tepi Bawah Menyatu ke #0E2C49 --}}
                    <div x-show="!atBottom" x-transition.opacity
                        class="absolute bottom-0 left-0 right-2 h-20 pointer-events-none z-10"
                        style="background: linear-gradient(to bottom, rgba(14, 44, 73, 0) 0%, rgba(14, 44, 73, 0.18) 35%, rgba(14, 44, 73, 0.68) 72%, #0E2C49 100%);">
                    </div>
                </div>
            @else
                {{-- Empty state: jadwal gelombang belum tersedia --}}
                <div class="flex h-full min-h-[320px] flex-col items-center justify-center rounded-xl border border-dashed border-white/20 bg-white/5 p-8 text-center lg:min-h-[460px]">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/10 text-amber-400 mb-4">
                        <i class="far fa-calendar-alt text-xl" aria-hidden="true"></i>
                    </div>
                    <h3 class="font-bold text-white lg:text-lg mb-1.5">Agenda gelombang pelatihan segera dibuka</h3>
                    <p class="text-sm text-slate-300 max-w-sm leading-relaxed">Tim kami sedang menyiapkan jadwal gelombang bimbingan teknis terbaru. Silakan pantau kembali secara berkala.</p>
                </div>
            @endif
        </div>

        {{-- Kanan: Cerita Alur Blended Learning yang Mengalir --}}
        <div class="order-1 min-w-0 md:order-2 flex flex-col justify-center gap-6 lg:gap-8 lg:pl-2">
            {{-- Judul & Konsep Blended Learning --}}
            <div class="max-w-xl text-left reveal-right space-y-3">
                <h2 class="font-['Oswald',sans-serif] text-2xl sm:text-3xl md:text-[32px] lg:text-[46px] font-semibold text-white leading-[1.18]">
                    Tingkatkan Kapasitas Aparatur Daerah
                </h2>
                <p class="text-sm md:text-[15px] lg:text-[17px] leading-relaxed text-slate-200">
                    Pembelajaran SIRENATA menggunakan pendekatan <strong class="font-semibold text-white">blended learning</strong> yang memadukan fleksibilitas belajar mandiri secara daring dengan pendampingan langsung bersama narasumber.
                </p>
            </div>

            {{-- Alur Perjalanan Belajar (Tipografi Editorial Murni, Tanpa Ikon, Tanpa Titik, Tanpa Card) --}}
            <div>
                <ol class="border-t border-white/15 divide-y divide-white/15 reveal-stagger">
                    <li class="py-3.5 lg:py-4 space-y-1">
                        <h3 class="text-sm md:text-[15px] lg:text-base font-bold text-white">Pelajari Konsep Secara Mandiri</h3>
                        <p class="text-xs md:text-[13px] lg:text-sm text-slate-300 leading-relaxed">
                            Akses bahan bacaan, video panduan, dan bahan tayang sesuai ritme belajar Anda untuk memahami materi pelatihan.
                        </p>
                    </li>

                    <li class="py-3.5 lg:py-4 space-y-1">
                        <h3 class="text-sm md:text-[15px] lg:text-base font-bold text-white">Diskusi Interaktif Bersama Narasumber</h3>
                        <p class="text-xs md:text-[13px] lg:text-sm text-slate-300 leading-relaxed">
                            Perdalam pemahaman dan diskusikan pertanyaan secara langsung melalui sesi tatap muka daring (Zoom) yang terjadwal.
                        </p>
                    </li>

                    <li class="py-3.5 lg:py-4 space-y-1">
                        <h3 class="text-sm md:text-[15px] lg:text-base font-bold text-white">Ukur Pemahaman &amp; Raih Sertifikat</h3>
                        <p class="text-xs md:text-[13px] lg:text-sm text-slate-300 leading-relaxed">
                            Selesaikan evaluasi akhir sebagai bukti penguasaan materi sekaligus memperoleh sertifikat kelulusan.
                        </p>
                    </li>
                </ol>
            </div>
        </div>

    </div>
</section>
