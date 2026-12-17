<x-dashboard::layouts.dashboard title="Proyeksi RTK | SIRENATA">
    @push('styles')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Kalam:wght@400;700&family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
    @endpush

    @php
        $currentUser = auth()->user();
        $currentUserId = (string) $currentUser->id;

        $totalProjects = $projects->count();
        $activeCount = $projects->where('status', 'On Progress')->count();
        $completedCount = $projects->where('status', 'Completed')->count();
        $otherCount = $totalProjects - $activeCount - $completedCount;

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

    <div
        class="px-3 py-5 sm:px-7 sm:py-7 lg:px-10 lg:py-8 max-w-full mx-auto space-y-6"
        x-data="{
            filter: 'all',
            counts: {
                all: {{ $totalProjects }},
                active: {{ $activeCount }},
                completed: {{ $completedCount }},
                other: {{ $otherCount }}
            }
        }"
    >
        {{-- Header halaman (selaras dengan Katalog, Kursus Saya, dan Perpustakaan; slot ilustrasi menyusul) --}}
        <header class="relative bg-[#13416B] rounded-lg px-5 py-7 sm:p-8 lg:p-10 flex items-center justify-between border border-blue-900/20 shadow-lg overflow-hidden min-h-[200px] sm:min-h-[260px] lg:min-h-[300px]">
            <div class="absolute inset-0 pointer-events-none z-0" aria-hidden="true">
                <div class="absolute -top-24 -right-16 w-80 h-80 border-[30px] border-white/5 rounded-full"></div>
                <div class="absolute -bottom-20 right-[10%] w-64 h-64 bg-white/5 rounded-full"></div>
                <div class="absolute top-[15%] right-[38%] w-24 h-24 border-[8px] border-amber-400/20 rounded-full"></div>
                <div class="absolute bottom-[30%] right-[45%] w-8 h-8 bg-blue-400/20 rounded-full"></div>
                <div class="absolute top-[20%] left-[45%] w-12 h-12 bg-white/5 rounded-full"></div>
                <div class="absolute left-0 top-0 w-2/3 h-full bg-gradient-to-r from-[#13416B] via-[#13416B]/80 to-transparent z-10"></div>
            </div>

            <div class="relative z-20 w-full sm:w-[60%] lg:w-[60%] text-left">
                <span class="block mb-2 sm:mb-3 text-sm sm:text-base lg:text-lg font-bold text-slate-200 leading-none" style="font-family: 'Kalam', cursive;">
                    Kolaborasi Tim Kerja
                </span>
                <h1 class="text-xl sm:text-3xl md:text-4xl lg:text-5xl font-medium text-white mb-2 sm:mb-4" style="font-family: 'Oswald', sans-serif;">
                    Proyeksi RTK
                </h1>
                <p class="text-xs sm:text-sm md:text-base text-blue-100/90 leading-relaxed max-w-xl font-medium">
                    Pantau progres penyusunan Rencana Tenaga Kerja bersama tim Anda serta lihat susunan ketua dan anggota proyek.
                </p>

                @if ($totalProjects > 0)
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 mt-4 text-xs sm:text-sm text-blue-100/90 tabular-nums">
                        <span><strong class="font-semibold text-white">{{ $totalProjects }}</strong> proyek diikuti</span>
                        @if ($activeCount > 0)
                            <span class="text-white/30" aria-hidden="true">|</span>
                            <span><strong class="font-semibold text-amber-300">{{ $activeCount }}</strong> sedang berjalan</span>
                        @endif
                        @if ($completedCount > 0)
                            <span class="text-white/30" aria-hidden="true">|</span>
                            <span><strong class="font-semibold text-emerald-300">{{ $completedCount }}</strong> selesai</span>
                        @endif
                    </div>
                @endif
            </div>

            <div class="hidden sm:flex absolute bottom-0 right-0 lg:right-5 z-10 w-[45%] lg:w-[36%] h-[90%] lg:h-[95%] pointer-events-none justify-end items-end">
                <img src="{{ asset('images/proyeksi_rtk_illustration.webp') }}?v=2"
                     alt=""
                     width="1065"
                     height="757"
                     decoding="async"
                     fetchpriority="high"
                     class="w-full h-full object-contain object-bottom drop-shadow-[0_15px_25px_rgba(0,0,0,0.3)] relative z-20"
                     onerror="this.style.display='none'">
            </div>
        </header>

        {{-- Filter status (hanya tampil jika proyek lebih dari 1) --}}
        @if ($totalProjects > 1)
            <nav aria-label="Filter status proyek" class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    @click="filter = 'all'"
                    :aria-pressed="filter === 'all'"
                    :class="filter === 'all'
                        ? 'bg-[#13416B] text-white border-[#13416B]'
                        : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300 hover:bg-slate-50'"
                    class="min-h-[40px] px-3.5 py-1.5 rounded-lg border text-xs sm:text-sm font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] focus-visible:ring-offset-1 tabular-nums"
                >
                    Semua ({{ $totalProjects }})
                </button>

                @if ($activeCount > 0)
                    <button
                        type="button"
                        @click="filter = 'active'"
                        :aria-pressed="filter === 'active'"
                        :class="filter === 'active'
                            ? 'bg-[#13416B] text-white border-[#13416B]'
                            : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300 hover:bg-slate-50'"
                        class="min-h-[40px] px-3.5 py-1.5 rounded-lg border text-xs sm:text-sm font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] focus-visible:ring-offset-1 tabular-nums"
                    >
                        On Progress ({{ $activeCount }})
                    </button>
                @endif

                @if ($completedCount > 0)
                    <button
                        type="button"
                        @click="filter = 'completed'"
                        :aria-pressed="filter === 'completed'"
                        :class="filter === 'completed'
                            ? 'bg-[#13416B] text-white border-[#13416B]'
                            : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300 hover:bg-slate-50'"
                        class="min-h-[40px] px-3.5 py-1.5 rounded-lg border text-xs sm:text-sm font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] focus-visible:ring-offset-1 tabular-nums"
                    >
                        Selesai ({{ $completedCount }})
                    </button>
                @endif

                @if ($otherCount > 0)
                    <button
                        type="button"
                        @click="filter = 'other'"
                        :aria-pressed="filter === 'other'"
                        :class="filter === 'other'
                            ? 'bg-[#13416B] text-white border-[#13416B]'
                            : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300 hover:bg-slate-50'"
                        class="min-h-[40px] px-3.5 py-1.5 rounded-lg border text-xs sm:text-sm font-semibold transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] focus-visible:ring-offset-1 tabular-nums"
                    >
                        Belum Aktif ({{ $otherCount }})
                    </button>
                @endif
            </nav>
        @endif

        {{-- Daftar kartu proyek tim kerja --}}
        @if ($totalProjects > 0)
            <section aria-label="Daftar proyek tim kerja" class="space-y-5">
                @foreach ($projects as $project)
                    @php
                        $isLeader = $project->isLeader($currentUser);
                        $canView = $project->canViewProjection($currentUser);
                        $canEdit = $project->canEditProjection($currentUser);

                        $filterBucket = match ($project->status) {
                            'On Progress' => 'active',
                            'Completed' => 'completed',
                            default => 'other',
                        };

                        $statusBadgeClass = match ($project->status) {
                            'On Progress' => 'bg-amber-100 text-amber-800',
                            'Completed' => 'bg-emerald-100 text-emerald-800',
                            'Menunggu Tim' => 'bg-sky-100 text-sky-800',
                            default => 'bg-slate-200 text-slate-700',
                        };

                        $statusLabel = match ($project->status) {
                            'Completed' => 'Selesai',
                            'On Progress' => 'On Progress',
                            default => $project->status ?? 'Draft',
                        };

                        $progress = (int) $project->progress;
                        $progressBarClass = match ($project->status) {
                            'Completed' => 'bg-emerald-600',
                            'On Progress' => 'bg-[#0B5CFF]',
                            default => 'bg-slate-400',
                        };

                        $timeNote = 'Jadwal belum ditentukan';
                        if ($project->status === 'Completed') {
                            $timeNote = 'Periode proyek telah selesai';
                        } elseif ($project->start_date && $project->end_date) {
                            $today = now()->startOfDay();
                            $start = $project->start_date->copy()->startOfDay();
                            $end = $project->end_date->copy()->startOfDay();

                            if ($today->lt($start)) {
                                $daysUntil = (int) $today->diffInDays($start);
                                $timeNote = 'Dimulai dalam ' . $daysUntil . ' hari';
                            } elseif ($today->gt($end)) {
                                $timeNote = 'Melewati batas akhir periode';
                            } else {
                                $daysLeft = (int) $today->diffInDays($end);
                                $timeNote = $daysLeft === 0 ? 'Berakhir hari ini' : 'Sisa ' . $daysLeft . ' hari';
                            }
                        }

                        $leaderUser = $project->leader;
                        $leaderName = trim((string) ($leaderUser?->profile?->full_name ?: $leaderUser?->name ?: 'Belum ditentukan'));
                        $leaderEmail = trim((string) ($leaderUser?->email ?? ''));
                        $leaderIsMe = $leaderUser && (string) $leaderUser->id === $currentUserId;

                        $members = $project->getAttribute('resolved_members') ?? collect();
                        $totalTeamCount = ($leaderUser ? 1 : 0) + $members->count();

                        $latestRtk = $project->getAttribute('latest_rtk');
                        $openCommentsCount = (int) ($project->getAttribute('open_comments_count') ?? 0);
                        $updaterName = trim((string) ($latestRtk?->updater?->profile?->full_name ?: $latestRtk?->updater?->name ?: ''));
                        $lastEditedTime = $latestRtk?->last_edited_at ?? $latestRtk?->updated_at;
                    @endphp

                    <article
                        x-show="filter === 'all' || filter === '{{ $filterBucket }}'"
                        class="bg-white rounded-xl border border-slate-200 hover:border-slate-300 transition-colors overflow-hidden"
                    >
                        {{-- Bagian Atas: Identitas Proyek, Aksi, Progres Waktu, dan Status Data RTK --}}
                        <div class="p-5 sm:p-6 space-y-5">
                            {{-- Baris Header Proyek & Tombol Aksi --}}
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                                <div class="min-w-0 space-y-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold {{ $statusBadgeClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </div>

                                    <h2 class="text-xl sm:text-2xl font-semibold tracking-wide text-slate-900 leading-snug" style="font-family: 'Oswald', sans-serif;">
                                        {{ $project->name }}
                                    </h2>

                                    @if ($project->start_date && $project->end_date)
                                        <p class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-medium text-slate-600 tabular-nums">
                                            <i class="far fa-calendar text-slate-400 text-xs" aria-hidden="true"></i>
                                            <span>{{ $project->start_date->translatedFormat('d M Y') }} s.d. {{ $project->end_date->translatedFormat('d M Y') }}</span>
                                        </p>
                                    @endif
                                </div>

                                {{-- Tombol Aksi --}}
                                <div class="shrink-0 sm:pt-0.5">
                                    @if ($canView)
                                        <a
                                            href="{{ route('user.rtk-calculator.project', $project->id) }}"
                                            class="min-h-[44px] w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-xs sm:text-sm font-semibold transition-colors whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] focus-visible:ring-offset-2 {{ $canEdit
                                                ? 'bg-[#0B5CFF] hover:bg-[#094EE0] text-white'
                                                : 'bg-white hover:bg-[#EEF5FC] text-[#0B5CFF] border border-[#0B5CFF]/35' }}"
                                        >
                                            @if ($canEdit)
                                                <i class="fas fa-pen-to-square text-xs" aria-hidden="true"></i>
                                                <span>Kelola Proyeksi</span>
                                            @elseif ($project->status === 'Completed')
                                                <i class="fas fa-eye text-xs" aria-hidden="true"></i>
                                                <span>Lihat Hasil Proyeksi</span>
                                            @else
                                                <i class="fas fa-comments text-xs" aria-hidden="true"></i>
                                                <span>Lihat &amp; Beri Komentar</span>
                                            @endif
                                        </a>
                                    @else
                                        <div class="sm:text-right space-y-1">
                                            <span class="min-h-[44px] w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-100 text-slate-600 rounded-lg text-xs sm:text-sm font-semibold cursor-not-allowed whitespace-nowrap">
                                                <i class="fas fa-lock text-xs" aria-hidden="true"></i>
                                                <span>Lembar Kerja Belum Aktif</span>
                                            </span>
                                            <p class="text-[11px] text-slate-500">
                                                Tersedia saat status On Progress atau Selesai.
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-4 border-t border-slate-100">
                                <div class="space-y-2.5">
                                    <div class="flex items-baseline justify-between gap-2">
                                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Progres Waktu Proyek</span>
                                        <span class="text-sm sm:text-[15px] font-bold text-slate-900 tabular-nums">
                                            {{ $progress }}%
                                            <span class="text-xs font-medium text-slate-500 ml-1">({{ $timeNote }})</span>
                                        </span>
                                    </div>
                                    <div
                                        class="w-full h-2 rounded-full bg-slate-100 overflow-hidden"
                                        role="progressbar"
                                        aria-valuenow="{{ $progress }}"
                                        aria-valuemin="0"
                                        aria-valuemax="100"
                                        aria-label="Progres waktu proyek {{ $project->name }}"
                                    >
                                        <div class="h-full rounded-full transition-all duration-300 {{ $progressBarClass }}" style="width: {{ $progress }}%"></div>
                                    </div>
                                </div>

                                <div class="md:border-l md:border-slate-100 md:pl-5">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">
                                        Status Data Proyeksi RTK
                                    </p>

                                    @if ($latestRtk)
                                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-slate-700">
                                            <span class="inline-flex items-center gap-1.5 text-sm sm:text-[15px] font-semibold text-slate-900">
                                                <i class="fas fa-map-marker-alt text-[#0B5CFF] text-xs" aria-hidden="true"></i>
                                                <span>{{ $project->getAttribute('resolved_region_label') ?: $latestRtk->nama_daerah }}</span>
                                            </span>

                                            @if ($latestRtk->tahun_proj_awal && $latestRtk->tahun_proj_akhir)
                                                <span class="text-xs sm:text-sm font-medium text-slate-700 tabular-nums">
                                                    Proyeksi {{ $latestRtk->tahun_proj_awal }}-{{ $latestRtk->tahun_proj_akhir }}
                                                </span>
                                            @endif

                                            @if ($openCommentsCount > 0)
                                                <span class="inline-flex items-center gap-1 text-xs font-semibold text-amber-700 tabular-nums">
                                                    <i class="far fa-comment-dots" aria-hidden="true"></i>
                                                    <span>{{ $openCommentsCount }} komentar terbuka</span>
                                                </span>
                                            @endif
                                        </div>

                                        @if ($lastEditedTime)
                                            <p class="text-xs sm:text-[13px] text-slate-500 mt-1.5">
                                                Terakhir disimpan {{ $lastEditedTime->copy()->locale('id')->diffForHumans() }}@if ($updaterName !== '') oleh <span class="font-semibold text-slate-800">{{ $updaterName }}</span>@endif
                                            </p>
                                        @endif
                                    @else
                                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                            Belum ada data proyeksi yang disimpan.
                                            @if ($canEdit)
                                                Anda dapat mulai mengunggah berkas di lembar kerja.
                                            @else
                                                Menunggu Ketua Tim mengunggah data proyeksi.
                                            @endif
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="px-5 py-5 sm:px-6 border-t border-slate-100 bg-white">
                            <div class="flex flex-wrap items-baseline justify-between gap-2 pb-3 border-b border-slate-100">
                                <div class="flex items-baseline gap-2.5">
                                    <h3 class="text-base sm:text-[17px] font-semibold text-slate-900">
                                        Tim Proyek
                                    </h3>
                                    <span class="text-xs font-medium text-slate-500 tabular-nums">
                                        {{ $totalTeamCount }} orang
                                    </span>
                                </div>
                                <span class="text-xs sm:text-[13px] font-medium text-slate-600 tabular-nums">
                                    {{ $leaderUser ? '1 Ketua' : 'Belum ada Ketua' }} <span class="text-slate-300 mx-1.5" aria-hidden="true">|</span> {{ $members->count() }} Anggota
                                </span>
                            </div>

                            @php
                                $leaderInstansi = trim((string) ($leaderUser?->profile?->instansi ?? ''));
                                $leaderUnitKerja = trim((string) ($leaderUser?->profile?->unit_kerja ?? ''));
                                $leaderMetaParts = array_values(array_filter([$leaderEmail, $leaderInstansi, $leaderUnitKerja], fn ($v) => $v !== ''));
                                $leaderHasAvatar = !empty($leaderUser?->profile?->avatar);
                                $leaderAccessLabel = $project->status === 'On Progress' ? 'Edit & Komentar' : ($project->status === 'Completed' ? 'Hanya Lihat' : 'Menunggu Aktif');
                                $memberAccessLabel = $project->status === 'On Progress' ? 'Lihat & Komentar' : ($project->status === 'Completed' ? 'Hanya Lihat' : 'Menunggu Aktif');
                            @endphp

                            <ul class="grid grid-cols-1 md:grid-cols-2 md:gap-x-8 divide-y divide-slate-100 md:divide-y-0">
                                <li class="flex items-start gap-3.5 min-w-0 py-4 md:border-b md:border-slate-100">
                                    @if ($leaderHasAvatar)
                                        <img src="{{ $leaderUser->avatar_url }}" alt="{{ $leaderName }}" width="40" height="40" loading="lazy"
                                            class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0 mt-0.5">
                                    @else
                                        <span
                                            class="w-10 h-10 rounded-full bg-[#13416B] text-white text-xs font-semibold inline-flex items-center justify-center shrink-0 mt-0.5"
                                            aria-hidden="true"
                                        >
                                            {{ $initialsOf($leaderName) }}
                                        </span>
                                    @endif
                                    <div class="min-w-0 flex-1 space-y-1.5">
                                        <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1">
                                            <div class="flex items-center gap-1.5 min-w-0">
                                                <p class="text-[15px] sm:text-base font-semibold text-slate-900 truncate">
                                                    {{ $leaderName }}
                                                </p>
                                                <span class="text-xs font-semibold text-[#13416B] bg-[#EEF5FC] px-2 py-0.5 rounded shrink-0">
                                                    Ketua
                                                </span>
                                                @if ($leaderIsMe)
                                                    <span class="text-xs font-semibold text-[#0B5CFF] shrink-0">(Anda)</span>
                                                @endif
                                            </div>
                                            <span class="text-xs font-semibold {{ $project->status === 'On Progress' ? 'text-[#13416B]' : 'text-slate-600' }} shrink-0">
                                                {{ $leaderAccessLabel }}
                                            </span>
                                        </div>
                                        @if ($leaderEmail !== '' || $leaderInstansi !== '' || $leaderUnitKerja !== '')
                                            <ul class="mt-1.5 space-y-1.5 text-xs sm:text-[13.5px] leading-snug">
                                                @if ($leaderEmail !== '')
                                                    <li class="flex items-start gap-2" title="Email">
                                                        <i class="far fa-envelope w-4 text-center text-slate-400 text-xs mt-0.5 shrink-0" aria-hidden="true"></i>
                                                        <span class="sr-only">Email:</span>
                                                        <span class="font-medium text-slate-600 break-all">{{ $leaderEmail }}</span>
                                                    </li>
                                                @endif
                                                @if ($leaderInstansi !== '')
                                                    <li class="flex items-start gap-2" title="Instansi/Lembaga">
                                                        <i class="fas fa-building w-4 text-center text-slate-400 text-xs mt-0.5 shrink-0" aria-hidden="true"></i>
                                                        <span class="sr-only">Instansi/Lembaga:</span>
                                                        <span class="font-semibold text-slate-900 break-words">{{ $leaderInstansi }}</span>
                                                    </li>
                                                @endif
                                                @if ($leaderUnitKerja !== '')
                                                    <li class="flex items-start gap-2" title="Unit Kerja">
                                                        <i class="fas fa-sitemap w-4 text-center text-slate-400 text-xs mt-0.5 shrink-0" aria-hidden="true"></i>
                                                        <span class="sr-only">Unit Kerja:</span>
                                                        <span class="font-medium text-slate-600 break-words">{{ $leaderUnitKerja }}</span>
                                                    </li>
                                                @endif
                                            </ul>
                                        @endif
                                    </div>
                                </li>

                                @foreach ($members as $member)
                                    @php
                                        $memberName = trim((string) ($member->profile?->full_name ?: $member->name ?: 'Anggota'));
                                        $memberEmail = trim((string) ($member->email ?? ''));
                                        $memberInstansi = trim((string) ($member->profile?->instansi ?? ''));
                                        $memberUnitKerja = trim((string) ($member->profile?->unit_kerja ?? ''));
                                        $memberMetaParts = array_values(array_filter([$memberEmail, $memberInstansi, $memberUnitKerja], fn ($v) => $v !== ''));
                                        $memberHasAvatar = !empty($member->profile?->avatar);
                                        $memberIsMe = (string) $member->id === $currentUserId;
                                    @endphp
                                    <li class="flex items-start gap-3.5 min-w-0 py-4 md:border-b md:border-slate-100">
                                        @if ($memberHasAvatar)
                                            <img src="{{ $member->avatar_url }}" alt="{{ $memberName }}" width="40" height="40" loading="lazy"
                                                class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0 mt-0.5">
                                        @else
                                            <span
                                                class="w-10 h-10 rounded-full {{ $memberIsMe ? 'bg-emerald-700 text-white' : 'bg-slate-100 text-slate-700 border border-slate-200' }} text-xs font-semibold inline-flex items-center justify-center shrink-0 mt-0.5"
                                                aria-hidden="true"
                                            >
                                                {{ $initialsOf($memberName) }}
                                            </span>
                                        @endif
                                        <div class="min-w-0 flex-1 space-y-1.5">
                                            <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1">
                                                <div class="flex items-center gap-1.5 min-w-0">
                                                    <p class="text-[15px] sm:text-base font-semibold text-slate-900 truncate">
                                                        {{ $memberName }}
                                                    </p>
                                                    @if ($memberIsMe)
                                                        <span class="text-xs font-semibold text-emerald-700 shrink-0">(Anda)</span>
                                                    @endif
                                                </div>
                                                <span class="text-xs font-semibold text-slate-600 shrink-0">
                                                    {{ $memberAccessLabel }}
                                                </span>
                                            </div>
                                            @if ($memberEmail !== '' || $memberInstansi !== '' || $memberUnitKerja !== '')
                                                <ul class="mt-1.5 space-y-1.5 text-xs sm:text-[13.5px] leading-snug">
                                                    @if ($memberEmail !== '')
                                                        <li class="flex items-start gap-2" title="Email">
                                                            <i class="far fa-envelope w-4 text-center text-slate-400 text-xs mt-0.5 shrink-0" aria-hidden="true"></i>
                                                            <span class="sr-only">Email:</span>
                                                            <span class="font-medium text-slate-600 break-all">{{ $memberEmail }}</span>
                                                        </li>
                                                    @endif
                                                    @if ($memberInstansi !== '')
                                                        <li class="flex items-start gap-2" title="Instansi/Lembaga">
                                                            <i class="fas fa-building w-4 text-center text-slate-400 text-xs mt-0.5 shrink-0" aria-hidden="true"></i>
                                                            <span class="sr-only">Instansi/Lembaga:</span>
                                                            <span class="font-semibold text-slate-900 break-words">{{ $memberInstansi }}</span>
                                                        </li>
                                                    @endif
                                                    @if ($memberUnitKerja !== '')
                                                        <li class="flex items-start gap-2" title="Unit Kerja">
                                                            <i class="fas fa-sitemap w-4 text-center text-slate-400 text-xs mt-0.5 shrink-0" aria-hidden="true"></i>
                                                            <span class="sr-only">Unit Kerja:</span>
                                                            <span class="font-medium text-slate-600 break-words">{{ $memberUnitKerja }}</span>
                                                        </li>
                                                    @endif
                                                </ul>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>

                            @if ($members->isEmpty())
                                <p class="text-xs text-slate-500 mt-3">Belum ada anggota tim yang terdaftar pada proyek ini.</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </section>
        @else
            <section class="bg-white rounded-xl border border-slate-200 px-6 py-12 text-center">
                <h2 class="text-base sm:text-lg font-medium text-slate-900" style="font-family: 'Oswald', sans-serif;">
                    Belum Ada Proyek Tim Kerja
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1.5 max-w-md mx-auto leading-relaxed">
                    Anda belum tergabung dalam proyek penyusunan RTK mana pun. Proyek akan tampil di sini setelah Anda ditetapkan sebagai Ketua atau Anggota Tim oleh admin.
                </p>
            </section>
        @endif
    </div>
</x-dashboard::layouts.dashboard>
