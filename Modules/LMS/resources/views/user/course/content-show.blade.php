<x-dashboard::layouts.dashboard title="{{ data_get($content, 'name', 'Detail Topik') }} | SIRENATA">
    <div class="-m-2 sm:m-0 min-h-[calc(100vh-4.5rem)]" x-data="{
        reachedEnd: {{ data_get($content, 'is_completed') ? 'true' : 'false' }},
        videoCompleted: {{ data_get($content, 'is_completed') ? 'true' : 'false' }},
        submitting: false,
        showQuickSettings: false,
        showTopicSheet: false,
        showScrollTop: false,
        isDark: window.isDarkMode ? window.isDarkMode() : false,
        readerPrefs: {
            fontSize: 'normal',
            fontFamily: 'sans',
            lineHeight: '1.5',
            textAlign: 'left',
            paperTheme: 'white',
            fontWeight: 'normal'
        },
    
        init() {
            // Muat preferensi tampilan baca dari localStorage
            const saved = localStorage.getItem('sirenata_reading_prefs');
            if (saved) {
                try {
                    const parsed = JSON.parse(saved);
                    this.readerPrefs = Object.assign(this.readerPrefs, parsed);
                } catch (e) {}
            }

            if (this.reachedEnd && this.videoCompleted) return;
    
            // 1. Observer untuk deteksi baca sampai bawah
            const sentinel = this.$refs.endSentinel;
            if (sentinel && ('IntersectionObserver' in window)) {
                const io = new IntersectionObserver((entries) => {
                    if (entries[0].isIntersecting) {
                        this.reachedEnd = true;
                        io.disconnect(); // matikan observer jika sudah scroll ke ujung
                    }
                }, { threshold: 0 });
                io.observe(sentinel);
            } else {
                this.reachedEnd = true;
            }
    
            // 2. Logic deteksi video ditonton 90%
            const videos = document.querySelectorAll('.quill-content-render video');
            if (videos.length === 0) {
                // Jika tidak ada konten video internal, anggap syarat video langsung beres
                this.videoCompleted = true;
            } else {
                let videosStatus = Array.from(videos).map(() => false);
                videos.forEach((video, index) => {
                    video.addEventListener('timeupdate', () => {
                        // Jika durasi saat ini / durasi total >= 0.90 (90%)
                        if (!videosStatus[index] && (video.currentTime / video.duration) >= 0.9) {
                            videosStatus[index] = true;
    
                            // Validasi jika semua video dalam materi sudah 90%
                            if (videosStatus.every(status => status)) {
                                this.videoCompleted = true;
                            }
                        }
                    });
                });
            }
        },
    
        // Getter untuk mengecek apakah kedua syarat sudah terpenuhi
        get canComplete() {
            return this.reachedEnd && this.videoCompleted;
        },
    
        scrollToEnd() {
            this.$refs.endSentinel.scrollIntoView({ behavior: 'smooth', block: 'center' });
        },

        setPref(key, value) {
            this.readerPrefs[key] = value;
            localStorage.setItem('sirenata_reading_prefs', JSON.stringify(this.readerPrefs));
        },

        toggleDarkMode() {
            if (window.toggleDarkMode) {
                this.isDark = window.toggleDarkMode();
            }
        },

        resetPrefs() {
            this.readerPrefs = {
                fontSize: 'normal',
                fontFamily: 'sans',
                lineHeight: '1.5',
                textAlign: 'left',
                paperTheme: 'white',
                fontWeight: 'normal'
            };
            localStorage.setItem('sirenata_reading_prefs', JSON.stringify(this.readerPrefs));
            if (this.isDark && window.toggleDarkMode) {
                this.isDark = window.toggleDarkMode();
            }
        },

        getLineHeightClass() {
            const lh = this.readerPrefs.lineHeight;
            if (lh === '1' || lh === '1.0') return 'reader-leading-1-0';
            if (lh === '1.2') return 'reader-leading-1-2';
            if (lh === '2' || lh === '2.0' || lh === 'loose') return 'reader-leading-2-0';
            if (lh === '2.5') return 'reader-leading-2-5';
            return 'reader-leading-1-5';
        }
    }" @dark-mode-toggled.window="isDark = $event.detail.isDark"
    @scroll.window.passive="showScrollTop = (window.scrollY > 350)"
    x-effect="document.body.classList.toggle('overflow-hidden', (showQuickSettings && window.innerWidth < 640) || (showTopicSheet && window.innerWidth < 1024))">

        @php
            $currentSectionId = data_get($content, 'course_section_id');
            $currentContentId = (string) data_get($content, 'id');
            $courseSlugVal = $slug ?? data_get($course, 'slug', '');
            $courseSections = collect(data_get($course, 'sections', []));
            $matchedIdx = $courseSections->search(fn ($sec) => (string) data_get($sec, 'id') === (string) $currentSectionId);
            $matchedSection = $matchedIdx !== false ? $courseSections->get($matchedIdx) : null;
            $agendaNum = $matchedIdx !== false
                ? ($matchedIdx + 1)
                : (data_get($content, 'section.position') ?: 1);
            $rawAgendaName = $matchedSection
                ? data_get($matchedSection, 'name', '')
                : data_get($content, 'section.name', '');
            $cleanAgendaName = trim(preg_replace('/^(?:Agenda(?:\s+ke-?\s*)?|Modul|Bab|Hari)\s*\d+\s*[:\-–—.]*\s*/i', '', (string) $rawAgendaName));
            $backTargetLabel = !empty($currentSectionId)
                ? ('Agenda ke-' . $agendaNum . ($cleanAgendaName !== '' ? ': ' . $cleanAgendaName : ''))
                : data_get($course, 'course_name', 'Kursus');

            $sectionTopics = collect(data_get($matchedSection, 'contents', []));
            $completedTopicsCount = $sectionTopics->filter(fn ($t) => (bool) data_get($t, 'is_completed', false))->count();
            $totalTopicsCount = $sectionTopics->count();
            $canReviewAllTopics = (bool) data_get($course, 'can_review_all', false);
            $isWaitingForCourseStart = (bool) data_get($course, 'is_waiting_for_start', false);
        @endphp

        {{-- Full-Canvas 2-Column Editorial Reader --}}
        <div
            class="bg-white min-h-[calc(100vh-4.5rem)] flex flex-col lg:flex-row reader-container transition-colors duration-200"
            :class="{
                'reader-theme-dark-sepia': isDark && readerPrefs.paperTheme === 'sepia',
                'reader-theme-dark': isDark && readerPrefs.paperTheme !== 'sepia',
                'reader-theme-sepia': !isDark && readerPrefs.paperTheme === 'sepia'
            }">

            {{-- Left Main Reading Column --}}
            <div class="flex-1 min-w-0 flex flex-col">

                {{-- Body Content --}}
                <div class="flex-1 w-full max-w-4xl mx-auto px-5 py-6 sm:px-8 sm:py-8 lg:px-12 xl:px-16 lg:py-10 transition-all duration-200">

                {{-- Header & Title Materi --}}
                <div class="border-b border-slate-100 pb-3.5 sm:pb-4 mb-4 sm:mb-5"
                    :class="{
                        '!border-[#263346]': isDark
                    }">
                    <div class="flex items-center justify-between lg:justify-start gap-2.5 mb-2.5 sm:mb-3">
                        {{-- Tombol Tampilan Baca (Quick Settings) di sebelah kiri di atas title --}}
                        <div class="relative" @click.away="if (window.innerWidth >= 640) showQuickSettings = false">
                            <button type="button" @click="showQuickSettings = !showQuickSettings"
                                class="reader-control-btn inline-flex shrink-0 items-center gap-1.5 px-3 py-1.5 sm:px-3.5 sm:py-2 text-[11px] sm:text-xs font-bold text-slate-700 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors shadow-2xs cursor-pointer"
                                :class="{
                                    '!bg-[#263346] !border-[#334155] !text-slate-200': isDark,
                                    'ring-2 ring-[#13416B]/30 !border-[#13416B]': showQuickSettings
                                }"
                                title="Sesuaikan tampilan baca">
                                <i class="fas fa-font text-xs"
                                    :class="{
                                        'text-white': isDark,
                                        'text-[#13416B]': !isDark
                                    }"></i>
                                <span>Tampilan</span>
                            </button>

                            {{-- Dropdown Quick Settings (Desktop only: sm:block) --}}
                            <div x-show="showQuickSettings" x-cloak
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                                class="hidden sm:block absolute left-0 mt-2 w-72 bg-white rounded-xl shadow-xl border border-slate-200 p-3.5 z-50 text-slate-800 text-left"
                                :class="{
                                    '!bg-[#1a2230] !border-[#263346] !text-slate-200': isDark
                                }">

                                <div class="flex items-center justify-between pb-2 mb-3 border-b border-slate-100"
                                    :class="{ '!border-[#263346]': isDark }">
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1.5"
                                        :class="{ '!text-slate-200': isDark }">
                                        <i class="fas fa-sliders-h text-[#13416B]" :class="{ '!text-white': isDark }"></i> Tampilan Baca
                                    </h4>
                                    <button type="button" @click="resetPrefs()" class="text-[11px] font-semibold text-slate-400 hover:text-slate-700 flex items-center gap-1 cursor-pointer"
                                        :class="{ 'hover:!text-slate-200': isDark }">
                                        <i class="fas fa-undo text-[10px]"></i> Reset
                                    </button>
                                </div>

                                {{-- 1. Mode Gelap Toggle --}}
                                <div class="mb-3">
                                    <div class="flex items-center justify-between p-2.5 rounded-xl border border-slate-200 bg-slate-50 transition-colors cursor-pointer select-none"
                                        :class="{ '!border-[#263346] !bg-[#131A26]': isDark }"
                                        @click="toggleDarkMode()">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-moon text-xs" :class="isDark ? 'text-white' : 'text-slate-400'"></i>
                                            <span class="text-xs font-bold text-slate-700" :class="{ '!text-slate-200': isDark }">Mode Gelap</span>
                                        </div>
                                        <button type="button" @click.stop="toggleDarkMode()"
                                            class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                                            :class="isDark ? 'bg-white' : 'bg-slate-300 dark:bg-slate-600'"
                                            role="switch" :aria-checked="isDark">
                                            <span aria-hidden="true"
                                                class="pointer-events-none inline-block h-4 w-4 transform rounded-full shadow-xs ring-0 transition duration-200 ease-in-out"
                                                :class="isDark ? 'translate-x-4 bg-slate-900' : 'translate-x-0 bg-white'"></span>
                                        </button>
                                    </div>
                                </div>

                                {{-- 2. Pilihan Warna Kertas (Putih / Sepia) --}}
                                <div class="mb-3">
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1.5"
                                        :class="{ '!text-slate-300': isDark }">Warna Kertas</label>
                                    <div class="grid grid-cols-2 gap-1.5">
                                        <button type="button" @click="setPref('paperTheme', 'white')"
                                            class="py-1.5 px-2 rounded-lg text-xs font-semibold flex items-center justify-center gap-1.5 transition-colors cursor-pointer"
                                            :class="(readerPrefs.paperTheme === 'white' || !readerPrefs.paperTheme) ? (isDark ? 'bg-[#263346] text-white ring-1 ring-white/30' : 'bg-white text-[#13416B] ring-1 ring-[#13416B]/30 shadow-xs') : (isDark ? 'bg-[#131A26] text-slate-400 hover:text-white' : 'bg-slate-100 text-slate-600 hover:text-slate-900')">
                                            <span class="w-3 h-3 rounded-full bg-white border border-slate-300 shrink-0"></span>
                                            <span>Putih</span>
                                        </button>
                                        <button type="button" @click="setPref('paperTheme', 'sepia')"
                                            class="py-1.5 px-2 rounded-lg text-xs font-semibold flex items-center justify-center gap-1.5 transition-colors cursor-pointer"
                                            :class="readerPrefs.paperTheme === 'sepia' ? (isDark ? 'bg-[#2a2119] text-[#e8dcce] ring-1 ring-[#a46322]' : 'bg-[#F8F1E5] text-[#4A3B2C] ring-1 ring-[#8C531B]/40 shadow-xs') : (isDark ? 'bg-[#131A26] text-slate-400 hover:text-white' : 'bg-slate-100 text-slate-600 hover:text-slate-900')">
                                            <span class="w-3 h-3 rounded-full bg-[#F8F1E5] border border-[#D5C2A5] shrink-0"></span>
                                            <span>Sepia</span>
                                        </button>
                                    </div>
                                </div>

                                {{-- 3. Ukuran Font --}}
                                <div class="mb-3">
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1.5"
                                        :class="{ '!text-slate-300': isDark }">Ukuran Huruf</label>
                                    <div class="grid grid-cols-4 gap-1 bg-slate-100 p-1 rounded-xl"
                                        :class="{ '!bg-[#131A26]': isDark }">
                                        <button type="button" @click="setPref('fontSize', 'sm')"
                                            class="py-1 rounded-lg text-xs font-semibold text-center transition-colors cursor-pointer"
                                            :class="readerPrefs.fontSize === 'sm' ? (isDark ? 'bg-[#263346] text-white shadow-xs' : 'bg-white text-[#13416B] shadow-xs') : (isDark ? 'text-slate-400 hover:text-white' : 'text-slate-600 hover:text-slate-900')">
                                            14px
                                        </button>
                                        <button type="button" @click="setPref('fontSize', 'normal')"
                                            class="py-1 rounded-lg text-xs font-semibold text-center transition-colors cursor-pointer"
                                            :class="(readerPrefs.fontSize === 'normal' || !readerPrefs.fontSize) ? (isDark ? 'bg-[#263346] text-white shadow-xs' : 'bg-white text-[#13416B] shadow-xs') : (isDark ? 'text-slate-400 hover:text-white' : 'text-slate-600 hover:text-slate-900')">
                                            16px
                                        </button>
                                        <button type="button" @click="setPref('fontSize', 'lg')"
                                            class="py-1 rounded-lg text-xs font-semibold text-center transition-colors cursor-pointer"
                                            :class="readerPrefs.fontSize === 'lg' ? (isDark ? 'bg-[#263346] text-white shadow-xs' : 'bg-white text-[#13416B] shadow-xs') : (isDark ? 'text-slate-400 hover:text-white' : 'text-slate-600 hover:text-slate-900')">
                                            18px
                                        </button>
                                        <button type="button" @click="setPref('fontSize', 'xl')"
                                            class="py-1 rounded-lg text-xs font-semibold text-center transition-colors cursor-pointer"
                                            :class="readerPrefs.fontSize === 'xl' ? (isDark ? 'bg-[#263346] text-white shadow-xs' : 'bg-white text-[#13416B] shadow-xs') : (isDark ? 'text-slate-400 hover:text-white' : 'text-slate-600 hover:text-slate-900')">
                                            20px
                                        </button>
                                    </div>
                                </div>

                                {{-- Link to full profile settings --}}
                                <a href="{{ route('user.profile') }}#pengaturan" target="_blank"
                                    class="pt-2.5 border-t border-slate-100 flex items-center justify-between text-[11px] font-semibold text-[#13416B] hover:underline"
                                    :class="{ '!border-[#263346] !text-blue-400': isDark }">
                                    <span>Pengaturan Lengkap di Profil</span>
                                    <i class="fas fa-external-link-alt text-[10px]"></i>
                                </a>
                            </div>

                            {{-- Bottom Sheet Quick Settings (Mobile only: sm:hidden) --}}
                            <div x-show="showQuickSettings" x-cloak style="display: none;"
                                class="fixed inset-0 z-50 sm:hidden flex items-end justify-center"
                                role="dialog" aria-modal="true" aria-label="Pengaturan Tampilan Baca">

                                <!-- Backdrop -->
                                <div x-show="showQuickSettings"
                                    x-transition.opacity.duration.200ms
                                    @click="showQuickSettings = false"
                                    class="absolute inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

                                <!-- Panel Bottom Sheet -->
                                <div x-show="showQuickSettings"
                                    x-transition:enter="transition ease-out duration-300 transform"
                                    x-transition:enter-start="translate-y-full"
                                    x-transition:enter-end="translate-y-0"
                                    x-transition:leave="transition ease-in duration-200 transform"
                                    x-transition:leave-start="translate-y-0"
                                    x-transition:leave-end="translate-y-full"
                                    @keydown.escape.window="showQuickSettings = false"
                                    class="relative w-full max-h-[85vh] flex flex-col bg-white rounded-t-2xl shadow-2xl border-t border-slate-200 overflow-hidden text-slate-800 text-left"
                                    :class="{
                                        '!bg-[#1a2230] !border-[#263346] !text-slate-200': isDark
                                    }">

                                    <!-- Drag Handle -->
                                    <div class="pt-3 pb-1 flex justify-center shrink-0">
                                        <div class="w-10 h-1 bg-slate-300 rounded-full"
                                            :class="{ '!bg-slate-600': isDark }"></div>
                                    </div>

                                    <!-- Header Sheet -->
                                    <div class="flex items-center justify-between px-4 py-2.5 border-b border-slate-100 shrink-0"
                                        :class="{ '!border-[#263346]': isDark }">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-sliders-h text-xs text-[#13416B]" :class="{ '!text-white': isDark }"></i>
                                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800" :class="{ '!text-white': isDark }">
                                                Tampilan Baca
                                            </h3>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <button type="button" @click="resetPrefs()"
                                                class="text-xs font-semibold text-slate-400 hover:text-slate-700 flex items-center gap-1 cursor-pointer transition-colors"
                                                :class="{ 'hover:!text-slate-200': isDark }">
                                                <i class="fas fa-undo text-[10px]"></i>
                                                <span>Reset</span>
                                            </button>
                                            <button type="button" @click="showQuickSettings = false"
                                                class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200 transition-colors cursor-pointer"
                                                :class="{ '!bg-[#263346] !text-slate-300 hover:!bg-[#334155]': isDark }"
                                                aria-label="Tutup">
                                                <i class="fas fa-times text-xs"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Sheet Body -->
                                    <div class="p-4 overflow-y-auto space-y-3.5">
                                        {{-- 1. Mode Gelap Toggle --}}
                                        <div class="flex items-center justify-between p-2.5 rounded-xl border border-slate-200 bg-slate-50 transition-colors cursor-pointer select-none"
                                            :class="{ '!border-[#263346] !bg-[#131A26]': isDark }"
                                            @click="toggleDarkMode()">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-7 h-7 rounded-lg flex items-center justify-center"
                                                    :class="isDark ? 'bg-white/10 text-white' : 'bg-[#13416B]/10 text-[#13416B]'">
                                                    <i class="fas fa-moon text-xs"></i>
                                                </div>
                                                <div>
                                                    <span class="text-xs font-bold text-slate-800 block" :class="{ '!text-white': isDark }">Mode Gelap</span>
                                                    <span class="text-[10px] text-slate-400 block" :class="{ '!text-slate-400': isDark }">Kurangi silau pada layar</span>
                                                </div>
                                            </div>
                                            <button type="button" @click.stop="toggleDarkMode()"
                                                class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                                                :class="isDark ? 'bg-white' : 'bg-slate-300 dark:bg-slate-600'"
                                                role="switch" :aria-checked="isDark">
                                                <span aria-hidden="true"
                                                    class="pointer-events-none inline-block h-4 w-4 transform rounded-full shadow-xs ring-0 transition duration-200 ease-in-out"
                                                    :class="isDark ? 'translate-x-4 bg-slate-900' : 'translate-x-0 bg-white'"></span>
                                            </button>
                                        </div>

                                        {{-- 2. Pilihan Warna Kertas (Putih / Sepia) --}}
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 mb-1.5"
                                                :class="{ '!text-slate-200': isDark }">Warna Kertas / Latar</label>
                                            <div class="grid grid-cols-2 gap-2">
                                                <button type="button" @click="setPref('paperTheme', 'white')"
                                                    class="py-2 px-3 rounded-xl text-xs font-semibold flex items-center justify-center gap-2 transition-all cursor-pointer border"
                                                    :class="(readerPrefs.paperTheme === 'white' || !readerPrefs.paperTheme) ? (isDark ? 'bg-[#263346] text-white border-white/40 ring-1 ring-white/30' : 'bg-white text-[#13416B] border-[#13416B] ring-1 ring-[#13416B]/30 shadow-xs') : (isDark ? 'bg-[#131A26] border-slate-700 text-slate-400 hover:text-white' : 'bg-slate-50 border-slate-200 text-slate-600 hover:text-slate-900')">
                                                    <span class="w-3.5 h-3.5 rounded-full bg-white border border-slate-300 shrink-0"></span>
                                                    <span>Putih</span>
                                                </button>
                                                <button type="button" @click="setPref('paperTheme', 'sepia')"
                                                    class="py-2 px-3 rounded-xl text-xs font-semibold flex items-center justify-center gap-2 transition-all cursor-pointer border"
                                                    :class="readerPrefs.paperTheme === 'sepia' ? (isDark ? 'bg-[#2a2119] text-[#e8dcce] border-[#a46322] ring-1 ring-[#a46322]/40' : 'bg-[#F8F1E5] text-[#4A3B2C] border-[#8C531B] ring-1 ring-[#8C531B]/30 shadow-xs') : (isDark ? 'bg-[#131A26] border-slate-700 text-slate-400 hover:text-white' : 'bg-slate-50 border-slate-200 text-slate-600 hover:text-slate-900')">
                                                    <span class="w-3.5 h-3.5 rounded-full bg-[#F8F1E5] border border-[#D5C2A5] shrink-0"></span>
                                                    <span>Sepia</span>
                                                </button>
                                            </div>
                                        </div>

                                        {{-- 3. Ukuran Font --}}
                                        <div>
                                            <div class="flex items-center justify-between mb-1.5">
                                                <label class="block text-xs font-bold text-slate-700"
                                                    :class="{ '!text-slate-200': isDark }">Ukuran Huruf</label>
                                                <span class="text-[10px] text-slate-400 font-medium">
                                                    <span x-show="readerPrefs.fontSize === 'sm'">14px</span>
                                                    <span x-show="readerPrefs.fontSize === 'normal' || !readerPrefs.fontSize">16px (Normal)</span>
                                                    <span x-show="readerPrefs.fontSize === 'lg'">18px</span>
                                                    <span x-show="readerPrefs.fontSize === 'xl'">20px</span>
                                                </span>
                                            </div>
                                            <div class="grid grid-cols-4 gap-1 bg-slate-100 p-1 rounded-xl border border-slate-200/60"
                                                :class="{ '!bg-[#131A26] !border-slate-800': isDark }">
                                                <button type="button" @click="setPref('fontSize', 'sm')"
                                                    class="py-2 rounded-lg text-xs font-semibold text-center transition-all cursor-pointer"
                                                    :class="readerPrefs.fontSize === 'sm' ? (isDark ? 'bg-[#263346] text-white shadow-xs' : 'bg-white text-[#13416B] shadow-xs') : (isDark ? 'text-slate-400 hover:text-white' : 'text-slate-600 hover:text-slate-900')">
                                                    14px
                                                </button>
                                                <button type="button" @click="setPref('fontSize', 'normal')"
                                                    class="py-2 rounded-lg text-xs font-semibold text-center transition-all cursor-pointer"
                                                    :class="(readerPrefs.fontSize === 'normal' || !readerPrefs.fontSize) ? (isDark ? 'bg-[#263346] text-white shadow-xs' : 'bg-white text-[#13416B] shadow-xs') : (isDark ? 'text-slate-400 hover:text-white' : 'text-slate-600 hover:text-slate-900')">
                                                    16px
                                                </button>
                                                <button type="button" @click="setPref('fontSize', 'lg')"
                                                    class="py-2 rounded-lg text-xs font-semibold text-center transition-all cursor-pointer"
                                                    :class="readerPrefs.fontSize === 'lg' ? (isDark ? 'bg-[#263346] text-white shadow-xs' : 'bg-white text-[#13416B] shadow-xs') : (isDark ? 'text-slate-400 hover:text-white' : 'text-slate-600 hover:text-slate-900')">
                                                    18px
                                                </button>
                                                <button type="button" @click="setPref('fontSize', 'xl')"
                                                    class="py-2 rounded-lg text-xs font-semibold text-center transition-all cursor-pointer"
                                                    :class="readerPrefs.fontSize === 'xl' ? (isDark ? 'bg-[#263346] text-white shadow-xs' : 'bg-white text-[#13416B] shadow-xs') : (isDark ? 'text-slate-400 hover:text-white' : 'text-slate-600 hover:text-slate-900')">
                                                    20px
                                                </button>
                                            </div>
                                        </div>

                                        {{-- 4. Link ke Pengaturan Lengkap di Profil --}}
                                        <a href="{{ route('user.profile') }}#pengaturan" target="_blank"
                                            class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-[#13416B] hover:underline"
                                            :class="{ '!border-[#263346] !text-blue-400': isDark }">
                                            <span class="flex items-center gap-1.5">
                                                <i class="fas fa-sliders-h text-xs"></i>
                                                <span>Pengaturan Lengkap di Profil</span>
                                            </span>
                                            <i class="fas fa-external-link-alt text-[10px]"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Tombol Daftar Topik untuk membuka Side Sheet dari kanan (Mobile & Tablet: < lg) --}}
                        <button type="button" @click="showTopicSheet = true"
                            class="lg:hidden reader-control-btn inline-flex shrink-0 items-center gap-1.5 px-3 py-1.5 sm:px-3.5 sm:py-2 text-[11px] sm:text-xs font-bold text-slate-700 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors shadow-2xs cursor-pointer"
                            :class="{
                                '!bg-[#263346] !border-[#334155] !text-slate-200': isDark,
                                'ring-2 ring-[#13416B]/30 !border-[#13416B]': showTopicSheet
                            }"
                            title="Lihat topik lainnya">
                            <i class="fas fa-list-ul text-xs"
                                :class="{
                                    'text-white': isDark,
                                    'text-[#13416B]': !isDark
                                }"></i>
                            <span>Topik Lainnya</span>
                            @if ($totalTopicsCount > 0)
                                <span class="text-[10px] font-semibold text-slate-400 tabular-nums"
                                    :class="{ '!text-slate-400': isDark }">
                                    {{ $completedTopicsCount }}/{{ $totalTopicsCount }}
                                </span>
                            @endif
                        </button>
                    </div>
                    <h1
                        class="text-xl sm:text-2xl lg:text-3xl font-medium tracking-wide text-slate-900 leading-snug sm:leading-tight"
                        style="font-family: 'Oswald', sans-serif;"
                        :class="{
                            '!text-slate-100': isDark
                        }">
                        {{ data_get($content, 'name') }}
                    </h1>
                </div>

                {{-- 1. Text & Media Content --}}
                @php
                    $contentText = is_object($content)
                        ? $content->content_text
                        : (is_array($content)
                            ? $content['content_text'] ?? null
                            : null);
                @endphp

                @if (!empty($contentText))
                    <div data-tour="materi"
                        class="prose prose-slate max-w-none mb-3 sm:mb-4 text-slate-700 quill-content-render transition-all duration-150"
                        :class="[
                            'reader-font-' + readerPrefs.fontSize,
                            readerPrefs.fontFamily === 'serif' ? 'reader-font-serif' : 'reader-font-sans',
                            getLineHeightClass(),
                            readerPrefs.textAlign === 'justify' ? 'reader-align-justify' : 'reader-align-left',
                            readerPrefs.fontWeight === 'medium' ? 'reader-weight-medium' : ''
                        ]">
                        {!! $contentText !!}
                    </div>
                @endif

                {{-- 2. Referensi & Sumber Belajar Tambahan (Dokumen & Koleksi Perpustakaan) --}}
                @php
                    $allDocs = $content->all_documents;
                    $allLibs = $content->all_libraries;
                    $hasDoc = $allDocs->isNotEmpty();
                    $hasLibrary = $allLibs->isNotEmpty();
                @endphp

                @if ($hasDoc || $hasLibrary)
                    @php $refNumber = 1; @endphp
                    <section class="{{ !empty($contentText) ? 'mt-8 pt-6 border-t border-slate-200' : '' }}"
                        :class="{
                            '!border-[#263346]': isDark
                        }">
                        <h3 class="text-sm sm:text-base font-bold text-slate-800 tracking-tight mb-3.5"
                            :class="{
                                '!text-slate-200': isDark
                            }">
                            Referensi &amp; Bahan Bacaan
                        </h3>

                        <ol class="space-y-2.5 text-[13px] sm:text-sm leading-relaxed text-slate-600"
                            :class="{ '!text-slate-300': isDark }">
                            {{-- Dokumen Lampiran --}}
                            @if ($hasDoc)
                                @foreach ($allDocs as $doc)
                                    @php
                                        $docUrl = $doc->file_url ?? (filter_var($doc->file_path, FILTER_VALIDATE_URL) ? $doc->file_path : asset('storage/' . $doc->file_path));
                                        $docName = $doc->file_name ?? basename($doc->file_path);
                                        $docTitle = pathinfo($docName, PATHINFO_FILENAME);
                                    @endphp
                                    <li class="flex items-baseline gap-2.5 sm:gap-3">
                                        <span class="text-xs sm:text-[13px] text-slate-400 tabular-nums shrink-0 select-none"
                                            :class="{ '!text-slate-500': isDark }">[{{ $refNumber++ }}]</span>
                                        <div class="min-w-0 flex-1 break-words">
                                            <span>Kementerian Ketenagakerjaan RI.</span>
                                            <span class="italic text-slate-700" :class="{ '!text-slate-200': isDark }">{{ $docTitle }}</span>.
                                            <a href="{{ $docUrl }}" target="_blank" download
                                                class="inline-flex items-center gap-1 ml-1 text-blue-600 hover:text-blue-700 underline underline-offset-4 decoration-blue-600/40 hover:decoration-blue-700 transition-colors"
                                                :class="{ '!text-blue-400 hover:!text-blue-300 !decoration-blue-400/50': isDark }"
                                                title="Unduh {{ $docName }}">
                                                <span>Unduh</span>
                                            </a>
                                        </div>
                                    </li>
                                @endforeach
                            @endif

                            {{-- Koleksi Perpustakaan Terkait --}}
                            @if ($hasLibrary)
                                @foreach ($allLibs as $lib)
                                    @php
                                        $libUrl = route('user.library.index', ['open' => $lib->id]);
                                    @endphp
                                    <li class="flex items-baseline gap-2.5 sm:gap-3">
                                        <span class="text-xs sm:text-[13px] text-slate-400 tabular-nums shrink-0 select-none"
                                            :class="{ '!text-slate-500': isDark }">[{{ $refNumber++ }}]</span>
                                        <div class="min-w-0 flex-1 break-words">
                                            <span>Perpustakaan Digital SIRENATA.</span>
                                            <span class="italic text-slate-700" :class="{ '!text-slate-200': isDark }">{{ $lib->title }}</span>.
                                            <a href="{{ $libUrl }}" target="_blank"
                                                class="inline-flex items-center gap-1 ml-1 text-blue-600 hover:text-blue-700 underline underline-offset-4 decoration-blue-600/40 hover:decoration-blue-700 transition-colors"
                                                :class="{ '!text-blue-400 hover:!text-blue-300 !decoration-blue-400/50': isDark }"
                                                title="Buka di Perpustakaan">
                                                <span>Lihat literatur</span>
                                            </a>
                                        </div>
                                    </li>
                                @endforeach
                            @endif
                        </ol>
                    </section>
                @endif

                {{-- Empty State --}}
                @if (empty($contentText) && !$hasDoc && !$hasLibrary)
                    <div
                        class="text-center py-12 sm:py-16 px-4 bg-slate-50 rounded-2xl border border-dashed border-slate-200"
                        :class="{
                            '!bg-[#1E2837] !border-[#263346]': isDark
                        }">
                        <div
                            class="w-16 h-16 sm:w-20 sm:h-20 bg-white border border-slate-200 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-5 shadow-sm"
                            :class="{
                                '!bg-[#263346] !border-[#334155]': isDark
                            }">
                            <i class="fas fa-tools text-2xl sm:text-3xl text-slate-300"></i>
                        </div>
                        <h3 class="text-base sm:text-lg font-bold text-slate-800"
                            :class="{
                                '!text-slate-100': isDark
                            }">Materi Sedang Disiapkan</h3>
                        <p class="text-xs sm:text-sm text-slate-500 mt-2 max-w-sm mx-auto"
                            :class="{
                                '!text-slate-400': isDark
                            }">Tutor belum mengunggah konten
                            bacaan, video, maupun dokumen lampiran untuk modul ini.</p>
                    </div>
                @endif

                {{-- Penanda akhir konten --}}
                <div x-ref="endSentinel" class="h-px w-full" aria-hidden="true"></div>
            </div>

                {{-- Action Footer --}}
                <div data-tour="aksi"
                    class="mt-auto border-t border-slate-100 bg-slate-50/80 reader-footer transition-colors duration-200"
                    :class="{
                        '!bg-[#131A26] !border-[#263346]': isDark
                    }">
                    <div class="w-full max-w-4xl mx-auto px-5 py-4 sm:px-8 sm:py-5 lg:px-12 xl:px-16 flex flex-col-reverse sm:flex-row justify-between items-center gap-2.5 sm:gap-3 lg:gap-4">
                    <div class="flex items-center gap-2 lg:gap-3 w-full sm:w-auto">
                    <a href="{{ $backToSectionUrl }}"
                        class="reader-btn-secondary flex-1 sm:flex-initial text-xs sm:text-sm lg:text-base font-bold text-slate-500 hover:text-slate-800 transition-colors text-center py-2 sm:py-2.5 lg:py-3 px-3.5 sm:px-4.5 lg:px-6 border border-slate-200 sm:border-slate-300 rounded-xl bg-white sm:bg-transparent flex items-center justify-center gap-2 shadow-2xs"
                        :class="{
                            '!text-slate-300 sm:!bg-transparent !border-[#263346] !bg-[#1E2837]': isDark
                        }">
                        <i class="fas fa-list text-xs lg:text-sm"></i>
                        <span>Daftar Topik</span>
                    </a>
                </div>

                @if (!data_get($content, 'is_completed'))
                    <button type="button" x-show="!canComplete" @click="scrollToEnd()"
                        class="reader-btn-muted w-full sm:w-auto px-4 sm:px-5 lg:px-6 py-2 sm:py-2.5 lg:py-3 text-xs sm:text-sm lg:text-base font-bold text-slate-500 bg-slate-100 border border-slate-200 rounded-xl flex items-center justify-center gap-2 hover:bg-slate-200 transition-colors"
                        :class="{
                            '!bg-[#1E2837] !border-[#263346] !text-slate-300': isDark
                        }">
                        <i class="fas fa-info-circle text-[11px] sm:text-xs lg:text-sm"></i>
                        <span
                            x-text="(!reachedEnd ? 'Baca materi hingga akhir' : '') + (!reachedEnd && !videoCompleted ? ' & ' : '') + (!videoCompleted ? 'Tonton video materi minimal 90%' : '') + ' untuk lanjut'"></span>
                    </button>

                    <form action="{{ route('user.course.content.complete', ['content' => data_get($content, 'id')]) }}"
                        method="POST" class="w-full sm:w-auto m-0" style="display: none;" x-show="canComplete"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0" @submit="submitting = true">
                        @csrf
                        <button type="submit" :disabled="submitting"
                            class="reader-btn-primary w-full sm:w-auto px-4 sm:px-6 lg:px-8 py-2 sm:py-2.5 lg:py-3 text-xs sm:text-sm lg:text-base font-bold text-white bg-[#13416B] rounded-xl hover:bg-[#0f3354] transition-all shadow-sm flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed">
                            <i class="fas fa-check-circle text-xs sm:text-base lg:text-lg" x-show="!submitting"></i>
                            <i class="fas fa-spinner fa-spin text-xs sm:text-base lg:text-lg" x-show="submitting"
                                style="display: none;"></i>
                            <span x-text="submitting ? 'Menyimpan...' : 'Tandai Selesai'"></span>
                        </button>
                    </form>
                @else
                        <a href="{{ !empty($nextUrl) ? $nextUrl : route('user.course.my-course.detail', $slug) }}"
                            class="reader-btn-primary completed-pop w-full sm:w-auto px-5 sm:px-7 lg:px-9 py-2 sm:py-2.5 lg:py-3 text-xs sm:text-sm lg:text-base font-bold text-white bg-emerald-600 hover:bg-emerald-700 border border-emerald-600 rounded-xl transition-all shadow-sm flex items-center justify-center text-center whitespace-nowrap">
                            <span>Lanjutkan</span>
                        </a>
                    @endif
                    </div>
                </div>
            </div>

            {{-- Right Sticky Topic Sidebar (Desktop Only) --}}
            <aside
                class="hidden lg:flex lg:flex-col lg:w-72 xl:w-80 shrink-0 border-l border-slate-200/70 bg-slate-50/40 reader-sidebar lg:sticky lg:top-18 lg:h-[calc(100vh-4.5rem)] overflow-y-auto px-5 py-7 xl:px-7 xl:py-10 transition-colors duration-200"
                :class="{ '!border-[#263346]': isDark }">

                {{-- Tombol Kembali ke Halaman Sebelumnya --}}
                <div class="pb-5 mb-6 border-b border-slate-200/70 reader-sidebar-divider"
                    :class="{ '!border-[#263346]': isDark }">
                    <a href="{{ $backToSectionUrl }}"
                        class="reader-sidebar-back group inline-flex items-center gap-2.5 text-xs font-semibold text-slate-600 hover:text-[#13416B] transition-colors"
                        :class="{ '!text-slate-300 hover:!text-white': isDark }">
                        <span class="reader-sidebar-back-icon w-7 h-7 rounded-full bg-white border border-slate-200 flex items-center justify-center shrink-0 group-hover:border-[#13416B]/30 group-hover:bg-[#13416B]/5 transition-colors"
                            :class="{ '!bg-[#1e2837] !border-[#263346]': isDark }">
                            <i class="fas fa-arrow-left text-[11px] text-slate-500 group-hover:text-[#13416B] group-hover:-translate-x-0.5 transition-all"
                                :class="{ '!text-slate-300 group-hover:!text-white': isDark }"></i>
                        </span>
                        <span class="leading-snug">Kembali ke Agenda ke-{{ $agendaNum }}</span>
                    </a>
                </div>

                {{-- Agenda Heading --}}
                <div class="mb-5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="reader-sidebar-badge inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-200/70 text-slate-600"
                            :class="{ '!bg-[#263346] !text-slate-300': isDark }">
                            Topik Lainnya
                        </span>
                        @if ($totalTopicsCount > 0)
                            <span class="text-xs font-semibold text-slate-400 tabular-nums"
                                :class="{ '!text-slate-500': isDark }">
                                {{ $completedTopicsCount }}/{{ $totalTopicsCount }}
                            </span>
                        @endif
                    </div>
                    @if ($cleanAgendaName !== '')
                        <h2 class="text-sm font-bold text-slate-800 leading-snug mt-2.5"
                            :class="{ '!text-slate-100': isDark }">
                            {{ $cleanAgendaName }}
                        </h2>
                    @endif
                </div>

                {{-- Topic List --}}
                <nav class="flex-1 space-y-2.5" aria-label="Daftar topik pada agenda saat ini">
                    @php $isPrevTopicDone = true; @endphp
                    @forelse ($sectionTopics as $topicItem)
                        @php
                            $topicId = (string) data_get($topicItem, 'id');
                            $topicName = data_get($topicItem, 'name', 'Topik');
                            $isTopicCompleted = (bool) data_get($topicItem, 'is_completed', false);
                            $isCurrentTopic = $topicId === $currentContentId;
                            $isTopicLocked = $canReviewAllTopics
                                ? false
                                : ($isWaitingForCourseStart || (!$isPrevTopicDone && !$isTopicCompleted && !$isCurrentTopic));
                            $topicUrl = route('user.course.content.show', ['slug' => $courseSlugVal, 'content' => $topicId]);
                        @endphp

                        @if ($isTopicLocked)
                            <div class="reader-topic-locked flex items-start gap-3 px-3.5 py-3 rounded-xl text-[13px] text-slate-400 cursor-not-allowed select-none"
                                :class="{ '!text-slate-500': isDark }"
                                title="Selesaikan topik sebelumnya terlebih dahulu">
                                <span class="reader-topic-num-locked w-6 h-6 rounded-full border border-slate-200 bg-slate-100/80 text-slate-400 text-[11px] font-bold flex items-center justify-center shrink-0 mt-0.5"
                                    :class="{ '!bg-[#1e2837] !border-[#263346] !text-slate-500': isDark }">
                                    {{ $loop->iteration }}
                                </span>
                                <span class="flex-1 min-w-0 leading-snug">{{ $topicName }}</span>
                                <i class="reader-topic-lock fas fa-lock text-[11px] text-slate-300 shrink-0 mt-1"
                                    :class="{ '!text-slate-600': isDark }"></i>
                            </div>
                        @else
                            <a href="{{ $topicUrl }}"
                                class="reader-topic-item {{ $isCurrentTopic ? 'reader-topic-active bg-[#13416B]/10 text-[#13416B] font-semibold' : 'text-slate-600 hover:bg-slate-200/50 hover:text-slate-900 font-medium' }} group flex items-start gap-3 px-3.5 py-3 rounded-xl text-[13px] transition-colors"
                                :class="{
                                    '{{ $isCurrentTopic ? '!bg-[#263346] !text-white' : '!text-slate-300 hover:!bg-[#1e2837] hover:!text-white' }}': isDark
                                }"
                                @if ($isCurrentTopic) aria-current="page" @endif>
                                <span class="reader-topic-num w-6 h-6 rounded-full text-[11px] font-bold flex items-center justify-center shrink-0 mt-0.5 {{ $isCurrentTopic ? 'bg-[#13416B] text-white' : 'bg-slate-200/80 text-slate-600 group-hover:bg-slate-300/80' }}"
                                    :class="{
                                        '{{ $isCurrentTopic ? '!bg-blue-500 !text-white' : '!bg-[#263346] !text-slate-300' }}': isDark
                                    }">
                                    {{ $loop->iteration }}
                                </span>
                                <span class="flex-1 min-w-0 leading-snug">{{ $topicName }}</span>
                                @if ($isTopicCompleted)
                                    <i class="reader-topic-check fas fa-check text-[11px] text-emerald-600 shrink-0 mt-1"
                                        :class="{ '!text-emerald-400': isDark }"
                                        title="Selesai"></i>
                                @endif
                            </a>
                        @endif

                        @php $isPrevTopicDone = $isTopicCompleted; @endphp
                    @empty
                        <p class="px-3 py-2 text-xs text-slate-400">Belum ada topik lainnya.</p>
                    @endforelse
                </nav>
            </aside>

            {{-- Right Side Sheet Daftar Topik (Mobile & Tablet Only: < lg) --}}
            <div x-show="showTopicSheet" x-cloak style="display: none;"
                class="fixed inset-0 z-50 lg:hidden flex justify-end"
                role="dialog" aria-modal="true" aria-label="Daftar Topik Agenda">

                {{-- Backdrop --}}
                <div x-show="showTopicSheet"
                    x-transition.opacity.duration.200ms
                    @click="showTopicSheet = false"
                    class="absolute inset-0 bg-slate-900/55 backdrop-blur-xs"></div>

                {{-- Slide-In Panel dari Samping Kanan --}}
                <div x-show="showTopicSheet"
                    x-transition:enter="transition ease-out duration-250 transform"
                    x-transition:enter-start="translate-x-full"
                    x-transition:enter-end="translate-x-0"
                    x-transition:leave="transition ease-in duration-200 transform"
                    x-transition:leave-start="translate-x-0"
                    x-transition:leave-end="translate-x-full"
                    @keydown.escape.window="showTopicSheet = false"
                    class="relative w-[85vw] max-w-xs h-full bg-white reader-sidebar shadow-2xl border-l border-slate-200/80 flex flex-col overflow-hidden"
                    :class="{ '!border-[#263346]': isDark }">

                    {{-- Header Side Sheet: Kembali + Tombol Tutup --}}
                    <div class="px-5 py-4 border-b border-slate-200/70 reader-sidebar-divider flex items-center justify-between gap-2 shrink-0"
                        :class="{ '!border-[#263346]': isDark }">
                        <a href="{{ $backToSectionUrl }}"
                            class="reader-sidebar-back group inline-flex items-center gap-2 text-xs font-semibold text-slate-600 hover:text-[#13416B] transition-colors min-w-0"
                            :class="{ '!text-slate-300 hover:!text-white': isDark }">
                            <span class="reader-sidebar-back-icon w-7 h-7 rounded-full bg-white border border-slate-200 flex items-center justify-center shrink-0 transition-colors"
                                :class="{ '!bg-[#1e2837] !border-[#263346]': isDark }">
                                <i class="fas fa-arrow-left text-[11px] text-slate-500 group-hover:text-[#13416B]"
                                    :class="{ '!text-slate-300 group-hover:!text-white': isDark }"></i>
                            </span>
                            <span class="truncate">Kembali ke Agenda ke-{{ $agendaNum }}</span>
                        </a>

                        <button type="button" @click="showTopicSheet = false"
                            class="reader-sidebar-back-icon w-7 h-7 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-500 hover:text-slate-800 shrink-0 transition-colors cursor-pointer"
                            :class="{ '!bg-[#263346] !border-[#334155] !text-slate-300': isDark }"
                            aria-label="Tutup daftar topik">
                            <i class="fas fa-times text-xs"></i>
                        </button>
                    </div>

                    {{-- Body Side Sheet --}}
                    <div class="flex-1 overflow-y-auto px-5 py-5">
                        {{-- Agenda Heading --}}
                        <div class="mb-5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="reader-sidebar-badge inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-200/70 text-slate-600"
                                    :class="{ '!bg-[#263346] !text-slate-300': isDark }">
                                    Topik Lainnya
                                </span>
                                @if ($totalTopicsCount > 0)
                                    <span class="text-xs font-semibold text-slate-400 tabular-nums"
                                        :class="{ '!text-slate-500': isDark }">
                                        {{ $completedTopicsCount }}/{{ $totalTopicsCount }}
                                    </span>
                                @endif
                            </div>
                            @if ($cleanAgendaName !== '')
                                <h2 class="text-sm font-bold text-slate-800 leading-snug mt-2.5"
                                    :class="{ '!text-slate-100': isDark }">
                                    {{ $cleanAgendaName }}
                                </h2>
                            @endif
                        </div>

                        {{-- Topic List --}}
                        <nav class="space-y-2.5" aria-label="Daftar topik pada agenda saat ini">
                            @php $isPrevTopicDoneSheet = true; @endphp
                            @forelse ($sectionTopics as $topicItem)
                                @php
                                    $topicId = (string) data_get($topicItem, 'id');
                                    $topicName = data_get($topicItem, 'name', 'Topik');
                                    $isTopicCompleted = (bool) data_get($topicItem, 'is_completed', false);
                                    $isCurrentTopic = $topicId === $currentContentId;
                                    $isTopicLocked = $canReviewAllTopics
                                        ? false
                                        : ($isWaitingForCourseStart || (!$isPrevTopicDoneSheet && !$isTopicCompleted && !$isCurrentTopic));
                                    $topicUrl = route('user.course.content.show', ['slug' => $courseSlugVal, 'content' => $topicId]);
                                @endphp

                                @if ($isTopicLocked)
                                    <div class="reader-topic-locked flex items-start gap-3 px-3.5 py-3 rounded-xl text-[13px] text-slate-400 cursor-not-allowed select-none"
                                        :class="{ '!text-slate-500': isDark }"
                                        title="Selesaikan topik sebelumnya terlebih dahulu">
                                        <span class="reader-topic-num-locked w-6 h-6 rounded-full border border-slate-200 bg-slate-100/80 text-slate-400 text-[11px] font-bold flex items-center justify-center shrink-0 mt-0.5"
                                            :class="{ '!bg-[#1e2837] !border-[#263346] !text-slate-500': isDark }">
                                            {{ $loop->iteration }}
                                        </span>
                                        <span class="flex-1 min-w-0 leading-snug">{{ $topicName }}</span>
                                        <i class="reader-topic-lock fas fa-lock text-[11px] text-slate-300 shrink-0 mt-1"
                                            :class="{ '!text-slate-600': isDark }"></i>
                                    </div>
                                @else
                                    <a href="{{ $topicUrl }}"
                                        class="reader-topic-item {{ $isCurrentTopic ? 'reader-topic-active bg-[#13416B]/10 text-[#13416B] font-semibold' : 'text-slate-600 hover:bg-slate-200/50 hover:text-slate-900 font-medium' }} group flex items-start gap-3 px-3.5 py-3 rounded-xl text-[13px] transition-colors"
                                        :class="{
                                            '{{ $isCurrentTopic ? '!bg-[#263346] !text-white' : '!text-slate-300 hover:!bg-[#1e2837] hover:!text-white' }}': isDark
                                        }"
                                        @if ($isCurrentTopic) aria-current="page" @endif>
                                        <span class="reader-topic-num w-6 h-6 rounded-full text-[11px] font-bold flex items-center justify-center shrink-0 mt-0.5 {{ $isCurrentTopic ? 'bg-[#13416B] text-white' : 'bg-slate-200/80 text-slate-600 group-hover:bg-slate-300/80' }}"
                                            :class="{
                                                '{{ $isCurrentTopic ? '!bg-blue-500 !text-white' : '!bg-[#263346] !text-slate-300' }}': isDark
                                            }">
                                            {{ $loop->iteration }}
                                        </span>
                                        <span class="flex-1 min-w-0 leading-snug">{{ $topicName }}</span>
                                        @if ($isTopicCompleted)
                                            <i class="reader-topic-check fas fa-check text-[11px] text-emerald-600 shrink-0 mt-1"
                                                :class="{ '!text-emerald-400': isDark }"
                                                title="Selesai"></i>
                                        @endif
                                    </a>
                                @endif

                                @php $isPrevTopicDoneSheet = $isTopicCompleted; @endphp
                            @empty
                                <p class="px-3 py-2 text-xs text-slate-400">Belum ada topik lainnya.</p>
                            @endforelse
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        {{-- Floating Button Naik ke Atas --}}
        <button type="button"
            @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
            x-show="showScrollTop"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-3 scale-90"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-3 scale-90"
            class="fixed bottom-6 right-6 z-40 w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-blue-600 hover:bg-blue-700 text-white shadow-lg shadow-blue-600/25 transition-all flex items-center justify-center cursor-pointer group"
            title="Kembali ke atas materi"
            aria-label="Kembali ke atas materi">
            <i class="fas fa-arrow-up text-sm sm:text-base group-hover:-translate-y-0.5 transition-transform"></i>
        </button>
    </div>

    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/github-dark.min.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css" />
        <style>
            @keyframes completedPop {
                0% { transform: scale(0.94); opacity: 0.6; }
                60% { transform: scale(1.03); opacity: 1; }
                100% { transform: scale(1); }
            }

            .completed-pop {
                animation: completedPop 0.45s ease-out;
            }

            @include('lms::partials.quill-content-style')
            @include('lms::partials.reader-styles')
        </style>
    @endpush

    @push('scripts')
        @include('lms::user.course.partials.guide-assets')
        @include('lms::partials.custom-video-player')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (window.hljs) {
                    try { hljs.highlightAll(); } catch (e) {}
                }
                if (window.katex) {
                    document.querySelectorAll('.quill-content-render .ql-formula[data-value]').forEach(function (el) {
                        try {
                            const parentP = el.closest('p');
                            let isStandaloneBlock = false;
                            if (parentP && parentP.classList.contains('ql-align-center')) {
                                const clone = parentP.cloneNode(true);
                                clone.querySelectorAll('.ql-formula').forEach(function (f) { f.remove(); });
                                isStandaloneBlock = clone.textContent.trim() === '';
                            }
                            katex.render(el.getAttribute('data-value'), el, {
                                throwOnError: false,
                                displayMode: isStandaloneBlock
                            });
                        } catch (e) {}
                    });
                }

                // Samakan lebar maksimum keterangan (caption) dengan lebar gambar/video tepat di atasnya
                function syncMediaCaptionWidths() {
                    document.querySelectorAll('.quill-content-render .ql-media-caption, .quill-content-render p.ql-align-center:has(em)').forEach(function (caption) {
                        const prev = caption.previousElementSibling;
                        if (!prev) return;
                        let mediaEl = null;
                        if (prev.classList.contains('plyr') || prev.tagName === 'VIDEO' || prev.tagName === 'IMG') {
                            mediaEl = prev;
                        } else {
                            mediaEl = prev.querySelector('.plyr, video, img, iframe');
                        }
                        if (!mediaEl) return;
                        const rectWidth = mediaEl.getBoundingClientRect().width;
                        const styledWidth = mediaEl.style.width;
                        if (rectWidth > 0) {
                            caption.style.maxWidth = Math.round(rectWidth) + 'px';
                        } else if (styledWidth && styledWidth !== 'auto') {
                            caption.style.maxWidth = styledWidth;
                        }
                    });
                }

                syncMediaCaptionWidths();
                window.addEventListener('load', syncMediaCaptionWidths);
                window.addEventListener('resize', syncMediaCaptionWidths);
                setTimeout(syncMediaCaptionWidths, 400);
                setTimeout(syncMediaCaptionWidths, 1000);
            });
        </script>
        <script>
            (function () {
                const PAGE = 'content_reader';
                const STEPS = [
                    {
                        element: '[data-tour="materi"]',
                        popover: {
                            title: 'Fokus pada materi',
                            description: 'Baca materi hingga akhir. Jika ada video, tonton minimal 90% agar syarat terpenuhi.',
                        },
                    },
                    {
                        element: '[data-tour="aksi"]',
                        popover: {
                            title: 'Tandai selesai',
                            description: 'Tombol aktif setelah semua syarat terpenuhi. Tekan untuk membuka topik berikutnya.',
                        },
                    },
                    {
                        popover: {
                            title: 'Selamat belajar!',
                            description: 'Selesaikan setiap topik untuk membuka modul dan evaluasi selanjutnya.',
                        },
                    },
                ];

                window.startContentReaderTour = function () {
                    window.SirenataTour.start(PAGE, STEPS);
                };

                document.addEventListener('DOMContentLoaded', function () {
                    window.SirenataTour.autoStart(PAGE, STEPS);
                });
            })();
        </script>
    @endpush
</x-dashboard::layouts.dashboard>