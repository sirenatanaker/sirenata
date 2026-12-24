<!-- Navbar berada di lapisan bawah Sidebar (z-40). -->
@php $isUserNav = auth()->check() && auth()->user()->hasRole('user'); @endphp
<nav class="fixed top-0 z-40 w-full bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 transition-all duration-300"
    :class="sidebarOpen ? '{{ $isUserNav ? 'md:pl-[228px]' : 'md:pl-64' }} pl-0' : '{{ $isUserNav ? 'md:pl-[68px]' : 'md:pl-20' }} pl-0'">

    <div
        class="px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between w-full gap-3 sm:gap-6 min-h-[72px] sm:min-h-[80px]">

        <!-- Bagian Kiri & Tengah (Toggle + Searchbar) -->
        <div class="flex items-center flex-1 gap-3 sm:gap-5">

            <!-- Tombol Hamburger: Muncul di Navbar saat Sidebar Terbuka (semua role di desktop/tablet) atau di mobile (admin) -->
            @if (auth()->check() && auth()->user()->hasRole('user'))
                <button @click="typeof toggleSidebar === 'function' ? toggleSidebar() : (sidebarOpen = !sidebarOpen)"
                    type="button"
                    class="w-10 h-10 items-center justify-center rounded-xl cursor-pointer text-slate-600 dark:text-slate-300 transition-colors hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-[#13416B] dark:hover:text-white focus:outline-none shrink-0"
                    :class="sidebarOpen ? 'hidden md:inline-flex' : 'hidden'"
                    :title="sidebarOpen ? 'Sembunyikan menu' : 'Buka menu'"
                    aria-label="Toggle menu">
                    <i class="fa-solid fa-bars-staggered text-lg" aria-hidden="true"></i>
                </button>
            @else
                <button @click="typeof toggleSidebar === 'function' ? toggleSidebar() : (sidebarOpen = !sidebarOpen)"
                    type="button"
                    class="w-10 h-10 items-center justify-center rounded-xl cursor-pointer text-slate-600 dark:text-slate-300 transition-colors hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-[#13416B] dark:hover:text-white focus:outline-none shrink-0"
                    :class="sidebarOpen ? 'inline-flex' : 'inline-flex md:hidden'"
                    :title="sidebarOpen ? 'Sembunyikan menu' : 'Buka menu'"
                    aria-label="Toggle menu">
                    <i class="fa-solid fa-bars-staggered text-lg" aria-hidden="true"></i>
                </button>
            @endif

            <!-- Logo di Navbar: Hanya muncul di desktop/tablet ketika sidebar tertutup (mini), tidak muncul di mobile -->
            <div class="hidden items-center gap-2.5 shrink-0" :class="sidebarOpen ? 'md:hidden' : 'md:flex'">
                <a href="{{ route('landingpage.index') }}" class="flex items-center gap-2.5 group">
                    <img src="{{ asset('images/logo.png') }}" class="h-8 w-auto shrink-0 group-hover:scale-105 transition-transform dark:brightness-0 dark:invert" alt="Logo SIRENATA">
                    <div class="leading-tight">
                        <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-base font-bold tracking-[0.03em] text-[#13416B] dark:text-white">SIRENATA</span>
                        <span class="block font-['Plus_Jakarta_Sans',sans-serif] text-[10px] font-medium text-slate-500 dark:text-slate-400">Kementerian Ketenagakerjaan RI</span>
                    </div>
                </a>
            </div>

            @if (auth()->check() && auth()->user()->hasRole('user'))

                <div class="flex-1 w-full max-w-full relative" x-data="searchSuggest()" x-effect="document.body.classList.toggle('overflow-hidden', mobileOpen)" @click.outside="isOpen = false">
                    
                    <button type="button" @click="openMobileSearch()"
                        class="sm:hidden w-full min-h-[40px] bg-slate-50 dark:bg-slate-700/50 border border-slate-200 dark:border-slate-600 rounded-lg flex items-center gap-2 px-3 py-2 transition-colors text-left group">
                        <i class="fas fa-search text-xs text-slate-400 group-hover:text-[#13416B] dark:group-hover:text-white transition-colors shrink-0" aria-hidden="true"></i>
                        <span class="text-xs truncate"
                              :class="query ? 'text-slate-900 dark:text-white font-medium' : 'text-slate-500 dark:text-slate-400'"
                              x-text="query || 'Cari kursus atau koleksi pustaka...'"></span>
                    </button>

                    <div class="hidden sm:block relative w-full group">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                            <i class="fas fa-search text-xs text-slate-400 transition-colors group-focus-within:text-[#13416B] dark:group-focus-within:text-white" aria-hidden="true"></i>
                        </div>

                        <input type="text" x-ref="desktopSearchInput" x-model="query"
                            @input.debounce.300ms="fetchResults"
                            @focus="if(query.trim().length >= 2) isOpen = true"
                            @keydown.escape="isOpen = false"
                            class="bg-slate-50 dark:bg-slate-700/50 border border-slate-200 dark:border-slate-600 hover:border-slate-300 focus:bg-white dark:focus:bg-slate-800 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-400 text-sm rounded-lg focus:outline-none focus:ring-2 focus:ring-[#13416B]/15 focus:border-[#13416B] dark:focus:border-white block w-full ps-10 pe-10 py-2.5 transition-colors"
                            placeholder="Cari kursus atau koleksi pustaka..." autocomplete="off">

                        <div class="absolute inset-y-0 end-0 flex items-center pe-2.5">
                            <template x-if="isLoading">
                                <i class="fas fa-circle-notch fa-spin text-[#13416B] dark:text-white text-xs me-1" aria-hidden="true"></i>
                            </template>
                            <template x-if="!isLoading && query.length > 0">
                                <button type="button" @click="clearQuery(); $refs.desktopSearchInput?.focus()"
                                    aria-label="Hapus kata kunci"
                                    class="w-6 h-6 rounded-md text-slate-400 hover:text-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 flex items-center justify-center transition-colors cursor-pointer">
                                    <i class="fas fa-times text-xs" aria-hidden="true"></i>
                                </button>
                            </template>
                        </div>
                    </div>

                    <div x-show="isOpen" x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-1" x-cloak
                        class="hidden sm:flex absolute top-full inset-x-0 mt-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-lg z-50 overflow-hidden w-full max-h-[75vh] flex-col">

                        <div class="overflow-y-auto divide-y divide-slate-100 dark:divide-slate-700/60 hide-scrollbar">

                            <template
                                x-if="!isLoading && enrolledCourses.length === 0 && availableCatalogs.length === 0 && catalogCategories.length === 0 && libraries.length === 0 && query.trim().length >= 2">
                                <div class="px-5 py-7 text-center">
                                    <p class="text-sm font-semibold text-slate-800 dark:text-white">
                                        Tidak ada hasil untuk "<span x-text="query.trim()"></span>"
                                    </p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                        Coba kata kunci lain berdasarkan nama pelatihan, event, atau judul pustaka.
                                    </p>
                                </div>
                            </template>

                            <template x-if="enrolledCourses.length > 0">
                                <div class="py-2">
                                    <div class="px-4 pt-1 pb-1.5 text-xs font-semibold text-slate-500 dark:text-slate-400">
                                        Kursus Saya
                                    </div>
                                    <ul>
                                        <template x-for="item in enrolledCourses" :key="item.url">
                                            <li>
                                                <a :href="item.url"
                                                    class="flex items-center gap-3.5 px-4 py-2.5 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors group">
                                                    <div class="relative w-24 aspect-video rounded-md overflow-hidden shrink-0 border border-slate-200 dark:border-slate-700"
                                                        :style="!item.cover ? `background-color: ${item.bg_hex || '#13416B'}` : ''">
                                                        <img x-show="item.cover" :src="item.cover" :alt="item.title"
                                                            class="w-full h-full object-cover" loading="lazy">
                                                        <div class="absolute inset-0 pointer-events-none"
                                                            style="background: linear-gradient(to top, rgba(15, 23, 42, 0.85) 0%, rgba(15, 23, 42, 0.25) 55%, rgba(15, 23, 42, 0) 100%);"></div>
                                                        <template x-if="item.wave_label">
                                                            <div class="absolute inset-0 flex flex-col justify-end p-1.5 pointer-events-none" style="font-family: 'Oswald', sans-serif;">
                                                                <span class="text-[10px] font-semibold text-white leading-tight truncate" x-text="item.wave_label"></span>
                                                                <span x-show="item.wave_year" class="text-[8px] text-white/85 leading-tight tabular-nums" x-text="item.wave_year"></span>
                                                            </div>
                                                        </template>
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <p class="text-sm font-semibold text-slate-900 dark:text-white line-clamp-2 leading-snug group-hover:text-[#13416B] dark:group-hover:text-white"
                                                            x-text="item.title"></p>
                                                        <p class="text-xs text-slate-500 dark:text-slate-400 truncate mt-1"
                                                            x-text="item.subtitle"></p>
                                                    </div>
                                                    <i class="fas fa-chevron-right text-[11px] text-slate-300 group-hover:text-slate-500 transition-colors shrink-0" aria-hidden="true"></i>
                                                </a>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                            </template>

                            <template x-if="availableCatalogs.length > 0">
                                <div class="py-2">
                                    <div class="px-4 pt-1 pb-1.5 text-xs font-semibold text-slate-500 dark:text-slate-400">
                                        Katalog Pelatihan
                                    </div>
                                    <ul>
                                        <template x-for="item in availableCatalogs" :key="item.url">
                                            <li>
                                                <a :href="item.url"
                                                    class="flex items-center gap-3.5 px-4 py-2.5 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors group">
                                                    <div class="relative w-24 aspect-video rounded-md overflow-hidden shrink-0 border border-slate-200 dark:border-slate-700"
                                                        :style="!item.cover ? `background-color: ${item.bg_hex || '#13416B'}` : ''">
                                                        <img x-show="item.cover" :src="item.cover" :alt="item.title"
                                                            class="w-full h-full object-cover" loading="lazy">
                                                        <div class="absolute inset-0 pointer-events-none"
                                                            style="background: linear-gradient(to top, rgba(15, 23, 42, 0.85) 0%, rgba(15, 23, 42, 0.25) 55%, rgba(15, 23, 42, 0) 100%);"></div>
                                                        <template x-if="item.wave_label">
                                                            <div class="absolute inset-0 flex flex-col justify-end p-1.5 pointer-events-none" style="font-family: 'Oswald', sans-serif;">
                                                                <span class="text-[10px] font-semibold text-white leading-tight truncate" x-text="item.wave_label"></span>
                                                                <span x-show="item.wave_year" class="text-[8px] text-white/85 leading-tight tabular-nums" x-text="item.wave_year"></span>
                                                            </div>
                                                        </template>
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <p class="text-sm font-semibold text-slate-900 dark:text-white line-clamp-2 leading-snug group-hover:text-[#13416B] dark:group-hover:text-white"
                                                            x-text="item.title"></p>
                                                        <p class="text-xs text-slate-500 dark:text-slate-400 truncate mt-1"
                                                            x-text="item.subtitle"></p>
                                                    </div>
                                                    <i class="fas fa-chevron-right text-[11px] text-slate-300 group-hover:text-slate-500 transition-colors shrink-0" aria-hidden="true"></i>
                                                </a>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                            </template>

                            <template x-if="libraries.length > 0">
                                <div class="py-2">
                                    <div class="px-4 pt-1 pb-1.5 text-xs font-semibold text-slate-500 dark:text-slate-400">
                                        Koleksi Perpustakaan
                                    </div>
                                    <ul>
                                        <template x-for="item in libraries" :key="item.url">
                                            <li>
                                                <a :href="item.url"
                                                    class="flex items-center gap-3.5 px-4 py-2.5 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors group">
                                                    <div class="relative w-11 h-14 rounded overflow-hidden flex items-center justify-center shrink-0 border border-slate-200 dark:border-slate-700 bg-[#13416B]">
                                                        <img x-show="item.cover" :src="item.cover" :alt="item.title"
                                                            class="w-full h-full object-cover" loading="lazy">
                                                        <i x-show="!item.cover" class="fas fa-book text-white/80 text-xs" aria-hidden="true"></i>
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <p class="text-sm font-semibold text-slate-900 dark:text-white line-clamp-2 leading-snug group-hover:text-[#13416B] dark:group-hover:text-white"
                                                            x-text="item.title"></p>
                                                        <p class="text-xs text-slate-500 dark:text-slate-400 truncate mt-1"
                                                            x-text="item.subtitle"></p>
                                                    </div>
                                                    <i class="fas fa-chevron-right text-[11px] text-slate-300 group-hover:text-slate-500 transition-colors shrink-0" aria-hidden="true"></i>
                                                </a>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                            </template>

                        </div>
                    </div>

                    <div x-show="mobileOpen" x-cloak style="display: none;"
                        class="fixed inset-0 z-50 sm:hidden flex items-end justify-center"
                        role="dialog" aria-modal="true" aria-label="Pencarian">

                        <div x-show="mobileOpen"
                            x-transition.opacity.duration.200ms
                            @click="closeMobileSearch()"
                            class="absolute inset-0 bg-slate-900/60"></div>

                        <div x-show="mobileOpen"
                            x-transition:enter="transition ease-out duration-250 transform"
                            x-transition:enter-start="translate-y-full"
                            x-transition:enter-end="translate-y-0"
                            x-transition:leave="transition ease-in duration-200 transform"
                            x-transition:leave-start="translate-y-0"
                            x-transition:leave-end="translate-y-full"
                            @keydown.escape.window="closeMobileSearch()"
                            class="relative w-full max-h-[85vh] flex flex-col bg-white dark:bg-slate-800 rounded-t-2xl shadow-xl border-t border-slate-200 dark:border-slate-700 overflow-hidden">

                            <div class="pt-2.5 pb-1 flex justify-center bg-white dark:bg-slate-800 shrink-0">
                                <div class="w-10 h-1 bg-slate-300 dark:bg-slate-600 rounded-full" aria-hidden="true"></div>
                            </div>

                            <div class="px-4 pt-1 pb-3 border-b border-slate-100 dark:border-slate-700/60 bg-white dark:bg-slate-800 shrink-0">
                                <div class="flex items-center gap-2">
                                    <div class="relative flex-1 group">
                                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                            <i class="fas fa-search text-xs text-slate-400 group-focus-within:text-[#13416B] dark:group-focus-within:text-white" aria-hidden="true"></i>
                                        </div>

                                        <input type="text" x-ref="mobileSearchInput" x-model="query" @input.debounce.300ms="fetchResults"
                                            class="bg-slate-50 dark:bg-slate-700/60 border border-slate-200 dark:border-slate-600 text-slate-900 dark:text-white placeholder-slate-400 text-xs rounded-lg focus:outline-none focus:ring-2 focus:ring-[#13416B]/15 focus:border-[#13416B] block w-full ps-8 pe-8 py-2.5 transition-colors"
                                            placeholder="Cari kursus atau koleksi pustaka..." autocomplete="off">

                                        <div class="absolute inset-y-0 end-0 flex items-center pe-2">
                                            <template x-if="isLoading">
                                                <i class="fas fa-circle-notch fa-spin text-[#13416B] dark:text-white text-xs me-1" aria-hidden="true"></i>
                                            </template>
                                            <template x-if="!isLoading && query.length > 0">
                                                <button type="button" @click="clearQuery()" aria-label="Hapus kata kunci"
                                                    class="w-6 h-6 rounded-md text-slate-400 hover:text-slate-700 flex items-center justify-center">
                                                    <i class="fas fa-times text-xs" aria-hidden="true"></i>
                                                </button>
                                            </template>
                                        </div>
                                    </div>

                                    <button type="button" @click="closeMobileSearch()" class="min-h-[40px] px-2.5 text-xs font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white shrink-0">
                                        Tutup
                                    </button>
                                </div>
                            </div>

                            <div class="overflow-y-auto flex-1 divide-y divide-slate-100 dark:divide-slate-700/60 custom-scrollbar">

                                <template x-if="query.trim().length < 2">
                                    <div class="py-8 px-5 text-center">
                                        <p class="text-xs font-semibold text-slate-700 dark:text-white">Pencarian Cepat</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-xs mx-auto leading-relaxed">
                                            Ketik minimal 2 karakter untuk mencari kursus, event pelatihan, atau koleksi perpustakaan.
                                        </p>
                                    </div>
                                </template>

                                <template x-if="!isLoading && enrolledCourses.length === 0 && availableCatalogs.length === 0 && catalogCategories.length === 0 && libraries.length === 0 && query.trim().length >= 2">
                                    <div class="py-8 px-5 text-center">
                                        <p class="text-xs font-semibold text-slate-800 dark:text-white">
                                            Tidak ada hasil untuk "<span x-text="query.trim()"></span>"
                                        </p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Coba kata kunci lain yang lebih umum.</p>
                                    </div>
                                </template>

                                <template x-if="enrolledCourses.length > 0">
                                    <div class="py-2.5">
                                        <div class="px-4 pb-1.5 text-xs font-semibold text-slate-500 dark:text-slate-400">
                                            Kursus Saya
                                        </div>
                                        <ul>
                                            <template x-for="item in enrolledCourses" :key="item.url">
                                                <li>
                                                    <a :href="item.url" @click="closeMobileSearch()"
                                                        class="flex items-center gap-3 px-4 py-2.5 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                                        <div class="relative w-20 aspect-video rounded-md overflow-hidden shrink-0 border border-slate-200 dark:border-slate-700"
                                                            :style="!item.cover ? `background-color: ${item.bg_hex || '#13416B'}` : ''">
                                                            <img x-show="item.cover" :src="item.cover" :alt="item.title"
                                                                class="w-full h-full object-cover" loading="lazy">
                                                            <div class="absolute inset-0 pointer-events-none"
                                                                style="background: linear-gradient(to top, rgba(15, 23, 42, 0.85) 0%, rgba(15, 23, 42, 0.25) 55%, rgba(15, 23, 42, 0) 100%);"></div>
                                                            <template x-if="item.wave_label">
                                                                <div class="absolute inset-0 flex flex-col justify-end p-1 pointer-events-none" style="font-family: 'Oswald', sans-serif;">
                                                                    <span class="text-[9px] font-semibold text-white leading-tight truncate" x-text="item.wave_label"></span>
                                                                    <span x-show="item.wave_year" class="text-[8px] text-white/85 leading-tight tabular-nums" x-text="item.wave_year"></span>
                                                                </div>
                                                            </template>
                                                        </div>
                                                        <div class="flex-1 min-w-0">
                                                            <p class="text-[13px] font-semibold text-slate-900 dark:text-white line-clamp-2 leading-snug"
                                                                x-text="item.title"></p>
                                                            <p class="text-xs text-slate-500 dark:text-slate-400 truncate mt-0.5"
                                                                x-text="item.subtitle"></p>
                                                        </div>
                                                        <i class="fas fa-chevron-right text-[10px] text-slate-300 shrink-0" aria-hidden="true"></i>
                                                    </a>
                                                </li>
                                            </template>
                                        </ul>
                                    </div>
                                </template>

                                <template x-if="availableCatalogs.length > 0">
                                    <div class="py-2.5">
                                        <div class="px-4 pb-1.5 text-xs font-semibold text-slate-500 dark:text-slate-400">
                                            Katalog Pelatihan
                                        </div>
                                        <ul>
                                            <template x-for="item in availableCatalogs" :key="item.url">
                                                <li>
                                                    <a :href="item.url" @click="closeMobileSearch()"
                                                        class="flex items-center gap-3 px-4 py-2.5 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                                        <div class="relative w-20 aspect-video rounded-md overflow-hidden shrink-0 border border-slate-200 dark:border-slate-700"
                                                            :style="!item.cover ? `background-color: ${item.bg_hex || '#13416B'}` : ''">
                                                            <img x-show="item.cover" :src="item.cover" :alt="item.title"
                                                                class="w-full h-full object-cover" loading="lazy">
                                                            <div class="absolute inset-0 pointer-events-none"
                                                                style="background: linear-gradient(to top, rgba(15, 23, 42, 0.85) 0%, rgba(15, 23, 42, 0.25) 55%, rgba(15, 23, 42, 0) 100%);"></div>
                                                            <template x-if="item.wave_label">
                                                                <div class="absolute inset-0 flex flex-col justify-end p-1 pointer-events-none" style="font-family: 'Oswald', sans-serif;">
                                                                    <span class="text-[9px] font-semibold text-white leading-tight truncate" x-text="item.wave_label"></span>
                                                                    <span x-show="item.wave_year" class="text-[8px] text-white/85 leading-tight tabular-nums" x-text="item.wave_year"></span>
                                                                </div>
                                                            </template>
                                                        </div>
                                                        <div class="flex-1 min-w-0">
                                                            <p class="text-[13px] font-semibold text-slate-900 dark:text-white line-clamp-2 leading-snug"
                                                                x-text="item.title"></p>
                                                            <p class="text-xs text-slate-500 dark:text-slate-400 truncate mt-0.5"
                                                                x-text="item.subtitle"></p>
                                                        </div>
                                                        <i class="fas fa-chevron-right text-[10px] text-slate-300 shrink-0" aria-hidden="true"></i>
                                                    </a>
                                                </li>
                                            </template>
                                        </ul>
                                    </div>
                                </template>

                                <template x-if="libraries.length > 0">
                                    <div class="py-2.5">
                                        <div class="px-4 pb-1.5 text-xs font-semibold text-slate-500 dark:text-slate-400">
                                            Koleksi Perpustakaan
                                        </div>
                                        <ul>
                                            <template x-for="item in libraries" :key="item.url">
                                                <li>
                                                    <a :href="item.url" @click="closeMobileSearch()"
                                                        class="flex items-center gap-3 px-4 py-2.5 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                                        <div class="relative w-10 h-13 rounded overflow-hidden flex items-center justify-center shrink-0 border border-slate-200 dark:border-slate-700 bg-[#13416B]">
                                                            <img x-show="item.cover" :src="item.cover" :alt="item.title"
                                                                class="w-full h-full object-cover" loading="lazy">
                                                            <i x-show="!item.cover" class="fas fa-book text-white/80 text-xs" aria-hidden="true"></i>
                                                        </div>
                                                        <div class="flex-1 min-w-0">
                                                            <p class="text-[13px] font-semibold text-slate-900 dark:text-white line-clamp-2 leading-snug"
                                                                x-text="item.title"></p>
                                                            <p class="text-xs text-slate-500 dark:text-slate-400 truncate mt-0.5"
                                                                x-text="item.subtitle"></p>
                                                        </div>
                                                        <i class="fas fa-chevron-right text-[10px] text-slate-300 shrink-0" aria-hidden="true"></i>
                                                    </a>
                                                </li>
                                            </template>
                                        </ul>
                                    </div>
                                </template>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- SCRIPT ALPINE AJAX -->
                <script>
                    function searchSuggest() {
                        return {
                            query: '',
                            isOpen: false,
                            mobileOpen: false,
                            isLoading: false,
                            enrolledCourses: [],
                            availableCatalogs: [],
                            catalogCategories: [],
                            libraries: [],
                            openMobileSearch() {
                                this.mobileOpen = true;
                                this.isOpen = false;
                                setTimeout(() => {
                                    if (this.$refs.mobileSearchInput) {
                                        this.$refs.mobileSearchInput.focus();
                                    }
                                }, 150);
                                if (this.query.trim().length >= 2) {
                                    this.fetchResults();
                                }
                            },
                            closeMobileSearch() {
                                this.mobileOpen = false;
                            },
                            clearQuery() {
                                this.query = '';
                                this.enrolledCourses = [];
                                this.availableCatalogs = [];
                                this.catalogCategories = [];
                                this.libraries = [];
                                if (this.$refs.mobileSearchInput) {
                                    this.$refs.mobileSearchInput.focus();
                                }
                            },
                            fetchResults() {
                                if (this.query.trim().length < 2) {
                                    this.isOpen = false;
                                    this.enrolledCourses = [];
                                    this.availableCatalogs = [];
                                    this.catalogCategories = [];
                                    this.libraries = [];
                                    return;
                                }

                                this.isLoading = true;
                                if (!this.mobileOpen) {
                                    this.isOpen = true;
                                }

                                fetch(`{{ route('user.search.suggest') }}?q=${encodeURIComponent(this.query)}`, {
                                        headers: {
                                            'Accept': 'application/json',
                                            'X-Requested-With': 'XMLHttpRequest'
                                        }
                                    })
                                    .then(res => res.json())
                                    .then(data => {
                                        this.enrolledCourses = data.enrolled_courses || [];
                                        this.availableCatalogs = data.available_catalogs || [];
                                        this.catalogCategories = data.catalog_categories || [];
                                        this.libraries = data.libraries || [];
                                        this.isLoading = false;
                                    })
                                    .catch(err => {
                                        console.error('Pencarian gagal:', err);
                                        this.isLoading = false;
                                    });
                            }
                        }
                    }
                </script>
            @endif

        </div>

        <!-- Bagian Kanan (Notifikasi & Profil) -->
        @auth
            <div class="flex items-center gap-2 sm:gap-4 shrink-0">
                
                <!-- Notifikasi In-App (User, Admin Provinsi, & Admin Kab/Kota) -->
                @if (auth()->user()->hasRole(['user', 'admin-province', 'admin-kab-kota']))
                    @include('dashboard::partials.notifications.dropdown')
                @endif

                <div class="relative shrink-0" x-data="{
                    open: false,
                    avatarUrl: @js(auth()->user()->avatar_url),
                    isDarkMode: window.isDarkMode ? window.isDarkMode() : false,
                    toggleDarkMode() {
                        if (window.toggleDarkMode) {
                            this.isDarkMode = window.toggleDarkMode();
                        }
                    }
                }" @dark-mode-toggled.window="isDarkMode = $event.detail.isDark" @avatar-updated.window="avatarUrl = $event.detail.url">
                    <button @click="open = !open"
                        class="rounded-full overflow-hidden focus:outline-none cursor-pointer border-2 border-transparent hover:border-[#13416B] transition-colors">
                        <img class="w-9 h-9 sm:w-11 sm:h-11 rounded-full object-cover"
                            :src="avatarUrl"
                            src="{{ auth()->user()->avatar_url }}"
                            alt="Foto profil {{ auth()->user()->name }}">
                    </button>

                    <div x-show="open" @click.outside="open = false" x-transition x-cloak
                        class="absolute right-0 top-full mt-3 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-xl w-64 z-50 overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/80 dark:bg-slate-900/40">
                            <p class="text-sm font-bold text-slate-800 dark:text-white truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mt-1">
                                {{ auth()->user()->roles->first()->name ?? 'User' }}</p>
                        </div>
                        <ul class="p-2 text-sm text-slate-700 dark:text-slate-300 space-y-1">
                            @if (auth()->user()->hasRole('user'))
                                <!-- Navigasi Khusus User: Informasi Saya, Sertifikat Saya, Pengaturan -->
                                <li>
                                    <a href="{{ route('user.profile') }}#personal"
                                        @click="open = false; window.dispatchEvent(new CustomEvent('switch-profile-tab', { detail: { tab: 'personal' } }))"
                                        class="flex items-center gap-3 p-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-[#13416B]/10 hover:text-[#13416B] dark:hover:bg-slate-700 dark:hover:text-white font-medium transition-colors">
                                        <i class="fas fa-user-circle w-4 shrink-0 text-center text-slate-400 dark:text-slate-500" aria-hidden="true"></i> Informasi Saya
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('user.profile') }}#certificates"
                                        @click="open = false; window.dispatchEvent(new CustomEvent('switch-profile-tab', { detail: { tab: 'certificates' } }))"
                                        class="flex items-center gap-3 p-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-[#13416B]/10 hover:text-[#13416B] dark:hover:bg-slate-700 dark:hover:text-white font-medium transition-colors">
                                        <i class="fas fa-award w-4 shrink-0 text-center text-slate-400 dark:text-slate-500" aria-hidden="true"></i> Sertifikat Saya
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('user.profile') }}#pengaturan"
                                        @click="open = false; window.dispatchEvent(new CustomEvent('switch-profile-tab', { detail: { tab: 'settings' } }))"
                                        class="flex items-center gap-3 p-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-[#13416B]/10 hover:text-[#13416B] dark:hover:bg-slate-700 dark:hover:text-white font-medium transition-colors">
                                        <i class="fas fa-gear w-4 shrink-0 text-center text-slate-400 dark:text-slate-500" aria-hidden="true"></i> Pengaturan
                                    </a>
                                </li>
                            @endif

                            {{-- Tombol Ganti Dark Mode di User Dropdown (Hanya untuk selain role user) --}}
                            @if (!auth()->user()->hasRole('user'))
                                <li>
                                    <button type="button" @click="toggleDarkMode()"
                                        class="flex w-full cursor-pointer items-center justify-between p-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-[#13416B]/10 hover:text-[#13416B] dark:hover:bg-slate-700 dark:hover:text-white font-medium transition-colors text-left group">
                                        <span class="flex items-center gap-3">
                                            <i class="fas fa-moon w-4 shrink-0 text-center text-slate-400 dark:text-slate-400" x-show="!isDarkMode" aria-hidden="true"></i>
                                            <svg x-show="isDarkMode" class="w-4 h-4 shrink-0 text-slate-400 dark:text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="12" cy="12" r="4"></circle>
                                                <path d="M12 2v2"></path>
                                                <path d="M12 20v2"></path>
                                                <path d="m4.93 4.93 1.41 1.41"></path>
                                                <path d="m17.66 17.66 1.41 1.41"></path>
                                                <path d="M2 12h2"></path>
                                                <path d="M20 12h2"></path>
                                                <path d="m6.34 17.66-1.41 1.41"></path>
                                                <path d="m19.07 4.93-1.41 1.41"></path>
                                            </svg>
                                            <span>Mode Gelap</span>
                                        </span>
                                        <!-- Saklar Mini Switch Toggle -->
                                        <div class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full border border-transparent transition-colors duration-200 ease-in-out"
                                            :class="isDarkMode ? 'bg-[#13416B] dark:bg-white' : 'bg-slate-200 dark:bg-slate-700'">
                                            <span class="pointer-events-none inline-block h-3.5 w-3.5 rounded-full bg-white dark:bg-slate-900 shadow-xs transform transition duration-200 ease-in-out"
                                                :class="isDarkMode ? 'translate-x-4.5' : 'translate-x-0.5'"></span>
                                        </div>
                                    </button>
                                </li>
                            @endif

                            <li class="my-1 border-t border-slate-100 dark:border-slate-700/60"></li>

                            <!-- MENU BANTUAN DINAMIS -->
                            <li>
                                <button type="button" @click="open = false; $dispatch('open-help-modal')"
                                    class="flex w-full cursor-pointer items-center gap-3 p-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-[#13416B]/10 hover:text-[#13416B] dark:hover:bg-slate-700 dark:hover:text-white font-medium transition-colors text-left">
                                    <i class="fas fa-question-circle w-4 shrink-0 text-center text-slate-400 dark:text-slate-500" aria-hidden="true"></i> Pusat Bantuan
                                </button>
                            </li>

                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="w-full">
                                    @csrf
                                    <button type="submit"
                                        class="flex w-full cursor-pointer items-center gap-3 p-2.5 rounded-xl text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 font-bold transition-colors text-left">
                                        <i class="fas fa-sign-out-alt w-4 shrink-0 text-center" aria-hidden="true"></i> Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        @endauth
    </div>
</nav>