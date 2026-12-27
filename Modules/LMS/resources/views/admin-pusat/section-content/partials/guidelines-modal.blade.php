<!-- MODAL PANDUAN PEMBUATAN MATERI & ALAT TEKS EDITOR (2 TAB) -->
<div id="editor-info-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-950/60 transition-opacity p-3 sm:p-4"
    role="dialog" aria-modal="true" aria-labelledby="guide-modal-title">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-3xl p-0 border border-slate-200 overflow-hidden flex flex-col max-h-[90vh]">
        {{-- Header Modal --}}
        <div class="px-6 pt-5 pb-0 border-b border-slate-200 bg-slate-50/70 shrink-0">
            <div class="flex justify-between items-start gap-3 mb-4">
                <div>
                    <h3 id="guide-modal-title" class="text-base sm:text-lg font-bold text-slate-900">
                        Panduan Penyusunan Materi
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Ketentuan baku penyusunan konten dan referensi fungsi alat teks editor SIRENATA.
                    </p>
                </div>
                <button type="button" onclick="closeEditorInfoModal()"
                    class="w-9 h-9 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-200/70 flex items-center justify-center transition-colors cursor-pointer shrink-0"
                    aria-label="Tutup panduan">
                    <i class="fas fa-times text-sm" aria-hidden="true"></i>
                </button>
            </div>

            {{-- Navigation Tabs --}}
            <div class="flex items-center gap-6 -mb-px" role="tablist">
                <button type="button" role="tab" id="guide-tab-btn-guidelines" onclick="switchGuideTab('guidelines')"
                    class="pb-3 text-xs sm:text-sm font-semibold border-b-2 border-[#0B5CFF] text-[#0B5CFF] transition-colors cursor-pointer">
                    Acuan Pembuatan Materi
                </button>
                <button type="button" role="tab" id="guide-tab-btn-editor" onclick="switchGuideTab('editor')"
                    class="pb-3 text-xs sm:text-sm font-medium border-b-2 border-transparent text-slate-500 hover:text-slate-800 transition-colors cursor-pointer">
                    Panduan Alat Editor
                </button>
            </div>
        </div>

        {{-- Body Modal (Scrollable) --}}
        <div class="px-6 py-5 overflow-y-auto grow text-sm text-slate-600 custom-scrollbar">

            {{-- TAB 1: ACUAN PEMBUATAN MATERI (Editorial Hairline, Tanpa Card Bersarang & Tanpa Lingkaran Nomor) --}}
            <div id="guide-tab-panel-guidelines" class="divide-y divide-slate-200">
                <section class="pb-5">
                    <h4 class="text-sm font-bold text-slate-900 mb-2">
                        1. Penamaan Judul Materi
                    </h4>
                    <ul class="list-disc pl-5 space-y-1.5 text-[13px] sm:text-sm leading-relaxed text-slate-600">
                        <li>Gunakan judul singkat, jelas, dan spesifik terhadap kompetensi topik (idealnya <strong class="font-semibold text-slate-800">4–8 kata</strong>).</li>
                        <li>Hindari awalan nomor atau label seperti <em>Topik 1:</em>, <em>Modul 1:</em>, atau <em>Bab 1:</em> karena sistem sudah menampilkan penomoran otomatis.</li>
                        <li>Contoh baik: <span class="font-semibold text-slate-800">Pengantar dan Regulasi Acuan</span>. Hindari: <span class="line-through text-slate-400">Topik 1 - Modul 1: Pengantar dan Regulasi Acuan</span>.</li>
                    </ul>
                </section>

                <section class="py-5">
                    <h4 class="text-sm font-bold text-slate-900 mb-2">
                        2. Struktur Baku Isi Materi
                    </h4>
                    <ol class="list-decimal pl-5 space-y-1.5 text-[13px] sm:text-sm leading-relaxed text-slate-600">
                        <li><strong class="font-semibold text-slate-800">Pengantar:</strong> Gambaran umum topik dan relevansinya dalam pekerjaan atau kebijakan (1–2 paragraf).</li>
                        <li><strong class="font-semibold text-slate-800">Pembahasan Inti:</strong> Uraian konsep, dasar regulasi, tahapan kerja, atau rumus perhitungan.</li>
                        <li><strong class="font-semibold text-slate-800">Media Pendukung:</strong> Ilustrasi gambar dan/atau video penjelasan yang relevan.</li>
                        <li><strong class="font-semibold text-slate-800">Penutup / Rangkuman:</strong> Kesimpulan singkat serta arahan untuk menelaah dokumen pada <em>Referensi &amp; Bahan Bacaan</em>.</li>
                    </ol>
                </section>

                <section class="py-5">
                    <h4 class="text-sm font-bold text-slate-900 mb-2">
                        3. Standar Tipografi &amp; Keterbacaan
                    </h4>
                    <ul class="list-disc pl-5 space-y-1.5 text-[13px] sm:text-sm leading-relaxed text-slate-600">
                        <li>Gunakan <strong class="font-semibold text-slate-800">ukuran huruf bawaan editor</strong> agar selaras dengan pengaturan ukuran baca peserta (14px–20px).</li>
                        <li>Hindari warna teks atau warna sorotan berlebihan supaya teks tetap kontras di tema <strong class="font-semibold text-slate-800">Putih, Sepia, dan Gelap</strong>.</li>
                        <li>Gunakan <strong class="font-semibold text-slate-800">Bold</strong> untuk istilah kunci dan <em>Italic</em> untuk istilah asing atau judul dokumen.</li>
                        <li>Pecah uraian panjang menjadi paragraf ringkas (maksimal <strong class="font-semibold text-slate-800">4–6 baris</strong>) atau daftar poin.</li>
                    </ul>
                </section>

                <section class="py-5">
                    <h4 class="text-sm font-bold text-slate-900 mb-2">
                        4. Ketentuan Gambar, Video, &amp; Rumus
                    </h4>
                    <ul class="list-disc pl-5 space-y-1.5 text-[13px] sm:text-sm leading-relaxed text-slate-600">
                        <li><strong class="font-semibold text-slate-800">Proporsi ideal:</strong> Disarankan 1 gambar ilustrasi dan 1 video penjelasan per materi agar halaman tetap fokus dan ringan.</li>
                        <li><strong class="font-semibold text-slate-800">Gambar:</strong> Gunakan rasio mendatar (16:9), resolusi jernih, rata tengah, dan hindari gambar penuh teks kecil.</li>
                        <li><strong class="font-semibold text-slate-800">Video Internal:</strong> Unggah format MP4 berdurasi ringkas (3–10 menit). <em>Peserta wajib menonton minimal 90% durasi video agar tombol Tandai Selesai aktif.</em></li>
                        <li><strong class="font-semibold text-slate-800">Keterangan (Caption):</strong> Setiap gambar dan video diberi 1 baris keterangan rata tengah bergaya <em>italic</em> tepat di bawahnya (mis. <em>Gambar 1.1: ...</em> / <em>Video 1.1: ...</em>).</li>
                        <li><strong class="font-semibold text-slate-800">Rumus Matematika:</strong> Gunakan fitur Formula (KaTeX) bawaan editor dan letakkan rata tengah bila berdiri sendiri.</li>
                    </ul>
                </section>

                <section class="pt-5">
                    <h4 class="text-sm font-bold text-slate-900 mb-2">
                        5. Dokumen Lampiran &amp; Referensi Perpustakaan
                    </h4>
                    <ul class="list-disc pl-5 space-y-1.5 text-[13px] sm:text-sm leading-relaxed text-slate-600">
                        <li>Gunakan <strong class="font-semibold text-slate-800">nama berkas yang formal dan rapi</strong> sebelum diunggah (hindari nama acak seperti <code class="bg-slate-100 px-1.5 py-0.5 rounded text-xs">revisi_final(2).pdf</code>) karena tampil langsung sebagai sitasi di daftar referensi peserta.</li>
                        <li>Gunakan PDF untuk modul/regulasi/panduan dan XLSX untuk template kertas kerja (maks. 20 MB/berkas).</li>
                        <li>Tautkan 2–3 literatur terkait dari Perpustakaan Digital SIRENATA sebagai bahan bacaan lanjutan.</li>
                    </ul>
                </section>
            </div>

            {{-- TAB 2: PANDUAN ALAT TEKS EDITOR --}}
            <div id="guide-tab-panel-editor" class="hidden divide-y divide-slate-200">
                <section class="pb-5">
                    <h4 class="text-sm font-bold text-slate-900 mb-3.5">Format Teks &amp; Paragraf</h4>
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-y-3 gap-x-6 text-xs sm:text-[13px] leading-relaxed text-slate-600">
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-between border border-slate-200 rounded-md px-2 py-0.5 bg-slate-50 shrink-0 text-[11px] gap-1.5 text-slate-700"><span>Ukuran</span> <b>14</b></span>
                            <span>Menentukan ukuran huruf teks (10–32).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-between border border-slate-200 rounded-md px-2 py-0.5 bg-slate-50 shrink-0 text-[11px] gap-1.5 text-slate-700"><span>Baris</span> <b>1.5</b></span>
                            <span>Mengatur jarak antar baris (1.0–2.5).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-between border border-slate-200 rounded-md px-2 py-0.5 bg-slate-50 shrink-0 text-[11px] gap-1.5 text-slate-700"><span>Spasi</span> <b>0</b></span>
                            <span>Mengatur jarak antar huruf (0–4).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-200 rounded-md w-7 h-7 bg-slate-50 font-bold text-slate-800 shrink-0">B</span>
                            <span>Menebalkan tulisan (Bold).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-200 rounded-md w-7 h-7 bg-slate-50 italic font-serif text-slate-800 shrink-0">I</span>
                            <span>Memiringkan tulisan (Italic).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-200 rounded-md w-7 h-7 bg-slate-50 underline text-slate-800 shrink-0">U</span>
                            <span>Memberi garis bawah (Underline).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-200 rounded-md w-7 h-7 bg-slate-50 line-through text-slate-800 shrink-0">S</span>
                            <span>Mencoret teks (Strikethrough).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-200 rounded-md w-7 h-7 bg-slate-50 text-slate-800 shrink-0">X<sub class="text-[9px]">2</sub></span>
                            <span>Format angka/indeks bawah (Subscript).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-200 rounded-md w-7 h-7 bg-slate-50 text-slate-800 shrink-0">X<sup class="text-[9px]">2</sup></span>
                            <span>Format pangkat atas (Superscript).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-200 rounded-md w-9 h-7 bg-slate-50 shrink-0"><u class="text-[#0B5CFF] font-bold decoration-2">A</u></span>
                            <span>Mengubah warna teks (Text Color).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-200 rounded-md w-9 h-7 bg-slate-50 shrink-0"><span class="bg-amber-200 px-1 font-bold text-slate-900 rounded-xs">A</span></span>
                            <span>Warna sorotan teks (Highlight).</span>
                        </li>
                    </ul>
                </section>

                <section class="py-5">
                    <h4 class="text-sm font-bold text-slate-900 mb-3.5">Media &amp; Sisipan</h4>
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-y-3 gap-x-6 text-xs sm:text-[13px] leading-relaxed text-slate-600">
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-200 rounded-md w-7 h-7 bg-slate-50 shrink-0"><i class="fas fa-link text-slate-600 text-[11px]" aria-hidden="true"></i></span>
                            <span>Menyisipkan tautan/URL (Link) ke teks.</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-200 rounded-md w-7 h-7 bg-slate-50 shrink-0"><i class="far fa-image text-slate-600 text-[11px]" aria-hidden="true"></i></span>
                            <span>Mengunggah dan menyisipkan Gambar.</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-200 rounded-md w-7 h-7 bg-slate-50 shrink-0"><i class="fas fa-video text-slate-600 text-[11px]" aria-hidden="true"></i></span>
                            <span>Menyisipkan Video (.mp4 / link YouTube).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-200 rounded-md w-7 h-7 bg-slate-50 shrink-0"><i class="fas fa-quote-right text-slate-600 text-[11px]" aria-hidden="true"></i></span>
                            <span>Membuat format kutipan (Blockquote).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-200 rounded-md w-7 h-7 bg-slate-50 shrink-0"><i class="fas fa-code text-slate-600 text-[11px]" aria-hidden="true"></i></span>
                            <span>Menyisipkan blok kode pemrograman.</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-200 rounded-md w-7 h-7 bg-slate-50 shrink-0"><i class="fas fa-square-root-variable text-slate-600 text-[11px]" aria-hidden="true"></i></span>
                            <span>Menyisipkan Rumus Matematika (Formula).</span>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="inline-flex items-center justify-center border border-slate-200 rounded-md w-7 h-7 bg-slate-50 shrink-0"><i class="fas fa-eraser text-slate-600 text-[11px]" aria-hidden="true"></i></span>
                            <span>Menghapus seluruh format pada teks terpilih.</span>
                        </li>
                    </ul>
                </section>

                <section class="pt-5">
                    <h4 class="text-sm font-bold text-slate-900 mb-2">Tips Penggunaan Editor</h4>
                    <ul class="list-disc pl-5 space-y-1.5 text-[13px] sm:text-sm leading-relaxed text-slate-600">
                        <li><strong class="font-semibold text-slate-800">Edit Rumus Langsung:</strong> Klik rumus matematika yang sudah ada di editor untuk membuka kembali Equation Builder tanpa mengetik ulang.</li>
                        <li><strong class="font-semibold text-slate-800">Ubah Ukuran Media:</strong> Klik gambar atau video yang sudah disisipkan lalu tarik titik sudut untuk menyesuaikan ukurannya.</li>
                        <li><strong class="font-semibold text-slate-800">Pintasan Keyboard:</strong> Gunakan <kbd class="bg-slate-100 border border-slate-200 px-1.5 py-0.5 rounded text-[11px] font-mono">Ctrl+B</kbd> (Bold), <kbd class="bg-slate-100 border border-slate-200 px-1.5 py-0.5 rounded text-[11px] font-mono">Ctrl+I</kbd> (Italic), dan <kbd class="bg-slate-100 border border-slate-200 px-1.5 py-0.5 rounded text-[11px] font-mono">Ctrl+Z</kbd> (Undo).</li>
                    </ul>
                </section>
            </div>

        </div>

        {{-- Footer Modal --}}
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/70 flex flex-wrap items-center justify-between gap-3 shrink-0">
            <button type="button" onclick="insertMaterialTemplate(); closeEditorInfoModal();"
                class="min-h-[40px] inline-flex items-center gap-2 px-4 py-2 text-xs sm:text-sm font-semibold text-white bg-[#0B5CFF] hover:bg-[#094EE0] rounded-lg transition-colors cursor-pointer">
                <i class="far fa-file-lines text-xs" aria-hidden="true"></i>
                <span>Sisipkan Kerangka Materi</span>
            </button>
            <button type="button" onclick="closeEditorInfoModal()"
                class="min-h-[40px] px-4 py-2 text-xs sm:text-sm font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg transition-colors cursor-pointer">
                Tutup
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
            btnG.className = 'pb-3 text-xs sm:text-sm font-semibold border-b-2 border-[#0B5CFF] text-[#0B5CFF] transition-colors cursor-pointer';
            btnE.className = 'pb-3 text-xs sm:text-sm font-medium border-b-2 border-transparent text-slate-500 hover:text-slate-800 transition-colors cursor-pointer';
        } else {
            panelG.classList.add('hidden');
            panelE.classList.remove('hidden');
            btnE.className = 'pb-3 text-xs sm:text-sm font-semibold border-b-2 border-[#0B5CFF] text-[#0B5CFF] transition-colors cursor-pointer';
            btnG.className = 'pb-3 text-xs sm:text-sm font-medium border-b-2 border-transparent text-slate-500 hover:text-slate-800 transition-colors cursor-pointer';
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
