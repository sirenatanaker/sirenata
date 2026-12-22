<x-dashboard::layouts.dashboard title="SIRENATA : Rekapitulasi SDM Provinsi">
    <div class="px-4 py-5 sm:px-8 sm:py-7 lg:px-10 space-y-5">
        <x-flash-message />

        <x-dashboard::filter-card
            title="Rekapitulasi SDM Provinsi"
            :total="$data->total() . ' Provinsi'"
            :resetUrl="route('admin-pusat.rekapitulasi.index')">

            <x-slot name="filter_inputs">
                <div class="w-full sm:w-44">
                    <label for="rekapProvPerPage" class="block text-xs font-medium text-slate-600 mb-1">
                        Data per Halaman
                    </label>
                    <select id="rekapProvPerPage" name="per_page"
                        class="px-3 py-2.5 w-full rounded-lg border border-slate-300 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF]">
                        @foreach ([10, 20, 50, 100] as $page)
                            <option value="{{ $page }}" @selected(request('per_page') == $page)>
                                {{ $page }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex-1 min-w-[240px] w-full">
                    <label for="rekapProvSearch" class="block text-xs font-medium text-slate-600 mb-1">
                        Pencarian
                    </label>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none" aria-hidden="true"></i>
                        <input id="rekapProvSearch" type="search" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama provinsi..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF]">
                    </div>
                </div>
            </x-slot>

            <x-table.table plain>
                <thead>
                    <tr>
                        <x-table.th class="w-16">No.</x-table.th>
                        <x-table.th>Nama Provinsi</x-table.th>
                        <x-table.th>Jumlah User</x-table.th>
                        <x-table.th align="center" class="w-24">Aksi</x-table.th>
                    </tr>
                </thead>

                <tbody id="admin-table-body" class="divide-y divide-slate-200">
                    @forelse ($data as $key => $item)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <x-table.td>
                                <span class="text-sm font-medium text-slate-600 tabular-nums">{{ $key + $data->firstItem() }}</span>
                            </x-table.td>
                            <x-table.td>
                                <span class="text-[15px] font-semibold text-slate-900">{{ $item->name }}</span>
                            </x-table.td>
                            <x-table.td>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[13px] font-semibold bg-slate-100 text-slate-800 border border-slate-200 tabular-nums whitespace-nowrap">
                                    {{ number_format((int) $item->total_users, 0, ',', '.') }} User
                                </span>
                            </x-table.td>
                            <x-table.td align="center">
                                <x-table.action>
                                    <li>
                                        <a href="{{ route('admin-pusat.rekapitulasi.kab-kota', $item->code) }}"
                                            class="flex items-center gap-2.5 w-full px-2.5 py-2 rounded-md text-sm text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition-colors whitespace-nowrap">
                                            <i class="fas fa-city w-4 text-center text-[#0B5CFF] text-xs" aria-hidden="true"></i>
                                            <span>Rekapitulasi Kab/Kota</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin-pusat.rekapitulasi.rekap-user-province', $item->code) }}"
                                            class="flex items-center gap-2.5 w-full px-2.5 py-2 rounded-md text-sm text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition-colors whitespace-nowrap">
                                            <i class="fas fa-users w-4 text-center text-slate-500 text-xs" aria-hidden="true"></i>
                                            <span>Rekapitulasi User</span>
                                        </a>
                                    </li>
                                </x-table.action>
                            </x-table.td>
                        </tr>
                    @empty
                        <tr>
                            <x-table.td colspan="4" align="center" class="py-12">
                                <p class="text-sm font-medium text-slate-600">Tidak ada data rekapitulasi provinsi yang ditemukan.</p>
                            </x-table.td>
                        </tr>
                    @endforelse
                </tbody>
            </x-table.table>

            <div class="px-5 py-4 border-t border-slate-200">
                {{ $data->links() }}
            </div>
        </x-dashboard::filter-card>
    </div>
</x-dashboard::layouts.dashboard>
