<ul class="dashboard-sidebar-items flex flex-col gap-1.5 space-y-1 font-bold w-full transition-all duration-300"
    :class="sidebarOpen ? 'px-3' : 'px-2'">

    <!-- Dashboard -->
    @php $isDashboard = request()->routeIs('super-admin.dashboard'); @endphp
    <li>
        <a href="{{ route('super-admin.dashboard') }}"
            title="Dashboard"
            class="relative flex transition-all duration-200 group py-3 rounded-xl
            {{ $isDashboard
                ? 'text-[#13416B] font-bold bg-[#13416B]/10'
                : 'text-slate-500 hover:text-[#13416B] hover:bg-slate-100/70' }}"
            :class="sidebarOpen ? 'flex-row items-center justify-start px-3.5 gap-3.5' : 'flex-col items-center justify-center w-12 h-12 mx-auto p-0'">
            <span class="w-6 h-6 shrink-0 flex items-center justify-center transition-transform duration-200 group-hover:scale-110">
                @if ($isDashboard)
                    <!-- Solid House (Active) -->
                    <svg class="w-5 h-5 text-[#13416B]" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M11.47 3.84a.75.75 0 011.06 0l8.69 8.69a.75.75 0 101.06-1.06l-8.689-8.69a2.25 2.25 0 00-3.182 0l-8.69 8.69a.75.75 0 001.061 1.06l8.69-8.69z" />
                        <path d="M12 5.432l8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 01-.75-.75v-4.5a.75.75 0 00-.75-.75h-3a.75.75 0 00-.75.75V21a.75.75 0 01-.75.75H5.625a1.875 1.875 0 01-1.875-1.875v-6.198a2.29 2.29 0 00.091-.086L12 5.43z" />
                    </svg>
                @else
                    <!-- Outline House (Inactive) -->
                    <svg class="w-5 h-5 text-slate-500 group-hover:text-[#13416B]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                @endif
            </span>
            <span class="text-[15px] text-left leading-snug break-words"
                  :class="sidebarOpen ? 'block' : 'hidden'">Dashboard</span>
        </a>
    </li>

    <!-- Manajemen User (Dropdown) -->
    @php $isUserMgmt = request()->routeIs('super-admin.user-management*', 'super-admin.roles.*', 'super-admin.permissions.*'); @endphp
    <li x-data="{ open: {{ $isUserMgmt ? 'true' : 'false' }}, flyout: false }" @mouseleave="flyout = false" class="relative">
        <button @click="sidebarOpen ? open = !open : flyout = !flyout"
            type="button"
            title="Manajemen User"
            class="relative flex transition-all duration-200 group py-3 rounded-xl w-full cursor-pointer
            {{ $isUserMgmt
                ? 'text-[#13416B] font-bold bg-[#13416B]/10'
                : 'text-slate-500 hover:text-[#13416B] hover:bg-slate-100/70' }}"
            :class="sidebarOpen ? 'flex-row items-center justify-start px-3.5 gap-3.5' : 'flex-col items-center justify-center w-12 h-12 mx-auto p-0'">
            <span class="w-6 h-6 shrink-0 flex items-center justify-center transition-transform duration-200 group-hover:scale-110">
                @if ($isUserMgmt)
                    <!-- Solid User Group (Active) -->
                    <svg class="w-5 h-5 text-[#13416B]" viewBox="0 0 24 24" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.25 6.75a3.75 3.75 0 1 1 7.5 0 3.75 3.75 0 0 1-7.5 0ZM15.75 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM2.25 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM6.31 15.117A6.745 6.745 0 0 1 12 12a6.745 6.745 0 0 1 5.69 3.117C18.99 16.035 19.5 17.202 19.5 18.423v1.827H4.5v-1.827c0-1.221.51-2.388 1.81-3.306Z" clip-rule="evenodd" />
                    </svg>
                @else
                    <!-- Outline User Group (Inactive) -->
                    <svg class="w-5 h-5 text-slate-500 group-hover:text-[#13416B]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                    </svg>
                @endif
            </span>
            <span class="flex-1 text-[15px] text-left leading-snug break-words"
                  :class="sidebarOpen ? 'block' : 'hidden'">Manajemen User</span>
            <i x-show="sidebarOpen" class="fas fa-chevron-down w-3.5 shrink-0 text-xs text-slate-400 transition-transform duration-200"
               :class="{ 'rotate-180': open }" aria-hidden="true"></i>
        </button>

        <!-- Submenu Accordion (Expanded) -->
        <ul x-show="sidebarOpen && open" x-collapse x-cloak class="mt-1 space-y-1 pl-4">
            <li>
                <a href="{{ route('super-admin.user-management.index') }}"
                    class="flex items-center px-3.5 py-2.5 rounded-lg transition-colors text-sm leading-snug break-words font-semibold
                    {{ request()->routeIs('super-admin.user-management*')
                        ? 'text-[#13416B] bg-[#13416B]/10 font-bold'
                        : 'text-slate-500 hover:bg-slate-100 hover:text-[#13416B]' }}">
                    Manajemen User
                </a>
            </li>
            <li>
                <a href="{{ route('super-admin.roles.index') }}"
                    class="flex items-center px-3.5 py-2.5 rounded-lg transition-colors text-sm leading-snug break-words font-semibold
                    {{ request()->routeIs('super-admin.roles.*')
                        ? 'text-[#13416B] bg-[#13416B]/10 font-bold'
                        : 'text-slate-500 hover:bg-slate-100 hover:text-[#13416B]' }}">
                    Roles
                </a>
            </li>
            <li>
                <a href="{{ route('super-admin.permissions.index') }}"
                    class="flex items-center px-3.5 py-2.5 rounded-lg transition-colors text-sm leading-snug break-words font-semibold
                    {{ request()->routeIs('super-admin.permissions.*')
                        ? 'text-[#13416B] bg-[#13416B]/10 font-bold'
                        : 'text-slate-500 hover:bg-slate-100 hover:text-[#13416B]' }}">
                    Permission
                </a>
            </li>
        </ul>

        <!-- Submenu Flyout (Collapsed Mini Mode) -->
        <div x-show="!sidebarOpen && flyout" x-transition.opacity.duration.150ms x-cloak
             @click.outside="flyout = false"
             class="absolute left-full top-0 ms-2 w-64 bg-white border border-slate-200 rounded-xl shadow-xl py-2 z-50">
            <div class="px-3.5 py-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100 mb-1">
                Manajemen User
            </div>
            <ul class="space-y-0.5 px-1.5">
                <li>
                    <a href="{{ route('super-admin.user-management.index') }}"
                        class="block px-3.5 py-2.5 rounded-lg text-sm leading-snug break-words font-semibold transition-colors
                        {{ request()->routeIs('super-admin.user-management*') ? 'text-[#13416B] bg-[#13416B]/10 font-bold' : 'text-slate-600 hover:bg-slate-100 hover:text-[#13416B]' }}">
                        Manajemen User
                    </a>
                </li>
                <li>
                    <a href="{{ route('super-admin.roles.index') }}"
                        class="block px-3.5 py-2.5 rounded-lg text-sm leading-snug break-words font-semibold transition-colors
                        {{ request()->routeIs('super-admin.roles.*') ? 'text-[#13416B] bg-[#13416B]/10 font-bold' : 'text-slate-600 hover:bg-slate-100 hover:text-[#13416B]' }}">
                        Roles
                    </a>
                </li>
                <li>
                    <a href="{{ route('super-admin.permissions.index') }}"
                        class="block px-3.5 py-2.5 rounded-lg text-sm leading-snug break-words font-semibold transition-colors
                        {{ request()->routeIs('super-admin.permissions.*') ? 'text-[#13416B] bg-[#13416B]/10 font-bold' : 'text-slate-600 hover:bg-slate-100 hover:text-[#13416B]' }}">
                        Permission
                    </a>
                </li>
            </ul>
        </div>
    </li>

    <!-- Manajemen Instansi (Dropdown) -->
    @php $isInstansi = request()->routeIs('super-admin.lembaga.*', 'super-admin.instansi.*'); @endphp
    <li x-data="{ open: {{ $isInstansi ? 'true' : 'false' }}, flyout: false }" @mouseleave="flyout = false" class="relative">
        <button @click="sidebarOpen ? open = !open : flyout = !flyout"
            type="button"
            title="Manajemen Instansi"
            class="relative flex transition-all duration-200 group py-3 rounded-xl w-full cursor-pointer
            {{ $isInstansi
                ? 'text-[#13416B] font-bold bg-[#13416B]/10'
                : 'text-slate-500 hover:text-[#13416B] hover:bg-slate-100/70' }}"
            :class="sidebarOpen ? 'flex-row items-center justify-start px-3.5 gap-3.5' : 'flex-col items-center justify-center w-12 h-12 mx-auto p-0'">
            <span class="w-6 h-6 shrink-0 flex items-center justify-center transition-transform duration-200 group-hover:scale-110">
                @if ($isInstansi)
                    <!-- Solid Building Office (Active) -->
                    <svg class="w-5 h-5 text-[#13416B]" viewBox="0 0 24 24" fill="currentColor">
                        <path fill-rule="evenodd" d="M4.5 2.25a.75.75 0 0 0-.75.75v18c0 .414.336.75.75.75h15a.75.75 0 0 0 .75-.75V3a.75.75 0 0 0-.75-.75H4.5ZM6 6.75A.75.75 0 0 1 6.75 6h1.5A.75.75 0 0 1 9 6.75v1.5A.75.75 0 0 1 8.25 9h-1.5A.75.75 0 0 1 6 8.25v-1.5Zm4.5 0A.75.75 0 0 1 11.25 6h1.5a.75.75 0 0 1 .75.75v1.5a.75.75 0 0 1-.75.75h-1.5a.75.75 0 0 1-.75-.75v-1.5Zm4.5 0A.75.75 0 0 1 15.75 6h1.5a.75.75 0 0 1 .75.75v1.5a.75.75 0 0 1-.75.75h-1.5a.75.75 0 0 1-.75-.75v-1.5ZM6 11.25A.75.75 0 0 1 6.75 10.5h1.5a.75.75 0 0 1 .75.75v1.5a.75.75 0 0 1-.75.75h-1.5A.75.75 0 0 1 6 12.75v-1.5Zm4.5 0a.75.75 0 0 1 .75-.75h1.5a.75.75 0 0 1 .75.75v1.5a.75.75 0 0 1-.75.75h-1.5a.75.75 0 0 1-.75-.75v-1.5Zm4.5 0a.75.75 0 0 1 .75-.75h1.5a.75.75 0 0 1 .75.75v1.5a.75.75 0 0 1-.75.75h-1.5a.75.75 0 0 1-.75-.75v-1.5ZM6 15.75a.75.75 0 0 1 .75-.75h1.5a.75.75 0 0 1 .75.75v1.5A.75.75 0 0 1 8.25 18h-1.5A.75.75 0 0 1 6 17.25v-1.5Zm4.5 0a.75.75 0 0 1 .75-.75h1.5a.75.75 0 0 1 .75.75v1.5a.75.75 0 0 1-.75.75h-1.5a.75.75 0 0 1-.75-.75v-1.5Zm4.5 0a.75.75 0 0 1 .75-.75h1.5a.75.75 0 0 1 .75.75v1.5a.75.75 0 0 1-.75.75h-1.5a.75.75 0 0 1-.75-.75v-1.5Z" clip-rule="evenodd" />
                    </svg>
                @else
                    <!-- Outline Building Office (Inactive) -->
                    <svg class="w-5 h-5 text-slate-500 group-hover:text-[#13416B]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                    </svg>
                @endif
            </span>
            <span class="flex-1 text-[15px] text-left leading-snug break-words"
                  :class="sidebarOpen ? 'block' : 'hidden'">Manajemen Instansi</span>
            <i x-show="sidebarOpen" class="fas fa-chevron-down w-3.5 shrink-0 text-xs text-slate-400 transition-transform duration-200"
               :class="{ 'rotate-180': open }" aria-hidden="true"></i>
        </button>

        <!-- Submenu Accordion (Expanded) -->
        <ul x-show="sidebarOpen && open" x-collapse x-cloak class="mt-1 space-y-1 pl-4">
            <li>
                <a href="{{ route('super-admin.lembaga.index') }}"
                    class="flex items-center px-3.5 py-2.5 rounded-lg transition-colors text-sm leading-snug break-words font-semibold
                    {{ request()->routeIs('super-admin.lembaga.*')
                        ? 'text-[#13416B] bg-[#13416B]/10 font-bold'
                        : 'text-slate-500 hover:bg-slate-100 hover:text-[#13416B]' }}">
                    Pusat
                </a>
            </li>
            <li>
                <a href="{{ route('super-admin.instansi.index') }}"
                    class="flex items-center px-3.5 py-2.5 rounded-lg transition-colors text-sm leading-snug break-words font-semibold
                    {{ request()->routeIs('super-admin.instansi.*')
                        ? 'text-[#13416B] bg-[#13416B]/10 font-bold'
                        : 'text-slate-500 hover:bg-slate-100 hover:text-[#13416B]' }}">
                    Daerah
                </a>
            </li>
        </ul>

        <!-- Submenu Flyout (Collapsed Mini Mode) -->
        <div x-show="!sidebarOpen && flyout" x-transition.opacity.duration.150ms x-cloak
             @click.outside="flyout = false"
             class="absolute left-full top-0 ms-2 w-64 bg-white border border-slate-200 rounded-xl shadow-xl py-2 z-50">
            <div class="px-3.5 py-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100 mb-1">
                Manajemen Instansi
            </div>
            <ul class="space-y-0.5 px-1.5">
                <li>
                    <a href="{{ route('super-admin.lembaga.index') }}"
                        class="block px-3.5 py-2.5 rounded-lg text-sm leading-snug break-words font-semibold transition-colors
                        {{ request()->routeIs('super-admin.lembaga.*') ? 'text-[#13416B] bg-[#13416B]/10 font-bold' : 'text-slate-600 hover:bg-slate-100 hover:text-[#13416B]' }}">
                        Pusat
                    </a>
                </li>
                <li>
                    <a href="{{ route('super-admin.instansi.index') }}"
                        class="block px-3.5 py-2.5 rounded-lg text-sm leading-snug break-words font-semibold transition-colors
                        {{ request()->routeIs('super-admin.instansi.*') ? 'text-[#13416B] bg-[#13416B]/10 font-bold' : 'text-slate-600 hover:bg-slate-100 hover:text-[#13416B]' }}">
                        Daerah
                    </a>
                </li>
            </ul>
        </div>
    </li>

    <!-- Data Wilayah (API BPS) -->
    @php $isWilayah = request()->routeIs('super-admin.wilayah.*'); @endphp
    <li>
        <a href="{{ route('super-admin.wilayah.index') }}"
            title="Data Wilayah"
            class="relative flex transition-all duration-200 group py-3 rounded-xl
            {{ $isWilayah
                ? 'text-[#13416B] font-bold bg-[#13416B]/10'
                : 'text-slate-500 hover:text-[#13416B] hover:bg-slate-100/70' }}"
            :class="sidebarOpen ? 'flex-row items-center justify-start px-3.5 gap-3.5' : 'flex-col items-center justify-center w-12 h-12 mx-auto p-0'">
            <span class="w-6 h-6 shrink-0 flex items-center justify-center transition-transform duration-200 group-hover:scale-110">
                @if ($isWilayah)
                    <svg class="w-5 h-5 text-[#13416B]" viewBox="0 0 24 24" fill="currentColor">
                        <path fill-rule="evenodd" d="m11.54 22.351.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd" />
                    </svg>
                @else
                    <svg class="w-5 h-5 text-slate-500 group-hover:text-[#13416B]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                @endif
            </span>
            <span class="flex-1 text-[15px] text-left leading-snug break-words"
                  :class="sidebarOpen ? 'block' : 'hidden'">Data Wilayah</span>
        </a>
    </li>

    <!-- Integrasi SSO -->
    @php $isSso = request()->routeIs('super-admin.sso-clients.*'); @endphp
    <li>
        <a href="{{ route('super-admin.sso-clients.index') }}"
            title="Integrasi SSO"
            class="relative flex transition-all duration-200 group py-3 rounded-xl
            {{ $isSso
                ? 'text-[#13416B] font-bold bg-[#13416B]/10'
                : 'text-slate-500 hover:text-[#13416B] hover:bg-slate-100/70' }}"
            :class="sidebarOpen ? 'flex-row items-center justify-start px-3.5 gap-3.5' : 'flex-col items-center justify-center w-12 h-12 mx-auto p-0'">
            <span class="w-6 h-6 shrink-0 flex items-center justify-center transition-transform duration-200 group-hover:scale-110">
                @if ($isSso)
                    <svg class="w-5 h-5 text-[#13416B]" viewBox="0 0 24 24" fill="currentColor">
                        <path fill-rule="evenodd" d="M15.75 1.5a6.75 6.75 0 0 0-6.651 7.906c.067.39-.032.717-.221.906l-6.5 6.499a3 3 0 0 0-.878 2.121v2.818c0 .414.336.75.75.75H6a.75.75 0 0 0 .75-.75v-1.5h1.5A.75.75 0 0 0 9 19.5V18h1.5a.75.75 0 0 0 .53-.22l2.658-2.658c.19-.189.517-.288.906-.22A6.75 6.75 0 1 0 15.75 1.5Zm0 3a.75.75 0 0 0 0 1.5A2.25 2.25 0 0 1 18 8.25a.75.75 0 0 0 1.5 0 3.75 3.75 0 0 0-3.75-3.75Z" clip-rule="evenodd" />
                    </svg>
                @else
                    <svg class="w-5 h-5 text-slate-500 group-hover:text-[#13416B]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                    </svg>
                @endif
            </span>
            <span class="text-[15px] text-left leading-snug break-words"
                  :class="sidebarOpen ? 'block' : 'hidden'">Integrasi SSO</span>
        </a>
    </li>

    <!-- Log Aktivitas -->
    @php $isActivityLog = request()->routeIs('super-admin.activity-logs.*'); @endphp
    <li>
        <a href="{{ route('super-admin.activity-logs.index') }}"
            title="Log Aktivitas"
            class="relative flex transition-all duration-200 group py-3 rounded-xl
            {{ $isActivityLog
                ? 'text-[#13416B] font-bold bg-[#13416B]/10'
                : 'text-slate-500 hover:text-[#13416B] hover:bg-slate-100/70' }}"
            :class="sidebarOpen ? 'flex-row items-center justify-start px-3.5 gap-3.5' : 'flex-col items-center justify-center w-12 h-12 mx-auto p-0'">
            <span class="w-6 h-6 shrink-0 flex items-center justify-center transition-transform duration-200 group-hover:scale-110">
                @if ($isActivityLog)
                    <!-- Solid Clock / History (Active) -->
                    <svg class="w-5 h-5 text-[#13416B]" viewBox="0 0 24 24" fill="currentColor">
                        <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM12.75 6a.75.75 0 0 0-1.5 0v6c0 .414.336.75.75.75h4.5a.75.75 0 0 0 0-1.5h-3.75V6Z" clip-rule="evenodd" />
                    </svg>
                @else
                    <!-- Outline Clock / History (Inactive) -->
                    <svg class="w-5 h-5 text-slate-500 group-hover:text-[#13416B]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                @endif
            </span>
            <span class="text-[15px] text-left leading-snug break-words"
                  :class="sidebarOpen ? 'block' : 'hidden'">Log Aktivitas</span>
        </a>
    </li>

    <!-- Manajemen Konten (Dropdown: Berita, Galeri, FAQ) -->
    @php $isContentMgmt = request()->routeIs('super-admin.news.*', 'super-admin.gallery.*', 'super-admin.faq.*'); @endphp
    <li x-data="{ open: {{ $isContentMgmt ? 'true' : 'false' }}, flyout: false }" @mouseleave="flyout = false" class="relative">
        <button @click="sidebarOpen ? open = !open : flyout = !flyout"
            type="button"
            title="Manajemen Konten"
            class="relative flex transition-all duration-200 group py-3 rounded-xl w-full cursor-pointer
            {{ $isContentMgmt
                ? 'text-[#13416B] font-bold bg-[#13416B]/10'
                : 'text-slate-500 hover:text-[#13416B] hover:bg-slate-100/70' }}"
            :class="sidebarOpen ? 'flex-row items-center justify-start px-3.5 gap-3.5' : 'flex-col items-center justify-center w-12 h-12 mx-auto p-0'">
            <span class="w-6 h-6 shrink-0 flex items-center justify-center transition-transform duration-200 group-hover:scale-110">
                @if ($isContentMgmt)
                    <!-- Solid Newspaper / Content (Active) -->
                    <svg class="w-5 h-5 text-[#13416B]" viewBox="0 0 24 24" fill="currentColor">
                        <path fill-rule="evenodd" d="M4.125 3C3.089 3 2.25 3.84 2.25 4.875V18a3 3 0 0 0 3 3h15a3 3 0 0 1-3-3V4.875C17.25 3.839 16.41 3 15.375 3H4.125ZM12 9.75a.75.75 0 0 0 0 1.5h1.5a.75.75 0 0 0 0-1.5H12Zm-.75-2.25a.75.75 0 0 1 .75-.75h1.5a.75.75 0 0 1 0 1.5H12a.75.75 0 0 1-.75-.75ZM6 12.75a.75.75 0 0 0 0 1.5h7.5a.75.75 0 0 0 0-1.5H6Zm-.75 3.75a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5H6a.75.75 0 0 1-.75-.75ZM6 6.75a.75.75 0 0 0-.75.75v3c0 .414.336.75.75.75h3a.75.75 0 0 0 .75-.75v-3A.75.75 0 0 0 9 6.75H6Z" clip-rule="evenodd" />
                        <path d="M18.75 6.75h1.875c.621 0 1.125.504 1.125 1.125V18a1.5 1.5 0 0 1-3 0V6.75Z" />
                    </svg>
                @else
                    <!-- Outline Newspaper / Content (Inactive) -->
                    <svg class="w-5 h-5 text-slate-500 group-hover:text-[#13416B]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                    </svg>
                @endif
            </span>
            <span class="flex-1 text-[15px] text-left leading-snug break-words"
                  :class="sidebarOpen ? 'block' : 'hidden'">Manajemen Konten</span>
            <i x-show="sidebarOpen" class="fas fa-chevron-down w-3.5 shrink-0 text-xs text-slate-400 transition-transform duration-200"
               :class="{ 'rotate-180': open }" aria-hidden="true"></i>
        </button>

        <!-- Submenu Accordion (Expanded) -->
        <ul x-show="sidebarOpen && open" x-collapse x-cloak class="mt-1 space-y-1 pl-4">
            <li>
                <a href="{{ route('super-admin.news.index') }}"
                    class="flex items-center px-3.5 py-2.5 rounded-lg transition-colors text-sm leading-snug break-words font-semibold
                    {{ request()->routeIs('super-admin.news.*')
                        ? 'text-[#13416B] bg-[#13416B]/10 font-bold'
                        : 'text-slate-500 hover:bg-slate-100 hover:text-[#13416B]' }}">
                    Berita
                </a>
            </li>
            <li>
                <a href="{{ route('super-admin.gallery.index') }}"
                    class="flex items-center px-3.5 py-2.5 rounded-lg transition-colors text-sm leading-snug break-words font-semibold
                    {{ request()->routeIs('super-admin.gallery.*')
                        ? 'text-[#13416B] bg-[#13416B]/10 font-bold'
                        : 'text-slate-500 hover:bg-slate-100 hover:text-[#13416B]' }}">
                    Galeri
                </a>
            </li>
            <li>
                <a href="{{ route('super-admin.faq.index') }}"
                    class="flex items-center px-3.5 py-2.5 rounded-lg transition-colors text-sm leading-snug break-words font-semibold
                    {{ request()->routeIs('super-admin.faq.*')
                        ? 'text-[#13416B] bg-[#13416B]/10 font-bold'
                        : 'text-slate-500 hover:bg-slate-100 hover:text-[#13416B]' }}">
                    FAQ
                </a>
            </li>
        </ul>

        <!-- Submenu Flyout (Collapsed Mini Mode) -->
        <div x-show="!sidebarOpen && flyout" x-transition.opacity.duration.150ms x-cloak
             @click.outside="flyout = false"
             class="absolute left-full top-0 ms-2 w-64 bg-white border border-slate-200 rounded-xl shadow-xl py-2 z-50">
            <div class="px-3.5 py-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100 mb-1">
                Manajemen Konten
            </div>
            <ul class="space-y-0.5 px-1.5">
                <li>
                    <a href="{{ route('super-admin.news.index') }}"
                        class="block px-3.5 py-2.5 rounded-lg text-sm leading-snug break-words font-semibold transition-colors
                        {{ request()->routeIs('super-admin.news.*') ? 'text-[#13416B] bg-[#13416B]/10 font-bold' : 'text-slate-600 hover:bg-slate-100 hover:text-[#13416B]' }}">
                        Berita
                    </a>
                </li>
                <li>
                    <a href="{{ route('super-admin.gallery.index') }}"
                        class="block px-3.5 py-2.5 rounded-lg text-sm leading-snug break-words font-semibold transition-colors
                        {{ request()->routeIs('super-admin.gallery.*') ? 'text-[#13416B] bg-[#13416B]/10 font-bold' : 'text-slate-600 hover:bg-slate-100 hover:text-[#13416B]' }}">
                        Galeri
                    </a>
                </li>
                <li>
                    <a href="{{ route('super-admin.faq.index') }}"
                        class="block px-3.5 py-2.5 rounded-lg text-sm leading-snug break-words font-semibold transition-colors
                        {{ request()->routeIs('super-admin.faq.*') ? 'text-[#13416B] bg-[#13416B]/10 font-bold' : 'text-slate-600 hover:bg-slate-100 hover:text-[#13416B]' }}">
                        FAQ
                    </a>
                </li>
            </ul>
        </div>
    </li>
</ul>