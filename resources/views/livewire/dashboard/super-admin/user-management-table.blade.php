<div x-data="{
    selected: [],
    toggleAll(ids) {
        this.selected.length === ids.length ?
            this.selected = [] :
            this.selected = ids.map(String)
    }
}"
x-on:bulk-cleared.window="selected = []"
x-on:submit.prevent="">

    @php
        $roleMeta = [
            'super-admin'    => ['label' => 'Super Admin', 'desc' => 'Akses penuh seluruh sistem', 'icon' => 'fas fa-user-shield'],
            'admin-pusat'    => ['label' => 'Pusat',       'desc' => 'Pengelola data tingkat pusat', 'icon' => 'fas fa-building-columns'],
            'admin-province' => ['label' => 'Provinsi',    'desc' => 'Pengelola data tingkat provinsi', 'icon' => 'fas fa-map-location-dot'],
            'admin-kab-kota' => ['label' => 'Kab/Kota',    'desc' => 'Pengelola data tingkat kabupaten/kota', 'icon' => 'fas fa-location-dot'],
            'user'           => ['label' => 'User',        'desc' => 'Peserta pembelajaran & layanan', 'icon' => 'fas fa-user'],
        ];
        $roleLabel = fn ($name) => $roleMeta[$name]['label'] ?? ucfirst(str_replace('-', ' ', $name));
        $sectorLabels = [
            'swasta'            => 'Swasta',
            'instansi-provinsi' => 'Instansi Provinsi',
            'instansi-kabkota'  => 'Instansi Kab/Kota',
            'lembaga-pusat'     => 'Lembaga Pusat',
        ];
        $tableTitle = 'Daftar ' . $roleLabel($selectedRole ?? '');
        if (! empty($selectedSector) && isset($sectorLabels[$selectedSector])) {
            $tableTitle .= ' — ' . $sectorLabels[$selectedSector];
        }
        $addButtonLabel = $selectedRole === 'super-admin'
            ? 'Tambah Super Admin'
            : 'Tambah Akun ' . $roleLabel($selectedRole ?? '');
    @endphp

    {{-- Breadcrumb --}}
    @if (!$selectedRole)
        <x-breadcrumb :show-home="false" :items="[['label' => 'Manajemen User']]" />
    @else
        <nav class="flex mb-4 sm:mb-5" aria-label="Breadcrumb">
            <ol class="inline-flex items-center gap-1.5 text-sm">
                <li>
                    <button type="button" wire:click="selectRole('')"
                        class="font-medium text-slate-500 hover:text-slate-900 transition-colors cursor-pointer">
                        Manajemen User
                    </button>
                </li>
                <li class="inline-flex items-center gap-1.5">
                    <i class="fas fa-chevron-right text-[11px] text-slate-300" aria-hidden="true"></i>
                    @if (! empty($selectedSector))
                        <button type="button" wire:click="selectSector('')"
                            class="font-medium text-slate-500 hover:text-slate-900 transition-colors cursor-pointer">
                            {{ $roleLabel($selectedRole) }}
                        </button>
                    @else
                        <span class="font-semibold text-slate-900">
                            {{ $roleLabel($selectedRole) }}
                        </span>
                    @endif
                </li>
                @if (! empty($selectedSector))
                    <li class="inline-flex items-center gap-1.5">
                        <i class="fas fa-chevron-right text-[11px] text-slate-300" aria-hidden="true"></i>
                        <span class="font-semibold text-slate-900">
                            {{ $sectorLabels[$selectedSector] }}
                        </span>
                    </li>
                @endif
            </ol>
        </nav>
    @endif

    {{-- STEP 0: PILIH TINGKATAN --}}
    @if (!$selectedRole)
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 space-y-5">
            <div>
                <h2 class="text-xl sm:text-2xl font-medium text-slate-900 tracking-tight"
                    style="font-family: 'Oswald', sans-serif;">
                    Pilih Tingkatan
                </h2>
                <p class="text-sm text-slate-500 mt-0.5">
                    Pilih tingkatan untuk melihat daftar usernya.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                @forelse ($roleOptions as $role)
                    <button type="button" wire:click="selectRole('{{ $role->name }}')"
                        class="group flex items-start justify-between gap-4 p-4 rounded-xl border border-slate-200 bg-white text-left cursor-pointer hover:border-[#0B5CFF] hover:bg-slate-50/60 transition-colors">
                        <div class="space-y-1 min-w-0">
                            <p class="text-base font-semibold text-slate-900 group-hover:text-[#0B5CFF] transition-colors">
                                {{ $roleLabel($role->name) }}
                            </p>
                            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                                {{ $roleMeta[$role->name]['desc'] ?? '' }}
                            </p>
                            <p class="text-xs font-semibold text-slate-700 pt-1 tabular-nums">
                                {{ number_format($role->users_count) }} akun
                            </p>
                        </div>
                        <i class="fas fa-chevron-right text-xs text-slate-300 group-hover:text-[#0B5CFF] mt-1 shrink-0 transition-colors" aria-hidden="true"></i>
                    </button>
                @empty
                    <p class="text-sm text-slate-500 col-span-full">Tingkatan tidak tersedia.</p>
                @endforelse
            </div>
        </div>
    @else
        {{-- STEP 0B (KHUSUS USER): PILIH SEKTOR --}}
        @if ($selectedRole === 'user' && empty($selectedSector))
            <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 space-y-5">
                <div>
                    <h2 class="text-xl sm:text-2xl font-medium text-slate-900 tracking-tight"
                        style="font-family: 'Oswald', sans-serif;">
                        Pilih Sektor
                    </h2>
                    <p class="text-sm text-slate-500 mt-0.5">
                        Pilih asal sektor user yang ingin dilihat.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                    @foreach ($sectorOptions as $option)
                        <button type="button" wire:click="selectSector('{{ $option['key'] }}')"
                            class="group flex items-start justify-between gap-3 p-4 rounded-xl border border-slate-200 bg-white text-left cursor-pointer hover:border-[#0B5CFF] hover:bg-slate-50/60 transition-colors">
                            <div class="space-y-1 min-w-0">
                                <p class="text-base font-semibold text-slate-900 group-hover:text-[#0B5CFF] transition-colors">
                                    {{ $option['label'] }}
                                </p>
                                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                                    {{ $option['desc'] }}
                                </p>
                                <p class="text-xs font-semibold text-slate-700 pt-1 tabular-nums">
                                    {{ number_format($option['count']) }} akun
                                </p>
                            </div>
                            <i class="fas fa-chevron-right text-xs text-slate-300 group-hover:text-[#0B5CFF] mt-1 shrink-0 transition-colors" aria-hidden="true"></i>
                        </button>
                    @endforeach
                </div>
            </div>
        @else
            {{-- DAFTAR USER (ANTI-AI-SLOP & RINGKAS) --}}
            <x-dashboard::filter-card
                title="{{ $tableTitle }}"
                density="compact"
                :total="number_format($users->total()) . ' akun'"
                :resetUrl="route('super-admin.user-management.index')">

                <x-slot name="actions">
                    @if ($selectedRole !== 'user')
                        <a href="{{ route('super-admin.user-management.create', ['role' => $selectedRole]) }}"
                           class="inline-flex items-center justify-center gap-2 min-h-[38px] px-4 py-2 rounded-lg bg-[#0B5CFF] hover:bg-[#094EE0] text-white text-xs sm:text-sm font-semibold transition-colors">
                            <i class="fas fa-plus text-xs" aria-hidden="true"></i>
                            <span>{{ $addButtonLabel }}</span>
                        </a>
                    @endif
                </x-slot>

                <x-slot name="filter_inputs">
                    <div class="flex-1 min-w-[240px] w-full">
                        <label class="block text-xs font-medium text-slate-500 mb-1">Pencarian</label>
                        <div class="relative">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none" aria-hidden="true"></i>
                            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau email..."
                                class="w-full min-h-[40px] pl-9 pr-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-[#0B5CFF] focus:border-[#0B5CFF]">
                        </div>
                    </div>

                    @if ($needsRegion)
                        <div class="w-full sm:w-52">
                            <label class="block text-xs font-medium text-slate-500 mb-1">Provinsi</label>
                            <select wire:model.live="provinceCode"
                                class="w-full min-h-[40px] px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:ring-1 focus:ring-[#0B5CFF] focus:border-[#0B5CFF]">
                                <option value="">Semua provinsi</option>
                                @foreach ($provinces as $prov)
                                    <option value="{{ $prov->code }}">{{ $prov->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        @if ($needsRegency)
                            <div class="w-full sm:w-52">
                                <label class="block text-xs font-medium text-slate-500 mb-1">Kabupaten/Kota</label>
                                @if (empty($provinceCode))
                                    <select disabled
                                        class="w-full min-h-[40px] px-3 py-2 rounded-lg border border-slate-200 text-sm bg-slate-100 text-slate-400 cursor-not-allowed">
                                        <option value="">Pilih provinsi dulu</option>
                                    </select>
                                @else
                                    <select wire:model.live="regencyCode"
                                        class="w-full min-h-[40px] px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:ring-1 focus:ring-[#0B5CFF] focus:border-[#0B5CFF]">
                                        <option value="">Semua kab/kota</option>
                                        @foreach ($regencies as $reg)
                                            <option value="{{ $reg->code }}">{{ $reg->name }}</option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                        @endif
                    @endif

                    <div class="w-full sm:w-28">
                        <label class="block text-xs font-medium text-slate-500 mb-1">Tampilkan</label>
                        <select wire:model.live="limit"
                            class="w-full min-h-[40px] px-3 py-2 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 tabular-nums focus:outline-none focus:ring-1 focus:ring-[#0B5CFF] focus:border-[#0B5CFF]">
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </x-slot>

                {{-- Bulk Actions --}}
                <div x-show="selected.length > 0" x-transition class="px-5 py-3 border-b border-slate-200 bg-slate-50/70" id="bulk-actions" style="display: none;">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="text-sm text-slate-600 tabular-nums">
                            <span class="font-semibold text-slate-900" x-text="selected.length"></span> akun dipilih
                            <span class="text-slate-300 mx-1.5">·</span>
                            <button type="button" class="font-medium text-[#0B5CFF] hover:underline cursor-pointer" @click="toggleAll(@js($users->pluck('id')))">
                                Pilih semua di halaman ini
                            </button>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <button type="button" @click="$dispatch('open-modal', 'bulk-activate-confirmation')"
                                class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-medium bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition-colors cursor-pointer">
                                Aktifkan
                            </button>
                            <button type="button" @click="$dispatch('open-modal', 'bulk-deactivate-confirmation')"
                                class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-medium bg-amber-50 text-amber-700 hover:bg-amber-100 transition-colors cursor-pointer">
                                Nonaktifkan
                            </button>
                            <button type="button" @click="$dispatch('open-modal', 'bulk-delete-confirmation')"
                                class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-medium bg-rose-50 text-rose-700 hover:bg-rose-100 transition-colors cursor-pointer">
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Modal Konfirmasi Aktifkan --}}
                <x-modal name="bulk-activate-confirmation" title="Konfirmasi Aktifkan Akun" maxWidth="sm:max-w-md">
                    <div class="space-y-4">
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Anda yakin ingin mengaktifkan <strong class="font-semibold text-slate-900" x-text="selected.length"></strong> akun yang dipilih?
                        </p>
                        <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                            <button type="button" @click="$dispatch('close-modal', 'bulk-activate-confirmation')"
                                class="min-h-[38px] px-4 py-2 rounded-lg text-sm font-medium text-slate-600 bg-white hover:bg-slate-50 border border-slate-300 cursor-pointer">
                                Batal
                            </button>
                            <button type="button" @click="$wire.bulkActivate(selected); $dispatch('close-modal', 'bulk-activate-confirmation')"
                                class="min-h-[38px] px-4 py-2 rounded-lg text-sm font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] cursor-pointer">
                                Ya, Aktifkan
                            </button>
                        </div>
                    </div>
                </x-modal>

                {{-- Modal Konfirmasi Nonaktifkan --}}
                <x-modal name="bulk-deactivate-confirmation" title="Konfirmasi Nonaktifkan Akun" maxWidth="sm:max-w-md">
                    <div class="space-y-4">
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Anda yakin ingin menonaktifkan <strong class="font-semibold text-slate-900" x-text="selected.length"></strong> akun yang dipilih?
                        </p>
                        <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                            <button type="button" @click="$dispatch('close-modal', 'bulk-deactivate-confirmation')"
                                class="min-h-[38px] px-4 py-2 rounded-lg text-sm font-medium text-slate-600 bg-white hover:bg-slate-50 border border-slate-300 cursor-pointer">
                                Batal
                            </button>
                            <button type="button" @click="$wire.bulkDeactivate(selected); $dispatch('close-modal', 'bulk-deactivate-confirmation')"
                                class="min-h-[38px] px-4 py-2 rounded-lg text-sm font-semibold text-white bg-amber-600 hover:bg-amber-700 cursor-pointer">
                                Ya, Nonaktifkan
                            </button>
                        </div>
                    </div>
                </x-modal>

                {{-- Modal Konfirmasi Hapus --}}
                <x-modal name="bulk-delete-confirmation" title="Konfirmasi Hapus Akun" maxWidth="sm:max-w-md">
                    <div class="space-y-4">
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Anda akan menghapus <strong class="font-semibold text-slate-900" x-text="selected.length"></strong> akun secara permanen. Aksi ini tidak dapat dibatalkan.
                        </p>
                        <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                            <button type="button" @click="$dispatch('close-modal', 'bulk-delete-confirmation')"
                                class="min-h-[38px] px-4 py-2 rounded-lg text-sm font-medium text-slate-600 bg-white hover:bg-slate-50 border border-slate-300 cursor-pointer">
                                Batal
                            </button>
                            <button type="button" @click="$wire.bulkDelete(selected); $dispatch('close-modal', 'bulk-delete-confirmation')"
                                class="min-h-[38px] px-4 py-2 rounded-lg text-sm font-semibold text-white bg-rose-600 hover:bg-rose-700 cursor-pointer">
                                Ya, Hapus
                            </button>
                        </div>
                    </div>
                </x-modal>

                {{-- Tabel Ringkas & Rapi --}}
                <x-table.table plain>
                    <thead>
                        <tr>
                            <x-table.th class="w-10">
                                <input type="checkbox"
                                    @click="toggleAll(@js($users->pluck('id')))"
                                    :checked="selected.length > 0 && selected.length === {{ $users->count() }}"
                                    aria-label="Pilih semua akun"
                                    class="w-4 h-4 rounded border-slate-300 text-[#0B5CFF] focus:ring-[#0B5CFF]/30 cursor-pointer">
                            </x-table.th>
                            <x-table.th>Akun</x-table.th>
                            <x-table.th>{{ $instansiLabel }}{{ $showUnitKerja ? ' & Unit Kerja' : '' }}</x-table.th>
                            @if ($showSsoAppsColumn)
                                <x-table.th>Akses Aplikasi (SSO)</x-table.th>
                            @endif
                            <x-table.th>Status</x-table.th>
                            <x-table.th align="center" class="w-20">Aksi</x-table.th>
                        </tr>
                    </thead>

                    <tbody id="admin-table-body" class="divide-y divide-slate-200 bg-white">
                        @forelse ($users as $user)
                            @php
                                $regionParts = array_filter([
                                    $showRegencyColumn ? $user->scopeArea?->regency?->name : null,
                                    $showProvinceColumn ? $user->scopeArea?->province?->name : null,
                                ]);
                            @endphp
                            <tr wire:key="user-{{ $user->id }}" class="hover:bg-slate-50/70 transition-colors">
                                <x-table.td>
                                    <input type="checkbox"
                                        x-model="selected"
                                        value="{{ $user->id }}"
                                        class="w-4 h-4 rounded border-slate-300 text-[#0B5CFF] focus:ring-[#0B5CFF]/30 cursor-pointer">
                                </x-table.td>

                                {{-- Akun (Nama + Email) --}}
                                <x-table.td>
                                    <div class="space-y-0.5 min-w-[200px]">
                                        <p class="text-[15px] font-semibold text-slate-900 leading-snug">{{ $user->name }}</p>
                                        <p class="text-sm text-slate-500">{{ $user->email }}</p>
                                    </div>
                                </x-table.td>

                                {{-- Instansi, Unit Kerja & Wilayah --}}
                                <x-table.td>
                                    <div class="space-y-0.5 min-w-[210px] max-w-xs">
                                        <p class="text-[15px] font-medium text-slate-800 leading-snug">
                                            {{ $user->profile?->instansi ?? '-' }}
                                        </p>
                                        @if ($showUnitKerja && $user->profile?->unit_kerja)
                                            <p class="text-sm text-slate-500">{{ $user->profile->unit_kerja }}</p>
                                        @endif
                                        @if (!empty($regionParts))
                                            <p class="text-[13px] text-slate-400">{{ implode(' · ', $regionParts) }}</p>
                                        @endif
                                    </div>
                                </x-table.td>

                                {{-- Akses Aplikasi SSO --}}
                                @if ($showSsoAppsColumn)
                                    @php $userSsoApps = $ssoAppsByUser[(string) $user->id] ?? []; @endphp
                                    <x-table.td>
                                        @if (!empty($userSsoApps))
                                            <div class="space-y-2 min-w-[220px]">
                                                @foreach ($userSsoApps as $appAccess)
                                                    <div class="space-y-1">
                                                        <p class="text-sm font-semibold text-slate-900 leading-none">
                                                            {{ $appAccess['client_name'] }}
                                                        </p>
                                                        <div class="flex flex-wrap gap-1.5">
                                                            @foreach ($appAccess['roles'] as $appRole)
                                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[13px] font-medium bg-slate-100 text-slate-700">
                                                                    {{ $appRole }}
                                                                </span>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-sm text-slate-400">Hanya SIRENATA</span>
                                        @endif
                                    </x-table.td>
                                @endif

                                {{-- Status --}}
                                <x-table.td>
                                    @if ($user->is_active)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[13px] font-semibold bg-emerald-50 text-emerald-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[13px] font-semibold bg-amber-50 text-amber-700">
                                            Nonaktif
                                        </span>
                                    @endif
                                </x-table.td>

                                {{-- Aksi --}}
                                <x-table.td align="center">
                                    <x-table.action>
                                        <li>
                                            <a href="{{ route('super-admin.user-management.edit', $user->id) }}"
                                                class="inline-flex items-center w-full px-2.5 py-2 hover:bg-slate-100 rounded-md text-sm text-slate-700 text-left">
                                                Ubah &amp; Atur Role
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('super-admin.user-management.show', $user->id) }}"
                                                class="inline-flex items-center w-full px-2.5 py-2 hover:bg-slate-100 rounded-md text-sm text-slate-700 text-left">
                                                Lihat Detail
                                            </a>
                                        </li>
                                        <li class="mt-1 pt-1 border-t border-slate-100">
                                            <div class="inline-flex items-center w-full px-2.5 py-2 hover:bg-rose-50 rounded-md">
                                                <x-modal-delete :id="$user->id" message="Apakah Anda yakin ingin menghapus akun ini?"
                                                    :item-name="$user->name" buttonText="Hapus" buttonClass="w-full text-left text-sm text-rose-600 outline-none cursor-pointer" :route="route('super-admin.user-management.destroy', $user->id)" />
                                            </div>
                                        </li>
                                    </x-table.action>
                                </x-table.td>
                            </tr>
                        @empty
                            <tr>
                                <x-table.td colspan="{{ $showSsoAppsColumn ? 6 : 5 }}" align="center" class="py-12">
                                    <p class="text-sm font-medium text-slate-600">Belum ada akun pada tampilan ini.</p>
                                </x-table.td>
                            </tr>
                        @endforelse
                    </tbody>
                </x-table.table>

                <div class="px-5 py-4 border-t border-slate-200">
                    {{ $users->links() }}
                </div>
            </x-dashboard::filter-card>
        @endif
    @endif
</div>
