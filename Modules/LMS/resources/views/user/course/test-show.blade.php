@php
    $courseDisplayName = !empty(data_get($course, 'active_bimtek'))
        ? data_get($course, 'active_bimtek')->display_event_name
        : (data_get($course, 'course_name') ?? data_get($course, 'name', 'Pelatihan'));

    $sectionIdForTitle = data_get($postTest, 'course_section_id');
    if (!empty($sectionIdForTitle)) {
        $sectionsForTitle = collect(data_get($course, 'sections', []))->values();
        $matchedIndex = $sectionsForTitle->search(fn ($sec) => (string) (data_get($sec, 'id') ?? data_get($sec, 'section_id')) === (string) $sectionIdForTitle);
        $agendaNumber = $matchedIndex !== false ? ($matchedIndex + 1) : 1;
        $rawAgendaName = $matchedIndex !== false
            ? (string) data_get($sectionsForTitle->get($matchedIndex), 'name', '')
            : (string) ($postTest->section?->name ?? '');
        $cleanAgendaName = trim((string) preg_replace('/^(modul|hari|agenda)\s*(ke[\-\s]*)?\d+\s*[:\-–]\s*/i', '', $rawAgendaName));
        $agendaName = $cleanAgendaName !== '' ? $cleanAgendaName : ($rawAgendaName !== '' ? $rawAgendaName : $courseDisplayName);
        $displayTestTitle = "Evaluasi Agenda ke - {$agendaNumber}: {$agendaName}";
    } else {
        $displayTestTitle = "Evaluasi Akhir : {$courseDisplayName}";
    }
@endphp
<x-dashboard::layouts.dashboard title="{{ $displayTestTitle }} | SIRENATA">
    @push('styles')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
    @endpush

    {{-- PERBAIKAN RESPONSIVE: Hilangkan padding luar di HP (p-0) agar mepet --}}
    <div class="p-0 sm:px-8 sm:py-7 lg:px-12 lg:py-9 xl:px-14 xl:py-10 max-w-full mx-auto font-sans min-h-screen bg-slate-50 sm:bg-transparent">

        <!-- HEADER EVALUASI -->
        <header class="mb-4 sm:mb-5">
            {{-- Breadcrumb: Tombol Kembali --}}
            <div class="px-4 pt-4 pb-4 sm:px-0 sm:pt-0 sm:pb-5">
                <a href="{{ $backToUrl }}"
                    class="group inline-flex items-center gap-3 text-sm font-medium text-slate-500 hover:text-[#13416B] transition-colors">

                    <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center shrink-0 group-hover:bg-[#13416B]/10 transition-colors border border-slate-200 shadow-2xs">
                        <i class="fas fa-arrow-left text-xs text-slate-600 group-hover:text-[#13416B]"></i>
                    </div>

                    <div class="flex-1 min-w-0 flex flex-col sm:flex-row sm:items-center sm:gap-1.5 leading-tight">
                        <span class="text-[11px] sm:text-sm text-slate-400 mb-0.5 sm:mb-0">Kembali ke</span>
                        <span class="font-bold text-slate-700 truncate group-hover:text-[#13416B] transition-colors max-w-[200px] sm:max-w-md">
                            {{ $courseDisplayName }}
                        </span>
                    </div>
                </a>
            </div>

            {{-- Header Card Title Evaluasi + Ilustrasi --}}
            @php
                $evalTypeBadgeLabel = match ($evalType) {
                    'uraian' => 'Evaluasi Uraian',
                    'upload' => 'Penugasan Berkas',
                    default  => 'Evaluasi Pilihan Ganda',
                };
            @endphp
            <div class="relative overflow-hidden bg-white border-y sm:border border-slate-200 sm:rounded-lg shadow-none sm:shadow-sm px-5 py-5 sm:px-8 sm:py-6 lg:px-10 lg:py-6">
                <div class="flex flex-row items-center justify-between gap-6">
                    {{-- Kiri: Jenis Evaluasi & Judul Oswald --}}
                    <div class="min-w-0 flex-1 space-y-1">
                        <div class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-blue-600">
                            {{ $evalTypeBadgeLabel }}
                        </div>

                        <h1 class="text-xl sm:text-2xl lg:text-[26px] font-medium text-slate-900 tracking-wide leading-snug" style="font-family: 'Oswald', sans-serif;">
                            {{ $displayTestTitle }}
                        </h1>
                    </div>

                    {{-- Kanan: Spesifikasi --}}
                    <div class="hidden sm:flex flex-col items-end shrink-0 border-l border-slate-200 pl-6">
                        @if (in_array($evalType, ['uraian', 'upload'], true))
                            <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 mb-0.5">Metode Penilaian</div>
                            <div class="text-sm sm:text-base font-bold text-[#13416B]">
                                Penilaian Panitia
                            </div>
                        @else
                            <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 mb-0.5">Ambang Batas</div>
                            <div class="text-2xl font-bold text-[#13416B] tabular-nums" style="font-family: 'Oswald', sans-serif;">{{ $postTest->passing_score }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </header>

        {{-- Main Container Card Soal / Lembar Pengumpulan --}}
        <div class="{{ $evalType === 'upload' ? 'bg-transparent flex flex-col gap-4 sm:gap-5' : 'bg-transparent sm:bg-white sm:rounded-lg shadow-none sm:shadow-sm sm:border border-slate-200 overflow-hidden flex flex-col gap-4 sm:gap-0 pb-0 sm:pb-0' }}">
            <div class="{{ $evalType === 'upload' ? 'space-y-4 sm:space-y-5' : 'bg-transparent sm:bg-slate-50/50' }}">
                @if ($evalType === 'uraian')
                    {{-- ======================================================= --}}
                    {{-- TAMPILAN LEMBAR KERJA URAIAN / ESAI                    --}}
                    {{-- (Satu Card Rata Kiri Mencakup Seluruh Soal & Textarea) --}}
                    {{-- ======================================================= --}}
                    @if ($isEssayDone && !request()->query('retake'))
                        @php
                            // Human-in-the-Loop: nilai baru tampil ke peserta setelah Admin mempublikasikan (PUBLISHED)
                            $isEssayGraded = ($evalResult?->grading_status ?? '') === 'PUBLISHED';
                            $isEssayPassed = (bool) ($evalResult?->is_passed ?? true);
                        @endphp
                        <div class="bg-white p-5 sm:p-8 lg:p-10 text-left space-y-6 animate-fadeIn">
                            {{-- Ringkasan Nilai & Status (Scorecard Header Profesional) --}}
                            <div class="pb-6 border-b border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-5">
                                <div class="space-y-1 min-w-0">
                                    <h2 class="text-base sm:text-lg font-bold text-slate-900">
                                        Salinan Jawaban Anda ({{ count($postTest->questions) }} Soal)
                                    </h2>
                                    <p class="text-xs sm:text-sm text-slate-500">
                                        Diserahkan pada {{ $evalResult?->completed_at ? $evalResult->completed_at->translatedFormat('d M Y, H:i') . ' WIB' : 'Hari ini' }}
                                    </p>
                                </div>

                                <div class="flex flex-wrap items-center justify-between md:justify-end gap-5 pt-4 md:pt-0 border-t md:border-t-0 border-slate-200 shrink-0">
                                    <div class="flex items-center divide-x divide-slate-200">
                                        {{-- KKM --}}
                                        <div class="pr-4 sm:pr-5">
                                            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">KKM</div>
                                            <div class="text-2xl sm:text-3xl font-semibold text-slate-700 leading-none mt-1 tabular-nums" style="font-family: 'Oswald', sans-serif;">
                                                {{ (int) $postTest->effectivePassingGrade() }}
                                            </div>
                                        </div>

                                        {{-- Nilai Akhir --}}
                                        <div class="pl-4 sm:pl-5">
                                            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Nilai Akhir</div>
                                            @if ($isEssayGraded)
                                                <div class="flex items-baseline gap-1 mt-0.5 leading-none">
                                                    <span class="text-3xl sm:text-4xl font-semibold tabular-nums {{ $isEssayPassed ? 'text-emerald-600' : 'text-rose-600' }}" style="font-family: 'Oswald', sans-serif;">
                                                        {{ $evalResult?->score ?? 0 }}
                                                    </span>
                                                    <span class="text-xs sm:text-sm font-medium text-slate-400">/ 100</span>
                                                </div>
                                            @else
                                                <div class="text-2xl sm:text-3xl font-semibold text-slate-300 leading-none mt-1 tabular-nums" style="font-family: 'Oswald', sans-serif;">
                                                    &mdash;
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    @if (empty($postTest->is_submission_locked) && (!$isEssayGraded || !$isEssayPassed))
                                        <a href="?retake=1" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md text-xs sm:text-sm font-bold text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 transition-colors shadow-2xs whitespace-nowrap shrink-0">
                                            <i class="fas fa-edit text-xs text-slate-500"></i>
                                            <span>Edit Jawaban</span>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="space-y-6 text-left">
                                @foreach ($postTest->questions as $qIdx => $question)
                                    <div class="space-y-2.5 text-left">
                                        <div class="flex items-start gap-2">
                                            <span class="text-sm sm:text-base font-bold text-slate-800 shrink-0 leading-snug">{{ $qIdx + 1 }}.</span>
                                            <div class="flex-1 min-w-0 prose max-w-none text-slate-800 text-sm sm:text-base font-semibold leading-snug text-left">
                                                {!! strip_tags($question->question) === $question->question ? nl2br(e($question->question)) : $question->question !!}
                                            </div>
                                        </div>
                                        <div class="p-4 rounded-md bg-slate-50/80 border border-slate-200 text-xs sm:text-sm text-slate-800 leading-relaxed text-left whitespace-pre-wrap">{{ trim((string) data_get($evalResult?->answers, $qIdx, '-')) }}</div>
                                    </div>

                                    @if (!$loop->last)
                                        <hr class="border-slate-100" />
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @else
                        {{-- FORM PENGERJAAN URAIAN (GAYA GOOGLE FORM BERSIH & RATA KIRI) --}}
                        <div class="bg-white p-5 sm:p-8 lg:p-10 text-left animate-fadeIn">
                            <form action="{{ route('user.course.test.submit', ['slug' => $slug, 'postTestId' => $postTest->id]) }}" method="POST" class="space-y-6 text-left">
                                @csrf
                                <input type="hidden" name="type" value="uraian">

                                @forelse ($postTest->questions as $qIdx => $question)
                                    <div class="space-y-2.5 text-left" x-data="{ text: '{{ old('essay_answers.' . $qIdx, $evalResult?->answers[$qIdx] ?? '') }}' }">
                                        <div class="flex items-start gap-2">
                                            <span class="text-sm sm:text-base font-bold text-slate-800 shrink-0 leading-snug">{{ $qIdx + 1 }}.</span>
                                            <div class="flex-1 min-w-0 prose max-w-none text-slate-800 text-sm sm:text-base font-semibold leading-snug">
                                                {!! strip_tags($question->question) === $question->question ? nl2br(e($question->question)) : $question->question !!}
                                            </div>
                                        </div>

                                        <div class="space-y-1.5">
                                            <textarea name="essay_answers[{{ $qIdx }}]"
                                                x-model="text"
                                                rows="5"
                                                required
                                                placeholder="Tuliskan uraian jawaban Anda di sini..."
                                                class="w-full p-3.5 text-xs sm:text-sm rounded-md border border-slate-300 text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-[#13416B] focus:border-[#13416B] leading-relaxed shadow-2xs"></textarea>

                                            <div class="flex justify-end items-center text-[11px] text-slate-400">
                                                <span class="font-medium text-slate-500" x-text="`${text.trim() ? text.trim().split(/\s+/).filter(Boolean).length : 0} kata`"></span>
                                            </div>
                                        </div>
                                    </div>

                                    @if (!$loop->last)
                                        <hr class="border-slate-100" />
                                    @endif
                                @empty
                                    <div class="p-4 rounded-md bg-slate-50 border border-slate-200 text-center text-slate-500">
                                        Belum ada pertanyaan uraian yang dikonfigurasi.
                                    </div>
                                @endforelse

                                <div class="flex items-center justify-end pt-6 border-t border-slate-100">
                                    <button type="submit" class="px-6 py-2.5 rounded-md text-xs sm:text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 transition-colors shadow-2xs inline-flex items-center gap-2 cursor-pointer">
                                        <i class="fas fa-paper-plane text-xs"></i>
                                        <span>{{ $isEssayDone ? 'Simpan Perubahan Jawaban' : 'Kirim Jawaban Uraian' }}</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif

                @elseif ($evalType === 'upload')
                    {{-- ======================================================= --}}
                    {{-- TAMPILAN LEMBAR PENUGASAN BERKAS (ALUR 2 TAHAP)         --}}
                    {{-- ======================================================= --}}
                    @php
                        $adminFileExt = strtolower(pathinfo((string) ($postTest->admin_file_name ?? $postTest->admin_file_path ?? ''), PATHINFO_EXTENSION));
                        $uploadFormat = $postTest->allowedUploadFormat();
                        $adminFileIcon = match (true) {
                            in_array($adminFileExt, ['xlsx', 'xls', 'csv'], true) => ['icon' => 'fa-file-excel', 'color' => 'text-emerald-600 bg-emerald-50 border-emerald-200'],
                            $adminFileExt === 'pdf'                               => ['icon' => 'fa-file-pdf', 'color' => 'text-rose-600 bg-rose-50 border-rose-200'],
                            in_array($adminFileExt, ['doc', 'docx'], true)        => ['icon' => 'fa-file-word', 'color' => 'text-blue-600 bg-blue-50 border-blue-200'],
                            in_array($adminFileExt, ['ppt', 'pptx'], true)        => ['icon' => 'fa-file-powerpoint', 'color' => 'text-orange-600 bg-orange-50 border-orange-200'],
                            in_array($adminFileExt, ['zip', 'rar'], true)         => ['icon' => 'fa-file-archive', 'color' => 'text-amber-600 bg-amber-50 border-amber-200'],
                            default                                               => ['icon' => 'fa-file-alt', 'color' => 'text-[#13416B] bg-[#EBF3FA] border-[#C5DBEE]'],
                        };
                        $isAssignGraded = ($evalResult?->grading_status ?? '') === 'PUBLISHED';
                        $isAssignPassed = (bool) ($evalResult?->is_passed ?? true);
                        $showSubmittedState = $isAssignmentDone && !request()->query('retake');
                        $submittedFileExt = strtolower(pathinfo((string) ($evalResult?->file_name ?? ''), PATHINFO_EXTENSION));
                        $submittedFileIcon = match (true) {
                            in_array($submittedFileExt, ['xlsx', 'xls', 'csv'], true) => ['icon' => 'fa-file-excel', 'color' => 'text-emerald-600 bg-emerald-50 border-emerald-200'],
                            $submittedFileExt === 'pdf'                               => ['icon' => 'fa-file-pdf', 'color' => 'text-rose-600 bg-rose-50 border-rose-200'],
                            in_array($submittedFileExt, ['doc', 'docx'], true)        => ['icon' => 'fa-file-word', 'color' => 'text-blue-600 bg-blue-50 border-blue-200'],
                            in_array($submittedFileExt, ['ppt', 'pptx'], true)        => ['icon' => 'fa-file-powerpoint', 'color' => 'text-orange-600 bg-orange-50 border-orange-200'],
                            in_array($submittedFileExt, ['zip', 'rar'], true)         => ['icon' => 'fa-file-archive', 'color' => 'text-amber-600 bg-amber-50 border-amber-200'],
                            default                                                   => ['icon' => 'fa-file-alt', 'color' => 'text-[#13416B] bg-[#EBF3FA] border-[#C5DBEE]'],
                        };
                    @endphp

                    {{-- ================================================= --}}
                    {{-- CARD 1: UNDUH SOAL / TEMPLATE BERKAS              --}}
                    {{-- ================================================= --}}
                    <div class="bg-white sm:rounded-lg shadow-none sm:shadow-sm border-y sm:border border-slate-200 p-5 sm:p-8 lg:p-10 text-left space-y-4 animate-fadeIn">
                        <div>
                            <h2 class="text-base sm:text-lg font-bold text-slate-800">
                                Unduh Soal / Template Berkas
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1 leading-relaxed">
                                {{ $postTest->instructions ?? 'Unduh dokumen soal atau template lembar kerja di bawah ini dan kerjakan sesuai petunjuk.' }}
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-1">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-md border {{ $adminFileIcon['color'] }} flex items-center justify-center shrink-0">
                                    <i class="fas {{ $adminFileIcon['icon'] }} text-lg"></i>
                                </div>
                                <p class="text-sm sm:text-base font-semibold text-slate-800 truncate" title="{{ $postTest->admin_file_name ?? 'Dokumen_Panduan_Soal.pdf' }}">
                                    {{ $postTest->admin_file_name ?? 'Dokumen_Panduan_Soal.pdf' }}
                                </p>
                            </div>

                            <a href="{{ $postTest->admin_file_url ?? asset('storage/' . ($postTest->admin_file_path ?? 'assignments/soal/Soal_Tugas_Studi_Kasus.pdf')) }}"
                                download="{{ $postTest->admin_file_name ?? 'Dokumen_Soal.pdf' }}"
                                target="_blank"
                                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-md text-xs sm:text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 transition-colors shadow-2xs shrink-0 whitespace-nowrap cursor-pointer">
                                <i class="fas fa-download text-xs"></i>
                                <span>Unduh Berkas</span>
                            </a>
                        </div>
                    </div>

                    {{-- ================================================= --}}
                    {{-- CARD 2: UNGGAH / STATUS BERKAS JAWABAN            --}}
                    {{-- ================================================= --}}
                    <div class="bg-white sm:rounded-lg shadow-none sm:shadow-sm border-y sm:border border-slate-200 p-5 sm:p-8 lg:p-10 text-left space-y-4 animate-fadeIn">
                                @if ($showSubmittedState)
                                    {{-- Ringkasan Nilai & Status (Scorecard Header Profesional) --}}
                                    <div class="pb-5 border-b border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-5">
                                        <div class="space-y-1 min-w-0">
                                            <h2 class="text-base sm:text-lg font-bold text-slate-900">
                                                Berkas Jawaban Anda
                                            </h2>
                                            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                                                Diserahkan pada {{ $evalResult?->completed_at ? $evalResult->completed_at->translatedFormat('d M Y, H:i') . ' WIB' : 'Hari ini' }}
                                            </p>
                                        </div>

                                        <div class="flex items-center divide-x divide-slate-200 pt-4 md:pt-0 border-t md:border-t-0 border-slate-200 shrink-0">
                                            {{-- KKM --}}
                                            <div class="pr-4 sm:pr-5">
                                                <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">KKM</div>
                                                <div class="text-2xl sm:text-3xl font-semibold text-slate-700 leading-none mt-1 tabular-nums" style="font-family: 'Oswald', sans-serif;">
                                                    {{ (int) $postTest->effectivePassingGrade() }}
                                                </div>
                                            </div>

                                            {{-- Nilai Akhir --}}
                                            <div class="pl-4 sm:pl-5">
                                                <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Nilai Akhir</div>
                                                @if ($isAssignGraded)
                                                    <div class="flex items-baseline gap-1 mt-0.5 leading-none">
                                                        <span class="text-3xl sm:text-4xl font-semibold tabular-nums {{ $isAssignPassed ? 'text-emerald-600' : 'text-rose-600' }}" style="font-family: 'Oswald', sans-serif;">
                                                            {{ $evalResult?->score ?? 0 }}
                                                        </span>
                                                        <span class="text-xs sm:text-sm font-medium text-slate-400">/ 100</span>
                                                    </div>
                                                @else
                                                    <div class="text-2xl sm:text-3xl font-semibold text-slate-300 leading-none mt-1 tabular-nums" style="font-family: 'Oswald', sans-serif;">
                                                        &mdash;
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Baris Berkas Jawaban yang Diunggah (Tanpa Nested Card) --}}
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-1">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-10 h-10 rounded-md border {{ $submittedFileIcon['color'] }} flex items-center justify-center shrink-0">
                                                <i class="fas {{ $submittedFileIcon['icon'] }} text-lg"></i>
                                            </div>
                                            <p class="text-sm sm:text-base font-semibold text-slate-800 truncate" title="{{ $evalResult?->file_name ?? 'Dokumen_Jawaban.pdf' }}">
                                                {{ $evalResult?->file_name ?? 'Dokumen_Jawaban.pdf' }}
                                            </p>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                                            @if (!empty($evalResult?->file_url))
                                                <a href="{{ $evalResult->file_url }}" target="_blank"
                                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md text-xs sm:text-sm font-bold bg-blue-600 text-white hover:bg-blue-700 transition-colors shadow-2xs">
                                                    <i class="fas fa-eye text-xs"></i>
                                                    <span>Lihat Berkas</span>
                                                </a>
                                            @endif
                                            @if (empty($postTest->is_submission_locked) && (!$isAssignGraded || !$isAssignPassed))
                                                <a href="?retake=1"
                                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md text-xs sm:text-sm font-bold bg-white text-slate-700 hover:bg-slate-100 border border-slate-300 transition-colors shadow-2xs">
                                                    <i class="fas fa-upload text-xs"></i>
                                                    <span>Unggah Ulang</span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <form action="{{ route('user.course.test.submit', ['slug' => $slug, 'postTestId' => $postTest->id]) }}"
                                        method="POST"
                                        enctype="multipart/form-data"
                                        x-data="{
                                            fileName: '',
                                            fileSize: '',
                                            fileError: '',
                                            isDragging: false,
                                            allowedExts: @js($uploadFormat['extensions']),
                                            allowedLabel: @js($uploadFormat['short']),
                                            formatSize(bytes) {
                                                if (!bytes) return '';
                                                if (bytes >= 1048576) return (bytes / 1048576).toFixed(2) + ' MB';
                                                return Math.max(1, Math.round(bytes / 1024)) + ' KB';
                                            },
                                            handleSelect(file) {
                                                this.fileError = '';
                                                if (!file) { this.fileName = ''; this.fileSize = ''; return; }
                                                const ext = (file.name.split('.').pop() || '').toLowerCase();
                                                if (this.allowedExts.length && !this.allowedExts.includes(ext)) {
                                                    this.fileName = '';
                                                    this.fileSize = '';
                                                    if (this.$refs.fileInput) this.$refs.fileInput.value = '';
                                                    this.fileError = 'Format berkas tidak sesuai. Harap unggah berkas berformat ' + this.allowedLabel + '.';
                                                    return;
                                                }
                                                this.fileName = file.name;
                                                this.fileSize = this.formatSize(file.size);
                                            },
                                            handleDrop(e) {
                                                this.isDragging = false;
                                                const files = e.dataTransfer?.files;
                                                if (files && files.length > 0) {
                                                    const dt = new DataTransfer();
                                                    dt.items.add(files[0]);
                                                    this.$refs.fileInput.files = dt.files;
                                                    this.handleSelect(files[0]);
                                                }
                                            }
                                        }"
                                        class="space-y-4">
                                        @csrf
                                        <input type="hidden" name="type" value="upload">

                                        <div>
                                            <h2 class="text-base sm:text-lg font-bold text-slate-800">
                                                Unggah Berkas Jawaban
                                            </h2>
                                            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                                                {{ $uploadFormat['label'] }} — Maks. 10 MB.
                                            </p>
                                        </div>

                                        {{-- Dropzone Pilih Berkas --}}
                                        <div @dragover.prevent="isDragging = true"
                                             @dragleave.prevent="isDragging = false"
                                             @drop.prevent="handleDrop($event)"
                                             @click="$refs.fileInput.click()"
                                             :class="fileError ? 'border-rose-400 bg-rose-50/40' : (isDragging ? 'border-blue-500 bg-blue-50/40' : (fileName ? 'border-emerald-300 bg-emerald-50/30' : 'border-slate-300 bg-white hover:border-blue-500 hover:bg-slate-50/50'))"
                                             class="border border-dashed rounded-md p-6 sm:p-8 text-center transition-colors cursor-pointer">
                                            <input type="file"
                                                x-ref="fileInput"
                                                name="assignment_file"
                                                required
                                                accept="{{ $uploadFormat['accept'] }}"
                                                @change="handleSelect($event.target.files[0])"
                                                class="sr-only" />

                                            <template x-if="!fileName">
                                                <div class="space-y-1.5">
                                                    <i class="fas fa-cloud-upload-alt text-2xl text-blue-600"></i>
                                                    <p class="text-sm sm:text-base font-semibold text-slate-700">
                                                        Klik untuk memilih berkas <span class="font-normal text-slate-500">atau seret ke area ini</span>
                                                    </p>
                                                    <p class="text-xs text-slate-400">
                                                        {{ $uploadFormat['short'] }} — Maks. 10 MB
                                                    </p>
                                                </div>
                                            </template>

                                            <template x-if="fileName">
                                                <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                                                    <i class="fas fa-file-check text-2xl text-emerald-600 shrink-0"></i>
                                                    <div class="text-center sm:text-left min-w-0">
                                                        <p class="text-sm sm:text-base font-bold text-slate-800 break-all" x-text="fileName"></p>
                                                        <p class="text-xs text-slate-500 mt-0.5">
                                                            <span x-text="fileSize"></span> — Klik area ini untuk mengganti berkas
                                                        </p>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>

                                        <p x-show="fileError" x-text="fileError" x-cloak class="text-xs sm:text-sm font-medium text-rose-600"></p>
                                        @error('assignment_file')
                                            <p class="text-xs sm:text-sm font-medium text-rose-600">{{ $message }}</p>
                                        @enderror

                                        <div class="flex items-center {{ $isAssignmentDone ? 'justify-between' : 'justify-end' }} pt-1 flex-wrap gap-2">
                                            @if ($isAssignmentDone)
                                                <a href="{{ url()->current() }}"
                                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md text-xs sm:text-sm font-bold bg-white text-slate-700 hover:bg-slate-50 border border-slate-300 transition-colors">
                                                    <span>Batal</span>
                                                </a>
                                            @endif
                                            <button type="submit"
                                                class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-md text-xs sm:text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 transition-colors shadow-2xs cursor-pointer">
                                                <i class="fas fa-paper-plane text-xs"></i>
                                                <span>Kirim Berkas Jawaban</span>
                                            </button>
                                        </div>
                                    </form>
                                @endif
                    </div>

                @else
                    {{-- ======================================================= --}}
                    {{-- MODE 1 & 2: TAMPILAN CBT PILIHAN GANDA (STANDAR)        --}}
                    {{-- ======================================================= --}}
                    @if (isset($result))
                    {{-- ======================================================= --}}
                    {{-- MODE 1: TAMPILAN HASIL TES KETIKA SUDAH SELESAI --}}
                    {{-- ======================================================= --}}
                    <div class="pt-4 pb-4 bg-slate-50/50 border border-slate-200 overflow-hidden max-w-full mx-auto animate-fadeIn shadow-md">
                        <div class="text-center">

                            @if ($result->is_passed)
                                <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-5 border border-emerald-200 shadow-sm">
                                    <i class="fas fa-check-circle text-4xl"></i>
                                </div>
                                <h2 class="text-xl sm:text-3xl font-extrabold text-slate-800 mb-2">Selamat, Anda Lulus! 🎉</h2>
                                <p class="text-sm sm:text-base text-slate-600 mb-8 max-w-lg mx-auto">Anda memenuhi syarat kelulusan. Akses untuk materi selanjutnya telah terbuka.</p>
                            @else
                                <div class="w-20 h-20 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-5 border border-red-200 shadow-sm">
                                    <i class="fas fa-times-circle text-4xl"></i>
                                </div>
                                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800 mb-2">Anda Belum Lulus</h2>
                                <p class="text-sm sm:text-base text-slate-600 mb-8 max-w-lg mx-auto">Nilai belum mencapai minimum (KKM). Silakan pelajari ulang materi dan ulangi evaluasi.</p>
                            @endif

                            <!-- Circular Score Widget -->
                            <div class="flex justify-center mb-10 relative">
                                <div class="relative w-36 h-36 sm:w-44 sm:h-44 flex items-center justify-center bg-white rounded-full border-[10px] sm:border-[14px] {{ $result->is_passed ? 'border-emerald-500' : 'border-red-500' }} shadow-lg z-10">
                                    <div class="text-center">
                                        <span class="block text-4xl sm:text-5xl font-black {{ $result->is_passed ? 'text-emerald-600' : 'text-red-600' }}">{{ $result->score }}</span>
                                        <span class="block text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-wider mt-1 sm:mt-2">Skor Akhir</span>
                                    </div>
                                </div>
                                <!-- Background Glow -->
                                <div class="absolute inset-0 bg-{{ $result->is_passed ? 'emerald' : 'red' }}-400 rounded-full blur-2xl opacity-20 transform scale-110"></div>
                            </div>

                            <!-- Grid Rincian Detail -->
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 mb-8 sm:mb-10">
                                <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                    <p class="text-[9px] sm:text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">KKM</p>
                                    <p class="text-base sm:text-lg font-extrabold text-slate-800">{{ $postTest->passing_score }}</p>
                                </div>
                                <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                    <p class="text-[9px] sm:text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Status</p>
                                    <p class="text-base sm:text-lg font-extrabold {{ $result->is_passed ? 'text-emerald-600' : 'text-red-600' }}">
                                        {{ $result->is_passed ? 'Lulus' : 'Gagal' }}
                                    </p>
                                </div>
                                <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                    <p class="text-[9px] sm:text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Soal</p>
                                    <p class="text-base sm:text-lg font-extrabold text-slate-800">{{ count($postTest->questions) }}</p>
                                </div>
                                <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                    <p class="text-[9px] sm:text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Waktu</p>
                                    <p class="text-[10px] sm:text-xs font-bold text-slate-800">
                                        {{ \Carbon\Carbon::parse($result->updated_at)->translatedFormat('d M, H:i') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex flex-row gap-2 sm:gap-4 justify-between border-t border-slate-100 p-4 sm:p-8 mt-2">
                                <a href="{{ $backToUrl }}"
                                    class="flex-1 min-w-0 sm:flex-none px-2 sm:px-6 py-3 rounded-xl font-bold bg-white text-slate-700 hover:bg-slate-50 transition-colors border border-slate-200 flex items-center justify-center gap-1.5 sm:gap-2 text-[10px] sm:text-sm text-center shadow-sm">
                                    <i class="fas fa-list shrink-0"></i> {{ !empty(data_get($postTest, 'course_section_id')) ? 'Kembali ke Modul' : 'Kembali ke Kursus' }}
                                </a>

                                <div class="flex-1 min-w-0 sm:flex-none sm:w-auto">
                                    @if (!$result->is_passed)
                                        <a href="?retake=1" class="w-full sm:w-auto px-2 sm:px-8 py-3 rounded-xl font-bold bg-[#13416B] text-white hover:bg-[#0f3354] transition-colors flex items-center justify-center gap-1.5 sm:gap-2 shadow-sm text-[10px] sm:text-sm text-center">
                                            <i class="fas fa-redo shrink-0"></i> Ulangi Evaluasi
                                        </a>
                                    @else
                                        <a href="?retake=1" class="w-full sm:w-auto px-2 sm:px-6 py-3 rounded-xl font-bold bg-white text-[#13416B] border border-[#13416B]/30 hover:bg-[#13416B]/5 transition-colors flex items-center justify-center gap-1.5 sm:gap-2 text-[10px] sm:text-sm text-center shadow-sm">
                                            <i class="fas fa-redo shrink-0"></i> Perbaiki Nilai (Opsional)
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- ======================================================= --}}
                    {{-- MODE 2: TAMPILAN PENGERJAAN TES / UJIAN BERJALAN --}}
                    {{-- ======================================================= --}}
                    <div class="p-0 sm:p-6 lg:p-8 flex flex-col lg:flex-row gap-4 sm:gap-5 lg:gap-6 items-start" x-data="{
                        idx: 0,
                        total: {{ count($postTest->questions) }},
                        timeLeft: {{ $postTest->duration * 60 }},
                        answers: {},
                        isSubmitting: false,
                        modalMessage: '',
                        initTimer() {
                            let timer = setInterval(() => {
                                if (this.timeLeft > 0) {
                                    this.timeLeft--;
                                } else {
                                    clearInterval(timer);
                                    // Buka Modal Waktu Habis
                                    $dispatch('open-modal', 'modal-time-up');
                                    this.isSubmitting = true;
                                    setTimeout(() => {
                                        document.getElementById('testForm').submit();
                                    }, 2000); // Jeda 2 detik sebelum auto submit
                                }
                            }, 1000);
                        },
                        formatTime() {
                            let m = Math.floor(this.timeLeft / 60).toString().padStart(2, '0');
                            let s = (this.timeLeft % 60).toString().padStart(2, '0');
                            return `${m}:${s}`;
                        },
                        submitTest() {
                            let answeredCount = Object.keys(this.answers).length;
                            if (answeredCount < this.total) {
                                this.modalMessage = `Anda baru menjawab <span class='font-bold text-slate-800'>${answeredCount}</span> dari <span class='font-bold text-slate-800'>${this.total}</span> soal. Harap lengkapi semua jawaban sebelum mengirim.`;
                                $dispatch('open-modal', 'modal-incomplete');
                                return;
                            }
                            $dispatch('open-modal', 'modal-confirm-submit');
                        },
                        executeSubmit() {
                            this.isSubmitting = true;
                            $dispatch('close-modal', 'modal-confirm-submit');
                            document.getElementById('testForm').submit();
                        }
                    }" x-init="initTimer()">

                        {{-- MODAL CUSTOM MENGGANTIKAN ALERT/CONFIRM --}}
                        <x-modal name="modal-incomplete" title="Peringatan" maxWidth="sm:max-w-md">
                            <div class="p-6">
                                <div class="flex items-center gap-4 text-amber-600 mb-4">
                                    <i class="fas fa-exclamation-triangle text-3xl"></i>
                                    <h3 class="text-lg font-bold text-slate-800">Jawaban Belum Lengkap!</h3>
                                </div>
                                <p class="text-sm text-slate-600 mb-6" x-html="modalMessage"></p>
                                <div class="flex justify-end">
                                    <button type="button" x-on:click="$dispatch('close-modal', 'modal-incomplete')" class="px-5 py-2.5 bg-slate-100 text-slate-700 hover:bg-slate-200 rounded-xl font-bold text-sm transition-colors">
                                        Kembali Mengerjakan
                                    </button>
                                </div>
                            </div>
                        </x-modal>

                        <x-modal name="modal-confirm-submit" title="Konfirmasi" maxWidth="sm:max-w-md">
                            <div class="p-6">
                                <div class="flex items-center gap-4 text-[#13416B] mb-4">
                                    <i class="fas fa-question-circle text-3xl"></i>
                                    <h3 class="text-lg font-bold text-slate-800">Kirim Jawaban?</h3>
                                </div>
                                <p class="text-sm text-slate-600 mb-6">Semua soal telah terjawab. Yakin ingin mengirim sekarang? Jawaban tidak dapat diubah kembali.</p>
                                <div class="flex flex-col-reverse sm:flex-row gap-3 justify-end">
                                    <button type="button" x-on:click="$dispatch('close-modal', 'modal-confirm-submit')" class="w-full sm:w-auto px-5 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 rounded-xl font-bold text-sm transition-colors">
                                        Periksa Kembali
                                    </button>
                                    <button type="button" x-on:click="executeSubmit" class="w-full sm:w-auto px-5 py-2.5 bg-blue-600 text-white hover:bg-blue-700 rounded-xl font-bold text-sm transition-colors shadow-sm cursor-pointer">
                                        Ya, Kirim Jawaban
                                    </button>
                                </div>
                            </div>
                        </x-modal>

                        <x-modal name="modal-time-up" title="Waktu Habis!" maxWidth="sm:max-w-md">
                            <div class="p-6 text-center">
                                <div class="w-16 h-16 rounded-full bg-red-100 text-red-600 flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-hourglass-end text-2xl"></i>
                                </div>
                                <h3 class="text-lg font-bold text-slate-800 mb-2">Waktu Pengerjaan Habis</h3>
                                <p class="text-sm text-slate-600">Sistem sedang menyimpan jawaban Anda secara otomatis. Harap tunggu sebentar...</p>
                            </div>
                        </x-modal>
                        {{-- END MODAL CUSTOM --}}


                        {{-- Kanan: Sidebar Navigasi Grid --}}
                        <div class="w-full lg:w-96 shrink-0 order-1 lg:order-2 animate-fadeIn">
                            <div class="p-4 sm:p-5 bg-white shadow-sm sm:shadow-sm border-y sm:border border-slate-200 lg:sticky lg:top-24">
                                <div class="flex items-center gap-3 mb-2 md:mb-4 pb-0 mb:mb-4 border-b border-slate-100">
                                    <div class="w-8 h-8 flex items-center justify-center bg-[#13416B] text-white rounded-lg shadow-sm border border-[#0f3354]">
                                        <i class="fas fa-th-large text-sm"></i>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-800">Navigasi Soal</h3>
                                </div>

                                {{-- Legenda --}}
                                <div class="flex justify-between sm:justify-start sm:gap-4 text-[10px] font-bold text-slate-500 mb-5 bg-slate-50 p-2 sm:p-3 rounded-lg border border-slate-100">
                                    <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-[#13416B]"></span><span>Terjawab</span></div>
                                    <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-white border border-slate-300"></span><span>Kosong</span></div>
                                    <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm border-2 border-emerald-500 bg-emerald-50"></span><span>Aktif</span></div>
                                </div>

                                {{-- Papan Grid Angka --}}
                                <div class="grid grid-cols-5 md:grid-cols-10 lg:grid-cols-5 gap-4">
                                    @foreach ($postTest->questions as $index => $question)
                                        <button type="button" x-on:click="idx = {{ $index }}"
                                            class="h-10 sm:h-12 w-10 sm:w-12 rounded-full text-xs sm:text-sm font-bold transition-all flex items-center justify-center border"
                                            :class="{
                                                'border-emerald-500 bg-emerald-50 text-emerald-700 ring-2 ring-emerald-200 z-10': idx === {{ $index }},
                                                'bg-[#13416B] text-white border-[#13416B] opacity-90': answers['{{ $question->id }}'] && idx !== {{ $index }},
                                                'bg-white text-slate-500 border-slate-200': !answers['{{ $question->id }}'] && idx !== {{ $index }},
                                            }">
                                            {{ $index + 1 }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- Kiri: Area Soal & Pilihan Ganda --}}
                        <div class="flex-1 w-full order-2 lg:order-1 bg-white shadow-sm sm:shadow-sm border-y sm:border border-slate-200 overflow-hidden animate-fadeIn">

                            {{-- Mini Header: Indikator Soal & Timer --}}
                            <div class="flex justify-between items-center bg-slate-50/80 p-4 sm:p-5 border-b border-slate-100">
                                <div class="font-bold text-slate-700 text-sm sm:text-base">
                                    Soal <span class="text-[#13416B] text-lg mx-1" x-text="idx + 1"></span> / <span x-text="total" class="text-xs"></span>
                                </div>
                                <div class="flex items-center gap-2 text-sm sm:text-base font-bold px-3 py-1.5 rounded-lg border shadow-sm transition-colors"
                                    :class="timeLeft <= 60 ? 'bg-red-50 text-red-600 border-red-200 animate-pulse' : 'bg-white text-slate-700 border-slate-200'">
                                    <i class="fas fa-clock" :class="timeLeft <= 60 ? 'text-red-500' : 'text-slate-400'"></i>
                                    <span class="tracking-wider font-mono" x-text="formatTime()"></span>
                                </div>
                            </div>

                            {{-- Kontainer Soal --}}
                            <div class="p-4 sm:p-6 lg:p-8">
                                <form id="testForm"
                                    action="{{ route('user.course.test.submit', ['slug' => $slug, 'postTestId' => $postTest->id]) }}"
                                    method="POST">
                                    @csrf

                                    @foreach ($postTest->questions as $index => $question)
                                        <div x-show="idx === {{ $index }}" style="display: none;" x-cloak class="animate-fadeIn">
                                            
                                            {{-- Teks Soal --}}
                                            <div class="flex items-start gap-3 sm:gap-4 mb-6 sm:mb-8">
                                                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-[#13416B] text-white text-sm font-extrabold shrink-0 shadow-sm mt-0.5 border border-[#0f3354]">
                                                    {{ $index + 1 }}
                                                </span>
                                                <div class="text-slate-800 font-medium text-sm sm:text-base lg:text-lg leading-relaxed prose max-w-none">
                                                    {!! $question->question !!}
                                                </div>
                                            </div>

                                            {{-- Pilihan Ganda --}}
                                            <div class="space-y-3 sm:space-y-4 pl-0 sm:pl-12">
                                                @foreach ($question->choices as $choice)
                                                    <label class="flex items-start p-4 sm:p-5 rounded-xl border-2 cursor-pointer transition-all duration-200 group"
                                                        :class="answers['{{ $question->id }}'] === '{{ $choice->id }}' ? 'bg-[#13416B]/5 border-[#13416B]/40 shadow-sm' : 'bg-white border-slate-100 hover:border-slate-300'">
                                                        <div class="flex items-center justify-center w-5 h-5 rounded-full border-2 mt-0.5 shrink-0 transition-colors"
                                                             :class="answers['{{ $question->id }}'] === '{{ $choice->id }}' ? 'border-[#13416B] bg-[#13416B]' : 'border-slate-300 bg-white group-hover:border-slate-400'">
                                                            <div class="w-2 h-2 rounded-full bg-white" x-show="answers['{{ $question->id }}'] === '{{ $choice->id }}'"></div>
                                                        </div>
                                                        <input type="radio" name="answers[{{ $question->id }}]" value="{{ $choice->id }}" x-model="answers['{{ $question->id }}']" class="hidden">
                                                        <span class="ml-3 sm:ml-4 flex-1 text-sm sm:text-base leading-relaxed"
                                                            :class="answers['{{ $question->id }}'] === '{{ $choice->id }}' ? 'text-[#13416B] font-bold' : 'text-slate-700'">
                                                           {!! $choice->choice !!}
                                                        </span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </form>

                                {{-- Kontrol Navigasi & Aksi --}}
                                <div class="flex flex-col sm:flex-row gap-3 items-center justify-between mt-8 sm:mt-10 pt-6 border-t border-slate-100">
                                    
                                    {{-- Prev/Next (Tanpa Ikon) --}}
                                    <div class="flex gap-3 w-full sm:w-auto">
                                        <button type="button" x-on:click="idx--" :disabled="idx === 0"
                                            class="flex-1 sm:flex-none flex items-center justify-center bg-white text-slate-600 border border-slate-200 px-5 py-3 sm:py-2.5 rounded-xl font-bold disabled:opacity-50 disabled:bg-slate-50 disabled:cursor-not-allowed hover:border-slate-300 hover:bg-slate-50 transition-colors text-xs sm:text-sm shadow-sm">
                                            Sebelumnya
                                        </button>
                                        <button type="button" x-on:click="idx++" x-show="idx < total - 1"
                                            class="flex-1 sm:flex-none flex items-center justify-center bg-[#13416B] text-white px-5 py-3 sm:py-2.5 rounded-xl font-bold hover:bg-[#0f3354] transition-colors shadow-sm text-xs sm:text-sm">
                                            Selanjutnya
                                        </button>
                                    </div>

                                    {{-- Submit --}}
                                    <div class="w-full sm:w-auto mt-2 sm:mt-0">
                                        <button type="button" x-show="idx === total - 1" x-on:click="submitTest" :disabled="isSubmitting"
                                            class="w-full flex items-center justify-center gap-2 bg-blue-600 text-white px-8 py-3.5 sm:py-3 rounded-xl font-bold hover:bg-blue-700 transition-colors shadow-sm text-sm disabled:opacity-70 disabled:cursor-wait cursor-pointer">
                                            <span x-text="isSubmitting ? 'Memproses...' : 'Kirim Jawaban'"></span>
                                            <i class="fas fa-paper-plane" x-show="!isSubmitting"></i>
                                            <i class="fas fa-circle-notch fa-spin" x-show="isSubmitting" style="display: none;"></i>
                                        </button>
                                    </div>
                                </div>

                                {{-- Progress Bar Bawah --}}
                                <div class="h-2 bg-slate-100 rounded-full overflow-hidden mt-6 sm:mt-8 border border-slate-200/50">
                                    <div class="h-full bg-[#13416B] transition-all duration-500 ease-out" :style="`width: ${((idx + 1) / total) * 100}%`"></div>
                                </div>
                            </div>
                        </div>

                    </div>
                @endif
                @endif
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            .animate-fadeIn {
                animation: fadeIn 0.4s ease-in-out forwards;
            }

            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(5px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>
    @endpush
</x-dashboard::layouts.dashboard>