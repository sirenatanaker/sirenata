/* ═══ js/kerangka-aplikasi/01-keadaan-global.js — Semua variabel keadaan mesin (RAW, P, BERKAS, halaman, MODAL, KUNCI, CATATAN, …) di satu tempat
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/01-umum-dasar.js ═══ */
'use strict';

/* ── Peta indikator ───────────────────────────────────────────────── */
/**
 * Sebelas indikator di bar atas. hist/proj = tabel historis (BAB II) / hasil.
 * Penanda mode: turunan (tanpa isian), pdrbMode, kar.elas/elasMode, pelatihanMode,
 * hasilMode, crosstabMode, dukungMode menentukan bentuk lembarnya.
 */
const INDIKATOR = [
  // Isi tiap indikator ada di app/indikator/01-puk.js … 11-data-dukung.js (dimuat sebelum berkas ini).
  IND_PUK, IND_TPAK, IND_AK, IND_PDRB, IND_KK, IND_PENGANGGUR,
  IND_PRODUKTIVITAS, IND_PELATIHAN, IND_HASIL, IND_CROSSTAB, IND_DUKUNG
];

/** Sebutan tahun dasar di Konfigurasi Awal (arahan mentor, Des 2026). */
const LABEL_TAHUN_DASAR = 'Tahun dasar penghitungan proyeksi PDRB';

/* ── Keadaan ──────────────────────────────────────────────────────── */
let RAW = {}, ODD = {}, TARGET = {}, EXCEL = {};

let P = null, C = {};

/** Halaman yang tampil: 'unggah' (Langkah 1 Unduh Data & Langkah 2 Konfigurasi Awal) atau 'hasil' (bar indikator). */
let halaman = 'unggah', indAktif = 'puk', karAktif = 'umur';

/** Popup rumus yang sedang terbuka: { kunci, x, y } atau null. */
let rumusPop = null;

/** Jendela salin/tempel manual (dipakai bila clipboard tidak bisa diakses) atau null. */
let MODAL = null;

/** Catatan bebas per baris laju, hanya disimpan selama halaman terbuka. */
let CATATAN = {};

/**
 * Baris isian yang dikunci (disalin dari mesin mentor): { 'kode|label': true }. Auto Adj tidak menggeser
 * baris terkunci; isian manual tetap bisa diubah. Ikut tersimpan di sheet Adj (kolom Kunci = "x").
 */
let KUNCI = {};

/** Sel isian yang angkanya usulan Auto Adj (ditandai jingga, seperti mesin mentor): { 'kode|label|i': true }. */
let USULAN = {};

/** Kursor yang dipulihkan sesudah render (mekanik panah & update langsung): { id, pos }. */
let KURSOR_BERIKUT = null;

/** Nilai sel saat mulai disunting (acuan Esc = batal, seperti mesin mentor): { id, nilai }. */
let EDIT_AWAL = null;

/** Fokus yang sedang dipulihkan render() (bukan klik/Tab pengguna): { id, pos } — dipakai sekali oleh onfocus. */
let FOKUS_TUNDA = null;

/** Jeda update langsung saat mengetik (ms). */
const JEDA_LANGSUNG = 350;

/** Salinan laju, elastisitas, dan laju PDRB tepat sesudah Hitung — acuan tombol Reset Laju. */
let LAJU_AWAL = null;

/**
 * Asal NILAI AWAL laju PDRB (gpdrb) & elastisitas (elas) per sektor — diisi saat berkas diterapkan.
 * Hanya untuk keterangan di layar; rumus tidak membacanya.
 *   'isian'    = dibaca langsung dari kolom isian berkas (format resmi / data contoh: sheet Kebutuhan & PDRB)
 *   'sheet'    = laju PDRB dibaca dari sheet hasil 4.A.1 berkas (format Template)
 *   'balik'    = dihitung balik dari sheet hasil berkas (laju dari nilai 4.A.2, elastisitas dari 4.C.1)
 *   'baseline' = tidak ada di berkas → baseline historis rentang hA–hZ (elastisitas R16, laju PDRB R05)
 * `kode` mencatat sheet sumbernya, `baseline` daftar sektor yang diisi baseline.
 */
let ASAL_ISIAN = { gpdrb: {}, elas: {}, kode: {}, baseline: { gpdrb: [], elas: [] }, tebakanPdrb: null };

/**
 * Setelan Crosstab (R18): tahun awal tambahan KK ('dasar' = tahun dasar, 'proj' = tahun proyeksi
 * pertama) dan angka penyetabil (null = otomatis, angka = isian pengguna). Kembali ke bawaan tiap Hitung.
 */
let XTAB = { awal: 'dasar', stab: null };

/** Isi sheet 'P PENEMPATAN PELATIHAN' dari berkas yang sedang dipakai (hanya ditampilkan). */
let PELATIHAN = [];

/** Salinan mentah sheet berkas Template (nama → grid); hanya dipakai Unduh Data. */
let LEMBAR_ASLI = {};

/** Ringkasan hasil Hitung terakhir untuk lencana status di navbar: { jenis, label, judul, detail }. */
let STATUS_HASIL = null;

/** Render berikutnya menggulung halaman ke atas (dipakai saat pindah halaman/indikator). */
let keAtas = false;

/** Render berikutnya memutar animasi pindah karakteristik (garis sub-tab & tabel muncul). */
let animKar = false;

/** Id sel isian yang baru disimpan — diberi kilat hijau sekali pada render berikutnya. */
let selBaru = null;

/** Id sel isian yang difokuskan sesudah render (Enter pindah ke baris di bawahnya). */
let fokusBerikut = null;

/** true selama jeda singkat sesudah Hitung ditekan (bar langkah menandai Langkah 3). */
let MENGHITUNG = false;

/**
 * BERKAS: berkas sah yang menunggu Hitung (BERKAS.diterapkan = dasar hasil yang tampil).
 * SIAP: true hanya sesudah Hitung berhasil. Rumus (engine.js) hanya dipanggil lewat hitungUlang().
 */
let BERKAS = null;

let SIAP = false;

/** Ada tidaknya data sumber di mesin (tabel BAB II hasil berkas user). */
const adaData = () => Object.keys(RAW).length > 0;
