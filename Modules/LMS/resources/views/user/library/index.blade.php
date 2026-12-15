<x-dashboard::layouts.dashboard title="Perpustakaan | SIRENATA">
    @push('styles')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Kalam:wght@400;700&family=Oswald:wght@400;500;600;700&display=swap"
            rel="stylesheet">
    @endpush

    <div class="p-0 sm:px-8 sm:py-8 lg:px-10 lg:py-10 xl:px-16 xl:py-12 max-w-full mx-auto bg-slate-50 min-h-screen">
        <div
            class="relative bg-[#13416B] rounded-lg px-5 py-7 sm:p-8 lg:p-10 mb-6 sm:mb-8 flex items-center justify-between border border-blue-900/20 shadow-lg overflow-hidden min-h-[200px] sm:min-h-[280px] lg:min-h-[320px]">

            <div class="absolute inset-0 pointer-events-none z-0" aria-hidden="true">
                <div class="absolute -top-24 -right-16 w-80 h-80 border-[30px] border-white/5 rounded-full"></div>
                <div class="absolute -bottom-20 right-[10%] w-64 h-64 bg-white/5 rounded-full"></div>
                <div class="absolute top-[15%] right-[38%] w-24 h-24 border-[8px] border-amber-400/20 rounded-full"></div>
                <div class="absolute bottom-[30%] right-[45%] w-8 h-8 bg-blue-400/20 rounded-full"></div>
                <div class="absolute top-[20%] left-[45%] w-12 h-12 bg-white/5 rounded-full"></div>
                <div class="absolute left-0 top-0 w-2/3 h-full bg-gradient-to-r from-[#13416B] via-[#13416B]/80 to-transparent z-10"></div>
            </div>

            <div class="relative z-20 w-full sm:w-[55%] lg:w-[60%] order-1 text-left">
                <span class="block mb-2 sm:mb-3 text-sm sm:text-base lg:text-lg font-bold text-slate-200 leading-none" style="font-family: 'Kalam', cursive;">
                    Pustaka Digital
                </span>
                <h1 class="text-xl sm:text-3xl md:text-4xl lg:text-4xl font-medium text-white mb-2 sm:mb-4" style="font-family: 'Oswald', sans-serif;">
                    Koleksi Pustaka &amp; Referensi
                </h1>
                <p class="text-xs sm:text-sm md:text-base text-blue-100/90 leading-relaxed max-w-xl mx-0 font-medium">
                    Jelajahi berbagai modul pembelajaran, bahan bacaan, dokumen peraturan, hingga video yang dirancang
                    khusus untuk meningkatkan kompetensi Anda.
                </p>
            </div>

            <div
                class="hidden sm:flex relative z-20 w-full sm:w-[45%] lg:w-[35%] flex-col items-center justify-end order-2 mt-8 sm:mt-0">

                <svg viewBox="0 0 260 260" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg"
                    class="absolute bottom-2 lg:bottom-4 w-64 h-52 lg:w-[21rem] lg:h-[17rem] z-0 opacity-95 pointer-events-none select-none"
                    aria-hidden="true">
                    <path d="M138 22C169 19 198 34 214 59C229 83 221 112 232 138C243 164 239 198 214 216C189 234 156 226 127 234C98 242 63 246 43 224C22 202 27 167 22 138C17 109 8 76 28 53C48 30 81 36 108 28C118 25 128 23 138 22Z"
                        fill="#FBBF24" />
                    <path d="M150 38C178 36 202 52 210 77C217 100 207 123 213 147C219 170 211 196 189 208C167 220 140 210 116 216C91 222 65 220 52 200C39 180 46 152 43 128C40 104 35 79 52 62C69 45 96 51 119 44C129 41 140 39 150 38Z"
                        fill="#F59E0B" fill-opacity="0.32" />
                    <circle cx="229" cy="46" r="8" fill="#FBBF24" />
                    <circle cx="242" cy="68" r="4.5" fill="#FBBF24" />
                    <circle cx="24" cy="40" r="6.5" fill="#FBBF24" />
                </svg>

                <img src="{{ asset('images/Library.webp') }}" alt="" width="1080" height="848" decoding="async" fetchpriority="high"
                    class="w-52 sm:w-64 lg:w-72 -mb-8 sm:-mb-10 lg:-mb-10 lg:mr-2 relative z-20 drop-shadow-[0_15px_25px_rgba(0,0,0,0.4)] pointer-events-none object-contain"
                    onerror="this.style.display='none'">

                <div
                    class="relative z-10 bg-white rounded-2xl shadow-[0_20px_40px_-10px_rgba(0,0,0,0.4)] pt-7 pb-5 px-6 sm:px-8 w-full max-w-[240px] sm:max-w-[280px] text-center mx-auto border-b-4 border-amber-400 ring-1 ring-slate-900/5">

                    <div
                        class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-[10px] sm:text-[11px] font-semibold tracking-wide px-8 py-1.5 rounded-full shadow-sm whitespace-nowrap">
                        Statistik Update
                    </div>

                    <p class="m-0 flex items-baseline justify-center gap-1.5 text-xs sm:text-[13px] font-medium text-slate-600">
                        <span>Tersedia</span>
                        <span
                            class="text-xl sm:text-2xl font-semibold text-[#13416B] leading-none tabular-nums"
                            style="font-family: 'Oswald', sans-serif;">{{ $libraries->total() ?? 0 }}</span>
                        <span>koleksi</span>
                    </p>
                </div>
            </div>
        </div>

        @php
            $visibleCategoryLimit = 4;
            $primaryCategories = $libraryCategories->take($visibleCategoryLimit);
            $overflowCategories = $libraryCategories->slice($visibleCategoryLimit)->values();
            $activeOverflowCategory = $overflowCategories->first(fn ($cat) => $type == $cat->name);
        @endphp

        <div class="mb-6 sm:mb-8 border-b border-slate-200 flex items-center justify-between gap-3 sm:gap-4"
            x-data="{ openMore: false }"
            @keydown.escape.window="openMore = false">
            <div class="flex items-center gap-5 sm:gap-7 min-w-0 flex-1">
                <nav aria-label="Filter kategori perpustakaan"
                    class="flex items-center gap-5 sm:gap-7 overflow-x-auto -mb-px scroll-smooth [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">
                    <a href="{{ route('user.library.index', ['search' => $search]) }}"
                        @if (!$type) aria-current="page" @endif
                        class="shrink-0 min-h-[44px] py-2.5 sm:py-3 px-0.5 border-b-2 text-xs sm:text-sm whitespace-nowrap inline-flex items-center gap-1.5 transition-colors focus-visible:outline-none focus-visible:text-[#13416B] {{ !$type ? 'border-[#13416B] text-[#13416B] font-semibold' : 'border-transparent text-slate-600 hover:text-slate-900 hover:border-slate-300 font-medium' }}">
                        <span>Semua Koleksi</span>
                        <span class="text-xs tabular-nums {{ !$type ? 'text-[#13416B]/80 font-semibold' : 'text-slate-400 font-normal' }}">{{ $totalKoleksi ?? 0 }}</span>
                    </a>

                    @foreach ($primaryCategories as $libraryCategory)
                        @php $isActiveCat = ($type == $libraryCategory->name); @endphp
                        <a href="{{ route('user.library.index', ['type' => $libraryCategory->name, 'search' => $search]) }}"
                            @if ($isActiveCat) aria-current="page" @endif
                            class="shrink-0 min-h-[44px] py-2.5 sm:py-3 px-0.5 border-b-2 text-xs sm:text-sm whitespace-nowrap inline-flex items-center gap-1.5 transition-colors focus-visible:outline-none focus-visible:text-[#13416B] {{ $isActiveCat ? 'border-[#13416B] text-[#13416B] font-semibold' : 'border-transparent text-slate-600 hover:text-slate-900 hover:border-slate-300 font-medium' }}">
                            <span>{{ $libraryCategory->name }}</span>
                            <span class="text-xs tabular-nums {{ $isActiveCat ? 'text-[#13416B]/80 font-semibold' : 'text-slate-400 font-normal' }}">{{ $libraryCategory->libraries_count ?? 0 }}</span>
                        </a>
                    @endforeach
                </nav>

                @if ($overflowCategories->isNotEmpty())
                    <div class="relative shrink-0 -mb-px" @click.outside="openMore = false">
                        <button type="button"
                            @click="openMore = !openMore"
                            aria-haspopup="true"
                            :aria-expanded="openMore ? 'true' : 'false'"
                            class="min-h-[44px] py-2.5 sm:py-3 px-0.5 border-b-2 text-xs sm:text-sm whitespace-nowrap inline-flex items-center gap-1.5 transition-colors cursor-pointer focus-visible:outline-none focus-visible:text-[#13416B] {{ $activeOverflowCategory ? 'border-[#13416B] text-[#13416B] font-semibold' : 'border-transparent text-slate-600 hover:text-slate-900 hover:border-slate-300 font-medium' }}">
                            <span class="max-w-[140px] truncate">
                                {{ $activeOverflowCategory ? $activeOverflowCategory->name : 'Lainnya' }}
                            </span>
                            @if ($activeOverflowCategory)
                                <span class="text-xs tabular-nums text-[#13416B]/80 font-semibold">{{ $activeOverflowCategory->libraries_count ?? 0 }}</span>
                            @else
                                <span class="text-xs tabular-nums text-slate-400 font-normal">({{ $overflowCategories->count() }})</span>
                            @endif
                            <i class="fas fa-chevron-down text-[10px] transition-transform duration-150" :class="openMore ? 'rotate-180' : ''" aria-hidden="true"></i>
                        </button>

                        <div x-show="openMore" x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 translate-y-1"
                            class="absolute right-0 sm:left-0 sm:right-auto mt-1.5 w-64 max-h-72 overflow-y-auto bg-white rounded-xl border border-slate-200 shadow-lg py-1.5 z-30">
                            @foreach ($overflowCategories as $overflowCat)
                                @php $isOverflowActive = ($type == $overflowCat->name); @endphp
                                <a href="{{ route('user.library.index', ['type' => $overflowCat->name, 'search' => $search]) }}"
                                    @if ($isOverflowActive) aria-current="page" @endif
                                    class="flex items-center justify-between gap-3 px-3.5 py-2.5 text-xs sm:text-sm transition-colors {{ $isOverflowActive ? 'bg-[#EEF5FC] text-[#13416B] font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                                    <span class="truncate">{{ $overflowCat->name }}</span>
                                    <span class="text-xs tabular-nums shrink-0 {{ $isOverflowActive ? 'text-[#13416B] font-semibold' : 'text-slate-400' }}">{{ $overflowCat->libraries_count ?? 0 }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            @if ($type)
                <a href="{{ route('user.library.index', ['search' => $search]) }}"
                    class="hidden sm:inline-flex shrink-0 items-center gap-1.5 min-h-[36px] px-2.5 text-xs font-medium text-slate-500 hover:text-[#13416B] transition-colors whitespace-nowrap">
                    <i class="fas fa-rotate-left text-[10px]" aria-hidden="true"></i>
                    <span>Reset</span>
                </a>
            @endif
        </div>

        <div id="library-grid" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-y-6 gap-x-3 sm:gap-6 lg:gap-8">
            @forelse($libraries as $library)
                @php
                    $typeName = strtolower($library->libraryCategory->name ?? 'default');

                    $isVideo =
                        !empty($library->video_path) ||
                        str_contains($library->external_link ?? '', 'youtube') ||
                        str_contains($library->external_link ?? '', 'youtu.be');
                    $isPeraturan = str_contains($typeName, 'peraturan');
                    $isDoc = !empty($library->file_path);
                    $isLink = !empty($library->external_link) && !$isVideo;

                    if ($isVideo) {
                        $buttonLabel = 'Tonton Video';
                    } elseif ($isPeraturan) {
                        $buttonLabel = 'Baca Dokumen';
                    } elseif ($isDoc) {
                        $buttonLabel = 'Baca Buku';
                    } elseif ($isLink) {
                        $buttonLabel = 'Buka Tautan';
                    } else {
                        $buttonLabel = 'Buka Koleksi';
                    }
                @endphp

                <article id="library-card-{{ $library->id }}"
                    class="group relative flex flex-col h-full bg-transparent sm:bg-white rounded-none sm:rounded-xl border-0 sm:border sm:border-slate-200 hover:sm:border-slate-300 transition-colors duration-200 overflow-hidden">

                    <div class="relative aspect-[4/5] overflow-hidden bg-slate-100 rounded-xl sm:rounded-b-none sm:rounded-t-xl">
                        <div class="absolute left-0 top-0 bottom-0 w-2.5 bg-gradient-to-r from-black/20 via-black/5 to-transparent pointer-events-none z-10" aria-hidden="true"></div>
                        <div class="absolute left-2.5 top-0 bottom-0 w-px bg-white/20 pointer-events-none z-10" aria-hidden="true"></div>

                        @if ($library->cover_image)
                            <img src="{{ $library->cover_image_url }}" alt="{{ $library->title }}"
                                width="400" height="500" loading="lazy" decoding="async"
                                class="w-full h-full object-cover transition-transform duration-300 ease-out group-hover:scale-[1.02]">
                        @else
                            @php
                                $brandColors = [
                                    '13416B',
                                    '1E4D78',
                                    '3D6280',
                                    '2F5D50',
                                    '7A4924',
                                    '4E3A63',
                                ];
                                $colorHex = $brandColors[abs(crc32($library->id)) % count($brandColors)];

                                $words = explode(' ', trim($library->title));
                                $initials = strtoupper(
                                    substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''),
                                );
                            @endphp

                            <div class="w-full h-full flex flex-col items-center justify-center p-5 text-center relative overflow-hidden transition-transform duration-300 ease-out group-hover:scale-[1.02]"
                                style="background-color: #{{ $colorHex }};">
                                <span
                                    class="text-4xl sm:text-5xl font-semibold text-white tracking-widest leading-none"
                                    style="font-family: 'Oswald', sans-serif;">
                                    {{ $initials }}
                                </span>
                                <span
                                    class="mt-2.5 text-[10px] sm:text-[11px] uppercase font-semibold text-white/85 tracking-wider px-2.5 py-0.5 bg-black/20 rounded">
                                    {{ $library->libraryCategory->name ?? 'Pustaka' }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <div class="px-0 pt-3 pb-0 sm:p-4 lg:p-5 flex flex-col flex-1 bg-transparent sm:bg-white">
                        @if ($library->libraryCategory?->name)
                            <p class="text-[11px] sm:text-xs font-medium text-slate-500 truncate mb-1">
                                {{ $library->libraryCategory->name }}
                            </p>
                        @endif

                        <h3 class="font-semibold text-slate-900 text-xs sm:text-sm lg:text-[15px] leading-snug min-h-[2.25rem] sm:min-h-[2.625rem] group-hover:text-[#13416B] transition-colors">
                            <button type="button" x-data
                                @click="$dispatch('open-modal', 'library-modal-{{ $library->id }}'); window.recordLibraryHistory('{{ $library->id }}')"
                                class="text-left line-clamp-2 w-full cursor-pointer after:content-[''] after:absolute after:inset-0 after:z-0 focus-visible:outline-none focus-visible:underline"
                                title="{{ $library->title }}">
                                {{ $library->title }}
                            </button>
                        </h3>

                        <div class="relative z-10 mt-auto pt-3.5 sm:pt-4">
                            <button type="button" x-data
                                @click="$dispatch('open-modal', 'library-modal-{{ $library->id }}'); window.recordLibraryHistory('{{ $library->id }}')"
                                class="w-full min-h-[44px] sm:min-h-[40px] px-3 sm:px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition-colors duration-200 inline-flex items-center justify-center gap-1.5 bg-[#0B5CFF] hover:bg-[#094EE0] text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF] focus-visible:ring-offset-2 cursor-pointer">
                                <span>{{ $buttonLabel }}</span>
                            </button>
                        </div>
                    </div>
                </article>

                <x-modal name="library-modal-{{ $library->id }}" title="{{ $library->title }}"
                    maxWidth="sm:max-w-5xl">
                    <div class="flex flex-col lg:flex-row bg-slate-50">
                        <div class="flex-1 bg-slate-900 min-h-[300px] sm:min-h-[550px] relative overflow-hidden">
                            @if ($library->file_path)
                                <iframe src="{{ Storage::url($library->file_path) }}"
                                    title="Pratinjau {{ $library->title }}"
                                    class="absolute inset-0 w-full h-full border-0" frameborder="0"></iframe>
                            @elseif($library->video_path)
                                <video src="{{ Storage::url($library->video_path) }}"
                                    class="absolute inset-0 w-full h-full object-contain bg-black" controls></video>
                            @elseif(
                                $library->external_link &&
                                    (str_contains($library->external_link, 'youtube.com') || str_contains($library->external_link, 'youtu.be')))
                                @php
                                    $videoUrl = $library->external_link;
                                    if (str_contains($videoUrl, 'youtube.com/watch')) {
                                        $videoUrl = str_replace('watch?v=', 'embed/', $videoUrl);
                                        $videoUrl = preg_replace('/&.*/', '', $videoUrl);
                                    } elseif (str_contains($videoUrl, 'youtu.be/')) {
                                        $videoUrl = str_replace('youtu.be/', 'youtube.com/embed/', $videoUrl);
                                    }
                                @endphp
                                <iframe src="{{ $videoUrl }}" title="Video {{ $library->title }}" class="absolute inset-0 w-full h-full border-0"
                                    frameborder="0" allowfullscreen></iframe>
                            @elseif($library->external_link)
                                <iframe src="{{ $library->external_link }}"
                                    class="absolute inset-0 w-full h-full border-0 bg-white" frameborder="0"
                                    allowfullscreen title="Pratinjau {{ $library->title }}"></iframe>
                            @else
                                <div class="absolute inset-0 flex items-center justify-center text-slate-400 flex-col">
                                    <i class="fas fa-eye-slash text-6xl mb-4 opacity-50" aria-hidden="true"></i>
                                    <p class="text-base font-medium">Pratinjau tidak tersedia.</p>
                                </div>
                            @endif
                        </div>

                        <div
                            class="lg:w-80 shrink-0 p-6 sm:p-8 bg-white border-l border-slate-200 flex flex-col h-full">
                            <h4
                                class="text-xs font-bold text-slate-600 uppercase tracking-wider mb-5 border-b border-slate-100 pb-3">
                                Informasi Pustaka</h4>

                            <div class="space-y-5 mb-6">
                                <div>
                                    <span
                                        class="text-[10px] text-slate-600 uppercase font-bold tracking-wide">Kategori</span>
                                    <p class="text-sm font-extrabold text-[#13416B] mt-0.5">
                                        {{ $library->libraryCategory->name ?? '-' }}</p>
                                </div>

                                <div>
                                    <span
                                        class="text-[10px] text-slate-600 uppercase font-bold tracking-wide">Judul</span>
                                    <p class="text-base font-bold text-slate-800 leading-snug mt-0.5">
                                        {{ $library->title }}</p>
                                </div>

                                @if ($library->description)
                                    <div>
                                        <span
                                            class="text-[10px] text-slate-600 uppercase font-bold tracking-wide">Deskripsi
                                            Singkat</span>
                                        <p class="text-sm text-slate-600 leading-relaxed mt-1">
                                            {{ $library->description }}</p>
                                    </div>
                                @endif
                            </div>

                            <div class="mt-auto space-y-3 pt-6 border-t border-slate-100">
                                @if ($library->external_link)
                                    <a href="{{ $library->external_link }}" target="_blank" rel="noopener noreferrer"
                                        class="min-h-[44px] flex items-center gap-2 w-full px-4 py-3 bg-slate-50 border border-slate-200 text-slate-700 rounded-xl hover:bg-slate-100 hover:text-slate-900 text-sm font-bold transition-colors justify-center shadow-sm">
                                        <i class="fas fa-external-link-alt" aria-hidden="true"></i> Buka Tautan Asli
                                    </a>
                                @endif

                                @if ($library->file_path)
                                    <a href="{{ Storage::url($library->file_path) }}" target="_blank" rel="noopener noreferrer" download
                                        class="min-h-[44px] flex items-center gap-2 w-full px-4 py-3 bg-[#13416B] text-white rounded-xl hover:bg-[#0f3354] text-sm font-bold transition-colors justify-center shadow-sm">
                                        <i class="fas fa-download" aria-hidden="true"></i> Unduh File PDF
                                    </a>
                                @endif

                                @if ($library->video_path)
                                    <a href="{{ Storage::url($library->video_path) }}" target="_blank" rel="noopener noreferrer" download
                                        class="min-h-[44px] flex items-center gap-2 w-full px-4 py-3 bg-amber-500 text-slate-900 rounded-xl hover:bg-amber-600 text-sm font-bold transition-colors justify-center shadow-sm">
                                        <i class="fas fa-video" aria-hidden="true"></i> Unduh File Video
                                    </a>
                                @endif

                                <button type="button" x-data
                                    @click="$dispatch('close-modal', 'library-modal-{{ $library->id }}')"
                                    class="w-full min-h-[44px] text-center text-xs font-bold text-slate-600 hover:text-slate-800 mt-3 py-2 transition-colors cursor-pointer">
                                    Tutup Pratinjau
                                </button>
                            </div>
                        </div>
                    </div>
                </x-modal>
            @empty
                <div
                    class="col-span-full flex flex-col items-center justify-center py-20 px-4 bg-white rounded-2xl border border-dashed border-slate-200">
                    <div
                        class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100 text-slate-400" aria-hidden="true">
                        <i class="fas fa-search text-2xl"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-800 mb-1">Koleksi Kosong</h3>
                    <p class="text-sm text-slate-600 max-w-sm text-center">Materi perpustakaan dengan filter yang Anda
                        cari belum tersedia.</p>
                    @if ($search || $type)
                        <a href="{{ route('user.library.index') }}"
                            class="mt-6 min-h-[44px] inline-flex items-center px-6 py-2.5 bg-white border border-slate-200 text-slate-700 rounded-lg hover:bg-slate-50 text-xs font-bold transition-colors shadow-sm">
                            <i class="fas fa-sync-alt mr-2" aria-hidden="true"></i> Bersihkan Filter
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if ($libraries->hasPages())
            <div class="mt-10 border-t border-slate-200 pt-8 flex justify-center">
                {{ $libraries->appends(['type' => $type, 'search' => $search])->links() }}
            </div>
        @endif
    </div>
    @push('scripts')
        <script>
            // Fungsi Ajax Tracking Modal Perpustakaan
            window.recordLibraryHistory = function(libraryId) {
                let token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                    '{{ csrf_token() }}';

                fetch(`/user/library/${libraryId}/track`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                }).catch(error => console.error('Gagal mencatat riwayat:', error));
            }

            // Fitur AUTO-OPEN & SCROLL Modal berdasarkan parameter URL
            document.addEventListener('DOMContentLoaded', function() {
                const urlParams = new URLSearchParams(window.location.search);
                const openModalId = urlParams.get('open');

                if (openModalId) {
                    // Cari elemen card berdasarkan ID
                    const targetCard = document.getElementById('library-card-' + openModalId);

                    if (targetCard) {
                        // 1. Gulir layar secara halus (smooth) agar card berada di tengah (center)
                        targetCard.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });

                        // 2. Beri jeda 800 milidetik (0.8 detik) untuk menunggu animasi scroll selesai, lalu buka modal
                        setTimeout(() => {
                            window.dispatchEvent(new CustomEvent('open-modal', {
                                detail: 'library-modal-' + openModalId
                            }));
                        }, 800);

                    } else {
                        // Fallback: Jika card tidak ditemukan di layar, langsung buka modal saja
                        setTimeout(() => {
                            window.dispatchEvent(new CustomEvent('open-modal', {
                                detail: 'library-modal-' + openModalId
                            }));
                        }, 300);
                    }
                }
            });
        </script>
    @endpush
</x-dashboard::layouts.dashboard>
