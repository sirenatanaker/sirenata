<x-dashboard::layouts.dashboard title="Perpustakaan | SIRENATA">
    @push('styles')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Kalam:wght@400;700&family=Oswald:wght@400;500;600;700&display=swap"
            rel="stylesheet">
    @endpush

    <div class="p-0 sm:px-8 sm:py-8 lg:px-14 lg:py-10 xl:px-16 xl:py-12 max-w-full mx-auto bg-slate-50 min-h-screen">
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
                <h1 class="text-xl sm:text-3xl md:text-4xl lg:text-5xl font-medium text-white mb-2 sm:mb-4" style="font-family: 'Oswald', sans-serif;">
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
                    class="w-52 sm:w-64 lg:w-72 -mb-8 sm:-mb-10 lg:-mb-10 lg:mr-2 relative z-20 drop-shadow-[0_15px_25px_rgba(0,0,0,0.4)] pointer-events-none object-contain transition-transform duration-500 hover:scale-105"
                    onerror="this.style.display='none'">

                <div
                    class="relative z-10 bg-white rounded-2xl shadow-[0_20px_40px_-10px_rgba(0,0,0,0.4)] pt-8 pb-5 px-6 sm:px-8 w-full max-w-[240px] sm:max-w-[280px] text-center mx-auto border-b-4 border-amber-400 ring-1 ring-slate-900/5">

                    <div
                        class="absolute -top-3.5 left-1/2 transform -translate-x-1/2 bg-slate-800 text-white text-[9px] sm:text-[10px] font-bold uppercase tracking-widest px-6 py-1.5 rounded-full shadow-md whitespace-nowrap">
                        Statistik Update
                    </div>

                    <h2 class="text-xs sm:text-sm font-extrabold text-slate-600 uppercase tracking-widest mb-1">
                        Total Koleksi
                    </h2>

                    <p
                        class="text-[11px] sm:text-xs font-bold text-slate-800 m-0 flex items-center justify-center gap-1.5">
                        <span
                            class="text-xl sm:text-2xl font-black text-[#13416B] leading-none tabular-nums">{{ $libraries->total() ?? 0 }}</span>
                        <span class="pt-1 uppercase">Tersedia</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="mb-6 sm:mb-8">
            <div class="flex items-center justify-between gap-3 mb-3">
                <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <i class="fas fa-filter text-[#13416B] text-xs" aria-hidden="true"></i>
                    <span>Kategori Pustaka</span>
                </span>
                @if ($type)
                    <a href="{{ route('user.library.index', ['search' => $search]) }}"
                        class="min-h-[44px] sm:min-h-[32px] px-2.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-[#13416B] hover:bg-slate-200/60 inline-flex items-center gap-1.5 transition-colors">
                        <i class="fas fa-rotate-left text-[10px]" aria-hidden="true"></i>
                        <span>Reset Filter</span>
                    </a>
                @endif
            </div>

            <nav aria-label="Filter kategori perpustakaan"
                class="flex items-center gap-2 sm:gap-2.5 overflow-x-auto pb-1 sm:flex-wrap sm:pb-0 scroll-smooth [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">
                <a href="{{ route('user.library.index', ['search' => $search]) }}"
                    @if (!$type) aria-current="page" @endif
                    class="shrink-0 min-h-[44px] sm:min-h-[38px] px-4 py-2 rounded-full text-xs sm:text-[13px] font-semibold transition-all duration-200 border inline-flex items-center gap-2 {{ !$type ? 'bg-[#13416B] text-white border-[#13416B] shadow-sm shadow-[#13416B]/20' : 'bg-white text-slate-700 border-slate-200/90 hover:border-[#13416B]/40 hover:text-[#13416B] hover:bg-white shadow-2xs' }}">
                    <span>Semua Koleksi</span>
                    <span class="text-xs font-semibold tabular-nums {{ !$type ? 'text-blue-200' : 'text-slate-500' }}">{{ $totalKoleksi ?? 0 }}</span>
                </a>

                @foreach ($libraryCategories as $libraryCategory)
                    <a href="{{ route('user.library.index', ['type' => $libraryCategory->name, 'search' => $search]) }}"
                        @if ($type == $libraryCategory->name) aria-current="page" @endif
                        class="shrink-0 min-h-[44px] sm:min-h-[38px] px-4 py-2 rounded-full text-xs sm:text-[13px] font-semibold transition-all duration-200 border inline-flex items-center gap-2 {{ $type == $libraryCategory->name ? 'bg-[#13416B] text-white border-[#13416B] shadow-sm shadow-[#13416B]/20' : 'bg-white text-slate-700 border-slate-200/90 hover:border-[#13416B]/40 hover:text-[#13416B] hover:bg-white shadow-2xs' }}">
                        <span>{{ $libraryCategory->name }}</span>
                        <span class="text-xs font-semibold tabular-nums {{ $type == $libraryCategory->name ? 'text-blue-200' : 'text-slate-500' }}">{{ $libraryCategory->libraries_count ?? 0 }}</span>
                    </a>
                @endforeach
            </nav>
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
                    class="group flex flex-col bg-transparent sm:bg-white rounded-none sm:rounded-xl border-0 sm:border border-slate-200 shadow-none sm:shadow-sm hover:shadow-xl hover:border-[#13416B]/30 transition-all duration-300 hover:-translate-y-1 overflow-hidden">

                    <div class="relative aspect-[4/5] overflow-hidden bg-slate-100 rounded-t-md sm:rounded-t-none">
                        <div class="absolute left-0 top-0 bottom-0 w-3 bg-gradient-to-r from-black/25 via-black/10 to-transparent pointer-events-none z-10" aria-hidden="true"></div>
                        <div class="absolute left-3 top-0 bottom-0 w-[1px] bg-white/20 pointer-events-none z-10" aria-hidden="true"></div>

                        @if ($library->cover_image)
                            <img src="{{ $library->cover_image_url }}" alt="{{ $library->title }}"
                                width="400" height="500" loading="lazy" decoding="async"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        @else
                            @php
                               
                                $brandColors = [
                                    '13416B', // Base Navy
                                    '547996', // Slate Blue
                                    '8BB1CC', // Light Blue
                                    '79A736', // Muted Green
                                    'E58A18', // Muted Orange
                                    '6E4B82', // Muted Purple
                                ];
                                $colorHex = $brandColors[abs(crc32($library->id)) % count($brandColors)];

                                // Ambil inisial 2 kata pertama dari judul perpustakaan
                                $words = explode(' ', trim($library->title));
                                $initials = strtoupper(
                                    substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''),
                                );
                            @endphp

                            <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center relative overflow-hidden transition-transform duration-300 group-hover:scale-105"
                                style="background-color: #{{ $colorHex }};">

                                <!-- Efek Watermark Lingkaran Transparan di Background -->
                                <div
                                    class="absolute -right-6 -bottom-6 w-32 h-32 bg-white/10 rounded-full blur-xl pointer-events-none">
                                </div>
                                <div
                                    class="absolute -left-6 -top-6 w-24 h-24 bg-black/10 rounded-full blur-lg pointer-events-none">
                                </div>

                                <!-- Menampilkan Inisial Judul di Tengah -->
                                <span
                                    class="text-4xl sm:text-5xl font-black text-white tracking-widest drop-shadow-md relative z-10 font-sans">
                                    {{ $initials }}
                                </span>

                                <!-- Subtitle kecil penanda tipe dokumen -->
                                <span
                                    class="mt-2 text-[10px] uppercase font-bold text-white/70 tracking-wider relative z-10 px-2 py-0.5 bg-black/15 rounded-md">
                                    {{ $library->libraryCategory->name ?? 'Pustaka' }}
                                </span>
                            </div>
                        @endif

                        <div
                            class="hidden lg:flex absolute inset-0 bg-slate-900/45 opacity-0 group-hover:opacity-100 transition-opacity duration-300 items-center justify-center z-10">
                            <button type="button" x-data
                                @click="$dispatch('open-modal', 'library-modal-{{ $library->id }}'); window.recordLibraryHistory('{{ $library->id }}')"
                                class="min-h-[44px] bg-white text-[#13416B] font-bold text-sm px-6 py-3 rounded-full shadow-xl transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 hover:bg-slate-50 hover:scale-105 cursor-pointer">
                                <i class="fas {{ $isVideo ? 'fa-play' : 'fa-book-reader' }} mr-2" aria-hidden="true"></i> Buka Koleksi
                            </button>
                        </div>
                    </div>

                    <div class="p-0 pt-2.5 sm:p-5 flex flex-col flex-1 bg-transparent sm:bg-white">
                        <h3 class="font-bold text-slate-800 text-xs sm:text-sm leading-snug line-clamp-2 min-h-[2rem] sm:min-h-[2.5rem] mb-2 group-hover:text-[#13416B] transition-colors"
                            title="{{ $library->title }}">
                            {{ $library->title }}
                        </h3>

                        @php
                            $isLinkAction = ($buttonLabel === 'Buka Tautan');
                            $isVideoAction = ($buttonLabel === 'Tonton Video');
                        @endphp
                        <div class="mt-auto pt-2.5 sm:pt-3.5 border-t border-slate-100 flex items-center justify-start">
                            <button type="button" x-data
                                @click="$dispatch('open-modal', 'library-modal-{{ $library->id }}'); window.recordLibraryHistory('{{ $library->id }}')"
                                class="min-h-[44px] sm:min-h-[40px] py-1.5 sm:py-2.5 pl-3 sm:pl-5 pr-3.5 sm:pr-6 rounded-l-none rounded-r-xl text-[11px] sm:text-xs lg:text-sm font-bold transition-all duration-200 inline-flex items-center gap-2 shadow-xs hover:shadow-md hover:translate-x-1 -ml-0 sm:-ml-5 bg-[#13416B] hover:bg-[#0f3354] text-white cursor-pointer">
                                @if ($isLinkAction)
                                    <i class="fas fa-arrow-up-right-from-square text-[10px] sm:text-xs text-blue-200" aria-hidden="true"></i>
                                    <span>{{ $buttonLabel }}</span>
                                @elseif ($isVideoAction)
                                    <i class="fas fa-play text-[9px] sm:text-[11px] text-white" aria-hidden="true"></i>
                                    <span>{{ $buttonLabel }}</span>
                                @else
                                    <span>{{ $buttonLabel }}</span>
                                    <i class="fas fa-chevron-right text-[9px] sm:text-[10px] opacity-80 group-hover:translate-x-1 transition-transform" aria-hidden="true"></i>
                                @endif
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
