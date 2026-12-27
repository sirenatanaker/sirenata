{{-- TAB 2: ABSENSI & BUKTI SCREENSHOT ZOOM HARIAN (TIMELINE -> CONTAINER MASTER DETAIL) --}}
<div class="space-y-5">
    @if (!$activeAttendanceDay)
        {{-- Timeline Agenda Harian --}}
        <div class="relative space-y-4 sm:space-y-5 px-4 sm:px-0">
            @if ($attendanceDays->count() > 1)
                <div class="absolute left-10 sm:left-7 top-6 bottom-6 w-px bg-slate-200 -translate-x-1/2 pointer-events-none z-0"></div>
            @endif

            @forelse ($attendanceDays as $day)
                @php
                    $hasActivity = $day->attended_count > 0 || $day->proof_count > 0;
                    $allAttended = $day->total_participants > 0 && $day->attended_count >= $day->total_participants;
                @endphp
                <div class="relative flex items-start gap-3.5 sm:gap-5">
                    <div class="relative z-10 w-12 h-12 sm:w-14 sm:h-14 rounded-xl shrink-0 flex flex-col items-center justify-center border
                        {{ $hasActivity ? 'bg-[#1D4E89] text-white border-[#1D4E89]' : 'bg-white text-slate-700 border-slate-200' }}">
                        <span class="text-[10px] font-medium {{ $hasActivity ? 'text-white/80' : 'text-slate-400' }} leading-none">Hari</span>
                        <span class="text-base sm:text-lg font-semibold tabular-nums leading-tight mt-0.5">{{ $day->day_number }}</span>
                        @if ($allAttended)
                            <span class="absolute -top-1.5 -right-1.5 w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[9px] ring-2 ring-white">
                                <i class="fas fa-check"></i>
                            </span>
                        @endif
                    </div>

                    <div class="flex-1 min-w-0 bg-white rounded-xl border border-slate-200 p-4 sm:p-5 hover:border-slate-300 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1.5 min-w-0 flex-1">
                            <div>
                                <div class="text-xs sm:text-sm font-medium text-slate-500 tabular-nums">
                                    Agenda ke-{{ $day->day_number }}{{ $day->day_date ? ' · ' . $day->day_date : '' }}
                                </div>
                                <h3 class="text-base font-semibold text-slate-900 leading-snug mt-0.5">
                                    {{ $day->title }}
                                </h3>
                            </div>

                            <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs sm:text-sm tabular-nums">
                                <span class="font-semibold {{ $allAttended ? 'text-emerald-700' : 'text-slate-800' }}">{{ $day->attended_count }} / {{ $day->total_participants }} Sudah Presensi</span>
                                <span class="text-slate-300 select-none">·</span>
                                <span class="text-slate-600">{{ $day->proof_count }} / {{ $day->total_participants }} Unggah Bukti Zoom</span>
                            </div>
                        </div>

                        <a href="{{ route('admin-pusat.management-course.bimtek-events.show', ['bimtek_event' => $event->id, 'tab' => 'attendance', 'section_id' => $day->section->id]) }}"
                           class="inline-flex items-center justify-center gap-2 min-h-[40px] px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold text-slate-700 bg-slate-50 hover:bg-[#0B5CFF] hover:text-white border border-slate-200 hover:border-[#0B5CFF] transition-colors shrink-0">
                            <span>Lihat Daftar Peserta</span>
                            <i class="fas fa-chevron-right text-[11px]"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                    Belum ada agenda harian pada master kursus ini.
                </div>
            @endforelse
        </div>
    @else
        {{-- Container Master Detail Absensi Harian --}}
        <div class="bg-white rounded-none sm:rounded-xl border-y border-x-0 sm:border border-slate-200 overflow-hidden">
            {{-- 1. Sub-Header Agenda Terpilih --}}
            <div class="p-4 sm:p-5 border-b border-slate-200 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs font-medium text-slate-500 tabular-nums">
                        Absensi Harian{{ $activeAttendanceDay->day_date ? ' · ' . $activeAttendanceDay->day_date : '' }}
                    </p>
                    <h2 class="text-base sm:text-lg font-semibold text-slate-900 mt-0.5 wrap-break-word">
                        Agenda ke-{{ $activeAttendanceDay->day_number }}: {{ $activeAttendanceDay->title }}
                    </h2>
                </div>
                <a href="{{ route('admin-pusat.management-course.bimtek-events.show', ['bimtek_event' => $event->id, 'tab' => 'attendance']) }}"
                   class="inline-flex items-center justify-center gap-2 min-h-[38px] px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold text-slate-700 bg-white hover:bg-slate-100 border border-slate-300 transition-colors shrink-0">
                    <i class="fas fa-arrow-left text-xs text-slate-400"></i>
                    <span>Kembali ke Daftar Agenda</span>
                </a>
            </div>

            {{-- 2. Bar Pencarian & Filter Peserta --}}
            <form action="{{ route('admin-pusat.management-course.bimtek-events.show', $event->id) }}" method="GET"
                  class="p-4 border-b border-slate-200 bg-white flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                <input type="hidden" name="tab" value="attendance">
                <input type="hidden" name="section_id" value="{{ $activeAttendanceDay->section->id }}">

                <input type="text"
                       name="att_search"
                       value="{{ $attSearch }}"
                       placeholder="Cari nama, email, atau instansi peserta..."
                       class="flex-1 min-h-[40px] px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:border-[#0B5CFF] focus:ring-1 focus:ring-[#0B5CFF] outline-none">

                <select name="att_filter" onchange="this.form.submit()"
                        class="min-h-[40px] px-3.5 py-2 text-sm rounded-lg border border-slate-300 bg-white focus:border-[#0B5CFF] focus:ring-1 focus:ring-[#0B5CFF] outline-none">
                    <option value="all" @selected($attFilter === 'all')>Semua Peserta ({{ $attendanceSummary['all'] }})</option>
                    <option value="complete" @selected($attFilter === 'complete')>Lengkap: Presensi &amp; Bukti ({{ $attendanceSummary['complete'] }})</option>
                    <option value="proof_not_attended" @selected($attFilter === 'proof_not_attended')>Sudah Bukti, Belum Presensi ({{ $attendanceSummary['proof_not_attended'] ?? 0 }})</option>
                    <option value="attended" @selected($attFilter === 'attended')>Sudah Presensi Zoom ({{ $attendanceSummary['attended'] }})</option>
                    <option value="not_attended" @selected($attFilter === 'not_attended')>Belum Presensi Zoom ({{ $attendanceSummary['not_attended'] }})</option>
                    <option value="proof_submitted" @selected($attFilter === 'proof_submitted')>Sudah Unggah Bukti ({{ $attendanceSummary['proof_submitted'] }})</option>
                    <option value="proof_missing" @selected($attFilter === 'proof_missing')>Belum Unggah Bukti ({{ $attendanceSummary['proof_missing'] }})</option>
                </select>

                <div class="flex items-center gap-2 shrink-0">
                    @if ($attSearch !== '' || ($attFilter !== 'all' && $attFilter !== ''))
                        <a href="{{ route('admin-pusat.management-course.bimtek-events.show', ['bimtek_event' => $event->id, 'tab' => 'attendance', 'section_id' => $activeAttendanceDay->section->id]) }}"
                           class="inline-flex items-center justify-center min-h-[40px] px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-lg border border-slate-300">
                            Reset
                        </a>
                    @endif
                    <button type="submit"
                            class="min-h-[40px] px-5 py-2 text-sm font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] rounded-lg transition-colors cursor-pointer">
                        Terapkan
                    </button>
                </div>
            </form>

            {{-- 2b. Bar Aksi Massal Presensi --}}
            @php
                $proofNotAttendedCount = (int) ($attendanceSummary['proof_not_attended'] ?? 0);
            @endphp
            <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5">
                <p class="text-xs sm:text-sm text-slate-600">
                    @if ($proofNotAttendedCount > 0)
                        <span class="font-semibold text-slate-900 tabular-nums">{{ $proofNotAttendedCount }} peserta</span> sudah mengunggah bukti Zoom namun belum tercatat presensi.
                    @else
                        Seluruh peserta yang sudah mengunggah bukti Zoom pada agenda ini telah tercatat presensi.
                    @endif
                </p>
                @if ($proofNotAttendedCount > 0)
                    <button type="button"
                            @click="$dispatch('open-modal', 'confirm-bulk-presence')"
                            class="inline-flex items-center justify-center gap-2 min-h-[38px] px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] transition-colors cursor-pointer shrink-0">
                        <i class="fas fa-check-double text-xs"></i>
                        <span>Tandai Hadir Semua yang Sudah Unggah Bukti ({{ $proofNotAttendedCount }})</span>
                    </button>
                @else
                    <button type="button" disabled
                            class="inline-flex items-center justify-center gap-2 min-h-[38px] px-4 py-2 rounded-lg text-xs sm:text-sm font-medium text-slate-400 bg-slate-100 border border-slate-200 cursor-not-allowed shrink-0">
                        <i class="fas fa-check-double text-xs"></i>
                        <span>Tandai Hadir yang Sudah Unggah Bukti (0)</span>
                    </button>
                @endif
            </div>

            {{-- 3. Daftar Peserta Bernomor --}}
            <div class="divide-y divide-slate-200">
                @forelse ($attendanceRows as $row)
                    @php
                        $rowNumber = ($attendanceRows->firstItem() ?? 1) + $loop->index;
                        $proof = $row->proof;
                    @endphp
                    <div x-data="{ expanded: false }">
                        <div @click="expanded = !expanded"
                             class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 cursor-pointer hover:bg-slate-50/70 transition-colors select-none">
                            <div class="flex items-start gap-3 sm:gap-4 min-w-0 flex-1">
                                <span class="text-sm sm:text-base font-medium text-slate-400 tabular-nums shrink-0 leading-snug w-7 text-right">
                                    {{ $rowNumber }}.
                                </span>

                                <div class="space-y-1 min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5">
                                        <h3 class="text-sm sm:text-base font-semibold text-slate-900 leading-snug">{{ $row->name }}</h3>
                                        @if ($row->instansi)
                                            <span class="text-xs sm:text-sm text-slate-500">({{ $row->instansi }})</span>
                                        @endif
                                    </div>
                                    <p class="text-xs sm:text-sm text-slate-500">{{ $row->email }}</p>

                                    <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 pt-0.5 text-xs sm:text-sm tabular-nums">
                                        @if ($row->is_attended)
                                            <span class="font-semibold text-emerald-700">
                                                Sudah Presensi{{ $row->attended_at ? ' (' . $row->attended_at->translatedFormat('d M Y, H:i') . ' WIB)' : '' }}
                                            </span>
                                        @else
                                            <span class="font-semibold text-amber-700">Belum Presensi</span>
                                        @endif

                                        <span class="text-slate-300 select-none">·</span>

                                        @if ($row->has_proof)
                                            <span class="font-medium text-emerald-700">Bukti Zoom Terkumpul</span>
                                        @else
                                            <span class="font-medium text-amber-700">Belum Unggah Bukti</span>
                                        @endif

                                        @if ($proof?->submitted_at)
                                            <span class="text-slate-300 select-none">·</span>
                                            <span class="text-slate-500">Diunggah {{ $proof->submitted_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-end gap-2 shrink-0">
                                <span class="inline-flex items-center gap-1.5 min-h-[36px] px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors">
                                    <span x-text="expanded ? 'Tutup' : 'Detail & Aksi'"></span>
                                    <i class="fas fa-chevron-down text-[11px] text-slate-400 transition-transform duration-200" :class="{ 'rotate-180': expanded }"></i>
                                </span>
                            </div>
                        </div>

                        {{-- Area Expand Flat (1 lapisan permukaan, tanpa nested card) --}}
                        <div x-show="expanded" x-collapse x-cloak class="border-t border-slate-100 bg-slate-50/70 px-4 sm:px-6 py-4 sm:py-5 space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm">
                                <div class="space-y-0.5">
                                    <p class="text-slate-500">Status Presensi Zoom</p>
                                    <p class="font-semibold {{ $row->is_attended ? 'text-emerald-700' : 'text-amber-700' }}">
                                        {{ $row->is_attended ? 'Sudah Melakukan Presensi' : 'Belum Melakukan Presensi' }}
                                    </p>
                                    @if ($row->attended_at)
                                        <p class="text-xs text-slate-500 tabular-nums">{{ $row->attended_at->translatedFormat('d F Y, H:i') }} WIB</p>
                                    @elseif ($row->joined_at)
                                        <p class="text-xs text-slate-500 tabular-nums">Klik Zoom: {{ $row->joined_at->translatedFormat('d M Y, H:i') }} WIB</p>
                                    @endif
                                </div>

                                <div class="space-y-0.5">
                                    <p class="text-slate-500">Status Bukti Screenshot</p>
                                    <p class="font-semibold {{ $row->has_proof ? 'text-emerald-700' : 'text-amber-700' }}">
                                        {{ $row->has_proof ? 'Sudah Mengunggah Bukti' : 'Belum Mengunggah Bukti' }}
                                    </p>
                                    @if ($proof?->submitted_at)
                                        <p class="text-xs text-slate-500 tabular-nums">{{ $proof->submitted_at->translatedFormat('d F Y, H:i') }} WIB</p>
                                    @endif
                                </div>
                            </div>

                            @if ($proof && $proof->file_url)
                                <div class="pt-3 border-t border-slate-200/80 flex flex-col sm:flex-row sm:items-center gap-3.5">
                                    <a href="{{ $proof->file_url }}" target="_blank" rel="noopener noreferrer"
                                       class="w-28 h-20 rounded-lg border border-slate-200 overflow-hidden bg-white shrink-0 block hover:opacity-90 transition-opacity">
                                        <img src="{{ $proof->file_url }}" alt="Screenshot Zoom {{ $row->name }}" class="w-full h-full object-cover">
                                    </a>
                                    <div class="space-y-1.5 min-w-0">
                                        <p class="text-xs font-semibold text-slate-700">Screenshot Bukti Mengikuti Zoom</p>
                                        <a href="{{ $proof->file_url }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-2 min-h-[36px] px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] transition-colors">
                                            <i class="fas fa-image"></i>
                                            <span>Lihat Screenshot Penuh</span>
                                            <i class="fas fa-external-link-alt text-[11px] opacity-80"></i>
                                        </a>
                                    </div>
                                </div>
                            @elseif ($proof && empty($proof->file_path))
                                <p class="pt-3 border-t border-slate-200/80 text-xs sm:text-sm text-slate-600 flex items-center gap-2">
                                    <i class="fas fa-archive text-slate-400"></i>
                                    <span>Berkas screenshot telah dibersihkan otomatis dari penyimpanan server setelah peserta diajukan ke PPSDM.</span>
                                </p>
                            @endif

                            @if ($proof?->notes)
                                <p class="text-xs sm:text-sm text-slate-700">
                                    <span class="font-semibold text-slate-600">Keterangan:</span>
                                    <span>{{ $proof->notes }}</span>
                                </p>
                            @elseif (!$proof)
                                <p class="text-xs sm:text-sm text-slate-500">
                                    Peserta belum mengunggah screenshot bukti mengikuti Zoom pada agenda hari ini.
                                </p>
                            @endif

                            <div class="pt-3.5 border-t border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div>
                                    <h4 class="text-sm font-semibold text-slate-900">Presensi Kehadiran Zoom</h4>
                                    <p class="text-xs text-slate-500">Konfirmasi atau ubah status kehadiran peserta secara manual.</p>
                                </div>
                                <form action="{{ route('admin-pusat.management-course.attendances.toggle-presence') }}" method="POST" class="shrink-0">
                                    @csrf
                                    <input type="hidden" name="bimtek_event_id" value="{{ $event->id }}">
                                    <input type="hidden" name="section_id" value="{{ $activeAttendanceDay->section->id }}">
                                    <input type="hidden" name="user_id" value="{{ $row->user_id }}">
                                    <button type="submit"
                                            class="inline-flex items-center justify-center gap-2 min-h-[38px] px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors cursor-pointer {{ $row->is_attended ? 'text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200' : 'text-white bg-[#0B5CFF] hover:bg-[#094EE0]' }}">
                                        <i class="fas {{ $row->is_attended ? 'fa-times-circle' : 'fa-check-circle' }}"></i>
                                        <span>{{ $row->is_attended ? 'Batalkan Status Presensi' : 'Tandai Sudah Presensi' }}</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center text-slate-500 space-y-1">
                        <p class="text-base font-semibold text-slate-700">Peserta tidak ditemukan</p>
                        <p class="text-sm text-slate-400">Tidak ada peserta yang sesuai dengan pencarian atau filter Anda.</p>
                    </div>
                @endforelse
            </div>

            @if ($attendanceRows && $attendanceRows->hasPages())
                <div class="p-4 border-t border-slate-200 bg-slate-50/40">
                    {{ $attendanceRows->links() }}
                </div>
            @endif
        </div>

        @if ($proofNotAttendedCount > 0)
            <x-modal name="confirm-bulk-presence" title="Konfirmasi Tandai Hadir Massal" maxWidth="sm:max-w-md">
                <div class="space-y-4">
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Anda akan menandai <span class="font-semibold text-slate-900 tabular-nums">{{ $proofNotAttendedCount }} peserta</span> yang sudah mengunggah screenshot bukti Zoom pada
                        <span class="font-semibold text-slate-900">Agenda ke-{{ $activeAttendanceDay->day_number }}</span> sebagai <span class="font-semibold text-emerald-700">Sudah Presensi</span> secara sekaligus.
                    </p>
                    <p class="text-xs text-slate-500">
                        Peserta yang belum mengunggah bukti screenshot tidak akan terpengaruh.
                    </p>
                    <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                        <button type="button"
                                @click="$dispatch('close-modal', 'confirm-bulk-presence')"
                                class="min-h-[38px] px-4 py-2 rounded-lg text-xs sm:text-sm font-medium text-slate-600 bg-white hover:bg-slate-50 border border-slate-300 transition-colors cursor-pointer">
                            Batal
                        </button>
                        <form action="{{ route('admin-pusat.management-course.attendances.bulk-mark-presence-with-proof') }}" method="POST">
                            @csrf
                            <input type="hidden" name="bimtek_event_id" value="{{ $event->id }}">
                            <input type="hidden" name="section_id" value="{{ $activeAttendanceDay->section->id }}">
                            <button type="submit"
                                    class="inline-flex items-center gap-2 min-h-[38px] px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] transition-colors cursor-pointer">
                                <i class="fas fa-check-double text-xs"></i>
                                <span>Ya, Tandai Hadir ({{ $proofNotAttendedCount }})</span>
                            </button>
                        </form>
                    </div>
                </div>
            </x-modal>
        @endif
    @endif
</div>
