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
@endphp

<article
    class="group relative flex flex-col h-full bg-transparent sm:bg-white sm:dark:bg-slate-800/90 rounded-none sm:rounded-xl border-0 sm:border sm:border-slate-200/85 dark:border-slate-700/80 shadow-none sm:shadow-[0_2px_10px_-3px_rgba(15,23,42,0.06)] hover:sm:shadow-[0_14px_30px_-8px_rgba(19,65,107,0.15)] hover:sm:border-[#0B5CFF]/35 dark:hover:border-slate-500 sm:hover:-translate-y-1 transition-all duration-300 ease-out overflow-hidden w-full">

    <div class="relative w-full aspect-video sm:max-h-[192px] overflow-hidden bg-slate-100 dark:bg-slate-900/50 rounded-xl sm:rounded-b-none sm:rounded-t-xl">
        <x-lms::user.course-thumbnail
            :thumbnail-url="$thumbnailUrl"
            :event-title="$eventTitle"
            :wave-number-label="$waveNumberLabel"
            :wave-year-label="$waveYearLabel"
            :wave-subtitle="$waveSubtitle"
            :wave-number="$activeBimtek->wave_number" />

        @if ($curPhase)
            @php
                $isDonePhase = ($curPhase['phase'] ?? '') === 'completed';
                $isClosedQuotaPhase = $isRegistrationClosedByQuota || ($curPhase['phase'] ?? '') === 'registration_closed';
                $badgeIcon = $isDonePhase ? 'fas fa-check-circle' : ($isClosedQuotaPhase ? 'fas fa-lock' : 'far fa-clock');
                $badgeBg = $isClosedQuotaPhase ? 'bg-rose-600' : ($curPhase['badge_bg'] ?? 'bg-teal-600');
                $badgeLabel = $isClosedQuotaPhase ? 'Pendaftaran Ditutup' : ($curPhase['badge'] ?? 'Pendaftaran Buka');
            @endphp
            <span class="absolute top-0 right-0 z-10 px-2.5 sm:px-3 py-1 text-[8px] sm:text-[10px] font-bold uppercase tracking-wide sm:tracking-wider {{ $curPhase['badge_text'] ?? 'text-white' }} {{ $badgeBg }} shadow-xs flex items-center gap-0.5 sm:gap-1 rounded-none rounded-bl-xl rounded-tr-xl">
                <i class="{{ $badgeIcon }} text-[7px] sm:text-[9px]" aria-hidden="true"></i>
                <span>{{ $badgeLabel }}</span>
            </span>
        @endif
    </div>

    <div class="px-0 pt-3.5 pb-0 sm:p-5 flex flex-col flex-1">
        <h3 class="text-xs sm:text-sm lg:text-base font-bold text-slate-800 dark:text-white leading-snug group-hover:text-[#13416B] dark:group-hover:text-slate-200 transition-colors min-h-[3.125rem] sm:min-h-[3.625rem] lg:min-h-[4.125rem]"
            :class="{ 'md:w-[90%]': !sidebarOpen }">
            <button type="button"
                @click="show('{{ $course->id }}')"
                class="text-left line-clamp-3 w-full cursor-pointer after:content-[''] after:absolute after:inset-0 after:z-0 focus-visible:outline-none focus-visible:underline"
                title="{{ $eventTitle }}">
                {{ $eventTitle }}
            </button>
        </h3>

        @php
            $quotaPercent = $quotaTotal > 0 ? min(100, (int) round(($participantsCount / $quotaTotal) * 100)) : 0;
            $quotaTextColor = $isQuotaFull
                ? 'text-rose-600 font-medium'
                : ($quotaPercent >= 80 ? 'text-amber-700 font-medium' : 'text-slate-500 dark:text-slate-400');
            $quotaIconColor = $isQuotaFull
                ? 'text-rose-600'
                : ($quotaPercent >= 80 ? 'text-amber-700' : 'text-slate-500');
        @endphp
        <div class="mt-3 sm:mt-3.5 space-y-1.5">
            <p class="flex items-center gap-1.5 sm:gap-2 text-[11px] sm:text-xs lg:text-sm font-normal {{ $isRegistrationClosedByQuota ? 'text-rose-600 font-medium' : 'text-slate-600 dark:text-slate-300' }}">
                <i class="far fa-calendar text-[10px] sm:text-xs w-3.5 text-center shrink-0 {{ $isRegistrationClosedByQuota ? 'text-rose-600' : 'text-slate-500' }}" aria-hidden="true"></i>
                <span class="truncate">{{ $timelineLine }}</span>
            </p>
            <p class="flex items-center gap-1.5 sm:gap-2 text-[11px] sm:text-xs lg:text-sm tabular-nums {{ $quotaTextColor }}">
                <i class="far fa-user text-[10px] sm:text-xs w-3.5 text-center shrink-0 {{ $quotaIconColor }}" aria-hidden="true"></i>
                <span class="truncate">
                    @if ($quotaTotal > 0)
                        {{ $isQuotaFull ? 'Kuota penuh (' . $participantsCount . '/' . $quotaTotal . ')' : 'Kuota ' . $participantsCount . '/' . $quotaTotal . ' peserta' }}
                    @else
                        Kuota tanpa batas
                    @endif
                </span>
            </p>
        </div>

        <div class="relative z-10 mt-auto pt-4 sm:pt-5 w-full">
            @if ($isEnrolledInThisBimtek)
                <a href="{{ route('user.course.my-course.detail', $course->slug) }}"
                   class="w-full min-h-[44px] sm:min-h-[40px] px-3 sm:px-4 py-2 text-xs sm:text-sm lg:text-[15px] inline-flex items-center justify-center gap-1.5 font-bold text-center rounded-lg transition-all duration-200 bg-emerald-600 text-white border border-emerald-600 hover:bg-emerald-700 hover:border-emerald-700 shadow-2xs hover:shadow-sm">
                    <span>Sudah Terdaftar</span>
                    <i class="fas fa-arrow-up-right-from-square text-[10px] sm:text-xs shrink-0" aria-hidden="true"></i>
                </a>
            @elseif (!$isRegistrationOpen)
                <button type="button" @click="show('{{ $course->id }}')"
                    class="w-full min-h-[44px] sm:min-h-[40px] px-3 sm:px-4 py-2 text-xs sm:text-sm lg:text-[15px] inline-flex items-center justify-center font-bold text-center rounded-lg transition-all duration-200 bg-white text-slate-700 border border-slate-200/90 hover:border-[#0B5CFF]/40 hover:text-[#0B5CFF] hover:bg-blue-50/40 cursor-pointer">
                    Lihat Detail
                </button>
            @elseif ($isQuotaFull)
                <button type="button" disabled
                    class="w-full min-h-[44px] sm:min-h-[40px] px-3 sm:px-4 py-2 text-xs sm:text-sm lg:text-[15px] inline-flex items-center justify-center font-bold text-center rounded-lg bg-slate-100 text-slate-600 border border-slate-200 cursor-not-allowed">
                    Kuota Penuh
                </button>
            @else
                <button type="button" @click="askEnroll('{{ $course->id }}')"
                    class="w-full min-h-[44px] sm:min-h-[40px] px-3 sm:px-4 py-2 text-xs sm:text-sm lg:text-[15px] inline-flex items-center justify-center gap-1.5 font-bold text-center rounded-lg transition-all duration-200 bg-[#0B5CFF] text-white border border-[#0B5CFF] hover:bg-[#094EE0] hover:border-[#094EE0] shadow-2xs hover:shadow-sm cursor-pointer">
                    <span>Daftar</span>
                    <i class="fas fa-arrow-up-right-from-square text-[10px] sm:text-xs shrink-0" aria-hidden="true"></i>
                </button>
            @endif
        </div>
    </div>
</article>
