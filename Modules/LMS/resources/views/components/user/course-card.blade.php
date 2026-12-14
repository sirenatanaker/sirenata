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

    // Baris atas: "Gelombang [nomor]   [tahun]" & judul utama: Nama Event
    $waveSubtitle = $course->bimtek_event?->formatted_wave_subtitle;
    $waveNumberLabel = $course->bimtek_event?->wave_number_label;
    $waveYearLabel = $course->bimtek_event?->wave_year_label;
    $eventTitle = $course->bimtek_event?->display_event_name
        ?? ($course->course_name ?? $course->name);
@endphp

<a href="{{ route('user.course.my-course.detail', $course->slug) }}"
    class="group flex flex-col h-full bg-transparent sm:bg-white sm:dark:bg-slate-800/90 rounded-none sm:rounded-xl border-0 sm:border sm:border-slate-200/85 dark:border-slate-700/80 shadow-none sm:shadow-[0_2px_10px_-3px_rgba(15,23,42,0.06)] hover:sm:shadow-[0_14px_30px_-8px_rgba(19,65,107,0.15)] hover:sm:border-[#0B5CFF]/35 dark:hover:border-slate-500 sm:hover:-translate-y-1 transition-all duration-300 ease-out overflow-hidden">

    {{-- Thumbnail + Badge Status (Kanan Atas) + Tipografi Gelombang & Tahun --}}
    <div class="relative w-full aspect-video sm:max-h-[192px] overflow-hidden bg-slate-100 dark:bg-slate-900/50 rounded-xl sm:rounded-b-none sm:rounded-t-xl">
        <x-lms::user.course-thumbnail
            :thumbnail-url="$course->thumbnail_url ?? null"
            :event-title="$eventTitle"
            :wave-number-label="$waveNumberLabel"
            :wave-year-label="$waveYearLabel"
            :wave-subtitle="$waveSubtitle"
            :wave-number="$course->bimtek_event?->wave_number" />

        @if ($cardType === 'finished')
            <span class="absolute top-0 right-0 z-10 px-2.5 sm:px-3 py-1 text-[8px] sm:text-[10px] font-bold uppercase tracking-wide sm:tracking-wider text-white bg-emerald-600 shadow-xs flex items-center gap-0.5 sm:gap-1 rounded-none rounded-bl-xl rounded-tr-xl">
                <i class="fas fa-check-circle text-[7px] sm:text-[9px]" aria-hidden="true"></i>
                <span>Selesai</span>
            </span>
        @elseif ($cardType === 'waiting')
            <span class="absolute top-0 right-0 z-10 px-2.5 sm:px-3 py-1 text-[8px] sm:text-[10px] font-bold uppercase tracking-wide sm:tracking-wider text-white bg-amber-500 shadow-xs flex items-center gap-0.5 sm:gap-1 rounded-none rounded-bl-xl rounded-tr-xl">
                <i class="far fa-clock text-[7px] sm:text-[9px]" aria-hidden="true"></i>
                <span>Menunggu Pelaksanaan</span>
            </span>
        @elseif ($cardType === 'evaluation')
            <span class="absolute top-0 right-0 z-10 px-2.5 sm:px-3 py-1 text-[8px] sm:text-[10px] font-bold uppercase tracking-wide sm:tracking-wider text-white bg-[#0B5CFF] shadow-xs flex items-center gap-0.5 sm:gap-1 rounded-none rounded-bl-xl rounded-tr-xl">
                <i class="far fa-clock text-[7px] sm:text-[9px]" aria-hidden="true"></i>
                <span>Sedang Berlangsung</span>
            </span>
        @else
            <span class="absolute top-0 right-0 z-10 px-2.5 sm:px-3 py-1 text-[8px] sm:text-[10px] font-bold uppercase tracking-wide sm:tracking-wider text-white bg-[#0B5CFF] shadow-xs flex items-center gap-0.5 sm:gap-1 rounded-none rounded-bl-xl rounded-tr-xl">
                <i class="far fa-clock text-[7px] sm:text-[9px]" aria-hidden="true"></i>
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

        <div class="mt-3 sm:mt-3.5">
            <div class="flex items-center justify-between gap-2 text-[11px] sm:text-xs mb-1">
                <span class="text-slate-600 dark:text-slate-400">Progres</span>
                <span class="font-semibold tabular-nums {{ $pct >= 100 ? 'text-emerald-700' : 'text-slate-700 dark:text-slate-200' }}">
                    {{ $pct }}%
                </span>
            </div>
            <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-700/80 rounded-full overflow-hidden"
                 role="progressbar"
                 aria-valuenow="{{ $pct }}"
                 aria-valuemin="0"
                 aria-valuemax="100"
                 aria-label="Progres kursus {{ $pct }} persen">
                <div class="h-full rounded-full transition-all duration-500 {{ $pct >= 100 ? 'bg-emerald-600' : 'bg-[#0B5CFF]' }}"
                     style="width: {{ $pct }}%"></div>
            </div>
        </div>

        <div class="mt-auto pt-4 sm:pt-5">
            @if ($cardType === 'finished')
                <div class="w-full min-h-[44px] sm:min-h-[40px] inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 text-xs sm:text-sm lg:text-[15px] font-bold text-center rounded-lg transition-all duration-200 bg-emerald-600 text-white border border-emerald-600 shadow-2xs group-hover:bg-emerald-700 group-hover:border-emerald-700 group-hover:shadow-sm">
                    <i class="far fa-folder-open text-[10px] sm:text-xs" aria-hidden="true"></i>
                    <span>Lihat Materi</span>
                </div>
            @elseif ($cardType === 'waiting')
                <div class="w-full min-h-[44px] sm:min-h-[40px] inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 text-xs sm:text-sm lg:text-[15px] font-bold text-center rounded-lg transition-all duration-200 bg-[#0B5CFF] text-white border border-[#0B5CFF] shadow-2xs group-hover:bg-[#094EE0] group-hover:border-[#094EE0] group-hover:shadow-sm">
                    <span>Buka Pelatihan</span>
                </div>
            @elseif ($cardType === 'evaluation')
                <div class="w-full min-h-[44px] sm:min-h-[40px] inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 text-xs sm:text-sm lg:text-[15px] font-bold text-center rounded-lg transition-all duration-200 bg-[#0B5CFF] text-white border border-[#0B5CFF] shadow-2xs group-hover:bg-[#094EE0] group-hover:border-[#094EE0] group-hover:shadow-sm">
                    <i class="fas fa-play text-[10px] sm:text-xs" aria-hidden="true"></i>
                    <span>Lanjutkan Evaluasi</span>
                </div>
            @elseif ($pct <= 0)
                <div class="w-full min-h-[44px] sm:min-h-[40px] inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 text-xs sm:text-sm lg:text-[15px] font-bold text-center rounded-lg transition-all duration-200 bg-[#0B5CFF] text-white border border-[#0B5CFF] shadow-2xs group-hover:bg-[#094EE0] group-hover:border-[#094EE0] group-hover:shadow-sm">
                    <i class="fas fa-play text-[10px] sm:text-xs" aria-hidden="true"></i>
                    <span>Mulai Belajar</span>
                </div>
            @else
                <div class="w-full min-h-[44px] sm:min-h-[40px] inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 text-xs sm:text-sm lg:text-[15px] font-bold text-center rounded-lg transition-all duration-200 bg-[#0B5CFF] text-white border border-[#0B5CFF] shadow-2xs group-hover:bg-[#094EE0] group-hover:border-[#094EE0] group-hover:shadow-sm">
                    <i class="fas fa-play text-[10px] sm:text-xs" aria-hidden="true"></i>
                    <span>Lanjutkan Belajar</span>
                </div>
            @endif
        </div>
    </div>
</a>
