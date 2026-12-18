<x-dashboard::layouts.dashboard title="Proyek - E-Learning">
    @php
        $isAdminPusatDaerah = str_contains($routePrefix, 'admin-pusat') && $projectScope === 'daerah';
        $activeProvince = $selectedProvince ?? null;
        $activeProvinceCode = $selectedProvinceCode ?? null;
        $activeLevel = $selectedLevel ?? null;
        $provinceList = $provinceSummaries ?? collect();
        $regionalTotal = $totalRegionalProjects ?? $projects->total();

        $cardTitle = $activeProvince
            ? $activeProvince->name
            : ($projectScope === 'daerah' ? 'Proyek Daerah' : 'Proyek Pusat');

        $cardResetParams = array_filter([
            'type' => str_contains($routePrefix, 'admin-pusat') ? $projectScope : null,
            'province' => $activeProvinceCode,
        ], fn ($v) => $v !== null);
    @endphp

    <div class="px-4 py-5 sm:px-8 sm:py-7 lg:px-10 space-y-5">
        @if ($isAdminPusatDaerah && !$activeProvince)
            @include('project::partials.province-list')
        @else
            @if ($isAdminPusatDaerah && $activeProvince)
                <x-breadcrumb :show-home="false" :items="[
                    ['label' => 'Proyek Daerah', 'url' => route($routePrefix . 'index', ['type' => 'daerah'])],
                    ['label' => $activeProvince->name],
                ]" />
            @endif

        <!-- Mengubah Judul Tabel secara dinamis -->
        <x-dashboard::filter-card
            :title="$cardTitle"
            :total="$projects->total() . ' Proyek'" :resetUrl="route($routePrefix . 'index', $cardResetParams)"
            :hasRequest="request()->filled('status') || request()->filled('search') || request()->filled('per_page')"
            :defaultOpen="str_contains($routePrefix, 'admin-province') || str_contains($routePrefix, 'admin-kab-kota')">

            <x-slot name="actions">
                @if ($projectScope === 'daerah')
                    @include('project::partials.regional-workflow-modal')
                @endif

                <x-button :href="route('admin-pusat.project.export') .
                    '?' .
                    http_build_query(request()->only(['search', 'status', 'type']))" variant="success" icon="fas fa-download" title="Ekspor Data">
                    <span class="hidden sm:inline">Ekspor</span>
                </x-button>

                <!-- Menyembunyikan tombol Tambah jika sedang di halaman Persetujuan (Draft) -->
                @if ($projectScope === 'pusat' || !str_contains($routePrefix, 'admin-pusat'))
                    @can('project-create')
                        <x-button :href="route($routePrefix . 'create')" variant="primary" icon="fas fa-plus">
                            <span class="hidden sm:inline">Tambah Proyek</span>
                            <span class="sm:hidden">Tambah</span>
                        </x-button>
                    @endcan
                @endif
            </x-slot>

            <x-slot name="filter_inputs">
                @if (str_contains($routePrefix, 'admin-pusat'))
                    <input type="hidden" name="type" value="{{ $projectScope }}">
                @endif
                @if ($activeProvinceCode)
                    <input type="hidden" name="province" value="{{ $activeProvinceCode }}">
                @endif
                @if ($activeLevel)
                    <input type="hidden" name="level" value="{{ $activeLevel }}">
                @endif

                <!-- Status -->
                <div class="w-full sm:w-48">
                    <label class="block text-xs font-medium text-slate-500 mb-1">
                        Filter Status
                    </label>
                    <div class="relative">
                        <i class="fas fa-filter absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <select name="status"
                            class="pl-9 pr-3 py-2.5 w-full rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Semua Status</option>
                            @foreach (['Draft' => 'Menunggu Persetujuan', 'Menunggu Tim' => 'Menunggu Tim', 'On Progress' => 'On Progress', 'Completed' => 'Selesai', 'Kedaluwarsa' => 'Kedaluwarsa'] as $statusValue => $statusLabel)
                                <option value="{{ $statusValue }}" @selected(request('status') === $statusValue)>
                                    {{ $statusLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Per Page -->
                <div class="w-full sm:w-40">
                    <label class="block text-xs font-medium text-slate-500 mb-1">
                        Data per Halaman
                    </label>
                    <select name="per_page"
                        class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @foreach ([10, 20, 50, 100] as $page)
                            <option value="{{ $page }}" {{ request('per_page') == $page ? 'selected' : '' }}>
                                {{ $page }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Pencarian -->
                <div class="flex-1 min-w-[240px] w-full">
                    <label class="block text-xs font-medium text-slate-500 mb-1">
                        Pencarian
                    </label>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama proyek..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
            </x-slot>

            <x-table.table plain>
                <thead>
                    <tr>
                        <x-table.th>No.</x-table.th>
                        <x-table.th>Nama</x-table.th>
                        @if ($projectScope === 'daerah')
                            <x-table.th>Status</x-table.th>
                        @endif
                        <x-table.th>Asal Wilayah</x-table.th>
                        <x-table.th>Periode Pelaksanaan</x-table.th>
                        <x-table.th>Ketua Tim</x-table.th>
                        <x-table.th>Progres</x-table.th>
                        <x-table.th align="center">Aksi</x-table.th>
                    </tr>
                </thead>

                <tbody id="admin-table-body" class="divide-y divide-slate-200">
                    @forelse ($projects as $key => $project)
                        <tr class="hover:bg-slate-50 transition">
                            <x-table.td>
                                <span class="text-sm font-medium text-slate-600 tabular-nums">{{ $key + $projects->firstItem() }}</span>
                            </x-table.td>
                            <x-table.td>
                                <span class="text-[15px] font-semibold text-slate-900 leading-snug">{{ $project->name }}</span>
                            </x-table.td>
                            @if ($projectScope === 'daerah')
                                <x-table.td>
                                    @php
                                        $status = $project->status ?? 'Draft';
                                        $statusMeta = match ($status) {
                                            'Menunggu Tim' => [
                                                'label' => 'Menunggu Tim',
                                                'badge' => 'bg-sky-600 text-white border-sky-600',
                                            ],
                                            'On Progress' => [
                                                'label' => 'On Progress',
                                                'badge' => 'bg-blue-600 text-white border-blue-600',
                                            ],
                                            'Completed' => [
                                                'label' => 'Selesai',
                                                'badge' => 'bg-emerald-600 text-white border-emerald-600',
                                            ],
                                            'Kedaluwarsa' => [
                                                'label' => 'Kedaluwarsa',
                                                'badge' => 'bg-rose-600 text-white border-rose-600',
                                            ],
                                            default => [
                                                'label' => 'Menunggu Persetujuan',
                                                'badge' => 'bg-amber-500 text-white border-amber-500',
                                            ],
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[13px] font-semibold border whitespace-nowrap {{ $statusMeta['badge'] }}">
                                        {{ $statusMeta['label'] }}
                                    </span>
                                </x-table.td>
                            @endif
                            <x-table.td>
                                @php
                                    $creatorScope = $project->creator?->scopeArea;
                                @endphp
                                @if ($creatorScope?->regency)
                                    <div class="space-y-0.5">
                                        <span class="block text-sm font-semibold text-slate-800">{{ $creatorScope->regency->name }}</span>
                                        @if ($creatorScope->province?->name)
                                            <span class="block text-[13px] text-slate-500">{{ $creatorScope->province->name }}</span>
                                        @endif
                                    </div>
                                @elseif ($creatorScope?->province)
                                    <span class="text-sm font-semibold text-slate-800">{{ $creatorScope->province->name }}</span>
                                @elseif ($project->type === 'Nasional')
                                    <span class="text-sm font-medium text-slate-800">Pusat</span>
                                @else
                                    <span class="text-sm text-slate-500">Belum tercatat</span>
                                @endif
                            </x-table.td>
                            <x-table.td>
                                @if ($project->start_date || $project->end_date)
                                    <div class="space-y-0.5 tabular-nums whitespace-nowrap">
                                        <span class="block text-sm font-medium text-slate-800">
                                            {{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('d M Y') : '-' }}
                                        </span>
                                        <span class="block text-[13px] text-slate-600">
                                            s.d. {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('d M Y') : '-' }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-sm text-slate-500">-</span>
                                @endif
                            </x-table.td>
                            <x-table.td>
                                @if ($project->leader)
                                    <div class="space-y-0.5">
                                        <span class="block text-sm font-semibold text-slate-800">{{ $project->leader->name }}</span>
                                        <span class="block text-[13px] text-slate-500">{{ $project->leader->profile->instansi ?? '-' }}</span>
                                    </div>
                                @else
                                    <span class="text-sm text-slate-500">-</span>
                                @endif
                            </x-table.td>
                            <x-table.td>
                                @php
                                    $projectStatus = $project->status ?? 'Draft';
                                    $isPreExecution = in_array($projectStatus, ['Draft', 'Menunggu Tim', 'Kedaluwarsa']);
                                    $projectProgress = min(100, max(0, (int) ($project->progress ?? 0)));
                                    $endDate = $project->end_date ? \Carbon\Carbon::parse($project->end_date)->startOfDay() : null;
                                    $remainingLabel = null;
                                    $remainingTone = 'text-slate-500';

                                    if ($projectStatus === 'Draft') {
                                        $remainingLabel = 'Menunggu persetujuan';
                                    } elseif ($projectStatus === 'Menunggu Tim') {
                                        $remainingLabel = 'Batas tim: ' . $project->sisa_hari_penentuan_tim . ' hari lagi';
                                        $remainingTone = 'text-amber-700 font-medium';
                                    } elseif ($projectStatus === 'Kedaluwarsa') {
                                        $remainingLabel = 'Penentuan tim kedaluwarsa';
                                        $remainingTone = 'text-rose-700 font-medium';
                                    } elseif ($endDate) {
                                        $today = now()->startOfDay();

                                        if ($projectStatus === 'Completed' || $endDate->lessThan($today)) {
                                            $remainingLabel = $projectStatus === 'Completed' ? 'Selesai' : 'Berakhir';
                                        } else {
                                            $remainingDays = $today->diffInDays($endDate);
                                            $remainingLabel = $remainingDays > 0 ? "Sisa {$remainingDays} hari" : 'Berakhir hari ini';
                                        }
                                    }

                                    $barColor = $projectProgress >= 100
                                        ? 'bg-emerald-600'
                                        : ($projectProgress > 0 ? 'bg-[#0B5CFF]' : 'bg-slate-300');
                                @endphp

                                @if ($isPreExecution)
                                    @if ($projectStatus === 'Menunggu Tim')
                                        <div class="space-y-0.5 whitespace-nowrap">
                                            <span class="block text-sm font-semibold text-amber-700 tabular-nums">
                                                Sisa {{ $project->sisa_hari_penentuan_tim }} hari
                                            </span>
                                            <span class="block text-[13px] text-slate-500">Batas penentuan tim</span>
                                        </div>
                                    @elseif ($projectStatus === 'Kedaluwarsa')
                                        <div class="space-y-0.5 whitespace-nowrap">
                                            <span class="block text-sm font-semibold text-rose-700">Batas tim berakhir</span>
                                            <span class="block text-[13px] text-slate-500">Perlu dibuka kembali</span>
                                        </div>
                                    @else
                                        <span class="block text-sm font-medium text-slate-700 whitespace-nowrap">
                                            Menunggu persetujuan
                                        </span>
                                    @endif
                                @else
                                    <div class="w-36 lg:w-40 space-y-1.5">
                                        <div class="flex items-baseline justify-between gap-2">
                                            <span class="text-sm font-bold text-slate-900 tabular-nums whitespace-nowrap">
                                                {{ $projectProgress }}%
                                            </span>
                                            @if ($remainingLabel)
                                                <span class="text-[13px] font-medium tabular-nums whitespace-nowrap {{ $remainingTone }}">
                                                    {{ $remainingLabel }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="w-full bg-slate-200 rounded-full h-1.5 overflow-hidden"
                                            role="progressbar" aria-valuenow="{{ $projectProgress }}" aria-valuemin="0" aria-valuemax="100">
                                            <div class="h-1.5 rounded-full {{ $barColor }}"
                                                style="width: {{ $projectProgress }}%"></div>
                                        </div>
                                    </div>
                                @endif
                            </x-table.td>
                            <x-table.td align="center">
                                <x-table.action>
                                    @can('project-view')
                                        <li>
                                            <a href="{{ route($routePrefix . 'show', $project->id) }}"
                                                class="flex items-center gap-2.5 w-full px-2.5 py-2 rounded-md text-sm text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition-colors whitespace-nowrap">
                                                <i class="fas fa-eye w-4 text-center text-slate-500 text-xs" aria-hidden="true"></i>
                                                <span>Detail Proyek</span>
                                            </a>
                                        </li>
                                    @endcan

                                    @php
                                        $isProyekDaerah = in_array($project->type, [
                                            'Provinsi',
                                            'Kab/Kota',
                                            'Kabupaten/Kota',
                                            'provinsi',
                                            'kab_kota',
                                        ]);
                                    @endphp

                                    @if (str_contains($routePrefix, 'pusat') && $isProyekDaerah)
                                        @can('project-edit')
                                            <li>
                                                <a href="{{ route('admin-pusat.project.prerequisite', $project->id) }}"
                                                    class="flex items-center gap-2.5 w-full px-2.5 py-2 rounded-md text-sm text-[#13416B] font-semibold hover:bg-blue-50/70 transition-colors whitespace-nowrap">
                                                    <i class="fas fa-clipboard-check w-4 text-center text-[#0B5CFF] text-xs" aria-hidden="true"></i>
                                                    <span>{{ $project->status === 'Draft' ? 'Tinjau & Setujui' : ($project->status === 'Kedaluwarsa' ? 'Buka Kembali' : 'Atur Prasyarat') }}</span>
                                                </a>
                                            </li>
                                        @endcan
                                    @else
                                        @can('project-edit')
                                            <li>
                                                <a href="{{ route($routePrefix . 'edit', $project->id) }}"
                                                    class="flex items-center gap-2.5 w-full px-2.5 py-2 rounded-md text-sm text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition-colors whitespace-nowrap">
                                                    <i class="fas fa-pen w-4 text-center text-amber-600 text-xs" aria-hidden="true"></i>
                                                    <span>Ubah Proyek</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('project-delete')
                                            <li class="mt-1 pt-1 border-t border-slate-100">
                                                <div class="flex items-center gap-2.5 w-full px-2.5 py-2 rounded-md hover:bg-rose-50 transition-colors">
                                                    <i class="fas fa-trash-alt w-4 text-center text-rose-600 text-xs shrink-0" aria-hidden="true"></i>
                                                    <x-modal-delete :id="'delete-project-' . $project->id"
                                                        message="Apakah Anda yakin ingin menghapus proyek ini?"
                                                        :item-name="$project->name" buttonText="Hapus Proyek"
                                                        buttonClass="w-full text-left text-sm text-rose-600 font-medium outline-none cursor-pointer whitespace-nowrap"
                                                        :route="route($routePrefix . 'destroy', $project->id)" />
                                                </div>
                                            </li>
                                        @endcan
                                    @endif
                                </x-table.action>
                            </x-table.td>
                        </tr>
                    @empty
                        <tr>
                            <x-table.td colspan="{{ $projectScope === 'daerah' ? 8 : 7 }}" align="center" class="py-12">
                                <span class="text-sm text-slate-500">Tidak ada proyek yang ditemukan.</span>
                            </x-table.td>
                        </tr>
                    @endforelse
                </tbody>
            </x-table.table>

            <div class="px-5 py-4 border-t border-slate-200">
                {{ $projects->links('pagination::tailwind') }}
            </div>
        </x-dashboard::filter-card>
        @endif
    </div>

    @include('project::partials.index-modal')

    @push('scripts')
        @include('project::partials.index-scripts')
    @endpush
</x-dashboard::layouts.dashboard>