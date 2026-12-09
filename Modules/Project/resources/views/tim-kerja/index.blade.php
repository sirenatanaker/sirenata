<x-dashboard::layouts.dashboard title="Tim Kerja | SIRENATA">
    <div class="p-2 sm:p-6">
        <x-breadcrumb :items="[['label' => 'Tim Kerja']]" />

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-bold text-gray-900">Proyek Saya</h2>
            </div>

            <x-table.table :plain="true">
                <thead class="bg-gray-50">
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
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($projects as $index => $project)
                        @php
                            $currentUser = auth()->user();
                            $isLeader = $project->isLeader($currentUser);
                            $canView = $project->canViewProjection($currentUser);
                            $canEdit = $project->canEditProjection($currentUser);
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <x-table.td class="whitespace-nowrap text-sm text-gray-500">{{ $index + 1 }}</x-table.td>
                            <x-table.td class="whitespace-nowrap">
                                <div class="text-sm font-semibold text-gray-900">{{ $project->name }}</div>
                                <div class="text-xs text-gray-400">{{ $project->type }}</div>
                            </x-table.td>
                            <x-table.td class="whitespace-nowrap text-sm text-gray-700">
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
                            <x-table.td class="whitespace-nowrap text-sm text-gray-500">
                                {{ $project->start_date?->format('d M Y') }} — {{ $project->end_date?->format('d M Y') }}
                            </x-table.td>
                            <x-table.td align="center" class="whitespace-nowrap">
                                @if ($canView)
                                    <a href="{{ route('user.kalkulator.project', $project->id) }}"
                                       target="_blank"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 {{ $canEdit ? 'bg-blue-600 hover:bg-blue-700 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200' }} rounded-lg text-xs sm:text-sm font-medium transition-colors">
                                        @if ($canEdit)
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Kelola Proyeksi
                                        @else
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            Lihat Proyeksi
                                        @endif
                                    </a>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-50 text-slate-400 border border-slate-200 rounded-lg text-xs font-medium cursor-not-allowed">
                                        Belum Aktif
                                    </span>
                                @endif
                            </x-table.td>
                        </tr>
                    @empty
                        <tr>
                            <x-table.td colspan="7" class="py-12 text-center">
                                <div class="text-4xl mb-3">📋</div>
                                <p class="text-sm text-gray-500">Anda belum tergabung dalam proyek manapun.</p>
                            </x-table.td>
                        </tr>
                    @endforelse
                </tbody>
            </x-table.table>
        </div>
    </div>
</x-dashboard::layouts.dashboard>
