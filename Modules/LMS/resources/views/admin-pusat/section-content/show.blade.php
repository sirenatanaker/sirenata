<x-dashboard::layouts.dashboard title="Pratinjau Materi: {{ $content->name }}">
    @push('styles')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/github-dark.min.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css" />
        <style>
            @include('lms::partials.quill-content-style')
            @include('lms::partials.reader-styles')
        </style>
    @endpush

    <div class="px-0 py-2 sm:px-8 sm:py-6 lg:px-10 xl:px-12 max-w-full mx-auto">

        {{-- Breadcrumb --}}
        <nav class="flex items-center justify-between gap-3 mb-3 sm:mb-4 mt-0 sm:mt-2 px-4 sm:px-0" aria-label="Breadcrumb">
            <ol class="flex items-center flex-wrap gap-y-1 gap-x-1.5 sm:gap-x-2 min-w-0 max-w-full text-xs sm:text-sm">
                <li class="shrink-0">
                    <a href="{{ route('admin-pusat.management-course.courses.index') }}"
                        class="inline-flex items-center min-h-[40px] py-1.5 font-medium text-slate-500 hover:text-[#13416B] transition-colors whitespace-nowrap">
                        Master Kursus
                    </a>
                </li>
                <li class="min-w-0">
                    <div class="flex items-center gap-1.5 sm:gap-2 min-w-0">
                        <i class="fas fa-chevron-right text-slate-400 text-[9px] shrink-0" aria-hidden="true"></i>
                        <a href="{{ route('admin-pusat.management-course.courses.show', $course->slug) }}"
                            class="inline-flex items-center min-h-[40px] py-1.5 font-medium text-slate-600 hover:text-[#13416B] transition-colors min-w-0">
                            <span class="block truncate max-w-[160px] sm:max-w-[260px]">{{ $course->name }}</span>
                        </a>
                    </div>
                </li>
                <li class="min-w-0">
                    <div class="flex items-center gap-1.5 sm:gap-2 min-w-0">
                        <i class="fas fa-chevron-right text-slate-400 text-[9px] shrink-0" aria-hidden="true"></i>
                        <span class="block font-semibold text-slate-900 truncate max-w-[180px] sm:max-w-[320px]" aria-current="page">
                            {{ $content->name }}
                        </span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="bg-white rounded-none sm:rounded-xl border-y border-x-0 sm:border border-slate-200 overflow-hidden">
            {{-- Toolbar Pratinjau --}}
            <div class="px-5 py-4 sm:px-8 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <span class="text-xs sm:text-sm font-semibold text-slate-600">
                    Pratinjau Tampilan Materi Peserta
                </span>
                <div class="flex items-center gap-2.5 w-full sm:w-auto">
                    <a href="{{ route('admin-pusat.management-course.courses.show', $course->slug) }}"
                        class="flex-1 sm:flex-none inline-flex items-center justify-center min-h-[40px] px-4 py-2 text-xs sm:text-sm font-semibold text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors">
                        Kembali
                    </a>
                    <a href="{{ route('admin-pusat.management-course.course-sections-contents.edit', [$content->id, 'course_slug' => $course->slug]) }}"
                        class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 min-h-[40px] px-5 py-2 text-xs sm:text-sm font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] rounded-lg transition-colors">
                        <i class="far fa-pen-to-square text-xs" aria-hidden="true"></i>
                        <span>Edit Materi</span>
                    </a>
                </div>
            </div>

            {{-- Kolom Baca Terpusat (Selaras Halaman Peserta) --}}
            <div class="w-full max-w-4xl mx-auto px-5 py-6 sm:px-8 sm:py-9 lg:px-12 lg:py-11">
                <header class="border-b border-slate-200 pb-4 mb-6">
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-medium tracking-wide text-slate-900 leading-snug"
                        style="font-family: 'Oswald', sans-serif;">
                        {{ $content->name }}
                    </h1>
                </header>

                {{-- Isi Materi (Rich Text) --}}
                @if (!empty($content->content_text))
                    <div class="prose prose-slate max-w-none mb-4 text-slate-700 quill-content-render reader-font-normal reader-leading-1-5 reader-font-sans">
                        {!! $content->content_text !!}
                    </div>
                @endif

                {{-- Referensi & Bahan Bacaan --}}
                @php
                    $allDocs = $content->all_documents;
                    $allLibs = $content->all_libraries;
                    $hasDoc = $allDocs->isNotEmpty();
                    $hasLibrary = $allLibs->isNotEmpty();
                @endphp

                @if ($hasDoc || $hasLibrary)
                    @php $refNumber = 1; @endphp
                    <section class="{{ !empty($content->content_text) ? 'mt-8 pt-6 border-t border-slate-200' : '' }}">
                        <h2 class="text-sm sm:text-base font-bold text-slate-900 mb-3.5">
                            Referensi &amp; Bahan Bacaan
                        </h2>

                        <ol class="space-y-2.5 text-xs sm:text-sm leading-relaxed text-slate-600">
                            @if ($hasDoc)
                                @foreach ($allDocs as $doc)
                                    @php
                                        $docUrl = $doc->file_url ?? (filter_var($doc->file_path, FILTER_VALIDATE_URL) ? $doc->file_path : asset('storage/' . $doc->file_path));
                                        $docName = $doc->file_name ?? basename($doc->file_path);
                                        $docTitle = pathinfo($docName, PATHINFO_FILENAME);
                                    @endphp
                                    <li class="flex items-baseline gap-2.5 sm:gap-3">
                                        <span class="text-xs text-slate-400 tabular-nums shrink-0 select-none">[{{ $refNumber++ }}]</span>
                                        <div class="min-w-0 flex-1 break-words">
                                            <span>Kementerian Ketenagakerjaan RI.</span>
                                            <span class="italic text-slate-700">{{ $docTitle }}</span>.
                                            <a href="{{ $docUrl }}" target="_blank" download
                                                class="inline-flex items-center gap-1 ml-1 text-[#13416B] hover:text-[#0B5CFF] underline underline-offset-4 decoration-[#13416B]/40 hover:decoration-[#0B5CFF] transition-colors"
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
                                        <span class="text-xs text-slate-400 tabular-nums shrink-0 select-none">[{{ $refNumber++ }}]</span>
                                        <div class="min-w-0 flex-1 break-words">
                                            <span>Perpustakaan Digital SIRENATA.</span>
                                            <span class="italic text-slate-700">{{ $lib->title }}</span>.
                                            <a href="{{ $libUrl }}" target="_blank"
                                                class="inline-flex items-center gap-1 ml-1 text-[#13416B] hover:text-[#0B5CFF] underline underline-offset-4 decoration-[#13416B]/40 hover:decoration-[#0B5CFF] transition-colors"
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
                @if (empty($content->content_text) && !$hasDoc && !$hasLibrary)
                    <div class="text-center py-14 px-6 bg-slate-50/70 rounded-xl border border-slate-200">
                        <i class="far fa-file-lines text-2xl text-slate-300 mb-3 block" aria-hidden="true"></i>
                        <h2 class="text-base font-semibold text-slate-900">Konten materi masih kosong</h2>
                        <p class="text-sm text-slate-600 mt-1.5 max-w-sm mx-auto mb-5">
                            Materi ini belum memiliki teks, video, gambar, maupun referensi berkas atau pustaka.
                        </p>
                        <a href="{{ route('admin-pusat.management-course.course-sections-contents.edit', [$content->id, 'course_slug' => $course->slug]) }}"
                            class="inline-flex items-center gap-2 min-h-[42px] px-5 py-2 text-sm font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] rounded-lg transition-colors">
                            <i class="far fa-pen-to-square text-xs" aria-hidden="true"></i>
                            <span>Lengkapi Materi</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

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
