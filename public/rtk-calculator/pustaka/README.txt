Pustaka pihak ketiga Mesin Hitung RTK Makro
============================================

Disimpan lokal (bukan dari CDN) supaya mesin tetap jalan tanpa internet.
Dasar: review mentor 3 Des 2026, tugas 5.4. Berkas di folder ini TIDAK diubah.

| Berkas            | Versi  | Sumber unduhan                                                          | Lisensi    |
|-------------------|--------|-------------------------------------------------------------------------|------------|
| xlsx.full.min.js  | 0.20.3 | https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js       | Apache-2.0 |
| driver.js.iife.js | 1.8.0  | https://cdn.jsdelivr.net/npm/driver.js@1.8.0/dist/driver.js.iife.js     | MIT        |
| driver.css        | 1.8.0  | https://cdn.jsdelivr.net/npm/driver.js@1.8.0/dist/driver.css            | MIT        |
| jszip.min.js      | 3.10.1 | https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js        | MIT / GPLv3 (dual) |
| fontawesome/      | 6.5.2  | https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/ (css/all.min.css + webfonts/) | Ikon CC BY 4.0, font SIL OFL 1.1, kode MIT |
| huruf/plus-jakarta-sans-*.woff2 | v12 | https://fonts.gstatic.com/s/plusjakartasans/v12/ (subset latin & latin-ext) | SIL OFL 1.1 |
| huruf/huruf-angka.css + inter-*, jetbrains-mono-*, source-serif-4-*.woff2 | Google Fonts | https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Source+Serif+4:opsz,wght@8..60,600;8..60,700 (subset latin & latin-ext) | SIL OFL 1.1 |

Huruf & ikon dipindah ke lokal pada 14 Des 2026 (sebelumnya dari Google Fonts & cdnjs), supaya tampilan sama
walau tanpa internet. Plus Jakarta Sans dipakai untuk huruf; Inter / JetBrains Mono / Source Serif 4 untuk angka 0–9.

Catatan keamanan:
- SheetJS 0.18.5 (versi lama dari cdnjs) rentan Prototype Pollution saat membaca berkas buatan
  (CVE-2023-30533). Versi 0.19.3 ke atas sudah menambalnya.
- Paket npm "xlsx" berhenti di 0.18.5. Versi baru hanya tersedia di cdn.sheetjs.com.

Cara memperbarui: unduh versi baru dari sumber yang sama, ganti berkasnya di folder ini,
lalu naikkan nomor ?v= di index.html.
