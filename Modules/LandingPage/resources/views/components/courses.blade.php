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

        <!-- Kiri: Daftar Agenda Gelombang Pelatihan -->
        <div class="order-2 min-w-0 sm:order-1 reveal-left"
            x-data="{
                atBottom: false,
                checkScroll(el) {
                    this.atBottom = (el.scrollTop + el.clientHeight) >= (el.scrollHeight - 24);
                }
            }">
            @if ($eventList->isNotEmpty())
                <div class="relative h-[520px] sm:h-[540px] lg:h-[560px]">
                    <div @scroll.passive="checkScroll($el)"
                        class="absolute inset-0 pr-2 pb-12 flex flex-col gap-3.5 overflow-y-auto custom-scrollbar scroll-smooth overscroll-contain">
                        @foreach ($eventList as $ev)
                            <a href="{{ $catalogUrl }}"
                                class="flex flex-row items-stretch gap-4 sm:gap-5 p-4 sm:p-5 rounded-xl bg-white border border-slate-200 hover:border-[#13416B]/45 hover:bg-slate-50/40 shadow-2xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/35 transition-colors duration-200 relative group">

                                {{-- Kolom Kiri Kartu: Blok Tanggal --}}
                                <div class="flex flex-col items-center justify-center w-[74px] sm:w-[94px] shrink-0 text-center overflow-hidden">
                                    <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">
                                        {{ $ev->month_label }}
                                    </span>
                                    <span class="text-2xl sm:text-3xl font-bold tabular-nums text-slate-900 leading-none whitespace-nowrap group-hover:text-[#13416B] transition-colors">
                                        {{ $ev->date_block }}
                                    </span>
                                </div>

                                {{-- Garis Pemisah Vertikal --}}
                                <div class="w-px bg-slate-200/80 self-stretch my-1 hidden sm:block"></div>

                                {{-- Kolom Kanan Kartu: Detail Gelombang Pelatihan --}}
                                <div class="flex flex-col flex-1 min-w-0">
                                    {{-- Badge Status --}}
                                    <div class="flex items-center gap-2 mb-2">
                                        @if ($ev->is_open)
                                            <span class="font-['Plus_Jakarta_Sans',sans-serif] inline-flex items-center text-xs font-semibold px-2.5 py-0.5 rounded-md bg-[#0B5CFF] text-white shrink-0">
                                                {{ $ev->status_label }}
                                            </span>
                                        @elseif (!empty($ev->is_quota_full) && $ev->status === 'open_registration')
                                            <span class="font-['Plus_Jakarta_Sans',sans-serif] inline-flex items-center text-xs font-semibold px-2.5 py-0.5 rounded-md bg-rose-600 text-white shrink-0">
                                                {{ $ev->status_label }}
                                            </span>
                                        @else
                                            <span class="font-['Plus_Jakarta_Sans',sans-serif] inline-flex items-center text-xs font-semibold px-2.5 py-0.5 rounded-md bg-amber-500 text-white shrink-0">
                                                {{ $ev->status_label }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Judul Event Pelatihan --}}
                                    <h4 class="font-bold text-[15px] sm:text-base lg:text-lg text-slate-900 leading-snug mb-2.5 group-hover:text-[#13416B] transition-colors line-clamp-2"
                                        title="{{ $ev->event_name ?? $ev->course_name }}">
                                        {{ $ev->event_name ?? $ev->course_name }}
                                    </h4>

                                    {{-- Metadata Jadwal --}}
                                    <div class="flex flex-col gap-1.5 text-[13px] sm:text-sm text-slate-600">
                                        <div class="flex items-center gap-2">
                                            <i class="far fa-calendar-check w-4 text-center text-slate-400 shrink-0" aria-hidden="true"></i>
                                            <span class="truncate">Pendaftaran {{ $ev->registration_range }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <i class="far fa-clock w-4 text-center text-slate-400 shrink-0" aria-hidden="true"></i>
                                            <span class="truncate">Pelaksanaan {{ $ev->execution_range }}</span>
                                        </div>
                                    </div>

                                    {{-- Footer Kartu: Audiens --}}
                                    <div class="mt-3.5 pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2">
                                        <span class="text-xs sm:text-[13px] font-medium text-slate-600 truncate">
                                            {{ $ev->audience_label }}
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    {{-- Fade Halus di Tepi Bawah (Tanpa Badge Scroll) --}}
                    <div x-show="!atBottom" x-transition.opacity
                        class="absolute bottom-0 left-0 right-2 h-10 bg-gradient-to-t from-slate-50/95 via-slate-50/45 to-transparent pointer-events-none z-10">
                    </div>
                </div>
            @else
                <!-- Empty state: jadwal gelombang belum tersedia -->
                <div class="flex h-full min-h-[320px] flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center lg:min-h-[460px]">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-[#13416B] mb-4">
                        <i class="far fa-calendar-alt text-xl" aria-hidden="true"></i>
                    </div>
                    <h3 class="font-bold text-slate-900 lg:text-lg mb-1.5">Agenda gelombang pelatihan segera dibuka</h3>
                    <p class="text-sm text-slate-600 max-w-sm leading-relaxed">Tim kami sedang menyiapkan jadwal gelombang bimbingan teknis terbaru. Silakan pantau kembali secara berkala.</p>
                </div>
            @endif
        </div>

        <!-- Kanan: Narasi Editorial Terbuka & Alur Pembelajaran -->
        <div class="order-1 min-w-0 sm:order-2 flex flex-col justify-center gap-8 lg:pl-2">
            {{-- Judul & Deskripsi --}}
            <div class="max-w-xl text-left reveal-right space-y-3">
                <h2 class="font-['Oswald',sans-serif] text-3xl sm:text-4xl lg:text-[46px] font-semibold text-slate-900 leading-[1.18]">
                    Tingkatkan Kapasitas <span class="text-[#13416B]">Aparatur Daerah</span>
                </h2>
                <p class="text-base sm:text-[17px] leading-relaxed text-slate-600">
                    Ikuti pembelajaran daring terjadwal yang dilengkapi materi mandiri, sesi tatap muka Zoom, evaluasi kompetensi, dan sertifikat.
                </p>
            </div>

            {{-- Daftar Tahapan Terbuka (Hanya Garis Tipis, Tanpa Card) --}}
            <div class="reveal-right">
                <ol class="border-t border-b border-slate-200 divide-y divide-slate-200">
                    <li class="py-4 flex items-baseline gap-4">
                        <span class="text-xs font-bold tabular-nums text-[#0B5CFF] shrink-0">01</span>
                        <div class="min-w-0 space-y-0.5">
                            <h3 class="text-[15px] font-bold text-slate-900">Materi Mandiri</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">Modul dan bahan tayang terstruktur yang dapat diakses sesuai jadwal gelombang.</p>
                        </div>
                    </li>
                    <li class="py-4 flex items-baseline gap-4">
                        <span class="text-xs font-bold tabular-nums text-[#0B5CFF] shrink-0">02</span>
                        <div class="min-w-0 space-y-0.5">
                            <h3 class="text-[15px] font-bold text-slate-900">Sesi Tatap Muka Zoom</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">Diskusi dan pendampingan langsung bersama narasumber dari pusat.</p>
                        </div>
                    </li>
                    <li class="py-4 flex items-baseline gap-4">
                        <span class="text-xs font-bold tabular-nums text-[#0B5CFF] shrink-0">03</span>
                        <div class="min-w-0 space-y-0.5">
                            <h3 class="text-[15px] font-bold text-slate-900">Evaluasi &amp; Sertifikat</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">Sertifikat kelulusan diterbitkan setelah peserta menyelesaikan evaluasi akhir.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </div>

    </div>
</section>
