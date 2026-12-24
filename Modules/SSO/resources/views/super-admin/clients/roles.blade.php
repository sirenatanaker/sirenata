@php
    $scopeBadgeLabels = [
        'pusat' => ['label' => 'Tingkat Pusat', 'class' => 'bg-blue-50 text-[#13416B] border-blue-200'],
        'provinsi' => ['label' => 'Tingkat Provinsi', 'class' => 'bg-amber-50 text-amber-800 border-amber-200'],
        'kabkota' => ['label' => 'Tingkat Kab/Kota', 'class' => 'bg-slate-100 text-slate-700 border-slate-200'],
    ];
@endphp

<x-dashboard::layouts.dashboard :title="'SIRENATA : Akses Admin ' . $client->name">
    <div class="px-4 py-6 sm:px-8 sm:py-8 lg:px-10 max-w-full mx-auto space-y-6">
        <x-breadcrumb :show-home="false" :items="[
            ['label' => 'Integrasi SSO', 'url' => route('super-admin.sso-clients.index')],
            ['label' => 'Akses Admin: ' . $client->name],
        ]" />

        <x-flash-message />

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-[#13416B] tracking-tight">
                    Akses Admin: {{ $client->name }}
                </h1>
                <p class="text-sm text-slate-600 mt-1 max-w-2xl">
                    Tentukan akun admin SIRENATA mana saja yang boleh masuk ke <strong class="font-semibold text-slate-800">{{ $client->name }}</strong> beserta role-nya di aplikasi tersebut.
                </p>
            </div>
            <div class="flex items-center gap-2.5 shrink-0 self-start sm:self-auto">
                <a href="{{ route('super-admin.sso-clients.edit', $client->getKey()) }}"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition-colors">
                    <i class="fas fa-sliders text-xs" aria-hidden="true"></i>
                    <span>Ubah Daftar Role</span>
                </a>
                <a href="{{ route('super-admin.sso-clients.index') }}"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition-colors">
                    <i class="fas fa-chevron-left text-xs" aria-hidden="true"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            {{-- Toolbar Pencarian --}}
            <form method="GET" action="{{ route('super-admin.sso-clients.roles', $client->getKey()) }}"
                class="px-5 py-4 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Daftar Akun Admin SIRENATA</h2>
                    <p class="text-xs text-slate-600 mt-0.5 tabular-nums">{{ $adminRows->count() }} akun admin ditemukan</p>
                </div>

                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <div class="relative flex-1 sm:w-64">
                        <label for="ssoRoleAdminSearch" class="sr-only">Cari nama atau email admin</label>
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none" aria-hidden="true"></i>
                        <input id="ssoRoleAdminSearch" type="search" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama atau email admin..."
                            class="w-full pl-8 pr-3 py-2 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0B5CFF]/25 focus:border-[#0B5CFF]">
                    </div>
                    <button type="submit"
                        class="px-3.5 py-2 rounded-lg bg-[#13416B] text-white text-sm font-semibold hover:bg-[#0F3558] transition-colors cursor-pointer">
                        Cari
                    </button>
                </div>
            </form>

            {{-- Daftar Admin & Role Aplikasi --}}
            <div class="divide-y divide-slate-200">
                @forelse ($adminRows as $row)
                    @php
                        $adminUser = $row['user'];
                        $scopeLevel = $row['scope_level'];
                        $allowedRoles = $row['allowed_roles'];
                        $assignedRoles = $row['assigned_roles'];
                        $isAssignedActive = $row['is_active'];
                        $scopeBadge = $scopeBadgeLabels[$scopeLevel] ?? $scopeBadgeLabels['pusat'];
                        $scope = $adminUser->scopeArea;
                        $regionLabel = $scope?->regency?->name
                            ? ($scope->regency->name . ($scope->province?->name ? ', ' . $scope->province->name : ''))
                            : ($scope?->province?->name ?? 'Pusat');
                    @endphp
                    <form action="{{ route('super-admin.sso-clients.roles.sync', $client->getKey()) }}" method="POST"
                        class="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 hover:bg-slate-50/50 transition-colors">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $adminUser->id }}">
                        <input type="hidden" name="search" value="{{ request('search') }}">

                        <div class="min-w-0 lg:w-1/3 space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-[15px] font-semibold text-slate-900">{{ $adminUser->name }}</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold border {{ $scopeBadge['class'] }}">
                                    {{ $scopeBadge['label'] }}
                                </span>
                                @if ($isAssignedActive && !empty($assignedRoles))
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-emerald-600 text-white">
                                        Aktif
                                    </span>
                                @endif
                            </div>
                            <p class="text-[13px] text-slate-600 break-all">{{ $adminUser->email }}</p>
                            <p class="text-xs text-slate-500">
                                Role SIRENATA: <strong class="font-semibold text-slate-700">{{ $adminUser->getRoleNames()->implode(', ') }}</strong>
                                <span class="mx-1 text-slate-300" aria-hidden="true">|</span>
                                {{ $regionLabel }}
                            </p>
                        </div>

                        <div class="flex-1 flex flex-wrap items-center gap-2">
                            @forelse ($allowedRoles as $roleOption)
                                <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:border-slate-300 has-[:checked]:border-[#0B5CFF] has-[:checked]:bg-blue-50/50 text-[13px] font-medium text-slate-800 transition-colors cursor-pointer">
                                    <input type="checkbox" name="roles[]" value="{{ $roleOption }}"
                                        @checked(in_array($roleOption, $assignedRoles, true))
                                        class="w-4 h-4 rounded border-slate-300 text-[#0B5CFF] focus:ring-[#0B5CFF]/30 cursor-pointer">
                                    <span>{{ $roleOption }}</span>
                                </label>
                            @empty
                                <span class="text-xs text-slate-500 italic">
                                    Belum ada role {{ $client->name }} yang dikonfigurasi untuk {{ strtolower($scopeBadge['label']) }}.
                                </span>
                            @endforelse
                        </div>

                        <div class="flex items-center gap-3 shrink-0">
                            <input type="hidden" name="is_active" value="1">
                            <button type="submit"
                                class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#0B5CFF] text-white text-xs font-semibold hover:bg-[#094EE0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 transition-colors cursor-pointer whitespace-nowrap">
                                Simpan Akses
                            </button>
                        </div>
                    </form>
                @empty
                    <div class="py-12 px-6 text-center text-sm text-slate-500">
                        Tidak ada akun admin yang sesuai dengan pencarian.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-dashboard::layouts.dashboard>
