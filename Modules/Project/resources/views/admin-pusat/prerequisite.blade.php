@php
    $status = $project->status ?? 'Draft';
    $pageTitle = match ($status) {
        'Draft' => 'Tinjau & Setujui Proyek Daerah',
        'Kedaluwarsa' => 'Buka Kembali Proyek Daerah',
        default => 'Atur Prasyarat Proyek Daerah',
    };
    $pageSubtitle = match ($status) {
        'Draft' => 'Periksa detail usulan dari daerah, tentukan prasyarat kursus tim jika diperlukan, lalu tetapkan keputusan persetujuan.',
        'Kedaluwarsa' => 'Masa penentuan tim (14 hari) telah berakhir. Buka kembali proyek agar Admin Daerah dapat menentukan tim pelaksana.',
        default => 'Perbarui ketentuan prasyarat kursus LMS atau ubah status proyek daerah ini.',
    };
    $submitLabel = match ($status) {
        'Draft' => 'Simpan & Setujui',
        'Kedaluwarsa' => 'Simpan & Buka Kembali',
        default => 'Simpan Perubahan',
    };

    $statusMeta = match ($status) {
        'Menunggu Tim' => ['label' => 'Menunggu Tim', 'badge' => 'bg-sky-600 text-white border-sky-600'],
        'On Progress' => ['label' => 'On Progress', 'badge' => 'bg-blue-600 text-white border-blue-600'],
        'Completed' => ['label' => 'Selesai', 'badge' => 'bg-emerald-600 text-white border-emerald-600'],
        'Kedaluwarsa' => ['label' => 'Kedaluwarsa', 'badge' => 'bg-rose-600 text-white border-rose-600'],
        default => ['label' => 'Menunggu Persetujuan', 'badge' => 'bg-amber-500 text-white border-amber-500'],
    };

    $creatorScope = $project->creator?->scopeArea;
    $durationDays = ($project->start_date && $project->end_date)
        ? \Carbon\Carbon::parse($project->start_date)->diffInDays(\Carbon\Carbon::parse($project->end_date))
        : ($project->duration ?? null);

    $selectedCourseIds = collect(old('prerequisite_course_ids', $project->prerequisiteCourseIds()))
        ->map(fn ($id) => (string) $id)
        ->values();

    $defaultStatus = $status === 'Kedaluwarsa' ? 'Menunggu Tim' : $status;
    $selectedStatus = old('status', $defaultStatus);
    $isPrerequisiteChecked = (bool) old('is_prerequisite_active', $project->is_prerequisite_active);
    $backUrl = route($routePrefix . 'index', ['type' => 'daerah']);
@endphp

<x-dashboard::layouts.dashboard :title="'SIRENATA : ' . $pageTitle">
    <div class="px-4 py-6 sm:px-8 sm:py-8 lg:px-10 lg:py-8 max-w-full mx-auto space-y-6">
        <x-breadcrumb :show-home="false" :items="[
            ['label' => 'Proyek Daerah', 'url' => $backUrl],
            ['label' => $pageTitle],
        ]" />

        {{-- Header Halaman --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-[#13416B] tracking-tight">
                    {{ $pageTitle }}
                </h1>
                <p class="text-sm text-slate-600 mt-1 max-w-2xl">
                    {{ $pageSubtitle }}
                </p>
            </div>
            <a href="{{ $backUrl }}"
                class="inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/30 transition-colors shrink-0 self-start sm:self-auto">
                <i class="fas fa-chevron-left text-xs" aria-hidden="true"></i>
                <span>Kembali</span>
            </a>
        </div>

        <x-validation-errors />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Kolom Kiri: Ringkasan Usulan Proyek (Read-Only) --}}
            <aside class="lg:col-span-5 lg:sticky lg:top-6 bg-white rounded-xl border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-200 flex items-center justify-between gap-3">
                    <h2 class="text-sm font-semibold text-slate-900">Detail Usulan Proyek</h2>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold border whitespace-nowrap {{ $statusMeta['badge'] }}">
                        {{ $statusMeta['label'] }}
                    </span>
                </div>

                <dl class="p-6 divide-y divide-slate-100">
                    <div class="pb-4">
                        <dt class="text-xs font-medium text-slate-500">Nama Proyek</dt>
                        <dd class="mt-1 text-base font-bold text-slate-900 leading-snug">
                            {{ $project->name }}
                        </dd>
                    </div>

                    <div class="py-4">
                        <dt class="text-xs font-medium text-slate-500">Asal Wilayah</dt>
                        <dd class="mt-1">
                            @if ($creatorScope?->regency)
                                <span class="block text-sm font-semibold text-slate-800">{{ $creatorScope->regency->name }}</span>
                                @if ($creatorScope->province?->name)
                                    <span class="block text-xs text-slate-500 mt-0.5">{{ $creatorScope->province->name }}</span>
                                @endif
                            @elseif ($creatorScope?->province)
                                <span class="text-sm font-semibold text-slate-800">{{ $creatorScope->province->name }}</span>
                            @else
                                <span class="text-sm font-semibold text-slate-800">{{ $project->type }}</span>
                            @endif
                        </dd>
                    </div>

                    <div class="py-4">
                        <dt class="text-xs font-medium text-slate-500">Periode Pelaksanaan</dt>
                        <dd class="mt-1 text-sm font-medium text-slate-800 tabular-nums">
                            {{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('d M Y') : '-' }}
                            <span class="text-slate-400 mx-1">s.d.</span>
                            {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('d M Y') : '-' }}
                            @if (!is_null($durationDays))
                                <span class="text-xs text-slate-500 font-normal ml-1">({{ $durationDays }} hari)</span>
                            @endif
                        </dd>
                    </div>

                    <div class="pt-4">
                        <dt class="text-xs font-medium text-slate-500 mb-2">Surat Keputusan (SK)</dt>
                        <dd>
                            @if ($project->sk_document)
                                <a href="{{ asset('storage/' . $project->sk_document) }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-800 text-xs font-semibold hover:bg-slate-50 hover:border-slate-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/30 transition-colors">
                                    <i class="fas fa-file-pdf text-rose-600 text-sm" aria-hidden="true"></i>
                                    <span>Buka File SK</span>
                                    <i class="fas fa-arrow-up-right-from-square text-[10px] text-slate-400" aria-hidden="true"></i>
                                </a>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1.5 rounded-md text-xs font-medium text-rose-700 bg-rose-50 border border-rose-200">
                                    Belum ada dokumen SK
                                </span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </aside>

            {{-- Kolom Kanan: Form Prasyarat & Keputusan --}}
            <form action="{{ route($routePrefix . 'update-prerequisite', $project->id) }}" method="POST"
                class="lg:col-span-7 bg-white rounded-xl border border-slate-200 divide-y divide-slate-200 overflow-hidden">
                @csrf
                @method('PATCH')

                {{-- Bagian 1: Prasyarat Kursus LMS --}}
                <div class="p-6 sm:p-7 space-y-5">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Prasyarat Kursus Tim</h2>
                        <p class="text-xs text-slate-600 mt-0.5">
                            Tentukan apakah Ketua dan Anggota Tim wajib menyelesaikan kursus LMS sebelum ditugaskan.
                        </p>
                    </div>

                    <label for="is_prerequisite_active"
                        class="flex items-start gap-3 p-4 rounded-xl border border-slate-200 bg-slate-50/60 hover:border-slate-300 transition-colors cursor-pointer">
                        <input type="checkbox" name="is_prerequisite_active" id="is_prerequisite_active" value="1"
                            class="mt-0.5 w-4 h-4 rounded border-slate-300 text-[#0B5CFF] focus:ring-2 focus:ring-[#0B5CFF]/30 cursor-pointer shrink-0"
                            @checked($isPrerequisiteChecked)
                            onchange="toggleCourseSelection()">
                        <div class="min-w-0">
                            <span class="block text-sm font-semibold text-slate-900">
                                Wajibkan Prasyarat Kursus LMS
                            </span>
                            <span class="block text-xs text-slate-600 mt-1 leading-relaxed">
                                Jika diaktifkan, Admin Daerah hanya dapat memilih Ketua dan Anggota Tim yang telah menyelesaikan <strong class="font-semibold text-slate-800">100% progres</strong> pada semua kursus terpilih.
                            </span>
                        </div>
                    </label>

                    <div id="courseSelectionDiv" class="space-y-4 {{ $isPrerequisiteChecked ? 'block' : 'hidden' }}">
                        {{-- Daftar Kursus Terpilih --}}
                        <div>
                            <div class="flex items-center justify-between gap-3 mb-2">
                                <span class="text-xs font-semibold text-slate-700">Kursus prasyarat terpilih</span>
                                <span id="selectedCourseCount"
                                    class="text-xs font-semibold text-[#13416B] bg-blue-50 border border-blue-200 px-2.5 py-0.5 rounded-md tabular-nums">
                                    0 kursus
                                </span>
                            </div>
                            <div id="selectedCoursesList"
                                class="min-h-12 flex flex-wrap gap-2 p-3 bg-slate-50/50 border border-slate-200 rounded-xl">
                                <span id="emptySelectedCourses" class="text-xs text-slate-500 self-center">
                                    Belum ada kursus yang dipilih.
                                </span>
                            </div>
                        </div>

                        {{-- Picker Katalog Kursus --}}
                        <div class="relative" id="coursePicker">
                            <label for="coursePickerButton" class="block text-xs font-semibold text-slate-700 mb-2">
                                Tambah kursus dari katalog
                            </label>
                            <button type="button" id="coursePickerButton" aria-expanded="false"
                                class="w-full flex items-center justify-between gap-3 px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-left hover:border-slate-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/25 focus-visible:border-[#0B5CFF] transition-colors cursor-pointer">
                                <span class="flex items-center gap-2 text-sm text-slate-600">
                                    <i class="fas fa-plus text-[#0B5CFF] text-xs" aria-hidden="true"></i>
                                    <span>Pilih kursus prasyarat</span>
                                </span>
                                <i id="coursePickerChevron"
                                    class="fas fa-chevron-down text-xs text-slate-400 transition-transform" aria-hidden="true"></i>
                            </button>

                            <div id="coursePickerMenu"
                                class="hidden absolute z-20 w-full mt-1.5 p-2 bg-white border border-slate-200 rounded-xl shadow-lg">
                                <div class="relative mb-2">
                                    <label for="courseSearch" class="sr-only">Cari nama kursus</label>
                                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none" aria-hidden="true"></i>
                                    <input type="search" id="courseSearch" placeholder="Cari nama kursus..."
                                        class="w-full pl-8 pr-3 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#0B5CFF] focus:ring-2 focus:ring-[#0B5CFF]/20">
                                </div>
                                <div id="courseOptions" class="max-h-56 overflow-y-auto space-y-0.5">
                                    @foreach ($courses as $course)
                                        <label data-course-option data-course-name="{{ strtolower($course->name) }}"
                                            class="flex items-start gap-2.5 px-2.5 py-2 rounded-lg cursor-pointer hover:bg-slate-50 transition-colors">
                                            <input type="checkbox" name="prerequisite_course_ids[]"
                                                value="{{ $course->id }}" data-course-label="{{ $course->name }}"
                                                class="course-option mt-0.5 shrink-0 w-4 h-4 text-[#0B5CFF] border-slate-300 rounded focus:ring-[#0B5CFF]/30 cursor-pointer"
                                                @checked($selectedCourseIds->contains((string) $course->id))>
                                            <span class="text-sm text-slate-800 line-clamp-2 leading-snug" title="{{ $course->name }}">
                                                {{ $course->name }}
                                            </span>
                                        </label>
                                    @endforeach
                                    <p id="noCourseResults" class="hidden p-3 text-xs text-center text-slate-500">
                                        Kursus tidak ditemukan.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Bagian 2: Keputusan Persetujuan --}}
                <div class="p-6 sm:p-7 space-y-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Keputusan Persetujuan</h2>
                        <p class="text-xs text-slate-600 mt-0.5">
                            Pilih status proyek yang akan diterapkan setelah perubahan disimpan.
                        </p>
                    </div>

                    <fieldset class="space-y-2.5">
                        <legend class="sr-only">Status Proyek</legend>

                        <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-slate-300 has-[:checked]:border-[#0B5CFF] has-[:checked]:bg-blue-50/40 transition-colors cursor-pointer">
                            <input type="radio" name="status" value="Menunggu Tim"
                                class="mt-0.5 w-4 h-4 text-[#0B5CFF] border-slate-300 focus:ring-[#0B5CFF]/30 cursor-pointer shrink-0"
                                @checked($selectedStatus === 'Menunggu Tim')>
                            <div class="min-w-0">
                                <span class="block text-sm font-semibold text-slate-900">
                                    {{ $status === 'Kedaluwarsa' ? 'Buka Kembali (Menunggu Tim)' : 'Setujui (Menunggu Tim)' }}
                                </span>
                                <span class="block text-xs text-slate-600 mt-0.5">
                                    Admin Daerah dapat mulai menentukan Ketua dan Anggota Tim dalam batas waktu 14 hari.
                                </span>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-slate-300 has-[:checked]:border-[#0B5CFF] has-[:checked]:bg-blue-50/40 transition-colors cursor-pointer">
                            <input type="radio" name="status" value="Draft"
                                class="mt-0.5 w-4 h-4 text-[#0B5CFF] border-slate-300 focus:ring-[#0B5CFF]/30 cursor-pointer shrink-0"
                                @checked($selectedStatus === 'Draft')>
                            <div class="min-w-0">
                                <span class="block text-sm font-semibold text-slate-900">
                                    Draft (Tunda / Perlu Revisi)
                                </span>
                                <span class="block text-xs text-slate-600 mt-0.5">
                                    Tahan persetujuan sementara sampai usulan atau dokumen SK diperbaiki oleh daerah.
                                </span>
                            </div>
                        </label>

                        @if (in_array($status, ['On Progress', 'Completed']))
                            <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-slate-300 has-[:checked]:border-[#0B5CFF] has-[:checked]:bg-blue-50/40 transition-colors cursor-pointer">
                                <input type="radio" name="status" value="{{ $status }}"
                                    class="mt-0.5 w-4 h-4 text-[#0B5CFF] border-slate-300 focus:ring-[#0B5CFF]/30 cursor-pointer shrink-0"
                                    @checked($selectedStatus === $status)>
                                <div class="min-w-0">
                                    <span class="block text-sm font-semibold text-slate-900">
                                        Pertahankan Status ({{ $status === 'Completed' ? 'Selesai' : $status }})
                                    </span>
                                    <span class="block text-xs text-slate-600 mt-0.5">
                                        Simpan perubahan prasyarat tanpa mengubah status proyek yang sedang berjalan.
                                    </span>
                                </div>
                            </label>
                        @endif
                    </fieldset>
                </div>

                {{-- Footer Aksi --}}
                <div class="px-6 sm:px-7 py-5 bg-slate-50/60 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
                    <a href="{{ $backUrl }}"
                        class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/30 transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-[#0B5CFF] text-white text-sm font-semibold hover:bg-[#094EE0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 focus-visible:ring-offset-2 transition-colors cursor-pointer">
                        <span>{{ $submitLabel }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            const courseSelectionState = {
                isOpen: false,
            };

            function toggleCourseSelection() {
                const checkbox = document.getElementById('is_prerequisite_active');
                const courseDiv = document.getElementById('courseSelectionDiv');
                if (!checkbox || !courseDiv) return;

                courseDiv.classList.toggle('hidden', !checkbox.checked);
            }

            document.addEventListener('DOMContentLoaded', () => {
                const picker = document.getElementById('coursePicker');
                const pickerButton = document.getElementById('coursePickerButton');
                const pickerMenu = document.getElementById('coursePickerMenu');
                const pickerChevron = document.getElementById('coursePickerChevron');
                const searchInput = document.getElementById('courseSearch');
                const options = [...document.querySelectorAll('.course-option')];
                const selectedList = document.getElementById('selectedCoursesList');
                const selectedCount = document.getElementById('selectedCourseCount');
                const emptyState = document.getElementById('emptySelectedCourses');
                const noResults = document.getElementById('noCourseResults');

                function closePicker() {
                    courseSelectionState.isOpen = false;
                    pickerMenu.classList.add('hidden');
                    pickerButton.setAttribute('aria-expanded', 'false');
                    pickerChevron.classList.remove('rotate-180');
                }

                function renderSelectedCourses() {
                    selectedList.querySelectorAll('[data-selected-course]').forEach((item) => item.remove());
                    const selectedOptions = options.filter((option) => option.checked);
                    selectedCount.textContent = `${selectedOptions.length} kursus`;
                    emptyState.classList.toggle('hidden', selectedOptions.length > 0);

                    selectedOptions.forEach((option) => {
                        const chip = document.createElement('span');
                        chip.dataset.selectedCourse = option.value;
                        chip.className =
                            'inline-flex items-center gap-2 max-w-full px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-medium text-slate-800';

                        const label = document.createElement('span');
                        label.className = 'truncate';
                        label.textContent = option.dataset.courseLabel;

                        const removeButton = document.createElement('button');
                        removeButton.type = 'button';
                        removeButton.className =
                            'w-5 h-5 inline-flex items-center justify-center rounded-md text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition-colors cursor-pointer shrink-0';
                        removeButton.setAttribute('aria-label', `Hapus ${option.dataset.courseLabel}`);
                        removeButton.innerHTML = '<i class="fas fa-times text-[11px]" aria-hidden="true"></i>';
                        removeButton.addEventListener('click', () => {
                            option.checked = false;
                            renderSelectedCourses();
                        });

                        chip.append(label, removeButton);
                        selectedList.appendChild(chip);
                    });
                }

                function filterCourses() {
                    const query = searchInput.value.trim().toLowerCase();
                    let visibleCount = 0;

                    document.querySelectorAll('[data-course-option]').forEach((option) => {
                        const isVisible = option.dataset.courseName.includes(query);
                        option.classList.toggle('hidden', !isVisible);
                        visibleCount += isVisible ? 1 : 0;
                    });

                    noResults.classList.toggle('hidden', visibleCount > 0);
                }

                pickerButton.addEventListener('click', () => {
                    courseSelectionState.isOpen = !courseSelectionState.isOpen;
                    pickerMenu.classList.toggle('hidden', !courseSelectionState.isOpen);
                    pickerButton.setAttribute('aria-expanded', courseSelectionState.isOpen ? 'true' : 'false');
                    pickerChevron.classList.toggle('rotate-180', courseSelectionState.isOpen);
                    if (courseSelectionState.isOpen) searchInput.focus();
                });

                options.forEach((option) => option.addEventListener('change', renderSelectedCourses));
                searchInput.addEventListener('input', filterCourses);
                document.addEventListener('click', (event) => {
                    if (!picker.contains(event.target)) closePicker();
                });
                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') closePicker();
                });

                renderSelectedCourses();
                toggleCourseSelection();
            });
        </script>
    @endpush
</x-dashboard::layouts.dashboard>
