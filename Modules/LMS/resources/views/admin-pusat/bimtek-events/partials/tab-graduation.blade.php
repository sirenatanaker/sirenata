{{-- TAB 4: REKAP KELULUSAN LENGKAP & PENGAJUAN SERTIFIKAT KE PPSDM --}}
<div class="bg-white rounded-none sm:rounded-xl border-y border-x-0 sm:border border-slate-200 overflow-hidden">
    {{-- 1. Header Ringkasan & Aksi Ajukan PPSDM --}}
    <div class="bg-[#1D4E89] text-white px-4 sm:px-6 py-4 sm:py-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="space-y-1">
            <h2 class="text-sm sm:text-base font-semibold text-white">
                Rekap Kelulusan &amp; Pengajuan Sertifikat PPSDM
            </h2>
            <p class="text-xs sm:text-sm text-blue-100/90 tabular-nums">
                <span><strong class="font-semibold text-white">{{ $totalCompleted }}</strong> dari {{ $totalRegistered }} Peserta Tuntas</span>
                <span class="text-white/35 mx-1.5 select-none">·</span>
                <span class="font-semibold text-emerald-200">{{ $readyForPpsdmCount }} Siap Diajukan ke PPSDM</span>
                <span class="text-white/35 mx-1.5 select-none">·</span>
                <span>{{ $totalCertified }} Sertifikat Terbit</span>
            </p>
        </div>

        <a href="{{ route('admin-pusat.management-course.certificate-submissions.create', ['bimtek_event_id' => $event->id]) }}"
           class="inline-flex items-center justify-center gap-2 min-h-[40px] px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] transition-colors shrink-0">
            <i class="fas fa-file-signature text-xs"></i>
            <span>Ajukan Peserta Lulus ke PPSDM</span>
        </a>
    </div>

    {{-- 2. Tabel Final Rekap Syarat Kelulusan --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600">
                    <th class="py-3 px-4 w-12 text-center">No.</th>
                    <th class="py-3 px-4 min-w-[220px]">Nama Peserta</th>
                    <th class="py-3 px-4 min-w-[155px]">Progres Materi</th>
                    <th class="py-3 px-4 min-w-[175px] text-center">Absensi &amp; Bukti</th>
                    <th class="py-3 px-4 min-w-[130px] text-center">Evaluasi</th>
                    <th class="py-3 px-4 min-w-[140px] text-center">Survei Narasumber</th>
                    <th class="py-3 px-4 min-w-[175px]">Status PPSDM</th>
                    <th class="py-3 px-4 min-w-[175px]">Nomor Sertifikat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse ($participants as $idx => $p)
                    @php
                        $dayTarget = max(1, $totalSessionsCount ?: $totalAgendaDays);
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3.5 px-4 text-center font-medium text-slate-400 tabular-nums">
                            {{ $idx + 1 }}
                        </td>
                        <td class="py-3.5 px-4">
                            <p class="font-semibold text-slate-900">{{ $p->user_name }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $p->user_email }}</p>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-2">
                                <div class="w-20 bg-slate-200 rounded-full h-1.5 overflow-hidden">
                                    <div class="{{ $p->progress >= 100 ? 'bg-emerald-600' : 'bg-[#0B5CFF]' }} h-1.5 rounded-full" style="width: {{ $p->progress }}%"></div>
                                </div>
                                <span class="text-xs sm:text-sm font-semibold text-slate-700 tabular-nums">{{ $p->progress }}%</span>
                            </div>
                            @if ($p->status === 'completed')
                                <span class="text-xs text-emerald-700 font-medium">Tuntas</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center tabular-nums">
                            <div class="inline-flex flex-col items-center gap-0.5 text-xs sm:text-sm">
                                <span class="font-semibold {{ $p->attended_sessions_count >= $dayTarget ? 'text-emerald-700' : ($p->attended_sessions_count > 0 ? 'text-amber-700' : 'text-slate-500') }}">
                                    Presensi: {{ $p->attended_sessions_count }} / {{ $dayTarget }} hari
                                </span>
                                <span class="text-slate-600">
                                    Bukti Zoom: {{ $p->proof_submitted_count }} / {{ max(1, $totalAgendaDays) }} hari
                                </span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-center tabular-nums">
                            <span class="font-semibold {{ $p->eval_total_count > 0 && $p->eval_passed_count >= $p->eval_total_count ? 'text-emerald-700' : 'text-slate-600' }}">
                                {{ $p->eval_passed_count }} / {{ $p->eval_total_count }} lulus
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center tabular-nums">
                            @if ($p->has_evaluated)
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700">
                                    <i class="fas fa-star text-amber-400 text-[11px]"></i>
                                    <span>{{ number_format($p->evaluation?->average_rating, 1) }}</span>
                                </span>
                            @else
                                <span class="text-xs text-slate-400">Belum</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            @if ($p->official_cert_number)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700">
                                    Sertifikat Terbit
                                </span>
                            @elseif ($p->cert_submission_status === 'diajukan_ke_ppsdm')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-amber-50 text-amber-700">
                                    Diajukan ke PPSDM
                                </span>
                            @elseif ($p->status === 'completed')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-blue-50 text-[#0B5CFF]">
                                    Siap Diajukan
                                </span>
                            @else
                                <span class="text-xs text-slate-400">Belum memenuhi syarat</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            @if ($p->official_cert_number)
                                <span class="font-mono text-xs sm:text-sm font-semibold text-slate-900 block">{{ $p->official_cert_number }}</span>
                                @if ($p->certificate_code)
                                    <a href="{{ route('verify-certificate', $p->certificate_code) }}" target="_blank" class="text-xs font-medium text-[#0B5CFF] hover:underline">
                                        Cek Validasi QR
                                    </a>
                                @endif
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-10 text-center text-sm text-slate-400">
                            Belum ada peserta yang mendaftar pada gelombang event ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
