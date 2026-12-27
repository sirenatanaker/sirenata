@php
    $primaryRole = $user->roles->first()?->name;
    $isAdminAccount = $primaryRole && $primaryRole !== 'user';
    $provinceName = $user->scopeArea?->province?->name;
    $regencyName = $user->scopeArea?->regency?->name;
@endphp

<x-dashboard::layouts.dashboard :title="'Detail User — ' . $user->name">
    <div class="w-full px-0 py-2 sm:px-8 sm:py-6 lg:px-10 xl:px-12 max-w-full mx-auto space-y-5">

        {{-- Breadcrumb (tanpa Home/Dashboard) --}}
        <div class="px-4 sm:px-0">
            <x-breadcrumb :show-home="false" :items="[
                ['label' => 'Manajemen User', 'url' => route('super-admin.user-management.index')],
                ['label' => 'Detail User'],
            ]" />
        </div>

        {{-- Header Ringkas --}}
        <div class="px-4 sm:px-0 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="space-y-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl sm:text-2xl font-medium text-slate-900 tracking-tight"
                        style="font-family: 'Oswald', sans-serif;">
                        {{ $user->name }}
                    </h1>
                    @if ($user->is_active)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700">
                            Aktif
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-amber-50 text-amber-700">
                            Nonaktif
                        </span>
                    @endif
                </div>

                <p class="text-sm text-slate-500">
                    <span>{{ $user->email }}</span>
                    <span class="text-slate-300 mx-1.5">|</span>
                    <span>Diperbarui {{ $user->updated_at?->diffForHumans() ?? '-' }}</span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('super-admin.user-management.index') }}"
                   class="inline-flex items-center justify-center gap-2 min-h-[40px] px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-medium hover:bg-slate-50 transition-colors">
                    <i class="fas fa-chevron-left text-xs text-slate-400" aria-hidden="true"></i>
                    <span>Kembali</span>
                </a>
                <a href="{{ route('super-admin.user-management.edit', $user->id) }}"
                   class="inline-flex items-center justify-center gap-2 min-h-[40px] px-4 py-2 rounded-lg bg-[#0B5CFF] hover:bg-[#094EE0] text-white text-sm font-semibold transition-colors">
                    <i class="fas fa-pen text-xs" aria-hidden="true"></i>
                    <span>Ubah &amp; Atur Role</span>
                </a>
            </div>
        </div>

        {{-- Konten Utama 12 Kolom --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

            {{-- Kolom Kiri: Informasi Akun & Instansi --}}
            <div class="lg:col-span-7 bg-white rounded-none sm:rounded-xl border-y border-x-0 sm:border border-slate-200 overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-slate-200">
                    <h2 class="text-base font-semibold text-slate-900">Informasi Akun &amp; Instansi</h2>
                </div>

                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="px-5 sm:px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                        <dt class="text-slate-500">Username</dt>
                        <dd class="sm:col-span-2 font-medium text-slate-900">{{ $user->name }}</dd>
                    </div>
                    <div class="px-5 sm:px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                        <dt class="text-slate-500">Email</dt>
                        <dd class="sm:col-span-2 font-medium text-slate-900">{{ $user->email }}</dd>
                    </div>
                    <div class="px-5 sm:px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                        <dt class="text-slate-500">Nomor Telepon / PIC</dt>
                        <dd class="sm:col-span-2 font-medium text-slate-900 tabular-nums">{{ $user->profile?->phone ?: '-' }}</dd>
                    </div>
                    <div class="px-5 sm:px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                        <dt class="text-slate-500">Instansi</dt>
                        <dd class="sm:col-span-2 font-medium text-slate-900">{{ $user->profile?->instansi ?: '-' }}</dd>
                    </div>
                    <div class="px-5 sm:px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                        <dt class="text-slate-500">Unit Kerja / Divisi</dt>
                        <dd class="sm:col-span-2 font-medium text-slate-900">{{ $user->profile?->unit_kerja ?: '-' }}</dd>
                    </div>
                    <div class="px-5 sm:px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                        <dt class="text-slate-500">Wilayah</dt>
                        <dd class="sm:col-span-2 font-medium text-slate-900">
                            @if ($regencyName || $provinceName)
                                {{ implode(' · ', array_filter([$regencyName, $provinceName])) }}
                            @else
                                {{ $primaryRole === 'admin-pusat' || $primaryRole === 'super-admin' ? 'Nasional (Pusat)' : '-' }}
                            @endif
                        </dd>
                    </div>
                    @if ($isAdminAccount)
                        <div class="px-5 sm:px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                            <dt class="text-slate-500">Surat Tugas</dt>
                            <dd class="sm:col-span-2">
                                @if ($user->profile?->surat_tugas)
                                    <a href="{{ Storage::url($user->profile->surat_tugas) }}" target="_blank"
                                       class="inline-flex items-center gap-1.5 font-semibold text-[#0B5CFF] hover:underline">
                                        <i class="fas fa-file-pdf text-xs" aria-hidden="true"></i>
                                        <span>Lihat Dokumen Surat Tugas</span>
                                    </a>
                                @else
                                    <span class="text-slate-400">Belum diunggah</span>
                                @endif
                            </dd>
                        </div>
                    @endif
                    <div class="px-5 sm:px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                        <dt class="text-slate-500">Tanggal Bergabung</dt>
                        <dd class="sm:col-span-2 font-medium text-slate-900 tabular-nums">
                            {{ $user->created_at?->translatedFormat('d M Y, H:i') }} WIB
                        </dd>
                    </div>
                </dl>
            </div>

            {{-- Kolom Kanan: Akses Aplikasi (SSO) & Aktivitas Terakhir --}}
            <div class="lg:col-span-5 space-y-5">

                {{-- Akses Aplikasi --}}
                <div class="bg-white rounded-none sm:rounded-xl border-y border-x-0 sm:border border-slate-200 overflow-hidden">
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-200">
                        <h2 class="text-base font-semibold text-slate-900">Akses Aplikasi &amp; Role</h2>
                    </div>

                    <div class="divide-y divide-slate-100">
                        {{-- SIRENATA --}}
                        <div class="px-5 sm:px-6 py-4 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-sm font-semibold text-slate-900">SIRENATA</span>
                                <span class="text-xs font-medium text-slate-500">Aplikasi Utama</span>
                            </div>
                            <div class="flex flex-wrap gap-1.5">
                                @forelse ($user->roles as $role)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-blue-50 text-[#0B5CFF]">
                                        {{ $role->name }}
                                    </span>
                                @empty
                                    <span class="text-xs text-slate-400">Belum memiliki role</span>
                                @endforelse
                            </div>
                        </div>

                        {{-- Aplikasi SSO Terhubung --}}
                        @if ($isAdminAccount)
                            @forelse ($ssoApps as $appRow)
                                <div class="px-5 sm:px-6 py-4 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-sm font-semibold text-slate-900">{{ $appRow->client->name }}</span>
                                        <span class="text-xs font-medium text-emerald-700">SSO Aktif</span>
                                    </div>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ((array) $appRow->roles as $appRole)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-700">
                                                {{ $appRole }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @empty
                                <div class="px-5 sm:px-6 py-4 text-xs sm:text-sm text-slate-500">
                                    Belum memiliki akses ke aplikasi SSO eksternal.
                                </div>
                            @endforelse
                        @endif
                    </div>
                </div>

                {{-- Aktivitas Terakhir (Data Nyata dari activity_log) --}}
                <div class="bg-white rounded-none sm:rounded-xl border-y border-x-0 sm:border border-slate-200 overflow-hidden">
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-200">
                        <h2 class="text-base font-semibold text-slate-900">Aktivitas Terakhir</h2>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @forelse ($recentActivities as $activity)
                            <div class="px-5 sm:px-6 py-3.5 space-y-0.5">
                                <p class="text-sm font-medium text-slate-800">{{ $activity->description }}</p>
                                <p class="text-xs text-slate-400 tabular-nums">
                                    {{ $activity->created_at?->translatedFormat('d M Y, H:i') }} WIB
                                </p>
                            </div>
                        @empty
                            <div class="px-5 sm:px-6 py-6 text-center text-xs sm:text-sm text-slate-400">
                                Belum ada catatan aktivitas untuk akun ini.
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-dashboard::layouts.dashboard>
