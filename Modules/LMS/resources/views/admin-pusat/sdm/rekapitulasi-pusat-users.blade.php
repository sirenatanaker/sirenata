<x-dashboard::layouts.dashboard :title="'SIRENATA : Rekapitulasi User ' . $instansi">
    <div class="px-4 py-5 sm:px-8 sm:py-7 lg:px-10 space-y-5">
        <x-breadcrumb :show-home="false" :items="[
            ['label' => 'Rekapitulasi SDM Pusat', 'url' => route('admin-pusat.rekapitulasi.pusat')],
            ['label' => $instansi],
        ]" />

        <x-flash-message />

        <x-dashboard::filter-card
            :title="'User & Progres Kursus: ' . $instansi"
            :total="$data->total() . ' Data'"
            :resetUrl="route('admin-pusat.rekapitulasi.pusat.users', $instansi)">

            <x-slot name="actions">
                <x-button :href="route('admin-pusat.rekapitulasi.pusat.users.export', $instansi) . '?' . http_build_query(request()->only(['search', 'course_id']))"
                    variant="success" size="md" icon="fas fa-download">
                    <span class="hidden sm:inline">Ekspor</span>
                </x-button>
            </x-slot>

            <x-slot name="filter_inputs">
                <div class="w-full sm:w-40">
                    <label for="userPusatPerPage" class="block text-xs font-medium text-slate-600 mb-1">
                        Data per Halaman
                    </label>
                    <select id="userPusatPerPage" name="per_page"
                        class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF]">
                        @foreach ([10, 20, 50, 100] as $page)
                            <option value="{{ $page }}" @selected(request('per_page') == $page)>
                                {{ $page }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="w-full sm:w-64">
                    <label for="userPusatCourse" class="block text-xs font-medium text-slate-600 mb-1">
                        Filter Kursus
                    </label>
                    <select id="userPusatCourse" name="course_id"
                        class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF]">
                        <option value="">Semua Kursus</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected(request('course_id') == $course->id)>
                                {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex-1 min-w-[240px] w-full">
                    <label for="userPusatSearch" class="block text-xs font-medium text-slate-600 mb-1">
                        Pencarian
                    </label>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none" aria-hidden="true"></i>
                        <input id="userPusatSearch" type="search" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama user..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF]">
                    </div>
                </div>
            </x-slot>

            <x-table.table plain>
                <thead>
                    <tr>
                        <x-table.th class="w-14">No.</x-table.th>
                        <x-table.th>Nama Lengkap</x-table.th>
                        <x-table.th>Kursus</x-table.th>
                        <x-table.th>Instansi</x-table.th>
                        <x-table.th>Progres</x-table.th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($data as $key => $row)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <x-table.td>
                                <span class="text-sm font-medium text-slate-600 tabular-nums">{{ $data->firstItem() + $key }}</span>
                            </x-table.td>
                            <x-table.td>
                                <div class="space-y-0.5">
                                    <span class="block text-[15px] font-semibold text-slate-900">{{ $row->user_full_name ?? $row->user_name }}</span>
                                    @if (!empty($row->user_name) && ($row->user_full_name ?? null) && $row->user_full_name !== $row->user_name)
                                        <span class="block text-[13px] text-slate-500">{{ $row->user_name }}</span>
                                    @endif
                                </div>
                            </x-table.td>
                            <x-table.td>
                                <span class="text-sm text-slate-800 leading-snug">{{ $row->course_name }}</span>
                            </x-table.td>
                            <x-table.td>
                                <span class="text-sm text-slate-700 leading-snug">{{ $row->instansi ?: '-' }}</span>
                            </x-table.td>
                            <x-table.td>
                                <x-lms::enrollment.progress-status :status="$row->status ?? 'enrolled'" :progress="$row->progress ?? 0" />
                            </x-table.td>
                        </tr>
                    @empty
                        <tr>
                            <x-table.td colspan="5" align="center" class="py-12">
                                <p class="text-sm font-medium text-slate-600">Tidak ada data user untuk instansi ini.</p>
                            </x-table.td>
                        </tr>
                    @endforelse
                </tbody>
            </x-table.table>

            <div class="px-5 py-4 border-t border-slate-200">
                {{ $data->withQueryString()->links() }}
            </div>
        </x-dashboard::filter-card>
    </div>
</x-dashboard::layouts.dashboard>
