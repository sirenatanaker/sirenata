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

    // Status penuh kuota (otomatis menutup pendaftaran saat kuota terpenuhi)
    $quotaTotal = (int) ($activeBimtek->quota ?? 0);
    $participantsCount = (int) ($activeBimtek->participants_count ?? 0);
    $remainingQuota = $quotaTotal > 0 ? max(0, $quotaTotal - $participantsCount) : null;
    $isQuotaFull = ($remainingQuota !== null && $remainingQuota === 0) || !empty($curPhase['is_quota_full']);
    $isRegistrationClosedByQuota = $isQuotaFull && $activeBimtek->status === 'open_registration';
    $isRegistrationOpen = ($phaseKey === 'registration' && $activeBimtek->status === 'open_registration' && !$isQuotaFull);

    $execStart = $activeBimtek->start_date;
    $execEnd   = $activeBimtek->end_date ?? $activeBimtek->start_date;
    $regEnd    = $activeBimtek->registration_end_at ?? $activeBimtek->start_date?->copy()->subDay();
    $evalEnd   = $activeBimtek->assessment_end_at ?? $execEnd?->copy()->addDays(3);

    $waveSubtitle = $activeBimtek->formatted_wave_subtitle;
    $waveNumberLabel = $activeBimtek->wave_number_label;
    $waveYearLabel = $activeBimtek->wave_year_label;
    $eventTitle = $activeBimtek->display_event_name;

    if ($isRegistrationClosedByQuota || $phaseKey === 'registration_closed') {
        $timelineLine = 'Pendaftaran ditutup';
    } elseif ($phaseKey === 'registration') {
        $timelineLine = $regEnd ? 'Daftar s/d ' . $regEnd->translatedFormat('d M Y') : 'Pendaftaran dibuka';
    } elseif ($phaseKey === 'assessment') {
        $timelineLine = $evalEnd ? 'Evaluasi s/d ' . $evalEnd->translatedFormat('d M Y') : 'Periode evaluasi';
    } elseif ($phaseKey === 'completed') {
        $timelineLine = $execEnd ? 'Selesai ' . $execEnd->translatedFormat('d M Y') : 'Pelatihan selesai';
    } else {
        $timelineLine = $execEnd ? 'Pelaksanaan s/d ' . $execEnd->translatedFormat('d M Y') : 'Sedang berlangsung';
    }

    $regDaysLeft = ($isRegistrationOpen && $regEnd)
        ? (int) now()->startOfDay()->diffInDays($regEnd->copy()->startOfDay(), false)
        : null;
    $isRegClosingSoon = $regDaysLeft !== null && $regDaysLeft >= 0 && $regDaysLeft <= 3;
    $regUrgencyText = $isRegClosingSoon
        ? ($regDaysLeft === 0 ? 'Hari terakhir' : ($regDaysLeft === 1 ? 'Besok ditutup' : $regDaysLeft . ' hari lagi'))
        : null;
@endphp

<div @click="show('{{ $course->id }}')"
    class="group flex flex-col h-full bg-transparent sm:bg-white sm:dark:bg-slate-800/90 rounded-none sm:rounded-[10px] border-0 sm:border border-slate-200 dark:border-slate-700/80 shadow-none sm:shadow-sm hover:shadow-lg hover:border-[#13416B]/30 dark:hover:border-slate-500 hover:-translate-y-0.5 transition-all duration-300 overflow-hidden w-full cursor-pointer">

    {{-- Thumbnail Bersih + 1 Badge Status (Tanpa Overlay Teks di Dasar Gambar) --}}
    <div class="relative w-full aspect-[4/3] sm:aspect-video overflow-hidden bg-slate-100 dark:bg-slate-900/50 rounded-[10px] sm:rounded-b-none sm:rounded-t-[10px]">
        @if (!empty($thumbnailUrl))
            <img src="{{ $thumbnailUrl }}"
                alt="{{ $eventTitle }}"
                loading="lazy"
                decoding="async"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
        @else
            <div class="w-full h-full flex items-center justify-center">
                <i class="fas fa-image text-2xl sm:text-4xl text-slate-300 dark:text-slate-600"></i>
            </div>
        @endif

        {{-- Badge Status Event di Pojok Kanan Atas --}}
        @if ($curPhase)
            @php
                $isDonePhase = ($curPhase['phase'] ?? '') === 'completed';
                $isClosedQuotaPhase = $isRegistrationClosedByQuota || ($curPhase['phase'] ?? '') === 'registration_closed';
                $badgeIcon = $isDonePhase ? 'fas fa-check-circle' : ($isClosedQuotaPhase ? 'fas fa-lock' : 'far fa-clock');
                $badgeBg = $isClosedQuotaPhase ? 'bg-rose-600' : ($curPhase['badge_bg'] ?? 'bg-[#0B5CFF]');
                $badgeLabel = $isClosedQuotaPhase ? 'Pendaftaran Ditutup' : ($curPhase['badge'] ?? 'Pendaftaran Buka');
            @endphp
            <span class="absolute top-0 right-0 z-10 px-2 sm:px-3 py-0.5 sm:py-1 text-[8px] sm:text-[10px] font-bold uppercase tracking-wide sm:tracking-wider {{ $curPhase['badge_text'] ?? 'text-white' }} {{ $badgeBg }} shadow-xs flex items-center gap-0.5 sm:gap-1 rounded-none rounded-bl-[10px] rounded-tr-[10px]">
                <i class="{{ $badgeIcon }} text-[7px] sm:text-[9px]"></i>
                <span>{{ $badgeLabel }}</span>
            </span>
        @endif
    </div>

    {{-- Konten Text Ringkas & Lega --}}
    <div class="px-0 pt-4 pb-0 sm:p-5 flex flex-col flex-1">
        {{-- Baris Atas: Gelombang [nomor] [tahun] --}}
        <p class="text-[11px] sm:text-xs lg:text-[13px] font-semibold text-[#547996] truncate mb-1.5" title="{{ $waveSubtitle }}">
            {{ $waveSubtitle }}
        </p>

        {{-- Judul Utama (Nama Event Bebas, maksimal 3 baris) --}}
        <h3 class="text-xs sm:text-sm lg:text-base font-bold text-slate-800 dark:text-white leading-snug group-hover:text-[#13416B] dark:group-hover:text-slate-200 transition-colors line-clamp-3 min-h-[3.125rem] sm:min-h-[3.625rem] lg:min-h-[4.125rem]"
            title="{{ $eventTitle }}">
            {{ $eventTitle }}
        </h3>

        {{-- Info Jadwal Inti (Tanpa Sisa Kuota) --}}
        <p class="mt-3 sm:mt-3.5 text-[11px] sm:text-xs lg:text-sm font-normal truncate {{ $isRegistrationClosedByQuota ? 'text-rose-600 font-medium' : ($isRegClosingSoon ? ($regDaysLeft <= 1 ? 'text-rose-600 font-medium' : 'text-amber-700 font-medium') : 'text-slate-600 dark:text-slate-300') }}">
            {{ $timelineLine }}@if ($regUrgencyText) · {{ $regUrgencyText }}@endif
        </p>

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
