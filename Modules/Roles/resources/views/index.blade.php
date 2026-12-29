<x-dashboard::layouts.dashboard title="Manajemen Role SIRENATA">
    <div class="w-full px-0 py-2 sm:px-8 sm:py-6 lg:px-10 xl:px-12 max-w-full mx-auto space-y-5"
         x-data="{ openCreateModal: {{ $errors->any() ? 'true' : 'false' }} }">

        {{-- Header --}}
        <div class="px-4 sm:px-0 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-medium text-slate-900 tracking-tight"
                    style="font-family: 'Oswald', sans-serif;">
                    Manajemen Role SIRENATA
                </h1>
                <p class="text-sm text-slate-600 mt-1 max-w-2xl">
                    Kelola role internal SIRENATA beserta hak akses (permission) pada setiap modul.
                </p>
            </div>

            <button type="button" @click="openCreateModal = true"
                class="inline-flex items-center justify-center gap-2 min-h-[40px] px-4 py-2 rounded-lg bg-[#0B5CFF] hover:bg-[#094EE0] text-white text-sm font-semibold transition-colors shrink-0 cursor-pointer">
                <i class="fas fa-plus text-xs" aria-hidden="true"></i>
                <span>Tambah Role</span>
            </button>
        </div>

        <x-dashboard::filter-card
            title="Daftar Role"
            :total="$roles->total() . ' Role'"
            :resetUrl="route('super-admin.roles.index')">

            <x-slot name="filter_inputs">
                <div class="flex-1 min-w-[240px] w-full">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Pencarian</label>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none" aria-hidden="true"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama role..."
                            class="w-full min-h-[40px] pl-9 pr-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-[#0B5CFF] focus:border-[#0B5CFF]">
                    </div>
                </div>

                <div class="w-full sm:w-40">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Urutan</label>
                    <select name="orderBy" onchange="this.form.submit()"
                        class="w-full min-h-[40px] px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:ring-1 focus:ring-[#0B5CFF] focus:border-[#0B5CFF]">
                        <option value="desc" @selected(request('orderBy', 'desc') === 'desc')>Terbaru</option>
                        <option value="asc" @selected(request('orderBy') === 'asc')>Terlama</option>
                    </select>
                </div>

                <div class="w-full sm:w-28">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Tampilkan</label>
                    <select name="per_page" onchange="this.form.submit()"
                        class="w-full min-h-[40px] px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 tabular-nums focus:outline-none focus:ring-1 focus:ring-[#0B5CFF] focus:border-[#0B5CFF]">
                        @foreach ([10, 20, 50, 100] as $page)
                            <option value="{{ $page }}" @selected((int) request('per_page', 10) === $page)>
                                {{ $page }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </x-slot>

            <x-table.table plain>
                <thead>
                    <tr>
                        <x-table.th class="w-16 text-center">No.</x-table.th>
                        <x-table.th>Nama Role</x-table.th>
                        <x-table.th align="center" class="w-24">Aksi</x-table.th>
                    </tr>
                </thead>

                <tbody id="admin-table-body" class="divide-y divide-slate-200 bg-white">
                    @forelse ($roles as $key => $role)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <x-table.td align="center">
                                <span class="text-sm text-slate-400 tabular-nums">{{ $key + $roles->firstItem() }}</span>
                            </x-table.td>
                            <x-table.td>
                                <span class="text-[15px] font-semibold text-slate-900">{{ $role->name }}</span>
                            </x-table.td>
                            <x-table.td align="center">
                                <x-table.action>
                                    <li>
                                        <a href="{{ route('super-admin.roles.edit', $role->uuid) }}"
                                            class="inline-flex items-center w-full px-2.5 py-2 hover:bg-slate-100 rounded-md text-sm text-slate-700 text-left">
                                            Ubah &amp; Hak Akses
                                        </a>
                                    </li>
                                    <li class="mt-1 pt-1 border-t border-slate-100">
                                        <div class="inline-flex items-center w-full px-2.5 py-2 hover:bg-rose-50 rounded-md">
                                            <x-modal-delete :id="$role->uuid" message="Apakah Anda yakin ingin menghapus role ini?"
                                                :item-name="$role->name" buttonText="Hapus" buttonClass="w-full text-left text-sm text-rose-600 outline-none cursor-pointer" :route="route('super-admin.roles.destroy', $role->uuid)" />
                                        </div>
                                    </li>
                                </x-table.action>
                            </x-table.td>
                        </tr>
                    @empty
                        <tr>
                            <x-table.td colspan="3" align="center" class="py-12">
                                <p class="text-sm font-medium text-slate-600">Tidak ada data role.</p>
                            </x-table.td>
                        </tr>
                    @endforelse
                </tbody>
            </x-table.table>

            @if ($roles->hasPages())
                <div class="px-5 py-4 border-t border-slate-200">
                    {{ $roles->links() }}
                </div>
            @endif
        </x-dashboard::filter-card>

        {{-- Modal Tambah Role --}}
        <template x-teleport="body">
            <template x-if="openCreateModal">
                <div class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="openCreateModal = false">
                    <div class="absolute inset-0 bg-slate-900/50 transition-opacity" @click="openCreateModal = false"></div>

                    <div class="relative w-full max-w-md p-6 bg-white border border-slate-200 rounded-xl shadow-xl z-10">
                        <button type="button" @click="openCreateModal = false" aria-label="Tutup modal"
                            class="absolute top-4 end-4 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg w-8 h-8 inline-flex items-center justify-center transition-colors cursor-pointer">
                            <i class="fas fa-times text-sm" aria-hidden="true"></i>
                        </button>

                        <div class="mb-5">
                            <h3 class="text-lg font-semibold text-slate-900">Tambah Role Baru</h3>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1">Buat role internal baru untuk sistem SIRENATA.</p>
                        </div>

                        <form action="{{ route('super-admin.roles.store') }}" method="POST" class="space-y-5">
                            @csrf

                            <x-form.input name="name" id="modal_role_name" label="Nama Role" value="{{ old('name') }}" required autofocus placeholder="Contoh: auditor-pusat" />

                            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                                <button type="button" @click="openCreateModal = false"
                                    class="min-h-[38px] px-4 py-2 rounded-lg text-sm font-medium text-slate-600 bg-white hover:bg-slate-50 border border-slate-300 transition-colors cursor-pointer">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="min-h-[38px] px-4 py-2 rounded-lg text-sm font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] transition-colors cursor-pointer">
                                    Simpan Role
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>
        </template>
    </div>
</x-dashboard::layouts.dashboard>
