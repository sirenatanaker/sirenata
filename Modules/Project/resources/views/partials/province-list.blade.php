<div class="bg-white rounded-xl border border-slate-200 overflow-hidden"
    x-data="{
        search: '',
        matches(name) {
            return !this.search.trim() || name.toLowerCase().includes(this.search.trim().toLowerCase());
        }
    }">
    <div class="px-5 py-4 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-semibold text-slate-900">Proyek Daerah per Provinsi</h2>
            <p class="text-sm text-slate-600 mt-0.5 tabular-nums">
                {{ $provinceList->count() }} wilayah provinsi
                <span class="mx-1.5 text-slate-300" aria-hidden="true">|</span>
                {{ number_format($regionalTotal, 0, ',', '.') }} total proyek
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <div class="relative w-full sm:w-64">
                <label for="provinceSearchInput" class="sr-only">Cari nama provinsi</label>
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none" aria-hidden="true"></i>
                <input id="provinceSearchInput" type="search" x-model="search"
                    placeholder="Cari nama provinsi..."
                    class="w-full pl-8 pr-3 py-2 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF] transition-colors">
            </div>

            @include('project::partials.regional-workflow-modal')

            <x-button :href="route('admin-pusat.project.export') . '?' . http_build_query(['type' => 'daerah'])"
                variant="success" icon="fas fa-download" title="Ekspor Data">
                <span class="hidden sm:inline">Ekspor</span>
            </x-button>
        </div>
    </div>

        @if ($provinceList->isNotEmpty())
            <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach ($provinceList as $prov)
                    @php
                        $compositionParts = [];
                        if ($prov['provinsi_count'] > 0) {
                            $compositionParts[] = $prov['provinsi_count'] . ' Provinsi';
                        }
                        if ($prov['kab_kota_count'] > 0) {
                            $compositionParts[] = $prov['kab_kota_count'] . ' Kab/Kota';
                        }
                    @endphp
                    <a href="{{ route($routePrefix . 'index', ['type' => 'daerah', 'province' => $prov['code']]) }}"
                        x-show="matches(@js($prov['name']))"
                        class="group flex items-center justify-between gap-4 p-4 rounded-xl border border-slate-200 bg-white hover:border-[#0B5CFF]/50 hover:bg-slate-50/70 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/30 transition-colors">
                        <div class="min-w-0 flex-1 space-y-2">
                            <div>
                                <span class="block text-[15px] font-semibold text-slate-900 group-hover:text-[#13416B] truncate transition-colors">
                                    {{ $prov['name'] }}
                                </span>
                                @if (!empty($compositionParts))
                                    <p class="text-[13px] text-slate-500 mt-0.5 tabular-nums">
                                        {!! implode('<span class="mx-1.5 text-slate-300" aria-hidden="true">|</span>', array_map('e', $compositionParts)) !!}
                                    </p>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5">
                                @if ($prov['draft_count'] > 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-amber-500 text-white tabular-nums">
                                        {{ $prov['draft_count'] }} Menunggu Persetujuan
                                    </span>
                                @endif
                                @if ($prov['expired_count'] > 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-rose-600 text-white tabular-nums">
                                        {{ $prov['expired_count'] }} Kedaluwarsa
                                    </span>
                                @endif
                                @if ($prov['waiting_team_count'] > 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-sky-600 text-white tabular-nums">
                                        {{ $prov['waiting_team_count'] }} Menunggu Tim
                                    </span>
                                @endif
                                @if ($prov['on_progress_count'] > 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-blue-600 text-white tabular-nums">
                                        {{ $prov['on_progress_count'] }} On Progress
                                    </span>
                                @endif
                                @if ($prov['completed_count'] > 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-emerald-600 text-white tabular-nums">
                                        {{ $prov['completed_count'] }} Selesai
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-3 shrink-0">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[13px] font-semibold bg-slate-100 text-slate-800 border border-slate-200 tabular-nums whitespace-nowrap">
                                {{ $prov['total'] }} Proyek
                            </span>
                            <i class="fas fa-chevron-right text-xs text-slate-400 group-hover:text-[#0B5CFF] transition-colors" aria-hidden="true"></i>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="py-14 px-6 text-center">
                <p class="text-sm font-semibold text-slate-800">Belum ada proyek daerah yang terdaftar.</p>
                <p class="text-xs text-slate-500 mt-1">Usulan proyek dari Admin Provinsi maupun Kab/Kota akan muncul di sini berdasarkan wilayah provinsinya.</p>
            </div>
        @endif
</div>
