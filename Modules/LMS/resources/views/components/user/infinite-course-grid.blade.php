@props([
    'courses',
    'hasMore' => false,
    'nextPage' => null,
    'fetchUrl' => null,
])

@php
    $baseUrl = $fetchUrl ?? url()->current();
@endphp

<div
    x-data="{
        hasMore: @js((bool) $hasMore),
        nextPage: @js($nextPage),
        loadingMore: false,
        loadError: false,
        baseUrl: @js($baseUrl),
        observer: null,
        init() {
            this.$nextTick(() => this.setupObserver());
        },
        setupObserver() {
            if (!this.hasMore || !this.$refs.scrollSentinel) return;
            if (this.observer) this.observer.disconnect();
            this.observer = new IntersectionObserver((entries) => {
                if (entries.some((e) => e.isIntersecting)) {
                    this.loadMore();
                }
            }, { rootMargin: '250px 0px' });
            this.observer.observe(this.$refs.scrollSentinel);
        },
        async loadMore() {
            if (this.loadingMore || !this.hasMore || !this.nextPage) return;
            this.loadingMore = true;
            this.loadError = false;
            try {
                const url = new URL(this.baseUrl, window.location.origin);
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

                if (data.html && this.$refs.courseGrid) {
                    this.$refs.courseGrid.insertAdjacentHTML('beforeend', data.html);
                }

                this.hasMore = Boolean(data.hasMore);
                this.nextPage = data.nextPage ?? null;

                if (!this.hasMore && this.observer) {
                    this.observer.disconnect();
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
        }
    }"
>
    @if (!empty($courses) && count($courses) > 0)
        <div class="@container">
            <div x-ref="courseGrid" class="grid grid-cols-2 @[720px]:grid-cols-3 @[1140px]:grid-cols-4 @[1640px]:grid-cols-5 gap-y-8 gap-x-3 sm:gap-6 items-stretch">
                @include('lms::user.course.partials.course-cards', ['courses' => $courses])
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
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="h-3 w-12 bg-slate-200 rounded"></div>
                                        <div class="h-3 w-8 bg-slate-200 rounded"></div>
                                    </div>
                                    <div class="h-1.5 w-full bg-slate-200 rounded-full"></div>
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
        {{ $empty }}
    @endif
</div>
