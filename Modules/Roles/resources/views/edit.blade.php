<x-dashboard::layouts.dashboard :title="'Ubah Role — ' . $role->name">
    <div class="w-full px-0 py-2 sm:px-8 sm:py-6 lg:px-10 xl:px-12 max-w-full mx-auto space-y-5">

        {{-- Header --}}
        <div class="px-4 sm:px-0 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-medium text-slate-900 tracking-tight"
                    style="font-family: 'Oswald', sans-serif;">
                    Ubah Role &amp; Hak Akses
                </h1>
                <p class="text-sm text-slate-600 mt-0.5">
                    Sesuaikan nama role dan daftar permission internal SIRENATA untuk <strong class="font-semibold text-slate-900">{{ $role->name }}</strong>.
                </p>
            </div>
            <a href="{{ route('super-admin.roles.index') }}"
                class="inline-flex items-center justify-center gap-2 min-h-[38px] px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-medium hover:bg-slate-50 transition-colors shrink-0 self-start sm:self-auto">
                <i class="fas fa-chevron-left text-xs text-slate-400" aria-hidden="true"></i>
                <span>Kembali</span>
            </a>
        </div>

        <div class="px-4 sm:px-0">
            <x-validation-errors />
        </div>

        <div class="bg-white rounded-none sm:rounded-xl border-y border-x-0 sm:border border-slate-200 overflow-hidden">
            <form action="{{ route('super-admin.roles.update', $role->uuid) }}" method="POST" class="divide-y divide-slate-200">
                @method('PUT')
                @csrf

                <section class="p-5 sm:p-7">
                    <div class="max-w-md">
                        <x-form.input name="name" label="Nama Role" value="{{ old('name', $role->name) }}" required placeholder="Masukkan nama role" />
                    </div>
                </section>

                <section class="p-5 sm:p-7 space-y-4" x-data="{
                    toggleAll(state) {
                        document.querySelectorAll('input[name=\'permissions[]\']')
                            .forEach(cb => cb.checked = state);
                    }
                }">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-base font-semibold text-slate-900">Hak Akses (Permission)</h2>
                            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Centang izin akses yang diberikan untuk role ini pada masing-masing modul.</p>
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <button type="button" @click="toggleAll(true)"
                                class="cursor-pointer font-semibold text-[#0B5CFF] hover:underline">
                                Pilih Semua
                            </button>
                            <span class="text-slate-300">|</span>
                            <button type="button" @click="toggleAll(false)"
                                class="cursor-pointer font-medium text-rose-600 hover:underline">
                                Kosongkan
                            </button>
                        </div>
                    </div>

                    <div class="border border-slate-200 rounded-lg overflow-x-auto">
                        <x-table.table plain>
                            <thead>
                                <tr>
                                    <x-table.th>Modul</x-table.th>
                                    <x-table.th align="center" class="w-24">Buat</x-table.th>
                                    <x-table.th align="center" class="w-24">Ubah</x-table.th>
                                    <x-table.th align="center" class="w-24">Lihat</x-table.th>
                                    <x-table.th align="center" class="w-24">Hapus</x-table.th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100 bg-white text-sm">
                                @foreach ($permissions as $module => $modulePermissions)
                                    <tr class="hover:bg-slate-50/70 transition-colors">
                                        <x-table.td>
                                            <span class="font-semibold text-slate-800 capitalize">{{ str_replace('-', ' ', $module) }}</span>
                                        </x-table.td>

                                        @foreach (['create', 'edit', 'view', 'delete'] as $action)
                                            @php
                                                $permissionName = $module . '-' . $action;
                                                $exists = $modulePermissions->firstWhere('name', $permissionName);
                                            @endphp

                                            <x-table.td align="center">
                                                @if ($exists)
                                                    <input type="checkbox" name="permissions[]"
                                                        value="{{ $permissionName }}"
                                                        class="w-4 h-4 rounded border-slate-300 text-[#0B5CFF] focus:ring-[#0B5CFF]/30 cursor-pointer"
                                                        {{ $role->hasPermissionTo($permissionName) ? 'checked' : '' }}>
                                                @else
                                                    <span class="text-slate-300">—</span>
                                                @endif
                                            </x-table.td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </x-table.table>
                    </div>
                </section>

                <div class="px-5 sm:px-7 py-4 bg-slate-50/60 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                    <a href="{{ route('super-admin.roles.index') }}"
                        class="inline-flex items-center justify-center min-h-[40px] px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-medium hover:bg-slate-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" id="btn-submit"
                        class="inline-flex items-center justify-center gap-2 min-h-[40px] px-5 py-2 rounded-lg bg-[#0B5CFF] hover:bg-[#094EE0] text-white text-sm font-semibold transition-colors cursor-pointer">
                        <i class="fas fa-check text-xs" aria-hidden="true"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-dashboard::layouts.dashboard>
