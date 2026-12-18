@php
    $isDaerah = in_array($project->type, ['Provinsi', 'Kab/Kota', 'Kabupaten/Kota', 'provinsi', 'kab_kota']);
    $isAdminPusat = str_contains($routePrefix, 'admin-pusat');
    $projectScope = request('type', $isDaerah ? 'daerah' : 'pusat');
    $breadcrumbLabel = $projectScope === 'daerah' ? 'Proyek Daerah' : 'Proyek Pusat';
    $creatorScope = $project->creator?->scopeArea;

    $backUrl = route($routePrefix . 'index', array_filter([
        'type' => $isAdminPusat ? $projectScope : null,
        'province' => ($isAdminPusat && $isDaerah && $creatorScope?->province_code) ? $creatorScope->province_code : null,
    ], fn ($v) => $v !== null));

    $breadcrumbItems = [
        ['label' => $breadcrumbLabel, 'url' => route($routePrefix . 'index', $isAdminPusat ? ['type' => $projectScope] : [])],
    ];
    if ($isAdminPusat && $isDaerah && $creatorScope?->province) {
        $breadcrumbItems[] = [
            'label' => $creatorScope->province->name,
            'url' => route($routePrefix . 'index', ['type' => 'daerah', 'province' => $creatorScope->province_code]),
        ];
    }
    $breadcrumbItems[] = ['label' => 'Detail Proyek'];

    $status = $project->status ?? 'Draft';
    $isPreExecution = in_array($status, ['Draft', 'Menunggu Tim', 'Kedaluwarsa']);
    $statusMeta = match ($status) {
        'Menunggu Tim' => ['label' => 'Menunggu Tim', 'badge' => 'bg-sky-600 text-white border-sky-600'],
        'On Progress' => ['label' => 'On Progress', 'badge' => 'bg-blue-600 text-white border-blue-600'],
        'Completed' => ['label' => 'Selesai', 'badge' => 'bg-emerald-600 text-white border-emerald-600'],
        'Kedaluwarsa' => ['label' => 'Kedaluwarsa', 'badge' => 'bg-rose-600 text-white border-rose-600'],
        default => ['label' => 'Menunggu Persetujuan', 'badge' => 'bg-amber-500 text-white border-amber-500'],
    };

    $projectMembers = $project->relationLoaded('members') && $project->members->isNotEmpty()
        ? $project->members
        : $project->members()->with('profile')->get();

    if ($projectMembers->isEmpty() && ! empty($project->team_members)) {
        $teamMembersArr = is_array($project->team_members)
            ? $project->team_members
            : (json_decode($project->team_members ?? '[]', true) ?? []);
        $projectMembers = \App\Models\User::with('profile')->whereIn('id', $teamMembersArr)->get();
    }

    $durationDays = ($project->start_date && $project->end_date)
        ? \Carbon\Carbon::parse($project->start_date)->diffInDays(\Carbon\Carbon::parse($project->end_date))
        : ($project->duration ?? 0);

    $prerequisiteIds = $project->prerequisiteCourseIds();
    $courseModelClass = match (true) {
        class_exists('Modules\LMS\Models\Course') => 'Modules\LMS\Models\Course',
        class_exists('Modules\Course\Models\Course') => 'Modules\Course\Models\Course',
        class_exists('Modules\Lms\Models\Course') => 'Modules\Lms\Models\Course',
        class_exists('App\Models\Course') => 'App\Models\Course',
        default => null,
    };
    $prerequisiteCourses = ($courseModelClass && !empty($prerequisiteIds))
        ? $courseModelClass::whereIn('id', $prerequisiteIds)->get()
        : collect();

    $progressValue = min(100, max(0, (int) ($project->progress ?? 0)));

    $initialsOf = static function (?string $name): string {
        $clean = trim((string) $name);
        if ($clean === '') {
            return '?';
        }
        $parts = preg_split('/\s+/', $clean);
        if (count($parts) >= 2) {
            return mb_strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1));
        }
        return mb_strtoupper(mb_substr($clean, 0, 2));
    };
@endphp

<x-dashboard::layouts.dashboard :title="'SIRENATA : Detail Proyek'">
    <div class="px-4 py-6 sm:px-8 sm:py-8 lg:px-10 max-w-full mx-auto space-y-6">
        <x-breadcrumb :show-home="false" :items="$breadcrumbItems" />

        {{-- Header Proyek & Strip Ringkasan --}}
        <section class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="p-6 sm:p-7 flex flex-col lg:flex-row lg:items-start justify-between gap-4">
                <div class="min-w-0 space-y-2.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[13px] font-semibold border whitespace-nowrap {{ $statusMeta['badge'] }}">
                            {{ $statusMeta['label'] }}
                        </span>

                        @if ($status === 'Menunggu Tim')
                            <span class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-amber-800 bg-amber-50 px-2.5 py-1 rounded-md border border-amber-200 tabular-nums">
                                <i class="fas fa-clock text-xs" aria-hidden="true"></i>
                                Batas penentuan tim: sisa {{ $project->sisa_hari_penentuan_tim }} hari
                            </span>
                        @elseif ($status === 'Kedaluwarsa')
                            <span class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-rose-800 bg-rose-50 px-2.5 py-1 rounded-md border border-rose-200">
                                <i class="fas fa-exclamation-circle text-xs" aria-hidden="true"></i>
                                Batas penentuan tim kedaluwarsa
                            </span>
                        @endif
                    </div>

                    <h1 class="text-xl sm:text-2xl font-bold text-[#13416B] tracking-tight leading-snug">
                        {{ $project->name }}
                    </h1>

                    <p class="text-sm text-slate-600 flex flex-wrap items-center gap-x-2.5 gap-y-1">
                        <span>Dibuat oleh <strong class="font-semibold text-slate-800">{{ $project->creator->name ?? 'Sistem' }}</strong></span>
                        @if ($project->created_at)
                            <span class="text-slate-300" aria-hidden="true">|</span>
                            <span class="tabular-nums">{{ $project->created_at->format('d M Y') }}</span>
                        @endif
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <a href="{{ $backUrl }}"
                        class="inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/30 transition-colors cursor-pointer">
                        <i class="fas fa-chevron-left text-xs" aria-hidden="true"></i>
                        <span>Kembali</span>
                    </a>

                    @if ($isAdminPusat)
                        @can('project-edit')
                            @if ($isDaerah)
                                <a href="{{ route($routePrefix . 'prerequisite', $project->id) }}"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#0B5CFF] text-white text-sm font-semibold hover:bg-[#094EE0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 focus-visible:ring-offset-2 transition-colors cursor-pointer">
                                    <i class="fas fa-clipboard-check text-xs" aria-hidden="true"></i>
                                    <span>{{ $status === 'Draft' ? 'Tinjau & Setujui' : ($status === 'Kedaluwarsa' ? 'Buka Kembali Proyek' : 'Atur Prasyarat & Status') }}</span>
                                </a>
                            @else
                                <a href="{{ route($routePrefix . 'edit', $project->id) }}"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#0B5CFF] text-white text-sm font-semibold hover:bg-[#094EE0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 focus-visible:ring-offset-2 transition-colors cursor-pointer">
                                    <i class="fas fa-pen text-xs" aria-hidden="true"></i>
                                    <span>Ubah Proyek</span>
                                </a>
                            @endif
                        @endcan
                    @else
                        @can('project-edit')
                            @if ($status !== 'Kedaluwarsa')
                                <a href="{{ route($routePrefix . 'edit', $project->id) }}"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#0B5CFF] text-white text-sm font-semibold hover:bg-[#094EE0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 focus-visible:ring-offset-2 transition-colors cursor-pointer">
                                    <i class="fas fa-pen text-xs" aria-hidden="true"></i>
                                    <span>Ubah Proyek</span>
                                </a>
                            @endif
                        @endcan
                    @endif
                </div>
            </div>

            {{-- Strip Ringkasan Jadwal & Progres --}}
            <dl class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 border-t border-slate-200 bg-slate-50/50">
                <div class="p-4 sm:px-6 sm:py-4">
                    <dt class="text-xs font-medium text-slate-500">Progres</dt>
                    <dd class="mt-1.5">
                        @if ($isPreExecution)
                            @if ($status === 'Menunggu Tim')
                                <span class="text-sm font-semibold text-amber-700 tabular-nums">
                                    Sisa {{ $project->sisa_hari_penentuan_tim }} hari penentuan tim
                                </span>
                            @elseif ($status === 'Kedaluwarsa')
                                <span class="text-sm font-semibold text-rose-700">
                                    Batas tim berakhir
                                </span>
                            @else
                                <span class="text-sm font-semibold text-slate-700">
                                    Menunggu persetujuan
                                </span>
                            @endif
                        @else
                            <div class="flex items-center gap-3">
                                <span class="text-lg font-bold text-slate-900 tabular-nums">{{ $progressValue }}%</span>
                                <div class="flex-1 bg-slate-200 rounded-full h-1.5 overflow-hidden"
                                    role="progressbar" aria-valuenow="{{ $progressValue }}" aria-valuemin="0" aria-valuemax="100">
                                    <div class="h-1.5 rounded-full {{ $progressValue >= 100 ? 'bg-emerald-600' : 'bg-[#0B5CFF]' }}"
                                        style="width: {{ $progressValue }}%"></div>
                                </div>
                            </div>
                        @endif
                    </dd>
                </div>

                <div class="p-4 sm:px-6 sm:py-4">
                    <dt class="text-xs font-medium text-slate-500">Durasi Pelaksanaan</dt>
                    <dd class="mt-1.5 text-lg font-bold text-slate-900 tabular-nums">{{ $durationDays }} Hari</dd>
                </div>

                <div class="p-4 sm:px-6 sm:py-4">
                    <dt class="text-xs font-medium text-slate-500">Tanggal Mulai</dt>
                    <dd class="mt-1.5 text-sm font-semibold text-slate-900 tabular-nums">
                        {{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('d M Y') : '-' }}
                    </dd>
                </div>

                <div class="p-4 sm:px-6 sm:py-4">
                    <dt class="text-xs font-medium text-slate-500">Tanggal Selesai</dt>
                    <dd class="mt-1.5 text-sm font-semibold text-slate-900 tabular-nums">
                        {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('d M Y') : '-' }}
                    </dd>
                </div>
            </dl>
        </section>

        {{-- Konten Utama: 2 Kolom Asimetris --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Kiri: Informasi Wilayah, SK, & Prasyarat --}}
            <aside class="lg:col-span-4 bg-white rounded-xl border border-slate-200 divide-y divide-slate-200 overflow-hidden">
                <div class="px-6 py-4 bg-slate-50/70">
                    <h2 class="text-sm font-semibold text-slate-900">Informasi Wilayah &amp; Aturan</h2>
                </div>

                <div class="p-6 space-y-5">
                    <div>
                        <span class="block text-xs font-medium text-slate-500 mb-1.5">Asal Wilayah</span>
                        @if ($creatorScope?->regency)
                            <p class="text-sm font-semibold text-slate-900 leading-snug">
                                {{ $creatorScope->regency->name }}
                            </p>
                            @if ($creatorScope->province?->name)
                                <p class="text-[13px] text-slate-500 mt-0.5">
                                    {{ $creatorScope->province->name }}
                                </p>
                            @endif
                        @elseif ($creatorScope?->province)
                            <p class="text-sm font-semibold text-slate-900">
                                {{ $creatorScope->province->name }}
                            </p>
                        @else
                            <p class="text-sm font-semibold text-slate-900">Pusat</p>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <span class="block text-xs font-medium text-slate-500 mb-2">Dokumen Surat Keputusan (SK)</span>
                        @if ($project->sk_document)
                            <a href="{{ asset('storage/' . $project->sk_document) }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-800 text-[13px] font-semibold hover:bg-slate-50 hover:border-slate-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/30 transition-colors">
                                <i class="fas fa-file-pdf text-rose-600 text-sm" aria-hidden="true"></i>
                                <span>Buka Dokumen SK</span>
                                <i class="fas fa-arrow-up-right-from-square text-[10px] text-slate-400" aria-hidden="true"></i>
                            </a>
                        @else
                            <p class="text-[13px] font-medium text-rose-700 bg-rose-50 border border-rose-200 rounded-lg px-3 py-2 inline-block">
                                Belum ada dokumen SK yang diunggah
                            </p>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <div class="flex items-center justify-between gap-2 mb-2.5">
                            <span class="text-xs font-medium text-slate-500">Prasyarat Kursus LMS</span>
                            @if ($project->is_prerequisite_active && $prerequisiteCourses->count() > 0)
                                <span class="text-xs font-semibold text-[#13416B] tabular-nums">
                                    {{ $prerequisiteCourses->count() }} kursus
                                </span>
                            @endif
                        </div>

                        @if ($project->is_prerequisite_active)
                            @if ($prerequisiteCourses->count() > 0)
                                <ul class="space-y-2 max-h-56 overflow-y-auto pr-1">
                                    @foreach ($prerequisiteCourses as $course)
                                        <li class="flex items-start gap-2.5 text-[13px] text-slate-700 bg-slate-50 border border-slate-200/80 rounded-lg px-3 py-2">
                                            <i class="fas fa-graduation-cap text-[#13416B] mt-0.5 text-xs shrink-0" aria-hidden="true"></i>
                                            <span class="leading-snug font-medium">{{ $course->name ?? $course->title ?? 'Kursus #' . $course->id }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-[13px] text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 font-medium">
                                    Prasyarat aktif, namun belum ada kursus yang dipilih.
                                </p>
                            @endif
                        @else
                            <p class="text-[13px] text-slate-600 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2">
                                Tidak ada prasyarat kursus untuk proyek ini.
                            </p>
                        @endif
                    </div>
                </div>
            </aside>

            {{-- Kanan: Tim Kerja Proyek --}}
            <section class="lg:col-span-8 bg-white rounded-xl border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-200 flex items-center justify-between gap-3">
                    <h2 class="text-sm font-semibold text-slate-900">Tim Kerja Proyek</h2>
                    <span class="text-xs font-semibold text-slate-600 tabular-nums">
                        {{ ($project->leader ? 1 : 0) + $projectMembers->count() }} personel
                    </span>
                </div>

                <div class="p-6 space-y-6">
                    {{-- Ketua Tim --}}
                    <div>
                        <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Ketua Tim</h3>
                        @if ($project->leader)
                            <div class="flex items-start gap-3.5 p-4 rounded-xl border border-slate-200 bg-slate-50/60">
                                <div class="w-10 h-10 rounded-full bg-[#13416B] text-white text-xs font-bold flex items-center justify-center shrink-0">
                                    {{ $initialsOf($project->leader->name) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-[15px] font-bold text-slate-900">{{ $project->leader->name }}</span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-blue-50 text-[#13416B] border border-blue-200">
                                            Ketua Tim
                                        </span>
                                    </div>
                                    <div class="mt-2 space-y-1.5 text-[13px] text-slate-600">
                                        <p class="flex items-start gap-2 min-w-0">
                                            <i class="fas fa-envelope text-slate-400 w-4 text-center shrink-0 mt-1" aria-hidden="true"></i>
                                            <span class="break-all leading-snug">{{ $project->leader->email ?? '-' }}</span>
                                        </p>
                                        @if ($project->leader->profile?->instansi)
                                            <p class="flex items-start gap-2 min-w-0">
                                                <i class="fas fa-building text-slate-400 w-4 text-center shrink-0 mt-1" aria-hidden="true"></i>
                                                <span class="line-clamp-2 leading-snug" title="{{ $project->leader->profile->instansi }}">{{ $project->leader->profile->instansi }}</span>
                                            </p>
                                        @endif
                                        @if ($project->leader->profile?->unit_kerja)
                                            <p class="flex items-start gap-2 min-w-0">
                                                <i class="fas fa-sitemap text-slate-400 w-4 text-center shrink-0 mt-1" aria-hidden="true"></i>
                                                <span class="line-clamp-2 leading-snug" title="{{ $project->leader->profile->unit_kerja }}">{{ $project->leader->profile->unit_kerja }}</span>
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="p-4 rounded-xl border border-dashed border-slate-300 bg-slate-50/40 text-sm text-slate-600">
                                Ketua tim belum ditentukan.
                            </div>
                        @endif
                    </div>

                    {{-- Anggota Tim --}}
                    <div class="pt-5 border-t border-slate-100">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Anggota Tim</h3>
                            <span class="text-xs font-semibold text-slate-600 tabular-nums">
                                {{ $projectMembers->count() }} anggota
                            </span>
                        </div>

                        @if ($projectMembers->isNotEmpty())
                            <ul class="divide-y divide-slate-200 border border-slate-200 rounded-xl bg-white overflow-hidden">
                                @foreach ($projectMembers as $member)
                                    <li class="flex items-start gap-3.5 p-4">
                                        <div class="w-9 h-9 rounded-full bg-slate-100 border border-slate-200 text-[#13416B] text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">
                                            {{ $initialsOf($member->name) }}
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-0.5">
                                                <p class="text-sm font-semibold text-slate-900">{{ $member->name }}</p>
                                                <span class="inline-flex items-center gap-1.5 text-[13px] text-slate-500 break-all">
                                                    <i class="fas fa-envelope text-slate-400 text-xs shrink-0" aria-hidden="true"></i>
                                                    <span>{{ $member->email }}</span>
                                                </span>
                                            </div>
                                            @if ($member->profile?->instansi || $member->profile?->unit_kerja)
                                                <div class="mt-1.5 space-y-1 text-[13px] text-slate-600">
                                                    @if ($member->profile?->instansi)
                                                        <p class="flex items-start gap-2 min-w-0">
                                                            <i class="fas fa-building text-slate-400 w-3.5 text-center shrink-0 mt-1" aria-hidden="true"></i>
                                                            <span class="line-clamp-2 leading-snug" title="{{ $member->profile->instansi }}">{{ $member->profile->instansi }}</span>
                                                        </p>
                                                    @endif
                                                    @if ($member->profile?->unit_kerja)
                                                        <p class="flex items-start gap-2 min-w-0">
                                                            <i class="fas fa-sitemap text-slate-400 w-3.5 text-center shrink-0 mt-1" aria-hidden="true"></i>
                                                            <span class="line-clamp-2 leading-snug" title="{{ $member->profile->unit_kerja }}">{{ $member->profile->unit_kerja }}</span>
                                                        </p>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="p-6 text-center rounded-xl border border-dashed border-slate-300 bg-slate-50/40">
                                <p class="text-sm text-slate-600">Belum ada anggota tim yang didaftarkan pada proyek ini.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-dashboard::layouts.dashboard>
