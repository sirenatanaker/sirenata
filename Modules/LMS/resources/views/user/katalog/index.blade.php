<x-dashboard::layouts.dashboard title="Katalog Kursus | SIRENATA">
    @push('styles')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Kalam:wght@400;700&family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
    @endpush

    <div class="p-0 sm:px-8 sm:py-8 lg:px-14 lg:py-10 xl:px-16 xl:py-12 bg-slate-50 min-h-screen">
        <div class="relative bg-[#13416B] rounded-lg px-5 py-7 sm:p-8 lg:p-10 mb-6 sm:mb-8 flex items-center justify-between border border-blue-900/20 shadow-lg overflow-hidden min-h-[200px] sm:min-h-[280px] lg:min-h-[320px]">
            <div class="absolute inset-0 pointer-events-none z-0" aria-hidden="true">
                <div class="absolute -top-24 -right-16 w-80 h-80 border-[30px] border-white/5 rounded-full"></div>
                <div class="absolute -bottom-20 right-[10%] w-64 h-64 bg-white/5 rounded-full"></div>
                <div class="absolute top-[15%] right-[38%] w-24 h-24 border-[8px] border-amber-400/20 rounded-full"></div>
                <div class="absolute bottom-[30%] right-[45%] w-8 h-8 bg-blue-400/20 rounded-full"></div>
                <div class="absolute top-[20%] left-[45%] w-12 h-12 bg-white/5 rounded-full"></div>
                <div class="absolute left-0 top-0 w-2/3 h-full bg-gradient-to-r from-[#13416B] via-[#13416B]/80 to-transparent z-10"></div>
            </div>

            <div class="relative z-20 w-full sm:w-[60%] lg:w-[60%] text-left">
                <span class="block mb-2 sm:mb-3 text-sm sm:text-base lg:text-lg font-bold text-slate-200 leading-none" style="font-family: 'Kalam', cursive;">
                    Eksplorasi Pelatihan
                </span>
                <h1 class="text-xl sm:text-3xl md:text-4xl lg:text-5xl font-medium text-white mb-2 sm:mb-4" style="font-family: 'Oswald', sans-serif;">
                    Katalog Pembelajaran
                </h1>

                <p class="text-xs sm:text-sm md:text-base text-blue-100/90 leading-relaxed max-w-xl font-medium">
                    Temukan dan pelajari berbagai kursus pengembangan kompetensi yang dirancang khusus untuk meningkatkan keterampilan dan profesionalitas Anda.
                </p>
            </div>

            <div class="hidden sm:flex absolute bottom-0 right-0 lg:right-5 z-10 w-[45%] lg:w-[35%] h-[90%] lg:h-[95%] pointer-events-none justify-end items-end">
                <img src="{{ asset('images/catalog_illustration.webp') }}"
                     alt=""
                     width="1358"
                     height="1158"
                     decoding="async"
                     fetchpriority="high"
                     class="w-full h-full object-contain object-bottom drop-shadow-[0_15px_25px_rgba(0,0,0,0.3)] relative z-20"
                     onerror="this.style.display='none'">
            </div>
        </div>

        <div>
            @php
                $activeWaveStatus = $waveStatus ?? request('status', 'all');
                if (!in_array($activeWaveStatus, ['all', 'open_registration', 'ongoing'], true)) {
                    $activeWaveStatus = 'all';
                }
                $statusOptions = [
                    'all' => [
                        'label' => 'Semua',
                        'url'   => route('user.catalog.index', request()->except(['page', 'status', 'type'])),
                    ],
                    'open_registration' => [
                        'label' => 'Pendaftaran Buka',
                        'url'   => route('user.catalog.index', array_merge(request()->except(['page', 'type']), ['status' => 'open_registration'])),
                    ],
                    'ongoing' => [
                        'label' => 'Sedang Berlangsung',
                        'url'   => route('user.catalog.index', array_merge(request()->except(['page', 'type']), ['status' => 'ongoing'])),
                    ],
                ];
            @endphp

            <div class="mb-4 sm:mb-8 border-b border-slate-200 dark:border-slate-700/80">
                <nav class="flex space-x-4 sm:space-x-6 overflow-x-auto -mb-px" aria-label="Filter status gelombang pelatihan">
                    @foreach ($statusOptions as $key => $opt)
                        <a href="{{ $opt['url'] }}"
                           @if ($activeWaveStatus === $key) aria-current="page" @endif
                           class="border-b-2 min-h-[44px] inline-flex items-center py-2 sm:py-3 px-0.5 sm:px-1 text-xs sm:text-sm whitespace-nowrap transition-colors {{ $activeWaveStatus === $key ? 'border-[#13416B] text-[#13416B] dark:border-white dark:text-white font-bold' : 'border-transparent text-slate-600 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white hover:border-slate-300 dark:hover:border-slate-600 font-medium' }}">
                            <span>{{ $opt['label'] }}{{ $activeWaveStatus === $key ? ' (' . $courses->total() . ')' : '' }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div
                x-data="{
                    courses: @js($coursePayload ?? []),
                    selected: null,
                    open: false,
                    confirmOpen: false,
                    lastFocusedEl: null,
                    submitting: false,
                    activeTab: 'timeline',
                    timelineFillPct: 12,
                    expandedSections: [0],
                    hasMore: @js((bool) ($hasMore ?? false)),
                    nextPage: @js($nextPage ?? null),
                    loadingMore: false,
                    loadError: false,
                    catalogBaseUrl: @js(route('user.catalog.index')),
                    scrollObserver: null,
                    isMobileViewport: window.innerWidth < 640,
                    sheetHeight: 75,
                    sheetDragging: false,
                    sheetStartY: 0,
                    sheetStartHeight: 75,
                    sheetLastY: 0,
                    sheetLastTime: 0,
                    sheetVelocity: 0,
                    init() {
                        this.$nextTick(() => this.setupInfiniteScroll());
                    },
                    setupInfiniteScroll() {
                        if (!this.hasMore || !this.$refs.scrollSentinel) return;
                        if (this.scrollObserver) this.scrollObserver.disconnect();
                        this.scrollObserver = new IntersectionObserver((entries) => {
                            if (entries.some((e) => e.isIntersecting)) {
                                this.loadMore();
                            }
                        }, { rootMargin: '250px 0px' });
                        this.scrollObserver.observe(this.$refs.scrollSentinel);
                    },
                    async loadMore() {
                        if (this.loadingMore || !this.hasMore || !this.nextPage) return;
                        this.loadingMore = true;
                        this.loadError = false;
                        try {
                            const url = new URL(this.catalogBaseUrl, window.location.origin);
                            const currentParams = new URLSearchParams(window.location.search);
                            currentParams.forEach((v, k) => {
                                if (k !== 'page' && k !== 'partial') url.searchParams.set(k, v);
                            });
                            url.searchParams.set('page', String(this.nextPage));
                            url.searchParams.set('partial', '1');

                            const res = await fetch(url.toString(), {
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json',
                                },
                            });
                            if (!res.ok) throw new Error('Gagal memuat data');
                            const data = await res.json();

                            if (data.payload) {
                                this.courses = Object.assign({}, this.courses, data.payload);
                            }
                            if (data.html && this.$refs.courseGrid) {
                                this.$refs.courseGrid.insertAdjacentHTML('beforeend', data.html);
                            }

                            this.hasMore = Boolean(data.hasMore);
                            this.nextPage = data.nextPage ?? null;

                            if (!this.hasMore && this.scrollObserver) {
                                this.scrollObserver.disconnect();
                            } else if (this.hasMore) {
                                this.$nextTick(() => {
                                    const sentinel = this.$refs.scrollSentinel;
                                    if (sentinel && sentinel.getBoundingClientRect().top <= window.innerHeight + 250) {
                                        this.loadMore();
                                    }
                                });
                            }
                        } catch (e) {
                            this.loadError = true;
                        } finally {
                            this.loadingMore = false;
                        }
                    },
                    sheetStyle() {
                        if (!this.isMobileViewport) return '';
                        return `height: ${this.sheetHeight}dvh; max-height: 100dvh; transition: ${this.sheetDragging ? 'none' : 'height 220ms cubic-bezier(0.22, 1, 0.36, 1), border-radius 220ms ease'};`;
                    },
                    getClientY(e) {
                        if (e.touches && e.touches.length) return e.touches[0].clientY;
                        if (e.changedTouches && e.changedTouches.length) return e.changedTouches[0].clientY;
                        return e.clientY;
                    },
                    startSheetDrag(e) {
                        if (!this.isMobileViewport || this.submitting) return;
                        if (e.target && e.target.closest('button')) return;
                        const y = this.getClientY(e);
                        this.sheetDragging = true;
                        this.sheetStartY = y;
                        this.sheetLastY = y;
                        this.sheetLastTime = performance.now();
                        this.sheetVelocity = 0;
                        this.sheetStartHeight = this.sheetHeight;
                    },
                    moveSheetDrag(e) {
                        if (!this.sheetDragging) return;
                        if (e.cancelable) e.preventDefault();
                        const y = this.getClientY(e);
                        const now = performance.now();
                        const dt = Math.max(1, now - this.sheetLastTime);
                        this.sheetVelocity = (y - this.sheetLastY) / dt;
                        this.sheetLastY = y;
                        this.sheetLastTime = now;

                        const vh = window.innerHeight || 1;
                        const deltaVh = ((this.sheetStartY - y) / vh) * 100;
                        this.sheetHeight = Math.max(12, Math.min(100, this.sheetStartHeight + deltaVh));
                    },
                    endSheetDrag() {
                        if (!this.sheetDragging) return;
                        this.sheetDragging = false;

                        const v = this.sheetVelocity;
                        const h = this.sheetHeight;

                        if (v > 0.55) {
                            if (this.sheetStartHeight >= 92 && h > 55) {
                                this.sheetHeight = 75;
                            } else {
                                this.close();
                            }
                            return;
                        }

                        if (v < -0.45) {
                            this.sheetHeight = 100;
                            return;
                        }

                        if (h >= 86) {
                            this.sheetHeight = 100;
                        } else if (h >= 45) {
                            this.sheetHeight = 75;
                        } else {
                            this.close();
                        }
                    },
                    updateTimelineProgress() {
                        const body = this.$refs.modalBody;
                        if (!body) {
                            this.timelineFillPct = 0;
                            return;
                        }
                        const maxScroll = body.scrollHeight - body.clientHeight;
                        if (maxScroll <= 4) {
                            this.timelineFillPct = 100;
                            return;
                        }
                        const ratio = Math.min(1, Math.max(0, body.scrollTop / maxScroll));
                        this.timelineFillPct = Math.round((0.12 + ratio * 0.88) * 100);
                    },
                    restoreFocus() {
                        const target = this.lastFocusedEl;
                        this.lastFocusedEl = null;
                        if (target && typeof target.focus === 'function' && target.isConnected) {
                            this.$nextTick(() => target.focus());
                        }
                    },
                    show(id) {
                        if (!this.open && !this.confirmOpen) {
                            this.lastFocusedEl = document.activeElement;
                        }
                        this.selected = this.courses[id];
                        this.activeTab = (this.selected && this.selected.isEvent && this.selected.timelineSteps && this.selected.timelineSteps.length > 0) ? 'timeline' : 'curriculum';
                        this.expandedSections = (this.selected && this.selected.sections) ? this.selected.sections.map((_, i) => i) : [];
                        this.submitting = false;
                        this.sheetDragging = false;
                        this.sheetHeight = 75;
                        this.timelineFillPct = 12;
                        this.open = true;
                        this.$nextTick(() => {
                            if (this.$refs.modalBody) this.$refs.modalBody.scrollTop = 0;
                            this.updateTimelineProgress();
                            this.$refs.detailCloseBtn?.focus();
                        });
                    },
                    openFromConfirm() {
                        this.confirmOpen = false;
                        this.sheetDragging = false;
                        this.sheetHeight = 75;
                        this.open = true;
                        this.$nextTick(() => {
                            if (this.$refs.modalBody) this.$refs.modalBody.scrollTop = 0;
                            this.updateTimelineProgress();
                            this.$refs.detailCloseBtn?.focus();
                        });
                    },
                    openConfirmFromDetail() {
                        this.confirmOpen = true;
                        this.$nextTick(() => this.$refs.confirmCancelBtn?.focus());
                    },
                    setTab(tab) {
                        this.activeTab = tab;
                        this.$nextTick(() => {
                            if (this.$refs.modalBody) this.$refs.modalBody.scrollTop = 0;
                            this.updateTimelineProgress();
                        });
                    },
                    askEnroll(id) {
                        const c = this.courses[id];
                        if (c && c.isEvent && (!c.isRegistrationOpen || c.isQuotaFull || c.bimtekStatus !== 'open_registration') && !c.isEnrolledInThisBimtek) {
                            return;
                        }
                        if (!this.open && !this.confirmOpen) {
                            this.lastFocusedEl = document.activeElement;
                        }
                        this.selected = c;
                        this.activeTab = (c && c.isEvent && c.timelineSteps && c.timelineSteps.length > 0) ? 'timeline' : 'curriculum';
                        this.expandedSections = (c && c.sections) ? c.sections.map((_, i) => i) : [];
                        this.submitting = false;
                        this.confirmOpen = true;
                        this.$nextTick(() => this.$refs.confirmCancelBtn?.focus());
                    },
                    close() {
                        if (this.submitting) return;
                        this.sheetDragging = false;
                        this.open = false;
                        if (!this.confirmOpen) this.restoreFocus();
                    },
                    cancelConfirm() {
                        if (this.submitting) return;
                        this.confirmOpen = false;
                        if (this.open) {
                            this.$nextTick(() => this.$refs.detailCloseBtn?.focus());
                        } else {
                            this.restoreFocus();
                        }
                    },
                    onEscape() {
                        this.confirmOpen ? this.cancelConfirm() : this.close();
                    },
                    isExpanded(i) {
                        return this.expandedSections.includes(i);
                    },
                    toggleSection(i) {
                        if (this.isExpanded(i)) {
                            this.expandedSections = this.expandedSections.filter(idx => idx !== i);
                        } else {
                            this.expandedSections.push(i);
                        }
                    },
                    topicLetter(index) {
                        const letters = 'abcdefghijklmnopqrstuvwxyz';
                        return letters[Number(index) % 26] ?? String(Number(index) + 1);
                    }
                }"
                x-effect="document.body.classList.toggle('overflow-hidden', open || confirmOpen)"
                @keydown.escape.window="onEscape()"
                @resize.window="isMobileViewport = window.innerWidth < 640; $nextTick(() => updateTimelineProgress())"
                @mousemove.window="moveSheetDrag($event)"
                @mouseup.window="endSheetDrag()"
            >
                @if ($courses->isNotEmpty())
                    <div class="@container">
                        <div x-ref="courseGrid" class="grid grid-cols-2 @[720px]:grid-cols-3 @[1140px]:grid-cols-4 @[1640px]:grid-cols-5 gap-y-8 gap-x-3 sm:gap-6 items-stretch">
                            @foreach ($courses as $course)
                                @include('lms::user.katalog.partials.course-card', ['course' => $course])
                            @endforeach
                        </div>

                        {{-- Sentinel & Skeleton Infinite Scroll --}}
                        <div x-ref="scrollSentinel" class="mt-6 sm:mt-8 min-h-[2.5rem]">
                            <div x-show="loadingMore" x-cloak
                                 role="status"
                                 aria-live="polite"
                                 class="grid grid-cols-2 @[720px]:grid-cols-3 @[1140px]:grid-cols-4 @[1640px]:grid-cols-5 gap-y-8 gap-x-3 sm:gap-6 items-stretch"
                                 aria-label="Memuat pelatihan lainnya">
                                @for ($sk = 0; $sk < 5; $sk++)
                                    <div class="flex flex-col h-full bg-transparent sm:bg-white rounded-none sm:rounded-xl border-0 sm:border sm:border-slate-200/85 shadow-none sm:shadow-xs overflow-hidden animate-pulse {{ $sk === 4 ? 'hidden @[1640px]:flex' : ($sk === 3 ? 'hidden @[1140px]:flex' : ($sk === 2 ? 'hidden @[720px]:flex' : '')) }}">
                                        <div class="w-full aspect-video sm:max-h-[192px] bg-slate-200 rounded-xl sm:rounded-b-none sm:rounded-t-xl"></div>
                                        <div class="px-0 pt-3.5 pb-0 sm:p-5 flex flex-col flex-1">
                                            <div class="space-y-2 min-h-[3.125rem] sm:min-h-[3.625rem] lg:min-h-[4.125rem]">
                                                <div class="h-4 sm:h-5 w-full bg-slate-200 rounded"></div>
                                                <div class="h-4 sm:h-5 w-4/5 bg-slate-200 rounded"></div>
                                            </div>
                                            <div class="mt-3 sm:mt-3.5 space-y-1.5">
                                                <div class="h-3.5 w-2/3 bg-slate-200 rounded"></div>
                                                <div class="h-3.5 w-1/2 bg-slate-200 rounded"></div>
                                            </div>
                                            <div class="mt-auto pt-4 sm:pt-5">
                                                <div class="h-9 sm:h-10 w-full bg-slate-200 rounded-lg"></div>
                                            </div>
                                        </div>
                                    </div>
                                @endfor
                            </div>

                            <div x-show="loadError && hasMore && !loadingMore" x-cloak class="flex justify-center pt-2">
                                <button type="button" @click="loadMore()"
                                    class="min-h-[44px] inline-flex items-center gap-1.5 px-4 py-2 text-xs sm:text-sm font-semibold text-[#13416B] bg-white border border-slate-200 rounded-md hover:bg-slate-50 transition-colors cursor-pointer">
                                    <i class="fas fa-rotate-right text-xs" aria-hidden="true"></i>
                                    <span>Gagal memuat. Coba lagi</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="col-span-full flex flex-col items-center justify-center py-16 px-4 text-center bg-white rounded-md border border-dashed border-slate-200">
                        <div class="w-16 h-16 bg-[#13416B]/5 rounded-full flex items-center justify-center mx-auto mb-4 border border-[#13416B]/10 text-[#13416B]/40" aria-hidden="true">
                            <i class="fas fa-box-open text-2xl"></i>
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-1">Belum ada gelombang pelatihan yang sesuai</h3>
                        <p class="text-sm text-slate-600 max-w-sm mb-4">Anda sudah terdaftar di seluruh gelombang yang tersedia, atau coba pilih status gelombang lain.</p>
                        @if(($waveStatus ?? request('status', 'all')) !== 'all' || request('search'))
                            <a href="{{ route('user.catalog.index') }}" class="min-h-[44px] inline-flex items-center px-3 text-xs sm:text-sm font-bold text-[#13416B] hover:underline">Tampilkan semua gelombang</a>
                        @endif
                    </div>
                @endif

                <div x-show="open" x-cloak style="display: none;"
                     class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4"
                     role="dialog" aria-modal="true" aria-labelledby="enroll-title">

                    <div x-show="open"
                         x-transition.opacity.duration.200ms
                         @click="close()"
                         class="absolute inset-0 bg-slate-900/60"></div>

                    {{-- Panel Modal (bottom-sheet draggable di mobile, dialog di desktop) --}}
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-6 sm:translate-y-2 sm:scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave-end="opacity-0 translate-y-6 sm:scale-95"
                         :style="sheetStyle()"
                         :class="isMobileViewport && sheetHeight >= 98 ? 'rounded-t-none' : 'rounded-t-xl sm:rounded-md'"
                         class="relative w-full sm:max-w-xl md:max-w-2xl h-[75dvh] max-h-[100dvh] sm:h-auto sm:max-h-[85vh] flex flex-col bg-white shadow-2xl ring-1 ring-slate-900/10 overflow-hidden">

                        <template x-if="selected">
                            <div class="flex flex-col min-h-0 flex-1">

                                {{-- Header Modal Biru: Drag Handle (tarik naik/turun di mobile), Nama Event, Nama Kursus, Deskripsi & Close --}}
                                <div class="bg-[#13416B] text-white shrink-0 touch-none sm:touch-auto select-none sm:select-auto cursor-grab active:cursor-grabbing sm:cursor-default"
                                     @touchstart.passive="startSheetDrag($event)"
                                     @touchmove="moveSheetDrag($event)"
                                     @touchend="endSheetDrag()"
                                     @touchcancel="endSheetDrag()"
                                     @mousedown="startSheetDrag($event)">
                                    {{-- Drag handle bar untuk mobile --}}
                                    <div class="sm:hidden pt-2.5 pb-1.5 flex justify-center">
                                        <div class="w-12 h-1.5 bg-white/40 rounded-full"></div>
                                    </div>

                                    <div class="px-4 sm:px-6 pt-3 sm:pt-5 pb-5 sm:pb-6">
                                        <div class="flex items-start justify-between gap-3 sm:gap-4">
                                            <div class="flex-1 min-w-0">
                                                <template x-if="selected.isEvent && selected.bimtekBatchName">
                                                    <div class="flex items-center gap-2 text-xs sm:text-sm mb-1 sm:mb-1.5">
                                                        <span class="font-semibold text-sky-200 tracking-wide truncate" :title="selected.bimtekBatchName" x-text="selected.bimtekBatchName"></span>
                                                    </div>
                                                </template>

                                                <h3 id="enroll-title" class="text-base sm:text-lg font-bold text-white leading-snug line-clamp-3"
                                                    :title="selected.name" x-text="selected.name"></h3>
                                            </div>
                                            <button type="button" x-ref="detailCloseBtn" @click="close()" aria-label="Tutup"
                                                    class="shrink-0 w-11 h-11 -mr-2 -mt-1.5 rounded-md flex items-center justify-center text-white/80 hover:text-white hover:bg-white/10 transition-colors cursor-pointer">
                                                <i class="fas fa-times text-base" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <template x-if="selected.isEvent && selected.timelineSteps && selected.timelineSteps.length > 0">
                                    <div class="bg-white border-b border-slate-200 px-4 sm:px-6 pt-1 sm:pt-2 shrink-0" role="tablist">
                                        <div class="flex items-center gap-4 sm:gap-6 -mb-px">
                                            <button type="button"
                                                    role="tab"
                                                    :aria-selected="activeTab === 'timeline'"
                                                    @click="setTab('timeline')"
                                                    class="relative min-h-[44px] py-2.5 sm:py-3.5 text-xs sm:text-sm border-b-2 transition-colors inline-flex items-center cursor-pointer"
                                                    :class="activeTab === 'timeline'
                                                        ? 'border-[#13416B] text-[#13416B] font-bold'
                                                        : 'border-transparent text-slate-600 hover:text-slate-800 hover:border-slate-300 font-semibold'">
                                                <span>Timeline &amp; Jadwal</span>
                                            </button>

                                            <button type="button"
                                                    role="tab"
                                                    :aria-selected="activeTab === 'curriculum'"
                                                    @click="setTab('curriculum')"
                                                    class="relative min-h-[44px] py-2.5 sm:py-3.5 text-xs sm:text-sm border-b-2 transition-colors inline-flex items-center cursor-pointer"
                                                    :class="activeTab === 'curriculum'
                                                        ? 'border-[#13416B] text-[#13416B] font-bold'
                                                        : 'border-transparent text-slate-600 hover:text-slate-800 hover:border-slate-300 font-semibold'">
                                                <span>Struktur Kurikulum</span>
                                            </button>
                                        </div>
                                    </div>
                                </template>

                                <div x-ref="modalBody" @scroll.passive="updateTimelineProgress()" class="flex-1 min-h-0 overflow-y-auto overscroll-contain px-4 sm:px-6 py-4 sm:py-5 custom-scrollbar bg-slate-50/40">

                                    <template x-if="selected && selected.isEvent && selected.timelineSteps && activeTab === 'timeline'">
                                        <div class="space-y-3.5 sm:space-y-4">
                                            {{-- Banner Notifikasi Jika Pendaftaran Gelombang Ini Ditutup (Kuota Penuh atau Sedang Berlangsung) --}}
                                            <template x-if="!selected.isEnrolledInThisBimtek && (!selected.isRegistrationOpen || selected.isQuotaFull || selected.bimtekStatus !== 'open_registration')">
                                                <div class="p-3 sm:p-3.5 rounded-md border flex items-start gap-2.5 shadow-2xs"
                                                     :class="selected.isQuotaFull && selected.bimtekStatus === 'open_registration'
                                                         ? 'bg-rose-50 border-rose-200/90 text-rose-900'
                                                         : 'bg-amber-50 border-amber-200/90 text-amber-900'">
                                                    <div class="w-7 h-7 rounded-md border flex items-center justify-center shrink-0 mt-0.5"
                                                         :class="selected.isQuotaFull && selected.bimtekStatus === 'open_registration'
                                                             ? 'bg-rose-100/80 border-rose-200 text-rose-700'
                                                             : 'bg-amber-100/80 border-amber-200 text-amber-700'">
                                                        <i class="text-xs" aria-hidden="true" :class="selected.isQuotaFull && selected.bimtekStatus === 'open_registration' ? 'fas fa-lock' : 'fas fa-calendar-times'"></i>
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <h5 class="text-xs sm:text-sm font-bold mb-0.5"
                                                            x-text="selected.isQuotaFull && selected.bimtekStatus === 'open_registration'
                                                                ? 'Pendaftaran Ditutup · Kuota Terpenuhi'
                                                                : 'Pendaftaran Gelombang Ini Telah Ditutup'"></h5>
                                                        <p class="text-xs leading-relaxed opacity-90"
                                                           x-text="selected.isQuotaFull && selected.bimtekStatus === 'open_registration'
                                                               ? 'Kuota peserta gelombang ini telah penuh sehingga pendaftaran ditutup otomatis. Silakan nantikan gelombang berikutnya.'
                                                               : 'Pelatihan sedang berlangsung atau masa pendaftaran telah berakhir. Anda dapat mengikuti gelombang berikutnya.'"></p>
                                                    </div>
                                                </div>
                                            </template>

                                            {{-- Stepper 3 Tahap Beralur (Garis Timeline Berwarna Mengikuti Scroll) --}}
                                            <div class="relative pl-8 sm:pl-10 space-y-3.5 sm:space-y-4">
                                                {{-- Track Garis Timeline + Fill Berwarna Dinamis --}}
                                                <div class="absolute left-[11px] sm:left-[13px] top-4 bottom-4 w-0.5 bg-slate-200 rounded-full overflow-hidden pointer-events-none z-0">
                                                    <div class="w-full bg-gradient-to-b from-[#0B5CFF] via-[#13416B] to-[#547996] rounded-full transition-[height] duration-100 ease-out will-change-[height]"
                                                         :style="'height: ' + timelineFillPct + '%'"></div>
                                                </div>

                                                <template x-for="(step, idx) in selected.timelineSteps" :key="idx">
                                                    <div class="relative">
                                                        {{-- Dot / Icon Step --}}
                                                        <div class="absolute z-10 -left-8 sm:-left-10 top-3.5 w-6 h-6 sm:w-7 sm:h-7 rounded-full flex items-center justify-center text-xs sm:text-sm font-bold transition-all shadow-2xs"
                                                             :class="{
                                                                 'bg-emerald-700 text-white ring-3 ring-emerald-50': step.status === 'completed' && !(step.step === 1 && selected.isQuotaFull),
                                                                 'bg-rose-600 text-white ring-3 ring-rose-50': step.step === 1 && selected.isQuotaFull,
                                                                 'bg-[#0B5CFF] text-white ring-3 ring-blue-100': step.status === 'active',
                                                                 'bg-white text-slate-600 border-2 border-slate-300': step.status === 'upcoming'
                                                             }">
                                                            <template x-if="step.step === 1 && selected.isQuotaFull">
                                                                <i class="fas fa-lock text-[10px] sm:text-xs" aria-hidden="true"></i>
                                                            </template>
                                                            <template x-if="!(step.step === 1 && selected.isQuotaFull) && step.status === 'completed'">
                                                                <i class="fas fa-check text-[10px] sm:text-xs" aria-hidden="true"></i>
                                                            </template>
                                                            <template x-if="!(step.step === 1 && selected.isQuotaFull) && step.status !== 'completed'">
                                                                <span x-text="step.step"></span>
                                                            </template>
                                                        </div>

                                                        {{-- Card Timeline Beralur --}}
                                                        <div class="p-3.5 sm:p-4 rounded-md border transition-all"
                                                             :class="{
                                                                 'bg-white border-[#0B5CFF]/35 shadow-xs': step.status === 'active',
                                                                 'bg-slate-50/80 border-slate-200/80': step.status === 'completed',
                                                                 'bg-white border-slate-200/70': step.status === 'upcoming'
                                                             }">
                                                            <div class="font-bold text-sm sm:text-base text-slate-800 leading-snug" x-text="step.title"></div>

                                                            <dl class="mt-2.5 space-y-1.5 text-xs sm:text-sm">
                                                                <div class="flex items-baseline gap-2">
                                                                    <dt class="w-24 sm:w-28 shrink-0 text-slate-500">Jadwal</dt>
                                                                    <dd class="font-semibold text-slate-800 min-w-0" x-text="step.date_range"></dd>
                                                                </div>

                                                                <template x-if="step.step === 1">
                                                                    <div class="flex items-baseline gap-2">
                                                                        <dt class="w-24 sm:w-28 shrink-0 text-slate-500">Kuota</dt>
                                                                        <dd class="font-semibold min-w-0"
                                                                            :class="selected.isQuotaFull ? 'text-rose-600' : 'text-slate-800'">
                                                                            <template x-if="selected.bimtekQuota > 0">
                                                                                <span x-text="selected.isQuotaFull
                                                                                    ? 'Penuh (' + selected.bimtekParticipants + '/' + selected.bimtekQuota + ' Peserta)'
                                                                                    : selected.bimtekParticipants + ' / ' + selected.bimtekQuota + ' Peserta'"></span>
                                                                            </template>
                                                                            <template x-if="selected.bimtekQuota <= 0">
                                                                                <span x-text="'Tanpa Batas (' + (selected.bimtekParticipants || 0) + ' terdaftar)'"></span>
                                                                            </template>
                                                                        </dd>
                                                                    </div>
                                                                </template>

                                                                <template x-if="step.step === 2">
                                                                    <div class="pt-0.5">
                                                                        <dt class="text-slate-500 mb-1.5">Sesi Zoom</dt>
                                                                        <dd class="pl-6 sm:pl-7 mb-1">
                                                                            <template x-if="step.zoom_sessions && step.zoom_sessions.length > 0">
                                                                                <ul class="space-y-1.5 list-disc pl-4 marker:text-slate-400">
                                                                                    <template x-for="zs in step.zoom_sessions" :key="zs.number">
                                                                                        <li>
                                                                                            <span class="font-medium text-slate-500" x-text="zs.label + ':'"></span>
                                                                                            <span class="font-semibold text-[#13416B] ml-1" x-text="zs.schedule"></span>
                                                                                        </li>
                                                                                    </template>
                                                                                </ul>
                                                                            </template>
                                                                            <template x-if="!step.zoom_sessions || step.zoom_sessions.length === 0">
                                                                                <span class="font-semibold text-[#13416B]" x-text="step.zoom_time || (selected.bimtekExecutionLabel || 'Daring (Zoom)')"></span>
                                                                            </template>
                                                                        </dd>
                                                                    </div>
                                                                </template>

                                                                <template x-if="step.step === 3">
                                                                    <div class="flex items-baseline gap-2">
                                                                        <dt class="w-24 sm:w-28 shrink-0 text-slate-500">Kegiatan</dt>
                                                                        <dd class="font-semibold text-slate-800 min-w-0">Evaluasi Akhir &amp; Evaluasi Narasumber</dd>
                                                                    </div>
                                                                </template>
                                                            </dl>

                                                            <template x-if="step.step === 1 && selected.bimtekQuota > 0 && (selected.isRegistrationOpen || selected.isQuotaFull)">
                                                                <div class="mt-3 pt-2.5 border-t border-slate-100">
                                                                    <div class="flex items-center justify-between gap-2 text-xs mb-1.5">
                                                                        <span class="font-semibold"
                                                                              :class="selected.isQuotaFull ? 'text-rose-600' : 'text-slate-600'"
                                                                              x-text="selected.isQuotaFull ? 'Kuota Terpenuhi' : 'Keterisian Kuota'"></span>
                                                                        <span class="font-bold tabular-nums"
                                                                              :class="selected.isQuotaFull ? 'text-rose-600' : (selected.bimtekQuotaPct >= 85 ? 'text-amber-700' : 'text-[#0B5CFF]')"
                                                                              x-text="selected.bimtekQuotaPct + '%'"></span>
                                                                    </div>
                                                                    <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                                                        <div class="h-full rounded-full transition-all duration-300"
                                                                             :class="selected.isQuotaFull ? 'bg-rose-500' : (selected.bimtekQuotaPct >= 85 ? 'bg-amber-500' : 'bg-[#0B5CFF]')"
                                                                             :style="'width: ' + selected.bimtekQuotaPct + '%'"></div>
                                                                    </div>
                                                                </div>
                                                            </template>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </template>

                                    <template x-if="activeTab === 'curriculum' || !(selected && selected.isEvent && selected.timelineSteps && selected.timelineSteps.length > 0)">
                                        <div class="space-y-4">
                                            <template x-if="selected && selected.description">
                                                <div class="pb-3.5 border-b border-slate-200/80">
                                                    <h4 class="text-xs sm:text-sm font-bold text-slate-800 mb-1">Deskripsi</h4>
                                                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed" x-text="selected.description"></p>
                                                </div>
                                            </template>

                                            <div class="space-y-2.5">
                                                <template x-for="(section, i) in selected.sections" :key="i">
                                                    <div class="bg-white rounded-md border transition-all duration-200 overflow-hidden"
                                                         :class="isExpanded(i) ? 'border-slate-300 shadow-xs' : 'border-slate-200/80 hover:border-slate-300'">

                                                        <button type="button"
                                                                @click="toggleSection(i)"
                                                                class="w-full flex items-center gap-3 px-3.5 sm:px-4 py-3 text-left transition-colors cursor-pointer select-none"
                                                                :class="isExpanded(i) ? 'bg-slate-50/70' : 'hover:bg-slate-50/40'"
                                                                :aria-expanded="isExpanded(i)">

                                                            <span class="shrink-0 w-6 h-6 sm:w-7 sm:h-7 rounded-full text-xs sm:text-sm font-semibold flex items-center justify-center transition-colors"
                                                                  :class="isExpanded(i) ? 'bg-[#0B5CFF] text-white shadow-xs' : 'bg-slate-100 text-slate-600'"
                                                                  x-text="i + 1"></span>

                                                            <span class="flex-1 min-w-0 text-sm sm:text-base font-semibold text-slate-800 leading-snug line-clamp-2 wrap-break-word"
                                                                  :title="section.name"
                                                                  x-text="section.name"></span>

                                                            <div class="shrink-0 flex items-center gap-2">
                                                                <span class="text-xs sm:text-[13px] font-medium text-slate-500"
                                                                      x-text="section.contents.length + ' materi'"></span>
                                                                <i class="fas fa-chevron-down text-xs text-slate-500 transition-transform duration-200"
                                                                   aria-hidden="true"
                                                                   :class="{ 'rotate-180 text-slate-700': isExpanded(i) }"></i>
                                                            </div>
                                                        </button>

                                                        <div x-show="isExpanded(i)"
                                                             x-collapse
                                                             x-cloak
                                                             class="border-t border-slate-100 divide-y divide-slate-100 bg-slate-50/50">

                                                            <!-- Daftar Materi Konten -->
                                                            <template x-for="(content, j) in section.contents" :key="j">
                                                                <div class="flex items-start gap-2 pl-9 sm:pl-12 pr-3.5 sm:pr-4 py-2.5 text-xs sm:text-sm">
                                                                    <span class="font-semibold text-slate-500 shrink-0 leading-snug"
                                                                          x-text="(content.letter || topicLetter(j)) + '.'">
                                                                    </span>

                                                                    <span class="flex-1 min-w-0 font-medium text-slate-700 leading-snug line-clamp-2 wrap-break-word"
                                                                          :title="content.name"
                                                                          x-text="content.name"></span>
                                                                </div>
                                                            </template>

                                                            <div x-show="section.contents.length === 0" class="py-3 text-center text-xs sm:text-sm italic text-slate-600">
                                                                Belum ada topik materi pada bagian ini.
                                                            </div>
                                                        </div>
                                                    </div>
                                                </template>

                                                <div x-show="selected.sections.length === 0" class="py-10 text-center bg-white rounded-md border border-dashed border-slate-200">
                                                    <div class="w-11 h-11 mx-auto mb-2.5 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center" aria-hidden="true">
                                                        <i class="fas fa-book-open text-base"></i>
                                                    </div>
                                                    <p class="text-sm sm:text-base font-semibold text-slate-700">Kurikulum Belum Tersedia</p>
                                                    <p class="text-xs sm:text-sm text-slate-600 mt-1">Materi untuk kursus ini sedang dalam tahap penyusunan.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                <div class="px-4 sm:px-6 py-3 sm:py-4 border-t border-slate-100 bg-white shrink-0">
                                    <template x-if="selected.isEvent && !selected.isEnrolledInThisBimtek && (!selected.isRegistrationOpen || selected.isQuotaFull || selected.bimtekStatus !== 'open_registration')">
                                        <div class="flex items-center justify-end w-full">
                                            <button type="button" disabled
                                                    class="min-h-[44px] px-4 py-2 sm:py-2.5 text-sm sm:text-[15px] font-semibold rounded-md text-slate-600 bg-slate-100 border border-slate-200 cursor-not-allowed inline-flex items-center justify-center gap-1.5 shadow-none">
                                                <i class="fas fa-lock text-xs" aria-hidden="true"></i>
                                                <span class="truncate" x-text="selected.isQuotaFull && selected.bimtekStatus === 'open_registration' ? 'Pendaftaran Ditutup (Kuota Penuh)' : 'Pendaftaran Ditutup'"></span>
                                            </button>
                                        </div>
                                    </template>

                                    <template x-if="selected.isEvent && selected.isEnrolledInThisBimtek">
                                        <div class="flex items-center justify-between gap-3">
                                            <div class="min-w-0 flex-1 text-xs sm:text-[15px] text-emerald-700 font-semibold text-left flex items-center justify-start gap-1.5 leading-snug">
                                                <i class="fas fa-check-circle text-emerald-700 shrink-0" aria-hidden="true"></i>
                                                <span>Anda telah terdaftar pada gelombang ini.</span>
                                            </div>
                                            <div class="flex items-center justify-end shrink-0">
                                                <a :href="selected.myCourseUrl"
                                                   class="min-h-[44px] px-4 sm:px-5 py-2 sm:py-2.5 text-sm sm:text-[15px] font-semibold rounded-md text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition-all inline-flex items-center justify-center gap-1.5 text-center whitespace-nowrap">
                                                    <span>Masuk Pelatihan</span>
                                                    <i class="fas fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </template>

                                    <template x-if="(!selected.isEvent) || (selected.isEvent && !selected.isEnrolledInThisBimtek && selected.isRegistrationOpen && !selected.isQuotaFull && selected.bimtekStatus === 'open_registration')">
                                        <div class="flex items-center justify-end w-full">
                                            <button type="button" @click="openConfirmFromDetail()"
                                                    class="min-h-[44px] px-4 sm:px-5 py-2 sm:py-2.5 text-sm sm:text-[15px] font-semibold rounded-md text-white bg-[#0B5CFF] hover:bg-[#094EE0] shadow-sm transition-all inline-flex items-center justify-center gap-1.5 text-center whitespace-nowrap cursor-pointer">
                                                <span>Daftar</span>
                                                <i class="fas fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div x-show="confirmOpen" x-cloak style="display: none;"
                     class="fixed inset-0 z-[60] flex items-center justify-center p-3 sm:p-4"
                     role="alertdialog" aria-modal="true" aria-labelledby="confirm-title">

                    <div x-show="confirmOpen"
                         x-transition.opacity.duration.200ms
                         @click="cancelConfirm()"
                         class="absolute inset-0 bg-slate-900/60"></div>

                    <div x-show="confirmOpen"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="relative w-full max-w-sm sm:max-w-md max-h-[90dvh] overflow-y-auto bg-white rounded-md shadow-2xl p-4 sm:p-6 text-center">

                        <template x-if="selected && selected.isEvent">
                            <div>
                                <div class="w-10 h-10 sm:w-11 sm:h-11 mx-auto mb-2.5 sm:mb-3 rounded-full bg-blue-50 text-[#13416B] border border-blue-100 flex items-center justify-center text-base sm:text-lg" aria-hidden="true">
                                    <i class="fas fa-calendar-check"></i>
                                </div>

                                <h3 id="confirm-title" class="text-base sm:text-lg font-extrabold text-slate-800 mb-1">
                                    Daftar ke Pelatihan Ini?
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-3 sm:mb-4">
                                    Anda akan mendaftar ke gelombang pelatihan daring berikut ini.
                                </p>

                                <div class="p-3 sm:p-3.5 rounded-md bg-slate-50 border border-slate-200 text-left text-xs sm:text-sm space-y-2 mb-4">
                                    <div>
                                        <span class="text-[11px] sm:text-xs font-bold text-slate-600 uppercase tracking-wider block">Nama Kegiatan</span>
                                        <p class="font-bold text-slate-900 mt-0.5 line-clamp-3 leading-snug" :title="selected.name" x-text="selected.name"></p>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-200/80">
                                        <div>
                                            <span class="text-[11px] sm:text-xs font-bold text-slate-600 uppercase tracking-wider block">Gelombang</span>
                                            <p class="font-bold text-[#13416B] mt-0.5 line-clamp-2 leading-snug" :title="selected.bimtekBatchName" x-text="selected.bimtekBatchName"></p>
                                        </div>
                                        <div>
                                            <span class="text-[11px] sm:text-xs font-bold text-slate-600 uppercase tracking-wider block">Kuota</span>
                                            <p class="font-bold text-slate-800 mt-0.5" x-text="selected.bimtekQuota > 0 ? selected.bimtekQuota + ' Peserta' : 'Tanpa Batasan'"></p>
                                        </div>
                                    </div>
                                    <div class="pt-2 border-t border-slate-200/80">
                                        <span class="text-[11px] sm:text-xs font-bold text-slate-600 uppercase tracking-wider block">Jadwal Pelaksanaan</span>
                                        <p class="font-semibold text-slate-800 mt-0.5 leading-snug">
                                            <span x-text="selected.bimtekDates"></span> (<span x-text="selected.bimtekTime"></span>)
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <template x-if="selected && !selected.isEvent">
                            <div>
                                <div class="w-10 h-10 sm:w-11 sm:h-11 mx-auto mb-2.5 sm:mb-3 rounded-full bg-amber-50 text-amber-700 border border-amber-100 flex items-center justify-center text-base sm:text-lg" aria-hidden="true">
                                    <i class="fas fa-question"></i>
                                </div>

                                <h3 id="confirm-title" class="text-base sm:text-lg font-bold text-slate-800 mb-1">Daftar ke kursus ini?</h3>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-4">
                                    Anda akan mendaftar ke
                                    <span class="font-semibold text-slate-800" x-text="selected ? selected.name : ''"></span>
                                    dan kursus ini akan langsung masuk ke daftar Kursus Saya.
                                </p>
                            </div>
                        </template>

                        <template x-if="selected">
                            <form :action="selected.enrollUrl" method="POST" @submit="submitting = true">
                                @csrf
                                <input type="hidden" name="bimtek_event_id" :value="selected.bimtekId">
                                <div class="grid grid-cols-2 gap-2">
                                    <button type="button" x-ref="confirmCancelBtn" @click="cancelConfirm()" :disabled="submitting"
                                            class="min-h-[44px] px-3 sm:px-4 py-2 sm:py-2.5 text-xs sm:text-sm font-semibold rounded-md text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 transition-colors disabled:opacity-50 cursor-pointer">
                                        Batal
                                    </button>
                                    <button type="submit" :disabled="submitting"
                                            class="min-h-[44px] px-3 sm:px-4 py-2 sm:py-2.5 text-xs sm:text-sm font-semibold rounded-md text-white bg-[#0B5CFF] hover:bg-[#094EE0] shadow-sm transition-colors inline-flex items-center justify-center gap-1.5 disabled:opacity-70 disabled:cursor-not-allowed cursor-pointer">
                                        <svg x-show="submitting" class="animate-spin w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                        </svg>
                                        <span x-text="submitting ? 'Mendaftarkan...' : 'Ya, Daftar'"></span>
                                    </button>
                                </div>
                            </form>
                        </template>

                        <div x-show="!open && !submitting" class="mt-3 pt-3 border-t border-slate-100">
                            <button type="button" @click="openFromConfirm()"
                                    class="min-h-[44px] px-3 inline-flex items-center justify-center gap-1.5 text-xs sm:text-sm font-semibold text-[#13416B] hover:underline cursor-pointer">
                                <i class="fas fa-list-ul text-[11px] sm:text-xs" aria-hidden="true"></i> Lihat detail dulu
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-dashboard::layouts.dashboard>