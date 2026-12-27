<x-dashboard::layouts.dashboard title="Manajemen Instansi (Daerah)">
    <div class="p-2 sm:p-6">
        <!-- Breadcrumb Navigation -->
        <x-breadcrumb :items="[['label' => 'Instansi']]" />

        <x-dashboard::filter-card
            title="Daftar Instansi"
            :total="$institutions->total() . ' Instansi'"
            :resetUrl="route('super-admin.instansi.index')">

            <x-slot name="actions">
                <div class="flex items-center gap-2 flex-wrap">
                    <button type="button"
                            x-data
                            @click="$dispatch('open-modal', 'generate-instansi')"
                            class="inline-flex items-center gap-1.5 min-h-[36px] px-3.5 py-2 rounded-lg text-xs sm:text-sm font-semibold text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 transition-colors cursor-pointer">
                        <i class="fas fa-layer-group text-xs text-slate-500"></i>
                        <span class="hidden sm:inline">Generate dari Wilayah</span>
                        <span class="sm:hidden">Generate</span>
                    </button>

                    <x-button type="button" x-data @click="$dispatch('open-modal', 'create-instansi')" size="sm" icon="fas fa-plus">
                        <span class="hidden sm:inline">Tambah Instansi</span>
                        <span class="sm:hidden">Tambah</span>
                    </x-button>
                </div>
            </x-slot>

            <x-slot name="filter_inputs">
                <!-- Search -->
                <div class="flex-1 min-w-[240px] w-full">
                    <label class="block text-xs font-medium text-slate-500 mb-1">
                        Pencarian
                    </label>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama instansi..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>

                <!-- Filter Tingkat Wilayah -->
                <div class="w-full sm:w-52">
                    <label class="block text-xs font-medium text-slate-500 mb-1">
                        Tingkat Wilayah
                    </label>
                    <select name="level" onchange="this.form.submit()"
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="" @selected($level === '')>Semua Tingkat</option>
                        <option value="province" @selected($level === 'province')>Tingkat Provinsi</option>
                        <option value="regency" @selected($level === 'regency')>Tingkat Kab/Kota</option>
                    </select>
                </div>
            </x-slot>

            <x-table.table plain>
                <thead>
                    <tr>
                        <x-table.th align="center" class="w-12">No</x-table.th>
                        <x-table.th>Nama Dinas / Instansi</x-table.th>
                        <x-table.th>Kategori Wilayah</x-table.th>
                        <x-table.th align="center" class="w-40">Tanggal Dibuat</x-table.th>
                        <x-table.th align="center" class="w-32">Status</x-table.th>
                        <x-table.th align="center" class="w-24">Aksi</x-table.th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($institutions as $key => $instansi)
                        <tr class="hover:bg-slate-50 transition">
                            <x-table.td align="center">
                                <p class="text-slate-600 tabular-nums">{{ $key + $institutions->firstItem() }}</p>
                            </x-table.td>
                            <x-table.td>
                                <div class="text-sm font-semibold text-slate-900">{{ $instansi->name }}</div>
                                @if ($instansi->province || $instansi->regency)
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        {{ $instansi->regency ? ($instansi->regency->name . ' · ') : '' }}{{ $instansi->province?->name ?? '' }}
                                    </div>
                                @endif
                            </x-table.td>
                            <x-table.td>
                                @if(empty($instansi->regency_code))
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 text-[#1D4E89]">
                                        Tingkat Provinsi
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-amber-50 text-amber-700">
                                        Tingkat Kab/Kota
                                    </span>
                                @endif
                            </x-table.td>
                            <x-table.td align="center">
                                <p class="text-slate-600 tabular-nums">{{ $instansi->created_at ? $instansi->created_at->format('d M Y H:i') : '-' }}</p>
                            </x-table.td>
                            <x-table.td align="center">
                                @if($instansi->is_active)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-slate-100 text-slate-500">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </x-table.td>
                            <x-table.td align="center">
                                <x-table.action>
                                    <li>
                                        <button type="button" x-data @click="$dispatch('open-modal', 'edit-instansi-{{ $instansi->id }}')"
                                            class="inline-flex items-center w-full p-2 hover:bg-slate-100 rounded text-amber-600 cursor-pointer text-left">Ubah</button>
                                    </li>
                                    <li>
                                        <form action="{{ route('super-admin.instansi.toggle-status', $instansi->id) }}" method="POST" class="w-full">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex items-center w-full p-2 hover:bg-slate-100 rounded text-slate-600 text-left cursor-pointer">
                                                {{ $instansi->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </li>
                                    <li>
                                        <div class="inline-flex items-center w-full p-2 hover:bg-slate-100 rounded">
                                            <x-modal-delete :id="'delete-instansi-' . $instansi->id" message="Apakah Anda yakin ingin menghapus instansi ini?"
                                                :item-name="$instansi->name" buttonText="Hapus" buttonClass="w-full text-left text-red-600 outline-none cursor-pointer" :route="route('super-admin.instansi.destroy', $instansi->id)" />
                                        </div>
                                    </li>
                                </x-table.action>
                            </x-table.td>
                        </tr>

                        <x-modal name="edit-instansi-{{ $instansi->id }}" title="Edit Instansi">
                            <form action="{{ route('super-admin.instansi.update', $instansi->id) }}" method="POST" class="space-y-4 text-left">
                                @csrf
                                @method('PUT')

                                <x-form.input name="name" id="name-{{ $instansi->id }}" label="Nama Dinas / Instansi (Daerah)" value="{{ old('name', $instansi->name) }}" required placeholder="Contoh: Dinas Tenaga Kerja dan Transmigrasi Provinsi Jawa Barat" />

                                <div class="flex items-center">
                                    <input type="checkbox" name="is_active" id="is_active-{{ $instansi->id }}" value="1"
                                        {{ $instansi->is_active ? 'checked' : '' }}
                                        class="h-4 w-4 text-[#0B5CFF] focus:ring-[#0B5CFF] border-gray-300 rounded">
                                    <label for="is_active-{{ $instansi->id }}" class="ml-2 block text-sm text-gray-900 cursor-pointer">
                                        Status Aktif
                                    </label>
                                </div>
                                <p class="text-xs text-gray-500 -mt-2 ml-6">Jika tidak aktif, instansi ini tidak akan muncul di pilihan registrasi user.</p>

                                <div class="mt-6 flex justify-end gap-2 border-t border-slate-100 pt-4">
                                    <x-button type="button" @click="show = false" variant="white">
                                        Batal
                                    </x-button>
                                    <x-button type="submit">
                                        Simpan Perubahan
                                    </x-button>
                                </div>
                            </form>
                        </x-modal>
                    @empty
                        <tr>
                            <x-table.td colspan="6" align="center" class="py-10">
                                <p class="text-sm font-semibold text-slate-700">Belum ada data instansi daerah.</p>
                                <p class="text-xs text-slate-400 mt-1">Gunakan tombol "Generate dari Wilayah" atau "Tambah Instansi" untuk mulai mengisi data.</p>
                            </x-table.td>
                        </tr>
                    @endforelse
                </tbody>
            </x-table.table>

            <div class="p-4 border-t border-gray-200">
                {{ $institutions->links() }}
            </div>
        </x-dashboard::filter-card>
    </div>

    {{-- Modal Generate Otomatis dari Data Wilayah (Provinsi & Kab/Kota) --}}
    <x-modal name="generate-instansi" title="Generate Instansi Daerah dari Data Wilayah">
        <form action="{{ route('super-admin.instansi.generate') }}" method="POST"
              x-data="{ submitting: false }"
              @submit="submitting = true"
              class="space-y-4">
            @csrf

            @if ($provincesCount === 0)
                <div class="p-3.5 rounded-lg bg-amber-50 border border-amber-200 text-xs sm:text-sm text-amber-900 space-y-1.5">
                    <p class="font-semibold">Data Wilayah masih kosong.</p>
                    <p>Sinkronkan daftar Provinsi &amp; Kabupaten/Kota terlebih dahulu di menu <a href="{{ route('super-admin.wilayah.index') }}" class="font-semibold text-[#0B5CFF] underline">Data Wilayah (API BPS)</a>.</p>
                </div>
            @else
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed tabular-nums">
                    Data wilayah tersedia: <strong class="font-semibold text-slate-900">{{ $provincesCount }} Provinsi</strong> dan <strong class="font-semibold text-slate-900">{{ $regenciesCount }} Kabupaten/Kota</strong>.
                    Entri wilayah yang sudah ada atau sudah Anda ubah namanya <strong>tidak akan ditimpa</strong>.
                </p>

                <div>
                    <label for="gen_prefix" class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5">
                        Awalan Nama Dinas <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="gen_prefix" name="prefix" value="Dinas Tenaga Kerja" required maxlength="120"
                           placeholder="Contoh: Dinas Tenaga Kerja"
                           class="w-full min-h-[40px] px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0B5CFF] focus:ring-1 focus:ring-[#0B5CFF] outline-none">
                    <p class="text-xs text-slate-500 mt-1">
                        Contoh hasil: <em>Dinas Tenaga Kerja Provinsi Jawa Barat</em>, <em>Dinas Tenaga Kerja Kota Bandung</em>.
                    </p>
                </div>

                <div>
                    <label for="gen_scope" class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5">
                        Cakupan Wilayah <span class="text-rose-500">*</span>
                    </label>
                    <select id="gen_scope" name="scope"
                            class="w-full min-h-[40px] px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-sm focus:border-[#0B5CFF] focus:ring-1 focus:ring-[#0B5CFF] outline-none">
                        <option value="all">Semua (Provinsi &amp; Kabupaten/Kota)</option>
                        <option value="province">Tingkat Provinsi Saja ({{ $provincesCount }})</option>
                        <option value="regency">Tingkat Kabupaten/Kota Saja ({{ $regenciesCount }})</option>
                    </select>
                </div>
            @endif

            <div class="mt-6 flex justify-end gap-2 border-t border-slate-100 pt-4">
                <button type="button" @click="show = false"
                        class="min-h-[38px] px-4 py-2 rounded-lg text-xs sm:text-sm font-medium text-slate-600 bg-white hover:bg-slate-50 border border-slate-300 transition-colors cursor-pointer">
                    Batal
                </button>
                @if ($provincesCount > 0)
                    <button type="submit" :disabled="submitting"
                            class="inline-flex items-center gap-2 min-h-[38px] px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] disabled:opacity-60 transition-colors cursor-pointer">
                        <i class="fas fa-layer-group text-xs"></i>
                        <span x-text="submitting ? 'Memproses...' : 'Generate Sekarang'"></span>
                    </button>
                @endif
            </div>
        </form>
    </x-modal>

    <x-modal name="create-instansi" title="Tambah Instansi Baru">
        <form action="{{ route('super-admin.instansi.store') }}" method="POST" class="space-y-4">
            @csrf

            <x-form.input name="name" id="name" label="Nama Dinas / Instansi (Daerah)" value="{{ old('name') }}" required placeholder="Contoh: Dinas Tenaga Kerja Provinsi Jawa Timur" />

            <div class="flex items-center">
                <input type="checkbox" name="is_active" id="is_active" value="1" checked
                    class="h-4 w-4 text-[#0B5CFF] focus:ring-[#0B5CFF] border-gray-300 rounded">
                <label for="is_active" class="ml-2 block text-sm text-gray-900 cursor-pointer">
                    Status Aktif
                </label>
            </div>
            <p class="text-xs text-gray-500 -mt-2 ml-6">Jika tidak aktif, instansi ini tidak akan muncul di pilihan registrasi user.</p>

            <div class="mt-6 flex justify-end gap-2 border-t border-slate-100 pt-4">
                <x-button type="button" @click="show = false" variant="white">
                    Batal
                </x-button>
                <x-button type="submit">
                    Tambah Instansi
                </x-button>
            </div>
        </form>
    </x-modal>
</x-dashboard::layouts.dashboard>
