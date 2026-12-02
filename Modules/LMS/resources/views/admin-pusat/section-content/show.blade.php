<x-dashboard::layouts.dashboard title="Preview Materi: {{ $content->name }}">
    <div class="p-2 sm:p-5 max-w-full mx-auto">

        <!-- Breadcrumb Navigation -->
        <nav class="flex mb-3.5 sm:mb-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 sm:space-x-3 flex-wrap">
                <li>
                    <div class="flex items-center">
                        <a href="{{ route('admin-pusat.management-course.courses.show', $course->slug) }}"
                            class="ml-1 text-sm font-medium text-slate-500 hover:text-[#13416B] transition-colors md:ml-2">
                            {{ Str::limit($course->name, 40) }}
                        </a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-slate-300 text-xs mx-1"></i>
                        <span class="ml-1 text-sm font-bold text-slate-800 md:ml-2">{{ $content->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <!-- Header Preview -->
            <div class="px-5 py-4 sm:px-8 sm:py-5 border-b border-slate-100 bg-slate-50 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <div>
                    <span class="inline-block px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-widest text-[#13416B] bg-[#13416B]/10 rounded-md">
                        Preview Materi
                    </span>
                </div>
                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <a href="{{ route('admin-pusat.management-course.course-sections-contents.edit', [$content->id, 'course_slug' => $course->slug]) }}"
                        class="flex-1 sm:flex-none text-center px-5 py-2 text-xs sm:text-sm font-bold text-white bg-[#13416B] rounded-xl hover:bg-[#0f3354] transition-all shadow-sm">
                        <i class="fas fa-edit mr-1"></i> Edit Materi
                    </a>
                </div>
            </div>

            <!-- Kolom Baca Terpusat (Selaras Halaman Peserta) -->
            <div class="w-full max-w-4xl mx-auto px-5 py-6 sm:px-8 sm:py-9 lg:px-12 lg:py-11">
                <div class="border-b border-slate-100 pb-4 mb-5">
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-medium tracking-wide text-slate-900 leading-snug sm:leading-tight"
                        style="font-family: 'Oswald', sans-serif;">
                        {{ $content->name }}
                    </h1>
                </div>

                <!-- Bagian Konten Teks & Media (Rich Text) -->
                @if (!empty($content->content_text))
                    <div class="prose prose-slate max-w-none mb-4 text-slate-700 quill-content-render reader-font-normal reader-leading-1-5 reader-font-sans">
                        {!! $content->content_text !!}
                    </div>
                @endif

                <!-- Bagian Referensi & Bahan Bacaan (Bergaya Jurnal, Selaras Halaman Peserta) -->
                @php
                    $allDocs = $content->all_documents;
                    $allLibs = $content->all_libraries;
                    $hasDoc = $allDocs->isNotEmpty();
                    $hasLibrary = $allLibs->isNotEmpty();
                @endphp

                @if ($hasDoc || $hasLibrary)
                    @php $refNumber = 1; @endphp
                    <section class="{{ !empty($content->content_text) ? 'mt-8 pt-6 border-t border-slate-200' : '' }}">
                        <h3 class="text-sm sm:text-base font-bold text-slate-800 tracking-tight mb-3.5">
                            Referensi &amp; Bahan Bacaan
                        </h3>

                        <ol class="space-y-2.5 text-[13px] sm:text-sm leading-relaxed text-slate-600">
                            @if ($hasDoc)
                                @foreach ($allDocs as $doc)
                                    @php
                                        $docUrl = $doc->file_url ?? (filter_var($doc->file_path, FILTER_VALIDATE_URL) ? $doc->file_path : asset('storage/' . $doc->file_path));
                                        $docName = $doc->file_name ?? basename($doc->file_path);
                                        $docTitle = pathinfo($docName, PATHINFO_FILENAME);
                                    @endphp
                                    <li class="flex items-baseline gap-2.5 sm:gap-3">
                                        <span class="text-xs sm:text-[13px] text-slate-400 tabular-nums shrink-0 select-none">[{{ $refNumber++ }}]</span>
                                        <div class="min-w-0 flex-1 break-words">
                                            <span>Kementerian Ketenagakerjaan RI.</span>
                                            <span class="italic text-slate-700">{{ $docTitle }}</span>.
                                            <a href="{{ $docUrl }}" target="_blank" download
                                                class="inline-flex items-center gap-1 ml-1 text-blue-600 hover:text-blue-700 underline underline-offset-4 decoration-blue-600/40 hover:decoration-blue-700 transition-colors"
                                                title="Unduh {{ $docName }}">
                                                <span>Unduh</span>
                                            </a>
                                        </div>
                                    </li>
                                @endforeach
                            @endif

                            @if ($hasLibrary)
                                @foreach ($allLibs as $lib)
                                    @php
                                        $libUrl = route('user.library.index', ['open' => $lib->id]);
                                    @endphp
                                    <li class="flex items-baseline gap-2.5 sm:gap-3">
                                        <span class="text-xs sm:text-[13px] text-slate-400 tabular-nums shrink-0 select-none">[{{ $refNumber++ }}]</span>
                                        <div class="min-w-0 flex-1 break-words">
                                            <span>Perpustakaan Digital SIRENATA.</span>
                                            <span class="italic text-slate-700">{{ $lib->title }}</span>.
                                            <a href="{{ $libUrl }}" target="_blank"
                                                class="inline-flex items-center gap-1 ml-1 text-blue-600 hover:text-blue-700 underline underline-offset-4 decoration-blue-600/40 hover:decoration-blue-700 transition-colors"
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

                <!-- State Kosong -->
                @if (empty($content->content_text) && !$hasDoc && !$hasLibrary)
                    <div class="text-center py-16 px-4 bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200">
                        <div class="w-20 h-20 bg-white shadow-sm border border-slate-100 rounded-full flex items-center justify-center mx-auto mb-5">
                            <i class="fas fa-box-open text-3xl text-slate-300"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Konten Kosong</h3>
                        <p class="text-sm text-slate-500 mt-2 max-w-sm mx-auto">Materi ini belum memiliki teks, video, gambar, maupun referensi berkas/pustaka. Silakan edit untuk melengkapinya.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/github-dark.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css" />
    <style>
        @include('lms::partials.quill-content-style')
        @include('lms::partials.reader-styles')
    </style>
    @endpush

    @push('scripts')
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
    @endpush
</x-dashboard::layouts.dashboard>
