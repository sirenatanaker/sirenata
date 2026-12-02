<!-- MODAL PANDUAN PEMBUATAN MATERI & ALAT TEKS EDITOR (2 TAB) -->
<div id="editor-info-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm transition-opacity p-3 sm:p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-3xl p-0 border border-slate-200 overflow-hidden flex flex-col max-h-[90vh]">
        <!-- Header Modal -->
        <div class="px-6 pt-6 pb-0 border-b border-slate-200 bg-slate-50 shrink-0">
            <div class="flex justify-between items-start gap-3 mb-6">
                <div>
                    <h3 class="text-base font-extrabold text-slate-800">
                        Panduan Penyusunan Materi
                    </h3>
                    <p class="text-xs text-slate-500 mt-1">
                        Ketentuan baku penyusunan konten dan referensi fungsi alat teks editor SIRENATA.
                    </p>
                </div>
                <button type="button" onclick="closeEditorInfoModal()"
                    class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 flex items-center justify-center transition-colors cursor-pointer"
                    aria-label="Tutup panduan">
                    <i class="fas fa-times text-base"></i>
                </button>
            </div>

            <!-- Navigation Tabs -->
            <div class="flex items-center gap-5 -mb-px">
                <button type="button" id="guide-tab-btn-guidelines" onclick="switchGuideTab('guidelines')"
                    class="pb-3 text-xs sm:text-sm font-bold border-b-2 border-[#13416B] text-[#13416B] transition-colors cursor-pointer">
                    Acuan Pembuatan Materi
                </button>
                <button type="button" id="guide-tab-btn-editor" onclick="switchGuideTab('editor')"
                    class="pb-3 text-xs sm:text-sm font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-700 transition-colors cursor-pointer">
                    Panduan Alat Editor
                </button>
            </div>
        </div>

        <!-- Body Modal (Scrollable) -->
        <div class="p-6 overflow-y-auto grow text-sm text-slate-600 custom-scrollbar">

            <!-- TAB 1: ACUAN PEMBUATAN MATERI -->
            <div id="guide-tab-panel-guidelines" class="space-y-5">
                <!-- 1. Judul Topik -->
                <div class="rounded-xl border border-slate-200 p-5 bg-white">
                    <h4 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-[#13416B] text-white text-[11px] inline-flex items-center justify-center shrink-0">1</span>
                        Penamaan Judul Topik
                    </h4>
                    <ul class="list-disc pl-5 space-y-2.5 text-[13px] leading-relaxed text-slate-600">
                        <li>Gunakan judul singkat, jelas, dan spesifik terhadap kompetensi topik (idealnya <strong>4–8 kata</strong>).</li>
                        <li><strong>Jangan</strong> menambahkan awalan nomor/label seperti <em>Topik 1:</em>, <em>Modul 1:</em>, atau <em>Bab 1:</em> karena sistem sudah menampilkan penomoran otomatis.</li>
                        <li>Contoh baik: <span class="font-semibold text-slate-800">Pengantar dan Regulasi Acuan</span>. Hindari: <span class="line-through text-slate-400">Topik 1 - Modul 1: Pengantar dan Regulasi Acuan</span>.</li>
                    </ul>
                </div>

                <!-- 2. Struktur Baku Isi Materi -->
                <div class="rounded-xl border border-slate-200 p-5 bg-white">
                    <h4 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-[#13416B] text-white text-[11px] inline-flex items-center justify-center shrink-0">2</span>
                        Struktur Baku Isi Materi
                    </h4>
                    <ol class="list-decimal pl-5 space-y-2.5 text-[13px] leading-relaxed text-slate-600">
                        <li><strong>Pengantar:</strong> Gambaran umum topik dan relevansinya dalam pekerjaan atau kebijakan (1–2 paragraf).</li>
                        <li><strong>Pembahasan Inti:</strong> Uraian konsep, dasar hukum/regulasi, tahapan kerja, atau rumus perhitungan.</li>
                        <li><strong>Media Pendukung:</strong> Ilustrasi gambar dan/atau video penjelasan yang relevan.</li>
                        <li><strong>Penutup / Rangkuman:</strong> Kesimpulan singkat serta arahan untuk menelaah dokumen pada <em>Referensi &amp; Bahan Bacaan</em>.</li>
                    </ol>
                </div>

                <!-- 3. Tipografi & Keterbacaan -->
                <div class="rounded-xl border border-slate-200 p-5 bg-white">
                    <h4 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-[#13416B] text-white text-[11px] inline-flex items-center justify-center shrink-0">3</span>
                        Standar Tipografi &amp; Keterbacaan
                    </h4>
                    <ul class="list-disc pl-5 space-y-2.5 text-[13px] leading-relaxed text-slate-600">
                        <li>Gunakan <strong>ukuran huruf default editor</strong> agar selaras dengan fitur pengaturan ukuran baca peserta (14px–20px).</li>
                        <li><strong>Hindari memberi warna teks atau warna latar (highlight) berlebihan</strong> supaya teks tetap nyaman dan kontras di tema <strong>Putih, Sepia, dan Mode Gelap</strong>.</li>
                        <li>Gunakan <strong>Bold</strong> khusus untuk istilah kunci dan <em>Italic</em> untuk istilah asing atau judul dokumen.</li>
                        <li>Pecah uraian panjang menjadi paragraf ringkas (maksimal <strong>4–6 baris</strong> per paragraf) atau daftar poin.</li>
                    </ul>
                </div>

                <!-- 4. Ketentuan Media -->
                <div class="rounded-xl border border-slate-200 p-5 bg-white">
                    <h4 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-[#13416B] text-white text-[11px] inline-flex items-center justify-center shrink-0">4</span>
                        Ketentuan Gambar, Video, &amp; Rumus
                    </h4>
                    <ul class="list-disc pl-5 space-y-2.5 text-[13px] leading-relaxed text-slate-600">
                        <li><strong>Proporsi ideal:</strong> Disarankan <strong>1 gambar ilustrasi</strong> dan <strong>1 video penjelasan</strong> per topik agar halaman tetap fokus dan ringan dimuat.</li>
                        <li><strong>Gambar:</strong> Gunakan rasio mendatar (<strong>16:9</strong>), resolusi jernih, rata tengah, dan hindari gambar penuh teks kecil.</li>
                        <li><strong>Video Internal:</strong> Unggah format <strong>MP4</strong> berdurasi ringkas (disarankan <strong>3–10 menit</strong>). <em>Catatan sistem: peserta wajib menonton minimal <strong>90% durasi video</strong> agar tombol Tandai Selesai aktif.</em></li>
                        <li><strong>Keterangan (Caption):</strong> Setiap gambar dan video <strong>wajib</strong> diberi 1 baris keterangan rata tengah bergaya <em>italic</em> tepat di bawahnya (mis. <em>Gambar 1.1: ...</em> / <em>Video 1.1: ...</em>). Lebar keterangan otomatis disamakan dengan lebar media.</li>
                        <li><strong>Rumus Matematika:</strong> Wajib menggunakan fitur <strong>Formula (KaTeX)</strong> bawaan editor (bukan tangkapan layar) dan diletakkan rata tengah bila berdiri sendiri.</li>
                    </ul>
                </div>

                <!-- 5. Lampiran & Referensi -->
                <div class="rounded-xl border border-slate-200 p-5 bg-white">
                    <h4 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-[#13416B] text-white text-[11px] inline-flex items-center justify-center shrink-0">5</span>
                        Dokumen Lampiran &amp; Referensi Perpustakaan
                    </h4>
                    <ul class="list-disc pl-5 space-y-2.5 text-[13px] leading-relaxed text-slate-600">
                        <li>Gunakan <strong>nama berkas yang formal dan rapi</strong> sebelum diunggah (hindari nama acak seperti <code class="bg-slate-100 px-1.5 py-0.5 rounded">revisi_final(2).pdf</code>) karena nama berkas tampil langsung sebagai sitasi di <em>Referensi &amp; Bahan Bacaan</em> peserta.</li>
                        <li>Gunakan <strong>PDF</strong> untuk modul/regulasi/panduan dan <strong>XLSX</strong> untuk template kertas kerja (maks. 20 MB/berkas).</li>
                        <li>Tautkan <strong>2–3 literatur terkait</strong> dari Perpustakaan Digital SIRENATA sebagai bahan bacaan lanjutan.</li>
                    </ul>
                </div>
            </div>

            <!-- TAB 2: PANDUAN ALAT TEKS EDITOR -->
            <div id="guide-tab-panel-editor" class="hidden space-y-6">
                <!-- Grup Format Teks -->
                <div>
                    <h4 class="font-bold text-slate-800 mb-3.5 border-b border-slate-100 pb-2">Format Teks &amp; Paragraf</h4>
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-6 text-xs leading-relaxed">
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-between border border-slate-300 rounded px-2 py-0.5 bg-white shrink-0 text-[11px] gap-1.5"><span class="text-slate-500 font-semibold">Ukuran Huruf</span> <b>14</b> <i class="fas fa-caret-down"></i></span>
                            <span>Menentukan ukuran huruf teks (10, 12, 14, 16, 18, 24, 32).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-between border border-slate-300 rounded px-2 py-0.5 bg-white shrink-0 text-[11px] gap-1.5"><span class="text-slate-500 font-semibold">Jarak Baris</span> <b>1.5</b> <i class="fas fa-caret-down"></i></span>
                            <span>Mengatur kerapatan baris (1.0, 1.2, 1.5, 2.0, 2.5).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-between border border-slate-300 rounded px-2 py-0.5 bg-white shrink-0 text-[11px] gap-1.5"><span class="text-slate-500 font-semibold">Jarak Huruf</span> <b>0</b> <i class="fas fa-caret-down"></i></span>
                            <span>Mengatur spasi / jarak antar huruf (0 (Default), 1, 2, 3, 4).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-300 rounded w-7 h-7 bg-white font-bold shrink-0">B</span>
                            <span>Menebalkan tulisan (Bold).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-300 rounded w-7 h-7 bg-white italic shrink-0 font-serif">I</span>
                            <span>Memiringkan tulisan (Italic).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-300 rounded w-7 h-7 bg-white underline shrink-0">U</span>
                            <span>Memberi garis bawah (Underline).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-300 rounded w-7 h-7 bg-white line-through shrink-0">S</span>
                            <span>Mencoret teks (Strikethrough).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-300 rounded w-7 h-7 bg-white shrink-0">X<sub class="text-[9px]">2</sub></span>
                            <span>Format angka/pangkat di bawah (Subscript).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-300 rounded w-7 h-7 bg-white shrink-0">X<sup class="text-[9px]">2</sup></span>
                            <span>Format angka/pangkat di atas (Superscript).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-300 rounded w-10 h-7 bg-white shrink-0"><u class="text-blue-600 font-bold decoration-blue-600 decoration-2">A</u><i class="fas fa-caret-down text-[10px] ml-1"></i></span>
                            <span>Mengubah warna teks (Text Color).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-300 rounded w-10 h-7 bg-white shrink-0"><span class="bg-yellow-300 px-0.5 font-bold">A</span><i class="fas fa-caret-down text-[10px] ml-1"></i></span>
                            <span>Warna latar belakang teks (Highlight).</span>
                        </li>
                    </ul>
                </div>

                <!-- Grup Sisipan & Media -->
                <div>
                    <h4 class="font-bold text-slate-800 mb-3.5 border-b border-slate-100 pb-2">Media &amp; Lainnya</h4>
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-6 text-xs leading-relaxed">
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-300 rounded w-7 h-7 bg-white shrink-0"><i class="fas fa-link text-slate-500 text-[11px]"></i></span>
                            <span>Menyisipkan tautan/URL (Link) ke teks.</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-300 rounded w-7 h-7 bg-white shrink-0"><i class="fas fa-image text-slate-500 text-[11px]"></i></span>
                            <span>Mengunggah dan menyisipkan Gambar.</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-300 rounded w-7 h-7 bg-white shrink-0"><i class="fas fa-video text-slate-500 text-[11px]"></i></span>
                            <span>Menyisipkan Video (.mp4 / link YouTube).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-300 rounded w-7 h-7 bg-white shrink-0"><i class="fas fa-quote-right text-slate-500 text-[11px]"></i></span>
                            <span>Membuat format kutipan (Blockquote).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-300 rounded w-7 h-7 bg-white shrink-0"><i class="fas fa-code text-slate-500 text-[11px]"></i></span>
                            <span>Menyisipkan blok kode pemrograman.</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-300 rounded w-7 h-7 bg-white shrink-0"><i class="fas fa-square-root-variable text-slate-500 text-[11px]"></i></span>
                            <span>Menyisipkan Rumus Matematika (Formula).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-300 rounded w-7 h-7 bg-white shrink-0"><i class="fas fa-eraser text-slate-500 text-[11px]"></i></span>
                            <span>Menghapus semua format (warna/tebal/miring) pada teks.</span>
                        </li>
                    </ul>
                </div>

                <!-- Tips Tambahan -->
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-5">
                    <h4 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2"><i class="fas fa-lightbulb text-[#13416B]"></i> Tips Penggunaan Editor:</h4>
                    <ul class="list-disc pl-5 space-y-2.5 text-[13px] leading-relaxed text-slate-600">
                        <li><b>Edit Rumus Langsung:</b> Klik pada rumus matematika yang sudah ada di dalam editor untuk membuka kembali Equation Builder, mengubah isinya, atau menghapusnya tanpa mengetik ulang dari awal.</li>
                        <li><b>Mengubah Ukuran (Resize) Gambar &amp; Video:</b> Klik pada media yang sudah disisipkan lalu tarik titik sudut untuk menyesuaikan ukurannya.</li>
                        <li><b>Tampilan Halaman:</b> Editor dibuat melebar penuh agar proporsi teks dan media lebih mudah ditinjau sebelum diterbitkan ke peserta.</li>
                        <li><b>Pintasan Keyboard:</b> Gunakan <kbd class="bg-white border px-1.5 py-0.5 rounded shadow-2xs text-[11px]">Ctrl+B</kbd> (Bold), <kbd class="bg-white border px-1.5 py-0.5 rounded shadow-2xs text-[11px]">Ctrl+I</kbd> (Italic), dan <kbd class="bg-white border px-1.5 py-0.5 rounded shadow-2xs text-[11px]">Ctrl+Z</kbd> (Undo).</li>
                    </ul>
                </div>
            </div>

        </div>

        <!-- Footer Modal -->
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex items-center justify-between gap-3 shrink-0">
            <button type="button" onclick="insertMaterialTemplate(); closeEditorInfoModal();"
                class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-[#13416B] bg-white border border-slate-200 hover:border-[#13416B]/40 hover:bg-[#13416B]/5 rounded-xl transition-colors cursor-pointer">
                <i class="fas fa-file-lines text-[11px]"></i>
                <span>Sisipkan Kerangka Materi</span>
            </button>
            <button type="button" onclick="closeEditorInfoModal()"
                class="px-5 py-2 text-xs sm:text-sm font-bold text-white bg-[#13416B] hover:bg-[#0f3354] rounded-xl transition-colors cursor-pointer">
                Tutup Panduan
            </button>
        </div>
    </div>
</div>

<script>
    function switchGuideTab(tab) {
        const isGuidelines = tab !== 'editor';
        const btnG = document.getElementById('guide-tab-btn-guidelines');
        const btnE = document.getElementById('guide-tab-btn-editor');
        const panelG = document.getElementById('guide-tab-panel-guidelines');
        const panelE = document.getElementById('guide-tab-panel-editor');

        if (!btnG || !btnE || !panelG || !panelE) return;

        if (isGuidelines) {
            panelG.classList.remove('hidden');
            panelE.classList.add('hidden');
            btnG.className = 'pb-3 text-xs sm:text-sm font-bold border-b-2 border-[#13416B] text-[#13416B] transition-colors cursor-pointer';
            btnE.className = 'pb-3 text-xs sm:text-sm font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-700 transition-colors cursor-pointer';
        } else {
            panelG.classList.add('hidden');
            panelE.classList.remove('hidden');
            btnE.className = 'pb-3 text-xs sm:text-sm font-bold border-b-2 border-[#13416B] text-[#13416B] transition-colors cursor-pointer';
            btnG.className = 'pb-3 text-xs sm:text-sm font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-700 transition-colors cursor-pointer';
        }
    }

    function openEditorInfoModal(defaultTab) {
        const modal = document.getElementById('editor-info-modal');
        if (!modal) return;
        switchGuideTab(defaultTab || 'guidelines');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditorInfoModal() {
        const modal = document.getElementById('editor-info-modal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function insertMaterialTemplate() {
        if (typeof quill === 'undefined' || !quill) return;

        const existingText = quill.getText().trim();
        if (existingText.length > 0) {
            const ok = confirm('Editor sudah berisi teks. Tambahkan kerangka struktur materi di bagian bawah isi saat ini?');
            if (!ok) return;
        }

        const templateHtml = ''
            + '<p class="ql-align-justify"><strong>Pengantar.</strong> Tuliskan gambaran umum topik, konteks kebijakan atau pekerjaan, serta tujuan yang akan dipahami peserta (1–2 paragraf).</p>'
            + '<p class="ql-align-center"><em>[Sisipkan 1 gambar ilustrasi rasio 16:9 rata tengah di sini, lalu ganti baris ini menjadi: Gambar 1.1: Keterangan singkat ilustrasi.]</em></p>'
            + '<p class="ql-align-justify"><strong>Pembahasan Inti.</strong> Uraikan konsep utama, dasar regulasi, tahapan pelaksanaan, atau formulasi perhitungan secara ringkas dan sistematis (maksimal 4–6 baris per paragraf).</p>'
            + '<p class="ql-align-center"><em>[Opsional: Sisipkan 1 video MP4 internal berdurasi 3–10 menit rata tengah di sini, lalu ganti baris ini menjadi: Video 1.1: Keterangan singkat isi video.]</em></p>'
            + '<p class="ql-align-justify"><strong>Penutup.</strong> Rangkum poin utama pembelajaran dan arahkan peserta untuk menelaah dokumen resmi serta literatur pendukung pada bagian Referensi &amp; Bahan Bacaan.</p>';

        const insertIndex = existingText.length > 0 ? quill.getLength() : 0;
        quill.clipboard.dangerouslyPasteHTML(insertIndex, templateHtml);
        quill.focus();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('editor-info-modal');
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeEditorInfoModal();
            });
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                closeEditorInfoModal();
            }
        });
    });
</script>
