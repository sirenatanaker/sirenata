{{-- TAB 1: RINGKASAN TIMELINE VERTIKAL 3 TAHAPAN EVENT --}}
@php
    $regState = ($regStart && $regEnd && $now->between($regStart, $regEnd))
        ? 'active'
        : (($regEnd && $now->greaterThan($regEnd)) ? 'done' : 'upcoming');

    $execState = ($execStart && $execEnd && $now->between($execStart, $execEnd))
        ? 'active'
        : (($execEnd && $now->greaterThan($execEnd)) ? 'done' : 'upcoming');

    $evalState = ($evalStart && $evalEnd && $now->between($evalStart, $evalEnd))
        ? 'active'
        : (($evalEnd && $now->greaterThan($evalEnd)) ? 'done' : 'upcoming');
@endphp

<div class="relative space-y-4 sm:space-y-5 px-4 sm:px-0">
    {{-- Garis Vertikal Penghubung Timeline --}}
    <div class="absolute left-10 sm:left-7 top-6 bottom-6 w-px bg-slate-200 -translate-x-1/2 pointer-events-none z-0"></div>

    {{-- TAHAP 1: PERIODE PENDAFTARAN --}}
    <div class="relative flex items-start gap-3.5 sm:gap-5">
        <div class="relative z-10 w-12 h-12 sm:w-14 sm:h-14 rounded-xl shrink-0 flex flex-col items-center justify-center border
            {{ $regState === 'done' ? 'bg-emerald-600 text-white border-emerald-600' : ($regState === 'active' ? 'bg-[#1D4E89] text-white border-[#1D4E89]' : 'bg-white text-slate-700 border-slate-200') }}">
            <span class="text-[10px] font-medium {{ $regState === 'upcoming' ? 'text-slate-400' : 'text-white/80' }} leading-none">Tahap</span>
            <span class="text-base sm:text-lg font-semibold tabular-nums leading-tight mt-0.5">1</span>
        </div>

        <div class="flex-1 min-w-0 bg-white rounded-xl border border-slate-200 p-4 sm:p-5 space-y-3">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Periode Pendaftaran</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Calon peserta melakukan pendaftaran mandiri melalui katalog pelatihan.
                    </p>
                </div>
                @if ($regState === 'active')
                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 text-[#0B5CFF]">Sedang Dibuka</span>
                @elseif ($regState === 'done')
                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700">Selesai</span>
                @else
                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-slate-100 text-slate-600">Mendatang</span>
                @endif
            </div>

            <div class="flex items-center gap-2 pt-2.5 border-t border-slate-100 text-xs sm:text-sm font-medium text-slate-800 tabular-nums">
                <i class="far fa-calendar-alt text-slate-400 text-xs"></i>
                @if ($regStart && $regEnd)
                    <span>{{ $regStart->translatedFormat('d M Y') }} – {{ $regEnd->translatedFormat('d M Y') }}</span>
                @else
                    <span class="text-slate-500">Otomatis sebelum pelaksanaan</span>
                @endif
            </div>
        </div>
    </div>

    {{-- TAHAP 2: PERIODE PELAKSANAAN & LIVE ZOOM --}}
    <div class="relative flex items-start gap-3.5 sm:gap-5">
        <div class="relative z-10 w-12 h-12 sm:w-14 sm:h-14 rounded-xl shrink-0 flex flex-col items-center justify-center border
            {{ $execState === 'done' ? 'bg-emerald-600 text-white border-emerald-600' : ($execState === 'active' ? 'bg-[#1D4E89] text-white border-[#1D4E89]' : 'bg-white text-slate-700 border-slate-200') }}">
            <span class="text-[10px] font-medium {{ $execState === 'upcoming' ? 'text-slate-400' : 'text-white/80' }} leading-none">Tahap</span>
            <span class="text-base sm:text-lg font-semibold tabular-nums leading-tight mt-0.5">2</span>
        </div>

        <div class="flex-1 min-w-0 bg-white rounded-xl border border-slate-200 p-4 sm:p-5 space-y-4">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Periode Pelaksanaan &amp; Live Zoom</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Peserta mengikuti rangkaian pembelajaran materi, sesi tatap muka Live Zoom, serta presensi dan pengumpulan evaluasi harian.
                    </p>
                </div>
                @if ($execState === 'active')
                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-amber-50 text-amber-700">Sedang Berlangsung</span>
                @elseif ($execState === 'done')
                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700">Selesai</span>
                @else
                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-slate-100 text-slate-600">Mendatang</span>
                @endif
            </div>

            <div class="flex items-center gap-2 pt-2.5 border-t border-slate-100 text-xs sm:text-sm font-medium text-slate-800 tabular-nums">
                <i class="far fa-calendar-alt text-slate-400 text-xs"></i>
                @if ($execStart && $execEnd)
                    <span>{{ $execStart->translatedFormat('d M Y') }} – {{ $execEnd->translatedFormat('d M Y') }}</span>
                @else
                    <span class="text-slate-500">Jadwal pelaksanaan belum ditentukan</span>
                @endif
            </div>

            {{-- Detail Ruang & Jadwal Sesi Zoom (Flat tanpa nested card) --}}
            <div class="pt-4 border-t border-slate-100 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    <span class="text-xs sm:text-sm font-semibold text-slate-900">
                        {{ $event->sessions->isNotEmpty() ? 'Jadwal Sesi Zoom Harian (' . $event->sessions->count() . ' Sesi)' : 'Sesi Tatap Muka Zoom Utama' }}
                    </span>
                    @if ($event->zoom_url)
                        <a href="{{ $event->zoom_url }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-1.5 min-h-[38px] px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold bg-[#0B5CFF] hover:bg-[#094EE0] text-white transition-colors shrink-0">
                            <i class="fas fa-video text-xs"></i>
                            <span>Buka Ruang Zoom</span>
                        </a>
                    @endif
                </div>

                @if ($event->sessions->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-3 pt-1 text-xs">
                        @foreach ($event->sessions as $s)
                            <div class="space-y-0.5 pl-3 border-l-2 border-[#1D4E89]/30">
                                <p class="font-semibold text-slate-900">{{ $s->title }}</p>
                                <p class="text-slate-600 tabular-nums">{{ $s->schedule_formatted }}</p>
                                @if ($s->attendance_start_at || $s->attendance_end_at)
                                    <p class="text-slate-500 tabular-nums">Presensi: {{ $s->attendance_schedule_formatted }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-1 text-xs sm:text-sm text-slate-600 tabular-nums">
                        <span>Jadwal: <strong class="font-semibold text-slate-900">{{ $event->zoom_schedule_formatted }}</strong></span>
                        @if ($event->zoom_meeting_id)
                            <span>Meeting ID: <strong class="font-semibold text-slate-900">{{ $event->zoom_meeting_id }}</strong></span>
                        @endif
                        @if ($event->zoom_passcode)
                            <span>Passcode: <strong class="font-semibold text-slate-900">{{ $event->zoom_passcode }}</strong></span>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- TAHAP 3: PERIODE EVALUASI & PENGAJUAN SERTIFIKASI --}}
    <div class="relative flex items-start gap-3.5 sm:gap-5">
        <div class="relative z-10 w-12 h-12 sm:w-14 sm:h-14 rounded-xl shrink-0 flex flex-col items-center justify-center border
            {{ $evalState === 'done' ? 'bg-emerald-600 text-white border-emerald-600' : ($evalState === 'active' ? 'bg-[#1D4E89] text-white border-[#1D4E89]' : 'bg-white text-slate-700 border-slate-200') }}">
            <span class="text-[10px] font-medium {{ $evalState === 'upcoming' ? 'text-slate-400' : 'text-white/80' }} leading-none">Tahap</span>
            <span class="text-base sm:text-lg font-semibold tabular-nums leading-tight mt-0.5">3</span>
        </div>

        <div class="flex-1 min-w-0 bg-white rounded-xl border border-slate-200 p-4 sm:p-5 space-y-3">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Periode Evaluasi &amp; Pengajuan Sertifikasi</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Masa penyelesaian evaluasi akhir serta pengajuan penerbitan sertifikat peserta yang lulus ke PPSDM.
                    </p>
                </div>
                @if ($evalState === 'active')
                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-amber-50 text-amber-700">Masa Evaluasi</span>
                @elseif ($evalState === 'done')
                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700">Selesai</span>
                @else
                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-slate-100 text-slate-600">Mendatang</span>
                @endif
            </div>

            <div class="flex items-center gap-2 pt-2.5 border-t border-slate-100 text-xs sm:text-sm font-medium text-slate-800 tabular-nums">
                <i class="far fa-calendar-alt text-slate-400 text-xs"></i>
                @if ($evalStart && $evalEnd)
                    <span>{{ $evalStart->translatedFormat('d M Y') }} – {{ $evalEnd->translatedFormat('d M Y') }}</span>
                @else
                    <span class="text-slate-500">Jadwal evaluasi &amp; sertifikasi belum ditentukan</span>
                @endif
            </div>
        </div>
    </div>
</div>
