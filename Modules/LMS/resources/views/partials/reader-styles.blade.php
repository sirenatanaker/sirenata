{{-- CSS Presets untuk Tampilan Baca Materi LMS & Perpustakaan --}}

/* --- 1. Font Size Presets --- */
.reader-font-sm,
.reader-font-sm p,
.reader-font-sm li,
.reader-font-sm span[style*="font-size"]:not(.ql-formula):not(.ql-formula *):not(.katex):not(.katex *) {
    font-size: 0.875rem !important; /* 14px */
}
.reader-font-sm h1 { font-size: 1.5rem !important; }
.reader-font-sm h2 { font-size: 1.25rem !important; }
.reader-font-sm h3 { font-size: 1.125rem !important; }

.reader-font-normal,
.reader-font-normal p,
.reader-font-normal li,
.reader-font-normal span[style*="font-size"]:not(.ql-formula):not(.ql-formula *):not(.katex):not(.katex *) {
    font-size: 1rem !important; /* 16px */
}
.reader-font-normal h1 { font-size: 1.875rem !important; }
.reader-font-normal h2 { font-size: 1.5rem !important; }
.reader-font-normal h3 { font-size: 1.25rem !important; }

.reader-font-lg,
.reader-font-lg p,
.reader-font-lg li,
.reader-font-lg span[style*="font-size"]:not(.ql-formula):not(.ql-formula *):not(.katex):not(.katex *) {
    font-size: 1.125rem !important; /* 18px */
}
.reader-font-lg h1 { font-size: 2.125rem !important; }
.reader-font-lg h2 { font-size: 1.75rem !important; }
.reader-font-lg h3 { font-size: 1.375rem !important; }

.reader-font-xl,
.reader-font-xl p,
.reader-font-xl li,
.reader-font-xl span[style*="font-size"]:not(.ql-formula):not(.ql-formula *):not(.katex):not(.katex *) {
    font-size: 1.25rem !important; /* 20px */
}
.reader-font-xl h1 { font-size: 2.375rem !important; }
.reader-font-xl h2 { font-size: 1.95rem !important; }
.reader-font-xl h3 { font-size: 1.5rem !important; }

/* --- 2. Line Height Presets (Sesuai Text Editor: 1.0, 1.2, 1.5, 2.0, 2.5) --- */
.reader-leading-1,
.reader-leading-1-0,
.reader-leading-1 p,
.reader-leading-1-0 p,
.reader-leading-1 li,
.reader-leading-1-0 li,
.reader-leading-1 blockquote,
.reader-leading-1-0 blockquote {
    line-height: 1.25 !important;
}

.reader-leading-1-2,
.reader-leading-1-2 p,
.reader-leading-1-2 li,
.reader-leading-1-2 blockquote {
    line-height: 1.45 !important;
}

.reader-leading-1-5,
.reader-leading-normal,
.reader-leading-1-5 p,
.reader-leading-normal p,
.reader-leading-1-5 li,
.reader-leading-normal li,
.reader-leading-1-5 blockquote,
.reader-leading-normal blockquote {
    line-height: 1.75 !important;
}

.reader-leading-2,
.reader-leading-2-0,
.reader-leading-loose,
.reader-leading-2 p,
.reader-leading-2-0 p,
.reader-leading-loose p,
.reader-leading-2 li,
.reader-leading-2-0 li,
.reader-leading-loose li,
.reader-leading-2 blockquote,
.reader-leading-2-0 blockquote,
.reader-leading-loose blockquote {
    line-height: 2.1 !important;
}

.reader-leading-2-5,
.reader-leading-2-5 p,
.reader-leading-2-5 li,
.reader-leading-2-5 blockquote {
    line-height: 2.5 !important;
}

/* --- 3. Font Family Presets --- */
.reader-font-sans,
.reader-font-sans p,
.reader-font-sans li,
.reader-font-sans h1,
.reader-font-sans h2,
.reader-font-sans h3,
.reader-font-sans blockquote {
    font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
}

.reader-font-serif,
.reader-font-serif p,
.reader-font-serif li,
.reader-font-serif h1,
.reader-font-serif h2,
.reader-font-serif h3,
.reader-font-serif blockquote {
    font-family: 'Georgia', 'Cambria', 'Times New Roman', Times, serif !important;
}

/* Pastikan pre & code tetap monospace */
.quill-content-render pre,
.quill-content-render code,
.quill-content-render pre.ql-syntax {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace !important;
}

/* --- 4. Reader Theme: Sepia --- */
.reader-theme-sepia {
    background-color: #F8F1E5 !important;
    border-color: #E6D9C5 !important;
    color: #4A3B2C !important;
}
.reader-theme-sepia .reader-card-header,
.reader-theme-sepia .reader-card-footer,
.reader-theme-sepia .reader-footer,
.reader-theme-sepia .reader-sidebar {
    background-color: #F3E8D7 !important;
    border-color: #E6D9C5 !important;
}
.reader-theme-sepia h1,
.reader-theme-sepia h2,
.reader-theme-sepia h3,
.reader-theme-sepia h4,
.reader-theme-sepia p,
.reader-theme-sepia li,
.reader-theme-sepia td,
.reader-theme-sepia th {
    color: #4A3B2C !important;
}
.reader-theme-sepia span:not([class*="badge"]):not([class*="bg-"]) {
    color: inherit;
}
.reader-theme-sepia a:not([class*="btn"]):not([class*="bg-"]):not([class*="text-white"]) {
    color: #8C531B !important;
}
.reader-theme-sepia .quill-content-render blockquote {
    background-color: #EFE3CE !important;
    border-left-color: #8C531B !important;
    color: #4A3B2C !important;
}
.reader-theme-sepia .border-slate-100,
.reader-theme-sepia .border-slate-200 {
    border-color: #E6D9C5 !important;
}
.reader-theme-sepia hr {
    border-color: #E6D9C5 !important;
}
.reader-theme-sepia .text-slate-400,
.reader-theme-sepia .text-slate-500 {
    color: #8C7B68 !important;
}
.reader-theme-sepia .reader-sidebar-divider {
    border-color: #E3D3BA !important;
}
.reader-theme-sepia .reader-sidebar-back {
    color: #6B5642 !important;
    text-decoration: none !important;
}
.reader-theme-sepia .reader-sidebar-back:hover {
    color: #4A3B2C !important;
}
.reader-theme-sepia .reader-sidebar-back-icon {
    background-color: #F8F1E5 !important;
    border-color: #DFCEB4 !important;
}
.reader-theme-sepia .reader-sidebar-back-icon i {
    color: #6B5642 !important;
}
.reader-theme-sepia .reader-sidebar-badge {
    background-color: #E8DBC5 !important;
    color: #5C4936 !important;
}
.reader-theme-sepia .reader-topic-item {
    color: #5C4936 !important;
    text-decoration: none !important;
}
.reader-theme-sepia .reader-topic-item:hover {
    background-color: #EADDC8 !important;
    color: #3D2E20 !important;
}
.reader-theme-sepia .reader-topic-item.reader-topic-active {
    background-color: #E6D5BA !important;
    color: #4A3B2C !important;
}
.reader-theme-sepia .reader-topic-num {
    background-color: #E6D7BE !important;
    color: #5C4936 !important;
}
.reader-theme-sepia .reader-topic-active .reader-topic-num {
    background-color: #8C531B !important;
    color: #FFFDF9 !important;
}
.reader-theme-sepia .reader-topic-check {
    color: #8C531B !important;
}
.reader-theme-sepia .reader-topic-locked {
    color: #9C8A76 !important;
}
.reader-theme-sepia .reader-topic-num-locked {
    background-color: #EFE4D2 !important;
    border-color: #DFCEB4 !important;
    color: #9C8A76 !important;
}
.reader-theme-sepia .reader-topic-lock {
    color: #B29F8A !important;
}
.reader-theme-sepia .reader-btn-secondary {
    background-color: transparent !important;
    border-color: #D5C1A2 !important;
    color: #5C4936 !important;
    text-decoration: none !important;
}
.reader-theme-sepia .reader-btn-secondary:hover {
    background-color: #E8DBC5 !important;
    border-color: #C2A882 !important;
    color: #3D2E20 !important;
}
.reader-theme-sepia .reader-btn-muted {
    background-color: #EAE0CE !important;
    border-color: #DAC8AC !important;
    color: #6B5642 !important;
}
.reader-theme-sepia .reader-btn-muted:hover {
    background-color: #E2D4BC !important;
}
.reader-theme-sepia .reader-btn-primary {
    background-color: #8C531B !important;
    border-color: #8C531B !important;
    color: #FFFDF9 !important;
    text-decoration: none !important;
}
.reader-theme-sepia .reader-btn-primary:hover {
    background-color: #734214 !important;
    border-color: #734214 !important;
}
.reader-theme-sepia .reader-control-btn {
    background-color: #F3E8D7 !important;
    border-color: #DFCEB4 !important;
    color: #5C4936 !important;
}
.reader-theme-sepia .reader-control-btn:hover {
    background-color: #EAE0CE !important;
}
.reader-theme-sepia .reader-control-btn i {
    color: #8C531B !important;
}

/* --- 5. Reader Theme: Dark --- */
.reader-theme-dark {
    background-color: #171E2B !important;
    border-color: #263346 !important;
    color: #E2E8F0 !important;
}
.reader-theme-dark .reader-card-header,
.reader-theme-dark .reader-card-footer,
.reader-theme-dark .reader-footer,
.reader-theme-dark .reader-sidebar {
    background-color: #131A26 !important;
    border-color: #263346 !important;
}
.reader-theme-dark h1,
.reader-theme-dark h2,
.reader-theme-dark h3,
.reader-theme-dark h4,
.reader-theme-dark p,
.reader-theme-dark li,
.reader-theme-dark td,
.reader-theme-dark th {
    color: #E2E8F0 !important;
}
.reader-theme-dark span:not([class*="badge"]):not([class*="bg-"]) {
    color: inherit;
}
.reader-theme-dark a:not([class*="btn"]):not([class*="bg-"]):not([class*="text-white"]) {
    color: #FFFFFF !important;
    text-decoration: underline;
}
.reader-theme-dark .quill-content-render blockquote {
    background-color: #1E293B !important;
    border-left-color: #FFFFFF !important;
    color: #CBD5E1 !important;
}
.reader-theme-dark .border-slate-100,
.reader-theme-dark .border-slate-200 {
    border-color: #263346 !important;
}
.reader-theme-dark hr {
    border-color: #263346 !important;
}
.reader-theme-dark .bg-slate-50 {
    background-color: #1E2837 !important;
}
.reader-theme-dark .text-slate-400,
.reader-theme-dark .text-slate-500 {
    color: #94A3B8 !important;
}

/* --- 5b. Reader Theme: Dark Sepia (Sepia di Mode Gelap) --- */
.reader-theme-dark-sepia {
    background-color: #201a15 !important;
    border-color: #382c22 !important;
    color: #dfcebc !important;
}
.reader-theme-dark-sepia .reader-card-header,
.reader-theme-dark-sepia .reader-card-footer,
.reader-theme-dark-sepia .reader-footer,
.reader-theme-dark-sepia .reader-sidebar {
    background-color: #18130e !important;
    border-color: #382c22 !important;
}
.reader-theme-dark-sepia h1,
.reader-theme-dark-sepia h2,
.reader-theme-dark-sepia h3,
.reader-theme-dark-sepia h4,
.reader-theme-dark-sepia p,
.reader-theme-dark-sepia li,
.reader-theme-dark-sepia td,
.reader-theme-dark-sepia th {
    color: #ede2d4 !important;
}
.reader-theme-dark-sepia span:not([class*="badge"]):not([class*="bg-"]) {
    color: inherit;
}
.reader-theme-dark-sepia a:not([class*="btn"]):not([class*="bg-"]):not([class*="text-white"]) {
    color: #d49a5b !important;
    text-decoration: underline;
}
.reader-theme-dark-sepia .quill-content-render blockquote {
    background-color: #2a2119 !important;
    border-left-color: #a46322 !important;
    color: #dfcebc !important;
}
.reader-theme-dark-sepia .border-slate-100,
.reader-theme-dark-sepia .border-slate-200 {
    border-color: #382c22 !important;
}
.reader-theme-dark-sepia hr {
    border-color: #382c22 !important;
}
.reader-theme-dark-sepia .bg-slate-50 {
    background-color: #251e18 !important;
}
.reader-theme-dark-sepia .text-slate-400,
.reader-theme-dark-sepia .text-slate-500 {
    color: #a89682 !important;
}
.reader-theme-dark-sepia .reader-sidebar-divider {
    border-color: #382c22 !important;
}
.reader-theme-dark-sepia .reader-sidebar-back {
    color: #cbb9a5 !important;
    text-decoration: none !important;
}
.reader-theme-dark-sepia .reader-sidebar-back:hover {
    color: #f3e8da !important;
}
.reader-theme-dark-sepia .reader-sidebar-back-icon {
    background-color: #241d16 !important;
    border-color: #3d3024 !important;
}
.reader-theme-dark-sepia .reader-sidebar-back-icon i {
    color: #cbb9a5 !important;
}
.reader-theme-dark-sepia .reader-sidebar-badge {
    background-color: #2b221a !important;
    color: #dfcebc !important;
}
.reader-theme-dark-sepia .reader-topic-item {
    color: #cbb9a5 !important;
    text-decoration: none !important;
}
.reader-theme-dark-sepia .reader-topic-item:hover {
    background-color: #261e17 !important;
    color: #f3e8da !important;
}
.reader-theme-dark-sepia .reader-topic-item.reader-topic-active {
    background-color: #2e241b !important;
    color: #f5ece0 !important;
}
.reader-theme-dark-sepia .reader-topic-num {
    background-color: #2a2119 !important;
    color: #cbb9a5 !important;
}
.reader-theme-dark-sepia .reader-topic-active .reader-topic-num {
    background-color: #a46322 !important;
    color: #fffdf9 !important;
}
.reader-theme-dark-sepia .reader-topic-check {
    color: #d49a5b !important;
}
.reader-theme-dark-sepia .reader-topic-locked {
    color: #7c6b5a !important;
}
.reader-theme-dark-sepia .reader-topic-num-locked {
    background-color: #211a14 !important;
    border-color: #382c22 !important;
    color: #7c6b5a !important;
}
.reader-theme-dark-sepia .reader-topic-lock {
    color: #6b5a4a !important;
}
.reader-theme-dark-sepia .reader-btn-secondary {
    background-color: transparent !important;
    border-color: #47382b !important;
    color: #dfcebc !important;
    text-decoration: none !important;
}
.reader-theme-dark-sepia .reader-btn-secondary:hover {
    background-color: #282018 !important;
    border-color: #5c4837 !important;
    color: #f5ece0 !important;
}
.reader-theme-dark-sepia .reader-btn-muted {
    background-color: #241d16 !important;
    border-color: #3d3024 !important;
    color: #cbb9a5 !important;
}
.reader-theme-dark-sepia .reader-btn-muted:hover {
    background-color: #2e241b !important;
}
.reader-theme-dark-sepia .reader-btn-primary {
    background-color: #a46322 !important;
    border-color: #a46322 !important;
    color: #fffdf9 !important;
    text-decoration: none !important;
}
.reader-theme-dark-sepia .reader-btn-primary:hover {
    background-color: #8c531b !important;
    border-color: #8c531b !important;
}
.reader-theme-dark-sepia .reader-control-btn {
    background-color: #241d16 !important;
    border-color: #3d3024 !important;
    color: #dfcebc !important;
}
.reader-theme-dark-sepia .reader-control-btn:hover {
    background-color: #2e241b !important;
}
.reader-theme-dark-sepia .reader-control-btn i {
    color: #d49a5b !important;
}

/* --- 6. Text Alignment Presets --- */
.reader-align-justify,
.reader-align-justify p:not([class*="ql-align-"]),
.reader-align-justify li:not([class*="ql-align-"]),
.reader-align-justify blockquote:not([class*="ql-align-"]) {
    text-align: justify !important;
    text-justify: inter-word;
}

.reader-align-left,
.reader-align-left p:not([class*="ql-align-"]),
.reader-align-left li:not([class*="ql-align-"]),
.reader-align-left blockquote:not([class*="ql-align-"]) {
    text-align: left !important;
}

/* --- 7. Font Weight Presets --- */
.reader-weight-medium,
.reader-weight-medium p,
.reader-weight-medium li,
.reader-weight-medium span:not([class*="badge"]):not(.ql-formula):not(.ql-formula *):not(.katex):not(.katex *),
.reader-weight-medium a:not([class*="btn"]) {
    font-weight: 500 !important;
}

/* --- 8. KaTeX / Formula Rendering Protection --- */
.quill-content-render .ql-formula {
    display: inline-block;
    vertical-align: middle;
    line-height: normal !important;
    overflow: visible !important;
}
.quill-content-render .ql-formula:has(.katex-display) {
    display: block !important;
    width: 100%;
    overflow: visible !important;
}
.quill-content-render p:has(.katex-display) {
    margin-top: 1.25rem !important;
    margin-bottom: 1.25rem !important;
    overflow: visible !important;
}
.quill-content-render .katex {
    font-size: 1.05em;
    line-height: 1.2 !important;
}
.quill-content-render .katex-display {
    margin: 0.25rem 0 !important;
    overflow: visible !important;
}
.quill-content-render .katex .frac-line {
    border-color: currentColor !important;
}


