<x-dashboard::layouts.dashboard title="Proyeksi RTK | SIRENATA">
    <div class="p-2 sm:p-6 space-y-5">
        <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="min-w-0">
                <h1 class="text-lg sm:text-xl font-bold text-slate-900">Proyeksi RTK</h1>
                <p class="text-xs sm:text-sm text-slate-600 mt-1">
                    Kelola proyeksi Rencana Tenaga Kerja bersama tim kerja Anda atau buka mesin simulasi RTK Makro.
                </p>
            </div>
            <a href="https://pusren.kemnaker.go.id/demo/mesin-rtk-makro/"
               target="_blank"
               rel="noopener noreferrer"
               class="min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#13416B] hover:bg-[#0f3354] text-white rounded-lg text-xs sm:text-sm font-semibold transition-colors shadow-xs shrink-0 whitespace-nowrap">
                <i class="fas fa-calculator text-xs" aria-hidden="true"></i>
                <span>Buka Mesin RTK Makro</span>
                <i class="fas fa-arrow-up-right-from-square text-[10px]" aria-hidden="true"></i>
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-2">
                <h2 class="text-base font-bold text-slate-900">Proyek Tim Kerja Saya</h2>
                <span class="text-xs font-semibold text-slate-600 tabular-nums">{{ $projects->count() }} proyek</span>
            </div>

            <x-table.table :plain="true">
                <thead class="bg-slate-50">
                    <tr>
                        <x-table.th>No</x-table.th>
                        <x-table.th>Nama Proyek</x-table.th>
                        <x-table.th>Ketua Tim</x-table.th>
                        <x-table.th>Peran Anda</x-table.th>
                        <x-table.th>Status</x-table.th>
                        <x-table.th>Periode</x-table.th>
                        <x-table.th align="center">Aksi</x-table.th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse ($projects as $index => $project)
                        @php
                            $currentUser = auth()->user();
                            $isLeader = $project->isLeader($currentUser);
                            $canView = $project->canViewProjection($currentUser);
                            $canEdit = $project->canEditProjection($currentUser);
                        @endphp
                        <tr class="hover:bg-slate-50 transition-colors">
                            <x-table.td class="whitespace-nowrap text-sm text-slate-600 tabular-nums">{{ $index + 1 }}</x-table.td>
                            <x-table.td class="whitespace-nowrap">
                                <div class="text-sm font-semibold text-slate-900">{{ $project->name }}</div>
                                <div class="text-xs text-slate-600">{{ $project->type }}</div>
                            </x-table.td>
                            <x-table.td class="whitespace-nowrap text-sm text-slate-700">
                                {{ $project->leader->name ?? '-' }}
                            </x-table.td>
                            <x-table.td class="whitespace-nowrap">
                                @if($isLeader)
                                    <x-badge color="indigo">Ketua Tim</x-badge>
                                @else
                                    <x-badge color="emerald">Anggota</x-badge>
                                @endif
                            </x-table.td>
                            <x-table.td class="whitespace-nowrap">
                                @php
                                    $statusColor = match ($project->status) {
                                        'On Progress' => 'amber-solid',
                                        'Completed' => 'green-solid',
                                        default => 'slate-solid',
                                    };
                                @endphp
                                <x-badge :color="$statusColor" :text="$project->status === 'Completed' ? 'Selesai' : ($project->status ?? 'Draft')" />
                            </x-table.td>
                            <x-table.td class="whitespace-nowrap text-sm text-slate-600 tabular-nums">
                                {{ $project->start_date?->format('d M Y') }} s/d {{ $project->end_date?->format('d M Y') }}
                            </x-table.td>
                            <x-table.td align="center" class="whitespace-nowrap">
                                @if ($canView)
                                    <a href="{{ route('user.kalkulator.project', $project->id) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="min-h-[44px] sm:min-h-[36px] inline-flex items-center gap-1.5 px-3 py-1.5 {{ $canEdit ? 'bg-[#0B5CFF] hover:bg-[#094EE0] text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200' }} rounded-lg text-xs sm:text-sm font-medium transition-colors">
                                        @if ($canEdit)
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            <span>Kelola Proyeksi</span>
                                        @else
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            <span>Lihat Proyeksi</span>
                                        @endif
                                    </a>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 text-slate-600 border border-slate-200 rounded-lg text-xs font-medium cursor-not-allowed">
                                        Belum Aktif
                                    </span>
                                @endif
                            </x-table.td>
                        </tr>
                    @empty
                        <tr>
                            <x-table.td colspan="7" class="py-12 text-center">
                                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center" aria-hidden="true">
                                    <i class="fas fa-users text-lg"></i>
                                </div>
                                <p class="text-sm font-semibold text-slate-800">Belum ada proyek tim kerja</p>
                                <p class="text-xs sm:text-sm text-slate-600 mt-1">Anda belum tergabung dalam proyek tim kerja mana pun. Anda tetap dapat menggunakan Mesin RTK Makro melalui tombol di atas.</p>
                            </x-table.td>
                        </tr>
                    @endforelse
                </tbody>
            </x-table.table>
        </div>
    </div>
</x-dashboard::layouts.dashboard>
