<x-dashboard::layouts.dashboard
    title="{{ ($isBimtekEvent ?? ($activeBimtek && ($activeBimtek->batch_name || $activeBimtek->start_date))) ? 'Agenda ke-' : 'Modul ' }}{{ $sectionIndex + 1 }}: {{ $sectionName }} | {{ data_get($course, 'course_name') ?? data_get($course, 'name') }} | SIRENATA">

    @push('styles')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
    @endpush

    @php
        $courseName = !empty($activeBimtek)
            ? $activeBimtek->display_event_name
            : ($courseName ?? data_get($course, 'course_name') ?? data_get($course, 'name', 'Course'));
        $courseSlug = $slug ?? data_get($course, 'slug');
        $canReviewAll = data_get($course, 'can_review_all', false);
        $isWaitingForStart = data_get($course, 'is_waiting_for_start', false);
        $activeSession = $currentSession ?? null;
        $activeSessionId = data_get($activeSession, 'id');
        $activeSessionTitle = data_get($activeSession, 'title');
        $activeSessionNumber = data_get($activeSession, 'session_number');
        $sessionZoomUrl = data_get($activeSession, 'effective_zoom_url') ?? data_get($activeBimtek, 'zoom_url');
        $sessionMeetingId = data_get($activeSession, 'zoom_meeting_id') ?: data_get($activeBimtek, 'zoom_meeting_id');
        $sessionPasscode = data_get($activeSession, 'zoom_passcode') ?: data_get($activeBimtek, 'zoom_passcode');
        $sessionSchedule = data_get($activeSession, 'schedule_formatted') ?? ($zoomScheduleFormatted ?? null);
        $sessionAttendanceSchedule = data_get($activeSession, 'attendance_schedule_formatted') ?? ($attendanceScheduleFormatted ?? null);
    @endphp

    <div class="px-0 py-2 sm:px-8 sm:py-7 lg:px-10 lg:py-9 xl:px-12 xl:py-10 max-w-full mx-auto scroll-smooth">

        <nav class="flex mb-2 sm:mb-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center flex-wrap gap-y-1 gap-x-1.5 sm:gap-x-2">
                <li>
                    <a href="{{ route('user.course.my-course') }}"
                        class="inline-flex items-center min-h-[44px] py-2 text-xs sm:text-sm font-medium text-slate-600 hover:text-[#13416B] transition-colors whitespace-nowrap">
                        Kursus Saya
                    </a>
                </li>
                <li>
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        <i class="fas fa-chevron-right text-slate-500 text-[9px] sm:text-[10px]" aria-hidden="true"></i>
                        <a href="{{ route('user.course.my-course.detail', $courseSlug) }}"
                            class="inline-flex items-center min-h-[44px] py-2 text-xs sm:text-sm font-medium text-slate-600 hover:text-[#13416B] transition-colors truncate max-w-40 sm:max-w-xs"
                            title="{{ $courseName }}">
                            {{ $courseName }}
                        </a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        <i class="fas fa-chevron-right text-slate-500 text-[9px] sm:text-[10px]" aria-hidden="true"></i>
                        <span class="text-xs sm:text-sm font-semibold text-slate-800 leading-snug truncate max-w-50 sm:max-w-none">
                            {{ $isBimtekEvent ? 'Agenda ke-' . ($sectionIndex + 1) : 'Modul ' . ($sectionIndex + 1) }}
                        </span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="bg-white rounded-none sm:rounded-lg shadow-sm border-y border-x-0 sm:border border-slate-200 p-4 sm:p-6 lg:p-7 transition-all">
            
            <div class="flex items-center justify-between gap-3.5 sm:gap-4 pb-5 sm:pb-6 border-b border-slate-100">
                <div class="flex items-start gap-3.5 sm:gap-4 min-w-0 flex-1">
                    <div class="flex flex-col items-center justify-center w-12 h-12 sm:w-14 sm:h-14 rounded-md bg-[#13416B] text-white border border-[#13416B] border-r-2 border-b-2 border-r-[#092035] border-b-[#092035] shadow-2xs shrink-0">
                        <span class="text-[8.5px] sm:text-[9px] font-bold uppercase tracking-wide sm:tracking-wider text-slate-300 leading-none">
                            {{ $isBimtekEvent ? 'AGENDA' : 'MODUL' }}
                        </span>
                        <span class="text-base sm:text-lg font-black leading-tight mt-0.5">{{ $sectionIndex + 1 }}</span>
                    </div>

                    <div class="space-y-1 min-w-0 flex-1">
                        <div>
                            <span class="text-xs font-bold text-[#13416B]">
                                {{ $isBimtekEvent ? 'Agenda ke-' . ($sectionIndex + 1) : 'Modul Pembelajaran ' . ($sectionIndex + 1) }}
                            </span>
                        </div>
                        <h1 class="text-base sm:text-lg lg:text-xl font-medium text-slate-800 tracking-wide leading-tight wrap-break-word" style="font-family: 'Oswald', sans-serif;">
                            {{ $sectionName }}
                        </h1>
                    </div>
                </div>
            </div>

            <div class="mt-5 sm:mt-6 flex flex-col lg:flex-row items-start gap-6 lg:gap-7">

                <div class="flex-1 min-w-0 w-full order-2 lg:order-1">

                    <div class="relative flex items-stretch gap-3.5 sm:gap-5 pb-6 sm:pb-8">
                        <div class="relative w-8 sm:w-10 shrink-0 flex flex-col items-center select-none">
                            @if ($isMateriDone)
                                <div class="relative z-10 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-emerald-700 text-white flex items-center justify-center font-bold text-xs sm:text-sm shadow-xs ring-4 ring-white shrink-0" title="Tahap 1 Selesai">
                                    <i class="fas fa-check" aria-hidden="true"></i>
                                </div>
                            @else
                                <div class="relative z-10 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-[#13416B] text-white flex items-center justify-center font-bold text-xs sm:text-sm shadow-md ring-4 ring-blue-100 ring-offset-2 ring-offset-white shrink-0" title="Tahap 1">
                                    1
                                </div>
                            @endif
                            <div data-scroll-timeline-track class="absolute top-4 sm:top-5 -bottom-8 sm:-bottom-10 left-1/2 -translate-x-1/2 w-0.5 bg-slate-200 z-0 overflow-hidden rounded-full pointer-events-none" aria-hidden="true">
                                <div data-scroll-timeline-fill class="w-full bg-[#547996] rounded-full transition-[height] duration-75 ease-out will-change-[height]" style="height: 0%;"></div>
                            </div>
                        </div>

                        <div id="pembelajaran-mandiri" data-tour="pembelajaran-mandiri" class="flex-1 min-w-0 scroll-mt-6 rounded-md border border-slate-200 bg-slate-50/40 p-4 sm:p-5 lg:p-6 shadow-2xs transition-all">
                            <div class="pb-3.5 mb-4 border-b border-slate-200/80">
                                <h2 class="text-base sm:text-lg font-bold text-slate-800 leading-tight">Pembelajaran Mandiri</h2>
                                <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Pelajari seluruh materi secara mandiri dan bertahap hingga selesai.</p>
                            </div>

                            <div class="space-y-3">
                                @php $isPreviousContentDone = true; @endphp
                                @forelse ($sectionContents as $content)
                                    @php
                                        $contentId = data_get($content, 'id');
                                        $contentName = data_get($content, 'name', 'Materi Tanpa Judul');
                                        $isContentItemCompleted = data_get($content, 'is_completed', false);
                                        $isContentLocked = $canReviewAll ? false : ($isWaitingForStart || (!$isPreviousContentDone && !$isContentItemCompleted));
                                    @endphp

                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between p-3.5 sm:p-4 rounded-md border shadow-2xs transition-all gap-3 sm:gap-4 {{ $isContentLocked ? 'bg-[#EBF3FA]/55 border-[#C5DBEE]/75' : 'bg-[#EBF3FA] border-[#C5DBEE] hover:border-[#9EC2E4]' }}">
                                        <div class="flex items-center gap-3 flex-1 min-w-0">
                                            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full flex items-center justify-center text-sm font-bold shrink-0 select-none shadow-2xs {{ $isContentLocked ? 'bg-slate-200/80 text-slate-600 border border-slate-300/70' : 'bg-[#13416B] text-white' }}">
                                                {{ $loop->iteration }}
                                            </div>

                                            <div class="flex items-center gap-2 min-w-0 flex-1">
                                                <p class="text-xs sm:text-[13.5px] font-semibold {{ $isContentLocked ? 'text-slate-600' : 'text-slate-800' }} leading-snug wrap-break-word line-clamp-2" title="{{ $contentName }}">
                                                    {{ $contentName }}
                                                </p>
                                                @if ($isContentItemCompleted)
                                                    <span class="w-4 h-4 rounded-full bg-emerald-700 text-white inline-flex items-center justify-center text-[8px] font-bold shrink-0 shadow-2xs" title="Selesai">
                                                        <i class="fas fa-check" aria-hidden="true"></i>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="shrink-0 self-start sm:self-center w-full sm:w-auto">
                                            @if ($isContentLocked)
                                                <button type="button" disabled
                                                    title="Pelajari materi sebelumnya terlebih dahulu"
                                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-4 sm:px-5 py-2 sm:py-2.5 bg-white/80 text-slate-600 border border-[#C5DBEE]/80 rounded-md text-xs sm:text-sm font-semibold cursor-not-allowed select-none">
                                                    <i class="fas fa-lock text-[11px] sm:text-xs" aria-hidden="true"></i>
                                                    <span>Terkunci</span>
                                                </button>
                                            @else
                                                <a href="{{ route('user.course.content.show', ['slug' => $courseSlug, 'content' => $contentId]) }}"
                                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-4 sm:px-5 py-2 sm:py-2.5 {{ $isContentItemCompleted ? 'bg-white/95 hover:bg-white border border-[#C5DBEE] hover:border-[#8BB1CC] text-[#13416B] shadow-2xs' : 'bg-[#0B5CFF] text-white hover:bg-[#094EE0] shadow-2xs' }} rounded-md text-xs sm:text-sm font-bold transition-all text-center">
                                                    @if ($isContentItemCompleted)
                                                        <span>Pelajari Lagi</span>
                                                    @else
                                                        <i class="fas fa-play text-[10px] sm:text-[11px]" aria-hidden="true"></i>
                                                        <span>Mulai Belajar</span>
                                                    @endif
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                    @php
                                        $isPreviousContentDone = $isContentItemCompleted;
                                    @endphp
                                @empty
                                    <div class="p-6 text-center text-slate-600 bg-white rounded-md border border-slate-200/60">
                                        <i class="fas fa-folder-open mb-2 text-slate-400 text-2xl block" aria-hidden="true"></i>
                                        <p class="text-sm font-medium">Materi pembelajaran sedang disiapkan.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                @if ($hasZoom)
                    <div class="relative flex items-stretch gap-3.5 sm:gap-5 pb-6 sm:pb-8">
                        <div class="relative w-8 sm:w-10 shrink-0 flex flex-col items-center select-none">
                            @if ($isZoomDone)
                                <div class="relative z-10 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-emerald-700 text-white flex items-center justify-center font-bold text-xs sm:text-sm shadow-xs ring-4 ring-white shrink-0" title="Tahap 2 Selesai">
                                    <i class="fas fa-check" aria-hidden="true"></i>
                                </div>
                            @elseif ($isMateriDone)
                                <div class="relative z-10 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-[#13416B] text-white flex items-center justify-center font-bold text-xs sm:text-sm shadow-md ring-4 ring-blue-100 ring-offset-2 ring-offset-white shrink-0" title="Tahap 2">
                                    2
                                </div>
                            @else
                                <div class="relative z-10 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white text-slate-600 border-2 border-slate-300 flex items-center justify-center font-bold text-xs sm:text-sm shadow-2xs ring-4 ring-white shrink-0" title="Tahap 2">
                                    2
                                </div>
                            @endif
                            <div data-scroll-timeline-track class="absolute top-4 sm:top-5 -bottom-8 sm:-bottom-10 left-1/2 -translate-x-1/2 w-0.5 bg-slate-200 z-0 overflow-hidden rounded-full pointer-events-none" aria-hidden="true">
                                <div data-scroll-timeline-fill class="w-full bg-[#547996] rounded-full transition-[height] duration-75 ease-out will-change-[height]" style="height: 0%;"></div>
                            </div>
                        </div>

                        <div id="sesi-zoom" data-tour="zoom"
                            class="flex-1 min-w-0 scroll-mt-6 rounded-md border border-slate-200 bg-slate-50/40 p-4 sm:p-5 lg:p-6 shadow-2xs transition-all space-y-4">
                            <div>
                                <h2 class="text-base sm:text-lg font-bold text-slate-800 leading-tight">
                                    Sesi Tatap Muka Online
                                </h2>

                                <p class="text-sm sm:text-[15px] text-slate-600 mt-1 leading-relaxed">
                                    @if ($isZoomAttended)
                                        Terima kasih, Anda telah mengisi presensi kehadiran sesi tatap muka online.
                                    @elseif ($isPresensiOpen)
                                        Silakan masuk ke ruang tatap muka, lalu klik tombol Konfirmasi Kehadiran setelah Anda bergabung.
                                    @elseif ($isZoomEnded)
                                        Sesi tatap muka online dan batas waktu konfirmasi kehadiran telah berakhir.
                                    @else
                                        Bergabunglah ke ruang tatap muka sesuai jadwal. Tombol konfirmasi akan aktif saat presensi dibuka oleh panitia.
                                    @endif
                                </p>
                            </div>

                            @if ($sessionSchedule || $sessionMeetingId || $sessionPasscode || $sessionAttendanceSchedule)
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @if ($sessionSchedule)
                                        <div class="flex items-center gap-3 p-3.5 sm:p-4 rounded-md bg-[#EBF3FA] border border-[#C5DBEE] shadow-2xs">
                                            <div class="w-9 h-9 rounded-md bg-[#13416B] text-white flex items-center justify-center shrink-0 text-sm shadow-2xs">
                                                <i class="far fa-calendar-alt" aria-hidden="true"></i>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-[11px] font-bold uppercase tracking-wider text-[#13416B]/75">Jadwal Zoom</p>
                                                <p class="text-xs sm:text-[13.5px] font-semibold text-slate-800 leading-snug wrap-break-word mt-0.5" title="{{ $sessionSchedule }}">
                                                    {{ $sessionSchedule }}
                                                </p>
                                            </div>
                                        </div>
                                    @endif
                                    @if ($sessionAttendanceSchedule)
                                        <div class="flex items-center gap-3 p-3.5 sm:p-4 rounded-md bg-[#EBF3FA] border border-[#C5DBEE] shadow-2xs">
                                            <div class="w-9 h-9 rounded-md bg-[#13416B] text-white flex items-center justify-center shrink-0 text-sm shadow-2xs">
                                                <i class="far fa-clock" aria-hidden="true"></i>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-[11px] font-bold uppercase tracking-wider text-[#13416B]/75">Waktu Presensi</p>
                                                <p class="text-xs sm:text-[13.5px] font-semibold text-slate-800 leading-snug wrap-break-word mt-0.5" title="{{ $sessionAttendanceSchedule }}">
                                                    {{ $sessionAttendanceSchedule }}
                                                </p>
                                            </div>
                                        </div>
                                    @endif
                                    @if ($sessionMeetingId)
                                        <div x-data="{
                                                copied: false,
                                                copyText(val) {
                                                    if (navigator.clipboard && navigator.clipboard.writeText) {
                                                        navigator.clipboard.writeText(val);
                                                    } else {
                                                        const ta = document.createElement('textarea');
                                                        ta.value = val;
                                                        ta.style.position = 'fixed';
                                                        ta.style.opacity = '0';
                                                        document.body.appendChild(ta);
                                                        ta.select();
                                                        document.execCommand('copy');
                                                        document.body.removeChild(ta);
                                                    }
                                                    this.copied = true;
                                                    setTimeout(() => this.copied = false, 2000);
                                                }
                                            }" class="flex items-center gap-3 p-3.5 sm:p-4 rounded-md bg-[#EBF3FA] border border-[#C5DBEE] shadow-2xs">
                                            <div class="w-9 h-9 rounded-md bg-[#13416B] text-white flex items-center justify-center shrink-0 text-sm shadow-2xs">
                                                <i class="fas fa-hashtag" aria-hidden="true"></i>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-[11px] font-bold uppercase tracking-wider text-[#13416B]/75">Meeting ID</p>
                                                <p class="text-[13px] sm:text-sm font-mono font-bold text-slate-800 tracking-wider select-all break-all mt-0.5" title="{{ $sessionMeetingId }}">{{ $sessionMeetingId }}</p>
                                            </div>
                                            <button type="button"
                                                @click="copyText('{{ addslashes($sessionMeetingId) }}')"
                                                class="inline-flex items-center gap-1.5 min-h-[44px] px-3 py-2 rounded-md border text-xs font-semibold transition-all duration-150 shrink-0 shadow-2xs cursor-pointer select-none"
                                                :class="copied ? 'bg-emerald-700 border-emerald-700 text-white' : 'bg-white/95 hover:bg-white border-[#C5DBEE] hover:border-[#8BB1CC] text-[#13416B]'"
                                                title="Salin Meeting ID" aria-label="Salin Meeting ID">
                                                <svg x-show="!copied" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                                </svg>
                                                <svg x-show="copied" x-cloak class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                <span x-text="copied ? 'Disalin' : 'Salin'"></span>
                                            </button>
                                        </div>
                                    @endif
                                    @if ($sessionPasscode)
                                        <div x-data="{
                                                copied: false,
                                                copyText(val) {
                                                    if (navigator.clipboard && navigator.clipboard.writeText) {
                                                        navigator.clipboard.writeText(val);
                                                    } else {
                                                        const ta = document.createElement('textarea');
                                                        ta.value = val;
                                                        ta.style.position = 'fixed';
                                                        ta.style.opacity = '0';
                                                        document.body.appendChild(ta);
                                                        ta.select();
                                                        document.execCommand('copy');
                                                        document.body.removeChild(ta);
                                                    }
                                                    this.copied = true;
                                                    setTimeout(() => this.copied = false, 2000);
                                                }
                                            }" class="flex items-center gap-3 p-3.5 sm:p-4 rounded-md bg-[#EBF3FA] border border-[#C5DBEE] shadow-2xs">
                                            <div class="w-9 h-9 rounded-md bg-[#13416B] text-white flex items-center justify-center shrink-0 text-sm shadow-2xs">
                                                <i class="fas fa-key" aria-hidden="true"></i>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-[11px] font-bold uppercase tracking-wider text-[#13416B]/75">Passcode</p>
                                                <p class="text-[13px] sm:text-sm font-mono font-bold text-slate-800 tracking-wider select-all break-all mt-0.5" title="{{ $sessionPasscode }}">{{ $sessionPasscode }}</p>
                                            </div>
                                            <button type="button"
                                                @click="copyText('{{ addslashes($sessionPasscode) }}')"
                                                class="inline-flex items-center gap-1.5 min-h-[44px] px-3 py-2 rounded-md border text-xs font-semibold transition-all duration-150 shrink-0 shadow-2xs cursor-pointer select-none"
                                                :class="copied ? 'bg-emerald-700 border-emerald-700 text-white' : 'bg-white/95 hover:bg-white border-[#C5DBEE] hover:border-[#8BB1CC] text-[#13416B]'"
                                                title="Salin Passcode" aria-label="Salin Passcode">
                                                <svg x-show="!copied" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                                </svg>
                                                <svg x-show="copied" x-cloak class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                <span x-text="copied ? 'Disalin' : 'Salin'"></span>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2.5 pt-1">
                                @if (!empty($isZoomStageLocked))
                                    <button type="button" disabled title="Tuntaskan seluruh materi pada tahap 1 terlebih dahulu"
                                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-md font-bold text-xs sm:text-sm border border-slate-300 bg-slate-100 text-slate-600 cursor-not-allowed select-none text-center">
                                        <i class="fas fa-lock text-xs" aria-hidden="true"></i>
                                        <span>Selesaikan Materi Terlebih Dahulu</span>
                                    </button>
                                @else
                                    @if ($isZoomEnded)
                                        <button type="button" disabled title="Jadwal sesi tatap muka telah berakhir"
                                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-md font-bold text-xs sm:text-sm border border-slate-300 bg-slate-100 text-slate-600 cursor-not-allowed select-none text-center">
                                            <i class="fas fa-video-slash text-xs" aria-hidden="true"></i>
                                            <span>Sesi Tatap Muka Berakhir</span>
                                        </button>
                                    @else
                                        <a href="{{ route('user.course.my-course.join-zoom', array_filter(['slug' => $courseSlug, 'session_id' => $activeSessionId])) }}"
                                            target="_blank" rel="noopener noreferrer"
                                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-md font-bold text-xs sm:text-sm bg-[#0B5CFF] hover:bg-[#094EE0] text-white shadow-sm transition-all text-center">
                                            <i class="fas fa-video text-xs" aria-hidden="true"></i>
                                            <span>Masuk Tatap Muka</span>
                                            <i class="fas fa-external-link-alt text-[10px] opacity-80" aria-hidden="true"></i>
                                        </a>
                                    @endif

                                    @if ($isZoomAttended)
                                        <button type="button" disabled
                                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-md font-bold text-xs sm:text-sm bg-emerald-700 text-white shadow-sm select-none cursor-default text-center">
                                            <i class="fas fa-check-circle text-xs" aria-hidden="true"></i>
                                            <span>Sudah Presensi</span>
                                        </button>
                                    @elseif ($isPresensiOpen)
                                        <form action="{{ route('user.course.my-course.attend-zoom', $courseSlug) }}" method="POST" class="w-full sm:w-auto inline-flex">
                                            @csrf
                                            @if ($activeSessionId)
                                                <input type="hidden" name="session_id" value="{{ $activeSessionId }}">
                                            @endif
                                            <button type="submit"
                                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-md font-bold text-xs sm:text-sm bg-emerald-700 hover:bg-emerald-800 text-white shadow-sm transition-all cursor-pointer text-center">
                                                <i class="fas fa-user-check text-xs" aria-hidden="true"></i>
                                                <span>Konfirmasi Kehadiran</span>
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" disabled title="{{ $presensiLockReason }}"
                                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-md font-bold text-xs sm:text-sm border border-slate-300 bg-slate-100 text-slate-600 cursor-not-allowed select-none text-center">
                                            <i class="fas fa-lock text-xs" aria-hidden="true"></i>
                                            <span>{{ ($isPresensiEnded ?? $isZoomEnded) ? 'Presensi Berakhir' : 'Presensi Belum Dibuka' }}</span>
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="relative flex items-stretch gap-3.5 sm:gap-5 pb-6 sm:pb-8">
                        <div class="relative w-8 sm:w-10 shrink-0 flex flex-col items-center select-none">
                            @if ($hasProof)
                                <div class="relative z-10 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-emerald-700 text-white flex items-center justify-center font-bold text-xs sm:text-sm shadow-xs ring-4 ring-white shrink-0" title="Tahap 3 Selesai">
                                    <i class="fas fa-check" aria-hidden="true"></i>
                                </div>
                            @elseif ($isMateriDone && $isZoomDone)
                                <div class="relative z-10 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-[#13416B] text-white flex items-center justify-center font-bold text-xs sm:text-sm shadow-md ring-4 ring-blue-100 ring-offset-2 ring-offset-white shrink-0" title="Tahap 3">
                                    3
                                </div>
                            @else
                                <div class="relative z-10 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white text-slate-600 border-2 border-slate-300 flex items-center justify-center font-bold text-xs sm:text-sm shadow-2xs ring-4 ring-white shrink-0" title="Tahap 3 Terkunci">
                                    3
                                </div>
                            @endif
                            <div data-scroll-timeline-track class="absolute top-4 sm:top-5 -bottom-8 sm:-bottom-10 left-1/2 -translate-x-1/2 w-0.5 bg-slate-200 z-0 overflow-hidden rounded-full pointer-events-none" aria-hidden="true">
                                <div data-scroll-timeline-fill class="w-full bg-[#547996] rounded-full transition-[height] duration-75 ease-out will-change-[height]" style="height: 0%;"></div>
                            </div>
                        </div>

                        {{-- Card Konten Tahap 3: Upload Screenshot Bukti Zoom + Auto-Kompresi di Browser --}}
                        <div id="bukti-presensi" data-tour="bukti-presensi"
                            x-data="{
                                showUploadForm: {{ $hasProof ? 'false' : 'true' }},
                                showProofModal: false,
                                openProofModal() { this.showProofModal = true; this.$nextTick(() => this.$refs.closeProofBtn?.focus()); },
                                closeProofModal() { this.showProofModal = false; this.$nextTick(() => this.$refs.openProofBtn?.focus()); },
                                compressing: false,
                                previewUrl: '',
                                sizeInfo: '',
                                errorMsg: '',
                                formatBytes(bytes) {
                                    if (!bytes) return '0 KB';
                                    if (bytes >= 1048576) return (bytes / 1048576).toFixed(2) + ' MB';
                                    return Math.max(1, Math.round(bytes / 1024)) + ' KB';
                                },
                                async handleFileChange(event) {
                                    const input = event.target;
                                    const file = input.files && input.files[0];
                                    this.errorMsg = '';
                                    this.sizeInfo = '';
                                    if (this.previewUrl) {
                                        URL.revokeObjectURL(this.previewUrl);
                                        this.previewUrl = '';
                                    }
                                    if (!file) return;
                                    if (!file.type.startsWith('image/')) {
                                        this.errorMsg = 'Harap pilih berkas gambar (JPG, PNG, atau WEBP).';
                                        input.value = '';
                                        return;
                                    }

                                    this.compressing = true;
                                    const origSize = file.size;

                                    try {
                                        const img = await new Promise((resolve, reject) => {
                                            const image = new Image();
                                            image.onload = () => resolve(image);
                                            image.onerror = reject;
                                            image.src = URL.createObjectURL(file);
                                        });

                                        const maxWidth = 1280;
                                        let width = img.naturalWidth || img.width;
                                        let height = img.naturalHeight || img.height;
                                        if (width > maxWidth) {
                                            height = Math.round((height * maxWidth) / width);
                                            width = maxWidth;
                                        }

                                        const canvas = document.createElement('canvas');
                                        canvas.width = width;
                                        canvas.height = height;
                                        const ctx = canvas.getContext('2d');
                                        ctx.drawImage(img, 0, 0, width, height);
                                        URL.revokeObjectURL(img.src);

                                        let blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/webp', 0.78));
                                        let ext = 'webp';
                                        let mime = 'image/webp';
                                        if (!blob || blob.type !== 'image/webp') {
                                            blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.78));
                                            ext = 'jpg';
                                            mime = 'image/jpeg';
                                        }

                                        if (blob && blob.size < origSize && typeof DataTransfer !== 'undefined') {
                                            const baseName = file.name.replace(/\.[^/.]+$/, '');
                                            const compressedFile = new File([blob], baseName + '.' + ext, { type: mime, lastModified: Date.now() });
                                            const dt = new DataTransfer();
                                            dt.items.add(compressedFile);
                                            input.files = dt.files;
                                            this.previewUrl = URL.createObjectURL(compressedFile);
                                            this.sizeInfo = 'Dikompres otomatis: ' + this.formatBytes(origSize) + ' → ' + this.formatBytes(compressedFile.size);
                                        } else {
                                            this.previewUrl = URL.createObjectURL(file);
                                            this.sizeInfo = 'Ukuran berkas: ' + this.formatBytes(origSize);
                                        }
                                    } catch (e) {
                                        this.previewUrl = URL.createObjectURL(file);
                                        this.sizeInfo = 'Ukuran berkas: ' + this.formatBytes(origSize);
                                    } finally {
                                        this.compressing = false;
                                    }
                                }
                            }"
                            class="flex-1 min-w-0 scroll-mt-6 rounded-md border border-slate-200 bg-slate-50/40 p-4 sm:p-5 lg:p-6 shadow-2xs transition-all space-y-4">
                            <div class="pb-3.5 border-b border-slate-200/80">
                                <h2 class="text-base sm:text-lg font-bold text-slate-800 leading-tight">
                                    Bukti Pendukung Presensi
                                </h2>

                                <p class="text-sm sm:text-[15px] text-slate-600 mt-1 leading-relaxed">
                                    Unggah tangkapan layar (screenshot) saat mengikuti sesi tatap muka Zoom.
                                </p>
                            </div>

                            <div class="space-y-4">
                                @if (!empty($isProofStageLocked))
                                    <div class="flex items-center gap-2.5 text-xs sm:text-sm font-medium text-slate-600">
                                        <i class="fas fa-lock text-slate-500 shrink-0" aria-hidden="true"></i>
                                        <span>
                                            @if (!$isMateriDone)
                                                Selesaikan materi dan konfirmasi presensi sesi tatap muka Zoom terlebih dahulu untuk mengunggah bukti kehadiran.
                                            @else
                                                Selesaikan konfirmasi presensi sesi tatap muka Zoom terlebih dahulu untuk mengunggah bukti kehadiran.
                                            @endif
                                        </span>
                                    </div>
                                @else
                                @if ($hasProof)
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <div class="space-y-1 min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                                                    <span>Bukti Zoom Terkumpul</span>
                                                </span>
                                                @if ($zoomProof->submitted_at)
                                                    <span class="text-xs text-slate-600">
                                                        Diunggah {{ $zoomProof->submitted_at->translatedFormat('d M Y, H:i') }} WIB
                                                    </span>
                                                @endif
                                            </div>
                                            @if (!$zoomProof->file_url)
                                                <p class="text-xs text-slate-600 leading-relaxed">
                                                    Riwayat pengumpulan bukti sudah tercatat.
                                                </p>
                                            @endif
                                        </div>

                                        @if ($zoomProof->file_url)
                                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                                <button type="button" x-ref="openProofBtn" @click="openProofModal()"
                                                    class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-4 py-2.5 rounded-md text-xs font-bold text-[#13416B] bg-white hover:bg-slate-50 border border-slate-300 shadow-2xs transition-colors cursor-pointer">
                                                    <i class="fas fa-eye text-xs" aria-hidden="true"></i>
                                                    <span>Lihat Bukti</span>
                                                </button>
                                                <button type="button" @click="showUploadForm = !showUploadForm"
                                                    :class="showUploadForm ? 'text-slate-700 bg-white border border-slate-300 hover:bg-slate-50' : 'text-white bg-[#0B5CFF] hover:bg-[#094EE0] shadow-2xs'"
                                                    class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-4 py-2.5 rounded-md text-xs font-bold transition-colors cursor-pointer">
                                                    <span x-text="showUploadForm ? 'Batal' : 'Ganti Screenshot'"></span>
                                                </button>
                                            </div>

                                            <template x-teleport="body">
                                                <div x-show="showProofModal" x-cloak
                                                    role="dialog" aria-modal="true" aria-labelledby="modal-bukti-zoom-title"
                                                    @keydown.escape.window="if (showProofModal) closeProofModal()"
                                                    class="fixed inset-0 z-[100] overflow-y-auto bg-slate-900/70 flex items-end sm:items-center justify-center p-0 sm:p-4">

                                                    <div class="fixed inset-0" @click="closeProofModal()"></div>

                                                    <div x-show="showProofModal"
                                                        x-transition:enter="transition ease-out duration-250"
                                                        x-transition:enter-start="opacity-0 translate-y-full sm:translate-y-3 sm:scale-95"
                                                        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                                        x-transition:leave="transition ease-in duration-200"
                                                        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                                        x-transition:leave-end="opacity-0 translate-y-full sm:translate-y-3 sm:scale-95"
                                                        class="relative bg-white w-full sm:max-w-3xl rounded-t-2xl sm:rounded-xl shadow-2xl border-t sm:border border-slate-200 p-4 sm:p-6 space-y-4 text-left max-h-[90vh] overflow-y-auto z-10">

                                                        <div class="sm:hidden w-12 h-1.5 bg-slate-300 rounded-full mx-auto -mt-1 mb-1" aria-hidden="true"></div>

                                                        <div class="flex items-start justify-between gap-3 pb-3 border-b border-slate-100">
                                                            <div class="min-w-0">
                                                                <h4 id="modal-bukti-zoom-title" class="text-base font-bold text-slate-800 leading-tight">Pratinjau Bukti Presensi Zoom</h4>
                                                                @if ($zoomProof->submitted_at)
                                                                    <p class="text-xs text-slate-600 mt-0.5">
                                                                        Diunggah {{ $zoomProof->submitted_at->translatedFormat('d M Y, H:i') }} WIB
                                                                    </p>
                                                                @endif
                                                            </div>
                                                            <button type="button" x-ref="closeProofBtn" @click="closeProofModal()"
                                                                aria-label="Tutup pratinjau"
                                                                class="w-11 h-11 -mr-2 -mt-2 rounded-md text-slate-500 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer shrink-0">
                                                                <i class="fas fa-times text-base" aria-hidden="true"></i>
                                                            </button>
                                                        </div>

                                                        <div class="rounded-md border border-slate-200 bg-slate-100 overflow-hidden flex items-center justify-center">
                                                            <template x-if="showProofModal">
                                                                <img src="{{ $zoomProof->file_url }}"
                                                                    alt="Bukti tangkapan layar mengikuti sesi Zoom"
                                                                    width="1280" height="720" decoding="async"
                                                                    class="w-full max-h-[65vh] object-contain">
                                                            </template>
                                                        </div>

                                                        <div class="pt-1 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5">
                                                            <a href="{{ $zoomProof->file_url }}" target="_blank" rel="noopener noreferrer"
                                                                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 rounded-md text-xs sm:text-sm font-semibold text-[#13416B] bg-white hover:bg-slate-50 border border-slate-300 transition-colors">
                                                                <i class="fas fa-external-link-alt text-xs" aria-hidden="true"></i>
                                                                <span>Buka di Tab Baru</span>
                                                            </a>
                                                            <button type="button" @click="closeProofModal()"
                                                                class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-md text-xs sm:text-sm font-bold text-white bg-[#0B5CFF] hover:bg-[#094EE0] transition-colors cursor-pointer">
                                                                Tutup
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                        @endif
                                    </div>
                                @endif

                                <form x-show="showUploadForm" x-cloak
                                      action="{{ route('user.course.section.upload-zoom-proof', ['slug' => $courseSlug, 'sectionId' => $sectionId]) }}"
                                      method="POST"
                                      enctype="multipart/form-data"
                                      class="space-y-3.5 {{ $hasProof ? 'pt-4 border-t border-slate-200/80' : '' }}">
                                    @csrf

                                    <div class="space-y-2">
                                        <label for="proof-file-input" class="block text-xs sm:text-sm font-bold text-slate-700">
                                            Pilih Screenshot Bukti Mengikuti Zoom <span class="text-rose-600">*</span>
                                        </label>
                                        <input id="proof-file-input"
                                               type="file"
                                               name="proof_file"
                                               accept="image/jpeg,image/png,image/webp"
                                               required
                                               @change="handleFileChange($event)"
                                               class="block w-full text-xs sm:text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs sm:file:text-sm file:font-bold file:bg-[#13416B] file:text-white hover:file:bg-[#0f3354] border border-slate-300 rounded-md p-1.5 bg-white cursor-pointer">
                                        <p class="text-[11px] sm:text-xs text-slate-600">
                                            Format JPG, PNG, atau WEBP.
                                        </p>
                                        <template x-if="errorMsg">
                                            <p class="text-xs font-semibold text-rose-700" role="alert" x-text="errorMsg"></p>
                                        </template>
                                        <template x-if="compressing">
                                            <p class="text-xs font-semibold text-[#13416B]" role="status">Sedang mengompres gambar...</p>
                                        </template>
                                        <template x-if="previewUrl && !compressing">
                                            <div class="flex items-center gap-3 p-2.5 rounded-md bg-emerald-50/70 border border-emerald-200">
                                                <img :src="previewUrl" alt="Pratinjau tangkapan layar" width="56" height="56" decoding="async" class="w-14 h-14 rounded object-cover border border-emerald-200 shrink-0">
                                                <div class="min-w-0">
                                                    <p class="text-xs font-bold text-emerald-800">Siap diunggah</p>
                                                    <p class="text-xs text-emerald-700" x-text="sizeInfo"></p>
                                                </div>
                                            </div>
                                        </template>
                                    </div>

                                    <div class="flex justify-end">
                                        <button type="submit"
                                                :disabled="compressing"
                                                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-md text-xs sm:text-sm font-bold text-white bg-emerald-700 hover:bg-emerald-800 disabled:opacity-60 transition-colors shadow-2xs cursor-pointer">
                                            <i class="fas fa-upload text-xs" aria-hidden="true"></i>
                                            <span x-text="compressing ? 'Mengompres...' : '{{ $hasProof ? 'Simpan Screenshot Baru' : 'Unggah Bukti Zoom' }}'"></span>
                                        </button>
                                    </div>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                @php
                    $postTestQuestionsCount = $postTestBab ? data_get($postTestBab, 'questions', collect())->count() : 0;
                    $hasPostTestQuestions = $postTestQuestionsCount > 0;
                    $isPostTestBabLocked = !empty($isEvaluasiLocked);
                    $postTestTitle = data_get($postTestBab, 'title', ($isBimtekEvent ? 'Evaluasi Hari ke-' : 'Evaluasi Modul ') . ($sectionIndex + 1) . ': ' . $sectionName);
                @endphp

                <div class="relative flex items-start gap-3.5 sm:gap-5">
                    <div class="relative w-8 sm:w-10 shrink-0 flex flex-col items-center select-none">
                        @if ($isEvaluasiDone)
                            <div class="relative z-10 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-emerald-700 text-white flex items-center justify-center font-bold text-xs sm:text-sm shadow-xs ring-4 ring-white shrink-0" title="Evaluasi Selesai">
                                <i class="fas fa-check" aria-hidden="true"></i>
                            </div>
                        @elseif (!$isPostTestBabLocked)
                            <div class="relative z-10 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-[#13416B] text-white flex items-center justify-center font-bold text-xs sm:text-sm shadow-md ring-4 ring-blue-100 ring-offset-2 ring-offset-white shrink-0" title="Tahap Evaluasi (Saat Ini)">
                                {{ $hasZoom ? 4 : 2 }}
                            </div>
                        @else
                            <div class="relative z-10 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white text-slate-600 border-2 border-slate-300 flex items-center justify-center font-bold text-xs sm:text-sm shadow-2xs ring-4 ring-white shrink-0" title="{{ $evaluasiLockReason ?? 'Tahap Terkunci' }}">
                                {{ $hasZoom ? 4 : 2 }}
                            </div>
                        @endif
                    </div>

                    @php
                        $secEvalGraded = $currentEvalType === 'pilgan'
                            ? !empty($evalResult)
                            : (($evalResult?->grading_status ?? '') === 'PUBLISHED');
                        $secEvalPassed = $secEvalGraded && (bool) ($evalResult?->is_passed ?? false);
                        $secEvalStatus = null;
                        if ($isEvaluasiDone) {
                            if ($secEvalGraded && $secEvalPassed) {
                                $secEvalStatus = ['label' => 'Lulus', 'icon' => 'fa-check-circle', 'color' => 'text-emerald-300'];
                            } elseif ($secEvalGraded && !$secEvalPassed) {
                                $secEvalStatus = ['label' => $currentEvalType === 'pilgan' ? 'Belum Lulus' : 'Perlu Revisi', 'icon' => 'fa-exclamation-circle', 'color' => 'text-rose-300'];
                            } else {
                                $secEvalStatus = ['label' => 'Menunggu Penilaian', 'icon' => 'fa-clock', 'color' => 'text-amber-300'];
                            }
                        }
                    @endphp
                    <div id="evaluasi-modul" data-tour="evaluasi"
                        x-data="{
                            showStartEvalModal: false,
                            openEvalModal() { this.showStartEvalModal = true; this.$nextTick(() => this.$refs.closeEvalBtn?.focus()); },
                            closeEvalModal() { this.showStartEvalModal = false; this.$nextTick(() => this.$refs.openEvalBtn?.focus()); }
                        }"
                        class="flex-1 min-w-0 scroll-mt-6 rounded-md border border-[#0f3354] bg-[#13416B] text-white p-4 sm:px-6 sm:py-5 lg:px-7 lg:py-6 shadow-sm hover:shadow-md transition-all relative overflow-hidden">
                        <div class="flex flex-row items-end justify-between gap-6 lg:gap-8">
                            <div class="flex-1 min-w-0 sm:py-1 space-y-4">
                                <div>
                                    <div class="flex items-start justify-between gap-3">
                                        <h2 class="text-base sm:text-lg lg:text-xl font-bold text-white leading-tight max-w-full lg:max-w-[85%]">
                                            {{ $isBimtekEvent ? 'Evaluasi Agenda ke-' . ($sectionIndex + 1) : 'Evaluasi Modul ' . ($sectionIndex + 1) }}
                                        </h2>
                                        @if ($secEvalStatus)
                                            <span class="sm:absolute sm:top-3 sm:right-4 lg:top-3.5 lg:right-5 inline-flex items-center gap-1.5 text-xs sm:text-[13px] font-semibold {{ $secEvalStatus['color'] }} shrink-0 whitespace-nowrap">
                                                <i class="fas {{ $secEvalStatus['icon'] }} text-xs" aria-hidden="true"></i>
                                                <span>{{ $secEvalStatus['label'] }}</span>
                                            </span>
                                        @endif
                                    </div>

                                    <p class="text-sm sm:text-[15px] text-white/90 mt-1.5 leading-relaxed max-w-full lg:max-w-[90%]">
                                        Selesaikan evaluasi pembelajaran pada {{ $isBimtekEvent ? 'hari ini' : 'modul ini' }} untuk menguji pemahaman dan capaian pembelajaran Anda.
                                    </p>
                                </div>

                            @if ($adminDriveLink && $currentEvalType !== 'upload')
                                <div class="p-3.5 rounded-md bg-[#EBF3FA] border border-[#C5DBEE] shadow-2xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-md bg-[#13416B] text-white flex items-center justify-center shrink-0 shadow-2xs text-base">
                                            <i class="fab fa-google-drive" aria-hidden="true"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs sm:text-sm font-bold text-[#13416B]">Folder Google Drive Tugas dari Penyelenggara</p>
                                            <p class="text-xs text-slate-600 mt-0.5">Akses folder Drive panitia untuk unduh lembar kerja atau kumpulkan berkas tambahan.</p>
                                        </div>
                                    </div>

                                    <a href="{{ $adminDriveLink }}" target="_blank" rel="noopener noreferrer"
                                        class="inline-flex items-center gap-2 min-h-[44px] px-3.5 py-2 rounded-md text-xs font-bold text-white bg-[#13416B] hover:bg-[#0f3354] transition-all shadow-xs shrink-0 whitespace-nowrap cursor-pointer">
                                        <i class="fab fa-google-drive" aria-hidden="true"></i>
                                        <span>Buka Folder Drive</span>
                                        <i class="fas fa-external-link-alt text-[10px] ml-0.5" aria-hidden="true"></i>
                                    </a>
                                </div>
                            @endif

                            @if ($postTestBab && in_array($currentEvalType, ['uraian', 'upload', 'pilgan']))
                                @php
                                    $evalDoneLabel = match ($currentEvalType) {
                                        'uraian' => 'Lihat Jawaban',
                                        'upload' => 'Lihat Lembar Tugas',
                                        default  => 'Lihat Hasil',
                                    };
                                    $evalStartLabel = match ($currentEvalType) {
                                        'upload' => 'Buka Lembar Tugas',
                                        default  => 'Mulai Evaluasi',
                                    };
                                @endphp
                                <div class="pt-1 flex flex-wrap items-center gap-3">
                                    @if ($isEvaluasiDone)
                                        <a href="{{ route('user.course.test.show', ['slug' => $courseSlug, 'postTestId' => $postTestBab->id]) }}"
                                            class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-md text-xs sm:text-sm font-bold bg-white hover:bg-slate-100 text-[#13416B] transition-all shadow-sm">
                                            <i class="fas fa-eye text-xs" aria-hidden="true"></i>
                                            <span>{{ $evalDoneLabel }}</span>
                                        </a>
                                    @elseif ($isPostTestBabLocked)
                                        <button type="button" disabled
                                            title="{{ $evaluasiLockReason ?? 'Tuntaskan tahapan sebelumnya terlebih dahulu' }}"
                                            class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-5 py-2.5 rounded-md text-xs sm:text-sm font-bold bg-white/15 text-white/90 border border-white/30 cursor-not-allowed select-none">
                                            <i class="fas fa-lock text-xs" aria-hidden="true"></i>
                                            <span>Evaluasi Terkunci</span>
                                        </button>
                                    @else
                                        <button type="button" x-ref="openEvalBtn" @click="openEvalModal()"
                                            class="inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2.5 rounded-md text-xs sm:text-sm font-bold bg-amber-400 hover:bg-amber-300 text-slate-900 shadow-sm transition-all cursor-pointer">
                                            <i class="fas {{ $currentEvalType === 'upload' ? 'fa-file-alt' : 'fa-play' }} text-xs" aria-hidden="true"></i>
                                            <span>{{ $evalStartLabel }}</span>
                                        </button>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <div class="hidden sm:flex sm:shrink-0 items-end justify-center self-end -mb-6 sm:-mb-6 lg:-mb-7">
                            <img src="{{ asset('images/modul_ilustrasi.webp') }}"
                                alt=""
                                width="1358" height="1158" loading="lazy" decoding="async"
                                class="sm:h-40 md:h-46 lg:h-52 w-auto object-contain object-bottom translate-y-1 select-none pointer-events-none" />
                        </div>
                    </div>

                    <template x-teleport="body">
                        <div x-show="showStartEvalModal" x-cloak
                            role="dialog" aria-modal="true" aria-labelledby="modal-evaluasi-modul-title"
                            @keydown.escape.window="if (showStartEvalModal) closeEvalModal()"
                            class="fixed inset-0 z-100 overflow-y-auto bg-slate-900/60 flex items-end sm:items-center justify-center p-0 sm:p-4">

                            <div class="fixed inset-0" @click="closeEvalModal()"></div>

                            <div x-show="showStartEvalModal"
                                x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 translate-y-full sm:translate-y-4 sm:scale-95"
                                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                x-transition:leave="transition ease-in duration-200"
                                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                x-transition:leave-end="opacity-0 translate-y-full sm:translate-y-4 sm:scale-95"
                                class="relative bg-white w-full sm:max-w-md rounded-t-2xl sm:rounded-xl shadow-2xl border-t sm:border border-slate-200 p-5 sm:p-6 space-y-4 text-left max-h-[88vh] sm:max-h-[85vh] overflow-y-auto z-10">

                                <div class="sm:hidden w-12 h-1.5 bg-slate-300 rounded-full mx-auto -mt-2 mb-2" aria-hidden="true"></div>

                                <div class="flex items-start justify-between gap-3 pb-3 border-b border-slate-100">
                                    <div class="min-w-0">
                                        <h4 id="modal-evaluasi-modul-title" class="text-base font-bold text-slate-800 leading-tight">Konfirmasi Mulai Evaluasi</h4>
                                        <p class="text-[11px] text-slate-500 mt-0.5 truncate">
                                            {{ $isBimtekEvent ? 'Evaluasi Hari ke-' . ($sectionIndex + 1) : 'Evaluasi Modul ' . ($sectionIndex + 1) }}: {{ $sectionName }}
                                        </p>
                                    </div>
                                    <button type="button" x-ref="closeEvalBtn" @click="closeEvalModal()"
                                        aria-label="Tutup dialog"
                                        class="w-11 h-11 -mr-2 -mt-2 rounded-md text-slate-500 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer shrink-0">
                                        <i class="fas fa-times text-base" aria-hidden="true"></i>
                                    </button>
                                </div>

                                <div class="bg-slate-50 border border-slate-200 rounded-md divide-y divide-slate-200/80 text-xs sm:text-[13px]">
                                    <div class="flex items-center justify-between gap-3 px-3.5 py-2.5">
                                        <span class="text-slate-600 font-medium flex items-center gap-2">
                                            <i class="fas fa-tags text-slate-500 w-4 text-center" aria-hidden="true"></i>
                                            Jenis Soal
                                        </span>
                                        <span class="font-bold text-slate-800 text-right">
                                            {{ $currentEvalType === 'uraian' ? 'Soal Uraian / Esai' : ($currentEvalType === 'upload' ? 'Penugasan Berkas Mandiri' : 'Pilihan Ganda (CBT)') }}
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between gap-3 px-3.5 py-2.5">
                                        <span class="text-slate-600 font-medium flex items-center gap-2">
                                            <i class="fas fa-list-ol text-slate-500 w-4 text-center" aria-hidden="true"></i>
                                            Jumlah Soal
                                        </span>
                                        <span class="font-bold text-slate-800 text-right">
                                            {{ $currentEvalType === 'uraian' ? ($postTestQuestionsCount ?: 2) . ' Soal Uraian' : ($currentEvalType === 'upload' ? '1 Berkas Penugasan' : $postTestQuestionsCount . ' Butir Soal') }}
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between gap-3 px-3.5 py-2.5">
                                        <span class="text-slate-600 font-medium flex items-center gap-2">
                                            <i class="fas fa-stopwatch text-slate-500 w-4 text-center" aria-hidden="true"></i>
                                            Waktu Pengerjaan
                                        </span>
                                        <span class="font-bold text-slate-800 text-right">
                                            {{ ($currentEvalType === 'pilgan' || data_get($postTestBab, 'duration', 0) > 0) ? (data_get($postTestBab, 'duration', 15) ?: 15) . ' Menit' : 'Tanpa Batas Waktu' }}
                                        </span>
                                    </div>
                                    @if (in_array($currentEvalType, ['uraian', 'upload']))
                                        <div class="flex items-center justify-between gap-3 px-3.5 py-2.5">
                                            <span class="text-slate-600 font-medium flex items-center gap-2">
                                                <i class="fas fa-user-check text-slate-500 w-4 text-center" aria-hidden="true"></i>
                                                Metode Penilaian
                                            </span>
                                            <span class="font-bold text-slate-800 text-right">
                                                Penilaian Panitia
                                            </span>
                                        </div>
                                    @elseif (data_get($postTestBab, 'passing_score', 0) > 0)
                                        <div class="flex items-center justify-between gap-3 px-3.5 py-2.5">
                                            <span class="text-slate-600 font-medium flex items-center gap-2">
                                                <i class="fas fa-bullseye text-slate-500 w-4 text-center" aria-hidden="true"></i>
                                                Ambang Batas (KKM)
                                            </span>
                                            <span class="font-bold text-slate-800 text-right">
                                                {{ data_get($postTestBab, 'passing_score') }} Poin
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                                    {{ $currentEvalType === 'upload'
                                        ? 'Anda akan diarahkan ke halaman penugasan berkas untuk mengunduh berkas soal dan mengunggah hasil pengerjaan Anda.'
                                        : 'Apakah Anda yakin ingin memulai pengerjaan evaluasi sekarang? Pastikan koneksi internet stabil sebelum melanjutkan.' }}
                                </p>

                                <div class="pt-1 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5">
                                    <button type="button" @click="closeEvalModal()"
                                        class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-md text-xs sm:text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 transition-colors cursor-pointer">
                                        Batal
                                    </button>
                                    <a href="{{ $postTestBab ? route('user.course.test.show', ['slug' => $courseSlug, 'postTestId' => $postTestBab->id]) : '#' }}"
                                        class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-md text-xs sm:text-sm font-bold bg-[#0B5CFF] hover:bg-[#094EE0] text-white shadow-sm transition-all">
                                        <i class="fas {{ $currentEvalType === 'upload' ? 'fa-file-alt' : 'fa-play' }} text-xs" aria-hidden="true"></i>
                                        <span>{{ $currentEvalType === 'upload' ? 'Ya, Buka Lembar Tugas' : 'Ya, Kerjakan Sekarang' }}</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            </div>

            <div class="w-full lg:w-72 xl:w-80 shrink-0 order-1 lg:order-2">
                <div class="lg:sticky lg:top-6 rounded-md border border-slate-200 bg-slate-50/70 p-4 sm:p-5 shadow-2xs">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-200/90">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-list-check text-[#13416B] text-xs" aria-hidden="true"></i>
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-700">On This Page</span>
                        </div>
                        <button type="button" onclick="window.startSectionTour && window.startSectionTour()"
                            class="inline-flex items-center gap-1.5 min-h-[44px] px-3 py-2 text-xs font-bold text-slate-700 bg-white hover:bg-slate-100 hover:text-[#13416B] border border-slate-200 rounded-md transition-all shadow-2xs cursor-pointer shrink-0">
                            <i class="fas fa-route text-[#13416B] text-xs" aria-hidden="true"></i>
                            <span>Panduan</span>
                        </button>
                    </div>

                    <div class="py-3 border-b border-slate-200/70">
                        <div class="flex items-center justify-between text-[11px] font-semibold text-slate-600 mb-1.5">
                            <span>Progres Agenda</span>
                            <span class="font-bold {{ $progressPercent === 100 ? 'text-emerald-700' : 'text-[#13416B]' }}">{{ $progressPercent }}%</span>
                        </div>
                        <div class="w-full h-1.5 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full {{ $progressPercent === 100 ? 'bg-emerald-700' : 'bg-[#13416B]' }} transition-all duration-300 rounded-full"
                                style="width: {{ $progressPercent }}%"></div>
                        </div>
                    </div>

                    <nav aria-label="Daftar aktivitas agenda" class="space-y-1.5 pt-3">
                        <a href="#pembelajaran-mandiri"
                            class="group flex items-start gap-2.5 min-h-[44px] p-2.5 rounded-md hover:bg-white hover:shadow-2xs transition-all border border-transparent hover:border-slate-200">
                            <div class="mt-0.5 shrink-0">
                                <div class="w-5 h-5 rounded-full {{ $isMateriDone ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }} flex items-center justify-center text-[10px] font-bold">
                                    1
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="font-bold text-xs text-slate-800 group-hover:text-[#13416B] transition-colors leading-snug">
                                    Pembelajaran Mandiri
                                </p>
                                <p class="text-[11px] {{ $isMateriDone ? 'text-emerald-700 font-semibold' : 'text-slate-600' }} mt-0.5">
                                    {{ $completedContentsCount }}/{{ $totalCount }} materi selesai
                                </p>
                            </div>
                        </a>

                        @if ($hasZoom)
                            <a href="#sesi-zoom"
                                class="group flex items-start gap-2.5 min-h-[44px] p-2.5 rounded-md hover:bg-white hover:shadow-2xs transition-all border border-transparent hover:border-slate-200">
                                <div class="mt-0.5 shrink-0">
                                    <div class="w-5 h-5 rounded-full {{ $isZoomDone ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }} flex items-center justify-center text-[10px] font-bold">
                                        2
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="font-bold text-xs text-slate-800 group-hover:text-[#13416B] transition-colors leading-snug">
                                        Sesi Tatap Muka Online
                                    </p>
                                    <p class="text-[11px] {{ $isZoomDone ? 'text-emerald-700 font-semibold' : ($isPresensiOpen ? 'text-[#0B5CFF] font-semibold' : 'text-slate-600') }} mt-0.5">
                                        {{ $isZoomDone ? 'Presensi terverifikasi' : ($isPresensiOpen ? 'Presensi dibuka' : (($isPresensiEnded ?? $isZoomEnded) ? 'Presensi berakhir' : 'Belum dibuka')) }}
                                    </p>
                                </div>
                            </a>

                            <a href="#bukti-presensi"
                                class="group flex items-start gap-2.5 min-h-[44px] p-2.5 rounded-md hover:bg-white hover:shadow-2xs transition-all border border-transparent hover:border-slate-200">
                                <div class="mt-0.5 shrink-0">
                                    <div class="w-5 h-5 rounded-full {{ $hasProof ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }} flex items-center justify-center text-[10px] font-bold">
                                        3
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="font-bold text-xs text-slate-800 group-hover:text-[#13416B] transition-colors leading-snug">
                                        Bukti Pendukung Presensi
                                    </p>
                                    <p class="text-[11px] {{ $hasProof ? 'text-emerald-700 font-semibold' : 'text-slate-600' }} mt-0.5">
                                        {{ $hasProof ? 'Screenshot sudah diunggah' : 'Belum diunggah' }}
                                    </p>
                                </div>
                            </a>
                        @endif

                        <a href="#evaluasi-modul"
                            class="group flex items-start gap-2.5 min-h-[44px] p-2.5 rounded-md hover:bg-white hover:shadow-2xs transition-all border border-transparent hover:border-slate-200">
                            <div class="mt-0.5 shrink-0">
                                <div class="w-5 h-5 rounded-full {{ $isEvaluasiDone ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }} flex items-center justify-center text-[10px] font-bold">
                                    {{ $hasZoom ? 4 : 2 }}
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="font-bold text-xs text-slate-800 group-hover:text-[#13416B] transition-colors leading-snug">
                                    {{ $isBimtekEvent ? 'Evaluasi Agenda ke-' . ($sectionIndex + 1) : 'Evaluasi Modul ' . ($sectionIndex + 1) }} ({{ $currentEvalType === 'uraian' ? 'Uraian' : ($currentEvalType === 'upload' ? 'Penugasan Berkas' : 'Pilihan Ganda') }})
                                </p>
                                <p class="text-[11px] {{ $isEvaluasiDone ? 'text-emerald-700 font-semibold' : 'text-slate-600' }} mt-0.5">
                                    {{ $isEvaluasiDone ? 'Selesai dikerjakan' : 'Belum selesai' }}
                                </p>
                            </div>
                        </a>
                    </nav>
                </div>
            </div>

        </div>
        </div>

    </div>

    @push('scripts')
        @include('lms::user.course.partials.guide-assets')
        <script>
            (function () {
                const PAGE = 'section_agenda_{{ $sectionId }}';
                const STEPS = [
                    {
                        element: '[data-tour="pembelajaran-mandiri"]',
                        popover: {
                            title: 'Tahap 1: Pembelajaran Mandiri',
                            description: 'Pelajari seluruh <strong>materi pembelajaran</strong> secara mandiri hingga selesai. Tuntaskan semua materi untuk membuka akses <strong>tahap berikutnya</strong>.',
                            side: 'bottom',
                            align: 'start',
                        },
                    },
                    @if ($hasZoom)
                    {
                        element: '[data-tour="zoom"]',
                        popover: {
                            title: 'Tahap 2: Sesi Tatap Muka Online',
                            description: 'Ikuti <strong>sesi Zoom interaktif</strong> sesuai jadwal dengan menekan <strong>Masuk Tatap Muka</strong>, lalu tekan <strong>Konfirmasi Kehadiran</strong> untuk mencatat presensi Anda.',
                            side: 'bottom',
                            align: 'start',
                        },
                    },
                    {
                        element: '[data-tour="bukti-presensi"]',
                        popover: {
                            title: 'Tahap 3: Bukti Pendukung Presensi',
                            description: 'Unggah <strong>screenshot bukti kehadiran Zoom</strong> (JPG, PNG, atau WEBP) langsung melalui formulir unggah di halaman ini.',
                            side: 'bottom',
                            align: 'start',
                        },
                    },
                    @endif
                    {
                        element: '[data-tour="evaluasi"]',
                        popover: {
                            title: '{{ $hasZoom ? "Tahap 4: " : "Tahap 2: " }}{{ $isBimtekEvent ? "Evaluasi Agenda ke-" . ($sectionIndex + 1) : "Evaluasi Modul " . ($sectionIndex + 1) }}',
                            description: '{!! addslashes($currentEvalType === "uraian"
                                ? "Jawab <strong>pertanyaan studi kasus</strong> pada formulir jawaban. Evaluasi terbuka otomatis setelah seluruh <strong>materi mandiri tuntas</strong>."
                                : ($currentEvalType === "upload"
                                    ? "Unduh <strong>lembar soal penugasan</strong>, kerjakan studi kasus, lalu unggah <strong>dokumen jawaban</strong> (PDF/DOCX/ZIP) sebelum batas waktu."
                                    : "Kerjakan butir soal <strong>pilihan ganda</strong> dan raih nilai di atas <strong>KKM kelulusan</strong> untuk menuntaskan evaluasi ini.")) !!}',
                            side: 'top',
                            align: 'start',
                        },
                    },
                ];

                window.startSectionTour = function () {
                    window.dispatchEvent(new CustomEvent('guide-start', { detail: { page: PAGE } }));
                    window.SirenataTour.start(PAGE, STEPS);
                };

                document.addEventListener('DOMContentLoaded', function () {
                    window.SirenataTour.autoStart(PAGE, STEPS);
                });
            })();
        </script>
    @endpush

</x-dashboard::layouts.dashboard>
