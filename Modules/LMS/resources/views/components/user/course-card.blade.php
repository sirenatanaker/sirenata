@props([
    'course',
])

@php
    $pct = min(100, max(0, (int) ($course->progress ?? 0)));
    $isDone = ($course->status ?? '') === 'completed' || $pct >= 100;
    $curPhase = $course->bimtek_event?->current_timeline_phase ?? null;
    $phaseKey = $curPhase['phase'] ?? null;
    $isEventEnded = $phaseKey === 'completed';

    // 4 jenis kartu Kursus Saya:
    // 1. finished   : periode berakhir / selesai (termasuk yang sudah mendapat sertifikat)
    // 2. waiting    : menunggu pelaksanaan (masih dalam periode pendaftaran)
    // 3. evaluation : masa evaluasi akhir
    // 4. ongoing    : sedang berlangsung (periode pelaksanaan)
    if ($isDone || $isEventEnded) {
        $cardType = 'finished';
    } elseif (!empty($course->is_waiting_for_start) || !empty($course->is_registration_phase) || in_array($phaseKey, ['registration', 'registration_closed'], true)) {
        $cardType = 'waiting';
    } elseif ($phaseKey === 'assessment') {
        $cardType = 'evaluation';
    } else {
        $cardType = 'ongoing';
    }

    $execStart = $course->bimtek_event?->start_date;
    $execEnd = $course->bimtek_event?->end_date ?? $execStart;
    $evalEnd = $course->bimtek_event?->assessment_end_at ?? $execEnd?->copy()->addDays(3);
    $startDateLabel = $execStart ? $execStart->translatedFormat('d M Y') : null;
    $execEndLabel = $execEnd ? $execEnd->translatedFormat('d M Y') : null;
    $evalEndLabel = $evalEnd ? $evalEnd->translatedFormat('d M Y') : null;

    // Baris atas: "Gelombang [nomor]   [tahun]" & judul utama: Nama Event
    $waveSubtitle = $course->bimtek_event?->formatted_wave_subtitle;
    $waveNumberLabel = $course->bimtek_event?->wave_number_label;
    $waveYearLabel = $course->bimtek_event?->wave_year_label;
    $eventTitle = $course->bimtek_event?->display_event_name
        ?? ($course->course_name ?? $course->name);
@endphp

<a href="{{ route('user.course.my-course.detail', $course->slug) }}"
    class="group flex flex-col h-full bg-transparent sm:bg-white sm:dark:bg-slate-800/90 rounded-none sm:rounded-[10px] border-0 sm:border border-slate-200 dark:border-slate-700/80 shadow-none sm:shadow-sm hover:shadow-lg hover:border-[#13416B]/30 dark:hover:border-slate-500 hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">

    {{-- Thumbnail + Badge Status (Kanan Atas) + Tipografi Gelombang & Tahun --}}
    <div class="relative w-full aspect-video sm:max-h-[192px] overflow-hidden bg-slate-100 dark:bg-slate-900/50 rounded-[10px] sm:rounded-b-none sm:rounded-t-[10px]">
        <x-lms::user.course-thumbnail
            :thumbnail-url="$course->thumbnail_url ?? null"
            :event-title="$eventTitle"
            :wave-number-label="$waveNumberLabel"
            :wave-year-label="$waveYearLabel"
            :wave-subtitle="$waveSubtitle"
            :wave-number="$course->bimtek_event?->wave_number" />

        {{-- Badge Status Event di Pojok Kanan Atas (Semantik Standar SIRENATA) --}}
        @if ($cardType === 'finished')
            <span class="absolute top-0 right-0 z-10 px-2 sm:px-3 py-0.5 sm:py-1 text-[8px] sm:text-[10px] font-bold uppercase tracking-wide sm:tracking-wider text-white bg-emerald-600 shadow-xs flex items-center gap-0.5 sm:gap-1 rounded-none rounded-bl-[10px] rounded-tr-[10px]">
                <i class="fas fa-check-circle text-[7px] sm:text-[9px]"></i>
                <span>Selesai</span>
            </span>
        @elseif ($cardType === 'waiting')
            <span class="absolute top-0 right-0 z-10 px-2 sm:px-3 py-0.5 sm:py-1 text-[8px] sm:text-[10px] font-bold uppercase tracking-wide sm:tracking-wider text-white bg-amber-500 shadow-xs flex items-center gap-0.5 sm:gap-1 rounded-none rounded-bl-[10px] rounded-tr-[10px]">
                <i class="far fa-clock text-[7px] sm:text-[9px]"></i>
                <span>Menunggu Pelaksanaan</span>
            </span>
        @elseif ($cardType === 'evaluation')
            <span class="absolute top-0 right-0 z-10 px-2 sm:px-3 py-0.5 sm:py-1 text-[8px] sm:text-[10px] font-bold uppercase tracking-wide sm:tracking-wider text-white bg-[#0B5CFF] shadow-xs flex items-center gap-0.5 sm:gap-1 rounded-none rounded-bl-[10px] rounded-tr-[10px]">
                <i class="far fa-clock text-[7px] sm:text-[9px]"></i>
                <span>Sedang Berlangsung</span>
            </span>
        @else
            <span class="absolute top-0 right-0 z-10 px-2 sm:px-3 py-0.5 sm:py-1 text-[8px] sm:text-[10px] font-bold uppercase tracking-wide sm:tracking-wider text-white bg-[#0B5CFF] shadow-xs flex items-center gap-0.5 sm:gap-1 rounded-none rounded-bl-[10px] rounded-tr-[10px]">
                <i class="far fa-clock text-[7px] sm:text-[9px]"></i>
                <span>Sedang Berlangsung</span>
            </span>
        @endif
    </div>

    {{-- Konten Text Ringkas & Lega --}}
    <div class="px-0 pt-3.5 pb-0 sm:p-5 flex flex-col flex-1">
        {{-- Judul Utama (Nama Kegiatan, maksimal 3 baris) --}}
        <h3 class="text-xs sm:text-sm lg:text-base font-bold text-slate-800 dark:text-white leading-snug group-hover:text-[#13416B] dark:group-hover:text-slate-200 transition-colors line-clamp-3 min-h-[3.125rem] sm:min-h-[3.625rem] lg:min-h-[4.125rem]"
            :class="{ 'md:w-[90%]': !sidebarOpen }"
            title="{{ $eventTitle }}">
            {{ $eventTitle }}
        </h3>

        {{-- Info Jadwal Kontekstual --}}
        <div class="mt-3 sm:mt-3.5 text-[11px] sm:text-xs lg:text-sm font-normal text-slate-500 dark:text-slate-400">
            @if ($cardType === 'finished')
                <p class="text-slate-500 truncate">
                    {{ $execEndLabel ? 'Berakhir ' . $execEndLabel : 'Periode telah berakhir' }}
                </p>
            @elseif ($cardType === 'waiting')
                <p class="text-slate-600 dark:text-slate-300 truncate">
                    {{ $startDateLabel ? 'Dimulai ' . $startDateLabel : 'Menunggu jadwal' }}
                </p>
            @elseif ($cardType === 'evaluation')
                <p class="text-slate-600 dark:text-slate-300 truncate">
                    {{ $evalEndLabel ? 'Evaluasi s/d ' . $evalEndLabel : 'Masa evaluasi' }}
                </p>
            @else
                <p class="text-slate-600 dark:text-slate-300 truncate">
                    {{ $execEndLabel ? 'Pelaksanaan s/d ' . $execEndLabel : 'Sedang berlangsung' }}
                </p>
            @endif
        </div>

        {{-- Info Progres Kursus --}}
        <div class="mt-2.5 sm:mt-3">
            <div class="flex items-center justify-between gap-2 text-[11px] sm:text-xs mb-1">
                <span class="text-slate-500 dark:text-slate-400">Progres</span>
                <span class="font-semibold tabular-nums {{ $pct >= 100 ? 'text-emerald-600' : 'text-slate-700 dark:text-slate-200' }}">
                    {{ $pct }}%
                </span>
            </div>
            <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-700/80 rounded-full overflow-hidden">
                <div class="h-full rounded-full transition-all duration-500 {{ $pct >= 100 ? 'bg-emerald-500' : 'bg-[#0B5CFF]' }}"
                     style="width: {{ $pct }}%"></div>
            </div>
        </div>

        {{-- Footer Tombol Aksi --}}
        <div class="mt-auto pt-4 sm:pt-5">
            @if ($cardType === 'finished')
                <div class="w-full inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 text-xs sm:text-sm lg:text-[15px] font-bold text-center rounded-md transition-colors bg-emerald-600 text-white border border-emerald-600 shadow-2xs group-hover:bg-emerald-700 group-hover:border-emerald-700">
                    <i class="far fa-folder-open text-[10px] sm:text-xs"></i>
                    <span>Lihat Materi</span>
                </div>
            @elseif ($cardType === 'waiting')
                <div class="w-full inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 text-xs sm:text-sm lg:text-[15px] font-bold text-center rounded-md transition-colors bg-[#0B5CFF] text-white border border-[#0B5CFF] shadow-2xs group-hover:bg-[#094EE0] group-hover:border-[#094EE0]">
                    <span>Buka Pelatihan</span>
                </div>
            @elseif ($cardType === 'evaluation')
                <div class="w-full inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 text-xs sm:text-sm lg:text-[15px] font-bold text-center rounded-md transition-colors bg-[#0B5CFF] text-white border border-[#0B5CFF] shadow-2xs group-hover:bg-[#094EE0] group-hover:border-[#094EE0]">
                    <i class="fas fa-play text-[10px] sm:text-xs"></i>
                    <span>Lanjutkan Evaluasi</span>
                </div>
            @elseif ($pct <= 0)
                <div class="w-full inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 text-xs sm:text-sm lg:text-[15px] font-bold text-center rounded-md transition-colors bg-[#0B5CFF] text-white border border-[#0B5CFF] shadow-2xs group-hover:bg-[#094EE0] group-hover:border-[#094EE0]">
                    <i class="fas fa-play text-[10px] sm:text-xs"></i>
                    <span>Mulai Belajar</span>
                </div>
            @else
                <div class="w-full inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 text-xs sm:text-sm lg:text-[15px] font-bold text-center rounded-md transition-colors bg-[#0B5CFF] text-white border border-[#0B5CFF] shadow-2xs group-hover:bg-[#094EE0] group-hover:border-[#094EE0]">
                    <i class="fas fa-play text-[10px] sm:text-xs"></i>
                    <span>Lanjutkan Belajar</span>
                </div>
            @endif
        </div>
    </div>
</a>
