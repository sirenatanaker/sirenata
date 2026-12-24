<style>
    /* Kustomisasi Sienna Accessibility Widget: rapi, datar, aksesibel, selaras dengan SIRENATA */
    body .asw-widget,
    body .asw-menu {
        --asw-primary: #13416B !important;
    }

    body .asw-menu-btn {
        --asw-btn-size: 44px !important;
        --asw-icon-size: 22px !important;
        right: 20px !important;
        left: auto !important;
        bottom: 20px !important;
        border-radius: 12px !important;
        background-color: #13416B !important;
        border: 1px solid rgba(255, 255, 255, 0.22) !important;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.14) !important;
        transition: bottom 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease !important;
    }

    body .asw-menu-btn:hover {
        background-color: #0F3558 !important;
        transform: none !important;
    }

    body .asw-menu-btn:focus-visible {
        outline: 2px solid #0B5CFF !important;
        outline-offset: 2px !important;
    }

    html.sirenata-scroll-top-visible body .asw-menu-btn {
        bottom: 74px !important;
    }
</style>

<div x-data="{
        showScrollTop: false,
        updateScroll() {
            this.showScrollTop = (window.pageYOffset > 400);
            document.documentElement.classList.toggle('sirenata-scroll-top-visible', this.showScrollTop);
        }
    }"
    x-init="updateScroll()"
    @scroll.window.passive="updateScroll()"
    class="fixed bottom-5 right-5 z-50">
    <button type="button"
        x-show="showScrollTop"
        x-cloak
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        aria-label="Kembali ke atas"
        title="Kembali ke atas"
        class="w-11 h-11 flex items-center justify-center bg-white text-[#13416B] rounded-xl border border-slate-300 shadow-sm hover:border-[#13416B] hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B5CFF]/50 focus-visible:ring-offset-2 transition-colors cursor-pointer">
        <i class="fas fa-arrow-up text-sm" aria-hidden="true"></i>
    </button>
</div>

@push('scripts')
    {{-- Sienna Accessibility Widget (Open-Source MIT: github.com/bennyluk/Sienna-Accessibility-Widget) --}}
    <script src="https://cdn.jsdelivr.net/npm/sienna-accessibility@latest/dist/sienna-accessibility.umd.js"
        data-asw-lang="id"
        data-asw-position="bottom-right"
        data-asw-offset="20,20"
        defer></script>
@endpush
