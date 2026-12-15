{{--
    ==========================================================================
    LONCENG NOTIFIKASI — Event-Driven Push
    Khusus: Admin Provinsi & Admin Kab/Kota
    --------------------------------------------------------------------------
    - Notifikasi dibuat oleh listener SAAT kejadian terjadi
      (proyek disetujui / RTKD diverifikasi-disetujui-ditolak).
    - Navbar menyajikannya (render server) lalu menyegarkan secara ringan
      dengan polling `poll_interval` — tanpa koneksi SSE.
    - Desain: kalem & flat (tanpa kartu), angka notifikasi di
      kanan atas lonceng, dan tombol "X" untuk membuang tiap notifikasi.
    ==========================================================================
--}}
@php
    $notifUser = auth()->user();
    $notifBase = \Modules\Dashboard\Models\Notification::query()->forUser($notifUser->id);
    $notifItems = (clone $notifBase)->orderByDesc('created_at')->orderByDesc('id')
        ->limit(max(5, (int) config('dashboard.notifications.per_page', 15)))->get();
    $notifUnread = (clone $notifBase)->unread()->count();
@endphp

<style>
    @keyframes notif-fade-in {
        from {
            opacity: 0;
            transform: translateY(-4px);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    .notif-fade {
        animation: notif-fade-in .25s ease-out both;
    }

    .notif-scroll::-webkit-scrollbar {
        width: 5px;
    }

    .notif-scroll::-webkit-scrollbar-track {
        background: transparent;
    }

    .notif-scroll::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 999px;
    }
</style>

<div class="relative" x-data="notificationBell()" x-init="boot()"
    @keydown.escape.window="open = false" @click.outside="open = false">

    <button type="button" @click="toggle()" :aria-expanded="open" aria-haspopup="true" aria-label="Notifikasi"
        class="relative inline-flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-lg text-slate-600 dark:text-slate-300 transition-colors duration-150 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] cursor-pointer">

        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
        </svg>

        <span x-show="unreadCount > 0" x-cloak
            class="absolute top-0.5 right-0.5 grid h-4 min-w-[16px] sm:h-[18px] sm:min-w-[18px] place-items-center rounded-full bg-rose-600 px-1 text-[10px] font-semibold leading-none text-white tabular-nums ring-2 ring-white dark:ring-slate-800"
            x-text="badgeLabel"></span>
    </button>

    <div x-show="open" @click="open = false" x-cloak
        class="fixed inset-0 z-40 bg-transparent sm:hidden" aria-hidden="true">
    </div>

    <div x-show="open" x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0" x-cloak
        class="fixed sm:absolute inset-x-3 sm:inset-x-auto sm:right-0 top-[68px] sm:top-full z-50 sm:mt-2 w-auto sm:w-[25rem] md:w-[27rem] max-w-full sm:max-w-[calc(100vw-2rem)] origin-top-right overflow-hidden rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-lg">

        <div class="flex items-center justify-between gap-3 border-b border-slate-100 dark:border-slate-700/60 px-4 py-3 bg-white dark:bg-slate-800">
            <div class="flex items-baseline gap-2">
                <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Notifikasi</h3>
                <span x-show="unreadCount > 0" x-cloak class="text-xs text-slate-500 dark:text-slate-400 tabular-nums">
                    <span x-text="unreadCount"></span> baru
                </span>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" x-show="unreadCount > 0" x-cloak @click="markAll" :disabled="busy"
                    class="text-xs font-medium text-[#0B5CFF] hover:text-[#094EE0] dark:text-blue-400 transition-colors cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed">
                    Tandai dibaca
                </button>
                <button type="button" @click="open = false" aria-label="Tutup notifikasi"
                    class="sm:hidden grid h-7 w-7 cursor-pointer place-items-center rounded-md text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition-colors">
                    <i class="fas fa-times text-xs" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        @if (auth()->user()->hasRole('user'))
            <div class="flex items-center gap-5 px-4 border-b border-slate-100 dark:border-slate-700/60 bg-white dark:bg-slate-800">
                <button type="button" @click="activeTab = 'semua'"
                    class="py-2.5 -mb-px border-b-2 text-xs transition-colors cursor-pointer"
                    :class="activeTab === 'semua' ? 'border-[#13416B] text-[#13416B] dark:border-white dark:text-white font-semibold' : 'border-transparent text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white font-medium'">
                    Semua
                </button>
                <button type="button" @click="activeTab = 'katalog'"
                    class="py-2.5 -mb-px border-b-2 text-xs transition-colors cursor-pointer"
                    :class="activeTab === 'katalog' ? 'border-[#13416B] text-[#13416B] dark:border-white dark:text-white font-semibold' : 'border-transparent text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white font-medium'">
                    Katalog
                </button>
                <button type="button" @click="activeTab = 'perpustakaan'"
                    class="py-2.5 -mb-px border-b-2 text-xs transition-colors cursor-pointer"
                    :class="activeTab === 'perpustakaan' ? 'border-[#13416B] text-[#13416B] dark:border-white dark:text-white font-semibold' : 'border-transparent text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white font-medium'">
                    Perpustakaan
                </button>
            </div>
        @endif

        <div class="notif-scroll max-h-[60vh] sm:max-h-[24rem] overflow-y-auto divide-y divide-slate-100 dark:divide-slate-700/60">

            <div x-show="filteredItems.length === 0" x-cloak class="px-6 py-9 text-center">
                <p class="text-sm font-semibold text-slate-800 dark:text-slate-200"
                   x-text="activeTab === 'semua' ? 'Belum ada notifikasi' : (activeTab === 'katalog' ? 'Belum ada notifikasi katalog' : 'Belum ada notifikasi perpustakaan')"></p>
                <p class="mx-auto mt-1 max-w-[16rem] text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                    {{ auth()->user()->hasRole('user') ? 'Pemberitahuan gelombang pelatihan baru dan koleksi perpustakaan akan muncul di sini.' : 'Pemberitahuan persetujuan proyek dan status RTKD akan muncul di sini.' }}
                </p>
            </div>

            <template x-for="(item, index) in filteredItems" :key="item.id">
                <div>
                    <template x-if="isFirstOfSection(item, index)">
                        <div class="px-4 py-2 text-[11px] font-semibold text-slate-500 dark:text-slate-400 bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700/60">
                            Koleksi Perpustakaan
                        </div>
                    </template>

                    <div class="notif-fade group relative flex items-start gap-3 px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700/40 transition-colors cursor-pointer"
                         :class="!item.read ? 'bg-[#F7FAFE] dark:bg-slate-900/40' : 'bg-white dark:bg-slate-800'"
                         @click="openItem(item)">

                        <template x-if="item.section !== 'perpustakaan' && item.type !== 'library.published'">
                            <div class="shrink-0 mt-0.5">
                                <template x-if="item.section === 'katalog' || item.type === 'bimtek.published' || item.type === 'course.published' || item.thumbnail || item.wave_label">
                                    <div class="relative w-22 sm:w-28 aspect-[16/10] rounded-md overflow-hidden border border-slate-200/80 dark:border-slate-700"
                                        :style="!item.thumbnail ? `background-color: ${item.thumb_bg || '#13416B'}` : ''">
                                        <img x-show="item.thumbnail" :src="item.thumbnail" :alt="item.title" class="w-full h-full object-cover" loading="lazy">
                                        <div class="absolute inset-0 pointer-events-none"
                                            style="background: linear-gradient(to top, rgba(15, 23, 42, 0.85) 0%, rgba(15, 23, 42, 0.25) 55%, rgba(15, 23, 42, 0) 100%);"></div>
                                        <template x-if="item.wave_label">
                                            <div class="absolute inset-0 flex flex-col justify-end p-1.5 pointer-events-none" style="font-family: 'Oswald', sans-serif;">
                                                <span class="text-[10px] font-semibold text-white leading-tight truncate" x-text="item.wave_label"></span>
                                                <span x-show="item.wave_year" class="text-[8px] text-white/85 leading-tight tabular-nums" x-text="item.wave_year"></span>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                                <template x-if="!(item.section === 'katalog' || item.type === 'bimtek.published' || item.type === 'course.published' || item.thumbnail || item.wave_label)">
                                    <div class="w-9 h-9 shrink-0 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-300 flex items-center justify-center">
                                        <i class="fa-regular fa-bell text-sm" aria-hidden="true"></i>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <template x-if="item.section === 'perpustakaan' || item.type === 'library.published'">
                            <div class="shrink-0 mt-0.5">
                                <template x-if="item.thumbnail">
                                    <div class="relative w-12 sm:w-14 aspect-[4/5] rounded overflow-hidden bg-[#13416B] border border-slate-200/80 dark:border-slate-700">
                                        <img :src="item.thumbnail" :alt="item.title" class="w-full h-full object-cover" loading="lazy">
                                    </div>
                                </template>
                                <template x-if="!item.thumbnail">
                                    <div class="w-12 sm:w-14 aspect-[4/5] shrink-0 rounded bg-[#13416B] text-white/85 flex items-center justify-center">
                                        <i class="fa-regular fa-bookmark text-sm" aria-hidden="true"></i>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <div class="min-w-0 flex-1 pr-1">
                            <p class="text-[13px] leading-snug line-clamp-2 break-words text-slate-900 dark:text-white group-hover:text-[#13416B] dark:group-hover:text-slate-200 transition-colors"
                               :class="!item.read ? 'font-semibold' : 'font-medium text-slate-700'"
                               x-text="item.title"></p>

                            <template x-if="item.description || item.message">
                                <p class="mt-0.5 text-xs leading-relaxed text-slate-500 dark:text-slate-300 line-clamp-2 break-words"
                                   x-text="item.description || item.message"></p>
                            </template>
                            
                            <p class="mt-1.5 text-[11px] text-slate-400 dark:text-slate-400" x-text="item.time"></p>
                        </div>

                        <button type="button" @click.stop="dismiss(item)" :disabled="busy" aria-label="Hapus notifikasi"
                            class="grid h-6 w-6 shrink-0 cursor-pointer place-items-center rounded-md text-slate-400 dark:text-slate-500 opacity-80 sm:opacity-0 sm:group-hover:opacity-100 sm:focus-visible:opacity-100 transition-opacity hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-slate-700 dark:hover:text-white disabled:cursor-not-allowed">
                            <i class="fas fa-times text-[11px]" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
    /* Seed (render server) + konfigurasi — semuanya di konteks JS. */
    const NOTIF_SEED = {!! json_encode($notifItems->map->toPayload()->values()->all(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!};
    const NOTIF_UNREAD = {{ (int) $notifUnread }};
    const NOTIF_POLL_MS = {{ max(10, (int) config('dashboard.notifications.poll_interval', 30)) }} * 1000;
    const NOTIF_ROUTES = {
        latest: @js(route('notifications.latest')),
        readAll: @js(route('notifications.read-all')),
        read: @js(route('notifications.read', ['notification' => '__ID__'])),
        destroy: @js(route('notifications.destroy', ['notification' => '__ID__'])),
    };

    function notificationBell() {
        return {
            open: false,
            busy: false,
            activeTab: 'semua',
            items: Array.isArray(NOTIF_SEED) ? NOTIF_SEED : [],
            unreadCount: parseInt(NOTIF_UNREAD, 10) || 0,
            timer: null,

            get filteredItems() {
                const isCatalog = (i) => i.section === 'katalog' || i.type === 'bimtek.published' || i.type === 'course.published';
                const isLibrary = (i) => i.section === 'perpustakaan' || i.type === 'library.published';

                if (this.activeTab === 'katalog') {
                    return this.items.filter(isCatalog);
                }
                if (this.activeTab === 'perpustakaan') {
                    return this.items.filter(isLibrary);
                }

                // Di tab 'semua': urutan section katalog dulu, baru koleksi perpustakaan
                const katalogItems = this.items.filter(isCatalog);
                const perpustakaanItems = this.items.filter(isLibrary);
                const otherItems = this.items.filter(i => !isCatalog(i) && !isLibrary(i));
                return [...katalogItems, ...perpustakaanItems, ...otherItems];
            },

            isFirstOfSection(item, index) {
                if (this.activeTab !== 'semua') return false;
                const isLib = item.section === 'perpustakaan' || item.type === 'library.published';
                if (!isLib) return false;
                if (index === 0) return true;
                const prev = this.filteredItems[index - 1];
                return prev && prev.section !== 'perpustakaan' && prev.type !== 'library.published';
            },

            boot() {
                // Penyegar ringan: notifikasi sudah tersimpan saat kejadian
                // terjadi; polling ini hanya menarik tampilan terbaru.
                this.timer = setInterval(() => this.refresh(), NOTIF_POLL_MS);

                document.addEventListener('visibilitychange', () => {
                    if (document.visibilityState === 'visible') this.refresh();
                });
            },

            get badgeLabel() {
                return this.unreadCount > 99 ? '99+' : String(this.unreadCount);
            },

            toggle() {
                this.open = !this.open;
                if (this.open) this.refresh();
            },

            token() {
                return document.querySelector('meta[name="csrf-token"]')?.content || '';
            },

            async send(url, method = 'POST') {
                const response = await fetch(url, {
                    method,
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.token(),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({})
                });

                return response.json();
            },

            async refresh() {
                try {
                    const response = await fetch(NOTIF_ROUTES.latest, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin'
                    });

                    if (!response.ok) return;

                    const payload = await response.json();
                    if (!payload || !Array.isArray(payload.items)) return;

                    this.items = payload.items;
                    this.unreadCount = parseInt(payload.unread_count, 10) || 0;
                } catch (error) {
                    /* biarkan tampilan terakhir yang tampil */
                }
            },

            async markAll() {
                if (this.busy || this.unreadCount === 0) return;

                this.busy = true;
                try {
                    await this.send(NOTIF_ROUTES.readAll);
                    this.items = this.items.map(item => ({ ...item, read: true }));
                    this.unreadCount = 0;
                } finally {
                    this.busy = false;
                }
            },

            async openItem(item) {
                if (!item.read) {
                    item.read = true;
                    this.unreadCount = Math.max(0, this.unreadCount - 1);
                    this.send(NOTIF_ROUTES.read.replace('__ID__', item.id)).catch(() => {});
                }

                this.open = false;

                if (item.link) window.location.href = item.link;
            },

            /* Buang satu notifikasi lewat tombol X */
            async dismiss(item) {
                const index = this.items.findIndex(i => i.id === item.id);
                if (index === -1) return;

                // Hilangkan dari tampilan (optimistis), lalu simpan ke server.
                this.items.splice(index, 1);
                if (!item.read) {
                    this.unreadCount = Math.max(0, this.unreadCount - 1);
                }

                try {
                    const result = await this.send(NOTIF_ROUTES.destroy.replace('__ID__', item.id), 'DELETE');
                    if (typeof result.unread_count === 'number') {
                        this.unreadCount = result.unread_count;
                    }
                } catch (error) {
                    // Gagal simpan → kembalikan ke tampilan.
                    await this.refresh();
                }
            },

            /* Buang semua notifikasi yang terlihat (tombol X di kepala panel) */
            async clearAll() {
                if (this.busy || this.items.length === 0) return;

                this.busy = true;
                const snapshot = [...this.items];

                try {
                    await Promise.allSettled(
                        snapshot.map(item => this.send(NOTIF_ROUTES.destroy.replace('__ID__', item.id), 'DELETE'))
                    );
                    this.items = [];
                    this.unreadCount = 0;
                } finally {
                    this.busy = false;
                }
            },
        };
    }
</script>
