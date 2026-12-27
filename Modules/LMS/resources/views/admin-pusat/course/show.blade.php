@php
    $sections = collect($course->course_sections ?? []);
    $totalSections = $sections->count();
    $totalContents = $sections->sum(fn ($s) => count($s->contents ?? []));
    $audienceLabel = ($course->audience ?? 'instansi') === 'swasta' ? 'Swasta' : 'Instansi / Lembaga';
    $createdDate = \Carbon\Carbon::parse($course->created_at)->locale('id')->translatedFormat('d M Y');

    $stripAgendaPrefix = static function (?string $raw): string {
        $clean = trim((string) preg_replace('/^(?:modul|hari|agenda(?:\s+ke\s*[-–]?)?)\s*\d+\s*[:\-–.]?\s*/i', '', (string) $raw));
        return $clean !== '' ? $clean : trim((string) $raw);
    };

    $reorderItemsPayload = $sections->values()->map(fn ($s, $idx) => [
        'id'            => (string) $s->id,
        'clean_name'    => $stripAgendaPrefix($s->name ?? ''),
        'content_count' => count($s->contents ?? []),
    ])->all();
@endphp

<x-dashboard::layouts.dashboard title="Detail Kursus: {{ $course->name }}">
    @push('styles')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
    @endpush

    <div class="px-0 py-2 sm:px-8 sm:py-6 lg:px-10 xl:px-12 max-w-full mx-auto">

        {{-- Breadcrumb (Selaras dengan Detail Kursus User) --}}
        <nav class="flex items-center justify-between gap-3 mb-3 sm:mb-4 mt-0 sm:mt-2 px-4 sm:px-0" aria-label="Breadcrumb">
            <ol class="flex items-center flex-wrap gap-y-1 gap-x-1.5 sm:gap-x-2 min-w-0 max-w-full">
                <li class="shrink-0">
                    <a href="{{ route('admin-pusat.management-course.courses.index') }}"
                        class="inline-flex items-center min-h-[40px] py-1.5 text-xs sm:text-sm font-medium text-slate-600 hover:text-[#13416B] transition-colors whitespace-nowrap">
                        Master Kursus
                    </a>
                </li>
                <li class="min-w-0">
                    <div class="flex items-center gap-1.5 sm:gap-2 min-w-0">
                        <i class="fas fa-chevron-right text-slate-400 text-[9px] sm:text-[10px] shrink-0" aria-hidden="true"></i>
                        <span class="block text-xs sm:text-sm font-semibold text-slate-900 leading-snug truncate max-w-[190px] sm:max-w-[340px] md:max-w-[520px]"
                            title="{{ $course->name }}" aria-current="page">
                            {{ $course->name }}
                        </span>
                    </div>
                </li>
            </ol>

            <button type="button" onclick="window.startCourseDetailTour && window.startCourseDetailTour()"
                class="inline-flex items-center gap-2 min-h-[40px] px-3.5 py-2 text-xs sm:text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-lg hover:border-[#13416B] hover:text-[#13416B] transition-colors cursor-pointer shrink-0">
                <i class="fas fa-route text-xs" aria-hidden="true"></i>
                <span>Panduan</span>
            </button>
        </nav>

        {{-- Header Kursus (Selaras dengan my-course-detail.blade.php) --}}
        <header class="bg-white rounded-none sm:rounded-xl border-y border-x-0 sm:border border-slate-200 p-4 sm:p-6 mb-6">
            <div class="flex flex-col md:flex-row gap-5 lg:gap-7 items-start">
                {{-- Thumbnail --}}
                <div class="w-full md:w-64 lg:w-72 shrink-0 rounded-lg overflow-hidden bg-slate-100 aspect-video md:aspect-[16/10] border border-slate-200 flex items-center justify-center">
                    @if (!empty($course->thumbnail))
                        <img src="{{ str_starts_with($course->thumbnail, 'http') ? $course->thumbnail : asset('storage/' . $course->thumbnail) }}"
                            alt="{{ $course->name }}"
                            class="w-full h-full object-cover" />
                    @else
                        <div class="flex flex-col items-center justify-center text-slate-400 gap-1.5">
                            <i class="far fa-image text-2xl" aria-hidden="true"></i>
                            <span class="text-xs font-medium">Tanpa Thumbnail</span>
                        </div>
                    @endif
                </div>

                {{-- Informasi Utama Kursus --}}
                <div class="flex-1 min-w-0 w-full flex flex-col justify-between self-stretch gap-4">
                    <div class="space-y-2">
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs sm:text-sm text-slate-600">
                            <span class="font-semibold text-[#13416B]">{{ $audienceLabel }}</span>
                        </div>

                        <h1 class="text-xl sm:text-2xl lg:text-[26px] font-medium text-slate-900 tracking-wide leading-snug"
                            style="font-family: 'Oswald', sans-serif;">
                            {{ $course->name }}
                        </h1>

                        @if ($course->description)
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed max-w-3xl">
                                {{ $course->description }}
                            </p>
                        @endif
                    </div>

                    <div class="pt-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 tabular-nums">
                        <span>Dibuat pada <strong class="font-semibold text-slate-800">{{ $createdDate }}</strong></span>
                    </div>
                </div>
            </div>
        </header>

        {{-- Grid Utama 3 Kolom: Kiri 2/3 (Kurikulum & Agenda) + Kanan 1/3 (Sidebar Sticky) --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6 items-start">

            {{-- KOLOM KIRI (2/3): Kurikulum & Agenda + Evaluasi Akhir --}}
            <div class="order-2 lg:order-1 lg:col-span-2 min-w-0 space-y-5 sm:space-y-6">
                <section class="bg-white rounded-none sm:rounded-xl border-y border-x-0 sm:border border-slate-200 p-4 sm:p-6" data-tour="kurikulum">
                    {{-- Header Panel Kurikulum --}}
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 mb-5 border-b border-slate-200">
                        <div class="min-w-0">
                            <h2 class="text-lg sm:text-xl font-medium text-slate-900 tracking-wide leading-tight"
                                style="font-family: 'Oswald', sans-serif;">
                                Kurikulum &amp; Agenda
                            </h2>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5 w-full sm:w-auto">
                            @if ($totalSections > 1)
                                <button type="button" x-data @click="$dispatch('open-modal', 'reorder-sections-{{ $course->slug }}')"
                                    class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 text-sm font-semibold text-slate-700 bg-white border border-slate-300 hover:border-[#13416B] hover:text-[#13416B] rounded-lg transition-colors cursor-pointer shrink-0">
                                    <i class="fas fa-arrow-up-arrow-down text-xs" aria-hidden="true"></i>
                                    <span>Urutan Agenda</span>
                                </button>
                            @endif

                            <button type="button" x-data @click="$dispatch('open-modal', 'course_sections-{{ $course->slug }}')"
                                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 text-sm font-semibold text-white bg-[#13416B] hover:bg-[#0F3558] rounded-lg transition-colors cursor-pointer shrink-0">
                                <i class="fas fa-plus text-xs" aria-hidden="true"></i>
                                <span>Tambah Agenda</span>
                            </button>
                        </div>
                    </div>

                    {{-- Modal Tambah Agenda (dengan Pratinjau Hasil Akhir) --}}
                    <x-modal name="course_sections-{{ $course->slug }}" title="" maxWidth="sm:max-w-xl">
                        <x-validation-errors class="mb-4" />
                        <form action="{{ route('admin-pusat.management-course.course-sections.store') }}" method="POST"
                            x-data="{
                                rawName: @js(old('name', '')),
                                nextNumber: {{ $totalSections + 1 }},
                                get cleanPreview() {
                                    const cleaned = this.rawName.replace(/^(?:modul|hari|agenda(?:\s+ke\s*[-–]?)?)\s*\d+\s*[:\-–.]?\s*/i, '').trim();
                                    return cleaned || 'Pengenalan Dasar';
                                }
                            }">
                            @csrf
                            <input type="hidden" name="course_slug" value="{{ $course->slug }}" />
                            <div class="mb-5">
                                <h3 class="text-lg font-bold text-slate-900">Tambah Agenda Baru</h3>
                                <p class="text-sm text-slate-600 mt-1">Cukup tulis nama topiknya, penomoran <strong>Agenda ke-{{ $totalSections + 1 }}</strong> ditambahkan otomatis.</p>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label for="section-name-input" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        Nama Agenda <span class="text-red-500">*</span>
                                    </label>
                                    <input id="section-name-input" type="text" name="name" x-model="rawName" required
                                        placeholder="Contoh: Pengenalan Dasar RTK Mikro"
                                        class="w-full min-h-[44px] rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#13416B] focus:ring-1 focus:ring-[#13416B]" />
                                </div>

                                {{-- Pratinjau Hasil Akhir --}}
                                <div class="rounded-lg bg-slate-50 border border-slate-200 px-4 py-3">
                                    <span class="block text-[11px] font-semibold text-slate-500 mb-1">Pratinjau hasil tampilan:</span>
                                    <p class="text-sm font-semibold text-slate-900">
                                        Agenda ke-<span x-text="nextNumber"></span>:
                                        <span :class="rawName.trim() === '' ? 'text-slate-400 font-normal italic' : 'text-slate-900'" x-text="cleanPreview"></span>
                                    </p>
                                </div>
                            </div>
                            <div class="flex justify-end gap-2.5 mt-6 pt-4 border-t border-slate-100">
                                <button type="button" x-data @click="$dispatch('close-modal', 'course_sections-{{ $course->slug }}')"
                                    class="min-h-[42px] px-4 py-2 text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors cursor-pointer">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="min-h-[42px] px-5 py-2 text-sm font-semibold text-white bg-[#13416B] rounded-lg hover:bg-[#0F3558] transition-colors cursor-pointer">
                                    Simpan Agenda
                                </button>
                            </div>
                        </form>
                    </x-modal>

                    {{-- Modal Atur Urutan Agenda (Bulk Sort: Drag & Drop + Naik/Turun) --}}
                    @if ($totalSections > 1)
                        <x-modal name="reorder-sections-{{ $course->slug }}" title="Urutan Agenda" maxWidth="sm:max-w-xl">
                            <form action="{{ route('admin-pusat.management-course.course-sections.reorder') }}" method="POST"
                                x-data="{
                                    items: @js($reorderItemsPayload),
                                    dragIndex: null,
                                    overIndex: null,
                                    moveUp(idx) {
                                        if (idx <= 0) return;
                                        const tmp = this.items[idx - 1];
                                        this.items[idx - 1] = this.items[idx];
                                        this.items[idx] = tmp;
                                    },
                                    moveDown(idx) {
                                        if (idx >= this.items.length - 1) return;
                                        const tmp = this.items[idx + 1];
                                        this.items[idx + 1] = this.items[idx];
                                        this.items[idx] = tmp;
                                    },
                                    onDragStart(idx) {
                                        this.dragIndex = idx;
                                    },
                                    onDragOver(idx) {
                                        this.overIndex = idx;
                                    },
                                    onDrop(idx) {
                                        if (this.dragIndex === null || this.dragIndex === idx) {
                                            this.dragIndex = null;
                                            this.overIndex = null;
                                            return;
                                        }
                                        const moved = this.items.splice(this.dragIndex, 1)[0];
                                        this.items.splice(idx, 0, moved);
                                        this.dragIndex = null;
                                        this.overIndex = null;
                                    },
                                    onDragEnd() {
                                        this.dragIndex = null;
                                        this.overIndex = null;
                                    }
                                }">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="course_slug" value="{{ $course->slug }}" />

                                <p class="text-sm text-slate-600 mb-4">
                                    Seret agenda ke posisi yang diinginkan atau gunakan tombol naik/turun, lalu klik <strong>Simpan Urutan</strong>. Penomoran <em>Agenda ke-1, ke-2, dst.</em> akan otomatis menyesuaikan.
                                </p>

                                <ul class="space-y-2 max-h-[55vh] overflow-y-auto pr-1">
                                    <template x-for="(item, idx) in items" :key="item.id">
                                        <li draggable="true"
                                            @dragstart="onDragStart(idx)"
                                            @dragover.prevent="onDragOver(idx)"
                                            @drop.prevent="onDrop(idx)"
                                            @dragend="onDragEnd()"
                                            :class="{
                                                'opacity-50': dragIndex === idx,
                                                'border-[#13416B] bg-[#EBF3FA]/50': overIndex === idx && dragIndex !== idx,
                                                'border-slate-200 bg-white': !(overIndex === idx && dragIndex !== idx)
                                            }"
                                            class="flex items-center justify-between gap-3 p-3 rounded-lg border transition-colors cursor-grab active:cursor-grabbing">
                                            <input type="hidden" name="section_ids[]" :value="item.id">

                                            <div class="flex items-center gap-3 min-w-0 flex-1">
                                                <i class="fas fa-grip-vertical text-slate-400 text-sm shrink-0" aria-hidden="true"></i>
                                                <div class="min-w-0">
                                                    <p class="text-sm font-semibold text-slate-900 truncate">
                                                        <span>Agenda ke-<span x-text="idx + 1"></span>:</span>
                                                        <span class="font-medium text-slate-800" x-text="item.clean_name"></span>
                                                    </p>
                                                    <span class="text-xs text-slate-500 tabular-nums" x-text="item.content_count + ' topik materi'"></span>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-1.5 shrink-0">
                                                <button type="button" @click="moveUp(idx)" :disabled="idx === 0"
                                                    class="w-9 h-9 rounded-lg border border-slate-200 bg-white text-slate-600 hover:border-[#13416B] hover:text-[#13416B] disabled:opacity-35 disabled:cursor-not-allowed flex items-center justify-center transition-colors cursor-pointer"
                                                    title="Pindah ke atas" aria-label="Pindah agenda ke atas">
                                                    <i class="fas fa-chevron-up text-xs" aria-hidden="true"></i>
                                                </button>
                                                <button type="button" @click="moveDown(idx)" :disabled="idx === items.length - 1"
                                                    class="w-9 h-9 rounded-lg border border-slate-200 bg-white text-slate-600 hover:border-[#13416B] hover:text-[#13416B] disabled:opacity-35 disabled:cursor-not-allowed flex items-center justify-center transition-colors cursor-pointer"
                                                    title="Pindah ke bawah" aria-label="Pindah agenda ke bawah">
                                                    <i class="fas fa-chevron-down text-xs" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </li>
                                    </template>
                                </ul>

                                <div class="flex justify-end gap-2.5 mt-6 pt-4 border-t border-slate-100">
                                    <button type="button" @click="$dispatch('close-modal', 'reorder-sections-{{ $course->slug }}')"
                                        class="min-h-[42px] px-4 py-2 text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors cursor-pointer">
                                        Batal
                                    </button>
                                    <button type="submit"
                                        class="min-h-[42px] px-5 py-2 text-sm font-semibold text-white bg-[#13416B] hover:bg-[#0F3558] rounded-lg transition-colors cursor-pointer">
                                        Simpan Urutan
                                    </button>
                                </div>
                            </form>
                        </x-modal>
                    @endif

                    {{-- Daftar Agenda --}}
                    @if ($totalSections > 0)
                        <div class="space-y-4">
                            @foreach ($sections as $index => $section)
                                @php
                                    $sectionContents = collect($section->contents ?? []);
                                    $existingPostTest = $section->existing_post_test ?? null;
                                    $postTestType = data_get($existingPostTest, 'type', 'multiple_choice');
                                    $postTestTypeLabel = match($postTestType) {
                                        'essay' => 'Uraian',
                                        'file_upload' => 'Upload Berkas',
                                        default => 'Pilihan Ganda',
                                    };
                                @endphp
                                <div x-data="{ expanded: true }" class="rounded-xl border border-slate-200 overflow-hidden bg-white">
                                    {{-- Header Agenda --}}
                                    <div class="px-4 sm:px-5 py-4 bg-slate-50/80 hover:bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-colors cursor-pointer"
                                        @click="expanded = !expanded">
                                        <div class="min-w-0 flex-1">
                                            <h3 class="font-semibold text-slate-900 text-sm sm:text-base leading-snug">
                                                Agenda ke-{{ $index + 1 }}: {{ $stripAgendaPrefix($section->name) }}
                                            </h3>
                                            <span class="text-xs text-slate-500 tabular-nums mt-0.5 block">
                                                {{ $sectionContents->count() }} topik materi
                                                @if ($existingPostTest)
                                                    &middot; Evaluasi {{ $postTestTypeLabel }}
                                                @endif
                                            </span>
                                        </div>

                                        <div class="flex items-center gap-2 self-end sm:self-center shrink-0" @click.stop>
                                            @if ($sectionContents->count() > 1)
                                                <button type="button" x-data @click="$dispatch('open-modal', 'reorder-contents-{{ $section->id }}')"
                                                    class="min-h-[38px] px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:border-[#13416B] hover:text-[#13416B] transition-colors inline-flex items-center gap-1.5 cursor-pointer"
                                                    title="Atur Urutan Materi">
                                                    <i class="fas fa-arrow-up-arrow-down text-[11px]" aria-hidden="true"></i>
                                                    <span>Urutan Materi</span>
                                                </button>
                                            @endif
                                            <button type="button" x-data @click="$dispatch('open-modal', 'delete-section-{{ $section->id }}')"
                                                class="min-h-[38px] px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-600 hover:border-red-300 hover:text-red-600 hover:bg-red-50 transition-colors inline-flex items-center gap-1.5 cursor-pointer"
                                                title="Hapus Agenda">
                                                <i class="far fa-trash-alt text-xs" aria-hidden="true"></i>
                                                <span>Hapus</span>
                                            </button>
                                            <button type="button" @click.stop="expanded = !expanded" :aria-expanded="expanded.toString()"
                                                class="w-9 h-9 rounded-lg border border-slate-200 bg-white text-slate-500 hover:text-slate-800 hover:bg-slate-100 flex items-center justify-center transition-transform duration-200 cursor-pointer"
                                                :class="{ 'rotate-180': expanded }" aria-label="Buka atau tutup daftar materi">
                                                <i class="fas fa-chevron-down text-xs" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Modal Urutan Materi dalam Agenda --}}
                                    @if ($sectionContents->count() > 1)
                                        @php
                                            $contentReorderPayload = $sectionContents->values()->map(fn ($c) => [
                                                'id'        => (string) $c->id,
                                                'name'      => (string) $c->name,
                                                'has_video' => ! empty($c->video),
                                            ])->all();
                                        @endphp
                                        <x-modal name="reorder-contents-{{ $section->id }}" title="Urutan Materi" maxWidth="sm:max-w-xl">
                                            <form action="{{ route('admin-pusat.management-course.course-sections-contents.reorder') }}" method="POST"
                                                x-data="{
                                                    items: @js($contentReorderPayload),
                                                    dragIndex: null,
                                                    overIndex: null,
                                                    moveUp(idx) {
                                                        if (idx <= 0) return;
                                                        const tmp = this.items[idx - 1];
                                                        this.items[idx - 1] = this.items[idx];
                                                        this.items[idx] = tmp;
                                                    },
                                                    moveDown(idx) {
                                                        if (idx >= this.items.length - 1) return;
                                                        const tmp = this.items[idx + 1];
                                                        this.items[idx + 1] = this.items[idx];
                                                        this.items[idx] = tmp;
                                                    },
                                                    onDragStart(idx) { this.dragIndex = idx; },
                                                    onDragOver(idx) { this.overIndex = idx; },
                                                    onDrop(idx) {
                                                        if (this.dragIndex === null || this.dragIndex === idx) {
                                                            this.dragIndex = null;
                                                            this.overIndex = null;
                                                            return;
                                                        }
                                                        const moved = this.items.splice(this.dragIndex, 1)[0];
                                                        this.items.splice(idx, 0, moved);
                                                        this.dragIndex = null;
                                                        this.overIndex = null;
                                                    },
                                                    onDragEnd() {
                                                        this.dragIndex = null;
                                                        this.overIndex = null;
                                                    }
                                                }">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="course_slug" value="{{ $course->slug }}" />
                                                <input type="hidden" name="section_id" value="{{ $section->id }}" />

                                                <p class="text-sm text-slate-600 mb-4">
                                                    Atur urutan materi pada <strong>Agenda ke-{{ $index + 1 }}: {{ $stripAgendaPrefix($section->name) }}</strong> dengan menyeret baris atau tombol naik/turun.
                                                </p>

                                                <ul class="space-y-2 max-h-[55vh] overflow-y-auto pr-1">
                                                    <template x-for="(item, idx) in items" :key="item.id">
                                                        <li draggable="true"
                                                            @dragstart="onDragStart(idx)"
                                                            @dragover.prevent="onDragOver(idx)"
                                                            @drop.prevent="onDrop(idx)"
                                                            @dragend="onDragEnd()"
                                                            :class="{
                                                                'opacity-50': dragIndex === idx,
                                                                'border-[#13416B] bg-[#EBF3FA]/50': overIndex === idx && dragIndex !== idx,
                                                                'border-slate-200 bg-white': !(overIndex === idx && dragIndex !== idx)
                                                            }"
                                                            class="flex items-center justify-between gap-3 p-3 rounded-lg border transition-colors cursor-grab active:cursor-grabbing">
                                                            <input type="hidden" name="content_ids[]" :value="item.id">

                                                            <div class="flex items-center gap-3 min-w-0 flex-1">
                                                                <i class="fas fa-grip-vertical text-slate-400 text-sm shrink-0" aria-hidden="true"></i>
                                                                <span class="w-6 h-6 rounded-md bg-slate-100 text-slate-700 text-xs font-semibold tabular-nums flex items-center justify-center shrink-0" x-text="idx + 1"></span>
                                                                <p class="text-sm font-medium text-slate-900 truncate" x-text="item.name"></p>
                                                            </div>

                                                            <div class="flex items-center gap-1.5 shrink-0">
                                                                <button type="button" @click="moveUp(idx)" :disabled="idx === 0"
                                                                    class="w-9 h-9 rounded-lg border border-slate-200 bg-white text-slate-600 hover:border-[#13416B] hover:text-[#13416B] disabled:opacity-35 disabled:cursor-not-allowed flex items-center justify-center transition-colors cursor-pointer"
                                                                    title="Pindah ke atas" aria-label="Pindah materi ke atas">
                                                                    <i class="fas fa-chevron-up text-xs" aria-hidden="true"></i>
                                                                </button>
                                                                <button type="button" @click="moveDown(idx)" :disabled="idx === items.length - 1"
                                                                    class="w-9 h-9 rounded-lg border border-slate-200 bg-white text-slate-600 hover:border-[#13416B] hover:text-[#13416B] disabled:opacity-35 disabled:cursor-not-allowed flex items-center justify-center transition-colors cursor-pointer"
                                                                    title="Pindah ke bawah" aria-label="Pindah materi ke bawah">
                                                                    <i class="fas fa-chevron-down text-xs" aria-hidden="true"></i>
                                                                </button>
                                                            </div>
                                                        </li>
                                                    </template>
                                                </ul>

                                                <div class="flex justify-end gap-2.5 mt-6 pt-4 border-t border-slate-100">
                                                    <button type="button" @click="$dispatch('close-modal', 'reorder-contents-{{ $section->id }}')"
                                                        class="min-h-[42px] px-4 py-2 text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors cursor-pointer">
                                                        Batal
                                                    </button>
                                                    <button type="submit"
                                                        class="min-h-[42px] px-5 py-2 text-sm font-semibold text-white bg-[#13416B] hover:bg-[#0F3558] rounded-lg transition-colors cursor-pointer">
                                                        Simpan Urutan
                                                    </button>
                                                </div>
                                            </form>
                                        </x-modal>
                                    @endif

                                    {{-- Modal Hapus Agenda --}}
                                    <x-modal name="delete-section-{{ $section->id }}" title="Konfirmasi Hapus" maxWidth="sm:max-w-md">
                                        <form action="{{ route('admin-pusat.management-course.course-sections.destroy', $section->id) }}" method="POST" class="p-6">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="course_slug" value="{{ $course->slug }}" />
                                            <h3 class="text-base font-bold text-slate-900">Hapus Agenda Ini?</h3>
                                            <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                                                Agenda <strong class="text-slate-900">"{{ $section->name }}"</strong> beserta seluruh materi di dalamnya akan dihapus secara permanen.
                                            </p>
                                            <div class="flex justify-end gap-2.5 mt-6 pt-4 border-t border-slate-100">
                                                <button type="button" x-data @click="$dispatch('close-modal', 'delete-section-{{ $section->id }}')"
                                                    class="min-h-[40px] px-4 py-2 text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 cursor-pointer">
                                                    Batal
                                                </button>
                                                <button type="submit"
                                                    class="min-h-[40px] px-4 py-2 text-sm font-semibold text-white bg-red-600 rounded-lg hover:bg-red-700 cursor-pointer">
                                                    Ya, Hapus
                                                </button>
                                            </div>
                                        </form>
                                    </x-modal>

                                    {{-- Daftar Materi di Dalam Agenda --}}
                                    <div x-show="expanded" x-collapse x-cloak class="border-t border-slate-200 bg-white">
                                        @if ($sectionContents->isNotEmpty())
                                            <ul class="divide-y divide-slate-100">
                                                @foreach ($sectionContents as $content)
                                                    <li class="px-4 sm:px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3.5 hover:bg-slate-50/70 transition-colors">
                                                        <div class="flex items-start sm:items-center gap-3 flex-1 min-w-0">
                                                            <i class="far {{ $content->video ? 'fa-play-circle' : 'fa-file-alt' }} text-[#13416B]/70 text-base mt-0.5 sm:mt-0 shrink-0" aria-hidden="true"></i>
                                                            <p class="text-sm font-medium text-slate-900 leading-snug break-words line-clamp-2"
                                                                title="{{ $content->name }}">
                                                                {{ $content->name }}
                                                            </p>
                                                        </div>

                                                        <div class="flex flex-wrap items-center gap-2 self-end sm:self-center shrink-0">
                                                            <a href="{{ route('admin-pusat.management-course.course-sections-contents.show', $content->id) }}?course_slug={{ $course->slug }}"
                                                                class="min-h-[38px] px-3.5 py-2 text-xs sm:text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-lg hover:border-[#13416B] hover:text-[#13416B] transition-colors inline-flex items-center gap-1.5">
                                                                <i class="far fa-eye text-xs" aria-hidden="true"></i>
                                                                <span>Lihat</span>
                                                            </a>
                                                            <a href="{{ route('admin-pusat.management-course.course-sections-contents.edit', $content->id) }}?course_slug={{ $course->slug }}"
                                                                class="min-h-[38px] px-3.5 py-2 text-xs sm:text-sm font-semibold text-[#13416B] bg-[#EBF3FA] border border-[#C5DBEE] rounded-lg hover:bg-[#dceaf7] transition-colors inline-flex items-center gap-1.5">
                                                                <i class="far fa-pen-to-square text-xs" aria-hidden="true"></i>
                                                                <span>Edit</span>
                                                            </a>
                                                            <button type="button" x-data @click="$dispatch('open-modal', 'delete-content-{{ $content->id }}')"
                                                                class="min-h-[38px] px-3.5 py-2 text-xs sm:text-sm font-semibold text-red-600 bg-white border border-red-200 rounded-lg hover:bg-red-50 transition-colors inline-flex items-center gap-1.5 cursor-pointer">
                                                                <i class="far fa-trash-alt text-xs" aria-hidden="true"></i>
                                                                <span>Hapus</span>
                                                            </button>
                                                        </div>

                                                        {{-- Modal Hapus Materi --}}
                                                        <x-modal name="delete-content-{{ $content->id }}" title="Konfirmasi Hapus" maxWidth="sm:max-w-md">
                                                            <form action="{{ route('admin-pusat.management-course.course-sections-contents.destroy', $content->id) }}" method="POST" class="p-6">
                                                                @csrf
                                                                @method('DELETE')
                                                                <input type="hidden" name="course_slug" value="{{ $course->slug }}" />
                                                                <h3 class="text-base font-bold text-slate-900">Hapus Materi?</h3>
                                                                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                                                                    Yakin ingin menghapus materi <strong class="text-slate-900">"{{ $content->name }}"</strong>?
                                                                </p>
                                                                <div class="flex justify-end gap-2.5 mt-6 pt-4 border-t border-slate-100">
                                                                    <button type="button" x-data @click="$dispatch('close-modal', 'delete-content-{{ $content->id }}')"
                                                                        class="min-h-[40px] px-4 py-2 text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 cursor-pointer">
                                                                        Batal
                                                                    </button>
                                                                    <button type="submit"
                                                                        class="min-h-[40px] px-4 py-2 text-sm font-semibold text-white bg-red-600 rounded-lg hover:bg-red-700 cursor-pointer">
                                                                        Ya, Hapus
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </x-modal>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <div class="px-5 py-7 text-center text-sm text-slate-500">
                                                Belum ada materi pada agenda ini.
                                            </div>
                                        @endif

                                        {{-- Aksi Bawah Agenda: Tambah Materi & Evaluasi --}}
                                        <div class="px-4 sm:px-5 py-3.5 bg-slate-50/70 border-t border-slate-200 flex flex-col sm:flex-row gap-2.5">
                                            <a href="{{ route('admin-pusat.management-course.course-sections-contents.create', ['course_slug' => $course->slug, 'section_id' => $section->id]) }}"
                                                class="flex-1 min-h-[44px] px-4 py-2.5 rounded-lg border border-slate-300 bg-white hover:border-[#13416B] hover:text-[#13416B] text-sm font-semibold text-slate-800 transition-colors inline-flex items-center justify-center gap-2">
                                                <i class="fas fa-plus text-xs" aria-hidden="true"></i>
                                                <span>Tambah Materi</span>
                                            </a>

                                            @if ($existingPostTest)
                                                <a href="{{ route('admin-pusat.management-course.post-tests.edit', data_get($existingPostTest, 'id')) }}?course_slug={{ $course->slug }}"
                                                    class="flex-1 min-h-[44px] px-4 py-2.5 rounded-lg border border-[#13416B]/30 bg-[#EBF3FA] hover:bg-[#dceaf7] text-sm font-semibold text-[#13416B] transition-colors inline-flex items-center justify-center gap-2">
                                                    <i class="far fa-clipboard text-xs" aria-hidden="true"></i>
                                                    <span>Edit Evaluasi ({{ $postTestTypeLabel }})</span>
                                                </a>
                                            @else
                                                <a href="{{ route('admin-pusat.management-course.post-tests.create', ['course_slug' => $course->slug, 'section_id' => $section->id]) }}"
                                                    class="flex-1 min-h-[44px] px-4 py-2.5 rounded-lg border border-slate-300 bg-white hover:border-[#13416B] hover:text-[#13416B] text-sm font-semibold text-slate-800 transition-colors inline-flex items-center justify-center gap-2">
                                                    <i class="far fa-clipboard text-xs" aria-hidden="true"></i>
                                                    <span>Buat Evaluasi</span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        {{-- Empty State Kurikulum --}}
                        <div class="py-12 px-6 text-center rounded-xl border border-slate-200 bg-slate-50/50">
                            <i class="far fa-folder-open text-2xl text-slate-300 mb-3 block" aria-hidden="true"></i>
                            <h3 class="text-base font-semibold text-slate-900 mb-1">Kurikulum masih kosong</h3>
                            <p class="text-sm text-slate-600 max-w-sm mx-auto mb-5">
                                Mulai susun struktur pembelajaran dengan menambahkan agenda pertama.
                            </p>
                            <button type="button" x-data @click="$dispatch('open-modal', 'course_sections-{{ $course->slug }}')"
                                class="inline-flex items-center gap-2 min-h-[44px] px-5 py-2.5 text-sm font-semibold text-white bg-[#13416B] hover:bg-[#0F3558] rounded-lg transition-colors cursor-pointer">
                                <i class="fas fa-plus text-xs" aria-hidden="true"></i>
                                <span>Buat Agenda Pertama</span>
                            </button>
                        </div>
                    @endif
                </section>

                {{-- Evaluasi Akhir Kursus --}}
                @if ($totalSections > 0)
                    @php
                        $existingFinalTest = $course->existing_final_test ?? null;
                        $finalType = data_get($existingFinalTest, 'type', 'multiple_choice');
                        $finalTypeLabel = match($finalType) {
                            'essay' => 'Uraian',
                            'file_upload' => 'Upload Berkas',
                            default => 'Pilihan Ganda',
                        };
                    @endphp
                    <section class="bg-[#0E2C49] rounded-none sm:rounded-xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-tour="evaluasi">
                        <div class="min-w-0">
                            <h2 class="text-lg sm:text-xl font-medium text-white tracking-wide leading-snug"
                                style="font-family: 'Oswald', sans-serif;">
                                Evaluasi Akhir Kursus
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-300 mt-1">
                                @if ($existingFinalTest)
                                    Evaluasi akhir aktif dengan format <strong class="font-semibold text-white">{{ $finalTypeLabel }}</strong>.
                                @else
                                    Belum ada evaluasi akhir. Tambahkan evaluasi untuk mengukur kelulusan peserta.
                                @endif
                            </p>
                        </div>

                        @if ($existingFinalTest)
                            <a href="{{ route('admin-pusat.management-course.post-tests.edit', data_get($existingFinalTest, 'id')) }}?course_slug={{ $course->slug }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 bg-white hover:bg-slate-100 text-[#0E2C49] text-sm font-semibold rounded-lg transition-colors shrink-0">
                                <span>Edit Evaluasi</span>
                                <i class="fas fa-chevron-right text-[11px]" aria-hidden="true"></i>
                            </a>
                        @else
                            <a href="{{ route('admin-pusat.management-course.post-tests.create', ['course_slug' => $course->slug, 'course_id' => $course->id]) }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 bg-white hover:bg-slate-100 text-[#0E2C49] text-sm font-semibold rounded-lg transition-colors shrink-0">
                                <i class="fas fa-plus text-xs" aria-hidden="true"></i>
                                <span>Buat Evaluasi</span>
                            </a>
                        @endif
                    </section>
                @endif
            </div>

            {{-- KOLOM KANAN (1/3): Sidebar Ringkasan, Aksi, & Sertifikat --}}
            <aside class="order-1 lg:order-2 lg:col-span-1 min-w-0 flex flex-col gap-4 sm:gap-6 lg:sticky lg:top-24">

                {{-- Panel 1: Ringkasan & Aksi Kursus --}}
                <div class="bg-white rounded-none sm:rounded-xl border-y border-x-0 sm:border border-slate-200 p-5 sm:p-6 space-y-5">
                    <div>
                        <h2 class="text-base sm:text-lg font-medium text-slate-900 tracking-wide pb-3 mb-3 border-b border-slate-100"
                            style="font-family: 'Oswald', sans-serif;">
                            Ringkasan Kursus
                        </h2>
                        <dl class="divide-y divide-slate-100 text-sm">
                            <div class="py-2.5 flex items-center justify-between gap-2">
                                <dt class="text-slate-500">Peruntukan</dt>
                                <dd class="font-semibold text-slate-900 text-right">{{ $audienceLabel }}</dd>
                            </div>
                            <div class="py-2.5 flex items-center justify-between gap-2">
                                <dt class="text-slate-500">Total Agenda</dt>
                                <dd class="font-semibold text-slate-900 tabular-nums">{{ $totalSections }} agenda</dd>
                            </div>
                            <div class="py-2.5 flex items-center justify-between gap-2">
                                <dt class="text-slate-500">Total Materi</dt>
                                <dd class="font-semibold text-slate-900 tabular-nums">{{ $totalContents }} topik</dd>
                            </div>
                            <div class="py-2.5 flex items-center justify-between gap-2">
                                <dt class="text-slate-500">Dibuat Pada</dt>
                                <dd class="font-semibold text-slate-900 tabular-nums">{{ $createdDate }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="space-y-2.5 pt-1">
                        <button type="button" x-data @click="$dispatch('open-modal', 'edit-course-{{ $course->slug }}')"
                            class="w-full min-h-[44px] px-4 py-2.5 text-sm font-semibold text-white bg-[#13416B] hover:bg-[#0F3558] rounded-lg transition-colors inline-flex items-center justify-center gap-2 cursor-pointer">
                            <i class="far fa-pen-to-square text-xs" aria-hidden="true"></i>
                            <span>Edit Informasi Kursus</span>
                        </button>
                        <a href="{{ route('admin-pusat.management-course.courses.index') }}"
                            class="w-full min-h-[44px] px-4 py-2.5 text-sm font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg transition-colors inline-flex items-center justify-center">
                            Kembali ke Daftar
                        </a>
                    </div>
                </div>

                {{-- Panel 2: Sertifikat Kelulusan --}}
                <div class="bg-white rounded-none sm:rounded-xl border-y border-x-0 sm:border border-slate-200 p-5 sm:p-6">
                    <h2 class="text-base sm:text-lg font-medium text-slate-900 tracking-wide pb-3 mb-3 border-b border-slate-100"
                        style="font-family: 'Oswald', sans-serif;">
                        Sertifikat Kelulusan
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 mb-4 leading-relaxed">
                        Pastikan template dan tanda tangan digital sertifikat sudah diatur sebelum menerbitkan sertifikat peserta.
                    </p>
                    <a href="{{ route('admin-pusat.certificates.index') }}"
                        class="w-full min-h-[44px] px-4 py-2.5 text-sm font-semibold text-slate-800 bg-white border border-slate-300 hover:border-[#13416B] hover:text-[#13416B] rounded-lg transition-colors inline-flex items-center justify-center gap-2">
                        <span>Atur Sertifikat</span>
                        <i class="fas fa-chevron-right text-[11px]" aria-hidden="true"></i>
                    </a>
                </div>

            </aside>
        </div>
    </div>

    {{-- Modal Edit Informasi Master Kursus --}}
    @php
        $currentBgColor = '13416B';
        if (!empty($course->thumbnail) && str_starts_with($course->thumbnail, 'http')) {
            parse_str((string) parse_url($course->thumbnail, PHP_URL_QUERY), $thumbQuery);
            if (!empty($thumbQuery['background'])) {
                $currentBgColor = $thumbQuery['background'];
            }
        }
        $selectedBgColor = old('bg_color', $currentBgColor);
        $initialThumbMode = old('thumb_mode', str_starts_with($course->thumbnail ?? '', 'http') ? 'auto' : 'upload');
    @endphp
    <div @if ($errors->any() && old('from_edit_modal')) x-data x-init="$nextTick(() => $dispatch('open-modal', 'edit-course-{{ $course->slug }}'))" @endif>
        <x-modal name="edit-course-{{ $course->slug }}" title="Edit Informasi Master Kursus" maxWidth="sm:max-w-2xl">
            <x-validation-errors class="mb-4" />

            <form action="{{ route('admin-pusat.management-course.courses.update', $course->slug) }}" method="POST"
                enctype="multipart/form-data" class="space-y-5 pt-2">
                @csrf
                @method('PUT')
                <input type="hidden" name="redirect_to" value="show">
                <input type="hidden" name="from_edit_modal" value="1">

                {{-- Peruntukan Kursus --}}
                <div>
                    <span class="block text-sm font-semibold text-slate-800 mb-2">Peruntukan Kursus <span class="text-red-500">*</span></span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label
                            class="relative flex items-center gap-3 p-3.5 rounded-lg border border-slate-200 cursor-pointer transition-colors bg-white hover:border-[#13416B]/50 has-[:checked]:border-[#13416B] has-[:checked]:bg-[#13416B]/5">
                            <input type="radio" name="audience" value="instansi"
                                class="w-4 h-4 shrink-0 text-[#13416B] focus:ring-[#13416B]"
                                @checked(old('audience', $course->audience ?? 'instansi') === 'instansi')>
                            <span>
                                <span class="block text-sm font-semibold text-slate-900">Instansi / Lembaga</span>
                                <span class="block text-xs text-slate-500">Khusus peserta Instansi / Lembaga</span>
                            </span>
                        </label>
                        <label
                            class="relative flex items-center gap-3 p-3.5 rounded-lg border border-slate-200 cursor-pointer transition-colors bg-white hover:border-[#13416B]/50 has-[:checked]:border-[#13416B] has-[:checked]:bg-[#13416B]/5">
                            <input type="radio" name="audience" value="swasta"
                                class="w-4 h-4 shrink-0 text-[#13416B] focus:ring-[#13416B]"
                                @checked(old('audience', $course->audience ?? '') === 'swasta')>
                            <span>
                                <span class="block text-sm font-semibold text-slate-900">Swasta</span>
                                <span class="block text-xs text-slate-500">Dapat diakses peserta Swasta &amp; Instansi / Lembaga</span>
                            </span>
                        </label>
                    </div>
                </div>

                {{-- Nama Kursus --}}
                <div>
                    <x-form.input name="name" label="Nama Kursus" :value="old('name', $course->name)"
                        placeholder="Contoh: Perencanaan Tenaga Kerja" required />
                </div>

                {{-- Thumbnail --}}
                <div class="space-y-3" x-data="{ mode: '{{ $initialThumbMode }}' }">
                    <label class="block text-sm font-semibold text-slate-800">Thumbnail Kursus</label>

                    <div class="flex flex-wrap items-center gap-4">
                        <label class="flex items-center gap-2 cursor-pointer text-xs sm:text-sm font-medium text-slate-700">
                            <input type="radio" name="thumb_mode" value="auto" x-model="mode"
                                class="text-[#13416B] focus:ring-[#13416B]">
                            <span>Otomatis (Inisial &amp; Warna)</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer text-xs sm:text-sm font-medium text-slate-700">
                            <input type="radio" name="thumb_mode" value="upload" x-model="mode"
                                class="text-[#13416B] focus:ring-[#13416B]">
                            <span>Upload Gambar Baru</span>
                        </label>
                    </div>

                    <div x-show="mode === 'auto'" class="pt-1 space-y-2.5">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                            @foreach ([
                                '13416B' => 'Navy',
                                '547996' => 'Slate Blue',
                                '8BB1CC' => 'Light Blue',
                                '79A736' => 'Muted Green',
                            ] as $hex => $label)
                                <label
                                    class="relative flex items-center justify-between p-2.5 rounded-lg border border-slate-200 cursor-pointer transition-colors bg-white hover:border-slate-300 has-[:checked]:border-[#13416B] has-[:checked]:bg-[#13416B]/5">
                                    <div class="flex items-center gap-2">
                                        <span class="w-4 h-4 rounded-xs shrink-0" style="background-color: #{{ $hex }}"></span>
                                        <span class="text-xs font-semibold text-slate-700">{{ $label }}</span>
                                    </div>
                                    <input type="radio" name="bg_color" value="{{ $hex }}"
                                        class="text-[#13416B] focus:ring-[#13416B] w-3.5 h-3.5"
                                        @checked($selectedBgColor === $hex)>
                                </label>
                            @endforeach
                        </div>
                        <p class="text-xs text-slate-500">Thumbnail otomatis dibuat dari inisial nama kursus dan warna yang dipilih.</p>
                    </div>

                    <div x-show="mode === 'upload'" class="pt-1">
                        <x-form.input type="file" name="thumbnail" accept="image/*"
                            class="file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#13416B] file:text-white hover:file:bg-[#0F3558]" />
                        <p class="text-xs text-slate-500 mt-1.5">Biarkan kosong jika tidak ingin mengubah gambar thumbnail saat ini (JPG/PNG maks. 2MB).</p>
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <x-form.textarea name="description" label="Deskripsi Kursus" rows="4"
                        :value="old('description', $course->description)"
                        helper="Deskripsi ini akan ditampilkan pada halaman katalog dan header detail kursus peserta."
                        placeholder="Tuliskan deskripsi lengkap mengenai kursus ini..." />
                </div>

                {{-- Footer Tombol --}}
                <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-slate-100">
                    <button type="button" @click="$dispatch('close-modal', 'edit-course-{{ $course->slug }}')"
                        class="min-h-[42px] px-4 py-2 text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="min-h-[42px] px-5 py-2 text-sm font-semibold text-white bg-[#13416B] rounded-lg hover:bg-[#0F3558] transition-colors cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </x-modal>
    </div>

    @include('lms::admin-pusat.course.partials.guide-tour-detail')
</x-dashboard::layouts.dashboard>
