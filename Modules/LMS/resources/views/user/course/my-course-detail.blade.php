@php
    $eventTitle = ($isBimtekEvent ?? false) && !empty($activeBimtek)
        ? $activeBimtek->display_event_name
        : (data_get($course, 'course_name') ?? data_get($course, 'name', 'Course'));
    $waveSubtitle = ($isBimtekEvent ?? false) && !empty($activeBimtek)
        ? $activeBimtek->formatted_wave_subtitle
        : null;
@endphp
<x-dashboard::layouts.dashboard
    title="Kursus Saya | {{ $eventTitle }} | SIRENATA">

    @push('styles')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Kalam:wght@400;700&family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
    @endpush

    <div class="px-0 py-2 sm:px-8 sm:py-6 lg:px-10 xl:px-12 max-w-full mx-auto">

        <nav class="flex mb-2 sm:mb-4 mt-0 sm:mt-4" aria-label="Breadcrumb">
            <ol class="flex items-center flex-wrap gap-y-1 gap-x-1.5 sm:gap-x-2 min-w-0 max-w-full">
                <li class="shrink-0">
                    <a href="{{ route('user.course.my-course') }}"
                        class="inline-flex items-center min-h-[44px] py-2 text-xs sm:text-sm font-medium text-slate-600 hover:text-[#13416B] transition-colors whitespace-nowrap">
                        Kursus Saya
                    </a>
                </li>
                <li class="min-w-0">
                    <div class="flex items-center gap-1.5 sm:gap-2 min-w-0">
                        <i class="fas fa-chevron-right text-slate-500 text-[9px] sm:text-[10px] shrink-0" aria-hidden="true"></i>
                        <span class="block text-xs sm:text-sm font-semibold text-slate-800 leading-snug truncate max-w-[190px] sm:max-w-[340px] md:max-w-[480px]" title="{{ $eventTitle }}">
                            {{ $eventTitle }}
                        </span>
                    </div>
                </li>
            </ol>
        </nav>

        @php
            $thumbnailUrl = data_get($course, 'thumbnail_url');
            $courseName = data_get($course, 'course_name') ?? data_get($course, 'name', 'Course');
            $courseSlug = data_get($course, 'slug') ?? request()->route('slug');
            $courseId = data_get($course, 'id') ?? data_get($course, 'course_id');
            $sectionsList = data_get($course, 'sections', []);
            $totalSections = count($sectionsList);

            if (empty($thumbnailUrl)) {
                $encodedName = urlencode($courseName);
                $thumbnailUrl = "https://ui-avatars.com/api/?name={$encodedName}&background=eff6ff&color=1e3a8a&size=512&font-size=0.33&bold=true";
            }

            $formatIndoDateRange = function ($start, $end) {
                $s = \Carbon\Carbon::parse($start)->locale('id');
                $e = \Carbon\Carbon::parse($end)->locale('id');
                if ($s->format('Y-m') === $e->format('Y-m')) {
                    return $s->isoFormat('D') . ' - ' . $e->isoFormat('D MMMM Y');
                }
                if ($s->format('Y') === $e->format('Y')) {
                    return $s->isoFormat('D MMM') . ' - ' . $e->isoFormat('D MMMM Y');
                }
                return $s->isoFormat('D MMMM Y') . ' - ' . $e->isoFormat('D MMMM Y');
            };

            if ($activeBimtek && $activeBimtek->start_date && $activeBimtek->end_date) {
                $formattedPeriod = $formatIndoDateRange($activeBimtek->start_date, $activeBimtek->end_date);
            }

            $formattedEvaluationPeriod = $formattedEvaluationPeriod ?? null;
            if ($activeBimtek) {
                $evalStart = $activeBimtek->assessment_start_at ?? $activeBimtek->end_date;
                $evalEnd   = $activeBimtek->assessment_end_at ?? ($activeBimtek->end_date ? \Carbon\Carbon::parse($activeBimtek->end_date)->addDays(3) : null);
                if ($evalStart && $evalEnd) {
                    $formattedEvaluationPeriod = $formatIndoDateRange($evalStart, $evalEnd);
                }
            }

            $now = now();
            $execStartObj = ($activeBimtek && $activeBimtek->start_date) ? \Carbon\Carbon::parse($activeBimtek->start_date)->startOfDay() : null;
            $execEndObj   = ($activeBimtek && $activeBimtek->end_date) ? \Carbon\Carbon::parse($activeBimtek->end_date)->endOfDay() : null;

            $rawEvalStart = $activeBimtek ? ($activeBimtek->assessment_start_at ?? $activeBimtek->end_date) : null;
            $rawEvalEnd   = $activeBimtek ? ($activeBimtek->assessment_end_at ?? ($activeBimtek->end_date ? \Carbon\Carbon::parse($activeBimtek->end_date)->addDays(3) : null)) : null;
            $evalStartObj = $rawEvalStart ? \Carbon\Carbon::parse($rawEvalStart)->startOfDay() : null;
            $evalEndObj   = $rawEvalEnd ? \Carbon\Carbon::parse($rawEvalEnd)->endOfDay() : null;

            $isExecPeriodActive = $execStartObj && $execEndObj && $now->between($execStartObj, $execEndObj);
            $isEvalPeriodActive = $evalStartObj && $evalEndObj && $now->between($evalStartObj, $evalEndObj);

            $evalDividerDate = null;
            if ($evalStartObj && $evalEndObj) {
                $evalDividerDate = $evalStartObj->isSameDay($evalEndObj)
                    ? $evalStartObj->locale('id')->isoFormat('D MMMM Y')
                    : $formattedEvaluationPeriod;
            }

            $totalBimtekDays = $totalSections;
            if ($isBimtekEvent && $execStartObj && $execEndObj) {
                if ($evalStartObj && $evalEndObj) {
                    if ($evalStartObj->lessThanOrEqualTo($execEndObj)) {
                        $totalBimtekDays = (int) $execStartObj->diffInDays($evalEndObj->copy()->startOfDay()) + 1;
                    } else {
                        $totalBimtekDays = ((int) $execStartObj->diffInDays($execEndObj->copy()->startOfDay()) + 1)
                            + ((int) $evalStartObj->diffInDays($evalEndObj->copy()->startOfDay()) + 1);
                    }
                } else {
                    $totalBimtekDays = (int) $execStartObj->diffInDays($execEndObj->copy()->startOfDay()) + 1;
                }
            }

            $hasZoom = (bool) ($activeBimtek && $activeBimtek->zoom_url);
            $sectionProofs = $sectionProofs ?? [];
            $microTotal = 0;
            $microCompleted = 0;

            foreach ($sectionsList as $sec) {
                $secId = data_get($sec, 'id') ?? data_get($sec, 'section_id');
                $secContents = data_get($sec, 'section_contents', []) ?: data_get($sec, 'contents', []);
                $secTotalCount = count($secContents);
                $secDoneCount = data_get($sec, 'completed_count', 0);
                $secContentDone = data_get($sec, 'is_content_completed', $secTotalCount === 0 || $secDoneCount === $secTotalCount);
                $secPostTest = data_get($sec, 'post_test_bab');
                $secPostTestDone = data_get($sec, 'is_post_test_bab_completed', true);

                $secZoomDone = (bool) data_get($sec, 'is_zoom_attended', $isZoomAttended);
                if ($isBimtekEvent && $hasZoom) {
                    $microTotal++;
                    if ($secZoomDone) {
                        $microCompleted++;
                    }
                }

                $microTotal++;
                if ($secContentDone) {
                    $microCompleted++;
                }

                if ($isBimtekEvent && $hasZoom) {
                    $microTotal++;
                    if (!empty($sectionProofs[$secId])) {
                        $microCompleted++;
                    }
                }

                if ($secPostTest) {
                    $microTotal++;
                    if ($secPostTestDone) {
                        $microCompleted++;
                    }
                }
            }

            if ($evaluasiAkhir) {
                $microTotal++;
                if ($isEvaluasiAkhirCompleted) {
                    $microCompleted++;
                }
            }

            if ($isBimtekEvent) {
                $microTotal++;
                if ($isEvaluasiNarasumberCompleted) {
                    $microCompleted++;
                }
            }

            $currentProgress = $microTotal > 0 ? (int) round(($microCompleted / $microTotal) * 100) : 0;
            if ($isCourseAlreadyFinished) {
                $currentProgress = 100;
                $microCompleted = $microTotal;
            }
            $progressBarClass = $currentProgress >= 100 ? 'bg-emerald-600' : 'bg-[#547996]';
        @endphp

        @php
            $courseDescription = trim((string) data_get($course, 'description', ''));
            $progressBarClass = $currentProgress >= 100 ? 'bg-emerald-600' : 'bg-[#0B5CFF]';
        @endphp

        <header class="bg-white rounded-none sm:rounded-xl border-y border-x-0 sm:border border-slate-200 p-4 sm:p-6 mb-6">
            <div class="flex flex-col md:flex-row gap-5 lg:gap-7 items-start">
                {{-- Thumbnail bersih tanpa overlay video palsu atau blur mengambang --}}
                <div class="w-full md:w-64 lg:w-72 shrink-0 rounded-lg overflow-hidden bg-slate-100 aspect-video md:aspect-[16/10] border border-slate-200">
                    <img src="{{ $thumbnailUrl }}"
                        alt="{{ $courseName }}"
                        width="640"
                        height="400"
                        fetchpriority="high"
                        decoding="async"
                        class="w-full h-full object-cover" />
                </div>

                <div class="flex-1 min-w-0 w-full flex flex-col justify-between self-stretch gap-4">
                    <div class="space-y-2">
                        {{-- Baris metadata nyata: Gelombang + Durasi --}}
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs sm:text-sm">
                            @if ($waveSubtitle)
                                <span class="font-bold text-[#13416B] leading-none" style="font-family: 'Kalam', cursive;">
                                    {{ $waveSubtitle }}
                                </span>
                                <span class="text-slate-300" aria-hidden="true">|</span>
                            @endif

                            <span class="inline-flex items-center gap-1.5 text-slate-600 font-medium tabular-nums">
                                <i class="far fa-clock text-[11px] text-slate-400" aria-hidden="true"></i>
                                <span>{{ $isBimtekEvent ? $totalBimtekDays . ' Hari' : $totalSections . ' Modul' }}</span>
                            </span>
                        </div>

                        <h1 class="text-xl sm:text-2xl lg:text-[26px] font-medium text-slate-900 tracking-wide leading-snug" style="font-family: 'Oswald', sans-serif;">
                            {{ $eventTitle }}
                        </h1>

                        @if ($courseDescription !== '')
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed max-w-3xl">
                                {{ $courseDescription }}
                            </p>
                        @endif
                    </div>

                    {{-- Baris Progres Pembelajaran --}}
                    <div data-tour="progres" class="w-full pt-3.5 border-t border-slate-100">
                        <div class="flex justify-between items-baseline gap-2 mb-1.5 text-xs">
                            <span class="font-semibold text-slate-700">
                                {{ $isWaitingForStart ? 'Status Pelatihan' : 'Progres Pembelajaran' }}
                            </span>
                            <span class="font-semibold tabular-nums {{ $isWaitingForStart ? 'text-amber-700' : ($currentProgress >= 100 ? 'text-emerald-700' : 'text-[#0B5CFF]') }}">
                                {{ $isWaitingForStart ? 'Menunggu Pelaksanaan' : $currentProgress . '%' }}
                            </span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden"
                            role="progressbar"
                            aria-valuenow="{{ $isWaitingForStart ? 0 : $currentProgress }}"
                            aria-valuemin="0"
                            aria-valuemax="100"
                            aria-label="Progres pembelajaran {{ $eventTitle }}">
                            <div class="{{ $progressBarClass }} h-full rounded-full transition-all duration-500"
                                style="width: {{ $isWaitingForStart ? 0 : $currentProgress }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        @php
            $reqAgendas = [];
            $reqPrevDone = true;

            foreach ($sectionsList as $reqIdx => $reqSec) {
                $reqSecId = data_get($reqSec, 'id') ?? data_get($reqSec, 'section_id');
                $reqRawName = data_get($reqSec, 'name', '');
                $reqCleanName = trim((string) preg_replace('/^(modul|hari|agenda)\s*\d+\s*[:\-–]\s*/i', '', $reqRawName));
                $reqSecTitle = $reqCleanName !== '' ? $reqCleanName : ($reqRawName ?: (($isBimtekEvent ? 'Agenda ke-' : 'Modul ke-') . ($reqIdx + 1)));

                $reqContents = data_get($reqSec, 'section_contents', []) ?: data_get($reqSec, 'contents', []);
                $reqContentTotal = count($reqContents);
                $reqContentDoneCount = data_get($reqSec, 'completed_count', 0);
                $reqContentDone = (bool) data_get($reqSec, 'is_content_completed', $reqContentTotal === 0 || $reqContentDoneCount === $reqContentTotal);

                $reqPostTest = data_get($reqSec, 'post_test_bab');
                $reqPostTestDone = (bool) data_get($reqSec, 'is_post_test_bab_completed', true);
                $reqHasProof = !empty($sectionProofs[$reqSecId]);

                $stagesTotal = 0;
                $stagesDone = 0;

                $reqZoomDone = (bool) data_get($reqSec, 'is_zoom_attended', $isZoomAttended);
                if ($isBimtekEvent && $hasZoom) {
                    $stagesTotal++;
                    if ($reqZoomDone) {
                        $stagesDone++;
                    }
                }
                $stagesTotal++;
                if ($reqContentDone) {
                    $stagesDone++;
                }
                if ($isBimtekEvent && $hasZoom) {
                    $stagesTotal++;
                    if ($reqHasProof) {
                        $stagesDone++;
                    }
                }
                if ($reqPostTest) {
                    $stagesTotal++;
                    if ($reqPostTestDone) {
                        $stagesDone++;
                    }
                }

                $reqSecCompleted = $isCourseAlreadyFinished || ($stagesTotal > 0 && $stagesDone >= $stagesTotal);
                if ($isCourseAlreadyFinished) {
                    $stagesDone = $stagesTotal;
                }
                $reqSecUnlockedCheck = (bool) data_get($reqSec, 'is_section_completed', $reqContentDone && $reqPostTestDone);
                $reqSecLocked = $isWaitingForStart || ($canReviewAll ? false : (bool) data_get($reqSec, 'is_locked', !$reqPrevDone));
                $reqSecDateLocked = (bool) data_get($reqSec, 'is_date_locked', false);
                $reqSecDateShort = data_get($reqSec, 'scheduled_date_short');
                $reqSecLockReason = data_get($reqSec, 'lock_reason') ?: 'Agenda ini belum dibuka.';

                $reqAgendas[] = [
                    'id'             => $reqSecId,
                    'number'         => $reqIdx + 1,
                    'label'          => ($isBimtekEvent ? 'Agenda ke-' : 'Modul ke-') . ($reqIdx + 1),
                    'title'          => $reqSecTitle,
                    'stages_done'    => $stagesDone,
                    'stages_total'   => $stagesTotal,
                    'is_completed'   => $reqSecCompleted,
                    'is_locked'      => $reqSecLocked,
                    'is_date_locked' => $reqSecDateLocked,
                    'date_short'     => $reqSecDateShort,
                    'lock_reason'    => $reqSecLockReason,
                ];

                $reqPrevDone = $reqSecUnlockedCheck;
            }

            $reqTotal = count($reqAgendas)
                + ($evaluasiAkhir ? 1 : 0)
                + ($isBimtekEvent ? 1 : 0);
            $reqDone = collect($reqAgendas)->where('is_completed', true)->count()
                + ($evaluasiAkhir && $isEvaluasiAkhirCompleted ? 1 : 0)
                + ($isBimtekEvent && $isEvaluasiNarasumberCompleted ? 1 : 0);

            $timelineSteps = ($isBimtekEvent && $activeBimtek) ? ($activeBimtek->timeline_steps ?? []) : [];
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6 items-start">

            <div class="order-2 lg:order-1 lg:col-span-2 space-y-4 sm:space-y-6">

                <section id="agenda-pelaksanaan" aria-labelledby="linimasa-heading"
                    class="bg-white rounded-none sm:rounded-xl border-y border-x-0 sm:border border-slate-200 p-4 pb-6 sm:p-6 scroll-mt-6">

                    <div
                        class="flex items-center justify-between mb-5 sm:mb-6 pb-4 border-b border-slate-100 gap-3 sm:gap-4">
                        <div class="min-w-0">
                            <h2 id="linimasa-heading" class="text-lg sm:text-xl font-medium text-slate-900 tracking-wide leading-tight" style="font-family: 'Oswald', sans-serif;">
                                {{ $isBimtekEvent ? 'Linimasa Kegiatan' : 'Daftar Modul Pembelajaran' }}
                            </h2>
                            @if (!$isBimtekEvent)
                                <p class="text-xs sm:text-sm text-slate-600 mt-1">
                                    Pelajari seluruh materi modul secara mandiri dan bertahap sesuai kecepatan belajar Anda.
                                </p>
                            @endif
                        </div>
                        <button type="button" onclick="window.startCoursePlayerTour && window.startCoursePlayerTour()"
                            class="inline-flex items-center gap-1.5 sm:gap-2 min-h-[44px] px-3.5 py-2 text-xs sm:text-sm font-semibold text-slate-700 bg-white hover:bg-slate-50 hover:text-[#13416B] border border-slate-200 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] transition-colors cursor-pointer shrink-0">
                            <i class="fas fa-route text-xs text-[#13416B]" aria-hidden="true"></i>
                            <span>Panduan</span>
                        </button>
                    </div>

                    <div data-tour="modul" class="relative space-y-4 sm:space-y-5">
                        @php
                            $sectionProofs = $sectionProofs ?? [];
                            $isPreviousSectionDone = true;
                        @endphp

                        {{-- Garis vertikal timeline yang menyambung secara kontinu dari badge/divider pertama hingga terakhir --}}
                        @if ($totalSections > 1)
                            <div data-scroll-timeline-track class="absolute left-6 sm:left-7 top-4 sm:top-5 bottom-6 sm:bottom-7 w-px bg-slate-200 -translate-x-1/2 pointer-events-none z-0 overflow-hidden">
                                <div data-scroll-timeline-fill class="w-full bg-[#13416B] transition-[height] duration-75 ease-out will-change-[height]" style="height: 0%;"></div>
                            </div>
                        @endif

                        @forelse ($sectionsList as $index => $section)
                            @php
                                $sectionId = data_get($section, 'id') ?? data_get($section, 'section_id');
                                $rawSectionName = data_get($section, 'name', '');
                                // Hapus prefix seperti "Modul 1:", "Modul 1 -", "Hari 1:", "Agenda 1:", dll agar langsung ke judul materi
                                $cleanSectionName = preg_replace('/^(modul|hari|agenda)\s*\d+\s*[:\-–]\s*/i', '', $rawSectionName);
                                $displayTitle = !empty(trim($cleanSectionName)) ? trim($cleanSectionName) : ($rawSectionName ?: ($isBimtekEvent ? 'Agenda ' : 'Modul ') . ($index + 1));

                                $dayDate = null;
                                $scheduledDateRaw = data_get($section, 'scheduled_date');
                                try {
                                    if ($scheduledDateRaw) {
                                        $dayDate = \Carbon\Carbon::parse($scheduledDateRaw);
                                    } elseif ($activeBimtek && $activeBimtek->start_date) {
                                        $dayDate = \Carbon\Carbon::parse($activeBimtek->start_date)->addDays($index);
                                    }
                                } catch (\Exception $e) {}

                                $sectionContentsRaw = data_get($section, 'section_contents', []) ?: data_get($section, 'contents', []);
                                $totalCount = count($sectionContentsRaw);
                                $completedCount = data_get($section, 'completed_count', 0);
                                $isContentCompleted = data_get($section, 'is_content_completed', $totalCount === 0 || $completedCount === $totalCount);
                                $postTestBab = data_get($section, 'post_test_bab');
                                $isPostTestBabCompleted = data_get($section, 'is_post_test_bab_completed', true);
                                $hasZoomProof = !empty($sectionProofs[$sectionId]);
                                $isSectionCompleted = data_get($section, 'is_section_completed', $isContentCompleted && $isPostTestBabCompleted);
                                $isLocked = $canReviewAll ? false : (bool) data_get($section, 'is_locked', !$isPreviousSectionDone);
                                $isDateLocked = (bool) data_get($section, 'is_date_locked', false);
                                $scheduledDateShort = data_get($section, 'scheduled_date_short') ?: ($dayDate ? $dayDate->copy()->locale('id')->isoFormat('D MMM') : null);
                                $sectionLockReason = data_get($section, 'lock_reason') ?: ($isWaitingForStart ? 'Agenda dibuka saat periode pelaksanaan pelatihan resmi dimulai.' : 'Agenda ini belum dibuka.');
                                $hasZoom = (bool) ($activeBimtek && $activeBimtek->zoom_url);
                            @endphp

                            <div class="space-y-2">
                                @if ($isBimtekEvent && $dayDate)
                                    <div class="flex items-center gap-3 pl-[60px] sm:pl-[72px] {{ $index > 0 ? 'pt-3 sm:pt-4' : 'pt-0.5' }}">
                                        <span class="text-xs sm:text-[13px] font-semibold tabular-nums {{ $isLocked ? 'text-slate-500' : ($dayDate->isToday() ? 'text-[#13416B]' : 'text-slate-700') }}">
                                            {{ $dayDate->locale('id')->isoFormat('dddd, D MMMM Y') }}
                                        </span>
                                        @if ($dayDate->isToday())
                                            <span class="text-[11px] font-semibold text-white bg-[#0B5CFF] px-2 py-0.5 rounded shrink-0">Hari Ini</span>
                                        @endif
                                        <div class="h-px bg-slate-100 flex-1" aria-hidden="true"></div>
                                    </div>
                                @endif

                                <div class="relative flex items-start gap-3 sm:gap-4">
                                    <div class="flex flex-col w-12 sm:w-14 rounded-lg overflow-hidden shrink-0 z-[1] relative border {{ $isLocked ? 'border-slate-200 bg-slate-50' : 'border-slate-200 bg-white' }}">
                                        <div class="w-full py-1 px-1 text-center {{ $isLocked ? 'bg-slate-200/80 text-slate-600' : 'bg-[#13416B] text-white' }}">
                                            <span class="block text-[10px] sm:text-[11px] font-bold leading-none" style="font-family: 'Kalam', cursive;">
                                                {{ $isBimtekEvent ? 'Agenda' : 'Modul' }}
                                            </span>
                                        </div>
                                        <div class="w-full py-1.5 sm:py-2 flex items-center justify-center {{ $isLocked ? 'bg-slate-50 text-slate-500' : 'bg-white text-[#13416B]' }}">
                                            <span class="text-sm sm:text-base font-bold leading-none tabular-nums">{{ $index + 1 }}</span>
                                        </div>
                                    </div>

                                    <div
                                        class="flex-1 min-w-0 border {{ $isLocked ? 'border-slate-200/80 bg-slate-50/70' : 'border-slate-200 bg-white hover:border-slate-300' }} rounded-xl p-4 sm:p-5 transition-colors flex flex-col md:flex-row md:items-center justify-between gap-4">
                                        
                                        <div class="flex-1 min-w-0">
                                            <h3 class="font-semibold {{ $isLocked ? 'text-slate-600' : 'text-slate-900' }} text-sm sm:text-base leading-snug break-words line-clamp-2" title="{{ $displayTitle }}">
                                                {{ $displayTitle }}
                                            </h3>

                                            <div class="grid grid-cols-2 gap-x-4 gap-y-2 sm:flex sm:flex-wrap sm:items-center sm:gap-x-5 sm:gap-y-2 mt-3">
                                                <div class="inline-flex items-center gap-1.5 text-xs sm:text-[13px] {{ $isLocked ? 'text-slate-500' : ($isContentCompleted ? 'text-slate-800 font-medium' : 'text-slate-500') }}" title="Materi Pembelajaran">
                                                    @if ($isContentCompleted)
                                                        <span class="w-4 h-4 rounded-full border-[1.5px] border-emerald-700 bg-white text-emerald-700 flex items-center justify-center shrink-0">
                                                            <svg class="w-2.5 h-2.5" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 6.2L5 8.7L9.5 3.5"/></svg>
                                                        </span>
                                                    @else
                                                        <span class="w-4 h-4 rounded-full border-[1.5px] border-slate-300 bg-white shrink-0" aria-hidden="true"></span>
                                                    @endif
                                                    <span>{{ $isBimtekEvent ? 'Materi' : 'Materi (' . $totalCount . ' Topik)' }}</span>
                                                </div>

                                                @php
                                                    $secZoomAttended = (bool) data_get($section, 'is_zoom_attended', $isZoomAttended);
                                                @endphp
                                                @if ($isBimtekEvent && $hasZoom)
                                                    <div class="inline-flex items-center gap-1.5 text-xs sm:text-[13px] {{ $isLocked ? 'text-slate-500' : ($secZoomAttended ? 'text-slate-800 font-medium' : 'text-slate-500') }}" title="{{ $secZoomAttended ? 'Tatap Muka: Hadir' : 'Tatap Muka: Belum Hadir' }}">
                                                        @if ($secZoomAttended)
                                                            <span class="w-4 h-4 rounded-full border-[1.5px] border-emerald-700 bg-white text-emerald-700 flex items-center justify-center shrink-0">
                                                                <svg class="w-2.5 h-2.5" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 6.2L5 8.7L9.5 3.5"/></svg>
                                                            </span>
                                                        @else
                                                            <span class="w-4 h-4 rounded-full border-[1.5px] border-slate-300 bg-white shrink-0" aria-hidden="true"></span>
                                                        @endif
                                                        <span>Tatap Muka</span>
                                                    </div>
                                                @endif

                                                @if ($isBimtekEvent && $hasZoom)
                                                    <div class="inline-flex items-center gap-1.5 text-xs sm:text-[13px] {{ $isLocked ? 'text-slate-500' : ($hasZoomProof ? 'text-slate-800 font-medium' : 'text-slate-500') }}" title="{{ $hasZoomProof ? 'Bukti pelengkap sudah diunggah' : 'Belum upload bukti pelengkap' }}">
                                                        @if ($hasZoomProof)
                                                            <span class="w-4 h-4 rounded-full border-[1.5px] border-emerald-700 bg-white text-emerald-700 flex items-center justify-center shrink-0">
                                                                <svg class="w-2.5 h-2.5" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 6.2L5 8.7L9.5 3.5"/></svg>
                                                            </span>
                                                        @else
                                                            <span class="w-4 h-4 rounded-full border-[1.5px] border-slate-300 bg-white shrink-0" aria-hidden="true"></span>
                                                        @endif
                                                        <span>Bukti Hadir</span>
                                                    </div>
                                                @endif

                                                @if ($postTestBab)
                                                    <div class="inline-flex items-center gap-1.5 text-xs sm:text-[13px] {{ $isLocked ? 'text-slate-500' : ($isPostTestBabCompleted ? 'text-slate-800 font-medium' : 'text-slate-500') }}" title="{{ $isPostTestBabCompleted ? 'Evaluasi tuntas' : 'Evaluasi belum dikerjakan' }}">
                                                        @if ($isPostTestBabCompleted)
                                                            <span class="w-4 h-4 rounded-full border-[1.5px] border-emerald-700 bg-white text-emerald-700 flex items-center justify-center shrink-0">
                                                                <svg class="w-2.5 h-2.5" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 6.2L5 8.7L9.5 3.5"/></svg>
                                                            </span>
                                                        @else
                                                            <span class="w-4 h-4 rounded-full border-[1.5px] border-slate-300 bg-white shrink-0" aria-hidden="true"></span>
                                                        @endif
                                                        <span>{{ $isBimtekEvent ? 'Evaluasi Harian' : 'Evaluasi Modul' }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="shrink-0 self-end md:self-center w-full md:w-auto">
                                            @if ($isWaitingForStart || $isLocked)
                                                <button type="button" disabled
                                                    title="{{ $sectionLockReason }}"
                                                    class="w-full md:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold bg-slate-100 text-slate-500 border border-slate-200 cursor-not-allowed select-none whitespace-nowrap">
                                                    <i class="fas fa-lock text-[11px]" aria-hidden="true"></i>
                                                    <span>Terkunci</span>
                                                </button>
                                            @else
                                                <a href="{{ route('user.course.section.show', ['slug' => $courseSlug, 'sectionId' => $sectionId]) }}"
                                                    class="w-full md:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold bg-[#0B5CFF] hover:bg-[#094EE0] active:bg-[#073EB8] text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] focus-visible:ring-offset-2 transition-colors whitespace-nowrap">
                                                    <span>Masuk</span>
                                                    <i class="fas fa-chevron-right text-[10px]" aria-hidden="true"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @php
                                $isPreviousSectionDone = $isSectionCompleted;
                            @endphp
                        @empty
                            <div
                                class="p-6 text-center text-slate-600 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                                <p class="font-semibold text-sm text-slate-700">Belum ada agenda pelaksanaan.</p>
                            </div>
                        @endforelse
                    </div>

                    @php
                        $evaluasiAkhirTitle = 'Evaluasi Akhir : ' . $courseName;
                        $evaluasiQuestionsCount = $evaluasiAkhir ? data_get($evaluasiAkhir, 'questions', collect())->count() : 0;
                        $isCbtPostTest = $evaluasiAkhir && $evaluasiQuestionsCount > 0;
                        $isDriveAssignment = $evaluasiAkhir && $evaluasiQuestionsCount === 0;
                        $adminDriveLink = $activeBimtek?->submission_drive_link ?? null;
                    @endphp

                    @if ($evaluasiAkhir || $isBimtekEvent)
                        <div class="mt-6 sm:mt-7 space-y-4 sm:space-y-5">
                            @if ($isBimtekEvent && $evalDividerDate)
                                <div class="flex items-center gap-3 pt-1">
                                    <span class="text-xs sm:text-[13px] font-semibold tabular-nums {{ ($isEvaluasiAkhirLocked && $isEvaluasiNarasumberLocked) ? 'text-slate-500' : ($isEvalPeriodActive ? 'text-[#13416B]' : 'text-slate-700') }}">
                                        {{ $evalDividerDate }}
                                    </span>
                                    @if ($isEvalPeriodActive)
                                        <span class="text-[11px] font-semibold text-white bg-emerald-700 px-2 py-0.5 rounded shrink-0">Periode Evaluasi</span>
                                    @endif
                                    <div class="h-px bg-slate-100 flex-1" aria-hidden="true"></div>
                                </div>
                            @endif

                            @if ($evaluasiAkhir)
                                @php
                                    $finalEvalResult = $evaluasiAkhirResult ?? null;
                                    $finalEvalIsGraded = $isCbtPostTest
                                        ? ($isEvaluasiAkhirCompleted || !empty($finalEvalResult))
                                        : (($finalEvalResult?->grading_status ?? '') === 'PUBLISHED');
                                    $finalEvalIsSubmitted = !empty($finalEvalResult);
                                    $finalEvalIsPassed = $isEvaluasiAkhirCompleted || ($finalEvalIsGraded && (bool) ($finalEvalResult?->is_passed ?? false));
                                    $finalEvalStatus = null;
                                    if ($isEvaluasiAkhirCompleted || $finalEvalIsPassed) {
                                        $finalEvalStatus = ['label' => 'Lulus', 'icon' => 'fa-check-circle', 'color' => 'text-emerald-300'];
                                    } elseif ($finalEvalIsSubmitted && !$finalEvalIsGraded && !$isCbtPostTest) {
                                        $finalEvalStatus = ['label' => 'Menunggu Penilaian', 'icon' => 'fa-clock', 'color' => 'text-amber-300'];
                                    } elseif ($finalEvalIsSubmitted && $finalEvalIsGraded && !$finalEvalIsPassed) {
                                        $finalEvalStatus = ['label' => $isCbtPostTest ? 'Belum Lulus' : 'Perlu Revisi', 'icon' => 'fa-exclamation-circle', 'color' => 'text-rose-300'];
                                    }
                                @endphp
                                <div data-tour="evaluasi"
                                    x-data="{
                                        showStartEvaluasiModal: false,
                                        openEvaluasiModal() { this.showStartEvaluasiModal = true; this.$nextTick(() => this.$refs.closeEvaluasiBtn?.focus()); },
                                        closeEvaluasiModal() { this.showStartEvaluasiModal = false; this.$nextTick(() => this.$refs.openEvaluasiBtn?.focus()); }
                                    }"
                                    class="relative overflow-hidden border border-[#0f3354] bg-[#13416B] text-white rounded-xl p-4 sm:px-6 sm:py-5 lg:px-7 lg:py-6">
                                    <div class="flex flex-row items-end justify-between gap-6 lg:gap-8">
                                        <div class="flex-1 min-w-0 sm:py-1">
                                            <div class="flex items-start justify-between gap-3">
                                                <h3 class="text-lg sm:text-xl font-medium tracking-wide text-white leading-snug max-w-full lg:max-w-[85%] line-clamp-2" style="font-family: 'Oswald', sans-serif;" title="{{ $evaluasiAkhirTitle }}">
                                                    {{ $evaluasiAkhirTitle }}
                                                </h3>
                                                @if ($finalEvalStatus)
                                                    <span class="sm:absolute sm:top-3.5 sm:right-4 lg:top-4 lg:right-5 inline-flex items-center gap-1.5 text-xs font-semibold {{ $finalEvalStatus['color'] }} shrink-0 whitespace-nowrap">
                                                        <i class="fas {{ $finalEvalStatus['icon'] }} text-xs" aria-hidden="true"></i>
                                                        <span>{{ $finalEvalStatus['label'] }}</span>
                                                    </span>
                                                @endif
                                            </div>

                                            <p class="text-xs sm:text-sm text-white/90 mt-1.5 leading-relaxed max-w-full lg:max-w-[90%]">
                                                @if ($isCbtPostTest)
                                                    Ujian evaluasi komprehensif seluruh materi sebagai syarat kelulusan dan penerbitan sertifikat.
                                                @else
                                                    Pengumpulan berkas tugas akhir sebagai syarat kelulusan dan penerbitan sertifikat.
                                                @endif
                                            </p>

                                            <div class="mt-4 sm:mt-5 flex flex-wrap items-center gap-2.5 justify-start">
                                                @if ($isEvaluasiAkhirCompleted)
                                                    <a href="{{ route('user.course.test.show', ['slug' => $courseSlug, 'postTestId' => $evaluasiAkhir->id]) }}"
                                                        class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-lg text-xs sm:text-sm font-semibold bg-white hover:bg-slate-100 text-[#13416B] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#13416B] transition-colors">
                                                        <i class="fas fa-eye text-xs" aria-hidden="true"></i> {{ $isCbtPostTest ? 'Lihat Hasil' : 'Lihat Lembar Tugas' }}
                                                    </a>
                                                @elseif ($isWaitingForStart)
                                                    <button type="button" disabled
                                                        title="Evaluasi dibuka saat periode pelaksanaan pelatihan resmi dimulai"
                                                        class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-5 py-2.5 rounded-lg text-xs sm:text-sm font-semibold bg-white/15 text-white/90 border border-white/25 cursor-not-allowed select-none">
                                                        <i class="fas fa-lock text-xs" aria-hidden="true"></i> Evaluasi Terkunci
                                                    </button>
                                                @elseif ($isEventEnded)
                                                    <div class="inline-flex items-center gap-1.5 min-h-[44px] px-3.5 py-2 rounded-lg text-xs font-semibold bg-white/15 text-white/90 border border-white/25">
                                                        <i class="fas fa-clock text-white/90" aria-hidden="true"></i>
                                                        <span>Periode Pelatihan Telah Berakhir</span>
                                                    </div>
                                                @elseif ($isEvaluasiAkhirLocked)
                                                    <button type="button" disabled
                                                        title="Selesaikan seluruh materi dan kegiatan sebelumnya terlebih dahulu"
                                                        class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-5 py-2.5 rounded-lg text-xs sm:text-sm font-semibold bg-white/15 text-white/90 border border-white/25 cursor-not-allowed select-none">
                                                        <i class="fas fa-lock text-xs" aria-hidden="true"></i> Evaluasi Terkunci
                                                    </button>
                                                @elseif ($isCbtPostTest)
                                                    <button type="button" x-ref="openEvaluasiBtn" @click="openEvaluasiModal()"
                                                        class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-lg text-xs sm:text-sm font-semibold bg-amber-400 hover:bg-amber-300 text-slate-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#13416B] transition-colors cursor-pointer">
                                                        <i class="fas fa-play text-xs" aria-hidden="true"></i> Mulai Evaluasi
                                                    </button>
                                                @else
                                                    @if ($adminDriveLink)
                                                        <a href="{{ $adminDriveLink }}" target="_blank" rel="noopener noreferrer"
                                                            class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-lg text-xs sm:text-sm font-semibold bg-white hover:bg-slate-100 text-[#13416B] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#13416B] transition-colors">
                                                            <i class="fab fa-google-drive text-xs" aria-hidden="true"></i>
                                                            <span>Buka Folder Drive Tugas</span>
                                                            <i class="fas fa-external-link-alt text-[10px] ml-0.5 opacity-80" aria-hidden="true"></i>
                                                        </a>
                                                    @endif
                                                    @if ($finalEvalIsSubmitted && !$finalEvalIsGraded)
                                                        <a href="{{ route('user.course.test.show', ['slug' => $courseSlug, 'postTestId' => $evaluasiAkhir->id]) }}"
                                                            class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-lg text-xs sm:text-sm font-semibold bg-white hover:bg-slate-100 text-[#13416B] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#13416B] transition-colors">
                                                            <i class="fas fa-eye text-xs" aria-hidden="true"></i>
                                                            <span>Lihat Lembar Tugas</span>
                                                        </a>
                                                    @else
                                                        <a href="{{ route('user.course.test.show', ['slug' => $courseSlug, 'postTestId' => $evaluasiAkhir->id]) }}"
                                                            class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-lg text-xs sm:text-sm font-semibold bg-amber-400 hover:bg-amber-300 text-slate-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#13416B] transition-colors">
                                                            <i class="fas fa-file-alt text-xs" aria-hidden="true"></i>
                                                            <span>Buka Lembar Tugas</span>
                                                        </a>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>

                                        <div class="hidden sm:flex sm:shrink-0 items-end justify-center self-end -mb-6 sm:-mb-6 lg:-mb-7">
                                            <img src="{{ asset('images/modul_ilustrasi.webp') }}"
                                                alt=""
                                                width="1358" height="1158" loading="lazy" decoding="async"
                                                class="sm:h-44 md:h-48 lg:h-52 w-auto object-contain object-bottom translate-y-1 select-none pointer-events-none" />
                                        </div>
                                    </div>

                                    <template x-teleport="body">
                                        <div x-show="showStartEvaluasiModal" x-cloak
                                            role="dialog" aria-modal="true" aria-labelledby="modal-evaluasi-akhir-title"
                                            @keydown.escape.window="if (showStartEvaluasiModal) closeEvaluasiModal()"
                                            class="fixed inset-0 z-[100] overflow-y-auto bg-slate-900/60 flex items-end sm:items-center justify-center p-0 sm:p-4">

                                            <div class="fixed inset-0" @click="closeEvaluasiModal()"></div>

                                            <div x-show="showStartEvaluasiModal"
                                                x-transition:enter="transition ease-out duration-300"
                                                x-transition:enter-start="opacity-0 translate-y-full sm:translate-y-4 sm:scale-95"
                                                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                                x-transition:leave="transition ease-in duration-200"
                                                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                                x-transition:leave-end="opacity-0 translate-y-full sm:translate-y-4 sm:scale-95"
                                                class="relative bg-white w-full sm:max-w-md rounded-t-2xl sm:rounded-xl shadow-2xl border-t sm:border border-slate-200 p-5 sm:p-6 space-y-4 text-left max-h-[88vh] sm:max-h-[85vh] overflow-y-auto z-10">

                                                <div class="sm:hidden w-12 h-1.5 bg-slate-300 rounded-full mx-auto -mt-2 mb-2" aria-hidden="true"></div>

                                                <div class="flex items-start justify-between gap-3">
                                                    <div class="min-w-0">
                                                        <h4 id="modal-evaluasi-akhir-title" class="text-lg sm:text-xl font-medium tracking-wide text-slate-900 leading-snug" style="font-family: 'Oswald', sans-serif;">Konfirmasi Mulai Evaluasi</h4>
                                                        <p class="text-xs text-slate-500 mt-0.5 truncate">{{ $evaluasiAkhirTitle }}</p>
                                                    </div>
                                                    <button type="button" x-ref="closeEvaluasiBtn" @click="closeEvaluasiModal()"
                                                        aria-label="Tutup dialog"
                                                        class="w-11 h-11 -mr-2 -mt-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] flex items-center justify-center transition-colors cursor-pointer shrink-0">
                                                        <i class="fas fa-times text-base" aria-hidden="true"></i>
                                                    </button>
                                                </div>

                                                <dl class="divide-y divide-slate-100 border-y border-slate-200/80 text-xs sm:text-sm">
                                                    <div class="flex items-baseline justify-between gap-4 py-2.5">
                                                        <dt class="text-slate-500">Bentuk &amp; Jumlah Soal</dt>
                                                        <dd class="font-semibold text-slate-900 text-right tabular-nums">
                                                            {{ $isCbtPostTest ? 'Pilihan Ganda (' . $evaluasiQuestionsCount . ' Soal)' : 'Penugasan Berkas / Portofolio' }}
                                                        </dd>
                                                    </div>
                                                    <div class="flex items-baseline justify-between gap-4 py-2.5">
                                                        <dt class="text-slate-500">Waktu Pengerjaan</dt>
                                                        <dd class="font-semibold text-slate-900 text-right tabular-nums">
                                                            {{ data_get($evaluasiAkhir, 'duration', 0) > 0 ? data_get($evaluasiAkhir, 'duration') . ' Menit' : 'Tanpa Batas Waktu' }}
                                                        </dd>
                                                    </div>
                                                    <div class="flex items-baseline justify-between gap-4 py-2.5">
                                                        <dt class="text-slate-500">Ambang Batas (KKM)</dt>
                                                        <dd class="font-semibold text-slate-900 text-right tabular-nums">
                                                            {{ data_get($evaluasiAkhir, 'passing_score', 0) > 0 ? data_get($evaluasiAkhir, 'passing_score') . ' Poin' : '-' }}
                                                        </dd>
                                                    </div>
                                                </dl>

                                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                                    Pastikan koneksi internet stabil sebelum memulai pengerjaan evaluasi.
                                                </p>

                                                <div class="pt-1 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5">
                                                    <button type="button" @click="closeEvaluasiModal()"
                                                        class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-lg text-xs sm:text-sm font-semibold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] transition-colors cursor-pointer">
                                                        Batal
                                                    </button>
                                                    <a href="{{ route('user.course.test.show', ['slug' => $courseSlug, 'postTestId' => $evaluasiAkhir->id]) }}"
                                                        class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-lg text-xs sm:text-sm font-semibold bg-[#0B5CFF] hover:bg-[#094EE0] text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] focus-visible:ring-offset-2 transition-colors">
                                                        <i class="fas fa-play text-xs" aria-hidden="true"></i>
                                                        <span>Ya, Kerjakan Sekarang</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            @endif

                            @if ($isBimtekEvent)
                                @php
                                    $narasumberQuestions = \Modules\LMS\Models\BimtekEvaluationQuestion::where('is_active', true)->get();
                                    $narasumberQuestionsCount = $narasumberQuestions->count() ?: 4;
                                    $narasumberScaleCount = $narasumberQuestions->where('type', 'scale')->count();
                                    $narasumberTextCount = $narasumberQuestions->where('type', '!=', 'scale')->count();
                                    $narasumberFormTypeLabel = ($narasumberScaleCount > 0 && $narasumberTextCount > 0)
                                        ? 'Skala Rating (1–5) & Masukan Tertulis'
                                        : ($narasumberScaleCount > 0 ? 'Kuesioner Skala Rating (1–5)' : 'Kuesioner Evaluasi');
                                @endphp
                                <div data-tour="evaluasi-narasumber"
                                    id="card-evaluasi-narasumber"
                                    x-data="{
                                        showStartNarasumberModal: false,
                                        openNarasumberModal() { this.showStartNarasumberModal = true; this.$nextTick(() => this.$refs.closeNarasumberBtn?.focus()); },
                                        closeNarasumberModal() { this.showStartNarasumberModal = false; this.$nextTick(() => this.$refs.openNarasumberBtn?.focus()); }
                                    }"
                                    class="border border-[#446680] bg-[#547996] text-white rounded-xl p-4 sm:px-6 sm:py-5 lg:px-7 lg:py-6">

                                    <div class="flex flex-row items-end justify-between gap-6 lg:gap-8">
                                        <div class="flex-1 min-w-0 sm:py-1">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <h3 class="text-lg sm:text-xl font-medium tracking-wide text-white leading-snug" style="font-family: 'Oswald', sans-serif;">
                                                    Evaluasi Narasumber
                                                </h3>
                                            </div>

                                            <p class="text-xs sm:text-sm text-white/95 mt-1.5 leading-relaxed max-w-full lg:max-w-[90%]">
                                                Kuesioner penilaian terhadap penguasaan materi, metode penyampaian narasumber, dan fasilitas penyelenggaraan bimbingan teknis.
                                            </p>

                                            <div class="mt-4 sm:mt-5 flex justify-start">
                                                @if ($isEvaluasiNarasumberLocked)
                                                    <button type="button" disabled
                                                        title="{{ $evaluasiNarasumberLockReason }}"
                                                        class="inline-flex items-center justify-center gap-1.5 min-h-[44px] px-5 py-2.5 rounded-lg text-xs sm:text-sm font-semibold bg-white/15 text-white/90 border border-white/25 cursor-not-allowed select-none">
                                                        <i class="fas fa-lock text-xs" aria-hidden="true"></i> Evaluasi Terkunci
                                                    </button>
                                                @elseif ($isEvaluasiNarasumberCompleted)
                                                    <a href="{{ route('user.course.my-course.evaluasi-narasumber', ['slug' => $courseSlug]) }}"
                                                        class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-lg text-xs sm:text-sm font-semibold transition-colors bg-white hover:bg-slate-100 text-[#13416B] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#547996]">
                                                        <i class="fas fa-eye text-xs" aria-hidden="true"></i>
                                                        <span>Lihat / Edit Tanggapan</span>
                                                    </a>
                                                @else
                                                    <button type="button" x-ref="openNarasumberBtn" @click="openNarasumberModal()"
                                                        class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-lg text-xs sm:text-sm font-semibold transition-colors bg-amber-400 hover:bg-amber-300 text-slate-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#547996] cursor-pointer">
                                                        <i class="fas fa-pen-alt text-xs" aria-hidden="true"></i>
                                                        <span>Buka Kuesioner</span>
                                                    </button>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="hidden sm:flex sm:shrink-0 items-end justify-center self-end -mb-5 sm:-mb-5 lg:-mb-6">
                                            <img src="{{ asset('images/narasumber_ilustrasi.webp') }}"
                                                alt=""
                                                width="1176" height="1337" loading="lazy" decoding="async"
                                                class="sm:h-44 md:h-48 lg:h-52 w-auto object-contain object-bottom select-none pointer-events-none" />
                                        </div>
                                    </div>

                                    <template x-teleport="body">
                                        <div x-show="showStartNarasumberModal" x-cloak
                                            role="dialog" aria-modal="true" aria-labelledby="modal-evaluasi-narasumber-title"
                                            @keydown.escape.window="if (showStartNarasumberModal) closeNarasumberModal()"
                                            class="fixed inset-0 z-[100] overflow-y-auto bg-slate-900/60 flex items-end sm:items-center justify-center p-0 sm:p-4">

                                            <div class="fixed inset-0" @click="closeNarasumberModal()"></div>

                                            <div x-show="showStartNarasumberModal"
                                                x-transition:enter="transition ease-out duration-300"
                                                x-transition:enter-start="opacity-0 translate-y-full sm:translate-y-4 sm:scale-95"
                                                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                                x-transition:leave="transition ease-in duration-200"
                                                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                                x-transition:leave-end="opacity-0 translate-y-full sm:translate-y-4 sm:scale-95"
                                                class="relative bg-white w-full sm:max-w-md rounded-t-2xl sm:rounded-xl shadow-2xl border-t sm:border border-slate-200 p-5 sm:p-6 space-y-4 text-left max-h-[88vh] sm:max-h-[85vh] overflow-y-auto z-10">

                                                <div class="sm:hidden w-12 h-1.5 bg-slate-300 rounded-full mx-auto -mt-2 mb-2" aria-hidden="true"></div>

                                                <div class="flex items-start justify-between gap-3">
                                                    <div class="min-w-0">
                                                        <h4 id="modal-evaluasi-narasumber-title" class="text-lg sm:text-xl font-medium tracking-wide text-slate-900 leading-snug" style="font-family: 'Oswald', sans-serif;">Konfirmasi Kuesioner Evaluasi</h4>
                                                        <p class="text-xs text-slate-500 mt-0.5 truncate">Evaluasi Narasumber</p>
                                                    </div>
                                                    <button type="button" x-ref="closeNarasumberBtn" @click="closeNarasumberModal()"
                                                        aria-label="Tutup dialog"
                                                        class="w-11 h-11 -mr-2 -mt-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] flex items-center justify-center transition-colors cursor-pointer shrink-0">
                                                        <i class="fas fa-times text-base" aria-hidden="true"></i>
                                                    </button>
                                                </div>

                                                <dl class="divide-y divide-slate-100 border-y border-slate-200/80 text-xs sm:text-sm">
                                                    <div class="flex items-baseline justify-between gap-4 py-2.5">
                                                        <dt class="text-slate-500">Jumlah Pertanyaan</dt>
                                                        <dd class="font-semibold text-slate-900 text-right tabular-nums">
                                                            {{ $narasumberQuestionsCount }} Pertanyaan
                                                        </dd>
                                                    </div>
                                                    <div class="flex items-baseline justify-between gap-4 py-2.5">
                                                        <dt class="text-slate-500">Bentuk Evaluasi</dt>
                                                        <dd class="font-semibold text-slate-900 text-right">
                                                            {{ $narasumberFormTypeLabel }}
                                                        </dd>
                                                    </div>
                                                    <div class="flex items-baseline justify-between gap-4 py-2.5">
                                                        <dt class="text-slate-500">Waktu Pengerjaan</dt>
                                                        <dd class="font-semibold text-slate-900 text-right">
                                                            Tanpa Batas Waktu
                                                        </dd>
                                                    </div>
                                                </dl>

                                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                                    Berikan penilaian objektif terhadap pemateri dan penyelenggaraan bimbingan teknis.
                                                </p>

                                                <div class="pt-1 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5">
                                                    <button type="button" @click="closeNarasumberModal()"
                                                        class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-lg text-xs sm:text-sm font-semibold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] transition-colors cursor-pointer">
                                                        Batal
                                                    </button>
                                                    <a href="{{ route('user.course.my-course.evaluasi-narasumber', ['slug' => $courseSlug]) }}"
                                                        class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-lg text-xs sm:text-sm font-semibold bg-[#0B5CFF] hover:bg-[#094EE0] text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] focus-visible:ring-offset-2 transition-colors">
                                                        <i class="fas fa-pen-alt text-xs" aria-hidden="true"></i>
                                                        <span>Ya, Isi Kuesioner Sekarang</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            @endif
                        </div>
                    @endif

                    <div data-tour="sertifikat"
                        @evaluasi-narasumber-submitted.window="evalNarasumberDone = true"
                        x-data="{
                            showRequirementsModal: false,
                            evalNarasumberDone: {{ ($isEvaluasiNarasumberCompleted && !$isEvaluasiNarasumberLocked) ? 'true' : 'false' }},
                            openReqModal() { this.showRequirementsModal = true; this.$nextTick(() => this.$refs.closeReqBtn?.focus()); },
                            closeReqModal() { this.showRequirementsModal = false; this.$nextTick(() => this.$refs.openReqBtn?.focus()); }
                        }"
                        class="mt-7 pt-6 border-t border-slate-200/80 relative">

                    <div class="mb-4 pb-3 border-b border-slate-100">
                        <h3 class="text-base sm:text-lg font-medium tracking-wide text-slate-900" style="font-family: 'Oswald', sans-serif;">
                            Sertifikat Kelulusan
                        </h3>
                    </div>

                    @if ($isFullyCompleted)
                        @if (!empty(data_get($course, 'certificate_file')))
                            <div class="space-y-4">
                                <div class="bg-emerald-700 border border-emerald-800 rounded-xl p-4 sm:p-5 text-white flex items-start gap-3.5">
                                    <span class="w-10 h-10 shrink-0 bg-white/15 text-white rounded-lg flex items-center justify-center text-base" aria-hidden="true">
                                        <i class="fas fa-award"></i>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-white text-sm">Sertifikat Siap Diunduh</p>
                                        <p class="text-xs text-emerald-50 mt-1 leading-relaxed">
                                            Anda telah menyelesaikan seluruh tahapan pelatihan dan berhak mengunduh sertifikat kelulusan.
                                        </p>
                                    </div>
                                </div>

                                <dl class="divide-y divide-slate-100 border-y border-slate-200/80 text-xs sm:text-sm">
                                    @if (!empty(data_get($course, 'official_cert_number')))
                                        <div class="flex items-baseline justify-between gap-4 py-2.5">
                                            <dt class="text-slate-500">Nomor Resmi PPSDM</dt>
                                            <dd class="font-mono font-semibold text-[#13416B] text-right">{{ data_get($course, 'official_cert_number') }}</dd>
                                        </div>
                                    @endif
                                    <div class="flex items-baseline justify-between gap-4 py-2.5">
                                        <dt class="text-slate-500">Kode Sertifikat</dt>
                                        <dd class="font-mono font-semibold text-slate-900 text-right">{{ data_get($course, 'certificate_code') }}</dd>
                                    </div>
                                    <div class="flex items-baseline justify-between gap-4 py-2.5">
                                        <dt class="text-slate-500">Tanggal Terbit</dt>
                                        <dd class="font-semibold text-slate-900 tabular-nums text-right">{{ \Carbon\Carbon::parse(data_get($course, 'certificate_issued_at'))->translatedFormat('d M Y') }}</dd>
                                    </div>
                                </dl>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    <a href="{{ data_get($course, 'certificate_file') }}" target="_blank" download
                                        class="w-full min-h-[44px] bg-[#0B5CFF] hover:bg-[#094EE0] text-white px-4 py-2.5 rounded-lg font-semibold transition-colors flex items-center justify-center gap-2 text-xs sm:text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] focus-visible:ring-offset-2">
                                        <i class="fas fa-download text-xs" aria-hidden="true"></i> Unduh e-Sertifikat
                                    </a>
                                    <a href="{{ route('user.profile') }}#certificates"
                                        class="w-full min-h-[44px] bg-white hover:bg-slate-50 text-slate-700 px-4 py-2.5 rounded-lg font-semibold transition-colors flex items-center justify-center text-xs sm:text-sm border border-slate-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]">
                                        <span>Lihat Sertifikat Lain</span>
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="space-y-4">
                                @if ($isSubmittedToPPSDM)
                                    <div class="bg-amber-700 border border-amber-800 rounded-xl p-4 sm:p-5 text-white flex items-start gap-3.5">
                                        <span class="w-10 h-10 shrink-0 bg-white/15 text-white rounded-lg flex items-center justify-center text-base" aria-hidden="true">
                                            <i class="fas fa-hourglass-half"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-white text-sm">Sedang Diproses di PPSDM</p>
                                            <p class="text-xs text-amber-50 mt-1 leading-relaxed">
                                                Berkas kelulusan Anda sedang dalam proses verifikasi dan penetapan nomor registrasi resmi oleh PPSDM kementerian.
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-[#13416B] border border-[#0f3354] rounded-xl p-4 sm:p-5 text-white flex items-start gap-3.5">
                                        <span class="w-10 h-10 shrink-0 bg-white/15 text-white rounded-lg flex items-center justify-center text-base" aria-hidden="true">
                                            <i class="fas fa-medal"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-white text-sm">Anda Memenuhi Syarat</p>
                                            <p class="text-xs text-white/90 mt-1 leading-relaxed">
                                                Seluruh materi dan evaluasi telah diselesaikan. Sistem siap menerbitkan sertifikat kelulusan atas nama Anda.
                                            </p>
                                        </div>
                                    </div>
                                @endif

                                <div class="bg-slate-50/70 border border-slate-200 rounded-xl p-4 flex items-start gap-3">
                                    <i class="fas fa-id-card text-[#13416B] mt-0.5 text-base shrink-0" aria-hidden="true"></i>
                                    <div>
                                        <p class="text-xs text-slate-600 leading-relaxed">
                                            Sertifikat akan diterbitkan atas nama terverifikasi berikut:
                                        </p>
                                        <p class="text-sm font-semibold text-slate-900 mt-0.5">
                                            {{ auth()->user()->siapkerja_id ? auth()->user()->name : (auth()->user()->profile?->full_name ?? auth()->user()->name) }}
                                        </p>
                                    </div>
                                </div>

                                @if ($isSubmittedToPPSDM)
                                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-1 text-left">
                                        <p class="text-xs font-semibold text-slate-800 flex items-center gap-1.5">
                                            <i class="fas fa-clock text-amber-600" aria-hidden="true"></i> Menunggu Nomor Registrasi PPSDM
                                        </p>
                                        <p class="text-xs text-slate-600 leading-relaxed">
                                            e-Sertifikat resmi ber-QR Code akan otomatis diterbitkan dan siap diunduh begitu penetapan nomor registrasi dari PPSDM selesai.
                                        </p>
                                    </div>
                                @else
                                    @php
                                        $authUserForCert = auth()->user();
                                        $missingCertFields = $authUserForCert ? $authUserForCert->missingCertificateProfileFields() : [];
                                        $isProfileCompleteForCert = empty($missingCertFields);
                                    @endphp

                                    @if (!$isProfileCompleteForCert)
                                        <div class="rounded-xl border border-amber-300 bg-amber-50 text-amber-900 p-4 space-y-2 text-left">
                                            <div class="flex items-start gap-2.5">
                                                <i class="fas fa-user-edit text-amber-700 mt-0.5 shrink-0" aria-hidden="true"></i>
                                                <div>
                                                    <p class="text-xs font-semibold text-amber-900">Lengkapi Informasi Pribadi Terlebih Dahulu</p>
                                                    <p class="text-xs text-amber-800 mt-0.5 leading-relaxed">
                                                        Sebelum mengklaim sertifikat kelulusan, lengkapi data profil berikut pada menu <strong class="text-amber-900">Informasi Saya</strong>:
                                                    </p>
                                                </div>
                                            </div>
                                            <ul class="list-disc list-inside text-xs text-amber-900 space-y-0.5 pl-1 font-medium">
                                                @foreach ($missingCertFields as $fieldLabel)
                                                    <li>{{ $fieldLabel }}</li>
                                                @endforeach
                                            </ul>
                                        </div>

                                        <a href="{{ route('user.profile', ['complete_profile' => 1, 'return_to' => route('user.course.my-course.detail', request()->route('slug'))]) }}"
                                            class="w-full min-h-[44px] bg-[#0B5CFF] hover:bg-[#094EE0] text-white py-2.5 px-4 rounded-lg font-semibold transition-colors flex items-center justify-center gap-2 text-xs sm:text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] focus-visible:ring-offset-2">
                                            <i class="fas fa-id-card text-xs" aria-hidden="true"></i>
                                            <span>Lengkapi Profil &amp; Klaim Sertifikat</span>
                                        </a>
                                    @else
                                        <form
                                            action="{{ route('user.course.my-course.generate-certificate', ['slug' => request()->route('slug')]) }}"
                                            method="POST" x-data="{ loading: false }" @submit="loading = true">
                                            @csrf
                                            <button type="submit" :disabled="loading"
                                                class="w-full min-h-[44px] bg-[#0B5CFF] hover:bg-[#094EE0] text-white py-2.5 px-4 rounded-lg font-semibold transition-colors flex items-center justify-center gap-2 text-xs sm:text-sm disabled:opacity-70 disabled:cursor-not-allowed cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] focus-visible:ring-offset-2">
                                                <template x-if="!loading">
                                                    <span class="flex items-center gap-2"><i class="fas fa-award text-xs" aria-hidden="true"></i>
                                                        Terbitkan Sertifikat</span>
                                                </template>
                                                <template x-if="loading">
                                                    <span class="flex items-center gap-2"><i
                                                            class="fas fa-spinner fa-spin text-xs" aria-hidden="true"></i> Memproses...</span>
                                                </template>
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        @endif
                    @else
                        <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-start gap-3.5 min-w-0">
                                <span class="w-10 h-10 shrink-0 rounded-lg bg-white border border-slate-200 text-slate-500 flex items-center justify-center text-sm" aria-hidden="true">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 leading-snug">Sertifikat Belum Terbuka</p>
                                    <p class="text-xs text-slate-600 leading-relaxed mt-0.5">
                                        @if ($isBimtekEvent)
                                            Selesaikan seluruh agenda harian, evaluasi akhir, dan evaluasi narasumber untuk membuka akses sertifikat.
                                        @else
                                            Selesaikan seluruh materi modul dan evaluasi akhir untuk membuka akses sertifikat.
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <button type="button" x-ref="openReqBtn" @click="openReqModal()"
                                class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold text-slate-700 bg-white hover:bg-slate-50 hover:text-[#13416B] transition-colors border border-slate-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] cursor-pointer shrink-0 whitespace-nowrap">
                                <i class="fas fa-tasks text-xs text-slate-500" aria-hidden="true"></i>
                                <span>Lihat Detail Syarat</span>
                            </button>
                        </div>
                    @endif

                        <template x-teleport="body">
                            <div x-show="showRequirementsModal" x-cloak
                                role="dialog" aria-modal="true" aria-labelledby="modal-syarat-sertifikat-title"
                                @keydown.escape.window="if (showRequirementsModal) closeReqModal()"
                                class="fixed inset-0 z-[100] overflow-y-auto bg-slate-900/60 flex items-end sm:items-center justify-center p-0 sm:p-4">

                                <div class="fixed inset-0" @click="closeReqModal()"></div>

                                <div x-show="showRequirementsModal"
                                    x-transition:enter="transition ease-out duration-250"
                                    x-transition:enter-start="opacity-0 translate-y-full sm:translate-y-3 sm:scale-95"
                                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                    x-transition:leave="transition ease-in duration-200"
                                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                    x-transition:leave-end="opacity-0 translate-y-full sm:translate-y-3 sm:scale-95"
                                    class="relative bg-white w-full sm:max-w-lg rounded-t-2xl sm:rounded-xl shadow-2xl border-t sm:border border-slate-200 p-5 sm:p-6 space-y-4 text-left max-h-[88vh] sm:max-h-[85vh] overflow-y-auto z-10">

                                    <div class="sm:hidden w-12 h-1.5 bg-slate-300 rounded-full mx-auto -mt-2 mb-1" aria-hidden="true"></div>

                                    <div class="flex items-start justify-between gap-3 pb-3.5 border-b border-slate-100">
                                        <div class="min-w-0">
                                            <h4 id="modal-syarat-sertifikat-title" class="text-lg sm:text-xl font-medium tracking-wide text-slate-900 leading-snug" style="font-family: 'Oswald', sans-serif;">Syarat Penerbitan Sertifikat</h4>
                                            <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Tuntaskan seluruh tahapan berikut untuk membuka akses e-Sertifikat.</p>
                                        </div>
                                        <button type="button" x-ref="closeReqBtn" @click="closeReqModal()"
                                            aria-label="Tutup dialog"
                                            class="w-11 h-11 -mr-2 -mt-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] flex items-center justify-center transition-colors cursor-pointer shrink-0">
                                            <i class="fas fa-times text-base" aria-hidden="true"></i>
                                        </button>
                                    </div>

                                    @php $reqStepNo = 0; @endphp
                                    <div class="divide-y divide-slate-100">
                                        @foreach ($reqAgendas as $reqAg)
                                            @php $reqStepNo++; @endphp
                                            <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-3.5">
                                                <div class="flex items-start gap-3 min-w-0">
                                                    <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-600 border border-slate-200 flex items-center justify-center text-[11px] font-semibold shrink-0 mt-0.5 tabular-nums">
                                                        {{ $reqStepNo }}
                                                    </span>
                                                    <div class="min-w-0">
                                                        <p class="text-sm font-semibold {{ $reqAg['is_locked'] && !$reqAg['is_completed'] ? 'text-slate-500' : 'text-slate-900' }} leading-snug">
                                                            {{ $reqAg['label'] }}
                                                        </p>
                                                        <p class="text-xs text-slate-500 leading-relaxed mt-0.5 tabular-nums">
                                                            {{ $reqAg['stages_done'] }}/{{ $reqAg['stages_total'] }} tahapan selesai
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="shrink-0">
                                                    @if ($reqAg['is_completed'])
                                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                                                            <i class="fas fa-check text-[10px]" aria-hidden="true"></i> Selesai
                                                        </span>
                                                    @elseif ($reqAg['is_locked'])
                                                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 whitespace-nowrap"
                                                            title="{{ $reqAg['lock_reason'] }}">
                                                            <i class="fas fa-lock text-[10px]" aria-hidden="true"></i> Terkunci
                                                        </span>
                                                    @else
                                                        <a href="{{ route('user.course.section.show', ['slug' => $courseSlug, 'sectionId' => $reqAg['id']]) }}"
                                                            class="inline-flex items-center gap-1.5 min-h-[44px] px-4 py-2 rounded-lg text-xs font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] transition-colors whitespace-nowrap">
                                                            <span>Masuk</span>
                                                            <i class="fas fa-chevron-right text-[9px]" aria-hidden="true"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach

                                        @if ($evaluasiAkhir)
                                            @php
                                                $reqStepNo++;
                                                $evalLockedState = $isEvaluasiAkhirLocked || $isWaitingForStart || $isEventEnded;
                                            @endphp
                                            <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-3.5">
                                                <div class="flex items-start gap-3 min-w-0">
                                                    <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-600 border border-slate-200 flex items-center justify-center text-[11px] font-semibold shrink-0 mt-0.5 tabular-nums">
                                                        {{ $reqStepNo }}
                                                    </span>
                                                    <div class="min-w-0">
                                                        <p class="text-sm font-semibold {{ $evalLockedState && !$isEvaluasiAkhirCompleted ? 'text-slate-500' : 'text-slate-900' }} leading-snug">
                                                            {{ $isCbtPostTest ? 'Evaluasi Akhir' : 'Evaluasi / Tugas Akhir' }}
                                                        </p>
                                                        <p class="text-xs text-slate-500 leading-relaxed mt-0.5 tabular-nums">{{ $isCbtPostTest ? 'Lulus nilai minimal KKM ' . data_get($evaluasiAkhir, 'passing_score', 0) : 'Selesaikan penugasan akhir pelatihan' }}</p>
                                                    </div>
                                                </div>
                                                <div class="shrink-0">
                                                    @if ($isEvaluasiAkhirCompleted)
                                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                                                            <i class="fas fa-check text-[10px]" aria-hidden="true"></i> Selesai
                                                        </span>
                                                    @elseif ($evalLockedState)
                                                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500" title="Selesaikan materi terlebih dahulu">
                                                            <i class="fas fa-lock text-[10px]" aria-hidden="true"></i> Terkunci
                                                        </span>
                                                    @else
                                                        <a href="{{ route('user.course.test.show', ['slug' => $courseSlug, 'postTestId' => $evaluasiAkhir->id]) }}"
                                                            class="inline-flex items-center gap-1.5 min-h-[44px] px-4 py-2 rounded-lg text-xs font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] transition-colors whitespace-nowrap">
                                                            <span>{{ $isCbtPostTest ? 'Kerjakan' : 'Kumpulkan' }}</span>
                                                            <i class="fas fa-chevron-right text-[9px]" aria-hidden="true"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        @if ($isBimtekEvent)
                                            @php $reqStepNo++; @endphp
                                            <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-3.5">
                                                <div class="flex items-start gap-3 min-w-0">
                                                    <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-600 border border-slate-200 flex items-center justify-center text-[11px] font-semibold shrink-0 mt-0.5 tabular-nums">
                                                        {{ $reqStepNo }}
                                                    </span>
                                                    <div class="min-w-0">
                                                        <p class="text-sm font-semibold leading-snug"
                                                           :class="(!evalNarasumberDone && {{ $isEvaluasiNarasumberLocked ? 'true' : 'false' }}) ? 'text-slate-500' : 'text-slate-900'">
                                                            Evaluasi Narasumber
                                                        </p>
                                                        <p class="text-xs text-slate-500 leading-relaxed mt-0.5">Kuesioner penilaian pengajar &amp; fasilitas bimtek</p>
                                                    </div>
                                                </div>
                                                <div class="shrink-0">
                                                    <template x-if="evalNarasumberDone">
                                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                                                            <i class="fas fa-check text-[10px]" aria-hidden="true"></i> Selesai
                                                        </span>
                                                    </template>
                                                    <template x-if="!evalNarasumberDone && {{ $isEvaluasiNarasumberLocked ? 'true' : 'false' }}">
                                                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500"
                                                            title="{{ $evaluasiNarasumberLockReason }}">
                                                            <i class="fas fa-lock text-[10px]" aria-hidden="true"></i> Terkunci
                                                        </span>
                                                    </template>
                                                    <template x-if="!evalNarasumberDone && !{{ $isEvaluasiNarasumberLocked ? 'true' : 'false' }}">
                                                        <a href="{{ route('user.course.my-course.evaluasi-narasumber', ['slug' => $courseSlug]) }}"
                                                            class="inline-flex items-center gap-1.5 min-h-[44px] px-4 py-2 rounded-lg text-xs font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] transition-colors whitespace-nowrap">
                                                            <span>Isi</span>
                                                            <i class="fas fa-chevron-right text-[9px]" aria-hidden="true"></i>
                                                        </a>
                                                    </template>
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    @php $reqRemaining = max(0, $reqTotal - $reqDone); @endphp
                                    <div class="pt-3.5 border-t border-slate-100 flex items-center justify-between gap-3">
                                        <p class="text-xs text-slate-600 tabular-nums">
                                            @if ($reqRemaining > 0)
                                                Sisa <span class="font-semibold text-slate-900">{{ $reqRemaining }} tahap lagi</span> untuk membuka sertifikat.
                                            @else
                                                Seluruh syarat sertifikat telah terpenuhi.
                                            @endif
                                        </p>
                                        <button type="button" @click="closeReqModal()"
                                            class="min-h-[44px] px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold text-slate-700 bg-white hover:bg-slate-50 border border-slate-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] transition-colors cursor-pointer shrink-0">
                                            Tutup
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </section>
            </div>

            @php
                $safeExecPeriod = $formattedPeriod ?? null;
                $safeEvalPeriod = $formattedEvaluationPeriod ?? null;
                $courseTimelineSteps = collect($timelineSteps)
                    ->reject(fn ($step) => (int) ($step['step'] ?? 0) === 1 || str_contains(strtolower((string) ($step['title'] ?? '')), 'pendaftaran'))
                    ->values()
                    ->map(function ($step, $idx) use ($safeExecPeriod, $safeEvalPeriod) {
                        $title = (string) ($step['title'] ?? '');
                        $lowerTitle = strtolower($title);
                        $cleanRange = $step['date_range'] ?? '-';
                        if (str_contains($lowerTitle, 'pelaksanaan') && !empty($safeExecPeriod)) {
                            $cleanRange = $safeExecPeriod;
                        } elseif (str_contains($lowerTitle, 'evaluasi') && !empty($safeEvalPeriod)) {
                            $cleanRange = $safeEvalPeriod;
                        }

                        return array_merge($step, [
                            'display_step' => $idx + 1,
                            'clean_date_range' => $cleanRange,
                        ]);
                    })
                    ->all();
            @endphp

            <div class="order-1 lg:order-2 lg:col-span-1 lg:sticky lg:top-24 lg:self-start"
                 x-data="{ mobileOpen: false }">
                <aside aria-label="Informasi Timeline" class="bg-white rounded-none sm:rounded-xl border-y border-x-0 sm:border border-slate-200 p-4 sm:p-6">
                    <button type="button"
                        @click="mobileOpen = !mobileOpen"
                        class="w-full min-h-[44px] flex items-center justify-between gap-3 text-left cursor-pointer lg:cursor-default"
                        :aria-expanded="mobileOpen ? 'true' : 'false'">
                        <h3 class="text-lg font-medium text-slate-900 tracking-wide leading-snug" style="font-family: 'Oswald', sans-serif;">
                            Informasi Timeline
                        </h3>
                        <span class="lg:hidden w-8 h-8 rounded-md bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 transition-transform duration-200"
                              :class="{ 'rotate-180': mobileOpen }" aria-hidden="true">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </span>
                    </button>

                    <div class="mt-3.5 pt-4 border-t border-slate-100"
                         :class="mobileOpen ? 'block' : 'hidden lg:block'">

                        @if ($isBimtekEvent && !empty($courseTimelineSteps))
                            <ol class="space-y-5">
                                @foreach ($courseTimelineSteps as $step)
                                    @php
                                        $stepStatus = $step['status'] ?? 'upcoming';
                                        $isStepCompleted = $stepStatus === 'completed';
                                        $isStepActive = $stepStatus === 'active';
                                    @endphp
                                    <li class="relative pl-8">
                                        @if (!$loop->last)
                                            <span class="absolute left-[10px] top-6 -bottom-5 w-px {{ $isStepCompleted ? 'bg-emerald-300' : 'bg-slate-200' }}" aria-hidden="true"></span>
                                        @endif

                                        <span class="absolute left-0 top-0.5 w-[21px] h-[21px] rounded-full flex items-center justify-center text-[11px] font-semibold tabular-nums z-10 {{ $isStepCompleted ? 'bg-emerald-700 text-white' : ($isStepActive ? 'bg-[#0B5CFF] text-white' : 'bg-white text-slate-500 border border-slate-300') }}" aria-hidden="true">
                                            @if ($isStepCompleted)
                                                <i class="fas fa-check text-[9px]"></i>
                                            @else
                                                <span>{{ $step['display_step'] }}</span>
                                            @endif
                                        </span>

                                        <div class="min-w-0">
                                            <div class="flex items-baseline justify-between gap-2">
                                                <h4 class="text-sm font-semibold leading-snug {{ $isStepActive ? 'text-slate-900' : ($isStepCompleted ? 'text-slate-800' : 'text-slate-600') }}">
                                                    {{ $step['title'] }}
                                                </h4>
                                                <span class="inline-flex items-center gap-1.5 text-[11px] font-medium shrink-0 {{ $isStepActive ? 'text-[#0B5CFF]' : ($isStepCompleted ? 'text-emerald-700' : 'text-slate-500') }}">
                                                    @if (!$isStepCompleted)
                                                        <span class="w-1.5 h-1.5 rounded-full {{ $isStepActive ? 'bg-[#0B5CFF]' : 'bg-slate-300' }}" aria-hidden="true"></span>
                                                    @endif
                                                    {{ $isStepActive ? 'Berlangsung' : ($isStepCompleted ? 'Selesai' : 'Akan Datang') }}
                                                </span>
                                            </div>
                                            <p class="mt-1 text-xs text-slate-600 tabular-nums leading-relaxed">
                                                {{ $step['clean_date_range'] }}
                                            </p>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>

                            <div class="mt-5 pt-3.5 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                                <span class="text-slate-500 font-medium">Total Durasi</span>
                                <span class="font-semibold text-slate-900 tabular-nums">{{ $totalBimtekDays }} Hari</span>
                            </div>
                        @else
                            <div class="py-1 text-xs text-slate-600 leading-relaxed">
                                <p class="text-sm font-semibold text-slate-800 mb-1">Pembelajaran Mandiri</p>
                                <p>Pelatihan dapat diikuti secara fleksibel sesuai kecepatan belajar Anda.</p>
                            </div>
                        @endif
                    </div>
                </aside>
            </div>
        </div>
    </div>

    @push('scripts')
        @include('lms::user.course.partials.guide-assets')
        <script>
            (function () {
                const PAGE = 'course_player';
                const STEPS = [
                    {
                        element: '[data-tour="modul"]',
                        popover: {
                            title: '{{ $isBimtekEvent ? "Tahap 1: Agenda Pelaksanaan Harian" : "Tahap 1: Modul Pembelajaran Mandiri" }}',
                            description: '{!! addslashes($isBimtekEvent ? "Ikuti agenda pelatihan bertahap dari <strong>Hari 1 hingga hari terakhir</strong>. Pelajari <strong>materi mandiri</strong>, hadiri <strong>Zoom</strong>, dan selesaikan <strong>evaluasi harian</strong>." : "Pelajari materi topik secara berurutan & tekan <strong>Tandai Selesai</strong>. Tuntaskan <strong>kuis bab</strong> untuk membuka modul berikutnya.") !!}',
                            side: 'bottom',
                            align: 'start',
                        },
                    },
                    {
                        element: '[data-tour="evaluasi"]',
                        popover: {
                            title: 'Tahap 2: Evaluasi Akhir Pelatihan',
                            description: '{!! addslashes($isBimtekEvent ? "Ujian penentu kelulusan. Terbuka setelah seluruh <strong>materi mandiri tuntas</strong> dan <strong>presensi Zoom hari terakhir</strong> terverifikasi." : "Ujian penentu kelulusan. Terbuka otomatis setelah seluruh <strong>modul diselesaikan</strong>. Capai <strong>nilai KKM</strong> untuk lulus.") !!}',
                            side: 'top',
                            align: 'start',
                        },
                    },
                    @if ($isBimtekEvent)
                    {
                        element: '[data-tour="evaluasi-narasumber"]',
                        popover: {
                            title: 'Tahap 3: Evaluasi Narasumber',
                            description: 'Berikan penilaian dan umpan balik untuk <strong>narasumber pelatihan</strong>. Terbuka pada <strong>hari terakhir</strong> setelah sesi tatap muka (<strong>Zoom</strong>) dihadiri.',
                            side: 'top',
                            align: 'start',
                        },
                    },
                    @endif
                    {
                        element: '[data-tour="sertifikat"]',
                        popover: {
                            title: '{{ $isBimtekEvent ? "Tahap 4: Penerbitan Sertifikat Kelulusan" : "Tahap 3: Penerbitan Sertifikat Kelulusan" }}',
                            description: 'Dokumen resmi bukti kelulusan. Setelah <strong>seluruh tahapan tuntas</strong> dan <strong>lulus evaluasi</strong>, terbitkan serta unduh <strong>e-sertifikat resmi</strong> di sini.',
                            side: 'top',
                            align: 'start',
                        },
                    },
                ];

                window.startCoursePlayerTour = function () {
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