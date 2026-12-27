@php
    $baseUrl = rtrim(config('app.url'), '/');
@endphp

<x-dashboard::layouts.dashboard title="SIRENATA : Integrasi SSO Admin">
    <div class="px-0 py-2 sm:px-8 sm:py-6 lg:px-10 xl:px-12 max-w-full mx-auto space-y-5"
        x-data="{
            showEndpoints: false,
            copiedId: '',
            copy(val, key) {
                navigator.clipboard?.writeText(val).then(() => {
                    this.copiedId = key;
                    setTimeout(() => { if (this.copiedId === key) this.copiedId = ''; }, 1800);
                });
            }
        }">

        <x-flash-message />

        {{-- Header Halaman --}}
        <div class="px-4 sm:px-0 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-medium text-slate-900 tracking-tight"
                    style="font-family: 'Oswald', sans-serif;">
                    Integrasi SSO Admin
                </h1>
                <p class="text-sm text-slate-600 mt-1 max-w-2xl">
                    Daftarkan dan kelola aplikasi klien OAuth2, kredensial, Redirect URI, serta daftar role aplikasi.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <button type="button" @click="showEndpoints = !showEndpoints"
                    :aria-expanded="showEndpoints ? 'true' : 'false'"
                    class="inline-flex items-center justify-center gap-2 min-h-[40px] px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-medium hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/30 transition-colors cursor-pointer">
                    <i class="fas fa-link text-slate-400 text-xs" aria-hidden="true"></i>
                    <span>Endpoint OAuth2</span>
                </button>

                <a href="{{ route('super-admin.sso-clients.create') }}"
                    class="inline-flex items-center justify-center gap-2 min-h-[40px] px-4 py-2 rounded-lg bg-[#0B5CFF] text-white text-sm font-semibold hover:bg-[#094EE0] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/40 focus-visible:ring-offset-2 transition-colors">
                    <i class="fas fa-plus text-xs" aria-hidden="true"></i>
                    <span>Tambah Aplikasi</span>
                </a>
            </div>
        </div>

        {{-- Panel Referensi Endpoint OAuth2 (Flat tanpa nested box) --}}
        <div x-show="showEndpoints" x-cloak x-transition
            class="bg-white rounded-none sm:rounded-xl border-y border-x-0 sm:border border-slate-200 px-4 sm:px-6 py-4 space-y-3">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-sm font-semibold text-slate-900">Referensi Endpoint OAuth2 SIRENATA</h2>
                <button type="button" @click="showEndpoints = false" aria-label="Tutup panel endpoint"
                    class="text-slate-400 hover:text-slate-700 p-1 cursor-pointer">
                    <i class="fas fa-times text-xs" aria-hidden="true"></i>
                </button>
            </div>
            <dl class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-slate-200 text-xs pt-1">
                <div class="pb-3 md:pb-0 md:pr-5">
                    <dt class="font-medium text-slate-500 mb-1">Authorization URL</dt>
                    <dd class="font-mono text-slate-900 break-all">{{ $baseUrl }}/oauth/authorize</dd>
                </div>
                <div class="py-3 md:py-0 md:px-5">
                    <dt class="font-medium text-slate-500 mb-1">Token URL (POST)</dt>
                    <dd class="font-mono text-slate-900 break-all">{{ $baseUrl }}/oauth/token</dd>
                </div>
                <div class="pt-3 md:pt-0 md:pl-5">
                    <dt class="font-medium text-slate-500 mb-1">Admin Profile API (GET Bearer)</dt>
                    <dd class="font-mono text-slate-900 break-all">{{ $baseUrl }}/api/sso/admin-profile</dd>
                </div>
            </dl>
        </div>

        {{-- Tabel Aplikasi SSO --}}
        <x-dashboard::filter-card
            title="Aplikasi Terhubung"
            :total="$clients->total() . ' Aplikasi'"
            :resetUrl="route('super-admin.sso-clients.index')"
            :hasRequest="request()->filled('search') || request()->filled('status')">

            <x-slot name="filter_inputs">
                <div class="w-full sm:w-44">
                    <label for="ssoStatusFilter" class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                    <select id="ssoStatusFilter" name="status"
                        class="w-full min-h-[40px] px-3 py-2 rounded-lg border border-slate-300 text-sm text-slate-800 bg-white focus:outline-none focus:ring-1 focus:ring-[#0B5CFF] focus:border-[#0B5CFF]">
                        <option value="">Semua Status</option>
                        <option value="active" @selected(request('status') === 'active')>Aktif</option>
                        <option value="revoked" @selected(request('status') === 'revoked')>Nonaktif</option>
                    </select>
                </div>

                <div class="flex-1 min-w-[240px] w-full">
                    <label for="ssoSearchInput" class="block text-xs font-medium text-slate-600 mb-1">Pencarian</label>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none" aria-hidden="true"></i>
                        <input id="ssoSearchInput" type="search" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama aplikasi atau Client ID..."
                            class="w-full min-h-[40px] pl-9 pr-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-[#0B5CFF] focus:border-[#0B5CFF]">
                    </div>
                </div>
            </x-slot>

            <x-table.table plain>
                <thead>
                    <tr>
                        <x-table.th>Aplikasi</x-table.th>
                        <x-table.th>Client ID</x-table.th>
                        <x-table.th>Redirect URI</x-table.th>
                        <x-table.th>Role Aplikasi</x-table.th>
                        <x-table.th>Status</x-table.th>
                        <x-table.th align="center">Aksi</x-table.th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($clients as $client)
                        @php
                            $profile = $client->profile;
                            $roles = $profile?->allAvailableRoles() ?? [];
                            $redirectUris = is_array($client->redirect_uris) ? $client->redirect_uris : array_filter([$client->redirect ?? '']);
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <x-table.td>
                                <div class="space-y-0.5">
                                    <span class="block text-sm sm:text-[15px] font-semibold text-slate-900">{{ $client->name }}</span>
                                    @if ($profile?->description)
                                        <span class="block text-xs sm:text-[13px] text-slate-500 line-clamp-2 max-w-xs">{{ $profile->description }}</span>
                                    @elseif ($profile?->app_url)
                                        <span class="block text-xs sm:text-[13px] text-slate-500">{{ $profile->app_url }}</span>
                                    @endif
                                </div>
                            </x-table.td>

                            <x-table.td>
                                <div class="inline-flex items-center gap-1.5">
                                    <code class="text-xs font-mono text-slate-700 max-w-[175px] truncate"
                                        title="{{ $client->getKey() }}">{{ $client->getKey() }}</code>
                                    <button type="button" @click="copy(@js((string) $client->getKey()), @js((string) $client->getKey()))"
                                        aria-label="Salin Client ID {{ $client->name }}"
                                        class="w-7 h-7 inline-flex items-center justify-center rounded-md text-slate-400 hover:text-slate-900 hover:bg-slate-100 transition-colors cursor-pointer shrink-0">
                                        <i class="fas text-[11px]"
                                            :class="copiedId === @js((string) $client->getKey()) ? 'fa-check text-emerald-600' : 'fa-copy'"
                                            aria-hidden="true"></i>
                                    </button>
                                </div>
                            </x-table.td>

                            <x-table.td>
                                <div class="space-y-1 max-w-xs">
                                    @foreach ($redirectUris as $uri)
                                        <span class="block text-xs sm:text-[13px] font-mono text-slate-600 break-all">{{ $uri }}</span>
                                    @endforeach
                                </div>
                            </x-table.td>

                            <x-table.td>
                                <span class="text-sm font-medium text-slate-700 tabular-nums">
                                    {{ count($roles) }} role aplikasi
                                </span>
                            </x-table.td>

                            <x-table.td>
                                @if (!$client->revoked)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 whitespace-nowrap">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-rose-50 text-rose-700 whitespace-nowrap">
                                        Nonaktif
                                    </span>
                                @endif
                            </x-table.td>

                            <x-table.td align="center">
                                <x-table.action>
                                    <li>
                                        <a href="{{ route('super-admin.sso-clients.edit', $client->getKey()) }}"
                                            class="flex items-center gap-2.5 w-full px-2.5 py-2 rounded-md text-sm text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition-colors whitespace-nowrap">
                                            <i class="fas fa-pen w-4 text-center text-slate-400 text-xs" aria-hidden="true"></i>
                                            <span>Ubah Aplikasi</span>
                                        </a>
                                    </li>
                                    <li>
                                        <form action="{{ route('super-admin.sso-clients.rotate-secret', $client->getKey()) }}" method="POST"
                                            onsubmit="return confirm('Buat ulang Client Secret untuk {{ addslashes($client->name) }}? Secret lama tidak akan berlaku lagi.')">
                                            @csrf
                                            <button type="submit"
                                                class="flex items-center gap-2.5 w-full px-2.5 py-2 rounded-md text-sm text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition-colors cursor-pointer whitespace-nowrap">
                                                <i class="fas fa-key w-4 text-center text-slate-400 text-xs" aria-hidden="true"></i>
                                                <span>Buat Ulang Secret</span>
                                            </button>
                                        </form>
                                    </li>
                                    <li class="mt-1 pt-1 border-t border-slate-100">
                                        <form action="{{ route('super-admin.sso-clients.toggle-status', $client->getKey()) }}" method="POST"
                                            onsubmit="return confirm('{{ !$client->revoked ? 'Nonaktifkan aplikasi ini dan cabut seluruh token aktifnya?' : 'Aktifkan kembali aplikasi SSO ini?' }}')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="flex items-center gap-2.5 w-full px-2.5 py-2 rounded-md text-sm font-medium transition-colors cursor-pointer whitespace-nowrap {{ !$client->revoked ? 'text-rose-600 hover:bg-rose-50' : 'text-emerald-700 hover:bg-emerald-50' }}">
                                                <i class="fas {{ !$client->revoked ? 'fa-ban' : 'fa-circle-check' }} w-4 text-center text-xs" aria-hidden="true"></i>
                                                <span>{{ !$client->revoked ? 'Nonaktifkan' : 'Aktifkan Kembali' }}</span>
                                            </button>
                                        </form>
                                    </li>
                                </x-table.action>
                            </x-table.td>
                        </tr>
                    @empty
                        <tr>
                            <x-table.td colspan="6" align="center" class="py-14">
                                <div class="max-w-sm mx-auto">
                                    <p class="text-sm font-semibold text-slate-900">Belum ada aplikasi SSO terdaftar</p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Daftarkan aplikasi seperti IPK untuk menghasilkan Client ID, Client Secret, dan daftar role aplikasi.
                                    </p>
                                    <a href="{{ route('super-admin.sso-clients.create') }}"
                                        class="inline-flex items-center gap-2 mt-4 min-h-[38px] px-4 py-2 rounded-lg bg-[#0B5CFF] text-white text-xs font-semibold hover:bg-[#094EE0] transition-colors">
                                        <i class="fas fa-plus text-[11px]" aria-hidden="true"></i>
                                        <span>Tambah Aplikasi</span>
                                    </a>
                                </div>
                            </x-table.td>
                        </tr>
                    @endforelse
                </tbody>
            </x-table.table>

            @if ($clients->hasPages())
                <div class="px-5 py-4 border-t border-slate-200">
                    {{ $clients->links() }}
                </div>
            @endif
        </x-dashboard::filter-card>
    </div>

    <x-sso::secret-reveal-modal :credentials="session('sso_revealed_credentials')" />
</x-dashboard::layouts.dashboard>
