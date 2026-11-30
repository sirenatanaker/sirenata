@php
    $activeBimtek = $course->bimtekEvents->first();
    if (!$activeBimtek) {
        return;
    }

    $isEnrolledInCourse = in_array($course->id, $enrolledCourseIds ?? []);
    $isEnrolledInThisBimtek = in_array($activeBimtek->id, $userBimtekEventIds ?? []);

    $thumbnailUrl = !empty($course->thumbnail_url) 
        ? $course->thumbnail_url 
        : (!empty($course->thumbnail) 
            ? (str_starts_with($course->thumbnail, 'http') ? $course->thumbnail : asset('storage/' . $course->thumbnail)) 
            : null);

    // Timeline Phase & Periode
    $curPhase = $activeBimtek->current_timeline_phase ?? [];
    $phaseKey = $curPhase['phase'] ?? ($activeBimtek->status === 'open_registration' ? 'registration' : 'learning');
    if ($phaseKey === 'completed') {
        return;
    }
    $isRegistrationOpen = ($phaseKey === 'registration' && $activeBimtek->status === 'open_registration');

    $execStart = $activeBimtek->start_date;
    $execEnd   = $activeBimtek->end_date ?? $activeBimtek->start_date;
    $regEnd    = $activeBimtek->registration_end_at ?? $activeBimtek->start_date?->copy()->subDay();
    $evalEnd   = $activeBimtek->assessment_end_at ?? $execEnd?->copy()->addDays(3);

    $waveSubtitle = $activeBimtek->formatted_wave_subtitle;
    $fullBatchName = $activeBimtek->batch_name
        ? preg_replace('/\bbatch\b/i', 'Gelombang', (string) $activeBimtek->batch_name)
        : $waveSubtitle;

    if ($phaseKey === 'registration') {
        $timelineLine = $regEnd ? 'Daftar s/d ' . $regEnd->translatedFormat('d M Y') : 'Pendaftaran dibuka';
    } elseif ($phaseKey === 'assessment') {
        $timelineLine = $evalEnd ? 'Evaluasi s/d ' . $evalEnd->translatedFormat('d M Y') : 'Periode evaluasi';
    } elseif ($phaseKey === 'completed') {
        $timelineLine = $execEnd ? 'Selesai ' . $execEnd->translatedFormat('d M Y') : 'Pelatihan selesai';
    } else {
        $timelineLine = $execEnd ? 'Pelaksanaan s/d ' . $execEnd->translatedFormat('d M Y') : 'Sedang berlangsung';
    }

    // Sisa kuota, persentase keterisian & urgensi batas waktu pendaftaran
    $quotaTotal = (int) ($activeBimtek->quota ?? 0);
    $participantsCount = (int) ($activeBimtek->participants_count ?? 0);
    $remainingQuota = $quotaTotal > 0 ? max(0, $quotaTotal - $participantsCount) : null;
    $quotaFilledPct = $quotaTotal > 0 ? min(100, max(0, (int) round(($participantsCount / $quotaTotal) * 100))) : null;
    $isQuotaFull = $remainingQuota !== null && $remainingQuota === 0;
    $isQuotaLow = $remainingQuota !== null && !$isQuotaFull && ($remainingQuota <= 10 || ($quotaFilledPct !== null && $quotaFilledPct >= 80));

    $regDaysLeft = ($isRegistrationOpen && $regEnd)
        ? (int) now()->startOfDay()->diffInDays($regEnd->copy()->startOfDay(), false)
        : null;
    $isRegClosingSoon = $regDaysLeft !== null && $regDaysLeft >= 0 && $regDaysLeft <= 3;
    $regUrgencyText = $isRegClosingSoon
        ? ($regDaysLeft === 0 ? 'Hari terakhir' : ($regDaysLeft === 1 ? 'Besok ditutup' : $regDaysLeft . ' hari lagi'))
        : null;

    // Styling bar keterisian kuota (isi bar = peserta / kuota)
    if (!$isRegistrationOpen) {
        $quotaLabelText = 'Peserta terdaftar';
        $quotaLabelCls  = 'font-medium text-slate-500 dark:text-slate-400';
        $quotaRatioCls  = 'font-bold text-slate-600 dark:text-slate-300';
        $quotaTrackCls  = 'bg-slate-100 dark:bg-slate-700';
        $quotaFillCls   = 'bg-slate-400';
    } elseif ($isQuotaFull) {
        $quotaLabelText = 'Kuota penuh';
        $quotaLabelCls  = 'font-semibold text-rose-600 dark:text-rose-400';
        $quotaRatioCls  = 'font-bold text-rose-600 dark:text-rose-400';
        $quotaTrackCls  = 'bg-rose-100/80 dark:bg-rose-950/40';
        $quotaFillCls   = 'bg-rose-500';
    } elseif ($isQuotaLow) {
        $quotaLabelText = 'Sisa ' . $remainingQuota . ' kuota';
        $quotaLabelCls  = 'font-semibold text-amber-700 dark:text-amber-300';
        $quotaRatioCls  = 'font-bold text-amber-600 dark:text-amber-400';
        $quotaTrackCls  = 'bg-amber-100/80 dark:bg-amber-950/40';
        $quotaFillCls   = 'bg-amber-500';
    } else {
        $quotaLabelText = 'Sisa ' . $remainingQuota . ' kuota';
        $quotaLabelCls  = 'font-medium text-slate-500 dark:text-slate-400';
        $quotaRatioCls  = 'font-bold text-slate-700 dark:text-slate-200';
        $quotaTrackCls  = 'bg-slate-100 dark:bg-slate-700';
        $quotaFillCls   = 'bg-[#0B5CFF]';
    }
@endphp

<div @click="show('{{ $course->id }}')"
    class="group flex flex-col h-full bg-transparent sm:bg-white sm:dark:bg-slate-800/90 rounded-none sm:rounded-[10px] border-0 sm:border border-slate-200 dark:border-slate-700/80 shadow-none sm:shadow-sm hover:shadow-lg hover:border-[#13416B]/30 dark:hover:border-slate-500 hover:-translate-y-0.5 transition-all duration-300 overflow-hidden w-full cursor-pointer">

    {{-- Thumbnail Bersih + 1 Badge Status (Tanpa Overlay Teks di Dasar Gambar) --}}
    <div class="relative w-full aspect-[4/3] sm:aspect-video overflow-hidden bg-slate-100 dark:bg-slate-900/50 rounded-[10px] sm:rounded-b-none sm:rounded-t-[10px]">
        @if (!empty($thumbnailUrl))
            <img src="{{ $thumbnailUrl }}"
                alt="{{ $course->name }}"
                loading="lazy"
                decoding="async"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
        @else
            <div class="w-full h-full flex items-center justify-center">
                <i class="fas fa-image text-2xl sm:text-4xl text-slate-300 dark:text-slate-600"></i>
            </div>
        @endif

        {{-- Badge Status Event di Pojok Kanan Atas (Selaras Palet Gantt Chart) --}}
        @if ($curPhase)
            @php $isDonePhase = ($curPhase['phase'] ?? '') === 'completed'; @endphp
            <span class="absolute top-0 right-0 z-10 px-2 sm:px-3 py-0.5 sm:py-1 text-[8px] sm:text-[10px] font-bold uppercase tracking-wide sm:tracking-wider {{ $curPhase['badge_text'] ?? 'text-white' }} {{ $curPhase['badge_bg'] ?? 'bg-[#0B5CFF]' }} shadow-xs flex items-center gap-0.5 sm:gap-1 rounded-none rounded-bl-[10px] rounded-tr-[10px]">
                <i class="{{ $isDonePhase ? 'fas fa-check-circle' : 'far fa-clock' }} text-[7px] sm:text-[9px]"></i>
                <span>{{ $curPhase['badge'] ?? 'Pendaftaran Buka' }}</span>
            </span>
        @endif
    </div>

    {{-- Konten Text Ringkas & Lega --}}
    <div class="px-0 pt-4 pb-0 sm:p-5 flex flex-col flex-1">
        {{-- Label Gelombang Standar di Atas Judul: Gelombang [nomor] [wilayah] [tahun] --}}
        <p class="text-xs sm:text-sm lg:text-[15px] font-semibold text-[#547996] truncate mb-2" title="{{ $fullBatchName }}">
            {{ $waveSubtitle }}
        </p>

        {{-- 1 Judul Utama (Nama Kursus) --}}
        <h3 class="text-sm sm:text-base lg:text-lg font-bold text-slate-800 dark:text-white leading-snug group-hover:text-[#13416B] dark:group-hover:text-slate-200 transition-colors line-clamp-2 min-h-[2.5rem] sm:min-h-[2.75rem] lg:min-h-[3.25rem]"
            title="{{ $course->name }}">
            {{ $course->name }}
        </h3>

        {{-- Info Jadwal Inti (Tanpa Ikon agar Tepi Kiri Lurus dengan Judul & Bar) --}}
        <p class="mt-3.5 sm:mt-4 text-xs sm:text-sm lg:text-[15px] font-normal truncate {{ $isRegClosingSoon ? ($regDaysLeft <= 1 ? 'text-rose-600 font-medium' : 'text-amber-700 font-medium') : 'text-slate-600 dark:text-slate-300' }}">
            {{ $timelineLine }}@if ($regUrgencyText) · {{ $regUrgencyText }}@endif
        </p>

        {{-- Mini Progress Bar Keterisian Kuota / Info Tanpa Batas Kuota --}}
        @if ($quotaTotal > 0)
            <div class="mt-3.5 sm:mt-4">
                <div class="flex items-center justify-between gap-2 text-[11px] sm:text-xs mb-1.5">
                    <span class="{{ $quotaLabelCls }} truncate">{{ $quotaLabelText }}</span>
                    <span class="{{ $quotaRatioCls }} tabular-nums shrink-0">{{ $participantsCount }}/{{ $quotaTotal }}</span>
                </div>
                <div class="w-full h-1.5 {{ $quotaTrackCls }} rounded-full overflow-hidden">
                    <div class="h-full {{ $quotaFillCls }} rounded-full transition-all duration-500"
                         style="width: {{ $quotaFilledPct }}%"></div>
                </div>
            </div>
        @else
            <div class="mt-3.5 sm:mt-4 flex items-center justify-between gap-2 text-[11px] sm:text-xs">
                <span class="font-medium text-slate-500 dark:text-slate-400 truncate">Tanpa batas kuota</span>
                <span class="font-bold text-slate-700 dark:text-slate-200 tabular-nums shrink-0">{{ $participantsCount }} peserta</span>
            </div>
        @endif

        {{-- Footer Aksi --}}
        <div class="mt-auto pt-4 sm:pt-5 w-full">
            @if ($isEnrolledInThisBimtek)
                <a href="{{ route('user.course.my-course.detail', $course->slug) }}" @click.stop
                   class="w-full px-3 sm:px-4 py-2 text-xs sm:text-sm lg:text-[15px] inline-flex items-center justify-center gap-1.5 font-bold text-center rounded-md transition-colors bg-emerald-600 text-white border border-emerald-600 hover:bg-emerald-700 shadow-2xs">
                    <span>Sudah Terdaftar</span>
                    <i class="fas fa-arrow-up-right-from-square text-[10px] sm:text-xs shrink-0"></i>
                </a>
            @elseif (!$isRegistrationOpen)
                <button type="button" @click.stop="show('{{ $course->id }}')"
                    class="w-full px-3 sm:px-4 py-2 text-xs sm:text-sm lg:text-[15px] font-bold text-center rounded-md transition-colors bg-white text-[#13416B] border border-[#13416B]/30 hover:bg-[#13416B]/5 cursor-pointer">
                    Lihat Detail
                </button>
            @elseif ($isQuotaFull)
                <button type="button" disabled @click.stop
                    class="w-full px-3 sm:px-4 py-2 text-xs sm:text-sm lg:text-[15px] font-bold text-center rounded-md bg-slate-100 text-slate-400 border border-slate-200 cursor-not-allowed">
                    Kuota Penuh
                </button>
            @else
                <button type="button" @click.stop="askEnroll('{{ $course->id }}')"
                    class="w-full px-3 sm:px-4 py-2 text-xs sm:text-sm lg:text-[15px] inline-flex items-center justify-center gap-1.5 font-bold text-center rounded-md transition-colors bg-amber-500 text-white border border-amber-500 hover:bg-amber-600 shadow-2xs cursor-pointer">
                    <span>Daftar</span>
                    <i class="fas fa-arrow-up-right-from-square text-[10px] sm:text-xs shrink-0"></i>
                </button>
            @endif
        </div>
    </div>
</div>
