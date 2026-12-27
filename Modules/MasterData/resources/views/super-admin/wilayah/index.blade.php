<x-dashboard::layouts.dashboard title="Master Data Wilayah (API BPS) - Super Admin">
    <div class="w-full px-0 py-2 sm:px-8 sm:py-6 lg:px-10 xl:px-12 max-w-full mx-auto space-y-5">

        {{-- Breadcrumb --}}
        <nav class="flex px-4 sm:px-0" aria-label="Breadcrumb">
            <ol class="inline-flex items-center gap-1.5 text-sm">
                <li>
                    <span class="font-medium text-slate-500">Master Data</span>
                </li>
                <li class="inline-flex items-center gap-1.5">
                    <i class="fas fa-chevron-right text-[11px] text-slate-300"></i>
                    <span class="font-semibold text-slate-900">Data Wilayah</span>
                </li>
            </ol>
        </nav>

        {{-- Kartu Utama Master Data Wilayah --}}
        <div class="bg-white rounded-none sm:rounded-xl border-y border-x-0 sm:border border-slate-200 overflow-hidden">

            {{-- Header & Tombol Sinkronisasi WebAPI BPS --}}
            <div class="px-4 sm:px-6 py-5 border-b border-slate-200 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="space-y-1">
                    <h1 class="text-xl sm:text-2xl font-medium tracking-tight text-slate-900"
                        style="font-family: 'Oswald', sans-serif;">
                        Data Wilayah Indonesia
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-600 tabular-nums">
                        <strong class="font-semibold text-slate-900">{{ number_format($totalProvinces) }}</strong> Provinsi
                        <span class="text-slate-300 mx-1.5">·</span>
                        <strong class="font-semibold text-slate-900">{{ number_format($totalRegencies) }}</strong> Kabupaten/Kota
                        @if ($lastSyncedAt)
                            <span class="text-slate-300 mx-1.5">·</span>
                            <span>Terakhir sinkronisasi {{ \Illuminate\Support\Carbon::parse($lastSyncedAt)->translatedFormat('d M Y, H:i') }} WIB</span>
                        @else
                            <span class="text-slate-300 mx-1.5">·</span>
                            <span class="text-amber-700 font-medium">Belum pernah disinkronkan dari BPS</span>
                        @endif
                    </p>
                </div>

                <form action="{{ route('super-admin.wilayah.sync') }}" method="POST"
                      x-data="{ syncing: false }"
                      @submit="syncing = true"
                      class="shrink-0">
                    @csrf
                    <button type="submit"
                            :disabled="syncing"
                            class="inline-flex items-center justify-center gap-2 min-h-[42px] px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] disabled:opacity-60 disabled:cursor-wait transition-colors cursor-pointer">
                        <i class="fas fa-sync-alt text-xs" :class="{ 'fa-spin': syncing }"></i>
                        <span x-text="syncing ? 'Menyinkronkan dari BPS...' : 'Sinkronisasi dari API BPS'"></span>
                    </button>
                </form>
            </div>

            {{-- Peringatan jika BPS_API_KEY belum diisi di .env --}}
            @if (!$hasApiKey)
                <div class="px-4 sm:px-6 py-3.5 bg-amber-50/80 border-b border-amber-200/80 flex items-start gap-2.5 text-xs sm:text-sm text-amber-900">
                    <i class="fas fa-circle-info text-amber-600 mt-0.5 shrink-0"></i>
                    <p class="leading-relaxed">
                        <strong class="font-semibold">BPS_API_KEY belum diatur.</strong>
                        Tambahkan <code class="px-1.5 py-0.5 rounded bg-amber-100/80 font-mono text-xs">BPS_API_KEY=api_key_anda</code> pada file <code class="font-mono text-xs">.env</code>, lalu jalankan <code class="font-mono text-xs">php artisan config:clear</code> sebelum menekan tombol Sinkronisasi.
                    </p>
                </div>
            @endif

            {{-- Tab Switch: Provinsi vs Kabupaten/Kota --}}
            <div class="border-b border-slate-200 px-4 sm:px-6 flex items-center gap-6 bg-slate-50/50">
                <a href="{{ route('super-admin.wilayah.index', ['tab' => 'provinces']) }}"
                   class="py-3.5 text-sm font-semibold border-b-2 transition-colors {{ $tab === 'provinces' ? 'border-[#0B5CFF] text-[#0B5CFF]' : 'border-transparent text-slate-600 hover:text-slate-900' }}">
                    Provinsi <span class="ml-1 text-xs font-medium text-slate-400 tabular-nums">({{ $totalProvinces }})</span>
                </a>
                <a href="{{ route('super-admin.wilayah.index', ['tab' => 'regencies']) }}"
                   class="py-3.5 text-sm font-semibold border-b-2 transition-colors {{ $tab === 'regencies' ? 'border-[#0B5CFF] text-[#0B5CFF]' : 'border-transparent text-slate-600 hover:text-slate-900' }}">
                    Kabupaten &amp; Kota <span class="ml-1 text-xs font-medium text-slate-400 tabular-nums">({{ $totalRegencies }})</span>
                </a>
            </div>

            {{-- Filter & Pencarian --}}
            <form action="{{ route('super-admin.wilayah.index') }}" method="GET"
                  class="px-4 sm:px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                <input type="hidden" name="tab" value="{{ $tab }}">

                <div class="relative flex-1">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="{{ $tab === 'provinces' ? 'Cari nama atau kode provinsi...' : 'Cari nama atau kode kabupaten/kota...' }}"
                           class="w-full min-h-[40px] pl-9 pr-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0B5CFF] focus:ring-1 focus:ring-[#0B5CFF] outline-none">
                </div>

                @if ($tab === 'regencies')
                    <select name="province_code" onchange="this.form.submit()"
                            class="min-h-[40px] px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-sm focus:border-[#0B5CFF] focus:ring-1 focus:ring-[#0B5CFF] outline-none sm:w-64">
                        <option value="">Semua Provinsi</option>
                        @foreach ($allProvinces as $prov)
                            <option value="{{ $prov->code }}" @selected($provinceFilter === $prov->code)>
                                {{ $prov->code }} — {{ $prov->name }}
                            </option>
                        @endforeach
                    </select>
                @endif

                <div class="flex items-center gap-2 shrink-0">
                    @if ($search !== '' || $provinceFilter !== '')
                        <a href="{{ route('super-admin.wilayah.index', ['tab' => $tab]) }}"
                           class="inline-flex items-center justify-center min-h-[40px] px-4 py-2 rounded-lg text-sm font-medium text-slate-600 bg-white hover:bg-slate-50 border border-slate-300">
                            Reset
                        </a>
                    @endif
                    <button type="submit"
                            class="min-h-[40px] px-5 py-2 rounded-lg text-sm font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] transition-colors cursor-pointer">
                        Cari
                    </button>
                </div>
            </form>

            {{-- Tabel Data --}}
            <div class="overflow-x-auto">
                @if ($tab === 'provinces')
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600">
                                <th class="py-3 px-4 sm:px-6 w-14 text-center">No.</th>
                                <th class="py-3 px-4 w-28">Kode</th>
                                <th class="py-3 px-4 w-32">Kode BPS</th>
                                <th class="py-3 px-4">Nama Provinsi</th>
                                <th class="py-3 px-4 w-36 text-center">Jumlah Kab/Kota</th>
                                <th class="py-3 px-4 sm:px-6 w-44 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($provinces as $idx => $prov)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3.5 px-4 sm:px-6 text-center text-slate-400 tabular-nums">
                                        {{ $provinces->firstItem() + $idx }}
                                    </td>
                                    <td class="py-3.5 px-4 font-mono text-xs sm:text-sm font-semibold text-slate-900 tabular-nums">
                                        {{ $prov->code }}
                                    </td>
                                    <td class="py-3.5 px-4 font-mono text-xs sm:text-sm text-slate-600 tabular-nums">
                                        {{ $prov->bps_code }}
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold text-slate-900">
                                        {{ $prov->name }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center text-slate-700 tabular-nums">
                                        {{ $prov->regencies_count }}
                                    </td>
                                    <td class="py-3.5 px-4 sm:px-6 text-right">
                                        <a href="{{ route('super-admin.wilayah.index', ['tab' => 'regencies', 'province_code' => $prov->code]) }}"
                                           class="inline-flex items-center gap-1 text-xs sm:text-sm font-semibold text-[#0B5CFF] hover:underline">
                                            <span>Lihat Kab/Kota</span>
                                            <i class="fas fa-chevron-right text-[10px]"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-12 px-4 text-center text-slate-500 space-y-1">
                                        <p class="text-sm font-semibold text-slate-700">
                                            {{ $search !== '' ? 'Provinsi tidak ditemukan.' : 'Belum ada data provinsi di database lokal.' }}
                                        </p>
                                        <p class="text-xs text-slate-400">
                                            {{ $search !== '' ? 'Coba kata kunci pencarian lain.' : 'Klik tombol "Sinkronisasi dari API BPS" di kanan atas untuk menarik data wilayah.' }}
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @else
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600">
                                <th class="py-3 px-4 sm:px-6 w-14 text-center">No.</th>
                                <th class="py-3 px-4 w-28">Kode</th>
                                <th class="py-3 px-4 w-32">Kode BPS</th>
                                <th class="py-3 px-4">Nama Kabupaten / Kota</th>
                                <th class="py-3 px-4 sm:px-6">Provinsi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($regencies as $idx => $reg)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3.5 px-4 sm:px-6 text-center text-slate-400 tabular-nums">
                                        {{ $regencies->firstItem() + $idx }}
                                    </td>
                                    <td class="py-3.5 px-4 font-mono text-xs sm:text-sm font-semibold text-slate-900 tabular-nums">
                                        {{ $reg->code }}
                                    </td>
                                    <td class="py-3.5 px-4 font-mono text-xs sm:text-sm text-slate-600 tabular-nums">
                                        {{ $reg->bps_code }}
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold text-slate-900">
                                        {{ $reg->name }}
                                    </td>
                                    <td class="py-3.5 px-4 sm:px-6 text-slate-600">
                                        {{ $reg->province?->name ?? $reg->province_code }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 px-4 text-center text-slate-500 space-y-1">
                                        <p class="text-sm font-semibold text-slate-700">
                                            {{ ($search !== '' || $provinceFilter !== '') ? 'Kabupaten/Kota tidak ditemukan.' : 'Belum ada data kabupaten/kota di database lokal.' }}
                                        </p>
                                        <p class="text-xs text-slate-400">
                                            {{ ($search !== '' || $provinceFilter !== '') ? 'Coba ubah filter atau kata kunci pencarian.' : 'Klik tombol "Sinkronisasi dari API BPS" di kanan atas untuk menarik data wilayah.' }}
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @endif
            </div>

            {{-- Paginasi --}}
            @php $paginator = $tab === 'provinces' ? $provinces : $regencies; @endphp
            @if ($paginator && $paginator->hasPages())
                <div class="px-4 sm:px-6 py-4 border-t border-slate-200 bg-slate-50/40">
                    {{ $paginator->links() }}
                </div>
            @endif
        </div>

    </div>
</x-dashboard::layouts.dashboard>
