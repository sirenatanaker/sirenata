<x-dashboard::layouts.dashboard title="Pusat Kendali Gelombang Bimtek - Admin Pusat">
    @push('styles')
        <style>
            @media (min-width: 1024px) {
                .timeline-arrow-start {
                    clip-path: polygon(0 0, calc(100% - 14px) 0, 100% 50%, calc(100% - 14px) 100%, 0 100%);
                    padding-left: 1rem;
                    padding-right: 1.6rem;
                }
                .timeline-arrow-mid {
                    clip-path: polygon(0 0, calc(100% - 14px) 0, 100% 50%, calc(100% - 14px) 100%, 0 100%, 14px 50%);
                    padding-left: 1.7rem;
                    padding-right: 1.6rem;
                }
                .timeline-arrow-end {
                    clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%, 14px 50%);
                    padding-left: 1.7rem;
                    padding-right: 1rem;
                }
            }
        </style>
    @endpush

    <div class="w-full px-0 py-2 sm:px-8 sm:py-6 lg:px-10 xl:px-12 max-w-full mx-auto space-y-5">

        {{-- Breadcrumb Navigation --}}
        <nav class="flex px-4 sm:px-0" aria-label="Breadcrumb">
            <ol class="inline-flex items-center gap-1.5 text-sm">
                <li>
                    <a href="{{ route('admin-pusat.management-course.bimtek-events.index') }}"
                       class="font-medium text-slate-500 hover:text-slate-900 transition-colors">
                        Periode Event
                    </a>
                </li>
                <li class="inline-flex items-center gap-1.5">
                    <i class="fas fa-chevron-right text-[11px] text-slate-300"></i>
                    <span class="font-semibold text-slate-900">
                        Pusat Kendali Event
                    </span>
                </li>
            </ol>
        </nav>

        @php
            $now = now();
            $regStart = $event->registration_start_at ?? $event->start_date?->copy()->subDays(7);
            $regEnd = $event->registration_end_at ?? $event->start_date?->copy()->subDay();
            $execStart = $event->start_date;
            $execEnd = $event->end_date;
            $evalStart = $event->assessment_start_at ?? $event->end_date;
            $evalEnd = $event->assessment_end_at ?? $event->end_date?->copy()->addDays(3);

            $overallStart = $event->overall_start_at;
            $overallEnd = $event->overall_end_at;
            $totalDays = ($overallStart && $overallEnd)
                ? max(1, (int) $overallStart->copy()->startOfDay()->diffInDays($overallEnd->copy()->startOfDay()) + 1)
                : 0;
            $isUnlimitedQuota = is_null($event->quota) || $event->quota <= 0;
            $quotaPercent = (!$isUnlimitedQuota && $event->quota > 0)
                ? min(100, round(($totalRegistered / $event->quota) * 100))
                : 0;
        @endphp

        {{-- Header Banner Utama Event + Navigasi Panah 4 Tahap --}}
        <div class="p-5 sm:p-6 lg:p-7 rounded-none sm:rounded-xl bg-[#1D4E89] text-white space-y-5">
            <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4 border-b border-white/15 pb-5">
                <div class="space-y-1.5 min-w-0">
                    <p class="text-xs sm:text-sm font-medium text-blue-100/90 truncate">
                        {{ $event->course?->name ?? '-' }}
                    </p>
                    <h1 class="text-xl sm:text-2xl lg:text-[28px] font-medium tracking-tight text-white leading-snug"
                        style="font-family: 'Oswald', sans-serif;">
                        {{ $event->batch_name }}
                    </h1>
                </div>

                <div class="flex items-center gap-2 flex-wrap shrink-0">
                    <a href="{{ route('admin-pusat.management-course.bimtek-events.edit', $event->id) }}"
                       class="inline-flex items-center justify-center gap-2 min-h-[40px] px-4 py-2 text-xs sm:text-sm font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] rounded-lg transition-colors">
                        <i class="fas fa-pen text-xs"></i>
                        <span>Edit Event &amp; Jadwal</span>
                    </a>
                </div>
            </div>

            {{-- Info Linimasa & Kapasitas --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-xs font-medium text-blue-100/85">Linimasa Keseluruhan Program</span>
                        @if ($totalDays > 0)
                            <span class="text-xs font-semibold text-white/90 tabular-nums">
                                · {{ $totalDays }} Hari
                            </span>
                        @endif
                    </div>
                    <p class="text-base sm:text-lg font-semibold text-white tabular-nums">
                        {{ $event->overall_timeline_formatted }}
                    </p>
                </div>

                <div class="w-full md:w-76 space-y-1.5">
                    @if ($isUnlimitedQuota)
                        <div class="flex items-center justify-between text-xs sm:text-sm text-blue-100/85">
                            <span>Kapasitas Pendaftaran</span>
                            <span class="font-semibold text-white">Tanpa Batas</span>
                        </div>
                        <p class="text-xs sm:text-sm text-blue-100/90 tabular-nums">
                            <strong class="font-semibold text-white">{{ $totalRegistered }}</strong> peserta terdaftar
                        </p>
                    @else
                        <div class="flex justify-between text-xs sm:text-sm text-blue-100/90 tabular-nums">
                            <span>Kuota ({{ $totalRegistered }} / {{ $event->quota }} Peserta)</span>
                            <span class="font-semibold text-white">{{ $quotaPercent }}%</span>
                        </div>
                        <div class="w-full bg-white/20 rounded-full h-2 overflow-hidden">
                            <div class="bg-white h-2 rounded-full transition-all" style="width: {{ $quotaPercent }}%"></div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Navigasi 4 Tab Berurutan Desain Card Panah --}}
            <div class="border-t border-white/15 pt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2 lg:gap-1.5">
                @php
                    $tabs = [
                        [
                            'key'        => 'overview',
                            'num'        => '1',
                            'label'      => 'Ringkasan & Jadwal',
                            'sub'        => 'Linimasa 3 Tahap Event',
                            'badge'      => null,
                            'arrowClass' => 'timeline-arrow-start rounded-lg lg:rounded-none lg:rounded-l-lg',
                        ],
                        [
                            'key'        => 'attendance',
                            'num'        => '2',
                            'label'      => 'Absensi Harian',
                            'sub'        => "{$totalAgendaDays} Hari Agenda Zoom",
                            'badge'      => null,
                            'arrowClass' => 'timeline-arrow-mid rounded-lg lg:rounded-none',
                        ],
                        [
                            'key'        => 'evaluation',
                            'num'        => '3',
                            'label'      => 'Penilaian Evaluasi',
                            'sub'        => $pendingEvalTotal > 0 ? "{$pendingEvalTotal} Menunggu Dinilai" : 'Harian & Evaluasi Akhir',
                            'badge'      => null,
                            'arrowClass' => 'timeline-arrow-mid rounded-lg lg:rounded-none',
                        ],
                        [
                            'key'        => 'graduation',
                            'num'        => '4',
                            'label'      => 'Kelulusan & PPSDM',
                            'sub'        => "{$totalCompleted} Tuntas · {$totalCertified} Terbit",
                            'badge'      => $readyForPpsdmCount > 0 ? ['text' => $readyForPpsdmCount, 'cls' => 'bg-emerald-500 text-white'] : null,
                            'arrowClass' => 'timeline-arrow-end rounded-lg lg:rounded-none lg:rounded-r-lg',
                        ],
                    ];
                @endphp

                @foreach ($tabs as $t)
                    @php $isCurrent = $activeTab === $t['key']; @endphp
                    <a href="{{ route('admin-pusat.management-course.bimtek-events.show', ['bimtek_event' => $event->id, 'tab' => $t['key']]) }}"
                       class="{{ $t['arrowClass'] }} flex items-center gap-3 py-3 px-4 transition-colors {{ $isCurrent ? 'bg-white text-slate-900' : 'bg-white/10 hover:bg-white/[0.18] text-white' }}">
                        <span class="w-7 h-7 rounded-full text-xs font-semibold tabular-nums flex items-center justify-center shrink-0 {{ $isCurrent ? 'bg-[#0B5CFF] text-white' : 'bg-white/15 text-white' }}">
                            {{ $t['num'] }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-1.5">
                                <span class="text-sm font-semibold truncate {{ $isCurrent ? 'text-slate-900' : 'text-white' }}">
                                    {{ $t['label'] }}
                                </span>
                                @if ($t['badge'])
                                    <span class="px-1.5 py-0.5 rounded-full text-[11px] font-semibold leading-none shrink-0 tabular-nums {{ $t['badge']['cls'] }}">
                                        {{ $t['badge']['text'] }}
                                    </span>
                                @endif
                            </div>
                            <div class="text-xs truncate mt-0.5 tabular-nums {{ $isCurrent ? 'text-slate-500' : 'text-blue-100/85' }}">
                                {{ $t['sub'] }}
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Konten Tab Aktif --}}
        @if ($activeTab === 'overview')
            @include('lms::admin-pusat.bimtek-events.partials.tab-overview')
        @elseif ($activeTab === 'attendance')
            @include('lms::admin-pusat.bimtek-events.partials.tab-attendance')
        @elseif ($activeTab === 'evaluation')
            @include('lms::admin-pusat.bimtek-events.partials.tab-evaluation')
        @elseif ($activeTab === 'graduation')
            @include('lms::admin-pusat.bimtek-events.partials.tab-graduation')
        @endif

        {{-- Pop-up Notifikasi Penilaian (Otomatis / Manual / Publikasi) --}}
        @if (session('grading_popup'))
            @php $popup = session('grading_popup'); @endphp
            <div x-data="{ open: true }"
                 x-show="open"
                 x-cloak
                 @keydown.escape.window="open = false"
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50">
                <div class="fixed inset-0" @click="open = false"></div>

                <div class="relative z-10 w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-xl overflow-hidden">
                    <div class="p-6 space-y-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs font-medium text-emerald-700">
                                    {{ $popup['method'] ?? 'Penilaian Selesai' }}
                                </p>
                                <h3 class="text-lg font-semibold text-slate-900 mt-0.5 leading-snug">
                                    {{ $popup['title'] ?? 'Berhasil Menilai' }}
                                </h3>
                            </div>
                            <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">
                                <i class="fas fa-times text-sm"></i>
                            </button>
                        </div>

                        <div class="border-y border-slate-100 py-3 space-y-2 text-sm">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500">Peserta</span>
                                <span class="font-semibold text-slate-900">{{ $popup['student_name'] ?? '-' }}</span>
                            </div>
                            @if (!is_null($popup['score'] ?? null))
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-slate-500">Nilai Akhir</span>
                                    <span class="font-semibold tabular-nums {{ !empty($popup['is_passed']) ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $popup['score'] }} ({{ !empty($popup['is_passed']) ? 'Lulus' : 'Perlu Revisi' }})
                                    </span>
                                </div>
                            @elseif (!empty($popup['summary']))
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-slate-500">Status</span>
                                    <span class="font-semibold text-slate-800">{{ $popup['summary'] }}</span>
                                </div>
                            @endif
                        </div>

                        @if (!empty($popup['message']))
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                {{ $popup['message'] }}
                            </p>
                        @endif

                        <div class="pt-1 flex justify-end">
                            <button type="button"
                                    @click="open = false"
                                    class="min-h-[40px] px-5 py-2 rounded-lg text-sm font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] transition-colors cursor-pointer">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>
</x-dashboard::layouts.dashboard>
