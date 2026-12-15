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
    class="group flex flex-col h-full bg-transparent sm:bg-white sm:dark:bg-slate-800/90 rounded-none sm:rounded-xl border-0 sm:border sm:border-slate-200 dark:border-slate-700/80 hover:sm:border-slate-300 dark:hover:border-slate-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] focus-visible:ring-offset-2 transition-colors duration-200 overflow-hidden">

    <div class="relative w-full aspect-video sm:max-h-[192px] overflow-hidden bg-slate-100 dark:bg-slate-900/50 rounded-xl sm:rounded-b-none sm:rounded-t-xl">
        <x-lms::user.course-thumbnail
            :thumbnail-url="$course->thumbnail_url ?? null"
            :event-title="$eventTitle"
            :wave-number-label="$waveNumberLabel"
            :wave-year-label="$waveYearLabel"
            :wave-subtitle="$waveSubtitle"
            :wave-number="$course->bimtek_event?->wave_number" />

        @if ($cardType === 'finished')
            <span class="absolute top-0 right-0 z-10 px-2.5 sm:px-3 py-1 text-[10px] sm:text-[11px] font-semibold tracking-wide text-white bg-emerald-700 inline-flex items-center gap-1 rounded-bl-lg">
                <i class="fas fa-check-circle text-[9px] sm:text-[10px]" aria-hidden="true"></i>
                <span>Selesai</span>
            </span>
        @elseif ($cardType === 'waiting')
            <span class="absolute top-0 right-0 z-10 px-2.5 sm:px-3 py-1 text-[10px] sm:text-[11px] font-semibold tracking-wide text-white bg-amber-700 inline-flex items-center gap-1 rounded-bl-lg">
                <i class="far fa-clock text-[9px] sm:text-[10px]" aria-hidden="true"></i>
                <span>Menunggu Pelaksanaan</span>
            </span>
        @else
            <span class="absolute top-0 right-0 z-10 px-2.5 sm:px-3 py-1 text-[10px] sm:text-[11px] font-semibold tracking-wide text-white bg-[#0B5CFF] inline-flex items-center gap-1 rounded-bl-lg">
                <i class="far fa-clock text-[9px] sm:text-[10px]" aria-hidden="true"></i>
                <span>Sedang Berlangsung</span>
            </span>
        @endif
    </div>

    <div class="px-0 pt-3.5 pb-0 sm:p-5 flex flex-col flex-1">
        <h3 class="text-xs sm:text-sm lg:text-[15px] font-semibold text-slate-900 dark:text-white leading-snug group-hover:text-[#13416B] dark:group-hover:text-slate-200 transition-colors line-clamp-3 min-h-[3.125rem] sm:min-h-[3.5rem] lg:min-h-[3.75rem]"
            title="{{ $eventTitle }}">
            {{ $eventTitle }}
        </h3>

        <div class="mt-3">
            <div class="flex items-center justify-between gap-2 text-[11px] sm:text-xs mb-1.5">
                <span class="text-slate-600 dark:text-slate-400">Progres</span>
                <span class="font-semibold tabular-nums {{ $pct >= 100 ? 'text-emerald-700' : 'text-slate-800 dark:text-slate-200' }}">
                    {{ $pct }}%
                </span>
            </div>
            <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-700/80 rounded-full overflow-hidden"
                 role="progressbar"
                 aria-valuenow="{{ $pct }}"
                 aria-valuemin="0"
                 aria-valuemax="100"
                 aria-label="Progres kursus {{ $pct }} persen">
                <div class="h-full rounded-full transition-all duration-500 {{ $pct >= 100 ? 'bg-emerald-700' : 'bg-[#0B5CFF]' }}"
                     style="width: {{ $pct }}%"></div>
            </div>
        </div>

        <div class="mt-auto pt-4 sm:pt-5">
            @if ($cardType === 'finished')
                <div class="w-full min-h-[44px] sm:min-h-[40px] inline-flex items-center justify-center px-3 sm:px-4 py-2 text-xs sm:text-sm font-semibold text-center rounded-lg transition-colors duration-200 bg-emerald-700 text-white border border-emerald-700 group-hover:bg-emerald-800 group-hover:border-emerald-800">
                    <span>Lihat Materi</span>
                </div>
            @elseif ($cardType === 'waiting')
                <div class="w-full min-h-[44px] sm:min-h-[40px] inline-flex items-center justify-center px-3 sm:px-4 py-2 text-xs sm:text-sm font-semibold text-center rounded-lg transition-colors duration-200 bg-[#0B5CFF] text-white border border-[#0B5CFF] group-hover:bg-[#094EE0] group-hover:border-[#094EE0]">
                    <span>Buka Pelatihan</span>
                </div>
            @elseif ($cardType === 'evaluation')
                <div class="w-full min-h-[44px] sm:min-h-[40px] inline-flex items-center justify-center px-3 sm:px-4 py-2 text-xs sm:text-sm font-semibold text-center rounded-lg transition-colors duration-200 bg-[#0B5CFF] text-white border border-[#0B5CFF] group-hover:bg-[#094EE0] group-hover:border-[#094EE0]">
                    <span>Lanjutkan Evaluasi</span>
                </div>
            @elseif ($pct <= 0)
                <div class="w-full min-h-[44px] sm:min-h-[40px] inline-flex items-center justify-center px-3 sm:px-4 py-2 text-xs sm:text-sm font-semibold text-center rounded-lg transition-colors duration-200 bg-[#0B5CFF] text-white border border-[#0B5CFF] group-hover:bg-[#094EE0] group-hover:border-[#094EE0]">
                    <span>Mulai Belajar</span>
                </div>
            @else
                <div class="w-full min-h-[44px] sm:min-h-[40px] inline-flex items-center justify-center px-3 sm:px-4 py-2 text-xs sm:text-sm font-semibold text-center rounded-lg transition-colors duration-200 bg-[#0B5CFF] text-white border border-[#0B5CFF] group-hover:bg-[#094EE0] group-hover:border-[#094EE0]">
                    <span>Lanjutkan Belajar</span>
                </div>
            @endif
        </div>
    </div>
</a>
