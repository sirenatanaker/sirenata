<style>
    /* Kustomisasi Sienna Accessibility Widget agar selaras dengan SIRENATA & berada tepat di atas tombol Scroll to Top */
    body .asw-widget,
    body .asw-menu {
        --asw-primary: #13416B !important;
    }

    body .asw-menu-btn {
        --asw-btn-size: 48px !important;
        --asw-icon-size: 26px !important;
        right: 24px !important;
        left: auto !important;
        bottom: 24px !important;
        border: 2px solid rgba(255, 255, 255, 0.25) !important;
        outline: none !important;
        box-shadow: 0 10px 15px -3px rgba(15, 23, 42, 0.25), 0 4px 6px -4px rgba(15, 23, 42, 0.15) !important;
        transition: bottom 0.3s ease, transform 0.2s ease, background-color 0.2s ease !important;
    }

    body .asw-menu-btn:hover {
        background-color: #1e40af !important;
        transform: translateY(-4px) !important;
    }

    html.sirenata-scroll-top-visible body .asw-menu-btn {
        bottom: 84px !important;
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
    class="fixed bottom-6 right-6 z-50">
    <button type="button" x-show="showScrollTop" x-cloak @click="window.scrollTo({top: 0, behavior: 'smooth'})"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-10"
        x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-10"
        aria-label="Kembali ke atas"
        title="Kembali ke atas"
        class="w-12 h-12 flex items-center justify-center bg-[#13416B] text-white rounded-full shadow-lg hover:bg-blue-800 hover:-translate-y-1 transition-all focus:outline-none border-2 border-white/25 cursor-pointer">
        <i class="fas fa-arrow-up"></i>
    </button>
</div>

@push('scripts')
    {{-- Sienna Accessibility Widget (Open-Source MIT: github.com/bennyluk/Sienna-Accessibility-Widget) --}}
    <script src="https://cdn.jsdelivr.net/npm/sienna-accessibility@latest/dist/sienna-accessibility.umd.js"
        data-asw-lang="id"
        data-asw-position="bottom-right"
        data-asw-offset="24,24"
        defer></script>
@endpush
