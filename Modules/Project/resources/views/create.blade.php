@php
    $isRegionalAdmin = str_contains($routePrefix, 'admin-kab-kota') || str_contains($routePrefix, 'admin-province');
    $projectScope = request('type', $isRegionalAdmin ? 'daerah' : 'pusat');
    $breadcrumbLabel = $projectScope === 'daerah' ? 'Proyek Daerah' : 'Proyek Pusat';
    $pageTitle = $projectScope === 'daerah' ? 'Tambah Proyek Daerah' : 'Tambah Proyek Pusat';
    $pageSubtitle = $isRegionalAdmin
        ? 'Lengkapi informasi usulan proyek dan unggah dokumen SK untuk diajukan ke Admin Pusat.'
        : 'Lengkapi data proyek nasional, tentukan prasyarat kursus jika diperlukan, lalu pilih Ketua dan Anggota Tim.';
    $placeholderPrefix = $projectScope === 'daerah' ? 'RTKD' : 'RTKN';
    $backUrl = route($routePrefix . 'index', str_contains($routePrefix, 'admin-pusat') ? ['type' => $projectScope] : []);
    $submitLabel = $isRegionalAdmin ? 'Ajukan Usulan Proyek' : 'Simpan & Aktifkan Proyek';
@endphp

<x-dashboard::layouts.dashboard :title="'SIRENATA : ' . $pageTitle">
    @push('styles')
        @include('project::partials.create-styles')
    @endpush

    <div class="px-4 py-6 sm:px-8 sm:py-8 lg:px-10 max-w-full mx-auto space-y-6"
        x-data="projectCreateForm({{ json_encode($users ?? []) }})"
        x-init="watchPrerequisites()">

        <x-breadcrumb :show-home="false" :items="[
            ['label' => $breadcrumbLabel, 'url' => $backUrl],
            ['label' => $pageTitle],
        ]" />

        {{-- Header Halaman --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-[#13416B] tracking-tight">{{ $pageTitle }}</h1>
                <p class="text-sm text-slate-600 mt-1 max-w-2xl">{{ $pageSubtitle }}</p>
            </div>
            <a href="{{ $backUrl }}"
                class="inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/30 transition-colors shrink-0 self-start sm:self-auto">
                <i class="fas fa-chevron-left text-xs" aria-hidden="true"></i>
                <span>Kembali</span>
            </a>
        </div>

        <x-validation-errors />

        {{-- Form Utama --}}
        <form action="{{ route($routePrefix . 'store') }}" method="POST" enctype="multipart/form-data"
            class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-200 overflow-hidden">
            @csrf

            {{-- Bagian 1: Informasi Dasar Proyek --}}
            <section class="p-6 sm:p-7 space-y-5">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Informasi Dasar Proyek</h2>
                    <p class="text-xs text-slate-600 mt-0.5">
                        Nama proyek, rentang waktu pelaksanaan, serta dokumen Surat Keputusan (SK).
                    </p>
                </div>

                <x-form.input name="proyekName" label="Nama Proyek" required value="{{ old('proyekName') }}"
                    placeholder="Contoh: {{ $placeholderPrefix }} Sektor Industri Manufaktur 2026" />

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    <x-form.input type="date" id="startDate" name="startDate" label="Tanggal Mulai" required
                        value="{{ old('startDate') }}" onchange="calculateDuration()" />
                    <x-form.input type="date" id="endDate" name="endDate" label="Tanggal Selesai" required
                        value="{{ old('endDate') }}" onchange="calculateDuration()" />
                </div>

                <input type="hidden" id="duration" name="duration" value="{{ old('duration') }}">
                <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-lg bg-slate-50 border border-slate-200">
                    <div class="flex items-center gap-2.5 text-sm text-slate-700">
                        <i class="fas fa-clock text-[#13416B] text-sm" aria-hidden="true"></i>
                        <span class="font-medium">Estimasi Durasi Pelaksanaan</span>
                    </div>
                    <span id="durationText" class="text-sm font-bold text-[#13416B] tabular-nums">0 Hari</span>
                </div>

                {{-- Unggah Dokumen SK --}}
                <div>
                    <label for="skDocumentInput" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Dokumen Surat Keputusan (SK)
                        @if ($isRegionalAdmin)
                            <span class="text-rose-600">*</span>
                        @else
                            <span class="text-xs font-normal text-slate-500">(Opsional)</span>
                        @endif
                    </label>
                    <input id="skDocumentInput" type="file" name="sk_document" accept=".pdf"
                        @if ($isRegionalAdmin) required @endif
                        class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-[#13416B] hover:file:bg-slate-200/80 border border-slate-300 rounded-lg p-1.5 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF] transition-colors cursor-pointer">
                    <p class="text-xs text-slate-500 mt-1.5">Format PDF, ukuran maksimal 5 MB.</p>
                </div>
            </section>

            {{-- Bagian 2: Pengaturan Tim Proyek (Khusus Admin Pusat) --}}
            @if (!$isRegionalAdmin)
                <section class="p-6 sm:p-7 space-y-6">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Pengaturan Tim Proyek</h2>
                        <p class="text-xs text-slate-600 mt-0.5">
                            Saring kandidat berdasarkan prasyarat kursus LMS, lalu tetapkan Ketua dan Anggota Tim.
                        </p>
                    </div>

                    {{-- Filter Prasyarat Kursus --}}
                    <div class="bg-slate-50/70 border border-slate-200 rounded-xl p-4 sm:p-5 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-sm font-semibold text-slate-900">
                                Filter Prasyarat Kursus LMS <span class="text-xs font-normal text-slate-500">(Opsional)</span>
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-white border border-slate-200 text-[#13416B] tabular-nums"
                                x-text="selectedCourses.length + ' kursus dipilih'"></span>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Hanya pengguna yang menyelesaikan <strong class="font-semibold text-slate-800">100% progres</strong> pada seluruh kursus terpilih yang akan tampil pada pilihan Ketua dan Anggota Tim.
                        </p>

                        <div class="relative" x-show="allCourses.length > 5">
                            <label for="courseFilterSearch" class="sr-only">Cari prasyarat kursus</label>
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none" aria-hidden="true"></i>
                            <input id="courseFilterSearch" type="search" x-model.debounce.300ms="searchCourse"
                                placeholder="Cari nama kursus..."
                                class="w-full pl-8 pr-3 py-2 text-sm bg-white rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF]">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 max-h-52 overflow-y-auto p-2.5 bg-white rounded-lg border border-slate-200">
                            <template x-for="course in filteredCourses" :key="course.id">
                                <label class="flex items-start gap-2.5 p-2 rounded-lg hover:bg-slate-50 cursor-pointer border border-transparent hover:border-slate-200 transition-colors text-[13px] font-medium text-slate-800">
                                    <input type="checkbox" name="prerequisite_course_ids[]"
                                        :value="String(course.id)" x-model="selectedCourses"
                                        class="mt-0.5 shrink-0 rounded border-slate-300 text-[#0B5CFF] focus:ring-[#0B5CFF]/30 w-4 h-4 cursor-pointer">
                                    <span class="line-clamp-2 leading-snug" :title="course.name" x-text="course.name"></span>
                                </label>
                            </template>
                            <div x-show="filteredCourses.length === 0"
                                class="col-span-full text-xs text-slate-500 text-center py-3">
                                Kursus tidak ditemukan.
                            </div>
                        </div>
                    </div>

                    {{-- Pemilihan Ketua & Anggota Tim --}}
                    <div class="space-y-5">
                        {{-- Ketua Tim --}}
                        <div>
                            <label for="teamLeader" class="block text-sm font-medium text-slate-700 mb-1.5">
                                Ketua Tim <span class="text-rose-600">*</span>
                            </label>
                            <select id="teamLeader" name="teamLeader" required
                                class="w-full rounded-lg border border-slate-300 text-sm p-2.5 focus:outline-none focus:border-[#0B5CFF] focus:ring-2 focus:ring-[#0B5CFF]/25">
                                <option value="">Pilih Ketua Tim</option>
                                <template x-for="user in filteredUsers" :key="user.id">
                                    <option :value="user.id"
                                        :data-name="user.name"
                                        :data-instansi="user.instansi || ''"
                                        :data-unit-kerja="user.unit_kerja || ''"
                                        :data-email="user.email || ''"
                                        x-text="formatUserOption(user)"></option>
                                </template>
                            </select>
                            <p x-show="filteredUsers.length === 0" class="text-xs font-medium text-amber-700 mt-1.5">
                                <i class="fas fa-exclamation-triangle mr-1" aria-hidden="true"></i>
                                Tidak ada pengguna yang memenuhi seluruh prasyarat kursus yang dipilih.
                            </p>
                        </div>

                        {{-- Anggota Tim (Multi-Select) --}}
                        <div class="relative" @click.outside="isMemberDropdownOpen = false" @keydown.escape.window="isMemberDropdownOpen = false">
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <label class="block text-sm font-medium text-slate-700">
                                    Anggota Tim <span class="text-xs font-normal text-slate-500">(Opsional)</span>
                                </label>
                                <span class="text-xs font-semibold text-slate-600 tabular-nums"
                                    x-text="selectedMembers.length + ' anggota terpilih'"></span>
                            </div>

                            {{-- Chip Anggota Terpilih --}}
                            <div class="flex flex-wrap gap-2 mb-2.5" x-show="selectedMembers.length > 0">
                                <template x-for="user in selectedMemberObjects" :key="user.id">
                                    <span :title="formatUserOption(user)"
                                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-[13px] bg-blue-50/70 text-[#13416B] border border-blue-200 max-w-full">
                                        <span class="font-semibold truncate" x-text="user.name"></span>
                                        <template x-if="user.instansi">
                                            <span class="text-xs text-slate-600 border-l border-blue-200 pl-2 truncate max-w-[180px]" x-text="user.instansi"></span>
                                        </template>
                                        <button type="button" @click="removeMember(user.id)"
                                            :aria-label="'Hapus ' + user.name"
                                            class="w-5 h-5 inline-flex items-center justify-center rounded text-slate-500 hover:bg-blue-100 hover:text-slate-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/30 transition-colors cursor-pointer shrink-0">
                                            <i class="fas fa-times text-[11px]" aria-hidden="true"></i>
                                        </button>
                                    </span>
                                </template>
                            </div>

                            {{-- Trigger Dropdown Anggota --}}
                            <button type="button" @click="isMemberDropdownOpen = !isMemberDropdownOpen"
                                :aria-expanded="isMemberDropdownOpen ? 'true' : 'false'"
                                class="w-full flex items-center justify-between bg-white border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm text-slate-700 hover:border-slate-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/25 focus-visible:border-[#0B5CFF] transition-colors cursor-pointer">
                                <span x-text="selectedMembers.length > 0 ? selectedMembers.length + ' anggota terpilih' : 'Pilih anggota tim'"
                                    :class="selectedMembers.length > 0 ? 'text-slate-900 font-medium' : 'text-slate-500'"></span>
                                <i class="fas fa-chevron-down text-xs text-slate-400 transition-transform duration-150"
                                    :class="{ 'rotate-180': isMemberDropdownOpen }" aria-hidden="true"></i>
                            </button>

                            {{-- Menu Dropdown Anggota --}}
                            <div x-show="isMemberDropdownOpen" x-cloak
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="absolute z-20 left-0 right-0 mt-1.5 bg-white border border-slate-200 rounded-xl shadow-lg p-3 space-y-2.5">

                                <div class="relative">
                                    <label for="memberSearchInput" class="sr-only">Cari anggota tim</label>
                                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none" aria-hidden="true"></i>
                                    <input id="memberSearchInput" type="search" x-model.debounce.300ms="searchMember"
                                        placeholder="Cari nama, instansi, unit kerja, atau email..."
                                        class="w-full pl-8 pr-3 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF]">
                                </div>

                                <div class="max-h-72 overflow-y-auto space-y-1 pr-0.5">
                                    <template x-for="user in filteredMembersList" :key="user.id">
                                        <label
                                            :class="selectedMembers.includes(String(user.id))
                                                ? 'bg-blue-50/70 border-blue-200'
                                                : 'border-transparent hover:bg-slate-50 hover:border-slate-200'"
                                            class="flex items-start gap-3 p-2.5 rounded-lg border cursor-pointer transition-colors">
                                            <input type="checkbox" name="teamMembers[]" :value="String(user.id)"
                                                x-model="selectedMembers"
                                                class="mt-1.5 shrink-0 rounded border-slate-300 text-[#0B5CFF] focus:ring-[#0B5CFF]/30 w-4 h-4 cursor-pointer">
                                            <div
                                                :class="selectedMembers.includes(String(user.id))
                                                    ? 'bg-[#13416B] text-white'
                                                    : 'bg-slate-100 text-[#13416B] border border-slate-200'"
                                                class="w-8 h-8 rounded-full text-xs font-bold flex items-center justify-center shrink-0 mt-0.5 transition-colors"
                                                x-text="getInitials(user.name)"></div>
                                            <div class="min-w-0 flex-1">
                                                <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-0.5">
                                                    <span class="text-sm font-semibold text-slate-900 truncate" x-text="user.name"></span>
                                                    <span x-show="user.email" class="text-xs text-slate-500 truncate" x-text="user.email"></span>
                                                </div>
                                                <div x-show="user.instansi || user.unit_kerja"
                                                    class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-600">
                                                    <span x-show="user.instansi" class="inline-flex items-center gap-1.5 min-w-0">
                                                        <i class="fas fa-building text-[10px] text-slate-400 shrink-0" aria-hidden="true"></i>
                                                        <span class="truncate" x-text="user.instansi"></span>
                                                    </span>
                                                    <span x-show="user.instansi && user.unit_kerja" class="text-slate-300" aria-hidden="true">|</span>
                                                    <span x-show="user.unit_kerja" class="inline-flex items-center gap-1.5 min-w-0">
                                                        <i class="fas fa-sitemap text-[10px] text-slate-400 shrink-0" aria-hidden="true"></i>
                                                        <span class="truncate" x-text="user.unit_kerja"></span>
                                                    </span>
                                                </div>
                                            </div>
                                        </label>
                                    </template>
                                    <div x-show="filteredMembersList.length === 0"
                                        class="text-sm text-slate-500 text-center py-4">
                                        Tidak ada kandidat anggota yang cocok.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif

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

    @push('scripts')
        @include('project::partials.create-scripts')
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('projectCreateForm', (allUsers) => ({
                    selectedCourses: [],
                    selectedMembers: [],
                    searchCourse: '',
                    searchMember: '',
                    isMemberDropdownOpen: false,
                    allUsers: allUsers,
                    allCourses: @json($courses ?? []),

                    get filteredCourses() {
                        if (!this.searchCourse.trim()) return this.allCourses;
                        return this.allCourses.filter(c =>
                            c.name.toLowerCase().includes(this.searchCourse.toLowerCase())
                        );
                    },

                    get filteredUsers() {
                        if (this.selectedCourses.length === 0) {
                            return this.allUsers;
                        }

                        return this.allUsers.filter(user => {
                            const userCourses = (user.completed_courses || []).map(id => String(id));
                            return this.selectedCourses.every(courseId =>
                                userCourses.includes(String(courseId))
                            );
                        });
                    },

                    getInitials(name) {
                        const parts = String(name || '').trim().split(/\s+/).filter(Boolean);
                        if (parts.length === 0) return '?';
                        if (parts.length === 1) return parts[0].substring(0, 2).toUpperCase();
                        return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
                    },

                    formatUserMeta(user) {
                        return [user.instansi, user.unit_kerja, user.email].filter(Boolean).join(' | ');
                    },

                    formatUserOption(user) {
                        const meta = this.formatUserMeta(user);
                        return meta ? `${user.name} | ${meta}` : user.name;
                    },

                    get filteredMembersList() {
                        const q = this.searchMember.trim().toLowerCase();
                        if (!q) return this.filteredUsers;
                        return this.filteredUsers.filter(u =>
                            [u.name, u.instansi, u.unit_kerja, u.email]
                                .filter(Boolean)
                                .some(val => String(val).toLowerCase().includes(q))
                        );
                    },

                    get selectedMemberObjects() {
                        return this.allUsers.filter(u => this.selectedMembers.includes(String(u.id)));
                    },

                    removeMember(userId) {
                        this.selectedMembers = this.selectedMembers.filter(id => String(id) !== String(userId));
                    },

                    watchPrerequisites() {
                        this.$watch('selectedCourses', () => {
                            const validIds = new Set(this.filteredUsers.map(u => String(u.id)));
                            this.selectedMembers = this.selectedMembers.filter(id => validIds.has(String(id)));

                            const teamLeaderSelect = document.getElementById('teamLeader');
                            if (teamLeaderSelect && !validIds.has(String(teamLeaderSelect.value))) {
                                teamLeaderSelect.value = '';
                                if (window.jQuery) {
                                    window.jQuery(teamLeaderSelect).trigger('change.select2');
                                }
                            }
                        });
                    }
                }));
            });

            function calculateDuration() {
                const start = document.getElementById('startDate').value;
                const end = document.getElementById('endDate').value;
                const durationInput = document.getElementById('duration');
                const durationText = document.getElementById('durationText');

                if (start && end) {
                    const startDate = new Date(start);
                    const endDate = new Date(end);
                    const diffTime = endDate - startDate;

                    let days = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    days = days < 0 ? 0 : days;

                    durationInput.value = days;
                    durationText.innerText = days + ' Hari';
                } else {
                    durationInput.value = '';
                    durationText.innerText = '0 Hari';
                }
            }
            document.addEventListener('DOMContentLoaded', calculateDuration);
        </script>
    @endpush
</x-dashboard::layouts.dashboard>
