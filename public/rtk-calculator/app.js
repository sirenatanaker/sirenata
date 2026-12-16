/* ═══════════════════════════════════════════════════════════════════
   app.js — Antarmuka RTK Makro
   ═══════════════════════════════════════════════════════════════════ */
'use strict';

/* ── Peta indikator ───────────────────────────────────────────────── */
/**
 * Sebelas indikator di bar atas. hist/proj = tabel historis (BAB II) / hasil.
 * Penanda mode: turunan (tanpa isian), pdrbMode, kar.elas/elasMode, pelatihanMode,
 * hasilMode, crosstabMode, dukungMode menentukan bentuk lembarnya.
 */
const INDIKATOR = [
  { no: 1, id: 'puk', label: 'PUK', judul: 'Penduduk Usia Kerja', warna: '#2F6FB3',
    kar: [
      { id: 'umur',  label: 'Golongan Umur',   hist: '2.C.1', proj: '3.A.1', pengendali: true },
      { id: 'didik', label: 'Tingkat Pendidikan', hist: '2.C.2', proj: '3.A.2' },
      { id: 'jk',    label: 'Jenis Kelamin',   hist: '2.C.3', proj: '3.A.3' },
      { id: 'kab',   label: 'Kabupaten/Kota',  hist: '2.C.4', proj: '3.A.4' }
    ] },
  { no: 2, id: 'tpak', label: 'TPAK', judul: 'Tingkat Partisipasi Angkatan Kerja', warna: '#6B4FA8', persen: true,
    kar: [
      { id: 'umur',  label: 'Golongan Umur',   hist: '2.D.1', proj: '3.B.1', pengendali: true },
      { id: 'didik', label: 'Tingkat Pendidikan', hist: '2.D.2', proj: '3.B.2' },
      { id: 'jk',    label: 'Jenis Kelamin',   hist: '2.D.3', proj: '3.B.3' },
      { id: 'kab',   label: 'Kabupaten/Kota',  hist: '2.D.4', proj: '3.B.4' }
    ] },
  { no: 3, id: 'ak', label: 'AK', judul: 'Angkatan Kerja', warna: '#0E7C8C', turunan: true,
    kar: [
      { id: 'umur',  label: 'Golongan Umur',   hist: '2.E.1', proj: '3.C.1', pengendali: true },
      { id: 'didik', label: 'Tingkat Pendidikan', hist: '2.E.2', proj: '3.C.2' },
      { id: 'jk',    label: 'Jenis Kelamin',   hist: '2.E.3', proj: '3.C.3' },
      { id: 'kab',   label: 'Kabupaten/Kota',  hist: '2.E.4', proj: '3.C.4' }
    ] },
  { no: 4, id: 'pdrb', label: 'PDRB', judul: 'Produk Domestik Regional Bruto', warna: '#B07A16', pdrbMode: true,
    // PDRB dibagi 2 subbab seperti indikator lain.
    //   Nilai PDRB  = isian laju, nilai historis, nilai proyeksi 4.A.2, Rentang Tren (tempat mengisi).
    //   Laju Pertumbuhan PDRB = laju historis & laju proyeksi 4.A.1 (tampilan saja, tanpa isian).
    //   labelHasil menjaga judul kelompok PDRB di Hasil Proyeksi tetap "Lapangan Usaha".
    kar: [
      { id: 'lu', label: 'Nilai PDRB', labelHasil: 'Lapangan Usaha', hist: '2.A.1', proj: '4.A.2', pengendali: true },
      { id: 'laju', label: 'Laju Pertumbuhan PDRB', hist: null, proj: '4.A.1', lajuPdrb: true }
    ] },
  { no: 5, id: 'kk', label: 'KK', judul: 'Kesempatan Kerja', warna: '#0F7A5A',
    kar: [
      { id: 'lu',    label: 'Lapangan Usaha',  hist: '2.F.1', proj: '4.C.1', pengendali: true, elas: true },
      { id: 'elas',  label: 'Elastisitas',     hist: '2.F.1', proj: '4.C.1', elasMode: true },
      { id: 'didik', label: 'Tingkat Pendidikan', hist: '2.F.3', proj: '4.C.3' },
      { id: 'jk',    label: 'Jenis Kelamin',   hist: '2.F.4', proj: '4.C.4' },
      { id: 'umur',  label: 'Golongan Umur',   hist: '2.F.2', proj: '4.C.2' },
      { id: 'stat',  label: 'Status Pekerjaan', hist: '2.F.5', proj: '4.C.5' },
      { id: 'jab',   label: 'Jabatan',         hist: '2.F.6', proj: '4.C.6' },
      { id: 'jam',   label: 'Jam Kerja',       hist: '2.F.7', proj: '4.C.7' },
      { id: 'kab',   label: 'Kabupaten/Kota',  hist: '2.F.8', proj: '4.C.8' }
    ] },
  { no: 6, id: 'tpt', label: 'Penganggur', judul: 'Penganggur Terbuka', warna: '#B23A2E', turunan: true,
    kar: [
      { id: 'umur',  label: 'Golongan Umur',   hist: '2.G.1', proj: '5.A.1', histT: '2.G.2', projT: '5.A.2' },
      { id: 'didik', label: 'Tingkat Pendidikan', hist: '2.G.3', proj: '5.B.1', histT: '2.G.4', projT: '5.B.2' },
      { id: 'jk',    label: 'Jenis Kelamin',   hist: '2.G.5', proj: '5.C.1', histT: '2.G.6', projT: '5.C.2' },
      { id: 'kab',   label: 'Kabupaten/Kota',  hist: '2.G.7', proj: '5.D.1', histT: '2.G.8', projT: '5.D.2' }
    ] },
  { no: 7, id: 'prod', label: 'Produktivitas', judul: 'Produktivitas Tenaga Kerja Bruto', warna: '#4B58A8', turunan: true,
    // Produktivitas dibagi 2 subbab seperti PDRB, tanpa tabel baru. Pembagiannya
    // mengikuti sheet template & bab Word: 2.H.1 (BAB II H. Produktivitas) · 4.D.1 (BAB IV D. Perkiraan Produktivitas).
    //   tampil = blok yang ditampilkan subbab itu ('hist' = Input Data saja, 'proj' = Proyeksi saja).
    //   Hasil Proyeksi tetap satu tabel "Lapangan Usaha" (labelHasil; subbab 'proj' dilewati di pasanganHasil).
    kar: [
      { id: 'lu', label: 'Produktivitas', labelHasil: 'Lapangan Usaha', hist: '2.H.1', proj: '4.D.1', tampil: 'hist' },
      { id: 'proj', label: 'Perkiraan Produktivitas', hist: '2.H.1', proj: '4.D.1', tampil: 'proj' }
    ] },
  { no: 8, id: 'latih', label: 'Pelatihan & Penempatan', judul: 'Pelatihan & Penempatan Tenaga Kerja',
    warna: '#7A4E9E', pelatihanMode: true,
    kar: [
      { id: 'latih',  label: 'Pelatihan',  jenis: 'PELATIHAN' },
      { id: 'tempat', label: 'Penempatan', jenis: 'PENEMPATAN' },
      { id: 'e1', label: 'Tambahan KK · Status & Pendidikan', hist: null, proj: '4.E.1' },
      { id: 'f1', label: 'Tambahan KK · Status & Lapangan Usaha', hist: null, proj: '4.F.1' }
    ] },
  { no: 9, id: 'hasil', label: 'Hasil Proyeksi', judul: 'Hasil Proyeksi', warna: '#34506B', hasilMode: true,
    kar: [
      { id: 'puk',  label: 'PUK',  ind: 'puk' },
      { id: 'tpak', label: 'TPAK', ind: 'tpak', persen: true },
      { id: 'ak',   label: 'AK',   ind: 'ak' },
      { id: 'kk',   label: 'KK',   ind: 'kk' },
      { id: 'pt',   label: 'Penganggur', ind: 'tpt' },
      { id: 'tpt',  label: 'TPT',  ind: 'tpt', persen: true, pakaiT: true },
      { id: 'pdrb', label: 'PDRB', ind: 'pdrb' },
      { id: 'prod', label: 'Produktivitas', ind: 'prod', tanpaStruktur: true }
    ] },
  { no: 10, id: 'xtab', label: 'Crosstab', judul: 'Crosstab Tambahan Kesempatan Kerja', warna: '#1F6E8C',
    crosstabMode: true,
    kar: [
      { id: 'lu',    label: 'Status × Lapangan Usaha', proj: '4.F.1', kolom: '4.C.1', kolomHist: '2.F.1' },
      { id: 'didik', label: 'Status × Pendidikan',     proj: '4.E.1', kolom: '4.C.3', kolomHist: '2.F.3' }
    ] },
  { no: 11, id: 'dukung', label: 'Data Dukung', judul: 'Data Dukung', warna: '#5A6B72', dukungMode: true,
    kar: [
      { id: 'b1',  label: 'Jumlah Sekolah',        hist: '2.B.1', proj: null },
      { id: 'b2',  label: 'Investasi',             hist: '2.B.2', proj: '4.B.1' },
      { id: 'i1',  label: 'Kapasitas Pelatihan',   hist: '2.I.1', proj: '4.E.2' },
      { id: 'j1',  label: 'Pencari Kerja',         hist: '2.J.1', proj: '4.F.2' },
      { id: 'k1',  label: 'Perangkat HI',          hist: '2.K.1', proj: '4.G.1' },
      { id: 'k2',  label: 'Upah Minimum',          hist: '2.K.2', proj: '4.G.2' },
      { id: 'l1',  label: 'Perusahaan & Pengawas', hist: '2.L.1', proj: '4.H.1' }
    ] }
];

/* ── Keadaan ──────────────────────────────────────────────────────── */
let RAW = {}, ODD = {}, TARGET = {}, EXCEL = {};
let P = null, C = {};
/** Halaman yang tampil: 'unggah' (Unggah Data) atau 'hasil' (bar indikator). */
let halaman = 'unggah', indAktif = 'puk', karAktif = 'umur';
/** Popup rumus yang sedang terbuka: { kunci, x, y } atau null. */
let rumusPop = null;
/** Jendela salin/tempel manual (dipakai bila clipboard tidak bisa diakses) atau null. */
let MODAL = null;
/** Catatan bebas per baris laju, hanya disimpan selama halaman terbuka. */
let CATATAN = {};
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

/** Setelan cadangan — dipakai hanya bila tahun tidak terbaca dari berkas. */
const SETELAN = {
  hA: 2018, hZ: 2024, pA: 2025, pZ: 2030, thDasar: 2024,
  nTahunProyeksi: 6
};

/**
 * Parameter awal dari isi berkas. Rentang historis diambil dari irisan tahun tabel
 * wajib (PUK & TPAK), bukan semua tabel: PDRB kerap mulai setahun lebih awal, dan
 * R05 akan menghasilkan laju 0 bila tahun awalnya tidak ada di PUK/TPAK.
 *
 * Bila berkas punya sheet Setting, tahunnya DIDAHULUKAN (lihat
 * terapkanSetting). Tebakan dari isi tabel di atas hanya cadangan, dan setiap kali Setting tidak
 * bisa dipakai pengguna diberi tahu (catatanSetting). Tahun dasar = tahun akhir historis.
 */
function deteksiParameter(raw, excel, setting) {
  return terapkanSetting(tebakParameter(raw, excel), setting);
}

/**
 * Pakai tahun sheet Setting bila sah:
 * - historis: kedua ujungnya harus ada di tabel PUK & TPAK (R05 butuh kedua titik) dan awal < akhir;
 * - proyeksi: awal ≤ akhir dan dimulai SESUDAH tahun dasar (= akhir historis).
 * Ujung yang tidak sah memakai tebakan dari isi tabel + catatan peringatan.
 */
function terapkanSetting(par, setting) {
  const catatan = [];
  if (!setting) return Object.assign(par, { catatanSetting: catatan, dariSetting: false });
  const ada = y => par.pilihanTahun.indexOf(y) >= 0;
  let { hA, hZ, pA, pZ } = par;
  let pakai = false;
  if (setting.hA != null || setting.hZ != null) {
    const a = setting.hA != null ? setting.hA : hA, z = setting.hZ != null ? setting.hZ : hZ;
    const tidakAda = [a, z].filter(y => !ada(y));
    if (a < z && !tidakAda.length) { hA = a; hZ = z; pakai = true; }
    else {
      catatan.push('Sheet <b>Setting</b> menyebut historis <b>' + a + '–' + z + '</b>, tetapi ' +
        (a >= z ? 'tahun awalnya tidak lebih kecil dari tahun akhir' :
          'tabel PUK/TPAK tidak berisi angka tahun ' + tidakAda.join(' dan ')) +
        ' — dipakai <b>' + hA + '–' + hZ + '</b> dari isi tabel. Perbaiki sheet Setting atau ubah di Konfigurasi Awal.');
    }
  }
  if (setting.pA != null || setting.pZ != null) {
    const a = setting.pA != null ? setting.pA : pA, z = setting.pZ != null ? setting.pZ : pZ;
    if (a <= z && a > hZ) { pA = a; pZ = z; pakai = true; par.proyeksiDigeser = null; }
    else {
      catatan.push('Sheet <b>Setting</b> menyebut proyeksi <b>' + a + '–' + z + '</b>, tetapi ' +
        (a > z ? 'tahun awalnya melewati tahun akhir' : 'proyeksi harus dimulai sesudah tahun dasar ' + hZ) +
        ' — dipakai <b>' + pA + '–' + pZ + '</b>. Perbaiki sheet Setting atau ubah di Konfigurasi Awal.');
    }
  }
  // Proyeksi tebakan yang kini berimpit dengan historis Setting digeser ke sesudah tahun dasar.
  if (pA <= hZ) { const n = Math.max(1, pZ - pA + 1); pA = hZ + 1; pZ = pA + n - 1; }
  return Object.assign(par, { hA, hZ, pA, pZ, thDasar: hZ, catatanSetting: catatan, dariSetting: pakai });
}

/** Tebakan parameter dari isi tabel saja (cara lama, kini cadangan bila sheet Setting tidak ada / tidak sah). */
function tebakParameter(raw, excel) {
  /** Tahun yang benar-benar berisi angka (kolom tahun kosong di template tidak dihitung). */
  const tahunBerisi = k => {
    const t = raw[k];
    if (!t || !t.years) return [];
    return t.years.filter((_, i) =>
      t.rows.some(r => !RTK.isSkip(r.label) && typeof r.vals[i] === 'number'));
  };

  let pilihan = null;
  TABEL_WAJIB.forEach(([k]) => {
    const th = tahunBerisi(k);
    pilihan = pilihan === null ? th.slice() : pilihan.filter(y => th.indexOf(y) >= 0);
  });
  if (!pilihan || !pilihan.length) {
    const semua = new Set();
    Object.keys(raw).forEach(k => (raw[k].years || []).forEach(y => semua.add(y)));
    pilihan = Array.from(semua);
  }
  pilihan = pilihan.slice().sort((a, b) => a - b);

  const hA = pilihan.length ? pilihan[0] : SETELAN.hA;
  const hZ = pilihan.length ? pilihan[pilihan.length - 1] : SETELAN.hZ;
  const thDasar = hZ;

  // Rentang proyeksi: ikuti sheet hasil bila ada; bila tidak, lanjut dari tahun historis terakhir.
  // Sheet hasil yang berisi angka didahulukan: sheet kosong bawaan template (mis. Data Dukung
  // 4.E.2–4.H.1 berjudul 2025–2029) tidak boleh memperpanjang rentang berkas berproyeksi lain
  // (mis. 2021–2026). Bila semua sheet hasil kosong (template baru), judul tahunnya tetap dipakai.
  const tahunProyeksi = hanyaBerisi => {
    const tp = new Set();
    Object.keys(excel || {}).forEach(k => {
      if (!/^[345]\./.test(k)) return;
      const t = excel[k];
      if (hanyaBerisi && !(t.rows || []).some(r => (r.vals || []).some(v => typeof v === 'number'))) return;
      (t.years || []).forEach(y => tp.add(y));
    });
    return Array.from(tp).sort((a, b) => a - b);
  };
  const tpBerisi = tahunProyeksi(true);
  const tpy = tpBerisi.length ? tpBerisi : tahunProyeksi(false);
  let pA = tpy.length ? tpy[0] : hZ + 1;
  let pZ = tpy.length ? tpy[tpy.length - 1] : hZ + SETELAN.nTahunProyeksi;

  // Proyeksi harus dimulai sesudah tahun dasar (bila tidak, R01 menghitung mundur):
  // rentangnya digeser dengan panjang yang sama, dan pergeserannya dilaporkan.
  let proyeksiDigeser = null;
  if (pA <= hZ) {
    proyeksiDigeser = { pA, pZ };
    const panjang = Math.max(1, pZ - pA + 1);
    pA = hZ + 1;
    pZ = pA + panjang - 1;
  }

  return { hA, hZ, pA, pZ, thDasar, pilihanTahun: pilihan, proyeksiDigeser };
}

/** Ada tidaknya data sumber di mesin (tabel BAB II hasil berkas user). */
const adaData = () => Object.keys(RAW).length > 0;

const $ = s => document.querySelector(s);
const $$ = s => Array.prototype.slice.call(document.querySelectorAll(s));
const el = (t, cls, txt) => { const e = document.createElement(t); if (cls) e.className = cls; if (txt != null) e.textContent = txt; return e; };
/** Amankan teks dari luar program (nama berkas, isi sel Excel, pesan galat) sebelum masuk HTML. */
const esc = s => String(s == null ? '' : s).replace(/[&<>"']/g,
  c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);

/* ── Format angka ─────────────────────────────────────────────────── */
/** "-0,00" (sisa pembulatan, mis. −1e-10) ditampilkan "0,00": minus hanya bila ada digit bukan nol. */
const tanpaMinusNol = s => (/[1-9]/.test(s) ? s : s.replace(/^[-−]/, ''));
function fmt(v, persen) {
  if (v === null || v === undefined || !isFinite(v)) return '–';
  const d = persen ? P.desPersen : P.desOrang;
  return tanpaMinusNol(v.toLocaleString('id-ID', { minimumFractionDigits: d, maximumFractionDigits: d }));
}
const fmtP = v => fmt(v, true);
const fmtFull = v => (v === null || v === undefined || !isFinite(v)) ? '' :
  v.toLocaleString('id-ID', { maximumFractionDigits: 10 });
const fmtJam = () => new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });

/**
 * Pisahkan nomor urut & kode KBLI dari nama lapangan usaha ("17.  R,S,T,U Jasa Lainnya"
 * → kode "R–U", nama "Jasa Lainnya"). Hanya untuk tampilan; label asli tidak disentuh.
 */
function pecahLabel(lab) {
  const s = String(lab == null ? '' : lab);
  const m = /^\d+\.\s+([A-Z](?:,[A-Z])*)\s+(.+)$/.exec(s);
  if (!m) return { kode: null, nama: s };
  const huruf = m[1].split(',');
  const kode = huruf.length > 1 ? huruf[0] + '–' + huruf[huruf.length - 1] : huruf[0];
  return { kode, nama: m[2] };
}

/** Sel label tabel — kode KBLI ditampilkan sebagai lencana terpisah dari namanya. */
function tdLabel(lab) {
  const { kode, nama } = pecahLabel(lab);
  const td = el('td', 'c-lab');
  if (!kode) { td.textContent = nama; return td; }
  td.title = String(lab);
  const w = el('span', 'lu');
  w.appendChild(el('span', 'lu-kode', kode));
  w.appendChild(el('span', 'lu-nama', nama));
  td.appendChild(w);
  return td;
}

/* ── Notifikasi ───────────────────────────────────────────────────── */
/**
 * kind: 'ok' | 'warn' | 'bad'. opsi.aksi: [{ teks, kelas, pilih }] membuat notifikasi
 * konfirmasi — berisi tombol pilihan dan tidak tertutup sendiri. Lihat konfirmasi().
 */
/** Lama notifikasi tampil (ms) sebelum menghilang sendiri; berhenti saat disorot kursor. */
const DURASI_NOTIF = 3500;

/** Posisi kursor terakhir (dari gerakan mouse sungguhan) — lihat jeda waktu di notify(). */
let POSISI_KURSOR = null;
if (typeof document !== 'undefined' && document && typeof document.addEventListener === 'function') {
  document.addEventListener('mousemove', e => { POSISI_KURSOR = { x: e.clientX, y: e.clientY }; }, { passive: true });
}

/**
 * Peringatan (warn), galat (bad), dan konfirmasi tampil sebagai pop-up di TENGAH layar (#toastWrap)
 * dengan latar redup: tipis dan tembus klik (.is-ada), lebih gelap
 * dan menahan klik selama ada konfirmasi (.is-modal; klik latar = Kembali). Notifikasi berhasil (ok)
 * tetap di SAMPING kanan bawah (#toastSamping) tanpa latar. Dipanggil tiap notifikasi muncul/ditutup.
 */
function aturLatarNotif(wrap) {
  wrap = wrap || $('#toastWrap');
  if (!wrap) return;
  const aktif = Array.prototype.slice.call(wrap.children || []).filter(n => !/\bis-keluar\b/.test(n.className || ''));
  aturKelas(wrap, 'is-ada', aktif.length > 0);
  aturKelas(wrap, 'is-modal', aktif.some(n => /\bis-konfirmasi\b/.test(n.className || '')));
}

/** Semua notifikasi yang sedang ada (tengah + samping). */
function semuaNotif() {
  return ['#toastWrap', '#toastSamping'].map(s => $(s)).filter(Boolean)
    .reduce((a, w) => a.concat(Array.prototype.slice.call(w.children || [])), []);
}

function notify(kind, title, detailHtml, ms, opsi) {
  const aksi = (opsi && opsi.aksi) || null;
  // Berhasil (ok) → samping; peringatan, galat, konfirmasi → tengah. Tanpa #toastSamping: tengah.
  const tengah = $('#toastWrap');
  const wrap = (!aksi && kind !== 'bad' && kind !== 'warn' && $('#toastSamping')) || tengah;
  if (!wrap) return null;
  // Notifikasi sejenis cukup satu. Bila yang berkunci sama masih tampil, isinya diperbarui
  // dan waktunya diulang — tidak menumpuk walau tombol diklik berkali-kali.
  // Kunci bawaan = jenis + judul + isi (notifikasi kembar); opsi.kunci untuk yang isinya berganti.
  const kunci = aksi ? '' : (opsi && opsi.kunci) || ('sama|' + kind + '|' + title + '|' + (detailHtml || ''));
  if (kunci) {
    const ada = semuaNotif()
      .filter(n => n._kunci === kunci && typeof n._segarkan === 'function');
    for (const n of ada) if (n._segarkan(kind, title, detailHtml)) return n;
  }
  const t = el('div', 'toast' + (kind === 'bad' ? ' is-bad' : kind === 'warn' ? ' is-warn' : '') +
    (aksi ? ' is-konfirmasi' : ''));
  t.setAttribute('role', aksi ? 'alertdialog' : kind === 'bad' ? 'alert' : 'status');
  const ic = el('span', 'toast-ic' + (aksi ? ' is-tanya' : ''), aksi ? '' : kind === 'bad' || kind === 'warn' ? '!' : '✓');
  if (aksi) {                           // konfirmasi: ikon tanda tanya (icons8)
    const img = el('img', 'toast-ic-img');
    img.src = 'icons8-question-48.png'; img.alt = ''; img.width = 22; img.height = 22;
    ic.appendChild(img);
  }
  t.appendChild(ic);
  const body = el('div', 'toast-body');
  const judulEl = el('div', 'toast-t', title);
  body.appendChild(judulEl);
  let detailEl = null;
  if (detailHtml) { detailEl = el('div', 'toast-d'); detailEl.innerHTML = detailHtml; body.appendChild(detailEl); }
  t.appendChild(body);
  const x = el('button', 'toast-x', '×'); x.type = 'button'; x.setAttribute('aria-label', 'Tutup notifikasi');
  t.appendChild(x);

  // Animasi: meluncur masuk, garis waktu menyusut (berhenti saat disorot), lalu meluncur keluar.
  const durasi = ms || DURASI_NOTIF;
  t.className += ' toast-anim';
  t.style.setProperty && t.style.setProperty('--durasi', durasi + 'ms');
  let waktuEl = aksi ? null : el('span', 'toast-waktu');
  if (waktuEl) t.appendChild(waktuEl);
  const hentikan = id => { if (id && typeof clearTimeout === 'function') clearTimeout(id); };
  let sisa = durasi, mulaiT = Date.now(), timer = 0, keluar = false;
  const hapus = () => { if (t.parentNode) t.parentNode.removeChild(t); aturLatarNotif(); };
  const tutup = () => {
    if (keluar) return;
    keluar = true;
    hentikan(timer);
    if (t.offsetHeight) t.style.height = t.offsetHeight + 'px';
    t.className += ' is-keluar';
    aturLatarNotif();
    setTimeout(hapus, 420);
  };
  x.onclick = tutup;
  t._tutup = tutup;
  if (aksi) {
    const bar = el('div', 'toast-aksi');
    aksi.forEach(a => {
      const b = el('button', 'toast-aksi-b' + (a.kelas ? ' ' + a.kelas : ''), a.teks);
      b.type = 'button';
      b.onclick = e => {
        if (e && e.stopPropagation) e.stopPropagation();
        tutup();
        if (typeof a.pilih === 'function') a.pilih();
      };
      bar.appendChild(b);
    });
    body.appendChild(bar);
  }
  // HP: notifikasi selebar layar bisa menutupi tombol di belakangnya, jadi hanya yang
  // terbaru yang tampil dan ketukan pada notifikasi menutupnya.
  const sempit = typeof window.matchMedia === 'function' && window.matchMedia('(max-width:560px)').matches;
  if (sempit) {
    semuaNotif().forEach(lama => {
      if (lama !== t && typeof lama._tutup === 'function') lama._tutup();
    });
    if (!aksi) t.onclick = tutup;        // konfirmasi hanya ditutup lewat tombolnya
  }
  wrap.appendChild(t);
  if (tengah && !tengah._latar) {        // klik latar redup (di luar kartu) = pilih "Kembali"
    tengah._latar = true;
    tengah.onclick = e => { if (e && e.target === tengah) tutupKonfirmasi(); };
  }
  aturLatarNotif();
  if (aksi) return t;                    // konfirmasi menunggu pilihan, tanpa batas waktu
  // Waktu berhenti selagi kursor DIGERAKKAN ke atas notifikasi (sedang dibaca). Notifikasi yang muncul
  // tepat di bawah kursor yang diam (mis. sesudah klik "Ya" di tengah layar) tetap berjalan 3,5 dtk
  // sampai kursornya benar-benar bergerak.
  const posAwal = POSISI_KURSOR ? { x: POSISI_KURSOR.x, y: POSISI_KURSOR.y } : null;
  const diTempatAwal = e => !!(posAwal && e && typeof e.clientX === 'number' &&
    Math.abs(e.clientX - posAwal.x) <= 3 && Math.abs(e.clientY - posAwal.y) <= 3);
  const jeda = () => {
    if (keluar || /\bis-jeda\b/.test(t.className)) return;
    hentikan(timer);
    sisa -= Date.now() - mulaiT;
    t.className += ' is-jeda';
  };
  t.onmouseenter = e => {
    if (keluar) return;
    if (diTempatAwal(e)) {
      t.onmousemove = ev => { if (!diTempatAwal(ev)) { t.onmousemove = null; jeda(); } };
      return;
    }
    jeda();
  };
  t.onmouseleave = () => {
    t.onmousemove = null;
    if (keluar || !/\bis-jeda\b/.test(t.className)) return;
    t.className = t.className.replace(/ is-jeda/g, '');
    mulaiT = Date.now();
    timer = setTimeout(tutup, Math.max(sisa, 800));
  };
  timer = setTimeout(tutup, durasi);
  if (kunci) {
    t._kunci = kunci;
    // Perbarui isi & ulang waktu; beri denyut kecil supaya terlihat klik tadi ditanggapi.
    t._segarkan = (jenis, judul, detail) => {
      if (keluar) return false;
      t.className = t.className.replace(/ is-(bad|warn|denyut)\b/g, '') +
        (jenis === 'bad' ? ' is-bad' : jenis === 'warn' ? ' is-warn' : '');
      ic.textContent = jenis === 'bad' || jenis === 'warn' ? '!' : '✓';
      judulEl.textContent = judul;
      if (detail) {
        if (!detailEl) { detailEl = el('div', 'toast-d'); body.appendChild(detailEl); }
        detailEl.innerHTML = detail;
      } else if (detailEl) { body.removeChild(detailEl); detailEl = null; }
      const baru = el('span', 'toast-waktu');
      if (waktuEl) t.removeChild(waktuEl);   // garis waktu baru = animasinya mulai dari penuh
      waktuEl = t.appendChild(baru);
      hentikan(timer);
      sisa = durasi; mulaiT = Date.now();
      if (!/ is-jeda\b/.test(t.className)) timer = setTimeout(tutup, durasi);
      void t.offsetWidth;
      t.className += ' is-denyut';
      return true;
    };
  }
  return t;
}

/**
 * Konfirmasi "Ya" / "Kembali" berbentuk notifikasi. padaYa hanya dijalankan bila Ya dipilih;
 * Kembali, ×, atau Esc menutupnya. Hanya satu konfirmasi terbuka pada satu waktu.
 */
let KONFIRMASI = null;
function konfirmasi(judul, detailHtml, padaYa, opsi) {
  tutupKonfirmasi();
  const o = opsi || {};
  const t = notify(o.jenis || 'warn', judul, detailHtml, 0, {
    aksi: [
      { teks: o.kembali || 'Kembali', kelas: 'is-kembali', pilih: () => { if (typeof o.batal === 'function') o.batal(); } },
      { teks: o.ya || 'Ya', kelas: 'is-ya' + (o.bahaya ? ' is-bahaya' : ''), pilih: padaYa }
    ]
  });
  KONFIRMASI = t;
  // Fokus ke "Kembali" — aman bila Enter tertekan tanpa sengaja.
  const kembali = t && t.querySelector ? t.querySelector('.toast-aksi-b.is-kembali') : null;
  if (kembali && typeof kembali.focus === 'function') kembali.focus();
  return t;
}
/** Tutup konfirmasi yang masih terbuka (tanpa menjalankan "Ya"). @returns {boolean} ada yang ditutup */
function tutupKonfirmasi() {
  const t = KONFIRMASI;
  KONFIRMASI = null;
  if (t && t.parentNode && !/is-keluar/.test(t.className) && typeof t._tutup === 'function') { t._tutup(); return true; }
  return false;
}

/* ── Simpan otomatis (autosave) & antrean kirim ke server ─────────────
 * Setiap perubahan isian disimpan otomatis di perangkat
 * (localStorage), lalu perubahannya dikirim ke server. Satu pekerjaan terakhir disimpan:
 * parameter, isian laju/elastisitas/laju PDRB/rentang tren, catatan, setelan Crosstab, dan posisi
 * halaman. Berkas Excel yang diunggah disimpan utuh di IndexedDB supaya bisa dipulihkan tanpa
 * unggah ulang (data contoh cukup ditandai). Saat halaman dibuka lagi, pengguna ditanya dulu.
 * Rumus tidak tersentuh: pemulihan = baca berkas → Hitung → pasang isian → hitungUlang().
 * Kirim ke server: antrean perubahan dikirim tiap 30 detik bila SINKRON.url terisi & online.
 */
const KUNCI_SIMPAN = 'rtk-makro-simpan-v1';
const SIMPAN_IDB = { db: 'rtk-makro', toko: 'berkas', kunci: 'terakhir' };
const SINKRON = {
  url: (window.RTK_SINKRON && window.RTK_SINKRON.url) || null,   // diisi bila API server sudah ada
  token: (window.RTK_SINKRON && window.RTK_SINKRON.token) || null,
  tiap: 30000, sedangKirim: false, terakhirKirim: null, galat: null
};
let simpanTimer = 0;
/** Status simpan untuk navbar: { waktu, revisi, antrean } dari penyimpanan terakhir. */
let STATUS_SIMPAN = null;
/** true selama pekerjaan sedang dipulihkan (jangan disimpan/ditimpa di tengah jalan). */
let MEMULIHKAN = false;
/** Pemulihan yang menunggu berkas diunggah ulang (bila berkas tidak tersimpan di IndexedDB). */
let PULIH_TERTUNDA = null;

function bacaSimpanan() {
  try {
    const t = window.localStorage && window.localStorage.getItem(KUNCI_SIMPAN);
    const s = t ? JSON.parse(t) : null;
    return s && s.potret && s.potret.berkas ? s : null;
  } catch (e) { return null; }
}
function tulisSimpanan(s) {
  try { if (!window.localStorage) return false; window.localStorage.setItem(KUNCI_SIMPAN, JSON.stringify(s)); return true; }
  catch (e) { return false; }   // penuh / diblokir: pekerjaan tetap jalan, hanya tidak tersimpan
}
function hapusSimpanan() {
  try { if (window.localStorage && window.localStorage.removeItem) window.localStorage.removeItem(KUNCI_SIMPAN); } catch (e) { /* abaikan */ }
  STATUS_SIMPAN = null;
  idbBerkas('hapus');
}

/** IndexedDB untuk berkas Excel asli. aksi: 'simpan' (rekaman) | 'ambil' | 'hapus'. Tanpa IndexedDB: diam. */
function idbBerkas(aksi, rekaman, selesai) {
  const akhir = v => { if (typeof selesai === 'function') selesai(v); };
  if (typeof indexedDB === 'undefined' || !indexedDB) { akhir(null); return; }
  let rq;
  try { rq = indexedDB.open(SIMPAN_IDB.db, 1); } catch (e) { akhir(null); return; }
  rq.onupgradeneeded = () => { rq.result.createObjectStore(SIMPAN_IDB.toko); };
  rq.onerror = () => akhir(null);
  rq.onsuccess = () => {
    try {
      const db = rq.result;
      const tx = db.transaction(SIMPAN_IDB.toko, aksi === 'ambil' ? 'readonly' : 'readwrite');
      const toko = tx.objectStore(SIMPAN_IDB.toko);
      const op = aksi === 'simpan' ? toko.put(rekaman, SIMPAN_IDB.kunci)
        : aksi === 'hapus' ? toko.delete(SIMPAN_IDB.kunci) : toko.get(SIMPAN_IDB.kunci);
      op.onsuccess = () => akhir(aksi === 'ambil' ? op.result || null : true);
      op.onerror = () => akhir(null);
      tx.oncomplete = () => db.close();
    } catch (e) { akhir(null); }
  };
}

/** Potret pekerjaan saat ini (null bila belum ada berkas). */
function potretKerja() {
  if (!BERKAS) return null;
  const dihitung = !!(SIAP && BERKAS.diterapkan);
  return {
    berkas: { nama: BERKAS.nama, sumber: BERKAS.sumber, ukuran: BERKAS.ukuran || 0, daerah: BERKAS.daerah || '' },
    param: BERKAS.param ? Object.assign({}, BERKAS.param) : null,
    dihitung,
    isian: dihitung ? {
      laju: P.laju || {}, elas: P.elas || {}, gpdrb: P.gpdrb || {},
      trenUmum: P.trenUmum || null, trenSektor: P.trenSektor || {}
    } : null,
    catatan: CATATAN || {},
    xtab: XTAB,
    posisi: { halaman, indAktif, karAktif }
  };
}

/** Daftar perubahan antara dua potret — dikirim ke server sebagai riwayat. */
function bedaPotret(lama, baru, waktu) {
  const out = [];
  const sama = (a, b) => JSON.stringify(a === undefined ? null : a) === JSON.stringify(b === undefined ? null : b);
  if (!lama || !lama.berkas || lama.berkas.nama !== baru.berkas.nama || lama.berkas.ukuran !== baru.berkas.ukuran) {
    out.push({ waktu, bagian: 'berkas', nilai: baru.berkas });
  }
  if (!sama(lama && lama.param, baru.param)) out.push({ waktu, bagian: 'param', nilai: baru.param });
  // Hitung pertama: laju bawaan berkas bukan perubahan pengguna — cukup satu entri (isinya ada di potret).
  if (baru.isian && !(lama && lama.isian)) {
    out.push({ waktu, bagian: 'hitung', nilai: null });
    if (!sama(lama && lama.catatan, baru.catatan)) out.push({ waktu, bagian: 'catatan', nilai: baru.catatan });
    return out;
  }
  const li = (lama && lama.isian) || {}, bi = baru.isian || {};
  const bandingDeret = (bagian, a, b, kode) => {
    Object.keys(Object.assign({}, a || {}, b || {})).forEach(lab => {
      if (!sama((a || {})[lab], (b || {})[lab])) {
        const e = { waktu, bagian, label: lab, nilai: (b || {})[lab] === undefined ? null : b[lab] };
        if (kode) e.kode = kode;
        out.push(e);
      }
    });
  };
  Object.keys(Object.assign({}, li.laju || {}, bi.laju || {})).forEach(kode =>
    bandingDeret('laju', (li.laju || {})[kode], (bi.laju || {})[kode], kode));
  bandingDeret('elastisitas', li.elas, bi.elas);
  bandingDeret('lajuPdrb', li.gpdrb, bi.gpdrb);
  if (!sama(li.trenUmum, bi.trenUmum) || !sama(li.trenSektor, bi.trenSektor)) {
    out.push({ waktu, bagian: 'rentangTren', nilai: { umum: bi.trenUmum || null, sektor: bi.trenSektor || {} } });
  }
  if (!sama(lama && lama.catatan, baru.catatan)) out.push({ waktu, bagian: 'catatan', nilai: baru.catatan });
  if (!sama(lama && lama.xtab, baru.xtab)) out.push({ waktu, bagian: 'crosstab', nilai: baru.xtab });
  return out;
}

/** Simpan sekarang bila ada perubahan (posisi halaman saja tidak masuk riwayat). */
function simpanSekarang() {
  simpanTimer = 0;
  if (MEMULIHKAN) return;
  if (window.SIRENATA_RTK && window.SIRENATA_RTK.mode === 'project') return;
  const potret = potretKerja();
  if (!potret) return;
  const lama = bacaSimpanan();
  const tanpaPosisi = p => JSON.stringify(Object.assign({}, p, { posisi: null }));
  if (lama && tanpaPosisi(lama.potret) === tanpaPosisi(potret)) {
    if (JSON.stringify(lama.potret.posisi) !== JSON.stringify(potret.posisi)) { lama.potret.posisi = potret.posisi; tulisSimpanan(lama); }
    return;
  }
  const waktu = new Date().toISOString();
  const baruBerkas = !lama || lama.potret.berkas.nama !== potret.berkas.nama || lama.potret.berkas.ukuran !== potret.berkas.ukuran;
  const antrean = (baruBerkas ? [] : (lama.antrean || [])).concat(bedaPotret(baruBerkas ? null : lama.potret, potret, waktu));
  const s = {
    versi: 1, waktu, revisi: ((lama && !baruBerkas && lama.revisi) || 0) + 1,
    potret, antrean: antrean.slice(-500)
  };
  if (tulisSimpanan(s)) {
    STATUS_SIMPAN = { waktu, revisi: s.revisi, antrean: s.antrean.length };
    renderStatusSimpan();
  }
}
/** Dipanggil tiap render: simpan sebentar kemudian (beberapa perubahan beruntun = satu simpan). */
function jadwalSimpan() {
  if (MEMULIHKAN || !BERKAS) return;
  if (typeof setTimeout !== 'function') { simpanSekarang(); return; }
  if (simpanTimer) clearTimeout(simpanTimer);
  simpanTimer = setTimeout(simpanSekarang, 300);
}

/** Penanda "Tersimpan otomatis" di navbar (#hdSimpan). */
function renderStatusSimpan() {
  const e = $('#hdSimpan');
  if (!e) return;
  if (!BERKAS || !STATUS_SIMPAN) { e.textContent = ''; e.className = 'hd-simpan'; return; }
  const jam = new Date(STATUS_SIMPAN.waktu).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
  const terkirim = SINKRON.url && !STATUS_SIMPAN.antrean;
  e.className = 'hd-simpan is-ok';
  e.textContent = (terkirim ? 'Tersimpan & terkirim · ' : 'Tersimpan otomatis · ') + jam;
  e.title = 'Setiap perubahan disimpan otomatis di perangkat ini (revisi ' + STATUS_SIMPAN.revisi + ').' +
    (SINKRON.url ? (STATUS_SIMPAN.antrean ? ' ' + STATUS_SIMPAN.antrean + ' perubahan menunggu dikirim ke server.' : ' Semua perubahan sudah terkirim ke server.')
      : ' Pengiriman ke server aktif setelah API tersambung.');
}

/** Kirim antrean perubahan ke server (bila SINKRON.url ada, sedang online, dan antrean tidak kosong). */
function kirimAntrean() {
  if (!SINKRON.url || SINKRON.sedangKirim || typeof fetch !== 'function') return;
  if (typeof navigator !== 'undefined' && navigator.onLine === false) return;
  const s = bacaSimpanan();
  if (!s || !s.antrean || !s.antrean.length) return;
  const n = s.antrean.length, revisi = s.revisi;
  SINKRON.sedangKirim = true;
  const kepala = { 'Content-Type': 'application/json' };
  if (SINKRON.token) kepala.Authorization = 'Bearer ' + SINKRON.token;
  fetch(SINKRON.url, { method: 'POST', headers: kepala,
    body: JSON.stringify({ revisi, waktu: s.waktu, potret: s.potret, perubahan: s.antrean.slice(0, n) }) })
    .then(r => {
      if (!r.ok) throw new Error('HTTP ' + r.status);
      const kini = bacaSimpanan();
      if (kini) {
        kini.antrean = (kini.antrean || []).slice(n);
        tulisSimpanan(kini);
        STATUS_SIMPAN = { waktu: kini.waktu, revisi: kini.revisi, antrean: kini.antrean.length };
      }
      SINKRON.terakhirKirim = new Date().toISOString(); SINKRON.galat = null;
    })
    .catch(err => { SINKRON.galat = String(err && err.message || err); })   // antrean tetap, dicoba lagi nanti
    .then(() => { SINKRON.sedangKirim = false; renderStatusSimpan(); });
}

/** Saat halaman dibuka: tawarkan melanjutkan pekerjaan terakhir yang tersimpan. */
function tawarkanPemulihan() {
  if (window.SIRENATA_RTK && window.SIRENATA_RTK.mode === 'project') return;
  const s = bacaSimpanan();
  if (!s) return;
  const p = s.potret;
  const jam = new Date(s.waktu).toLocaleString('id-ID', { day: 'numeric', month: 'long', hour: '2-digit', minute: '2-digit' });
  konfirmasi('Lanjutkan pekerjaan terakhir?',
    'Ditemukan pekerjaan yang tersimpan otomatis di perangkat ini:<br><b>' + esc(p.berkas.nama || 'Berkas') + '</b>' +
    (p.berkas.daerah ? ' · ' + esc(p.berkas.daerah) : '') + '<br>Terakhir disimpan ' + esc(jam) +
    (p.dihitung ? ' · sudah dihitung' : ' · belum dihitung') + '.<br>' +
    'Pilih <b>Ya</b> untuk memulihkan berkas, parameter, isian laju, dan catatan seperti terakhir kali.',
    () => pulihkanKerja(s), { jenis: 'ok', ya: 'Ya, lanjutkan', kembali: 'Nanti saja' });
}

/** Pulihkan pekerjaan tersimpan: muat berkas lalu pasang kembali parameter & isian. */
function pulihkanKerja(s) {
  const p = s && s.potret;
  if (!p) return;
  if (p.berkas.sumber === 'contoh') {
    const b = berkasContoh();
    if (!b) { notify('bad', 'Pekerjaan tidak bisa dipulihkan', 'Data contoh tidak termuat di halaman ini.'); return; }
    MEMULIHKAN = true;
    BERKAS = b;
    lanjutPulih(s);
    return;
  }
  idbBerkas('ambil', null, rek => {
    if (!rek || !rek.data || rek.nama !== p.berkas.nama) {
      PULIH_TERTUNDA = s;
      notify('warn', 'Unggah ulang berkas untuk melanjutkan',
        'Berkas <b>' + esc(p.berkas.nama) + '</b> tidak tersimpan di perangkat ini. Masukkan berkas yang sama ' +
        'di kotak unggah pada <b>Langkah 1 — Unggah Data</b> — parameter, isian laju, dan catatan akan dipulihkan otomatis.');
      return;
    }
    MEMULIHKAN = true;
    let berkas;
    try { berkas = new File([rek.data], rek.nama); }
    catch (e) { berkas = new Blob([rek.data]); berkas.name = rek.nama; }
    bacaBerkas(berkas, () => lanjutPulih(s));
  });
}

/** Tahap kedua pemulihan: BERKAS sudah ada → parameter → Hitung → isian → hitung ulang. */
function lanjutPulih(s) {
  const p = s.potret;
  PULIH_TERTUNDA = null;
  try {
    if (!BERKAS) return;
    if (p.param && BERKAS.param) Object.assign(BERKAS.param, p.param);
    if (p.dihitung) {
      jalankanHitung();
      if (SIAP && p.isian) {
        P.laju = p.isian.laju || P.laju; P.elas = p.isian.elas || P.elas; P.gpdrb = p.isian.gpdrb || P.gpdrb;
        P.trenUmum = p.isian.trenUmum || null; P.trenSektor = p.isian.trenSektor || {};
        CATATAN = p.catatan || {};
        if (p.xtab) XTAB = Object.assign({ awal: 'dasar', stab: null }, p.xtab);
        hitungUlang();
      }
    } else {
      halaman = 'unggah';
    }
    const pos = p.posisi || {};
    if (SIAP && (pos.halaman === 'hasil' || pos.halaman === 'unduh') && INDIKATOR.some(i => i.id === pos.indAktif)) {
      halaman = pos.halaman; indAktif = pos.indAktif;
      const ind = INDIKATOR.find(i => i.id === pos.indAktif);
      karAktif = ind.kar.some(k => k.id === pos.karAktif) ? pos.karAktif : ind.kar[0].id;
    }
    STATUS_SIMPAN = { waktu: s.waktu, revisi: s.revisi || 1, antrean: (s.antrean || []).length };
  } finally {
    MEMULIHKAN = false;
  }
  notify('ok', 'Pekerjaan terakhir dipulihkan',
    '<b>' + esc(p.berkas.nama) + '</b>' + (p.dihitung ? ' — sudah dihitung ulang dengan isian terakhir Anda.' : ' — tekan <b>Hitung</b> untuk melanjutkan.'));
  keAtas = true;
  render();
}

/* ── Keadaan awal: kosong ─────────────────────────────────────────── */
/** Parameter bawaan saat mesin belum memegang data (diganti isi berkas saat diterapkan). */
function parameterAwal() {
  return {
    daerah: '',
    thDasar: SETELAN.thDasar, hA: SETELAN.hA, hZ: SETELAN.hZ,
    pA: SETELAN.pA, pZ: SETELAN.pZ,
    satuan: 'orang', desOrang: 0, desPersen: 2,
    laju: {}, elas: {}, gpdrb: {}
  };
}

/** Kosongkan mesin: tidak ada data, tidak ada hasil, tidak ada rumus dijalankan. */
function siapkanAwal() {
  RAW = {}; ODD = {}; EXCEL = {}; TARGET = {};
  C = {}; BERKAS = null; SIAP = false;
  P = parameterAwal();
  halaman = 'unggah'; rumusPop = null; MODAL = null;
  tutupKonfirmasi();
  CATATAN = {}; LAJU_AWAL = null; PELATIHAN = []; LEMBAR_ASLI = {}; STATUS_HASIL = null; MENGHITUNG = false;
  MENU_PANDUAN = false;
}

/** Kosongkan mesin untuk mengganti berkas, lalu kembali ke halaman Unggah Data. */
function gantiBerkas() {
  siapkanAwal();
  hapusSimpanan();          // pekerjaan lama dibuang atas pilihan pengguna (sudah dikonfirmasi)
  PULIH_TERTUNDA = null;
  keAtas = true;
  notify('warn', 'Data dikosongkan',
    'Mesin kembali kosong. Masukkan berkas Excel baru, lalu tekan Hitung.');
  render();
}

/* ── Data contoh bawaan ───────────────────────────────────────────── */
/**
 * Data contoh Kota AAAA sebagai "berkas" yang menunggu Hitung, sama seperti berkas
 * unggahan: terapkan() hanya memasang data, rumusnya dijalankan oleh jalankanHitung().
 */
function berkasContoh() {
  const D = window.RTK_KALTARA;
  if (!D) return null;
  const nTabel = Object.keys(D.normal).filter(k => k.startsWith('2.')).length;
  const rawContoh = {}, excelContoh = {};
  Object.keys(D.normal).forEach(k => {
    if (k.startsWith('2.')) rawContoh[k] = D.normal[k];
    excelContoh[k] = D.normal[k];
  });
  Object.keys(D.hasil || {}).forEach(k => { excelContoh[k] = D.hasil[k]; });
  const parContoh = deteksiParameter(rawContoh, excelContoh);
  return {
    nama: 'Data contoh bawaan — Kota AAAA',
    sumber: 'contoh',
    diterapkan: false,
    daerah: 'Kota AAAA',   // Satu nama di semua tempat (kartu berkas, Nama daerah, Unduh Hasil); isi data tetap
    nTabel: nTabel,
    hA: parContoh.hA, hZ: parContoh.hZ, pA: parContoh.pA, pZ: parContoh.pZ,
    param: { hA: parContoh.hA, hZ: parContoh.hZ, pA: parContoh.pA,
             pZ: parContoh.pZ, thDasar: parContoh.thDasar },
    pilihanTahun: parContoh.pilihanTahun,
    adaAdj: true, adaTarget: true,
    peringatan: ['Ini data contoh untuk mencoba mesin, bukan data daerah Anda. ' +
                 'Untuk perhitungan sungguhan, masukkan berkas Excel Anda sendiri.'],
    terapkan: function () {
      RAW = {}; ODD = {}; EXCEL = {}; LEMBAR_ASLI = {};
      PELATIHAN = JSON.parse(JSON.stringify(D.pelatihan || []));
      Object.keys(D.normal).forEach(k => {
        const s = D.normal[k];
        const salin = { title: s.title, rowLabel: s.rowLabel, years: s.years.slice(),
                        rows: s.rows.map(r => ({ label: r.label, vals: r.vals.slice() })) };
        if (k.startsWith('2.')) RAW[k] = salin;
        EXCEL[k] = salin;
      });
      Object.keys(D.hasil || {}).forEach(k => {
        EXCEL[k] = { title: (D.normal[k] && D.normal[k].title) || k,
                     rowLabel: (D.normal[k] && D.normal[k].rowLabel) || '',
                     years: D.hasil[k].years.slice(),
                     rows: D.hasil[k].rows.map(r => ({ label: r.label, vals: r.vals.slice() })) };
      });
      ODD = D.odd;

      P = {
        daerah: 'Kota AAAA',   // Satu nama di semua tempat (kartu berkas, Nama daerah, Unduh Hasil); isi data tetap
        thDasar: BERKAS.param.thDasar, hA: BERKAS.param.hA, hZ: BERKAS.param.hZ,
        pA: BERKAS.param.pA, pZ: BERKAS.param.pZ,
        satuan: 'orang', desOrang: 0, desPersen: 2,
        laju: {}, elas: {}, gpdrb: {}
      };
      // Target disejajarkan menurut tahun supaya tetap tepat bila rentang proyeksi diubah.
      TARGET = susunTarget(targetDariDeret(D.target, D.pA), P.pA, P.pZ);

      // Laju bawaan = R05, lalu ditimpa oleh sheet adj bila ada
      const nK = P.pZ - P.pA + 1;
      RTK.PUK_KAR.concat(RTK.TPAK_KAR).forEach(([proj, hist]) => {
        P.laju[proj] = RTK.lajuBawaan(RTK.irisHistoris(RAW[hist], P.hA, P.hZ), P.hA, P.hZ, nK);
      });
      RTK.KK_KAR.slice(1).forEach(([proj, hist]) => {
        P.laju[proj] = RTK.lajuBawaan(RTK.irisHistoris(RAW[hist], P.hA, P.hZ), P.hA, P.hZ, nK);
      });

      Object.keys(D.adj).forEach(kodeHist => {
        const proj = { '2.C.1': '3.A.1', '2.C.2': '3.A.2', '2.C.3': '3.A.3', '2.C.4': '3.A.4',
                       '2.D.1': '3.B.1', '2.D.2': '3.B.2', '2.D.3': '3.B.3', '2.D.4': '3.B.4' }[kodeHist];
        if (!proj || !RAW[kodeHist]) return;
        const baris = RAW[kodeHist].rows.filter(r => !RTK.isSkip(r.label));
        D.adj[kodeHist].forEach((vals, i) => {
          if (baris[i]) P.laju[proj][baris[i].label] = sejajarkanDeret(vals, D.pA, P.pA, P.pZ);
        });
      });

      Object.keys(D.kkLaju).forEach(kode => {
        P.laju[kode] = P.laju[kode] || {};
        D.kkLaju[kode].forEach(r => { P.laju[kode][r.label] = sejajarkanDeret(r.vals, D.pA, P.pA, P.pZ); });
      });

      // Laju PDRB & elastisitas data contoh dibaca dari berkas KUNCI Kota AAAA (extract_data_kota_aaaa.py):
      // laju PDRB = sheet 'PDRB' (rumus Excel dari proyeksi nilai PDRB), elastisitas = sheet 'Kebutuhan'
      // kolom J–N (angka isian, bukan rumus). Nama kunci `recovered` di data.js hanya nama lama;
      // isinya TIDAK dihitung balik dari 4.C.1 (sudah diperiksa pada berkas KUNCI asli).
      ASAL_ISIAN = asalKosong();
      D.gpdrb.forEach(r => { P.gpdrb[r.label] = sejajarkanDeret(r.vals, D.pA, P.pA, P.pZ); ASAL_ISIAN.gpdrb[r.label] = 'isian'; });
      D.elas.recovered.forEach(r => { P.elas[r.label] = sejajarkanDeret(r.vals, D.pA, P.pA, P.pZ); ASAL_ISIAN.elas[r.label] = 'isian'; });
      ASAL_ISIAN.kode = { gpdrb: 'sheet PDRB berkas KUNCI', elas: 'sheet Kebutuhan berkas KUNCI' };
      isiBaselineHistoris();
    }
  };
}

/** Masukkan data contoh ke antrean — tetap harus ditekan Hitung sesudahnya. */
function pakaiContoh() {
  const b = berkasContoh();
  if (!b) {
    notify('bad', 'Data contoh tidak tersedia', 'Berkas <code>data.js</code> tidak termuat di halaman ini.');
    return;
  }
  BERKAS = b;
  idbBerkas('hapus');
  notify('ok', 'Data contoh dimasukkan — belum dihitung',
    `${b.nTabel} tabel historis · historis ${b.hA}–${b.hZ} · proyeksi ${b.pA}–${b.pZ}.<br>` +
    'Tekan <b>Hitung</b> untuk menjalankan rumus atas data ini.');
  render();
}

/**
 * Sejajarkan deret laju dengan tahun proyeksi pA..pZ MENURUT TAHUN, bukan posisi kolom.
 * Tahun yang tidak ada di sumber memakai nilai tahun sebelumnya yang tersedia.
 * @param tahun  tahun nilai pertama, ATAU array tahun sejajar vals (bila tidak diketahui: menurut posisi)
 */
function sejajarkanDeret(vals, tahun, pA, pZ) {
  const n = Math.max(0, pZ - pA + 1);
  const d = Array.isArray(vals) ? vals : [];
  const th = Array.isArray(tahun) ? tahun
           : RTK.isNum(tahun) ? d.map((_, j) => tahun + j) : null;
  if (!d.length || !th) return d.slice(0, n);
  const pasangan = th.map((y, j) => [y, d[j]])
    .filter(([y]) => RTK.isNum(y))
    .sort((a, b) => a[0] - b[0]);
  if (!pasangan.length) return d.slice(0, n);
  return Array.from({ length: n }, (_, c) => {
    const y = pA + c;
    let pilih = pasangan[0];
    for (const pp of pasangan) { if (pp[0] <= y) pilih = pp; else break; }
    return RTK.isNum(pilih[1]) ? pilih[1] : 0;
  });
}

/**
 * Samakan panjang deret laju/elastisitas/laju PDRB dengan jumlah tahun proyeksi;
 * kolom baru diisi nilai terakhir (tanpa ini tahun baru diam-diam bernilai nol).
 */
function selaraskanLaju() {
  const nK = Math.max(0, P.pZ - P.pA + 1);
  const rapikan = bucket => {
    if (!bucket) return;
    Object.keys(bucket).forEach(lab => {
      const v = bucket[lab];
      if (!Array.isArray(v)) { bucket[lab] = new Array(nK).fill(0); return; }
      if (v.length === nK) return;
      const akhir = v.length ? v[v.length - 1] : 0;
      while (v.length < nK) v.push(RTK.isNum(akhir) ? akhir : 0);
      v.length = nK;
    });
  };
  Object.keys(P.laju || {}).forEach(kode => rapikan(P.laju[kode]));
  rapikan(P.elas);
  rapikan(P.gpdrb);
}

/**
 * Satu-satunya pintu ke mesin hitung: RTK.hitung() (engine.js) menjalankan seluruh rumus.
 * Tanpa data sumber, tidak ada rumus yang dijalankan.
 */
function hitungUlang() {
  if (!adaData()) { C = {}; return; }
  selaraskanLaju();
  C = RTK.hitung(RAW, P, TARGET);
}

/** Langkah "Hitung": menjalankan rumus atas berkas yang menunggu di BERKAS. */
function jalankanHitung() {
  if (!BERKAS) {
    const st = $('.up-st');
    if (st) {
      st.className = 'up-st is-bad';
      st.textContent = 'Perhitungan dibatalkan — data/berkas Excel belum tersedia.';
    }
    notify('bad', 'Belum ada data — perhitungan tidak dijalankan',
      'Mesin belum menerima berkas Excel apa pun, jadi tidak ada yang bisa dihitung.<br>' +
      'Masukkan berkas Template RTK Makro (<code>.xlsx</code>) pada kotak unggah di <b>Langkah 1 — Unggah Data</b>, ' +
      'tunggu sampai berkas dinyatakan sah, lalu tekan <b>Hitung</b> lagi.');
    return;
  }
  // Rentang tahun yang tidak masuk akal dicegat di sini, bukan dibiarkan jalan.
  const pr = BERKAS.param;
  if (pr) {
    const salah = [];
    if (!isFinite(pr.hA) || !isFinite(pr.hZ) || pr.hA >= pr.hZ) {
      salah.push('Rentang data historis tidak valid (' + pr.hA + '–' + pr.hZ + ') — ' +
        'tahun awal harus lebih kecil dari tahun akhir.');
    }
    if (!isFinite(pr.pA) || !isFinite(pr.pZ) || pr.pA > pr.pZ) {
      salah.push('Rentang data proyeksi tidak valid (' + pr.pA + '–' + pr.pZ + ').');
    }
    if (isFinite(pr.thDasar) && isFinite(pr.pA) && pr.thDasar >= pr.pA) {
      salah.push('Tahun dasar ' + pr.thDasar + ' tidak boleh sama dengan atau sesudah tahun awal proyeksi ' +
        pr.pA + ' — proyeksinya akan menghitung mundur. Pilih tahun dasar sebelum ' + pr.pA +
        ' atau mulai proyeksi sesudah ' + pr.thDasar + '.');
    }
    if (salah.length) {
      notify('bad', 'Perhitungan tidak dijalankan — parameter belum benar',
        '<ul class="flist">' + salah.map(t => '<li>' + t + '</li>').join('') + '</ul>' +
        'Perbaiki isian parameter di <b>Konfigurasi Awal</b>, lalu tekan <b>Hitung</b> lagi.');
      return;
    }
  }
  try {
    BERKAS.terapkan();
    hitungUlang();       // ← rumus paten dijalankan di sini
  } catch (err) {
    SIAP = false; C = {}; BERKAS.diterapkan = false;
    notify('bad', 'Perhitungan gagal',
      'Terjadi error saat menghitung: <code>' + esc(err.message) + '</code><br>' +
      'Periksa isi berkas, lalu masukkan ulang.');
    render();
    return;
  }
  if (!adaData()) {
    SIAP = false; BERKAS.diterapkan = false;
    notify('bad', 'Perhitungan tidak dijalankan',
      'Berkas terbaca tetapi tidak menghasilkan satu pun tabel BAB II yang bisa dihitung.');
    render();
    return;
  }
  BERKAS.diterapkan = true;
  SIAP = true;
  // Tidak memblokir, tetapi diberitahukan karena sesudah Hitung kartu Parameter tak terlihat.
  const luar = (pr && BERKAS.pilihanTahun && BERKAS.pilihanTahun.length)
    ? tahunHistorisLuar(pr, BERKAS.pilihanTahun) : [];
  if (luar.length) {
    notify('warn', 'Periksa rentang data historis',
      '<ul class="flist">' + luar.map(t => '<li>' + t + '</li>').join('') + '</ul>' +
      'Ubah di <b>Konfigurasi Awal</b> lalu tekan <b>Hitung</b> lagi bila ini tidak disengaja.');
  }
  // Laju PDRB / elastisitas yang tidak ada di berkas diisi baseline
  // historis — diberitahukan, bukan diam-diam (dulu KK jadi datar tanpa peringatan).
  const baseline = pesanBaseline();
  if (baseline) {
    notify('warn', 'Laju PDRB / elastisitas memakai baseline historis',
      baseline.charAt(0).toUpperCase() + baseline.slice(1), undefined, { kunci: 'baseline' });
  }
  if (ASAL_ISIAN.tebakanPdrb) {               // review mentor 5.3: tebakan besar angka diberitahukan
    notify('warn', 'Sheet hasil PDRB dikenali dari besar angkanya',
      'Judul sheet <code>' + esc(ASAL_ISIAN.tebakanPdrb) + '</code> tidak memastikan mana nilai dan mana laju PDRB ' +
      '(judul kosong, atau tidak sesuai dengan isinya), jadi mesin menebak dari besar angkanya (angka di bawah 100 = ' +
      'laju %). Periksa laju PDRB di ' +
      '<b>PDRB · Nilai PDRB</b>.', undefined, { kunci: 'tebakan-pdrb' });
  }
  P.trenUmum = null; P.trenSektor = {};     // rentang tren PDRB mulai lagi dari laju berkas
  XTAB = { awal: 'dasar', stab: null };     // setelan Crosstab kembali ke bawaan
  simpanLajuAwal();
  CATATAN = {}; rumusPop = null; MODAL = null;
  laporHasil('Perhitungan selesai', `Sumber data: <code>${esc(BERKAS.nama)}</code>.`);
  halaman = 'hasil';
  keAtas = true;
  render();
}

/** Salinan dalam laju/elastisitas/laju PDRB saat ini — acuan tombol Reset Laju. */
function simpanLajuAwal() {
  const salin = o => JSON.parse(JSON.stringify(o || {}));
  LAJU_AWAL = { laju: salin(P.laju), elas: salin(P.elas), gpdrb: salin(P.gpdrb) };
}

/** Sesudah menghitung, hasilnya diperiksa ulang lewat cek konsistensi → lencana status. */
function laporHasil(judul, ekstra) {
  const cek = RTK.cekKonsistensi(C);
  const lulus = cek.filter(c => c.lulus).length;
  const neraca = C['_NERACA'] || [];
  const akhir = neraca[neraca.length - 1];
  const semuaLulus = lulus === cek.length;
  let detail = (ekstra ? ekstra + '<br>' : '') +
    `Dihitung pukul ${fmtJam()} · historis ${P.hA}–${P.hZ}, proyeksi ${P.pA}–${P.pZ}, tahun dasar ${P.thDasar}.<br>` +
    `Cek konsistensi: <code>${lulus}/${cek.length}</code> lulus.`;
  if (akhir) {
    detail += `<br>Hasil ${P.pZ} — PUK <code>${fmt(akhir.puk)}</code> · AK <code>${fmt(akhir.ak)}</code> · ` +
      `KK <code>${fmt(akhir.kk)}</code> · TPT <code>${fmtP(akhir.tpt)}%</code>.`;
  }
  const audit = auditKelengkapan();
  // Cek yang gagal hanya karena tabel sumber belum diisi dilaporkan kuning, bukan merah.
  const gagalKosong = cekGagalKarenaKosong(cek, audit);
  const gagalSungguhan = cek.filter(c => !c.lulus && gagalKosong.indexOf(c) < 0);
  if (gagalSungguhan.length) {
    detail += `<br>Perhatian: ${gagalSungguhan.length} cek gagal (${gagalSungguhan.map(c => c.nama).join(', ')}).`;
  }
  if (gagalKosong.length) {
    const kosong = audit.filter(a => a.status === 'kosong' && /^4\.C\./.test(a.proj)).map(a => '<code>' + a.hist + '</code>');
    detail += `<br>Cek ${gagalKosong.map(c => c.no).join(', ')} (${gagalKosong.map(c => c.nama).join(', ')}) ` +
      `tidak lulus karena tabel ${kosong.join(', ')} belum berisi angka — bukan kesalahan hitung. ` +
      'Tanpa tabel itu, cek tersebut lulus.';
  }
  // Tabel yang tidak ada di berkas dilewati cek konsistensi — disebut supaya tidak lolos diam-diam.
  // Daerah kab/kota: tabel menurut Kabupaten/Kota tidak disebut (tidak relevan, ADR-27).
  const lapor = auditKelengkapanLapor(audit);
  const ringkas = ringkasKelengkapan(lapor);
  if (ringkas) detail += `<br>Kelengkapan data: ${ringkas}.`;
  const baseline = pesanBaseline();          // tugas 2 review mentor
  if (baseline) detail += '<br>Nilai awal: ' + baseline;
  // Daerah kab/kota: cek yang gagal HANYA karena tabel Kab/Kota kosong (tidak relevan) tidak menurunkan status.
  const kosongTerlapor = lapor.some(a => a.status === 'kosong' && /^4\.C\./.test(a.proj));
  const lulusBersih = semuaLulus || (!gagalSungguhan.length && gagalKosong.length > 0 && !kosongTerlapor);
  const bersih = lulusBersih && !ringkas;
  const lulusEfektif = !gagalSungguhan.length;
  const judulHasil = bersih ? judul + ' & terverifikasi'
    : lulusEfektif ? judul + ', tetapi data belum lengkap'
                   : judul + ', sebagian cek gagal';
  const nKurang = lapor.length;
  const semuaHilang = lapor.every(a => a.status === 'hilang');
  const semuaKosong = lapor.every(a => a.status === 'kosong');
  STATUS_HASIL = {
    jenis: bersih ? 'ok' : lulusEfektif ? 'warn' : 'bad',
    label: bersih ? 'Terverifikasi'
      : lulusEfektif ? nKurang + ' tabel belum ' + (semuaHilang ? 'ada' : semuaKosong ? 'diisi' : 'lengkap')
                     : gagalSungguhan.length + ' cek gagal',
    judul: judulHasil, detail,
    // Rincian untuk halaman Unduh Hasil — tabel mana yang kurang & cek mana yang gagal.
    kurang: lapor.map(a => ({ ind: a.ind, kar: a.kar, hist: a.hist, status: a.status })),
    gagal: gagalSungguhan.map(c => c.nama)
  };
}

/**
 * Cek konsistensi yang gagal HANYA karena tabel sumbernya ada tetapi belum berisi angka.
 * Kasusnya: cek 4 (Σ4.C.1 = … = Σ4.C.8) — diulang tanpa karakteristik yang kosong,
 * dengan toleransi engine yang sama. Engine dan cek aslinya tidak diubah.
 */
function cekGagalKarenaKosong(cek, audit) {
  const kosong = audit.filter(a => a.status === 'kosong' && /^4\.C\./.test(a.proj)).map(a => a.proj);
  if (!kosong.length) return [];
  return cek.filter(c => {
    if (c.lulus || c.no !== 4) return false;
    const tot = ['4.C.1', '4.C.2', '4.C.3', '4.C.4', '4.C.5', '4.C.6', '4.C.7', '4.C.8']
      .filter(k => kosong.indexOf(k) < 0 && C[k] && C[k].rows.some(r => !r.isJumlah))
      .map(k => RTK.barisJumlah(C[k])).filter(Boolean).map(r => r.vals);
    if (!tot.length) return false;
    let maks = 0;
    tot.forEach(v => v.forEach((x, i) => { maks = Math.max(maks, Math.abs((x || 0) - (tot[0][i] || 0))); }));
    return maks <= c.tol;
  });
}

/**
 * Klik pada tombol (lencana status / tombol "i") mengunci rinciannya terbuka;
 * klik lagi, klik di luar, atau Esc menutupnya (lihat tutupRincian).
 */
function pasangKunciRincian(w, b, kelasDasar, posisikan) {
  const atur = buka => {
    if (buka) posisikan();
    w.className = kelasDasar + (buka ? ' is-buka' : '');
    b.setAttribute('aria-expanded', buka ? 'true' : 'false');
  };
  // Ditutup dari luar (klik di luar / Esc): fokus tombol juga dilepas supaya rinciannya benar-benar hilang.
  w._tutup = () => {
    atur(false);
    if (typeof document !== 'undefined' && document.activeElement === b && typeof b.blur === 'function') b.blur();
  };
  b.onclick = () => atur(!/\bis-buka\b/.test(w.className));
}

/** Tutup rincian yang terkunci terbuka, kecuali yang memuat elemen kecuali. @returns {boolean} ada yang ditutup */
function tutupRincian(kecuali) {
  if (typeof document.querySelectorAll !== 'function') return false;
  let ada = false;
  $$('.is-buka').filter(w => /\binfo-wrap\b/.test(w.className)).forEach(w => {
    if (kecuali && typeof w.contains === 'function' && w.contains(kecuali)) return;
    if (typeof w._tutup === 'function') { w._tutup(); ada = true; }
  });
  return ada;
}

/**
 * Lencana status di navbar sementara disembunyikan. Kodenya tetap ada dan
 * tetap dirender ke #hdStatus; ubah ke true untuk menampilkannya lagi (langkah tur ikut kembali).
 */
const LENCANA_STATUS_TAMPIL = false;

/** Lencana status hasil Hitung di navbar; rinciannya muncul saat disorot, bisa dikunci dengan klik. */
function lencanaStatus(st) {
  const w = el('span', 'info-wrap status-wrap');
  const b = el('button', 'status-hasil is-' + st.jenis, st.label);
  b.type = 'button';
  b.title = 'Ringkasan hasil Hitung — arahkan kursor atau klik untuk rincian';
  b.setAttribute('aria-label', 'Status hasil: ' + st.label);
  const pop = el('div', 'info-pop is-' + st.jenis);
  pop.setAttribute('role', 'tooltip');
  pop.innerHTML = '<div class="status-j">' + st.judul + '</div>' + st.detail;
  // Rincian digeser ke kiri secukupnya di layar sempit supaya tidak keluar layar.
  const posisikan = () => {
    const vw = (document.documentElement && document.documentElement.clientWidth) || window.innerWidth || 0;
    if (!vw || typeof b.getBoundingClientRect !== 'function' || !pop.style) return;
    const r = b.getBoundingClientRect();
    const lebar = Math.min(520, vw - 32);
    const kiri = Math.min(-8, vw - 16 - lebar - r.left);
    pop.style.width = lebar + 'px';
    pop.style.left = kiri + 'px';
    pop.style.setProperty('--panah-kiri', (10 - kiri) + 'px');
  };
  w.onmouseenter = posisikan;
  b.onfocus = posisikan;
  pasangKunciRincian(w, b, 'info-wrap status-wrap', posisikan);
  w.appendChild(b);
  w.appendChild(pop);
  return w;
}

/* ── Kerangka ─────────────────────────────────────────────────────── */
/**
 * Menyusun ulang halaman (indikator hanya tampil bila sudah Hitung). Posisi gulir
 * dipertahankan; keAtas menggulung ke atas saat pindah halaman/indikator.
 */
function render() {
  const posisi = {};
  $$('.lembar-scroll').forEach(e => {
    if (e.dataset && e.dataset.kunci && e.scrollLeft) posisi[e.dataset.kunci] = e.scrollLeft;
  });
  const gulirY = window.scrollY || 0;
  const masuk = keAtas;
  const karMasuk = animKar;
  animKar = false;

  // Tampilan lembar kerja (Opsi C): tidak ada halaman Unggah Data terpisah — sesudah ada hasil, selalu lembar hasil.
  const lembar = TAMPILAN === 'lembar';
  if (lembar && SIAP && halaman !== 'hasil') halaman = 'hasil';
  renderTombolTampilan();
  renderKepala();
  renderPita();
  renderBarLangkah();
  renderBarIndikator(masuk);
  renderTabLembar();
  sembunyikanRumusMelayang();
  const main = $('#main');
  main.innerHTML = '';
  if (lembar && !SIAP) {
    const pb = panelBukaBerkas();
    if (masuk) pb.className += ' is-masuk';
    main.appendChild(pb);
  } else if (halaman === 'unduh' && SIAP) {
    // Langkah 4 — Unduh Hasil: unduhan Excel & Word di halaman sendiri, bukan di navbar.
    const pu = panelUnduhHasil();
    if (masuk) pu.className += ' is-masuk';
    main.appendChild(pu);
  } else if (halaman !== 'hasil' || !SIAP) {
    // Animasi masuk hanya saat halaman dibuka, bukan tiap parameter diubah.
    const pu = panelUnggah();
    if (masuk) pu.className += ' is-masuk';
    main.appendChild(pu);
  } else {
    const nota = notaTertunda();
    if (nota) main.appendChild(nota);
    const pi = panelIndikator();
    if (masuk) pi.className += ' is-masuk';
    else if (karMasuk) pi.className += ' is-kar-baru';
    main.appendChild(pi);
    const pop = popRumus();
    if (pop) main.appendChild(pop);
  }
  renderMenuInd();
  renderMenuPanduan();
  const modal = jendelaModal();
  if (modal) main.appendChild(modal);

  $$('.lembar-scroll').forEach(e => {
    const v = e.dataset && posisi[e.dataset.kunci];
    if (v) e.scrollLeft = v;
  });
  if (keAtas) { window.scrollTo({ top: 0, behavior: 'auto' }); keAtas = false; }
  else if (gulirY) window.scrollTo({ top: gulirY, behavior: 'auto' });
  posisikanRumusKunci();
  if (fokusBerikut) {
    const f = typeof document.getElementById === 'function'
      ? document.getElementById(fokusBerikut) : $('#' + fokusBerikut);
    fokusBerikut = null;
    if (f && typeof f.focus === 'function') { f.focus(); if (typeof f.select === 'function') f.select(); }
  }
  selBaru = null;
  jadwalTur();
  renderStatusSimpan();
  jadwalSimpan();
}

/**
 * Langkah 1 punya tampilan sendiri walau berkas sudah masuk. Berisi BERKAS yang sedang
 * ditampilkan di Langkah 1 (null = halaman Unggah Data menampilkan Konfigurasi Awal). Berkas baru otomatis
 * kembali ke Konfigurasi Awal karena objeknya berbeda.
 */
let LIHAT_L1 = null;
const diLangkah1 = () => !!BERKAS && LIHAT_L1 === BERKAS && halaman === 'unggah' && !MENGHITUNG;

/** Pindah halaman ('unggah' | 'hasil' | 'unduh') dan gulung ke atas. l1 = tampilkan Langkah 1 (Unggah Data). */
function keHalaman(h, l1) {
  halaman = h; rumusPop = null; menuInd = null; keAtas = true;
  LIHAT_L1 = l1 && h === 'unggah' ? BERKAS : null;
  render();
}

/** Pilih indikator di bar atas — karakteristik kembali ke yang pertama. */
function pilihIndikator(id) {
  const ind = INDIKATOR.find(i => i.id === id);
  if (!ind) return;
  indAktif = id; karAktif = ind.kar[0].id; rumusPop = null; menuInd = null; keAtas = true;
  render();
}

/** Pilih karakteristik di dalam indikator yang sedang dibuka. */
function pilihKar(id) {
  karAktif = id; rumusPop = null; menuInd = null; animKar = true;
  render();
}

/* ── Dropdown karakteristik di bar indikator ───────────────────────── */
/**
 * Indikator yang tombol barnya membuka dropdown karakteristik dulu (pindah halaman baru
 * terjadi sesudah karakteristik dipilih): semua yang punya lebih dari satu karakteristik,
 * termasuk Hasil Proyeksi (pilihannya = kelompok). Semua indikator (termasuk PDRB & Produktivitas)
 * punya subbab. Sub-tab (.kartab) hanya tersisa sebagai cadangan.
 */
const pakaiDropdown = ind => !!ind && ind.kar.length > 1;

/** Kode tabel yang ditampilkan di dropdown & label judul. */
const kodeKar = kar => kar.elasMode ? 'R16'
  : kar.tampil === 'hist' ? kar.hist
  : kar.proj ? kar.proj + (kar.projT ? ' · ' + kar.projT : '')
  : (kar.hist || '');
/** id indikator yang dropdown-nya sedang terbuka (null = tertutup). */
let menuInd = null;

/**
 * Tombol tempat dropdown menempel: tombol bar indikator (tampilan langkah) atau tab indikator
 * di bawah layar (tampilan lembar — dropdown dibuka ke ATAS).
 */
const SEL_TOMBOL_IND = () => TAMPILAN === 'lembar' ? '.tl-tab-ind' : '.ib';
const tombolMenuInd = id => (document.querySelector
  ? document.querySelector(SEL_TOMBOL_IND() + '[data-ind="' + id + '"]') : null);

/** Klik tombol indikator berdropdown: buka/tutup dropdown, belum pindah halaman. */
function bukaMenuInd(id) {
  menuInd = menuInd === id ? null : id;
  rumusPop = null;
  renderKepala();
  renderBarIndikator(false);
  renderTabLembar();
  renderMenuInd(true);
}

function tutupMenuInd(kembalikanFokus) {
  if (!menuInd) return false;
  const id = menuInd;
  menuInd = null;
  renderBarIndikator(false);
  renderTabLembar();
  renderMenuInd();
  if (kembalikanFokus) {
    const b = tombolMenuInd(id);
    if (b && typeof b.focus === 'function') b.focus();
  }
  return true;
}

/** Pilih karakteristik dari dropdown → pindah ke indikator itu pada karakteristik tersebut. */
function pilihDariMenuInd(indId, karId) {
  const ind = INDIKATOR.find(i => i.id === indId);
  if (!ind || !ind.kar.some(k => k.id === karId)) return;
  menuInd = null;
  if (indAktif === indId) { pilihKar(karId); return; }
  indAktif = indId; karAktif = karId; rumusPop = null; keAtas = true;
  render();
}

/**
 * Status "belum ada data" untuk SEMUA karakteristik, bukan hanya indikator berumus.
 * Tabel dianggap berisi bila ada angka bukan nol pada baris datanya — tabel template yang sel-selnya kosong
 * atau nol semua (mis. Kab/Kota yang tidak diisi) dianggap kosong. Hanya penanda tampilan, tidak menghitung.
 */
const adaAngkaTabel = t => !!t && Array.isArray(t.rows) &&
  t.rows.some(r => !r.isJumlah && (r.vals || []).some(v => typeof v === 'number' && v !== 0));
const adaAngkaGrid = g => Array.isArray(g) &&
  g.some((r, ri) => ri >= 2 && Array.isArray(r) && r.some(v => typeof v === 'number' && v !== 0));
const tabelBerisi = kode => !!kode &&
  (adaAngkaTabel(C[kode]) || adaAngkaTabel(EXCEL[kode]) || !!(ODD[kode] && adaAngkaGrid(ODD[kode].grid)));
const karKosong = (ind, kar) => {
  if (!kar || !ind) return false;
  if (ind.hasilMode) {            // kelompok Hasil Proyeksi kosong bila semua karakteristik indikatornya kosong
    const sub = INDIKATOR.find(i => i.id === kar.ind);
    const daftar = sub ? sub.kar.filter(k => k.proj && !k.elasMode) : [];
    return daftar.length > 0 && daftar.every(k => karKosong(sub, k));
  }
  if (ind.dukungMode) return !tabelBerisi(kar.hist) && !tabelBerisi(kar.proj);
  if (ind.pelatihanMode) {
    if (kar.jenis) return !PELATIHAN.some(b => b.jenis === kar.jenis && (b.baris || []).length);
    return !tabelBerisi(kar.proj);   // Tambahan KK 4.E.1 / 4.F.1 dari berkas
  }
  if (ind.crosstabMode) {
    try { const d = dataCrosstab(kar); return !d || !!d.galat; } catch (e) { return true; }
  }
  if (kar.elasMode) {
    const eh = C['_ELAS_HIST'];
    return !eh || !eh.rows || !eh.rows.some(r => typeof r.E === 'number');
  }
  if (kar.lajuPdrb) return !adaAngkaTabel(C[kar.proj]) && !adaAngkaTabel(C[kodeNilaiPdrb()]);
  if (kar.tampil === 'hist') return !adaAngkaTabel(C[kar.hist]);   // subbab Produktivitas
  if (kar.tampil === 'proj') return !adaAngkaTabel(C[kar.proj]);
  if (!kar.proj) return false;
  return !adaAngkaTabel(C[kar.proj]) && !(kar.hist && adaAngkaTabel(C[kar.hist]));
};

/** Gambar (ulang) dropdown di #main; posisinya melayang tepat di bawah tombolnya. */
function renderMenuInd(fokusAwal) {
  const lama = $('#menuInd');
  if (lama && lama.parentNode) lama.parentNode.removeChild(lama);
  if (!menuInd || !SIAP || halaman !== 'hasil') { menuInd = null; return; }
  const ind = INDIKATOR.find(i => i.id === menuInd);
  const main = $('#main');
  if (!ind || !main) return;
  const m = el('div', 'ind-menu');
  m.id = 'menuInd';
  m.setAttribute('role', 'menu');
  m.setAttribute('aria-label', 'Karakteristik ' + ind.label);
  m.appendChild(el('div', 'ind-menu-j', (ind.hasilMode ? 'Pilih kelompok ' : 'Pilih karakteristik ') + ind.label));
  const tombol = [];
  ind.kar.forEach(kar => {
    const on = indAktif === ind.id && karAktif === kar.id;
    const b = el('button', 'ind-menu-b' + (on ? ' is-on' : ''));
    b.type = 'button';
    b.setAttribute('role', 'menuitem');
    b.dataset.kar = kar.id;
    const teks = el('span', 'ind-menu-l');
    teks.appendChild(el('span', 'ind-menu-n', kar.label));
    if (karKosong(ind, kar)) teks.appendChild(el('span', 'ind-menu-k', 'belum ada data'));
    b.appendChild(teks);
    if (kodeKar(kar)) b.appendChild(el('span', 'ind-menu-kode', kodeKar(kar)));
    if (on) b.setAttribute('aria-current', 'true');
    b.onclick = () => pilihDariMenuInd(ind.id, kar.id);
    tombol.push(b);
    m.appendChild(b);
  });
  // Panah atas/bawah, Home/End berpindah antarpilihan; Tab menutup dropdown.
  m.onkeydown = e => {
    const i = tombol.indexOf(document.activeElement);
    const ke = j => { const t = tombol[(j + tombol.length) % tombol.length]; if (t && t.focus) t.focus(); };
    if (e.key === 'ArrowDown') { e.preventDefault(); ke(i + 1); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); ke(i < 0 ? tombol.length - 1 : i - 1); }
    else if (e.key === 'Home') { e.preventDefault(); ke(0); }
    else if (e.key === 'End') { e.preventDefault(); ke(tombol.length - 1); }
    else if (e.key === 'Tab') tutupMenuInd(false);
  };
  main.appendChild(m);
  posisikanMenuInd();
  ikutiMenuInd();
  if (fokusAwal) {
    const awal = tombol.find(b => / is-on/.test(b.className)) || tombol[0];
    if (awal && typeof awal.focus === 'function') awal.focus({ preventScroll: true });
  }
}

/**
 * Letakkan dropdown menempel pada tombolnya (tetap di dalam layar): di bawah tombol bar indikator,
 * atau di ATAS tab indikator pada tampilan lembar (tab ada di tepi bawah layar).
 */
/** Dropdown membuka ke atas bila tombolnya di separuh bawah layar (bar indikator di bawah, tab lembar). */
const menuKeAtas = r => TAMPILAN === 'lembar' || (r && r.top > (window.innerHeight || 0) / 2);

function posisikanMenuInd() {
  const m = $('#menuInd');
  if (!m || !menuInd || !document.querySelector) return;
  const b = tombolMenuInd(menuInd);
  if (!b || typeof b.getBoundingClientRect !== 'function') return;
  const r = b.getBoundingClientRect();
  const lebar = m.offsetWidth || 260;
  // Lebar layar TANPA scrollbar (clientWidth), supaya dropdown paling kanan tidak menutupi scrollbar.
  const lebarLayar = (document.documentElement && document.documentElement.clientWidth) || window.innerWidth || 0;
  const kiri = Math.max(8, Math.min(r.left, lebarLayar - lebar - 8));
  m.style.left = kiri + 'px';
  if (menuKeAtas(r)) {
    // Ke atas: tinggi dibatasi sampai tepi atas layar, lalu diletakkan tepat di atas tab.
    m.style.maxHeight = Math.max(160, r.top - 18) + 'px';
    m.style.top = Math.max(8, r.top - (m.offsetHeight || 0) - 6) + 'px';
    aturKelas(m, 'is-atas', true);
    return;
  }
  m.style.top = (r.bottom + 6) + 'px';
  // Layar pendek: dropdown berhenti di tepi bawah layar dan bisa digulir.
  if (window.innerHeight) m.style.maxHeight = Math.max(160, window.innerHeight - r.bottom - 18) + 'px';
}

/**
 * Selama dropdown terbuka, posisinya diikutkan ke tombolnya tiap frame — bukan hanya saat event
 * scroll/resize. Tombol bisa bergeser tanpa event scroll (mis. tinggi navbar berubah saat penanda
 * "Tersimpan otomatis" muncul, notifikasi, gambar dimuat, bar menempel); tanpa ini dropdown tertinggal
 * di posisi lamanya (melayang jauh di bawah tombolnya).
 */
let ikutMenuId = 0;
function ikutiMenuInd() {
  if (typeof requestAnimationFrame !== 'function') return;
  if (ikutMenuId) return;
  let posTerakhir = '';
  const langkah = () => {
    ikutMenuId = 0;
    const m = $('#menuInd');
    if (!menuInd || !m) return;                    // dropdown tertutup: berhenti
    const b = tombolMenuInd(menuInd);
    if (b && typeof b.getBoundingClientRect === 'function') {
      const r = b.getBoundingClientRect();
      const pos = Math.round(r.left) + ',' + Math.round(r.top) + ',' + Math.round(r.bottom);
      // Dropdown ke bawah: atasnya harus 6px di bawah tombol; bila menyimpang (apa pun sebabnya), pasang ulang.
      const rm = typeof m.getBoundingClientRect === 'function' ? m.getBoundingClientRect() : null;
      const melenceng = !!rm && (menuKeAtas(r) ? Math.abs(rm.bottom - (r.top - 6)) > 1 : Math.abs(rm.top - (r.bottom + 6)) > 1);
      if (pos !== posTerakhir || melenceng) { posTerakhir = pos; posisikanMenuInd(); }
    }
    ikutMenuId = requestAnimationFrame(langkah);
  };
  ikutMenuId = requestAnimationFrame(langkah);
}

/** Peringatan: ada berkas baru yang belum dihitung, jadi angka yang tampil masih yang lama. */
function notaTertunda() {
  if (!BERKAS || BERKAS.diterapkan) return null;
  const n = el('div', 'note is-warn nota-atas');
  const lembar = TAMPILAN === 'lembar';
  n.innerHTML = '<b>Angka di bawah belum diperbarui.</b> Berkas <b>' + esc(BERKAS.nama) +
    '</b> beserta parameternya sudah siap, tetapi belum dihitung — ini muncul juga ' +
    'kalau parameter baru saja diubah. ' +
    (lembar ? 'Tekan <b>Hitung</b> di pita atas supaya hasilnya memakai setelan terbaru.'
            : 'Buka halaman <b>Unggah Data</b> lalu tekan <b>Hitung</b> supaya hasilnya memakai setelan terbaru.');
  const b = el('button', 'mini nota-aksi', lembar ? 'Hitung sekarang' : 'Ke Unggah Data');
  b.type = 'button';
  b.onclick = lembar ? tekanHitung : () => keHalaman('unggah');
  n.appendChild(b);
  return n;
}

function renderKepala() {
  $('#hdTahun').textContent = SIAP ? `data ${P.hA}–${P.hZ} · proyeksi ${P.pA}–${P.pZ}`
    : BERKAS ? 'berkas siap dihitung · historis ' + BERKAS.hA + '–' + BERKAS.hZ
    : 'menunggu berkas Excel';
  const status = $('#hdStatus');
  if (status) {
    status.innerHTML = '';
    if (SIAP && STATUS_HASIL) status.appendChild(lencanaStatus(STATUS_HASIL));
    status.hidden = !LENCANA_STATUS_TAMPIL;
    if (status.style) status.style.display = LENCANA_STATUS_TAMPIL ? '' : 'none';
  }
  // Navbar tidak punya tombol pindah halaman: pindah langkah lewat bar 4 langkah (barLangkah()).
  const aksi = $('#hdAksi');
  if (aksi) aksi.innerHTML = '';
}

/** Bar atas berisi 11 indikator bernomor — hanya tampil di halaman hasil. */
function renderBarIndikator(masuk) {
  const bar = $('#indBar');
  if (!bar) return;
  bar.innerHTML = '';
  const tampil = SIAP && halaman === 'hasil' && TAMPILAN !== 'lembar';   // tampilan lembar memakai tab di bawah
  bar.className = 'indbar' + (tampil ? '' : ' is-sembunyi') + (tampil && masuk ? ' is-masuk' : '');
  // Bar menempel di BAWAH layar: <html data-indbar="bawah"> untuk CSS.
  const akar = document.documentElement;
  if (akar && typeof akar.setAttribute === 'function') {
    if (tampil) akar.setAttribute('data-indbar', 'bawah'); else if (typeof akar.removeAttribute === 'function') akar.removeAttribute('data-indbar');
  }
  if (!tampil) return;
  INDIKATOR.forEach(ind => {
    const aktif = ind.id === indAktif;
    const b = el('button', 'ib' + (aktif ? ' is-on' : ''));
    b.type = 'button';
    b.dataset.ind = ind.id;
    b.setAttribute('aria-pressed', aktif ? 'true' : 'false');
    b.title = ind.judul;
    b.appendChild(el('span', 'ib-no', String(ind.no)));
    b.appendChild(el('span', 'ib-l', ind.label));
    if (pakaiDropdown(ind)) {
      // Tombol berdropdown: pilih karakteristik dulu, baru pindah.
      const buka = menuInd === ind.id;
      if (buka) b.className += ' is-buka';
      b.setAttribute('aria-haspopup', 'menu');
      b.setAttribute('aria-expanded', buka ? 'true' : 'false');
      b.title = ind.judul + ' — pilih karakteristik';
      b.appendChild(el('span', 'ib-caret', '▾'));
      b.onclick = () => bukaMenuInd(ind.id);
      b.onkeydown = e => {
        if (e.key === 'ArrowDown' && menuInd !== ind.id) { e.preventDefault(); bukaMenuInd(ind.id); }
      };
    } else {
      b.onclick = () => pilihIndikator(ind.id);
    }
    bar.appendChild(b);
  });
  bar.onscroll = () => posisikanMenuInd();
}

/* ── Halaman: Unggah Data ─────────────────────────────────────────── */
/** Tabel BAB II wajib: tanpa PUK & TPAK pengendali, Bab III–V tidak terbentuk. */
const TABEL_WAJIB = [
  ['2.C.1', 'PUK menurut Golongan Umur (pengendali)'],
  ['2.D.1', 'TPAK menurut Golongan Umur (pengendali)']
];
/** Tidak wajib, tetapi tanpa ini sebagian bab keluar kosong — cukup diperingatkan. */
const TABEL_DISARANKAN = [
  ['2.F.1', 'Penduduk yang bekerja menurut Lapangan Usaha (dasar Bab IV)']
];

/**
 * DATA EXISTING MINIMAL agar mesin dapat menghitung.
 * Empat tabel BAB II, masing-masing berisi angka di tahun awal DAN tahun akhir historis.
 * Laju CAGR (R05) hanya memakai dua titik itu, jadi tahun di antaranya boleh kosong.
 * Berkas yang kurang ditolak dengan daftar periksa ✓/✗ (periksaDataMinimum).
 * TABEL_WAJIB di atas sengaja tidak diubah: daftar itu juga menentukan tahun historis (tebakParameter).
 */
const DATA_MINIMUM = [
  { kode: '2.C.1', nama: 'PUK menurut Golongan Umur' },
  { kode: '2.D.1', nama: 'TPAK menurut Golongan Umur' },
  { kode: '2.F.1', nama: 'Penduduk yang Bekerja menurut Lapangan Usaha' },
  { kode: 'PDRB', nama: 'Nilai PDRB menurut Lapangan Usaha', pdrb: true }
];

/**
 * Periksa data minimum pada tahun awal (hA) dan akhir (hZ) historis.
 * Status per tahun: 'ok' · 'kosong' (tidak ada angka > 0) · 'kolom' (kolom tahunnya tidak ada) ·
 * 'struktur' (PDRB baru berisi struktur %, baris "PDRB ( miliar )" belum diisi).
 * @returns {{ok:boolean, daftar:Array<{kode,nama,ada,ok,tahun:Array<{y,status}>,barisKosong:string[]}>}}
 */
function periksaDataMinimum(raw, hA, hZ) {
  const daftar = DATA_MINIMUM.map(d => {
    let t = raw[d.kode], kode = d.kode;
    if (d.pdrb) {
      const p = RTK.pisahPdrb(raw);
      t = p.nilai || null;
      // Kedua sheet PDRB kosong: belum jelas mana yang dipakai, jadi keduanya disebut.
      const berisi = t && t.rows.some(r => !RTK.isSkip(r.label) && r.vals.some(v => RTK.isNum(v) && v !== 0));
      kode = !t || !berisi ? '2.A.1/2.A.2' : t === raw['2.A.2'] ? '2.A.2' : '2.A.1';
    }
    const ada = !!(t && t.rows && t.years);
    // Baris ringkasan "Laju Pertumbuhan" di tabel nilai PDRB (mis. berkas Sulteng) bukan sektor.
    const sektor = ada ? t.rows.filter(r => !RTK.isSkip(r.label) &&
      !(d.pdrb && /^laju|pertumbuhan/i.test(String(r.label).trim()))) : [];
    const cek = y => {
      const i = ada ? t.years.indexOf(y) : -1;
      if (i < 0) return 'kolom';
      const isi = sektor.map(r => r.vals[i]).filter(RTK.isNum);
      const jml = isi.reduce((a, b) => a + b, 0);
      if (!isi.length || jml <= 0) return 'kosong';
      if (d.pdrb && Math.abs(jml - 100) <= 0.5) return 'struktur';
      return 'ok';
    };
    const tahun = ada ? [hA, hZ].map(y => ({ y, status: cek(y) })) : [];
    // Baris yang kosong di salah satu ujung: tidak menolak berkas, cukup diperingatkan.
    const barisKosong = ada ? sektor.filter(r => [hA, hZ].some(y => {
      const i = t.years.indexOf(y);
      return i >= 0 && !RTK.isNum(r.vals[i]);
    })).map(r => String(r.label).trim()) : [];
    return { kode, nama: d.nama, pdrb: !!d.pdrb, ada, ok: ada && tahun.every(x => x.status === 'ok'), tahun, barisKosong };
  });
  return { ok: daftar.every(d => d.ok), daftar };
}

/** Daftar periksa data minimum (HTML) untuk pesan penolakan berkas. */
function htmlDataMinimum(cek, hA, hZ, dariSetting) {
  const ket = d => {
    if (!d.ada) return 'sheet tidak ada';
    if (d.ok) return d.tahun.map(x => x.y + ' ✓').join(' · ');
    const th = st => d.tahun.filter(x => x.status === st).map(x => x.y).join(' dan ');
    return [
      th('kosong') && 'tahun ' + th('kosong') + ' belum berisi angka',
      th('kolom') && 'tidak ada kolom tahun ' + th('kolom'),
      th('struktur') && 'tahun ' + th('struktur') + ' baru berisi struktur (%) — isi juga baris "PDRB ( miliar )"'
    ].filter(Boolean).join(' · ') +
      (d.pdrb && d.tahun.some(x => x.status === 'kosong') ? ' (template: isi nilai PDRB miliar Rp di 2.A.2, atau struktur % + baris "PDRB ( miliar )")' : '');
  };
  return '<b>Data minimum belum lengkap.</b> Mesin butuh 4 tabel berikut, masing-masing berisi angka di tahun awal (<b>' +
    hA + '</b>) dan tahun akhir (<b>' + hZ + '</b>) historis' + (dariSetting ? ' sesuai sheet Setting' : '') +
    '. Tahun di antaranya boleh kosong.' +
    '<ul class="flist cek-minimum">' + cek.daftar.map(d =>
      '<li class="' + (d.ok ? 'is-ok' : 'is-bad') + '">' + (d.ok ? '✓' : '✗') + ' <code>' + d.kode + '</code> ' +
      esc(d.nama) + ' — ' + ket(d) + '</li>').join('') + '</ul>';
}

const fmtUkuran = b => b < 1024 ? b + ' B'
  : b < 1048576 ? (b / 1024).toFixed(1).replace('.', ',') + ' KB'
  : (b / 1048576).toFixed(1).replace('.', ',') + ' MB';

/** Ikon garis (SVG) untuk halaman Unggah Data. */
const SVG_UG = {
  cek: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7"/></svg>',
  awas: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 3 2 20h20L12 3z"/><path d="M12 10v4M12 17h.01"/></svg>',
  kunci: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>',
  perisai: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 3 4 6v6c0 4.5 3.4 8 8 9 4.6-1 8-4.5 8-9V6l-8-3z"/></svg>',
  cekKecil: '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="m5 12.5 4.5 4.5L19 7"/></svg>',
  ulang: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 12a8 8 0 1 0 2.3-5.7M4 4v4h4"/></svg>',
  hitung: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8M8 12h.01M12 12h.01M16 12h.01M8 16h.01M12 16h.01M16 16h.01"/></svg>',
  // Panah kanan untuk tombol "Lanjut ke Langkah 2"
  lanjut: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>'
};

/**
 * Ikon garis (SVG) untuk judul jendela, pintasan, dan tombol kecil — satu gaya dengan SVG_UG, warna = currentColor.
 * Dipakai sebagai pengganti emoji supaya tampilannya sama di semua sistem operasi. Ikon berkas Excel tetap gambar Excel.
 */
const GARIS = 'fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';
const SVG_IKON = {
  grafik: '<svg width="24" height="24" viewBox="0 0 24 24" ' + GARIS + '><path d="M4 20h16"/><path d="M7 16v-5M12 16V7M17 16v-9"/></svg>',
  papan: '<svg width="24" height="24" viewBox="0 0 24 24" ' + GARIS + '><rect x="5" y="4" width="14" height="17" rx="2"/>' +
    '<path d="M9 2.5h6v3H9z"/><path d="M8.5 11h7M8.5 15h5"/></svg>',
  salin: '<svg width="24" height="24" viewBox="0 0 24 24" ' + GARIS + '><rect x="9" y="9" width="11" height="11" rx="2"/>' +
    '<path d="M5 15V6a2 2 0 0 1 2-2h8"/></svg>',
  info: '<svg width="16" height="16" viewBox="0 0 24 24" ' + GARIS + '><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>',
  suaraNyala: '<svg width="18" height="18" viewBox="0 0 24 24" ' + GARIS + '><path d="M4 9h3l5-4v14l-5-4H4z"/>' +
    '<path d="M16 9.5a3.5 3.5 0 0 1 0 5M18.5 7a7 7 0 0 1 0 10"/></svg>',
  suaraMati: '<svg width="18" height="18" viewBox="0 0 24 24" ' + GARIS + '><path d="M4 9h3l5-4v14l-5-4H4z"/>' +
    '<path d="m16 10 5 5M21 10l-5 5"/></svg>'
};
/** Span ikon SVG (dekoratif, disembunyikan dari pembaca layar). */
function ikonSvg(kelas, svg) {
  const s = el('span', kelas);
  s.setAttribute('aria-hidden', 'true');
  s.innerHTML = svg;
  return s;
}

/**
 * Langkah yang sedang dibuka — mengikuti HALAMAN, bukan hanya keadaan data:
 * halaman hasil = 4; Unggah Data: menghitung = 3, ada berkas = 2 (Periksa parameter), kosong = 1.
 */
/**
 * 4 langkah (sama dengan mesin RTK mentor):
 * 1 Unggah Data · 2 Konfigurasi Awal (parameter + tombol Hitung) · 3 Lembar Kerja (halaman indikator,
 * semua angka hasil hitung) · 4 Unduh Hasil (halaman unduhan Excel & Word).
 */
function langkahAktif() {
  if (halaman === 'unduh' && SIAP) return 4;
  if (halaman === 'hasil' && SIAP) return 3;
  if (MENGHITUNG) return 3;
  if (diLangkah1()) return 1;
  return BERKAS ? 2 : 1;
}

/**
 * Bar langkah: Unggah Data → Konfigurasi Awal → Lembar Kerja → Unduh Hasil. Tampil di halaman Unggah Data
 * dan (sebagai langkah mini di navbar) di Lembar Kerja & Unduh Hasil, jadi pengguna selalu tahu posisinya.
 */
function daftarLangkah() {
  const sudahMasuk = !!BERKAS;
  const sudahHitung = !!(SIAP && BERKAS && BERKAS.diterapkan);
  const aktif = langkahAktif();
  const status = i => aktif === i ? 'now'
    : i === 1 ? (sudahMasuk ? 'done' : '')
    : i === 2 ? ((aktif > 2 || sudahHitung) ? 'done' : '')
    : i === 3 ? (sudahHitung ? 'done' : '')   // Lembar Kerja sudah terisi (✓) begitu Hitung dijalankan
    : '';
  // [label, keterangan, status, label pendek (langkah mini di navbar)] — keterangan "Langkah N" tampil di atas nama.
  return [
    ['Unggah Data',      'Langkah 1', status(1), 'Unggah Data'],
    ['Konfigurasi Awal', 'Langkah 2', status(2), 'Konfigurasi Awal'],
    ['Lembar Kerja',     'Langkah 3', status(3), 'Lembar Kerja'],
    ['Unduh Hasil',      'Langkah 4', status(4), 'Unduh Hasil']
  ];
}
/** Lingkaran nomor langkah: angka TETAP tampil; langkah selesai diberi lencana ✓ kecil. */
function dotLangkah(kelas, i, s) {
  const d = el('span', kelas, String(i + 1));
  if (s === 'done') d.appendChild(el('span', 'dot-cek', '✓'));
  return d;
}
function barLangkah() {
  const langkah = daftarLangkah();
  // Langkah BISA DIKLIK untuk pindah halaman (navbar tidak punya tombol pindah).
  // Langkah yang belum bisa dibuka (mis. Lembar Kerja sebelum Hitung) bertanda terkunci; bila diklik,
  // keLangkah() memberi tahu apa yang perlu dilakukan dulu. Langkah yang sedang dibuka tidak bisa diklik.
  const w = el('ol', 'steps');
  w.setAttribute('aria-label', 'Tahapan kerja — klik langkah untuk pindah halaman');
  const sudahHitung = !!(SIAP && BERKAS && BERKAS.diterapkan);
  const bisaBuka = i => i === 0 ? true : i === 1 ? !!BERKAS : sudahHitung;
  langkah.forEach(([l, sub, s], i) => {
    const kunci = s !== 'now' && !bisaBuka(i);
    // Tiga wujud yang berbeda — siap dibuka (biru muda + "Siap"), terkunci (pudar + gembok),
    // sedang dibuka (tidak berubah saat disorot). Langkah selesai tetap hijau ✓.
    const siap = !s && !kunci;
    const d = el('li', 'step' + (s ? ' is-' + s : '') + (kunci ? ' is-terkunci' : '') + (siap ? ' is-siap' : ''));
    const ket = s === 'done' ? ' (selesai)' : s === 'now' ? ' (sedang dikerjakan)' : kunci ? ' (belum bisa dibuka)' : ' (siap dibuka)';
    d.setAttribute('aria-label', 'Langkah ' + (i + 1) + ': ' + l + ket);
    if (s === 'now') d.setAttribute('aria-current', 'step');
    else {
      d.setAttribute('role', 'button');
      d.setAttribute('tabindex', '0');
      // Keterangan sama dengan pesan yang muncul saat diklik.
      d.title = kunci ? (!BERKAS ? 'Unggah berkas Excel dulu' : 'Tekan Hitung di Langkah 2 dulu')
        : 'Buka Langkah ' + (i + 1) + ' — ' + l;
      d.onclick = () => keLangkah(i + 1);
      d.onkeydown = e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); keLangkah(i + 1); } };
    }
    d.appendChild(dotLangkah('step-dot', i, s));
    const t = el('span', 'step-txt');
    // Seperti mesin RTK mentor: "Langkah N" kecil di atas, nama langkah di bawahnya.
    t.appendChild(el('span', 'step-sub', sub));
    t.appendChild(el('b', 'step-l', l));
    d.appendChild(t);
    if (siap) d.appendChild(el('span', 'step-tag', 'Siap'));
    if (kunci) {
      const g = el('span', 'step-gembok');
      g.setAttribute('aria-hidden', 'true');
      g.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" ' +
        'stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>';
      d.appendChild(g);
    }
    w.appendChild(d);
  });
  return w;
}

/**
 * Menuju bagian sebuah langkah (gulir & sorot). Bar langkah kini hanya status (tidak bisa diklik);
 * fungsi ini tetap dipakai pemanggil lain/uji. Langkah 2–4 baru bisa setelah berkas Excel dimasukkan.
 */
function keLangkah(i) {
  if (i > 1 && !BERKAS) {
    notify('warn', 'Unggah berkas Excel dulu',
      'Langkah ' + i + ' baru bisa dibuka setelah <b>Langkah 1 — Unggah Data</b>. ' +
      'Pilih berkasnya, atau unduh template Excel bila belum punya.', 0, { kunci: 'langkah' });
    sorotBagian('kotakUnggah');
    return;
  }
  if (i >= 3) {
    const tuju = i === 4 ? 'unduh' : 'hasil';
    if (SIAP && BERKAS.diterapkan) { if (halaman !== tuju) keHalaman(tuju); return; }
    if (halaman !== 'unggah' || diLangkah1()) keHalaman('unggah');
    notify('warn', 'Tekan Hitung dulu',
      (i === 4 ? 'Hasil baru bisa diunduh' : 'Lembar Kerja baru terisi') +
      ' setelah tombol <b>Hitung</b> di <b>Langkah 2 — Konfigurasi Awal</b> dijalankan atas berkas ini.', 0, { kunci: 'langkah' });
    sorotBagian('btnHitung');
    return;
  }
  // Dari Lembar Kerja / Unduh Hasil: kembali ke Unggah Data dulu (berkas, hasil, dan laju tetap), lalu sorot bagiannya.
  // Langkah 1 membuka tampilan Unggah Data sendiri (Langkah 1 tersorot), bukan Konfigurasi Awal.
  if (i === 1) {
    if (BERKAS) keHalaman('unggah', true);
    else if (halaman !== 'unggah') keHalaman('unggah');
    sorotBagian($('#kotakUnggah') ? 'kotakUnggah' : 'kartuBerkas');
    return;
  }
  if (halaman !== 'unggah' || diLangkah1()) keHalaman('unggah');
  sorotBagian($('#kartuParam') ? 'kartuParam' : 'kartuBerkas');
}

/**
 * Langkah mini di navbar: di halaman hasil bar 4 langkah pindah ke tengah
 * navbar sebagai satu pil kecil — ✓ Berkas — ✓ Parameter — ✓ Hitung — ④ Lihat hasil — supaya tabel dapat
 * ruang lebih. Tetap HANYA PENANDA STATUS (tidak bisa diklik). Di layar sempit hanya langkah aktif bertulisan.
 */
function barLangkahMini() {
  const w = el('ol', 'mini-langkah');
  w.setAttribute('aria-label', 'Tahapan kerja');
  daftarLangkah().forEach(([l, , s, pendek], i) => {
    const d = el('li', 'ml' + (s ? ' is-' + s : ''));
    const ket = s === 'done' ? ' (selesai)' : s === 'now' ? ' (sedang dikerjakan)' : '';
    d.setAttribute('aria-label', 'Langkah ' + (i + 1) + ': ' + l + ket);
    d.title = 'Langkah ' + (i + 1) + ' — ' + l + ket;
    if (s === 'now') d.setAttribute('aria-current', 'step');
    d.appendChild(dotLangkah('ml-dot', i, s));
    d.appendChild(el('span', 'ml-l', pendek));
    w.appendChild(d);
  });
  return w;
}

/** Gambar bar langkah: di #langkahBar (halaman Unggah Data) atau sebagai langkah mini di navbar (#hdLangkah, halaman hasil). */
function renderBarLangkah() {
  const w = $('#langkahBar');
  if (!w) return;
  w.innerHTML = '';
  const hd = $('#hdLangkah');
  // Lembar Kerja & Unduh Hasil memakai bar 4 langkah yang SAMA dengan Langkah 1–2
  // (bentuk panah, "Langkah N" + nama), bukan langkah mini di navbar. barLangkahMini() disimpan bila diperlukan lagi.
  const diNavbar = false;
  if (hd) {
    hd.innerHTML = '';
    hd.hidden = true;
  }
  w.className = 'langkah-bar panel-unggah';
  if (TAMPILAN === 'lembar' || diNavbar) return;  // lembar kerja memakai pita & tab lembar; hasil memakai navbar
  w.appendChild(barLangkah());
}

/* ── Tampilan "Lembar kerja" ala Excel (Opsi C — uji coba, bisa ditukar dengan tampilan langkah) ── */
/**
 * Dua tampilan memakai mesin, data, dan tabel yang sama — hanya bingkainya berbeda:
 *  · 'langkah' (Opsi A): bar 4 langkah + bar indikator berdropdown + halaman Unggah Data.
 *  · 'lembar'  (Opsi C): pita atas (Berkas · Parameter · Hitung) + tab lembar di bawah seperti
 *    sheet Excel; tanpa berkas, isi halaman berupa jendela "Buka berkas".
 * Pilihan disimpan di browser (rtk-tampilan).
 */
const KUNCI_TAMPILAN = 'rtk-tampilan';
/**
 * Opsi C disimpan (commit 66d7140) tetapi SEDANG TIDAK DIPAKAI — keputusan pengguna: pakai Opsi A dulu.
 * false = tombol tukar disembunyikan & tampilan selalu 'langkah' (pilihan lama di browser diabaikan).
 * Ubah ke true untuk menyalakan lagi tombol "Tampilan Excel".
 */
const OPSI_C_AKTIF = false;
let TAMPILAN = (() => {
  if (!OPSI_C_AKTIF) return 'langkah';
  try { return window.localStorage && window.localStorage.getItem(KUNCI_TAMPILAN) === 'lembar' ? 'lembar' : 'langkah'; }
  catch (e) { return 'langkah'; }
})();
/** Jendela parameter di pita sedang terbuka? */
let pitaParam = false;

function gantiTampilan(t) {
  TAMPILAN = t === 'lembar' ? 'lembar' : 'langkah';
  try { if (window.localStorage) window.localStorage.setItem(KUNCI_TAMPILAN, TAMPILAN); } catch (e) { /* cukup di memori */ }
  pitaParam = false; menuInd = null; rumusPop = null;
  if (TAMPILAN === 'lembar' && SIAP) halaman = 'hasil';
  if (TUR) tutupTur();
  keAtas = true;
  render();
}

/** Tombol tukar tampilan di navbar (#btnTampilan, ada di index.html). */
function renderTombolTampilan() {
  const b = $('#btnTampilan');
  if (!b) return;
  // Opsi C sedang tidak dipakai: tombol tukar disembunyikan.
  b.hidden = !OPSI_C_AKTIF;
  if (b.style) b.style.display = OPSI_C_AKTIF ? '' : 'none';
  const lembar = TAMPILAN === 'lembar';
  b.setAttribute('aria-pressed', lembar ? 'true' : 'false');
  b.title = lembar ? 'Kembali ke tampilan langkah (Unggah Data → Hitung → Hasil)'
                   : 'Coba tampilan lembar kerja ala Excel (pita atas + tab lembar di bawah)';
  const l = b.querySelector ? b.querySelector('.tt-label') : null;
  if (l) l.textContent = lembar ? 'Tampilan Langkah' : 'Tampilan Excel';
  const i = b.querySelector ? b.querySelector('.tt-icon') : null;
  if (i) i.textContent = lembar ? '☰' : '⊞';
  if (document.documentElement && typeof document.documentElement.setAttribute === 'function') {
    document.documentElement.setAttribute('data-tampilan', TAMPILAN);
  }
}

/** Pita atas (tampilan lembar): Berkas · Parameter · Hitung. */
function renderPita() {
  const w = $('#pita');
  if (!w) return;
  w.innerHTML = '';
  if (TAMPILAN !== 'lembar') { w.className = 'pita-kerja is-sembunyi'; pitaParam = false; return; }
  w.className = 'pita-kerja';
  const grup = (judul, id, kelas) => {
    const g = el('div', 'pita-g' + (kelas ? ' ' + kelas : ''));
    if (id) g.id = id;
    g.appendChild(el('div', 'pita-k', judul));
    const isi = el('div', 'pita-i');
    g.appendChild(isi);
    return { g, isi };
  };
  const tombol = (teks, aksi, kelas, id) => {
    const b = el('button', 'pita-btn' + (kelas ? ' ' + kelas : ''), teks);
    b.type = 'button';
    if (id) b.id = id;
    b.onclick = aksi;
    return b;
  };
  const sudah = !!(BERKAS && SIAP && BERKAS.diterapkan);

  // Tombol Hitung dibuat lebih dulu: formulir parameter memakainya (nonaktif bila isian salah).
  const h = el('button', 'pita-hitung' + (!BERKAS || MENGHITUNG ? ' is-off' : sudah ? '' : ' is-siap'));
  h.id = 'pitaHitung'; h.type = 'button';
  h.innerHTML = SVG_UG.hitung + '<span>' + (MENGHITUNG ? 'Menghitung…' : sudah ? 'Hitung ulang' : 'Hitung') + '</span>';
  h.title = BERKAS ? 'Jalankan rumus RTK Makro atas berkas ini' : 'Buka berkas Excel dulu';
  if (!BERKAS || MENGHITUNG) h.setAttribute('aria-disabled', 'true');
  h.onclick = tekanHitung;

  // 1. Berkas
  const gb = grup('Berkas', 'pitaBerkas');
  if (BERKAS) {
    const n = el('span', 'pita-nama', BERKAS.nama || 'Berkas');
    n.title = BERKAS.nama || '';
    gb.isi.appendChild(n);
    gb.isi.appendChild(el('span', 'pita-lencana ' + (BERKAS.diterapkan ? 'is-ok' : 'is-tunggu'),
      BERKAS.diterapkan ? 'sudah dihitung' : 'menunggu dihitung'));
    gb.isi.appendChild(tombol('Ganti berkas', konfirmasiGanti, '', 'pitaGanti'));
  } else {
    gb.isi.appendChild(el('span', 'pita-kosong', 'Belum ada berkas'));
    gb.isi.appendChild(tombol('Buka berkas…', () => {
      const f = $('#fileIn');
      if (f && typeof f.click === 'function') f.click();
    }, 'is-utama', 'pitaBuka'));
  }
  w.appendChild(gb.g);

  // 2. Parameter — satu tombol ringkas; klik membuka formulir lengkap di bawahnya
  const gp = grup('Parameter', 'pitaParamG', 'pita-g-param');
  if (BERKAS && BERKAS.param) {
    const pr = BERKAS.param;
    const b = el('button', 'pita-param' + (pitaParam ? ' is-buka' : ''));
    b.id = 'pitaParam'; b.type = 'button';
    b.setAttribute('aria-expanded', pitaParam ? 'true' : 'false');
    b.innerHTML = '<span>Historis <b>' + esc(pr.hA) + '–' + esc(pr.hZ) + '</b></span>' +
      '<span>Proyeksi <b>' + esc(pr.pA) + '–' + esc(pr.pZ) + '</b></span>' +
      '<span>Tahun dasar <b>' + esc(pr.thDasar) + '</b></span>' +
      '<span class="pita-ubah">' + (pitaParam ? 'Tutup' : '✎ Ubah') + '</span>';
    b.onclick = () => { pitaParam = !pitaParam; renderPita(); };
    gp.isi.appendChild(b);
    if (pitaParam) {
      const pop = el('div', 'pita-pop panel-unggah');
      pop.id = 'pitaParamPop';
      const k = kartuParameter({ hitung: h }, true);
      if (k) pop.appendChild(k);
      const bar = el('div', 'pita-pop-bar');
      bar.appendChild(tombol('Selesai', () => { pitaParam = false; renderPita(); }, 'is-utama'));
      pop.appendChild(bar);
      gp.isi.appendChild(pop);
    }
  } else {
    gp.isi.appendChild(el('span', 'pita-kosong', 'Terisi otomatis dari berkas'));
  }
  w.appendChild(gp.g);

  // 3. Hitung
  const gh = grup('Hitung', 'pitaHitungG', 'pita-g-hitung');
  gh.isi.appendChild(h);
  w.appendChild(gh.g);
}

/**
 * Tab lembar di bawah (tampilan lembar): 11 indikator seperti tab sheet Excel. Indikator yang punya
 * beberapa karakteristik membuka dropdown ke atas (sama seperti bar indikator tampilan langkah);
 * karakteristik yang sedang dibuka tertulis di samping judul halaman.
 */
function renderTabLembar() {
  const w = $('#tabLembar');
  if (!w) return;
  // Posisi gulir baris tab dipertahankan saat digambar ulang (supaya tab yang diklik tidak "lari").
  const lama = w.querySelector ? w.querySelector('.tl-ind') : null;
  const gulirLama = lama && typeof lama.scrollLeft === 'number' ? lama.scrollLeft : 0;
  w.innerHTML = '';
  if (TAMPILAN !== 'lembar' || !SIAP) { w.className = 'tab-lembar is-sembunyi'; return; }
  w.className = 'tab-lembar';
  const r2 = el('div', 'tl-baris tl-ind');
  r2.setAttribute('role', 'tablist');
  r2.setAttribute('aria-label', 'Indikator');
  INDIKATOR.forEach(i => {
    const on = i.id === indAktif;
    const b = el('button', 'tl-tab tl-tab-ind' + (on ? ' is-on' : ''));
    b.type = 'button'; b.dataset.ind = i.id;
    b.setAttribute('role', 'tab');
    b.setAttribute('aria-selected', on ? 'true' : 'false');
    b.title = i.judul;
    b.appendChild(el('span', 'tl-no', String(i.no)));
    b.appendChild(el('span', null, i.label));
    if (pakaiDropdown(i)) {
      const buka = menuInd === i.id;
      if (buka) b.className += ' is-buka';
      b.setAttribute('aria-haspopup', 'menu');
      b.setAttribute('aria-expanded', buka ? 'true' : 'false');
      b.title = i.judul + ' — pilih ' + (i.hasilMode ? 'kelompok' : 'karakteristik');
      b.appendChild(el('span', 'ib-caret', '▴'));
      b.onclick = () => bukaMenuInd(i.id);
      b.onkeydown = e => {
        if (e.key === 'ArrowUp' && menuInd !== i.id) { e.preventDefault(); bukaMenuInd(i.id); }
      };
    } else {
      b.onclick = () => pilihIndikator(i.id);
    }
    r2.appendChild(b);
  });
  r2.onscroll = posisikanMenuInd;
  w.appendChild(r2);
  r2.scrollLeft = gulirLama;
  // Tab yang dropdown-nya terbuka (atau tab aktif) digeser masuk ke layar bila tersembunyi.
  [w.querySelector ? w.querySelector(menuInd ? '.tl-ind .is-buka' : '.tl-ind .is-on') : null]
    .forEach(t => {
      const p = t && t.parentNode;
      if (!p || typeof t.offsetLeft !== 'number' || !p.clientWidth) return;
      if (t.offsetLeft < p.scrollLeft || t.offsetLeft + t.offsetWidth > p.scrollLeft + p.clientWidth) {
        p.scrollLeft = Math.max(0, t.offsetLeft - 24);
      }
    });
}

/** Isi halaman tampilan lembar sebelum ada hasil: jendela "Buka berkas" di atas lembar kosong. */
function panelBukaBerkas() {
  const w = el('div', 'panel panel-unggah lb-wrap');
  const kartu = el('section', 'ug-kartu lb-kartu');
  kartu.setAttribute('role', 'dialog');
  kartu.setAttribute('aria-label', BERKAS ? 'Berkas siap dihitung' : 'Buka berkas Excel');
  const pad = el('div', 'ug-pad');
  const kepala = el('div', 'ug-kepala');
  kepala.appendChild(el('p', 'ug-label ug-alis', 'Lembar kerja RTK Makro'));
  kepala.appendChild(el('h2', 'ug-h2', MENGHITUNG ? 'Menghitung…' : BERKAS ? 'Berkas siap dihitung' : 'Buka berkas Excel'));
  kepala.appendChild(el('p', 'ug-lede', !BERKAS
    ? 'Mulai dengan membuka berkas Template RTK Makro (.xlsx). Sesudah itu, periksa parameter dan tekan Hitung di pita atas.'
    : 'Parameter sudah terisi otomatis dari berkas (lihat pita atas — klik ✎ Ubah bila perlu). Tekan Hitung di pita atas untuk menjalankan rumus.'));
  pad.appendChild(kepala);
  pad.appendChild(zonaUnggah());
  if (!BERKAS) pad.appendChild(pilihanBelumPunya());
  else {
    const n = el('div', 'ug-note');
    n.innerHTML = SVG_UG.hitung + '<span><b>Langkah berikutnya:</b> tekan tombol <b>Hitung</b> di pita atas. ' +
      'Hasilnya tampil sebagai lembar-lembar; pindah lembar lewat tab di bagian bawah layar, seperti di Excel.</span>';
    pad.appendChild(n);
  }
  kartu.appendChild(pad);
  w.appendChild(kartu);
  return w;
}

/** Gulir ke elemen ber-id lalu beri kilatan singkat supaya mata langsung menemukannya. */
function sorotBagian(id) {
  const t = $('#' + id);
  if (!t) return;
  const gerak = !(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
  if (typeof t.scrollIntoView === 'function') t.scrollIntoView({ behavior: gerak ? 'smooth' : 'auto', block: 'center' });
  t.className = t.className.replace(/ is-dituju/g, '');
  void t.offsetWidth;
  t.className += ' is-dituju';
  setTimeout(() => { t.className = t.className.replace(/ is-dituju/g, ''); }, 1800);
  if (id === 'btnHitung' && typeof t.focus === 'function') t.focus({ preventScroll: true });
}

/** Tambah/lepas satu kelas tanpa classList (aman juga untuk DOM tiruan di uji). */
function aturKelas(e, nama, nyala) {
  if (!e) return;
  const ada = (' ' + e.className + ' ').indexOf(' ' + nama + ' ') >= 0;
  if (nyala && !ada) e.className += ' ' + nama;
  if (!nyala && ada) e.className = (' ' + e.className + ' ').replace(' ' + nama + ' ', ' ').trim();
}

/** Langkah 2 — berkas yang sedang dipegang mesin: baris berkas, catatan pemeriksaan, dan isi berkas. */
function kartuBerkas() {
  if (!BERKAS) return null;
  const k = el('div', 'ug-berkas ' + (BERKAS.diterapkan ? 'is-ok' : 'is-tunggu'));
  k.id = 'kartuBerkas';

  const bar = el('div', 'ug-filebar');
  const ik = el('span', 'ug-file-ic');
  ik.setAttribute('aria-hidden', 'true');
  const img = el('img', 'ug-file-img');
  img.src = 'icons8-excel-24.png'; img.alt = ''; img.width = 24; img.height = 24;
  ik.appendChild(img);
  bar.appendChild(ik);
  const isi = el('div', 'ug-file-isi');
  const nama = el('div', 'ug-file-nama', BERKAS.nama);
  nama.title = BERKAS.nama;
  isi.appendChild(nama);
  // Di bawah nama berkas cukup ukurannya; rentang tahun ada di formulir Konfigurasi Awal.
  if (BERKAS.ukuran) isi.appendChild(el('div', 'ug-sub', fmtUkuran(BERKAS.ukuran)));
  bar.appendChild(isi);
  const aksi = el('div', 'ug-filebar-aksi');
  const valid = el('span', 'ug-badge is-ok');
  valid.innerHTML = SVG_UG.cekKecil + 'Valid';
  aksi.appendChild(valid);
  aksi.appendChild(el('span', 'ug-badge ' + (BERKAS.diterapkan ? 'is-ok' : 'is-tunggu'),
    BERKAS.diterapkan ? 'sudah dihitung' : 'menunggu dihitung'));
  const bl = el('button', 'ug-btn ug-btn-sekunder ug-btn-timbul', 'Ganti berkas');
  bl.id = 'btnGanti'; bl.type = 'button';
  bl.onclick = konfirmasiGanti;
  aksi.appendChild(bl);
  bar.appendChild(aksi);
  k.appendChild(bar);

  // Isi berkas
  const blok = el('div', 'ug-isi');
  blok.appendChild(el('h3', 'ug-h3 ug-h3-kecil', 'Isi berkas'));
  const dl = el('dl', 'ug-facts');
  [['Nama daerah', BERKAS.daerah || 'Tidak tercantum', !!BERKAS.daerah],
   ['Data proyeksi', BERKAS.pA ? BERKAS.pA + '–' + BERKAS.pZ : 'Tidak terbaca', !!BERKAS.pA],
   ['Laju pertumbuhan dari berkas', BERKAS.adaAdj ? 'Ada' : 'Tidak ada — laju dihitung dari data historis', !!BERKAS.adaAdj],
   ['Target dari berkas', BERKAS.adaTarget ? 'Ada' : 'Tidak ada', !!BERKAS.adaTarget]
  ].forEach(([lab, nilai, ok]) => {
    const f = el('div', 'ug-fact' + (ok ? '' : ' is-warn'));
    f.appendChild(el('dt', '', lab));
    const dd = el('dd');
    dd.innerHTML = (ok ? SVG_UG.cek : SVG_UG.awas) + '<span>' + esc(nilai) + '</span>';
    f.appendChild(dd);
    dl.appendChild(f);
  });
  blok.appendChild(dl);
  k.appendChild(blok);
  return k;
}

/**
 * Langkah 2 — formulir parameter perhitungan (terisi otomatis dari berkas). Isian diperiksa seketika:
 * kesalahan menandai kotaknya merah dan menonaktifkan Hitung; mengubah isian menandai hasil lama
 * belum diperbarui. refs (opsional) = { hint, hitung } dari bilah aksi.
 */
function kartuParameter(refs, paksaBuka) {
  if (!BERKAS || !BERKAS.param) return null;
  const pr = BERKAS.param;
  if (!BERKAS.paramAwal) BERKAS.paramAwal = { hA: pr.hA, hZ: pr.hZ, pA: pr.pA, pZ: pr.pZ, thDasar: pr.thDasar };
  const awal = BERKAS.paramAwal;
  const pilihan = (BERKAS.pilihanTahun && BERKAS.pilihanTahun.length)
    ? BERKAS.pilihanTahun : [pr.hA, pr.hZ];
  const berubah = () => { if (BERKAS) BERKAS.diterapkan = false; };

  const k = el('div', 'ug-form');
  k.id = 'kartuParam';
  const kep = el('div', 'ug-form-h');
  const kj = el('div');
  kj.appendChild(el('h3', 'ug-h3', 'Parameter perhitungan'));
  kj.appendChild(el('span', 'ug-sub', 'Sudah terisi otomatis dari berkas. Ubah hanya bila perlu.'));
  kep.appendChild(kj);
  const reset = el('button', 'ug-btn ug-btn-ghost ug-reset');
  reset.type = 'button'; reset.id = 'btnParamAwal';
  reset.innerHTML = SVG_UG.ulang + 'Kembalikan dari berkas';
  reset.onclick = () => { Object.assign(pr, awal); berubah(); render(); };
  kep.appendChild(reset);
  const lencana = el('span', 'ug-badge is-ok', 'Terisi dari berkas');
  kep.appendChild(lencana);
  k.appendChild(kep);

  // Ringkasan: umumnya parameter tidak perlu diubah, jadi formulir lengkap baru tampil bila dibuka
  // (atau otomatis bila ada isian yang salah / perlu diperiksa / sudah diubah).
  const ring = el('div', 'ug-ringkas');
  const chip = (label) => {
    const c = el('span', 'ug-chip');
    c.appendChild(el('span', null, label));
    const b = el('b');
    c.appendChild(b);
    ring.appendChild(c);
    return b;
  };
  const cHist = chip('Historis'), cProj = chip('Proyeksi'), cDasar = chip('Tahun dasar');
  const ubah = el('button', 'ug-btn ug-btn-sekunder ug-btn-timbul');
  ubah.type = 'button'; ubah.id = 'btnUbahParam';
  ubah.onclick = () => { BERKAS.paramBuka = !BERKAS.paramBuka; render(); };
  ring.appendChild(ubah);
  k.appendChild(ring);

  const body = el('div', 'ug-form-b');
  const medan = (idLabel, label, isi, idHint, hint) => {
    const f = el('div', 'ug-field');
    const l = el('span', 'ug-field-l', label);
    l.id = idLabel;
    f.appendChild(l);
    f.appendChild(isi);
    const h = el('span', 'ug-field-h', hint);
    if (idHint) h.id = idHint;
    f.appendChild(h);
    body.appendChild(f);
    return h;
  };
  // Tahun dipilih dari dropdown (bukan diketik) supaya tidak salah ketik.
  // Historis: tahun yang ada di tabel PUK & TPAK berkas. Proyeksi: sesudah tahun data pertama s.d. 15 tahun
  // sesudah tahun data terakhir. Nilai yang sedang dipakai selalu ikut tercantum.
  const tahunData = pilihan.slice().sort((a, b) => a - b);
  const deret = (a, z) => { const o = []; for (let y = a; y <= z; y++) o.push(y); return o; };
  const opsiHist = tahunData;
  const opsiProj = tahunData.length ? deret(tahunData[0] + 1, tahunData[tahunData.length - 1] + 15) : [];
  const angka = (id, label, nilai, set, opsi) => {
    const i = el('select', 'ug-range-in ug-range-pilih');
    i.id = id;
    i.setAttribute('aria-label', label);
    const daftar = opsi.indexOf(nilai) >= 0 || !isFinite(nilai) ? opsi : opsi.concat([nilai]).sort((a, b) => a - b);
    daftar.forEach(y => {
      const o = el('option', null, String(y));
      o.value = y;
      if (y === nilai) o.selected = true;
      i.appendChild(o);
    });
    i.value = nilai;
    i.oninput = () => { const v = parseInt(i.value, 10); if (isFinite(v)) { set(v); berubah(); perbarui(); } };
    i.onchange = () => { i.oninput(); render(); };
    return i;
  };
  const rentang = (id, labelId, a, b) => {
    const d = el('div', 'ug-range');
    d.id = id;
    d.setAttribute('role', 'group');
    d.setAttribute('aria-labelledby', labelId);
    d.appendChild(a); d.appendChild(el('span', 'ug-range-sd', 's.d.')); d.appendChild(b);
    return d;
  };
  const rHist = rentang('rHist', 'lHist',
    angka('pHA', 'Tahun awal historis', pr.hA, v => { pr.hA = v; }, opsiHist),
    angka('pHZ', 'Tahun akhir historis', pr.hZ, v => { pr.hZ = v; }, opsiHist));
  medan('lHist', 'Rentang data historis', rHist, null, 'Tahun awal & akhir dipakai untuk menghitung laju pertumbuhan bawaan.');
  const rProj = rentang('rProj', 'lProj',
    angka('pPA', 'Tahun awal proyeksi', pr.pA, v => { pr.pA = v; }, opsiProj),
    angka('pPZ', 'Tahun akhir proyeksi', pr.pZ, v => { pr.pZ = v; }, opsiProj));
  const pHint = medan('lProj', 'Rentang proyeksi', rProj, 'pHint', 'Tahun-tahun yang akan diproyeksikan.');
  const td = el('select', 'ug-input');
  td.id = 'pTahunDasar';
  td.setAttribute('aria-labelledby', 'lDasar');
  pilihan.forEach(y => {
    const o = el('option', null, String(y));
    o.value = y;
    if (pr.thDasar === y) o.selected = true;
    td.appendChild(o);
  });
  td.onchange = () => { pr.thDasar = parseInt(td.value, 10); berubah(); render(); };
  medan('lDasar', 'Tahun dasar', td, null, 'Tahun awal perhitungan proyeksi, biasanya tahun historis terakhir. Hanya tahun yang ada di tabel PUK & TPAK.');
  k.appendChild(body);

  // Garis waktu: historis · proyeksi · tahun dasar
  const tl = el('div', 'ug-tl');
  tl.setAttribute('aria-hidden', 'true');
  const tlBar = el('div', 'ug-tl-bar');
  tl.appendChild(tlBar);
  const leg = el('div', 'ug-legend');
  leg.innerHTML = '<span><i class="is-hist"></i>Historis</span><span><i class="is-proj"></i>Proyeksi</span>' +
    '<span><i class="is-dasar"></i>Tahun dasar</span>';
  tl.appendChild(leg);
  k.appendChild(tl);

  const catatan = el('div', 'ug-note is-warn ug-param-cat');
  k.appendChild(catatan);

  function perbarui() {
    const histBad = !pr.hA || !pr.hZ || pr.hA >= pr.hZ;
    const projBad = !pr.pA || !pr.pZ || pr.pA > pr.pZ || pr.pA <= pr.thDasar;
    let err = '';
    if (histBad) err = 'Tahun awal historis harus lebih kecil dari tahun akhir.';
    else if (projBad) err = pr.pA <= pr.thDasar
      ? 'Proyeksi harus dimulai setelah tahun dasar (' + pr.thDasar + ').'
      : 'Tahun awal proyeksi tidak boleh melewati tahun akhir.';
    cHist.textContent = (pr.hA || '?') + '–' + (pr.hZ || '?');
    cProj.textContent = (pr.pA || '?') + '–' + (pr.pZ || '?');
    cDasar.textContent = String(pr.thDasar || '?');
    aturKelas(rHist, 'is-salah', histBad);
    aturKelas(rProj, 'is-salah', projBad);
    pHint.className = projBad ? 'ug-field-err' : 'ug-field-h';
    pHint.textContent = projBad && !histBad ? err : 'Tahun-tahun yang akan diproyeksikan.';
    const diubah = ['hA', 'hZ', 'pA', 'pZ', 'thDasar'].some(x => pr[x] !== awal[x]);
    reset.hidden = !diubah;
    aturKelas(reset, 'is-sembunyi', !diubah);
    lencana.hidden = diubah;
    aturKelas(lencana, 'is-sembunyi', diubah);

    // Peringatan yang tidak menghalangi Hitung
    const peringatan = [];
    if (pilihan.indexOf(pr.thDasar) < 0) {
      peringatan.push('Tahun dasar ' + pr.thDasar + ' tidak ada di tabel PUK/TPAK berkas ini — ' +
        'proyeksinya akan datar karena laju tidak terhitung.');
    }
    tahunHistorisLuar(pr, pilihan).forEach(t => peringatan.push(t));
    catatan.innerHTML = peringatan.length
      ? SVG_UG.awas + '<span><b>Periksa lagi.</b><ul class="flist">' + peringatan.map(t => '<li>' + t + '</li>').join('') + '</ul></span>'
      : '';
    aturKelas(catatan, 'is-sembunyi', !peringatan.length);

    // Garis waktu
    let html = '';
    const lo = Math.min(pr.hA || pr.pA, pr.pA || pr.hA), hi = Math.max(pr.pZ || pr.hZ, pr.hZ || pr.pZ);
    if (lo && hi && hi - lo < 40 && hi >= lo) {
      for (let y = lo; y <= hi; y++) {
        const c = 'ug-tl-y' + (y >= pr.hA && y <= pr.hZ ? ' is-hist' : '') + (y >= pr.pA && y <= pr.pZ ? ' is-proj' : '') +
          (y === pr.thDasar ? ' is-dasar' : '');
        // Label pendek ('18) dipakai di layar sempit supaya 4 angka tahun tidak saling menempel.
        html += '<div class="' + c + '" title="' + y + '"><div class="ug-tl-c"></div><span class="ug-tl-pjg">' + y +
          '</span><span class="ug-tl-pdk">\'' + String(y).slice(-2) + '</span></div>';
      }
    }
    tlBar.innerHTML = html;

    // Bilah aksi: petunjuk & tombol Hitung
    if (refs && refs.hint) {
      refs.hint.className = 'ug-sub ug-hint' + (err ? ' is-salah' : '');
      refs.hint.textContent = err ? err
        : (BERKAS.diterapkan ? 'Sudah dihitung. Ubah parameter lalu tekan Hitung ulang, atau buka hasilnya.'
                             : 'Akan memproyeksikan ' + pr.pA + '–' + pr.pZ + ' dari tahun dasar ' + pr.thDasar + '.');
    }
    if (refs && refs.hitung) {
      aturKelas(refs.hitung, 'is-off', !!err);
      if (err) refs.hitung.setAttribute('aria-disabled', 'true');
      else if (refs.hitung.removeAttribute) refs.hitung.removeAttribute('aria-disabled');
    }
    return { err, nPeringatan: peringatan.length, diubah };
  }
  const st = perbarui();
  // Di pita tampilan lembar, formulir langsung terbuka (ringkasannya sudah ada di tombol pita).
  if (paksaBuka) {
    ring.hidden = true; aturKelas(ring, 'is-sembunyi', true);
    return k;
  }
  // Ringkas atau terbuka: terbuka bila diminta, atau bila ada yang perlu diperhatikan.
  const terbuka = !!(BERKAS.paramBuka || st.err || st.nPeringatan || st.diubah);
  if (!terbuka) k.className += ' is-ringkas';
  ubah.textContent = terbuka ? (BERKAS.paramBuka ? 'Tutup' : 'Ubah parameter') : 'Ubah parameter';
  ubah.hidden = terbuka && !BERKAS.paramBuka;     // terbuka otomatis: tombolnya tidak diperlukan
  aturKelas(ubah, 'is-sembunyi', terbuka && !BERKAS.paramBuka);
  ubah.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
  return k;
}

/**
 * Peringatan untuk tahun ujung historis yang tidak ada di tabel PUK/TPAK
 * (R05 butuh kedua ujung; bila tidak ada, laju bawaan jadi 0).
 */
function tahunHistorisLuar(pr, pilihan) {
  return [['Tahun awal historis', pr.hA], ['Tahun akhir historis', pr.hZ]]
    .filter(([, y]) => (pilihan || []).indexOf(y) < 0)
    .map(([nama, y]) => nama + ' ' + y + ' tidak ada di tabel PUK/TPAK berkas ini — laju bawaan ' +
      'dan elastisitas historis tidak terhitung (jadi 0), sehingga proyeksi baris yang tidak punya ' +
      'sheet adj akan datar.');
}

/** Halaman Unggah Data. Langkah 1: masukkan berkas · Langkah 2: periksa parameter · Langkah 3: Hitung. */
function panelUnggah() {
  const w = el('div', 'panel panel-unggah');
  const grid = el('div', 'ug-grid');
  const kartu = el('section', 'ug-kartu');
  const pad = el('div', 'ug-pad');
  const sudah = !!(BERKAS && SIAP && BERKAS.diterapkan);
  // Langkah 1 tampil sendiri walau berkas sudah masuk (dibuka lewat klik Langkah 1).
  const l1 = !BERKAS || diLangkah1();
  const l1Berkas = !!BERKAS && l1;

  // Bar 4 langkah ada di atas halaman (#langkahBar, sama dengan halaman hasil); di sini cukup judulnya.
  const kepala = el('div', 'ug-kepala');
  kepala.appendChild(el('p', 'ug-label ug-alis', 'Langkah ' + (l1 ? 1 : 2) + ' dari 4'));
  kepala.appendChild(el('h2', 'ug-h2', MENGHITUNG ? 'Menghitung…' : l1 ? 'Unggah Data' : 'Konfigurasi Awal'));
  // Langkah 1 tanpa kalimat pengantar: cara penggunaan sudah ada di kartu kanan.
  if (l1Berkas) kepala.appendChild(el('p', 'ug-lede',
    'Berkas yang sedang dipakai ada di bawah. Untuk memakai berkas lain, tekan Ganti berkas.'));
  else if (BERKAS) kepala.appendChild(el('p', 'ug-lede', sudah
    ? 'Berkas ini sudah dihitung. Buka Lembar Kerja, atau ubah parameter lalu tekan Hitung ulang.'
    : 'Berkas sudah terbaca dan parameternya terisi otomatis. Bila sudah sesuai, tekan Hitung — hasilnya tampil di Lembar Kerja.'));
  pad.appendChild(kepala);

  /* Bilah aksi dibuat lebih dulu supaya formulir parameter bisa memperbarui petunjuk & tombol Hitung */
  const aksi = el('div', 'ug-aksi');
  // Tidak ada tombol "Kembali" di sini: mengosongkan berkas hanya lewat "Ganti berkas" (satu tombol, satu arti).
  const kiri = el('div', 'ug-aksi-kiri');
  const hint = el('span', 'ug-sub ug-hint', !BERKAS
    ? 'Belum ada data — unggah berkas Excel untuk lanjut ke Langkah 2.'
    : l1Berkas ? 'Berkas siap. Lanjut ke Langkah 2 untuk memeriksa parameter' + (sudah ? '.' : ' lalu menekan Hitung.')
    : MENGHITUNG ? 'Menjalankan rumus RTK Makro…'
    : sudah ? 'Sudah dihitung. Ubah parameter lalu tekan Hitung ulang, atau buka Lembar Kerja.'
            : 'Semua siap. Tekan Hitung untuk menjalankan rumus.');
  hint.setAttribute('role', 'status');
  kiri.appendChild(hint);
  aksi.appendChild(kiri);
  const tombol = el('div', 'ug-aksi-b');
  const b = el('button', 'ug-btn ' + (sudah ? 'ug-btn-sekunder' : 'ug-btn-primer ug-btn-besar') +
    (BERKAS && !MENGHITUNG ? '' : ' is-off'));
  b.id = 'btnHitung'; b.type = 'button';
  if (!BERKAS) {
    // Di Langkah 1 tombolnya "Lanjut ke Langkah 2 →" — aktif setelah berkas diunggah;
    // diklik sebelum ada berkas → diberi tahu untuk mengunggah dulu & kotak unggah disorot (keLangkah).
    b.innerHTML = '<span>Lanjut ke Langkah 2</span>' + SVG_UG.lanjut;
    b.setAttribute('aria-disabled', 'true');
    b.title = 'Unggah berkas Excel dulu untuk lanjut ke Langkah 2 — Konfigurasi Awal';
    b.onclick = () => keLangkah(2);
  } else {
    b.innerHTML = SVG_UG.hitung + '<span>' + (MENGHITUNG ? 'Menghitung…' : sudah ? 'Hitung ulang' : 'Hitung sekarang') + '</span>';
    if (MENGHITUNG) b.setAttribute('aria-disabled', 'true');
    b.title = 'Jalankan rumus RTK Makro atas berkas ini';
    b.onclick = tekanHitung;
  }
  if (l1Berkas) {
    // Langkah 1 dengan berkas: satu tombol maju ke Konfigurasi Awal (Hitung ada di sana).
    b.className = 'ug-btn ug-btn-primer ug-btn-besar';
    b.id = 'btnLanjutL2';
    b.innerHTML = '<span>Lanjut ke Langkah 2</span>' + SVG_UG.lanjut;
    b.title = 'Buka Langkah 2 — Konfigurasi Awal';
    b.onclick = () => keLangkah(2);
  }
  tombol.appendChild(b);
  if (sudah && !l1Berkas) {
    const bh = el('button', 'ug-btn ug-btn-primer ug-btn-besar', 'Lembar Kerja →');
    bh.type = 'button'; bh.id = 'btnLihatHasil';
    bh.title = 'Buka Langkah 3 — Lembar Kerja tanpa menghitung ulang';
    bh.onclick = () => keHalaman('hasil');
    tombol.appendChild(bh);
  }
  aksi.appendChild(tombol);

  /* Langkah 1 — area tarik-lepas; Langkah 2 — berkas yang sudah masuk */
  pad.appendChild(zonaUnggah());

  /* Belum punya berkas? — template & data contoh (hanya di Langkah 1) */
  if (!BERKAS) pad.appendChild(pilihanBelumPunya());

  /* Langkah 2 — parameter perhitungan (tidak tampil di Langkah 1) */
  const par = l1Berkas ? null : kartuParameter({ hint, hitung: b });
  if (par) pad.appendChild(par);
  kartu.appendChild(pad);
  // Bilah bawah (petunjuk + tombol) tidak ditampilkan di Langkah 1 tanpa berkas — berkas
  // yang diunggah langsung membawa ke Langkah 2; di Konfigurasi Awal bilah ini berisi tombol Hitung.
  // Langkah 1 dengan berkas berisi tombol "Lanjut ke Langkah 2".
  if (BERKAS) kartu.appendChild(aksi);
  grid.appendChild(kartu);
  // Kolom samping hanya di Langkah 1 ("Cara penggunaan"); di Konfigurasi Awal kartu utama selebar halaman.
  if (l1) grid.appendChild(kolomSampingUnggah());
  else grid.className += ' is-penuh';
  w.appendChild(grid);
  return w;
}

/** Area tarik-lepas berkas (#kotakUnggah, #fileIn) — atau kartu berkas bila sudah ada. Dipakai kedua tampilan. */
function zonaUnggah() {
  const zona = el('div', 'ug-zona' + (BERKAS ? ' is-terisi' : ' is-kosong'));
  zona.id = 'kotakUnggah';
  const f = el('input'); f.type = 'file'; f.id = 'fileIn'; f.accept = '.xlsx,.xls'; f.className = 'inp ug-file-in';
  f.onchange = () => bacaBerkas(f.files[0]);
  if (BERKAS) {
    zona.appendChild(kartuBerkas());
    zona.appendChild(f);
  } else {
    const drop = el('label', 'ug-drop');
    drop.setAttribute('tabindex', '0');
    drop.setAttribute('aria-label', 'Pilih berkas Excel, atau tarik berkas ke sini');
    drop.appendChild(f);
    const ik = el('span', 'ug-drop-ic');
    ik.setAttribute('aria-hidden', 'true');
    // Ikon segaya tombol Unduh (hijau, wadah U) — panah ke atas karena ini kotak unggah.
    ik.innerHTML = '<img class="ug-drop-img" src="icons8-upload-hijau-48.png" alt="" width="26" height="26">';
    drop.appendChild(ik);
    const j = el('p', 'ug-drop-j');
    j.innerHTML = 'Tarik berkas Excel ke sini, atau <u>pilih dari komputer</u>';
    drop.appendChild(j);
    const meta = el('span', 'ug-drop-meta');
    ['.xlsx / .xls', 'Template RTK Makro', 'Format resmi Aplikasi RTK'].forEach(t => meta.appendChild(el('span', 'ug-chip', t)));
    drop.appendChild(meta);
    drop.onkeydown = e => {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); if (typeof f.click === 'function') f.click(); }
    };
    drop.ondragover = e => { e.preventDefault(); aturKelas(drop, 'is-atas', true); };
    drop.ondragleave = () => aturKelas(drop, 'is-atas', false);
    drop.ondrop = e => {
      e.preventDefault();
      aturKelas(drop, 'is-atas', false);
      const berkas = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
      if (berkas) bacaBerkas(berkas);
    };
    zona.appendChild(drop);
  }
  zona.appendChild(el('div', 'up-st is-diam', ''));
  return zona;
}

/** "Belum punya berkas?" — Unduh template (#btnTemplate) & Coba data contoh (#btnContoh). */
function pilihanBelumPunya() {
  {
    const alt = el('div', 'ug-alt-w');
    alt.appendChild(el('p', 'ug-label', 'Belum punya berkas?'));
    const altGrid = el('div', 'ug-alt');
    const pilihan = (id, ikon, judul, ket, aksiPilih, title) => {
      const pb = el('button', 'ug-alt-i');
      pb.id = id; pb.type = 'button';
      if (title) pb.title = title;
      const ic = el('span', 'ug-alt-ic');
      ic.setAttribute('aria-hidden', 'true');
      ic.innerHTML = ikon;
      pb.appendChild(ic);
      const t = el('span', 'ug-alt-t');
      t.appendChild(el('b', 'ug-alt-j', judul));
      t.appendChild(el('span', 'ug-sub', ket));
      pb.appendChild(t);
      pb.onclick = aksiPilih;
      altGrid.appendChild(pb);
    };
    pilihan('btnTemplate', '<img class="ug-alt-img" src="icons8-download-48.png" alt="" width="26" height="26">', 'Unduh template Excel',
      'Pilih provinsi, daftar kab/kota langsung terisi. Isi datanya lalu unggah di sini.', bukaPilihTemplate,
      'Template RTK Makro (.xlsx) kosong: Daftar Isi, Setting, Target, tabel 2.x–5.x, dan sheet Adj');
    if (window.RTK_KALTARA) {
      pilihan('btnContoh', '<img class="ug-alt-img" src="icons8-flask-48.png" alt="" width="26" height="26">', 'Coba dengan data contoh',
        'Lihat cara kerja mesin dengan data Kota AAAA tanpa menyiapkan berkas.', konfirmasiContoh);
    }
    alt.appendChild(altGrid);
    return alt;
  }
}

/** Kolom samping halaman Unggah Data: daftar periksa / arti parameter + catatan rumus & privasi. */
function kolomSampingUnggah() {
  const sisi = el('aside', 'ug-sisi');
  // Juga tampil di Langkah 1 walau berkas sudah masuk (dibuka lewat klik Langkah 1).
  {
    const cek = el('div', 'ug-kartu ug-cek-k');
    cek.id = 'kartuCara';   // disorot panduan (tur) & daftar isi panduan
    // Kartu samping berisi cara penggunaan, bahasa sederhana untuk ASN.
    // Langkah pertama = ambil data awal dari BPS, dengan tombol panduan bergambar.
    cek.appendChild(el('h3', 'ug-h3', 'Cara penggunaan'));
    const ul = el('ol', 'ug-cek ug-cara');
    ['Ambil data awal (Sakernas & PDRB) dari situs BPS.',
     'Unduh template Excel, pilih provinsi lalu kabupaten/kota Anda, dan isi angkanya.',
     'Unggah berkas Excel yang sudah diisi di kotak Unggah Data.',
     'Periksa Konfigurasi Awal (rentang tahun), lalu tekan tombol Hitung.',
     'Lihat hasilnya di Lembar Kerja, lalu unduh dalam bentuk Excel atau Word.'
    ].forEach((t, i) => {
      const li = el('li'); li.appendChild(el('span', 'ug-cara-no', String(i + 1)));
      const isi = el('span', null, t);
      if (i === 0) {
        const b = el('button', 'btn btn-ghost ug-bps-btn', 'Lihat panduan ambil data →');
        b.type = 'button'; b.id = 'btnPanduanBps'; b.onclick = () => bukaPanduanBps(0);
        isi.appendChild(el('br')); isi.appendChild(b);
      }
      li.appendChild(isi); ul.appendChild(li);
    });
    cek.appendChild(ul);
    sisi.appendChild(cek);
  }
  return sisi;
}

/** Tombol "Coba dengan data contoh": konfirmasi Ya / Kembali dulu, baru data contoh dimuat. */
function konfirmasiContoh() {
  konfirmasi('Pakai data contoh?',
    'Mesin akan memuat <b>data contoh Kota AAAA</b> sebagai berkas latihan. Data ini bukan data daerah Anda — ' +
    'setelah dimuat, periksa parameter lalu tekan <b>Hitung</b>. Bisa diganti kapan saja lewat <b>Ganti berkas</b>.',
    pakaiContoh, { jenis: 'ok', ya: 'Ya, pakai data contoh' });
}

/** Tombol "Ganti berkas": konfirmasi Ya / Kembali dulu, baru berkas (dan hasil hitungnya) dikosongkan. */
function konfirmasiGanti() {
  const nama = BERKAS && BERKAS.nama ? '<b>' + esc(BERKAS.nama) + '</b>' : 'Berkas yang sedang dipakai';
  konfirmasi('Apakah Anda yakin ingin mengganti berkas?',
    nama + (SIAP ? ' beserta hasil hitung, laju, dan catatan yang sudah diubah' : '') +
    ' akan dikosongkan, lalu Anda kembali ke Langkah 1 untuk memasukkan berkas lain. Tindakan ini tidak bisa dibatalkan.',
    gantiBerkas, { bahaya: true, ya: 'Ya, ganti berkas' });
}

/** Langkah 3 — tombol Hitung: tandai langkah 3 sebentar ("Menghitung…"), lalu jalankan rumus. */
function tekanHitung() {
  if (!BERKAS || MENGHITUNG) { if (!BERKAS) jalankanHitung(); return; }
  const pr = BERKAS.param;
  if (pr && (pr.hA >= pr.hZ || pr.pA > pr.pZ || pr.thDasar >= pr.pA)) { jalankanHitung(); return; }   // pesan salah dari jalankanHitung
  MENGHITUNG = true;
  render();
  setTimeout(() => { MENGHITUNG = false; jalankanHitung(); }, 450);
}

/* ── Sheet Target ─────────────────────────────────────────────────── */
/**
 * Nama baku indikator target — HARUS sama dengan peta target di engine.js.
 * Urutan pencocokan penting: TPT sebelum PT, TPAK sebelum AK ("penganggur" tanpa akhiran
 * supaya cocok juga dengan "Pengangguran").
 */
const TARGET_BAKU = [
  [/\btpt\b|tingkat\s+penganggur/,            'Tingkat Penganggur Terbuka (TPT)'],
  [/\btpak\b|partisipasi\s+angkatan\s+kerja/, 'Tingkat Partisipasi Angkatan Kerja (TPAK)'],
  [/penganggur/,                               'Penganggur Terbuka (PT)'],
  [/\bpuk\b|penduduk\s+usia\s+kerja/,          'Penduduk Usia Kerja (PUK)'],
  [/\bak\b|angkatan\s+kerja/,                   'Angkatan Kerja (AK)'],
  [/\bkk\b|kesempatan\s+kerja/,                 'Kesempatan Kerja (KK)']
];

/** Label target di berkas → nama baku engine; null bila bukan indikator bertarget. */
function labelTargetBaku(label) {
  const t = String(label || '').toLowerCase();
  const m = TARGET_BAKU.find(([pola]) => pola.test(t));
  return m ? m[1] : null;
}

/**
 * Baca sheet Target (baris 2 = header tahun). Nilai disimpan menurut TAHUN supaya tetap tepat
 * bila rentang proyeksi diubah; tanpa header tahun, menurut posisi kolom.
 */
function bacaSheetTarget(g) {
  const target = {}, takDikenal = [];
  const kolTahun = [];
  (g[1] || []).forEach((v, i) => {
    if (i === 0) return;
    const th = typeof v === 'number' ? v : parseInt(String(v == null ? '' : v).trim(), 10);
    if (th >= 1990 && th <= 2100) kolTahun.push([i, th]);
  });
  g.slice(2).forEach(r => {
    if (r[0] === null || r[0] === undefined || !String(r[0]).trim()) return;
    const asli = String(r[0]).trim();
    const baku = labelTargetBaku(asli);
    if (!baku) { takDikenal.push(asli); return; }
    if (target[baku]) return;
    if (kolTahun.length) {
      const perTahun = {};
      kolTahun.forEach(([i, th]) => { if (typeof r[i] === 'number') perTahun[th] = r[i]; });
      if (Object.keys(perTahun).length) target[baku] = { perTahun };
    } else {
      const posisi = r.slice(1).map(v => (typeof v === 'number' ? v : null));
      if (posisi.some(v => v !== null)) target[baku] = { posisi };
    }
  });
  return { target, takDikenal };
}

/** Deret target bawaan (array mulai tahun `tahunAwal`) → bentuk menurut tahun. */
function targetDariDeret(deret, tahunAwal) {
  const out = {};
  Object.keys(deret || {}).forEach(k => {
    const baku = labelTargetBaku(k) || k;
    const perTahun = {};
    (deret[k] || []).forEach((v, i) => { if (typeof v === 'number') perTahun[tahunAwal + i] = v; });
    if (Object.keys(perTahun).length) out[baku] = { perTahun };
  });
  return out;
}

/** Susun target jadi deret sejajar tahun proyeksi pA..pZ (bentuk yang dibaca engine.js). */
function susunTarget(targetBaca, pA, pZ) {
  const n = Math.max(0, pZ - pA + 1), out = {};
  Object.keys(targetBaca || {}).forEach(k => {
    const t = targetBaca[k];
    const deret = t.perTahun
      ? Array.from({ length: n }, (_, i) => (RTK.isNum(t.perTahun[pA + i]) ? t.perTahun[pA + i] : null))
      : Array.from({ length: n }, (_, i) => (RTK.isNum((t.posisi || [])[i]) ? t.posisi[i] : null));
    if (deret.some(v => v !== null)) out[k] = deret;
  });
  return out;
}

/* ── Label wilayah ────────────────────────────────────────────────── */
/**
 * Bakukan "Kab." / "Kab " menjadi "Kabupaten" supaya pencocokan longgar RTK.cari tidak
 * menukar Kabupaten X dengan Kota X. Engine tidak diubah.
 */
function bakukanLabelWilayah(label) {
  return String(label).trim().replace(/^kab(?:\.\s*|\s+)/i, 'Kabupaten ');
}

/* ── Nilai PDRB rupiah dari tabel struktur ────────────────────────── */
/**
 * Template menamai PDRB mengikuti Kepmen: 2.A.1 = laju (%), 2.A.2 = struktur (%).
 * Nilai rupiah tiap sektor dibentuk dari struktur × baris "PDRB ( miliar )" ÷ 100 supaya
 * engine punya tabel nilai (R07). Engine tidak diubah.
 * @returns tabel nilai rupiah, atau null bila bukan tabel struktur
 */
function strukturKeNilai(tbl) {
  if (!tbl || !tbl.rows || !tbl.years) return null;
  const tot = tbl.rows.find(r => /pdrb.*miliar/i.test(String(r.label)));
  if (!tot || !tot.vals.some(v => RTK.isNum(v) && v > 0)) return null;
  const sektor = tbl.rows.filter(r => !RTK.isSkip(r.label));
  if (!sektor.length) return null;
  let adaTahun = false;
  for (let i = 0; i < tbl.years.length; i++) {
    const isi = sektor.map(r => r.vals[i]).filter(RTK.isNum);
    if (!isi.length) continue;
    adaTahun = true;
    if (Math.abs(isi.reduce((a, b) => a + b, 0) - 100) > 0.5) return null;
  }
  if (!adaTahun) return null;
  return Object.assign({}, tbl, {
    rows: tbl.rows.map(r => (RTK.isSkip(r.label) ? r : {
      label: r.label,
      vals: r.vals.map((v, i) =>
        (RTK.isNum(v) && RTK.isNum(tot.vals[i])) ? v * tot.vals[i] / 100 : null)
    }))
  });
}

/** Siapkan PDRB rupiah pada bahan berkas Template; mengembalikan catatan peringatan. */
function siapkanNilaiPdrb(raw, excel) {
  const catatan = [];
  ['2.A.1', '2.A.2'].forEach(k => {
    const n = strukturKeNilai(raw[k]);
    if (!n) return;
    raw[k] = n; excel[k] = n;
    catatan.push('Nilai PDRB (miliar Rp) per sektor dibentuk dari sheet <code>' + k +
      '</code>: struktur × baris "PDRB ( miliar )" ÷ 100 — dipakai untuk produktivitas (R07).');
  });
  // 4.A.2 di template juga struktur: dijadikan rupiah; baris "PDRB ( miliar )" dikeluarkan
  // karena isinya sama dengan Jumlah.
  const n4 = strukturKeNilai(excel['4.A.2']);
  if (n4) {
    const tot4 = n4.rows.find(r => /pdrb.*miliar/i.test(String(r.label)));
    n4.rows = n4.rows
      .filter(r => r !== tot4)
      .map(r => (/^jumlah$/i.test(String(r.label).trim()) ? { label: r.label, vals: tot4.vals.slice() } : r));
    excel['4.A.2'] = n4;
  }
  const adaPdrb = ['2.A.1', '2.A.2'].some(k => raw[k]);
  const adaRupiah = ['2.A.1', '2.A.2'].some(k => raw[k] && raw[k].rows.some(r =>
    !RTK.isSkip(r.label) && r.vals.some(v => RTK.isNum(v) && Math.abs(v) > 100)));
  if (adaPdrb && !adaRupiah) {
    catatan.push('Berkas tidak memuat nilai PDRB dalam rupiah — tidak langsung, dan tidak ada baris ' +
      '"PDRB ( miliar )" di sheet struktur. Produktivitas (2.H.1, 4.D.1) dan nilai PDRB (4.A.2) ' +
      '<b>tidak bermakna</b>. Kesempatan Kerja tidak terpengaruh.');
  }
  return catatan;
}

/* ── Format 1: Template RTK Makro (satu sheet per kode tabel) ───────── */
/** Format Template: satu sheet per kode tabel, ditambah sheet adj/Adj-*, Target, Info. */
function bacaFormatTemplate(wb) {
  const baru = {}, oddBaru = {}, excelBaru = {}, adjBaru = {};
  const adjAwal = {}, kodeAdjTunggal = [];
  let infoPA = null;
  let targetBaru = {}, targetTakDikenal = [];
  let daerahBaru = null;
  let setting = null;
  const lembarAsli = {};
  wb.SheetNames.forEach(nm => {
    const ws = wb.Sheets[nm];
    const g = XLSX.utils.sheet_to_json(ws, { header: 1, defval: null, raw: true });
    if (!g || g.length < 2) return;
    lembarAsli[nm] = g;
    // Sheet Setting DIBACA — rentang historis/proyeksi dan nama wilayah.
    if (/^setting$/i.test(nm)) {
      setting = bacaSheetSetting(g);
      return;
    }
    if (/^daftar isi$/i.test(nm)) {
      const m = /—\s*(.+)$/.exec(String((g[0] || [])[1] || ''));
      if (m && !/^(user\d*|nama daerah)$/i.test(m[1].trim())) daerahBaru = m[1].trim();
      return;
    }
    if (/^info$/i.test(nm)) {
      g.slice(1).forEach(r => {
        if (r[0] && String(r[0]).trim().toLowerCase() === 'daerah' && r[1] != null && String(r[1]).trim()) {
          daerahBaru = String(r[1]).trim();
        }
        // Tahun awal proyeksi berkas unduhan = tahun kolom pertama sheet adj.
        if (r[0] && String(r[0]).trim().toLowerCase() === 'pa' && typeof r[1] === 'number') infoPA = r[1];
      });
      return;
    }
    if (/^adj$/i.test(nm)) {
      let cur = null;
      g.forEach(r => {
        const a = r[0];
        if (typeof a === 'string' && (a.match(/\./g) || []).length === 2) { cur = a.trim(); adjBaru[cur] = []; kodeAdjTunggal.push(cur); }
        else if (cur && a != null && String(a).trim()) adjBaru[cur].push(r.slice(1, 7).map(v => typeof v === 'number' ? v : 0));
      });
      return;
    }
    /**
     * Sheet laju Adj-<Indikator>-<Karakteristik>-<Kode> (baris 2 = header tahun).
     * Adj-PDRB-* dan Adj-Elastisitas-* tidak dibaca di sini (laju PDRB & elastisitas
     * dipulihkan dari tabel hasil lewat pulihkanElastisitas()).
     */
    const mAdj = /^Adj-.*-(\d\.[A-Z]\.\d)$/i.exec(nm);
    if (mAdj && !/^Adj-PDRB-/i.test(nm)) {
      const kode = mAdj[1];
      const hdr = g[1] || [];
      const iTahun = [], tahunKol = [];
      hdr.forEach((v, i) => {
        if (i === 0) return;
        const th = typeof v === 'number' ? v : parseInt(String(v || '').trim(), 10);
        if (th >= 1990 && th <= 2100) { iTahun.push(i); tahunKol.push(th); }
      });
      if (!iTahun.length) return;
      const baris = [];
      let adaAngka = false;
      g.slice(2).forEach(r => {
        const lab = r[0];
        if (lab === null || lab === undefined || !String(lab).trim()) return;
        if (RTK.isSkip(String(lab).trim())) return;
        const vals = iTahun.map(i => (typeof r[i] === 'number' ? r[i] : 0));
        if (vals.some(v => v !== 0)) adaAngka = true;
        baris.push(vals);
      });
      // Sheet kosong tidak didaftarkan supaya tetap memakai laju bawaan R05.
      if (adaAngka) { adjBaru[kode] = baris; adjAwal[kode] = tahunKol; }
      return;
    }
    if (/^target$/i.test(nm)) {
      const bt = bacaSheetTarget(g);
      targetBaru = bt.target; targetTakDikenal = bt.takDikenal;
      return;
    }
    if (!/^\d\.[A-Z]\.\d$/.test(nm)) return;
    const hdr = g[1] || [];
    const years = [], idx = [];
    hdr.forEach((v, i) => { if (i > 0 && /^\d{4}$/.test(String(v || '').trim())) { years.push(+v); idx.push(i); } });
    // Penanda "[WAJIB …]" yang ditulis template bukan bagian judul tabel.
    const judul = String(g[0] && g[0][1] || nm).replace(/\s*\[WAJIB\b[^\]]*\]\s*$/i, '');
    if (!years.length) {
      oddBaru[nm] = { title: judul, grid: g };
      return;
    }
    const rows = [];
    g.slice(2).forEach(r => {
      if (r[0] === null || r[0] === undefined || !String(r[0]).trim()) return;
      rows.push({ label: bakukanLabelWilayah(r[0]), vals: idx.map(i => typeof r[i] === 'number' ? r[i] : null) });
    });
    const tbl = { title: judul, rowLabel: String(hdr[0] || ''), years, rows };
    if (nm.startsWith('2.')) baru[nm] = tbl;
    excelBaru[nm] = tbl;
  });
  // Sheet adj tunggal tanpa header tahun: kolom pertamanya = pA di sheet Info (bila ada).
  kodeAdjTunggal.forEach(k => { if (!(k in adjAwal) && infoPA !== null) adjAwal[k] = infoPA; });
  const catatanPdrb = siapkanNilaiPdrb(baru, excelBaru);
  // Nama wilayah di sheet Setting didahulukan (template menulisnya di sana, bukan di Daftar Isi).
  if (setting && setting.nama) daerahBaru = setting.nama;
  return { baru, oddBaru, excelBaru, adjBaru, adjAwal, targetBaru, targetTakDikenal, catatanPdrb, daerahBaru, lembarAsli, setting };
}

/**
 * Sheet Setting (kolom A = keterangan, kolom B = nilai): tahun awal/akhir historis & proyeksi, nama wilayah,
 * provinsi. Label dikenali longgar (huruf besar/kecil bebas). Tahun yang bukan angka 1900–2100 diabaikan.
 * @returns {{hA?:number, hZ?:number, pA?:number, pZ?:number, nama?:string, provinsi?:string}}
 */
function bacaSheetSetting(g) {
  const s = {};
  const tahun = v => {
    const n = typeof v === 'number' ? v : parseInt(String(v == null ? '' : v).trim(), 10);
    return Number.isInteger(n) && n >= 1900 && n <= 2100 ? n : null;
  };
  (g || []).forEach(r => {
    const lab = String((r && r[0]) == null ? '' : r[0]).trim().toLowerCase().replace(/\s+/g, ' ');
    const v = r ? r[1] : null;
    if (!lab) return;
    if (/^tahun awal historis/.test(lab)) s.hA = tahun(v);
    else if (/^tahun akhir historis/.test(lab)) s.hZ = tahun(v);
    else if (/^tahun awal proyeksi/.test(lab)) s.pA = tahun(v);
    else if (/^tahun akhir proyeksi/.test(lab)) s.pZ = tahun(v);
    else if (/^nama wilayah/.test(lab) && v != null && String(v).trim()) s.nama = String(v).trim();
    else if (/^provinsi$/.test(lab) && v != null && String(v).trim()) s.provinsi = String(v).trim();
  });
  return s;
}

/* ── Format 2: berkas resmi Aplikasi RTK ("KUNCI APLIKASI ...") ─────── */
/**
 * Format resmi Aplikasi RTK ("KUNCI"): 31 blok bertumpuk di sheet Hasil Proyeksi (baris
 * "TAHUN" di kolom C), porting dari extract_data_kota_aaaa.py. Kolom laju di sheet
 * Persediaan/Kebutuhan/PDRB dicari dari baris tahunnya. Sheet Indikator RTK berisi
 * ringkasan hasil, jadi tidak dibaca sebagai Target.
 */
function bacaFormatResmi(wb) {
  const sheet = nm => wb.Sheets[nm]
    ? XLSX.utils.sheet_to_json(wb.Sheets[nm], { header: 1, defval: null, raw: true }) : null;
  const num = v => (typeof v === 'number') ? v
    : (typeof v === 'string' && v.trim() !== '' && !isNaN(+v.trim().replace(',', '.'))) ? +v.trim().replace(',', '.')
    : null;
  const cleanSector = s => {
    s = String(s).replace(/^\s*\d+\.\s*[A-Z](,[A-Z,]*)?\s*/, '');
    s = s.toLowerCase().replace(/[^a-z0-9 ]/g, '');
    return s.replace(/\s+/g, ' ').trim();
  };
  const normLab = s => String(s).trim().toLowerCase()
    .replace(/\*+\)?/g, '')                  // tanda catatan kaki, mis. "0**)"
    .replace(/\s*-\s*/g, '-').replace(/\s+/g, ' ').trim();
  /** Indeks kolom (0-based) di `headerRow` yang persis berisi tiap tahun di `years`. */
  function kolomTahun(headerRow, years) {
    const out = [];
    for (const y of years) {
      const idx = headerRow.findIndex(v => v === y || v === String(y));
      if (idx < 0) return null;
      out.push(idx);
    }
    return out;
  }
  function cariHeaderTahun(rows, years) {
    for (let i = 0; i < rows.length; i++) {
      const r = rows[i]; if (!r) continue;
      if (years.every(y => r.includes(y) || r.includes(String(y)))) return i;
    }
    return -1;
  }

  // Tahun cadangan, dipakai hanya bila baris tahun di Hasil Proyeksi tak terbaca.
  let HIST_YEARS = [2018,2019,2020,2021,2022,2023,2024];
  let PROJ_YEARS = [2025,2026,2027,2028,2029];
  const TITLE = {
    '2.C.1':'PUK · Golongan Umur','2.C.2':'PUK · Tingkat Pendidikan','2.C.3':'PUK · Jenis Kelamin','2.C.4':'PUK · Kabupaten/Kota',
    '2.D.1':'TPAK · Golongan Umur','2.D.2':'TPAK · Tingkat Pendidikan','2.D.3':'TPAK · Jenis Kelamin','2.D.4':'TPAK · Kabupaten/Kota',
    '2.F.1':'Kesempatan Kerja · Lapangan Usaha','2.F.2':'Kesempatan Kerja · Golongan Umur','2.F.3':'Kesempatan Kerja · Tingkat Pendidikan',
    '2.F.4':'Kesempatan Kerja · Jenis Kelamin','2.F.5':'Kesempatan Kerja · Status Pekerjaan','2.F.6':'Kesempatan Kerja · Jabatan',
    '2.F.7':'Kesempatan Kerja · Jam Kerja','2.F.8':'Kesempatan Kerja · Kabupaten/Kota',
    '2.A.1':'PDRB · Nilai (miliar Rp)','2.A.2':'PDRB · Laju (%)','2.H.1':'Produktivitas · Lapangan Usaha'
  };

  const hp = sheet('Hasil Proyeksi');
  if (!hp) throw new Error('Sheet "Hasil Proyeksi" tidak ditemukan.');
  const headers = [];
  hp.forEach((r, i) => { if (r && r[2] === 'TAHUN') headers.push(i); });
  if (headers.length < 28) throw new Error('Sheet "Hasil Proyeksi" tidak lengkap (blok TAHUN ditemukan ' + headers.length + ', minimal 28 diharapkan).');

  // Kolom proyeksi tetap R–V. Tiga blok PDRB punya kolom sisipan D (judul 2018 lagi),
  // jadi kolom historis tiap blok dicari dari baris tahunnya — lihat kolomHistorisBlok().
  const HIST_IDX = [2,3,4,5,6,7,8], PROJ_IDX = [17,18,19,20,21];

  // Tahun diambil dari baris tahun blok pertama (mengikuti edisi berkas).
  const barisTahun = hp[headers[0] + 1] || [];
  const tahunDi = idx => idx.map(i => {
    const v = barisTahun[i];
    return typeof v === 'number' ? v : parseInt(String(v == null ? '' : v).trim(), 10);
  });
  const berurutan = a => a.every((y, i) =>
    Number.isInteger(y) && y >= 1990 && y <= 2100 && (i === 0 || y === a[i - 1] + 1));
  const thHist = tahunDi(HIST_IDX), thProj = tahunDi(PROJ_IDX);
  let catatanTahun = null;
  if (berurutan(thHist) && berurutan(thProj) && thProj[0] > thHist[thHist.length - 1]) {
    HIST_YEARS = thHist; PROJ_YEARS = thProj;
  } else {
    catatanTahun = 'Tahun pada sheet <code>Hasil Proyeksi</code> tidak terbaca, jadi dianggap historis ' +
      HIST_YEARS[0] + '–' + HIST_YEARS[HIST_YEARS.length - 1] + ' dan proyeksi ' +
      PROJ_YEARS[0] + '–' + PROJ_YEARS[PROJ_YEARS.length - 1] + '. Periksa kembali bila berkas ini edisi lain.';
  }
  /**
   * Kolom historis satu blok: kolom PERTAMA (C–Q) berjudul tiap tahun; bila tidak lengkap
   * atau tidak berurutan, kolom bawaan C–I.
   */
  const kolomHistorisBlok = hr0 => {
    const bt = hp[hr0 + 1] || [];
    const kol = HIST_YEARS.map(y => {
      for (let c = 2; c <= 16; c++) {
        const v = bt[c];
        const th = typeof v === 'number' ? v : parseInt(String(v == null ? '' : v).trim(), 10);
        if (th === y) return c;
      }
      return -1;
    });
    const sah = kol.every((c, i) => c >= 0 && (i === 0 || c > kol[i - 1]));
    return sah ? kol : HIST_IDX;
  };
  const blocks = headers.map(hr0 => {
    const histIdx = kolomHistorisBlok(hr0);
    let r = hr0 + 2;
    const rows = [];
    while (r < hp.length) {
      const lab = hp[r] && hp[r][1];
      if (lab === null || lab === undefined) { r++; continue; }
      const labs = String(lab).trim();
      if (/^jumlah$|^tpt$|^rata-rata/i.test(labs)) { rows.push([labs, r]); break; }
      // Label 0 umumnya baris pengisi kosong — tetapi kategori Jam Kerja "0 jam" berisi data.
      const pengisi = lab === 0 &&
        !histIdx.concat(PROJ_IDX).some(i => typeof hp[r][i] === 'number' && hp[r][i] !== 0);
      if (!pengisi && labs !== '') rows.push([bakukanLabelWilayah(labs), r]);
      r++;
      if (r - hr0 > 60) break;
    }
    return rows.map(([labs, rr]) => ({
      label: labs,
      hist: histIdx.map(i => num(hp[rr][i])),
      proj: PROJ_IDX.map(i => num(hp[rr][i]))
    }));
  });

  const MAP = [
    ['2.C.1','3.A.1','GOLONGAN UMUR'],['2.C.2','3.A.2','TINGKAT PENDIDIKAN'],
    ['2.C.3','3.A.3','JENIS KELAMIN'],['2.C.4','3.A.4','KABUPATEN/KOTA'],
    ['2.D.1','3.B.1','GOLONGAN UMUR'],['2.D.2','3.B.2','TINGKAT PENDIDIKAN'],
    ['2.D.3','3.B.3','JENIS KELAMIN'],['2.D.4','3.B.4','KABUPATEN/KOTA'],
    [null,'3.C.1','GOLONGAN UMUR'],[null,'3.C.2','TINGKAT PENDIDIKAN'],
    [null,'3.C.3','JENIS KELAMIN'],[null,'3.C.4','KABUPATEN/KOTA'],
    ['2.F.1','4.C.1','LAPANGAN USAHA'],['2.F.2','4.C.2','GOLONGAN UMUR'],
    ['2.F.3','4.C.3','TINGKAT PENDIDIKAN'],['2.F.4','4.C.4','JENIS KELAMIN'],
    ['2.F.5','4.C.5','STATUS PEKERJAAN'],['2.F.6','4.C.6','JABATAN'],
    ['2.F.7','4.C.7','JAM KERJA'],['2.F.8','4.C.8','KABUPATEN/KOTA'],
    [null,'5.A.1','GOLONGAN UMUR'],[null,'5.B.1','TINGKAT PENDIDIKAN'],
    [null,'5.C.1','JENIS KELAMIN'],[null,'5.D.1','KABUPATEN/KOTA'],
    [null,'5.A.2','GOLONGAN UMUR'],[null,'5.B.2','TINGKAT PENDIDIKAN'],
    [null,'5.C.2','JENIS KELAMIN'],[null,'5.D.2','KABUPATEN/KOTA'],
    ['2.A.1','4.A.2','LAPANGAN USAHA'],
    ['2.A.2',null,'LAPANGAN USAHA'],
    ['2.H.1','4.D.1','LAPANGAN USAHA']
  ];

  const baru = {}, excelBaru = {};
  MAP.forEach(([rawCode, projCode, rowlabel], i) => {
    const rows = blocks[i];
    if (!rows) return;
    if (rawCode) {
      const tbl = { title: TITLE[rawCode] || rawCode, rowLabel: rowlabel, years: HIST_YEARS.slice(),
        rows: rows.map(r => ({ label: r.label, vals: r.hist })) };
      baru[rawCode] = tbl; excelBaru[rawCode] = tbl;
    }
    if (projCode) {
      excelBaru[projCode] = { title: TITLE[projCode] || projCode, rowLabel: rowlabel, years: PROJ_YEARS.slice(),
        rows: rows.map(r => ({ label: r.label, vals: r.proj })) };
    }
  });

  // ── Laju PUK/TPAK dari sheet 'Persediaan' (dipakai isi sheet adj) ──
  const psd = sheet('Persediaan');
  function rateTable(hdrRow1, n) {
    if (!psd || !psd[hdrRow1 - 1]) return {};
    const kol = kolomTahun(psd[hdrRow1 - 1], PROJ_YEARS);
    if (!kol) return {};
    const out = {};
    for (let rr = hdrRow1 + 2; rr < hdrRow1 + 2 + n; rr++) {
      const row = psd[rr - 1]; if (!row) continue;
      const lab = row[0]; if (!lab) continue;
      const vals = kol.map(i => num(row[i]));
      if (vals.some(v => v === null)) continue;
      out[String(lab).trim()] = vals;
    }
    return out;
  }
  function buildAdj(histCode, rateMap) {
    if (!baru[histCode]) return null;
    const loose = {}; Object.keys(rateMap).forEach(k => loose[normLab(k)] = rateMap[k]);
    const rows = baru[histCode].rows.filter(r => !RTK.isSkip(r.label));
    let nMatched = 0;
    const out = rows.map(r => {
      const v = loose[normLab(r.label)];
      if (v !== undefined) nMatched++;
      return v !== undefined ? v : [0,0,0,0,0];
    });
    return nMatched === rows.length ? out : null;
  }
  const adjBaru = {}, adjAwal = {};
  // Posisi tabel di Persediaan (baris header, jumlah baris); buildAdj menolak bila tak cocok.
  [['2.C.1','3.A.1',23,14], ['2.C.2','3.A.2',67,6], ['2.C.3','3.A.3',84,2],
   ['2.D.1','3.B.1',148,11], ['2.D.2','3.B.2',169,6], ['2.D.3','3.B.3',186,2]]
    .forEach(([hist, proj, hdrRow, n]) => {
      const a = buildAdj(hist, rateTable(hdrRow, n));
      if (a) { adjBaru[proj] = a; adjAwal[proj] = PROJ_YEARS[0]; }
    });

  // ── Laju KK per karakteristik (4.C.2–4.C.8) dari 'Kebutuhan' ──
  // Tiap karakteristik dicari lewat judul "… Menurut <Karakteristik>"; kolom tahunnya
  // tepat di bawah "Perkiraan Laju Pertumbuhan".
  const kebKK = sheet('Kebutuhan');
  if (kebKK) {
    const KAR_KK = [
      [/golongan\s+umur/i, '2.F.2', '4.C.2'], [/pendidikan/i, '2.F.3', '4.C.3'],
      [/jenis\s+kelamin/i, '2.F.4', '4.C.4'], [/status\s+pekerjaan/i, '2.F.5', '4.C.5'],
      [/jenis\s+pekerjaan|jabatan/i, '2.F.6', '4.C.6'], [/jam\s+kerja/i, '2.F.7', '4.C.7'],
      [/kabupaten|kota/i, '2.F.8', '4.C.8']
    ];
    const judulKK = [];
    kebKK.forEach((row, i) => {
      const m = row && typeof row[1] === 'string' && /menurut\s+(.+)$/i.exec(row[1].trim());
      if (m) judulKK.push([i, m[1]]);
    });
    judulKK.forEach(([iJudul, kar], urut) => {
      const cocok = KAR_KK.find(([pola]) => pola.test(kar));
      if (!cocok) return;                                  // mis. Lapangan Usaha: lewat elastisitas
      const [, hist, proj] = cocok;
      const batas = urut + 1 < judulKK.length ? judulKK[urut + 1][0] : kebKK.length;
      let kol = null, iHdr = -1;
      for (let j = iJudul + 1; j < Math.min(iJudul + 10, batas); j++) {
        const k = kebKK[j] ? kolomTahun(kebKK[j], PROJ_YEARS) : null;
        const atas = k && kebKK[j - 1] ? String(kebKK[j - 1][k[0]] || '') : '';
        if (k && /perkiraan\s+laju/i.test(atas)) { kol = k; iHdr = j; break; }
      }
      if (!kol) return;
      const peta = {};
      for (let j = iHdr + 1; j < batas; j++) {
        const row = kebKK[j]; if (!row) continue;
        const lab = row[1];
        if (lab === null || lab === undefined || String(lab).trim() === '') continue;
        if (/^jumlah$/i.test(String(lab).trim())) break;
        const vals = kol.map(i => num(row[i]));
        if (vals.some(v => v === null)) continue;
        peta[String(lab).trim()] = vals;
      }
      const a = buildAdj(hist, peta);
      if (a && a.length) { adjBaru[proj] = a; adjAwal[proj] = PROJ_YEARS[0]; }
    });
  }

  // ── Elastisitas (sheet 'Kebutuhan') & laju PDRB (sheet 'PDRB') per sektor ──
  //    Dibaca langsung dari sumbernya, tidak perlu ditebak balik (pulihkanElastisitas).
  const gpdrb = {}, elas = {};
  if (baru['2.F.1']) {
    const sectorLabel2F1 = {};
    baru['2.F.1'].rows.forEach(r => { if (!RTK.isSkip(r.label)) sectorLabel2F1[cleanSector(r.label)] = r.label; });
    const SECTOR_ALIAS = {
      'perdagangan besar dan eceran reparasi mobil dan sepeda motor': 'perdagangan besar dan eceran reparasi dan perawatan mobil',
      'real estate': 'real estat',
      'administrasi pemerintahan pertahanan dan jaminan sosial wajib': 'administrasi pemerintahan pertahanan dan jaminan sosial w'
    };
    const resolveSector = key => sectorLabel2F1[key]
      || (SECTOR_ALIAS[key] && sectorLabel2F1[SECTOR_ALIAS[key]]) || null;

    // Tambal 2.A.1 tahun pertama & terakhir dari Kebutuhan (kolom E/F).
    const keb = sheet('Kebutuhan');
    if (keb) {
      for (let rr = 0; rr < keb.length; rr++) {
        const row = keb[rr]; if (!row) continue;
        const lab = row[1]; if (!lab) continue;
        const canon = resolveSector(cleanSector(String(lab)));
        if (!canon) continue;
        const vAwal = num(row[4]), vAkhir = num(row[5]);
        if (vAwal === null || vAkhir === null) continue;
        const r = baru['2.A.1'] && baru['2.A.1'].rows.find(x => x.label === canon);
        if (r) { r.vals[0] = vAwal; r.vals[HIST_YEARS.length - 1] = vAkhir; }
      }
      const kebHdrIdx = cariHeaderTahun(keb, PROJ_YEARS);
      if (kebHdrIdx >= 0) {
        const kolE = kolomTahun(keb[kebHdrIdx], PROJ_YEARS);
        for (let rr = kebHdrIdx + 1; rr < keb.length; rr++) {
          const row = keb[rr];
          if (!row || row[1] === null || row[1] === undefined) continue;
          const lab = String(row[1]).trim();
          if (/^jumlah$/i.test(lab)) break;
          const canon = resolveSector(cleanSector(lab));
          if (!canon) continue;
          const vals = kolE.map(i => num(row[i]));
          if (vals.some(v => v === null)) continue;
          elas[canon] = vals;
        }
      }
    }
    const pdrb = sheet('PDRB');
    if (pdrb) {
      const pdrbHdrIdx = cariHeaderTahun(pdrb, PROJ_YEARS);
      if (pdrbHdrIdx >= 0) {
        const kolG = kolomTahun(pdrb[pdrbHdrIdx], PROJ_YEARS);
        for (let rr = pdrbHdrIdx + 1; rr < pdrb.length; rr++) {
          const row = pdrb[rr];
          if (!row || row[0] === null || row[0] === undefined) continue;
          const lab = String(row[0]).trim();
          if (/^jumlah$/i.test(lab)) break;
          const canon = resolveSector(cleanSector(lab));
          if (!canon) continue;
          const vals = kolG.map(i => num(row[i]));
          if (vals.some(v => v === null)) continue;
          gpdrb[canon] = vals;
        }
      }
    }
  }

  // ── Nama daerah, ditebak dari subjudul "Di <Daerah> <pA> - <pZ>" ──
  let daerahBaru = null;
  for (let i = 0; i < Math.min(hp.length, 5); i++) {
    const t = hp[i] && hp[i][0];
    const m = t && /^Di\s+(.+?)\s+\d{4}\s*-\s*\d{4}/i.exec(String(t));
    if (m) { daerahBaru = m[1].trim(); break; }
  }

  return {
    baru, oddBaru: {}, excelBaru, adjBaru, adjAwal, targetBaru: {}, daerahBaru,
    // Laju PDRB & elastisitas langsung dari sumbernya (dipasang saat Hitung).
    _gpdrbLangsung: gpdrb, _elasLangsung: elas,
    _lajuLangsungAwal: PROJ_YEARS[0],
    catatanTahun
  };
}

/* ── Membaca & memvalidasi berkas ─────────────────────────────────── */
/**
 * Pesan galat untuk pengguna. Pesan mesin sudah berbahasa Indonesia; galat pustaka Excel
 * (bahasa Inggris, mis. "Unsupported ZIP encryption") diganti penjelasan yang bisa ditindaklanjuti.
 */
function pesanGagalBaca(err) {
  const asli = String(err && err.message || err || '');
  if (/zip|encrypt|password|corrupt|unsupported|end of data|cfb|invalid|unexpected|signature|file format/i.test(asli)) {
    return 'Berkas rusak, dilindungi kata sandi, atau bukan berkas Excel yang utuh. ' +
      'Buka berkasnya di Excel, lalu simpan ulang sebagai .xlsx tanpa kata sandi (rincian teknis: ' + asli + ').';
  }
  return asli;
}

/**
 * Baca & validasi berkas Excel lalu simpan di BERKAS — TIDAK menghitung apa pun.
 * selesai(): dipanggil sesudah berkas sah terpasang (dipakai pemulihan simpan otomatis).
 */
function bacaBerkas(file, selesai) {
  if (!file) return;
  const st = $('.up-st');
  const tulis = (kls, teks) => {
    if (st) { st.className = 'up-st' + (kls ? ' ' + kls : ''); st.textContent = teks; }
  };

  // Excel bermakro (.xlsm) ditolak dengan pesan tersendiri (bukan "bukan berkas Excel").
  if (/\.xlsm$/i.test(file.name)) {
    tulis('is-bad', 'Berkas ditolak — Excel bermakro (.xlsm) belum diterima.');
    notify('bad', 'Berkas ini tidak dipakai',
      '<code>' + esc(file.name) + '</code> adalah berkas Excel bermakro (.xlsm) yang belum diterima mesin. ' +
      'Buka di Excel, lalu simpan ulang sebagai <code>.xlsx</code> (File → Save As → Excel Workbook).');
    return;
  }
  if (!/\.(xlsx|xls)$/i.test(file.name)) {
    tulis('is-bad', 'Berkas ditolak — bukan berkas Excel.');
    notify('bad', 'Berkas ini tidak dipakai',
      '<code>' + esc(file.name) + '</code> bukan berkas Excel. Mesin hanya menerima ' +
      '<code>.xlsx</code> atau <code>.xls</code>.');
    return;
  }

  tulis('', 'Membaca berkas…');
  const rd = new FileReader();
  rd.onerror = () => {
    tulis('is-bad', 'Berkas gagal dibaca.');
    notify('bad', 'Berkas ini tidak dipakai',
      '<code>' + esc(file.name) + '</code> gagal dibaca dari perangkat Anda.');
  };
  rd.onload = e => {
    try {
      const wb = XLSX.read(new Uint8Array(e.target.result), { type: 'array' });
      // Dua format berkas dikenali dari nama sheet-nya; sisa alurnya sama.
      const ada = nama => wb.SheetNames.includes(nama);
      const formatResmi = ada('Hasil Proyeksi') && ada('Persediaan');
      const keadaanMesin = () => SIAP
        ? 'Hasil yang sedang tampil <b>tetap dari ' + (BERKAS ? esc(BERKAS.nama) : 'sumber sebelumnya') + '</b>.'
        : 'Mesin masih kosong dan belum menghitung apa pun.';
      // Aplikasi RTK versi lain (punya Persediaan & Kebutuhan, tanpa Hasil Proyeksi) belum dikenali — jelaskan, jangan
      // menyebut "tidak ada sheet BAB II" yang membingungkan.
      if (!formatResmi && ada('Persediaan') && ada('Kebutuhan')) {
        tulis('is-bad', 'Berkas ditolak — format Aplikasi RTK versi lain.');
        notify('bad', 'Berkas ini tidak dipakai — data tidak berubah',
          '<code>' + esc(file.name) + '</code> tampak seperti berkas Aplikasi RTK versi lain: sheet <code>Hasil Proyeksi</code> ' +
          'tidak ada. Mesin membaca <b>Template RTK Makro</b> atau format resmi Aplikasi RTK yang memuat sheet ' +
          '<code>Hasil Proyeksi</code> &amp; <code>Persediaan</code>. Salin datanya ke Template RTK Makro (tombol ' +
          '<b>Unduh template Excel</b> di Langkah 1), lalu unggah lagi.<br>' + keadaanMesin());
        return;
      }
      const bahan = formatResmi ? bacaFormatResmi(wb) : bacaFormatTemplate(wb);
      const { baru, oddBaru, excelBaru, adjBaru, targetBaru } = bahan;
      const pelatihanBaru = bacaSheetPelatihan(wb);
      let daerahBaru = bahan.daerahBaru;

      // Berkas lama tanpa sheet Info: tebak daerah dari nama berkas RTK_Makro_<Daerah>_<pA>-<pZ>.xlsx
      if (!daerahBaru) {
        const m = /^RTK_Makro_(.+)_\d{4}-\d{4}\.xlsx?$/i.exec(file.name);
        if (m) daerahBaru = m[1].replace(/_+/g, ' ').trim();
      }

      /* — Validasi: dijalankan sebelum apa pun dipasang ke mesin — */
      const v = validasiBerkas(baru, excelBaru, adjBaru, targetBaru, bahan.setting || null);
      if (!v.ok) {
        tulis('is-bad', 'Berkas ditolak — periksa catatan di bawah.');
        notify('bad', 'Berkas ini tidak dipakai — data tidak berubah',
          '<code>' + esc(file.name) + '</code><br><ul class="flist">' +
          v.galat.map(t => '<li>' + t + '</li>').join('') + '</ul>' + keadaanMesin());
        return;
      }

      // Baris Target yang bukan indikator bertarget disebutkan, supaya tidak hilang diam-diam.
      if (bahan.targetTakDikenal && bahan.targetTakDikenal.length) {
        v.peringatan.push('Baris sheet <code>Target</code> berikut tidak dikenali sebagai indikator ' +
          'bertarget dan dilewati: ' + bahan.targetTakDikenal.map(t => '<b>' + esc(t) + '</b>').join(', ') + '.');
      }

      (bahan.catatanPdrb || []).forEach(c => v.peringatan.push(c));
      if (bahan.catatanTahun) v.peringatan.push(bahan.catatanTahun);

      /* — Berkas sah: taruh di antrean, JANGAN dihitung dulu — */
      const gpdrbLangsung = bahan._gpdrbLangsung, elasLangsung = bahan._elasLangsung;
      const lajuLangsungAwal = bahan._lajuLangsungAwal, adjAwal = bahan.adjAwal || {};
      BERKAS = {
        nama: file.name,
        sumber: 'excel',
        formatSumber: formatResmi ? 'resmi' : 'template',
        diterapkan: false,
        ukuran: file.size,
        daerah: daerahBaru,
        nTabel: Object.keys(baru).length,
        hA: v.hA, hZ: v.hZ, pA: v.pA, pZ: v.pZ,
        adaAdj: Object.keys(adjBaru).length > 0,
        adaTarget: Object.keys(targetBaru).length > 0,
        peringatan: v.peringatan,
        // Parameter Hitung: terisi dari berkas, boleh diubah user (lihat kartuParameter).
        param: { hA: v.hA, hZ: v.hZ, pA: v.pA, pZ: v.pZ, thDasar: v.par.thDasar },
        pilihanTahun: v.par.pilihanTahun,
        /** Pasang isi berkas menjadi keadaan mesin (dijalankan saat Hitung). */
        terapkan: function () {
          P.daerah = daerahBaru || '';

          RAW = baru; ODD = oddBaru; EXCEL = excelBaru;
          LEMBAR_ASLI = bahan.lembarAsli || {};
          PELATIHAN = pelatihanBaru;

          P.hA = BERKAS.param.hA; P.hZ = BERKAS.param.hZ;
          P.pA = BERKAS.param.pA; P.pZ = BERKAS.param.pZ;
          P.thDasar = BERKAS.param.thDasar;

          // Target selalu diganti oleh berkas ini, disejajarkan dengan rentang proyeksi.
          TARGET = susunTarget(targetBaru, P.pA, P.pZ);

          const nK = P.pZ - P.pA + 1;
          P.laju = {};
          RTK.PUK_KAR.concat(RTK.TPAK_KAR).concat(RTK.KK_KAR.slice(1)).forEach(([proj, hist]) => {
            P.laju[proj] = RTK.lajuBawaan(RTK.irisHistoris(RAW[hist], P.hA, P.hZ), P.hA, P.hZ, nK);
          });
          // Laju sheet adj per kode proyeksi → baris tabel historisnya (PUK_KAR/TPAK_KAR/KK_KAR).
          const proj2hist = {};
          RTK.PUK_KAR.concat(RTK.TPAK_KAR).concat(RTK.KK_KAR).forEach(([proj, hist]) => { proj2hist[proj] = hist; });
          Object.keys(adjBaru).forEach(projKode => {
            const hist = proj2hist[projKode];
            if (!hist || !RAW[hist] || !P.laju[projKode]) return;
            const br = RAW[hist].rows.filter(r => !RTK.isSkip(r.label));
            // Tahun sumber: header Adj-*, sheet Info, atau tahun awal proyeksi berkas.
            const awal = (projKode in adjAwal) ? adjAwal[projKode] : BERKAS.pA;
            adjBaru[projKode].forEach((vals, i) => {
              if (br[i]) P.laju[projKode][br[i].label] = sejajarkanDeret(vals, awal, P.pA, P.pZ);
            });
          });

          // Format resmi membawa laju PDRB & elastisitas langsung; Template ditebak dari tabel hasil.
          ASAL_ISIAN = asalKosong();
          if (gpdrbLangsung || elasLangsung) {
            P.gpdrb = {}; P.elas = {};
            Object.keys(gpdrbLangsung || {}).forEach(lab => {
              P.gpdrb[lab] = sejajarkanDeret(gpdrbLangsung[lab], lajuLangsungAwal, P.pA, P.pZ);
              ASAL_ISIAN.gpdrb[lab] = 'isian';
            });
            Object.keys(elasLangsung || {}).forEach(lab => {
              P.elas[lab] = sejajarkanDeret(elasLangsung[lab], lajuLangsungAwal, P.pA, P.pZ);
              ASAL_ISIAN.elas[lab] = 'isian';
            });
            ASAL_ISIAN.kode = { gpdrb: 'sheet PDRB berkas', elas: 'sheet Kebutuhan berkas' };
          } else {
            pulihkanElastisitas();
          }
          // Tugas 2 (review mentor): sektor tanpa laju PDRB / elastisitas di berkas → baseline historis.
          isiBaselineHistoris();
        }
      };

      tulis('', 'Berkas sah: ' + BERKAS.nTabel + ' tabel historis · historis ' + v.hA + '–' + v.hZ +
        (v.pA ? ' · proyeksi ' + v.pA + '–' + v.pZ : '') + '. Tekan Hitung untuk memproses.');
      // Simpan otomatis: berkas asli disimpan di perangkat supaya pekerjaan bisa dipulihkan tanpa unggah ulang.
      if (!MEMULIHKAN) idbBerkas('simpan', { nama: file.name, ukuran: file.size, data: e.target.result });
      const tertunda = PULIH_TERTUNDA && PULIH_TERTUNDA.potret.berkas.nama === file.name ? PULIH_TERTUNDA : null;
      if (typeof selesai === 'function') { selesai(); return; }
      if (tertunda) { MEMULIHKAN = true; lanjutPulih(tertunda); return; }
      notify('ok', 'Berkas sah — belum dihitung',
        '<code>' + esc(file.name) + '</code><br>' +
        'Tekan <b>Hitung</b> setelah memeriksa parameter.');
      render();
    } catch (err) {
      MEMULIHKAN = false;
      const pesan = pesanGagalBaca(err);
      tulis('is-bad', 'Gagal membaca berkas: ' + pesan);
      notify('bad', 'Berkas ini tidak dipakai — data tidak berubah',
        '<code>' + esc(file.name) + '</code><br>' + esc(pesan) +
        (SIAP ? '<br>Hasil yang sedang tampil tidak berubah.'
              : '<br>Mesin masih kosong dan belum menghitung apa pun.'));
    }
  };
  rd.readAsArrayBuffer(file);
}

/** Validasi isi berkas: `galat` menolak berkas, `peringatan` hanya catatan. */
function validasiBerkas(raw, excel, adj, target, setting) {
  const galat = [], peringatan = [];
  const kode = Object.keys(raw);

  if (!kode.length) {
    galat.push('Tidak ada satu pun sheet BAB II (kode tabel seperti <code>2.C.1</code>) yang ditemukan. ' +
      'Nama sheet harus persis kode tabelnya, bukan sekadar isi selnya.');
  }
  // Sheet pengendali yang tidak ada / tanpa baris / tanpa angka kini dilaporkan lewat daftar periksa
  // data minimum di bawah, supaya pengguna melihat semua kekurangan sekaligus.
  let kurangPengendali = false;
  TABEL_WAJIB.forEach(([k, nama]) => {
    if (!raw[k] || !raw[k].rows.length) kurangPengendali = true;
    else if (!raw[k].years.length) galat.push('Sheet <code>' + k + '</code> (' + nama + ') tidak punya kolom tahun pada baris kedua.');
    // Template yang belum diisi (tanpa angka) ditolak, bukan dihitung jadi nol semua.
    else if (!raw[k].rows.some(r => !RTK.isSkip(r.label) && r.vals.some(v => RTK.isNum(v) && v !== 0))) kurangPengendali = true;
  });

  // Tahun tidak dipatok: parameter diambil dari isi berkas (berkas tahun berapa pun diterima).
  const par = deteksiParameter(raw, excel, setting);
  let hA = par.hA, hZ = par.hZ, pA = par.pA, pZ = par.pZ;
  (par.catatanSetting || []).forEach(c => peringatan.push(c));

  // Data existing minimal — 4 tabel × tahun awal & akhir historis.
  const cekMinimum = periksaDataMinimum(raw, hA, hZ);
  if (!cekMinimum.ok || kurangPengendali) galat.push(htmlDataMinimum(cekMinimum, hA, hZ, par.dariSetting));

  if (!galat.length && par.pilihanTahun.length < 2) {
    galat.push('Tabel wajib hanya memuat ' + (par.pilihanTahun.length || 0) + ' tahun' +
      (par.pilihanTahun.length ? ' (' + par.pilihanTahun.join(', ') + ')' : '') + '. ' +
      'Laju CAGR (R05) butuh sedikitnya dua tahun yang sama-sama ada di tabel PUK dan TPAK.');
  }

  if (galat.length) return { ok: false, galat, peringatan, hA, hZ, pA, pZ, par, cekMinimum };

  // Baris yang kosong di tahun awal/akhir: berkas tetap diterima, proyeksi baris itu kosong.
  const kosongUjung = cekMinimum.daftar.filter(d => d.barisKosong.length);
  if (kosongUjung.length) {
    peringatan.push('Baris berikut belum berisi angka di tahun ' + hA + ' atau ' + hZ + ', sehingga laju bawaannya tidak ' +
      'bisa dihitung dari data. Lengkapi di Excel, atau periksa dan isi lajunya di Lembar Kerja: ' +
      kosongUjung.map(d => '<code>' + d.kode + '</code> ' + d.barisKosong.slice(0, 6).map(l => '<b>' + esc(l) + '</b>').join(', ') +
        (d.barisKosong.length > 6 ? ' dan ' + (d.barisKosong.length - 6) + ' baris lain' : '')).join('; ') + '.');
  }

  TABEL_DISARANKAN.forEach(([k, nama]) => {
    if (!raw[k]) peringatan.push('Sheet <code>' + k + '</code> (' + nama + ') tidak ada — tabel yang bergantung padanya akan keluar kosong.');
  });
  if (!raw['2.A.1'] && !raw['2.A.2']) {
    peringatan.push('Sheet PDRB (<code>2.A.1</code>/<code>2.A.2</code>) tidak ada — elastisitas dan produktivitas tidak dapat dihitung.');
  } else {
    // Judul sheet tidak sejalan dengan isinya → tebakan besar angka, diberitahukan.
    const p = RTK.pisahPdrb(raw);
    if (p.dari === 'besaran' && adaAngkaTabel(raw['2.A.1']) && adaAngkaTabel(raw['2.A.2'])) {
      const kN = p.nilai === raw['2.A.1'] ? '2.A.1' : '2.A.2';
      peringatan.push('Judul sheet <code>2.A.1</code>/<code>2.A.2</code> tidak memastikan mana nilai dan mana laju PDRB ' +
        '(judul kosong, atau tidak sesuai dengan isinya), jadi mesin menebak dari besar angkanya: <code>' + kN +
        '</code> dianggap <b>nilai PDRB</b> (angka terbesar) dan yang lain laju (%). Periksa bila ini keliru.');
    }
  }
  if (!Object.keys(adj).length) {
    peringatan.push('Tidak ada sheet <code>adj</code> — seluruh laju proyeksi memakai laju bawaan R05 dari data historis.');
  }
  if (!Object.keys(target).length) {
    peringatan.push('Tidak ada sheet <code>Target</code> — kolom selisih terhadap target tidak terisi.');
  }
  if (par.proyeksiDigeser) {
    const d = par.proyeksiDigeser;
    peringatan.push('Sheet hasil di berkas memuat tahun ' + d.pA + '–' + d.pZ + ', padahal data historis ' +
      'sudah sampai ' + par.hZ + '. Proyeksi tidak boleh dimulai pada atau sebelum tahun dasar (hasilnya ' +
      'menghitung mundur), jadi rentangnya digeser menjadi <b>' + pA + '–' + pZ + '</b> dengan panjang yang sama. ' +
      'Ubah di Konfigurasi Awal bila perlu.');
  }
  const kosong = kode.filter(k => !raw[k].rows.length);
  if (kosong.length) {
    peringatan.push('Sheet tanpa baris data: ' + kosong.map(k => '<code>' + k + '</code>').join(' ') + '.');
  }
  // PDRB kerap mulai lebih awal dari tabel tenaga kerja — cukup diberitahukan.
  const semuaTahun = new Set();
  Object.keys(raw).forEach(k => (raw[k].years || []).forEach(y => semuaTahun.add(y)));
  const lebihAwal = Array.from(semuaTahun).filter(y => y < par.hA).sort((a, b) => a - b);
  if (lebihAwal.length) {
    peringatan.push('Ada tabel yang memuat tahun ' + lebihAwal.join(', ') + ' — lebih awal daripada ' +
      'tabel PUK/TPAK yang mulai ' + par.hA + ' (lazimnya tabel PDRB, untuk menghitung laju tahun pertama). ' +
      'Rentang historis diisi ' + par.hA + '–' + par.hZ + ' mengikuti tabel PUK/TPAK; tahun yang lebih awal ' +
      'tetap terpakai oleh tabel PDRB sendiri.');
  }

  return { ok: true, galat, peringatan, hA, hZ, pA, pZ, par, cekMinimum };
}

/**
 * Format Template: pulihkan laju PDRB & elastisitas dari tabel HASIL 4.A / 4.C.1 berkas, per TAHUN sumbernya.
 * Elastisitas DIHITUNG BALIK dari rumus KK engine dengan pangkat (y − tahun dasar):
 *   E = ((KK_t ÷ PYB₀)^(1/t) − 1) × 100 ÷ g
 * Akibatnya KK hasil mesin pasti sama dengan 4.C.1 berkas (kecocokan tautologis — lihat
 * BUKTI-MESIN-MENGHITUNG.md §3). Fungsi ini sengaja dipertahankan: berkas hasil unduhan mesin
 * bisa dibuka lagi dengan angka yang sama (round-trip).
 * Sektor yang barisnya tidak berisi angka sama sekali TIDAK diisi 0;
 * sektor itu dibiarkan kosong supaya isiBaselineHistoris() mengisinya. Sektor yang berisi angka
 * diproses seperti biasa (sel tahun yang kosong = 0; keputusan sel kosong 4.C.1 masih tertunda).
 */
function pulihkanElastisitas() {
  P.gpdrb = {}; P.elas = {};
  const adaAngka = vals => (vals || []).some(v => typeof v === 'number');
  const pv = EXCEL['4.A.1'], nilai = EXCEL['4.A.2'], kk = EXCEL['4.C.1'], pyb = RAW['2.F.1'];
  const skala = t => { let m = 0; if (t) t.rows.forEach(r => r.vals.forEach(v => { if (typeof v === 'number') m = Math.max(m, Math.abs(v)); })); return m; };
  // Sheet 4.A.1/4.A.2 yang kosong (atau tidak ada) diabaikan. Dulu sheet kosong berskala 0
  // terpilih sebagai "laju", sehingga laju PDRB & elastisitas jadi 0 dan KK proyeksi datar.
  const ada = t => skala(t) > 0;
  let laju = null, val = null;
  // Judul sheet diperiksa untuk MEMASTIKAN pilihan besar angka (RTK.pisahPdrb /
  // jenisPdrb). Pilihannya tetap sama dengan sebelumnya; bila judul tidak sejalan, pengguna diberi peringatan.
  if (ada(pv) && ada(nilai)) {
    const p = RTK.pisahPdrb({ a: pv, b: nilai }, 'a', 'b');
    laju = p.laju; val = p.nilai;                     // dua-duanya berisi: skala kecil = laju (%)
    if (p.dari === 'besaran') ASAL_ISIAN.tebakanPdrb = '4.A.1 / 4.A.2';
  } else {
    const satu = ada(pv) ? pv : ada(nilai) ? nilai : null;
    if (satu && skala(satu) < 100) laju = satu;       // laju PDRB (%) wajarnya di bawah 100
    else val = satu;                                  // nilai PDRB → laju diturunkan di bawah
    const j = satu ? RTK.jenisPdrb(satu) : null;
    if (satu && !((laju && j === 'laju') || (val && j === 'nilai'))) ASAL_ISIAN.tebakanPdrb = satu === pv ? '4.A.1' : '4.A.2';
  }
  const gTahun = {};                    // { sektor: { tahun: laju PDRB } }
  const catat = (lab, tahun, deret, asal) => {
    const m = {}; tahun.forEach((y, j) => { m[y] = deret[j]; });
    gTahun[lab] = m;
    P.gpdrb[lab] = sejajarkanDeret(deret, tahun, P.pA, P.pZ);
    ASAL_ISIAN.gpdrb[lab] = asal;
  };
  const kodeSheet = t => (t === pv ? '4.A.1' : '4.A.2');
  if (laju) {
    ASAL_ISIAN.kode.gpdrb = 'sheet hasil ' + kodeSheet(laju) + ' berkas';
    laju.rows.forEach(r => {
      if (RTK.isSkip(r.label) || !adaAngka(r.vals)) return;
      catat(r.label, laju.years, r.vals.map(v => (typeof v === 'number' ? v : 0)), 'sheet');
    });
  } else if (val) {
    ASAL_ISIAN.kode.gpdrb = 'sheet hasil ' + kodeSheet(val) + ' berkas (nilai PDRB)';
    const hist = RTK.pisahPdrb(RAW).nilai;             // nilai PDRB historis (judul dulu, besaran cadangan)
    val.rows.forEach(r => {
      if (RTK.isSkip(r.label) || !adaAngka(r.vals)) return;
      const rh = hist ? RTK.cari(hist, r.label) : null;
      const base = rh ? rh.vals[hist.years.indexOf(P.thDasar)] : null;
      const out = []; let prev = base;
      r.vals.forEach(v => { out.push(RTK.lajuTahunan(v, prev) || 0); prev = v; });
      catat(r.label, val.years, out, 'balik');
    });
  }
  if (kk && pyb) {
    const iB = pyb.years.indexOf(P.thDasar);
    ASAL_ISIAN.kode.elas = 'sheet hasil 4.C.1 berkas';
    kk.rows.forEach(r => {
      if (RTK.isSkip(r.label) || !r.vals.some(v => typeof v === 'number' && v > 0)) return;
      const rh = RTK.cari(pyb, r.label);
      const base = rh && iB >= 0 ? rh.vals[iB] : null;
      const gm = gTahun[r.label] || {};
      const e = kk.years.map((y, j) => {
        const v = r.vals[j], g = gm[y], t = y - P.thDasar;
        if (!base || !v || base <= 0 || v <= 0 || !g || t <= 0) return 0;
        return (Math.pow(v / base, 1 / t) - 1) * 100 / g;
      });
      P.elas[r.label] = sejajarkanDeret(e, kk.years, P.pA, P.pZ);
      ASAL_ISIAN.elas[r.label] = 'balik';
    });
  }
}

/** Keadaan awal catatan asal nilai awal (lihat ASAL_ISIAN). */
function asalKosong() {
  return { gpdrb: {}, elas: {}, kode: {}, baseline: { gpdrb: [], elas: [] }, tebakanPdrb: null };
}

/**
 * Bila laju PDRB / elastisitas suatu sektor TIDAK ada di berkas
 * (mis. Template yang hanya berisi BAB II), nilai awalnya diisi baseline historis — sama untuk
 * semua tahun proyeksi — supaya KK tidak datar diam-diam:
 *   laju PDRB  g = CAGR nilai PDRB sektor itu, rentang hA–hZ                 (R05, RTK.lajuCAGR)
 *   elastisitas E = laju PYB ÷ laju PDRB sektor itu, rentang hA–hZ           (R16, RTK.elastisitas)
 * Angkanya sama dengan baris "Elastisitas Historis" (C['_ELAS_HIST']) yang dihitung engine.
 * Nilai yang SUDAH ada dari berkas tidak pernah ditimpa. Rumus engine tidak berubah.
 * @returns {{gpdrb:string[], elas:string[]}} sektor yang diisi baseline
 */
function isiBaselineHistoris() {
  const isi = { gpdrb: [], elas: [] };
  ASAL_ISIAN.baseline = isi;
  P.gpdrb = P.gpdrb || {}; P.elas = P.elas || {};
  const nilai = RTK.pisahPdrb(RAW).nilai, pyb = RAW['2.F.1'];
  const nK = Math.max(0, P.pZ - P.pA + 1), n = P.hZ - P.hA;
  const cagr = (t, lab) => {
    const r = t ? RTK.cari(t, lab) : null;
    const a = t ? t.years.indexOf(P.hA) : -1, z = t ? t.years.indexOf(P.hZ) : -1;
    return r && a >= 0 && z >= 0 ? RTK.lajuCAGR(r.vals[a], r.vals[z], n) : null;
  };
  const sektor = t => (t ? t.rows.filter(r => !RTK.isSkip(r.label) && !r.isJumlah).map(r => r.label) : []);
  const pasang = (bucket, jenis, lab, v) => {
    bucket[lab] = new Array(nK).fill(v);
    ASAL_ISIAN[jenis][lab] = 'baseline';
    if (isi[jenis].indexOf(lab) < 0) isi[jenis].push(lab);
  };
  // Laju PDRB: baris nilai PDRB historis (dipakai 4.A) …
  sektor(nilai).forEach(lab => {
    if (P.gpdrb[lab]) return;
    const g = cagr(nilai, lab);
    if (RTK.isNum(g)) pasang(P.gpdrb, 'gpdrb', lab, g);
  });
  // … dan label PYB 2.F.1 (dipakai 4.C.1) bila sektor padanannya juga tidak punya laju dari berkas.
  sektor(pyb).forEach(lab => {
    if (P.gpdrb[lab]) return;
    const rp = nilai ? RTK.cari(nilai, lab) : null;
    if (rp && ASAL_ISIAN.gpdrb[rp.label] !== 'baseline') return;   // padanannya punya laju berkas
    const g = cagr(nilai, lab);
    if (RTK.isNum(g)) pasang(P.gpdrb, 'gpdrb', lab, g);
  });
  // Elastisitas: tiap sektor PYB 2.F.1.
  sektor(pyb).forEach(lab => {
    if (P.elas[lab]) return;
    const E = RTK.elastisitas(cagr(pyb, lab), cagr(nilai, lab));
    if (RTK.isNum(E)) pasang(P.elas, 'elas', lab, E);
  });
  return isi;
}

/** Ringkasan sektor berbaseline untuk notifikasi sesudah Hitung (null bila tidak ada). */
function pesanBaseline() {
  const b = ASAL_ISIAN.baseline || {};
  const nG = (b.gpdrb || []).length, nE = (b.elas || []).length;
  if (!nG && !nE) return null;
  const bagian = [];
  if (nG) bagian.push('laju PDRB proyeksi (' + nG + ' sektor)');
  if (nE) bagian.push('elastisitas proyeksi (' + nE + ' sektor)');
  return bagian.join(' dan ') + ' tidak ada di berkas, sehingga dipakai <b>baseline historis ' +
    P.hA + '–' + P.hZ + '</b> (laju PDRB = CAGR R05, elastisitas = R16). Silakan sesuaikan di ' +
    'Lembar Kerja: <b>PDRB · Nilai PDRB</b> dan <b>KK · Elastisitas</b>.';
}

/** Kalimat asal nilai awal untuk satu jenis isian ('gpdrb' | 'elas') pada sektor-sektor halaman ini. */
function teksAsalIsian(jenis, labs) {
  const peta = ASAL_ISIAN[jenis] || {}, kode = (ASAL_ISIAN.kode || {})[jenis] || 'berkas';
  const nama = {
    isian: 'dibaca langsung dari ' + kode,
    sheet: 'dibaca dari ' + kode,
    balik: 'dihitung balik dari ' + kode,
    baseline: 'baseline historis ' + P.hA + '–' + P.hZ + ' (tidak ada di berkas)'
  };
  const kunci = Object.keys(peta);
  const asalDari = lab => peta[lab] || peta[kunci.find(k => RTK.norm(k) === RTK.norm(lab))] || 'kosong';
  const hitung = {};
  (labs || []).forEach(lab => { const a = asalDari(lab); (hitung[a] = hitung[a] || []).push(lab); });
  const urut = ['isian', 'sheet', 'balik', 'baseline', 'kosong'];
  // Nama sektor hanya ditulis bila sedikit (≤ 5) supaya keterangan tetap ringkas.
  const sebut = daftar => daftar.length <= 5 ? ': ' + daftar.map(lab => esc(pecahLabel(lab).nama || lab)).join(', ') : '';
  const bagian = urut.filter(a => hitung[a]).map(a => {
    const daftar = hitung[a];
    if (a === 'kosong') return '<b>tidak tersedia</b>, dihitung sebagai 0 (' + daftar.length + ' sektor' + sebut(daftar) + ')';
    const semua = daftar.length === labs.length;
    return '<b>' + nama[a] + '</b>' + (semua ? '' : ' (' + daftar.length + ' sektor' +
      (a === 'baseline' ? sebut(daftar) : '') + ')');
  });
  return bagian.join(' · ');
}

/** Kotak keterangan asal nilai awal di atas tabel isian elastisitas / laju PDRB (tugas 1 review mentor). */
function catatanAsalIsian(jenis, labs) {
  if (!labs || !labs.length) return null;
  const d = el('div', 'hint asal-isian');
  d.dataset.asal = jenis;
  d.innerHTML = '<span class="hint-ic">ⓘ</span><span>Asal nilai awal ' +
    (jenis === 'elas' ? 'elastisitas' : 'laju PDRB') + ': ' + teksAsalIsian(jenis, labs) +
    '. Angka yang Anda ubah di sel kuning tetap dipakai.</span>';
  return d;
}

/* ── Halaman indikator ────────────────────────────────────────────── */
/**
 * Satu indikator = satu halaman; karakteristik jadi sub-tab. Tabel lebar tiga blok:
 * Input Data → Perubahan Laju (isian, menulis ke P) → Proyeksi (dari C). Tidak menghitung sendiri.
 */
function panelIndikator() {
  const ind = INDIKATOR.find(i => i.id === indAktif) || INDIKATOR[0];
  const kar = ind.kar.find(k => k.id === karAktif) || ind.kar[0];
  const w = el('div', 'panel ipanel');
  w.dataset.ind = ind.id;

  // Indikator berdropdown: karakteristik dipilih dari tombol bar, jadi sub-tab tidak perlu;
  // karakteristik yang sedang dibuka ditulis di samping judul.
  const lewatDropdown = pakaiDropdown(ind);
  const kep = el('div', 'ipanel-h');
  kep.appendChild(el('h2', null, ind.judul));
  if (lewatDropdown) {
    kep.className += ' is-tanpa-tab';
    const k = el('span', 'ipanel-kar');
    k.title = TAMPILAN === 'lembar' ? 'Ganti karakteristik lewat tab di bagian bawah layar'
      : 'Ganti karakteristik lewat tombol ' + ind.label + ' ▾ di bar indikator';
    k.appendChild(el('span', 'ipanel-kar-l', kar.label));
    if (kodeKar(kar)) k.appendChild(el('span', 'ipanel-kar-kode', kodeKar(kar)));
    kep.appendChild(k);
  }
  // Status karakteristik kosong juga tampil di halaman, bukan hanya di dropdown.
  if (karKosong(ind, kar)) {
    const st = el('span', 'ipanel-status', 'belum ada data');
    st.title = 'Tabel sumber karakteristik ini kosong atau tidak ada pada berkas — isi sheet-nya di Excel lalu unggah ulang.';
    kep.appendChild(st);
  }
  w.appendChild(kep);

  // Hasil Proyeksi: seluruh kelompok tampil sekaligus, seperti sheet resmi.
  if (ind.hasilMode) {
    w.appendChild(lembarHasilKelompok(ind, kar));
    return w;
  }

  if (ind.kar.length > 1 && !lewatDropdown) {
    const sub = el('div', 'kartab');
    sub.setAttribute('role', 'tablist');
    ind.kar.forEach(k => {
      const b = el('button', 'kartab-b' + (k.id === kar.id ? ' is-on' : ''), k.label);
      b.type = 'button';
      b.setAttribute('role', 'tab');
      b.setAttribute('aria-selected', k.id === kar.id ? 'true' : 'false');
      b.onclick = () => pilihKar(k.id);
      sub.appendChild(b);
    });
    w.appendChild(sub);
  }

  if (ind.dukungMode) w.appendChild(lembarDukung(kar));
  else if (ind.pelatihanMode) w.appendChild(lembarPelatihan(kar));
  else if (ind.crosstabMode) w.appendChild(lembarCrosstab(ind, kar));
  else if (kar.elasMode) w.appendChild(lembarElastisitas(ind, kar));
  else if (kar.lajuPdrb) w.appendChild(lembarLajuPdrb(ind, kar));
  else w.appendChild(lembarStandar(ind, kar));
  return w;
}

/* — Bantu umum — */

/** Tahun-tahun proyeksi yang sedang dipakai. */
function tahunProyeksi() {
  const py = [];
  for (let y = P.pA; y <= P.pZ; y++) py.push(y);
  return py;
}

/** Sel angka biasa. Angka mendekati nol yang dibulatkan tampil "0", bukan "-0". */
function tdAngka(v, persen, kelas) {
  let teks = fmt(v, persen);
  if (/^-0([,.]0+)?$/.test(teks)) teks = teks.slice(1);
  const td = el('td', 'c-num' + (kelas ? ' ' + kelas : ''), teks);
  td.title = fmtFull(v);
  if (RTK.isNum(v) && v < 0 && /[1-9]/.test(teks)) td.className += ' is-neg';   // "0" hasil pembulatan tidak merah
  return td;
}

/** Angka laju/elastisitas: 2–4 desimal. */
function fmtLaju(v, des) {
  if (!RTK.isNum(v)) return '–';
  return tanpaMinusNol(v.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: des || 4 }));
}

/** Baca angka ketikan user: koma atau titik desimal (bila keduanya ada, yang paling kanan). */
function angkaIsian(s) {
  let t = String(s == null ? '' : s).trim().replace(/[\s%]/g, '');
  if (!t) return null;
  const koma = t.lastIndexOf(','), titik = t.lastIndexOf('.');
  if (koma >= 0 && titik >= 0) {
    t = koma > titik ? t.replace(/\./g, '').replace(',', '.') : t.replace(/,/g, '');
  } else {
    t = t.replace(',', '.');
  }
  if (!/^[-+]?(\d+\.?\d*|\.\d+)(e[-+]?\d+)?$/i.test(t)) return null;
  const v = Number(t);
  return isFinite(v) ? v : null;
}

/** Id aman untuk sel isian (dipakai memindah fokus sesudah Enter). */
const idSel = (kode, lab, y) =>
  ('ed_' + kode + '_' + RTK.norm(lab) + '_' + y).replace(/[^A-Za-z0-9]+/g, '_');

/** Isian laju boleh diubah pada indikator ini? (turunan & tampilan saja tidak) */
const bisaDiisi = (ind, kar) =>
  !ind.turunan && !ind.dukungMode && !ind.pelatihanMode && !ind.hasilMode && !ind.crosstabMode && !kar.lajuPdrb && !!kar.proj;

/** Wadah isian: elastisitas, laju PDRB, atau laju per tabel hasil. */
function bucketLaju(ind, kar) {
  if (kar.elas || kar.elasMode) return P.elas;
  if (ind.pdrbMode) return P.gpdrb;
  return (P.laju[kar.proj] = P.laju[kar.proj] || {});
}

/** Isian awal (sesudah Hitung) untuk tombol Reset Laju. */
function bucketAwal(ind, kar) {
  if (!LAJU_AWAL) return null;
  if (kar.elas || kar.elasMode) return LAJU_AWAL.elas;
  if (ind.pdrbMode) return LAJU_AWAL.gpdrb;
  return LAJU_AWAL.laju[kar.proj] || null;
}

/**
 * Label baris isian = baris tabel historis (tanpa Jumlah). Laju PDRB mengikuti tabel nilai
 * PDRB (bukan tabel laju yang di Template membawa baris "Laju Pertumbuhan Ekonomi").
 */
function labelIsian(ind, kar) {
  const src = C[ind.pdrbMode ? kodeNilaiPdrb() : kar.hist];
  return src ? src.rows.filter(r => !RTK.isSkip(r.label)).map(r => r.label) : [];
}

/** Karakteristik KK Lapangan Usaha (dipakai Auto Adj pada lembar elastisitas). */
const karKkLu = () => INDIKATOR.find(i => i.id === 'kk').kar.find(k => k.elas);

/**
 * Baris Jumlah tabel historis: R09 untuk orang/rupiah, TPAK agregat = ΣAK ÷ ΣPUK × 100;
 * tabel yang sudah punya baris Jumlah memakai baris itu.
 */
function jumlahHistoris(ind, kode) {
  const H = C[kode];
  if (!H) return null;
  const j = RTK.barisJumlah(H);
  if (j) return j.vals;
  const inti = H.rows.filter(r => !RTK.isSkip(r.label));
  if (/^2\.D\./.test(kode)) {
    const ak = C[kode.replace('2.D.', '2.E.')], puk = C[kode.replace('2.D.', '2.C.')];
    const jAk = RTK.barisJumlah(ak);
    if (!jAk || !puk) return null;
    const intiPuk = puk.rows.filter(r => !RTK.isSkip(r.label));
    return H.years.map(y => {
      const ia = ak.years.indexOf(y), ip = puk.years.indexOf(y);
      if (ia < 0 || ip < 0) return null;
      return RTK.tpakBalik(jAk.vals[ia], RTK.jumlah(intiPuk.map(r => r.vals[ip])));
    });
  }
  if (H.persen || (ind && ind.persen)) return null;
  return H.years.map((_, i) => RTK.jumlah(inti.map(r => r.vals[i])));
}

/** Label baris gabungan tabel historis & hasil, urut sesuai historis. */
function labelGabung(H, J) {
  const out = [], ada = new Set();
  [H, J].forEach(t => (t ? t.rows : []).forEach(r => {
    if (r.isJumlah || RTK.isSkip(r.label)) return;
    const k = RTK.norm(r.label);
    if (ada.has(k)) return;
    ada.add(k); out.push(r.label);
  }));
  return out;
}

/* — Tabel lebar tiga blok — */

/**
 * Tabel lebar yang digulir ke samping.
 * spec: kunci (posisi gulir), pojok, blok[] { kelas, kepala, kolom[], sel(row) },
 * baris[] { lab, jenis, kelas }, labelSel(row). Header 3 baris: blok · grup · tahun.
 */
function tabelLembar(spec) {
  const sc = el('div', 'lembar-scroll');
  sc.dataset.kunci = spec.kunci;
  const t = el('table', 'ltab');
  const thead = el('thead');
  const r1 = el('tr', 'lt-r1'), r2 = el('tr', 'lt-r2'), r3 = el('tr', 'lt-r3');
  const pojok = el('th', 'c-lab lt-lab lt-pojok', spec.pojok || '');
  pojok.rowSpan = 3;
  r1.appendChild(pojok);
  spec.blok.forEach((b, bi) => {
    if (bi > 0) { const g = el('th', 'lt-gap'); g.rowSpan = 3; r1.appendChild(g); }
    const h = el('th', 'lt-blk ' + (b.kelas || ''));
    h.colSpan = b.kolom.length;
    h.appendChild(b.kepala);
    r1.appendChild(h);
    let i = 0;
    while (i < b.kolom.length) {
      const k = b.kolom[i];
      if (k.grup) {
        let j = i;
        while (j < b.kolom.length && b.kolom[j].grup === k.grup) j++;
        const g = el('th', 'lt-grup ' + (b.kelas || ''), k.grup);
        g.colSpan = j - i;
        r2.appendChild(g);
        for (let q = i; q < j; q++) {
          r3.appendChild(el('th', 'c-num lt-th ' + (b.kolom[q].kelas || ''), b.kolom[q].label));
        }
        i = j;
      } else {
        const s = el('th', 'lt-th lt-tunggal ' + (k.kelas || ''), k.label);
        s.rowSpan = 2;
        r2.appendChild(s);
        i++;
      }
    }
  });
  thead.appendChild(r1); thead.appendChild(r2); thead.appendChild(r3);
  t.appendChild(thead);
  const tb = el('tbody');
  spec.baris.forEach(row => {
    const tr = el('tr', row.kelas || '');
    tr.appendChild(spec.labelSel(row));
    spec.blok.forEach((b, bi) => {
      if (bi > 0) tr.appendChild(el('td', 'lt-gap'));
      const sel = b.sel(row) || [];
      for (let q = 0; q < b.kolom.length; q++) tr.appendChild(sel[q] || el('td', 'lt-kosong'));
    });
    tb.appendChild(tr);
  });
  t.appendChild(tb);
  sc.appendChild(t);
  // Gulir otomatis (Tab, panduan, sorotan) berhenti di kanan kolom label yang menempel, bukan di bawahnya.
  if (typeof requestAnimationFrame === 'function') {
    requestAnimationFrame(() => {
      if (!pojok.getBoundingClientRect || !sc.style) return;
      const lebar = pojok.getBoundingClientRect().width;
      if (lebar) sc.style.scrollPaddingLeft = Math.ceil(lebar + 8) + 'px';
    });
  }
  return sc;
}

/** Kepala blok: judul, kode tabel, dan (opsional) tombol-tombol. */
function kepalaBlok(judul, kode, alat, tanda) {
  const d = el('div', 'blk-k');
  const t = el('div', 'blk-t');
  t.appendChild(el('span', 'blk-j', judul));
  if (kode) t.appendChild(el('span', 'blk-kode', kode));
  if (tanda) t.appendChild(el('span', 'blk-ubah', tanda));
  d.appendChild(t);
  if (alat) d.appendChild(alat);
  return d;
}

/** Sel label (kolom paling kiri, menempel saat digulir). */
function tdLabelLembar(row, labelJumlah) {
  if (row.jenis === 'data') {
    const td = tdLabel(row.lab);
    td.className += ' lt-lab';
    return td;
  }
  return el('td', 'c-lab lt-lab', row.jenis === 'jumlah' ? labelJumlah : '');
}

/** Petunjuk mengisi laju (muncul di atas tabel yang punya isian). */
function petunjukIsian(sebutan) {
  const p = el('div', 'hint');
  p.innerHTML = '<span class="hint-ic">✎</span> Klik angka <b>berwarna kuning</b> di blok <b>' + sebutan + '</b> untuk mengubah ' +
    '<span class="hint-sep">|</span> <kbd>Enter</kbd> simpan &amp; hitung ulang ' +
    '<span class="hint-sep">|</span> <kbd>Esc</kbd> batal';
  return p;
}

/* — Sel isian laju & catatan — */

/**
 * Sel isian satu tahun: Enter menyimpan ke P, menghitung ulang, lalu pindah ke baris bawah;
 * Esc mengembalikan nilai lama.
 */
function selIsian(bucket, lab, i, nKolom, id, idBawah, des) {
  const td = el('td', 'c-num c-isian');
  const vals = bucket[lab] || (bucket[lab] = new Array(nKolom).fill(0));
  const lama = RTK.isNum(vals[i]) ? vals[i] : 0;
  const inp = el('input', 'cell-isian' + (id === selBaru ? ' is-baru' : ''));
  inp.type = 'text';
  inp.inputMode = 'decimal';
  inp.id = id;
  inp.value = fmtLaju(lama, des);
  inp.title = fmtFull(lama) + ' — klik untuk mengubah';
  inp.setAttribute('aria-label', lab + ', kolom ' + (i + 1));
  inp.onfocus = () => { inp.value = String(lama).replace('.', ','); if (inp.select) inp.select(); };
  // Enter juga memicu 'change' sesudah keydown; tanpa penanda ini kotak lama menyimpan
  // & menggambar ulang sekali lagi, sehingga fokus di baris bawah hilang.
  let selesai = false;
  let ketikTimer = null;
  const batalKetikTimer = () => {
    if (ketikTimer) { clearTimeout(ketikTimer); ketikTimer = null; }
  };
  const simpan = pindah => {
    batalKetikTimer();
    if (selesai) return;
    const v = angkaIsian(inp.value);
    if (v === null) {
      const ketikan = String(inp.value).replace(/[<>&]/g, '');
      // Kembalikan ke nilai penuh seperti saat fokus (bukan tampilan berpembulatan): bila diisi tampilan
      // fmtLaju, 'change' saat blur menyimpan angka bulatan itu sebagai laju baru & klik berikutnya hilang.
      inp.value = String(lama).replace('.', ',');
      notify('warn', 'Isian tidak dipakai', '<code>' + ketikan + '</code> bukan angka — nilai lama dipertahankan.');
      return;
    }
    if (v === lama) {
      if (pindah && idBawah) { fokusBerikut = idBawah; selesai = true; render(); }
      return;
    }
    vals[i] = v;
    if (pindah && idBawah) fokusBerikut = idBawah;
    selBaru = id;
    selesai = true;
    hitungUlang();
    render();
  };
  /**
   * Naikkan/turunkan isian ±0,01 lewat tombol ▲▼ di sel atau tombol ↑/↓ keyboard,
   * lalu langsung dihitung ulang. Dasarnya angka yang sedang tertulis (bila sah), bila tidak nilai tersimpan.
   * toPrecision(12) membuang sisa pembulatan biner (0,433 + 0,01 = 0,443, bukan 0,44300000000000006).
   */
  const LANGKAH_ISIAN = 0.01;
  const geser = arah => {
    batalKetikTimer();
    if (selesai) return;
    // Kotak yang belum diketik menampilkan angka berpembulatan (fmtLaju) atau nilai penuh (saat fokus):
    // keduanya berarti "nilai tersimpan", jadi dasarnya `lama` yang penuh — bukan angka tampilan yang dibulatkan.
    const belumDiketik = inp.value === fmtLaju(lama, des) || inp.value === String(lama).replace('.', ',');
    const dasar = belumDiketik ? lama : angkaIsian(inp.value);
    const v = parseFloat(((dasar === null ? lama : dasar) + arah * LANGKAH_ISIAN).toPrecision(12));
    vals[i] = v;
    selBaru = id;
    fokusBerikut = id;
    selesai = true;
    hitungUlang();
    render();
  };
  inp.oninput = () => {
    batalKetikTimer();
    if (selesai) return;
    const raw = String(inp.value || '').trim();
    if (!raw || /[.,eE+-]$/.test(raw)) return;
    const v = angkaIsian(raw);
    if (v === null || v === lama) return;
    ketikTimer = setTimeout(() => {
      ketikTimer = null;
      simpan(false);
    }, 1000);
  };
  inp.onblur = () => {
    batalKetikTimer();
    if (selesai) return;
    const v = angkaIsian(inp.value);
    if (v === null || v === lama) {
      inp.value = fmtLaju(lama, des);
      return;
    }
    simpan(false);
  };
  inp.onkeydown = e => {
    if (e.key === 'Enter') { if (e.preventDefault) e.preventDefault(); simpan(true); }
    else if (e.key === 'Escape') { batalKetikTimer(); inp.value = String(lama).replace('.', ','); if (inp.blur) inp.blur(); }
    else if (e.key === 'ArrowUp' || e.key === 'ArrowDown') { if (e.preventDefault) e.preventDefault(); geser(e.key === 'ArrowUp' ? 1 : -1); }
  };
  inp.onchange = () => simpan(false);
  td.appendChild(inp);
  const spin = el('span', 'isian-spin');
  [['▲', 1, 'Naikkan 0,01'], ['▼', -1, 'Turunkan 0,01']].forEach(([t, arah, judul]) => {
    const b = el('button', 'isian-spin-b', t);
    b.type = 'button';
    b.tabIndex = -1;                          // keyboard memakai ↑/↓ di kotak isian
    b.title = judul;
    b.setAttribute('aria-label', judul + ' — ' + lab + ', kolom ' + (i + 1));
    b.onmousedown = e => { if (e && e.preventDefault) e.preventDefault(); };   // fokus tetap di kotak isian
    b.onclick = () => geser(arah);
    spin.appendChild(b);
  });
  td.appendChild(spin);
  return td;
}

/**
 * Sel catatan per baris (tidak ikut dihitung). Catatan tersimpan dikunci jadi teks supaya
 * tidak berubah tanpa sengaja; ✎ untuk mengubah, Esc batal, kosongkan untuk menghapus.
 */
function selCatatan(kode, lab) {
  const td = el('td', 'c-catatan');
  const k = kode + '|' + lab;
  /** Kotak isian; `awal` = isi catatan yang sedang diubah ('' bila baru). */
  const kotak = awal => {
    const inp = el('input', 'cell-catatan');
    inp.type = 'text';
    inp.value = awal;
    inp.placeholder = '—';
    inp.title = 'Tulis catatan, lalu tekan Enter untuk menyimpan';
    inp.setAttribute('aria-label', 'Catatan ' + lab);
    // Penanda: Enter/change/blur menyimpan sekali saja.
    let selesai = false;
    const simpan = () => {
      if (selesai) return null;
      selesai = true;
      const v = String(inp.value || '').trim();
      if (v) CATATAN[k] = v; else delete CATATAN[k];
      // Sel digambar ulang sendiri (tanpa render), jadi simpan otomatis dijadwalkan di sini.
      jadwalSimpan();
      return tampil();
    };
    inp.onkeydown = e => {
      if (e.key === 'Enter') {
        if (e.preventDefault) e.preventDefault();
        const b = simpan();
        if (b && typeof b.focus === 'function') b.focus();
      } else if (e.key === 'Escape') {
        selesai = true;
        const b = tampil();
        if (b && typeof b.focus === 'function') b.focus();
      }
    };
    inp.onchange = simpan;
    inp.onblur = simpan;
    return inp;
  };
  /** Isi sel menurut CATATAN: teks terkunci + tombol ✎, atau kotak kosong. */
  const tampil = () => {
    td.innerHTML = '';
    const isi = CATATAN[k] || '';
    if (!isi) { td.appendChild(kotak('')); return null; }
    const w = el('div', 'catatan-kunci');
    const t = el('span', 'catatan-teks', isi);
    t.title = isi;
    const b = el('button', 'catatan-ubah', '✎');
    b.type = 'button';
    b.title = 'Ubah catatan';
    b.setAttribute('aria-label', 'Ubah catatan ' + lab);
    b.onclick = () => {
      td.innerHTML = '';
      const inp = kotak(isi);
      td.appendChild(inp);
      if (typeof inp.focus === 'function') inp.focus();
      // Kursor di akhir teks, bukan seluruh teks terpilih (ketukan tak sengaja tidak menghapusnya).
      if (typeof inp.setSelectionRange === 'function') inp.setSelectionRange(isi.length, isi.length);
    };
    w.appendChild(t);
    w.appendChild(b);
    td.appendChild(w);
    return b;
  };
  tampil();
  return td;
}

/* — Tombol di atas blok isian — */

function tombolAlat(isi, judul, aksi, kelas) {
  const b = el('button', 'alat' + (kelas ? ' ' + kelas : ''), isi);
  b.type = 'button';
  b.title = judul;
  b.onclick = e => aksi(b, e);
  return b;
}

/**
 * Deret tombol: Rumus · Paste · Auto Adj (hanya bila ada Target) · Reset Laju · ⋯ Lainnya (Copy, Hapus Catatan).
 * Tombol yang jarang dipakai dikumpulkan supaya deretnya tidak ramai.
 */
function alatIsian(ind, kar, kunciRumus, sebutan) {
  const bar = el('div', 'alat-bar');
  bar.appendChild(tombolRumus(kunciRumus));
  bar.appendChild(tombolAlat('⎘ Paste', 'Tempel angka dari Excel ke blok ' + sebutan, () => tempelIsian(ind, kar), 'is-paste'));
  const karGs = kar.elasMode ? karKkLu() : kar;
  const adaTarget = !!(C['_TARGET'] && C['_TARGET'][karGs.proj]);
  const ga = tombolAlat('⚡ Auto Adj',
    adaTarget ? 'Goal seek: putar ' + sebutan + ' sampai Selisih terhadap Target = 0'
              : 'Auto Adj hanya tersedia untuk tabel yang punya Target (pengendali)',
    () => { if (adaTarget) goalSeek(ind, karGs); },
    'is-auto' + (adaTarget ? '' : ' is-off'));
  ga.id = 'gs-' + karGs.proj;
  if (!adaTarget) ga.disabled = true;
  bar.appendChild(ga);
  bar.appendChild(tombolAlat('↺ Reset Laju', 'Kembalikan ' + sebutan + ' ke nilai awal saat Hitung', () => resetIsian(ind, kar), 'is-reset'));
  const lain = el('details', 'alat-lain');
  const ringkas = el('summary', 'alat is-lain', '⋯ Lainnya');
  ringkas.title = 'Copy angka & hapus catatan';
  lain.appendChild(ringkas);
  const isi = el('div', 'alat-lain-isi');
  const tutup = f => (b, e) => { lain.open = false; f(b, e); };
  isi.appendChild(tombolAlat('⧉ Copy', 'Salin angka ' + sebutan + ' ke clipboard', tutup(() => salinIsian(ind, kar)), 'is-copy'));
  isi.appendChild(tombolAlat('✕ Hapus Catatan', 'Hapus semua catatan pada karakteristik ' + kar.label + ' saja',
    tutup(() => hapusCatatan(ind, kar)), 'is-hapus-catatan'));
  lain.appendChild(isi);
  bar.appendChild(lain);
  return bar;
}

/** Awalan kunci CATATAN satu karakteristik: kode tabel hasil, atau 'elas' untuk Elastisitas. */
const awalanCatatan = kar => (kar.elasMode ? 'elas' : kar.proj) + '|';
const kunciCatatan = kar => Object.keys(CATATAN).filter(k => k.indexOf(awalanCatatan(kar)) === 0);

/** Hapus catatan SATU karakteristik saja, sesudah konfirmasi "Ya" (tanpa hitung ulang). */
function hapusCatatan(ind, kar) {
  const n = kunciCatatan(kar).length;
  if (!n) {
    notify('warn', 'Belum ada catatan', 'Karakteristik <b>' + esc(kar.label) + '</b> belum punya catatan untuk dihapus.');
    return;
  }
  konfirmasi('Hapus ' + n + ' catatan ' + kar.label + '?',
    'Semua catatan pada <b>' + esc(ind.judul) + ' · ' + esc(kar.label) + '</b> akan dihapus. ' +
    'Catatan karakteristik lain tidak ikut terhapus.',
    () => {
      const kunci = kunciCatatan(kar);
      if (!kunci.length) return;
      kunci.forEach(k => { delete CATATAN[k]; });
      render();
      notify('ok', 'Catatan dihapus', kunci.length + ' catatan ' + esc(kar.label) + ' sudah dihapus.');
    }, { bahaya: true });
}

/** Hanya tombol Rumus (untuk blok tanpa isian). */
function alatRumus(kunciRumus) {
  const bar = el('div', 'alat-bar');
  bar.appendChild(tombolRumus(kunciRumus));
  return bar;
}

/** Tombol Rumus: popup muncul saat disorot/difokus, hilang saat kursor pergi; klik menguncinya. */
function tombolRumus(kunciRumus) {
  const b = tombolAlat('Rumus', 'Lihat rumus', t => { sembunyikanRumusMelayang(); bukaRumus(kunciRumus, t); }, 'is-rumus');
  b.dataset.rumus = kunciRumus;
  b.onmouseenter = () => tampilRumusMelayang(kunciRumus, b);
  b.onmouseleave = () => jadwalSembunyiRumus();
  b.onfocus = () => tampilRumusMelayang(kunciRumus, b);
  b.onblur = () => jadwalSembunyiRumus();
  return b;
}

/** Isi blok isian sebagai teks tab-separated (koma desimal, siap ditempel di Excel). */
function teksIsian(ind, kar) {
  const b = bucketLaju(ind, kar);
  return labelIsian(ind, kar).map(l => (b[l] || [])
    .map(v => (RTK.isNum(v) ? String(v).replace('.', ',') : '')).join('\t')).join('\n');
}

/** Sebutan isian untuk judul jendela: "Laju", "Elastisitas", atau "Laju PDRB". */
function sebutanIsian(ind, kar) {
  if (kar.elas || kar.elasMode) return 'Elastisitas';
  if (ind.pdrbMode) return 'Laju PDRB';
  return 'Laju';
}

function salinIsian(ind, kar) {
  const teks = teksIsian(ind, kar);
  const n = labelIsian(ind, kar).length;
  const berhasil = () => notify('ok', sebutanIsian(ind, kar) + ' disalin',
    n + ' baris × ' + tahunProyeksi().length + ' tahun. Tempel di Excel, atau pakai tombol <b>Paste</b>.');
  const manual = () => {
    MODAL = { jenis: 'salin', teks, ind: ind.id, kar: kar.id };
    fokusBerikut = 'modalTa';
    render();
  };
  const clip = typeof navigator !== 'undefined' && navigator.clipboard;
  if (clip && typeof clip.writeText === 'function') clip.writeText(teks).then(berhasil, manual);
  else manual();
}

/** Tombol Paste selalu membuka jendela Paste (clipboard tidak dibaca diam-diam). */
function tempelIsian(ind, kar) {
  MODAL = { jenis: 'tempel', teks: '', ind: ind.id, kar: kar.id };
  fokusBerikut = 'modalTa';
  render();
}

/**
 * Ringkasan tempelan terhadap ukuran yang dibutuhkan (nBaris × nKolom).
 * @returns {{grid, nBaris, nKolom, nAngka, jenis:'kosong'|'ok'|'warn'|'bad', pesan}}
 */
function ringkasTempel(teks, nBaris, nKolom) {
  const grid = bacaTempel(teks);
  const r = grid.length;
  const k = grid.reduce((m, row) => Math.max(m, row.length), 0);
  let nAngka = 0, adaKosong = false;
  grid.forEach((row, i) => {
    if (i >= nBaris) return;
    for (let j = 0; j < Math.min(nKolom, row.length); j++) {
      if (row[j] !== null) nAngka++; else adaKosong = true;
    }
    if (row.length < nKolom) adaKosong = true;
  });
  const hasil = { grid, nBaris: r, nKolom: k, nAngka };
  if (!String(teks || '').trim()) return Object.assign(hasil, { jenis: 'kosong',
    pesan: 'Belum ada data — klik kotak di atas lalu tekan <b>Ctrl+V</b>.' });
  if (!nAngka) return Object.assign(hasil, { jenis: 'bad',
    pesan: 'Tidak ada angka yang terbaca. Salin sel angkanya saja dari Excel.' });
  if (r === nBaris && k === nKolom && !adaKosong) return Object.assign(hasil, { jenis: 'ok',
    pesan: '<b>' + r + ' baris × ' + k + ' kolom</b> terbaca — pas, siap diterapkan.' });
  const catatan = [];
  if (r < nBaris) catatan.push('baris ke-' + (r + 1) + ' dan seterusnya tidak berubah');
  if (r > nBaris) catatan.push((r - nBaris) + ' baris terakhir diabaikan');
  if (k > nKolom) catatan.push('kolom ke-' + (nKolom + 1) + ' dan seterusnya diabaikan');
  if (adaKosong) catatan.push('sel yang kosong tidak mengubah nilai lama');
  return Object.assign(hasil, { jenis: 'warn',
    pesan: 'Terbaca <b>' + r + ' baris × ' + k + ' kolom</b> (dibutuhkan ' + nBaris + ' × ' + nKolom + ') — ' +
      catatan.join('; ') + '.' });
}

/** Teks tempelan Excel (Tab/Enter, atau titik koma) → grid angka; kolom label & baris tahun dilewati. */
function bacaTempel(teks) {
  return String(teks || '').replace(/\r/g, '').split('\n')
    .filter(b => b.trim() !== '')
    .map(b => {
      let sel = b.split('\t');
      if (sel.length === 1) sel = b.split(';');
      if (sel.length && String(sel[0]).trim() !== '' && angkaIsian(sel[0]) === null) sel = sel.slice(1);
      return sel.map(angkaIsian);
    })
    .filter(r => !(r.length && r.every(v => v !== null && Number.isInteger(v) && v >= 1990 && v <= 2100)));
}

/**
 * Pasang angka ke isian mulai baris & kolom pertama, lalu hitung ulang.
 * sumber: teks tempelan Excel, atau grid angka dari tabel jendela Paste (null = tidak diubah).
 */
function terapkanTempel(ind, kar, sumber) {
  const grid = Array.isArray(sumber) ? sumber : bacaTempel(sumber);
  const labs = labelIsian(ind, kar), b = bucketLaju(ind, kar), nK = tahunProyeksi().length;
  let n = 0;
  grid.forEach((row, i) => {
    if (i >= labs.length) return;
    const vals = b[labs[i]] || (b[labs[i]] = new Array(nK).fill(0));
    row.forEach((v, j) => { if (j < nK && v !== null) { vals[j] = v; n++; } });
  });
  if (!n) {
    notify('warn', 'Tidak ada angka yang ditempel',
      'Salin sel angka dari Excel (tanpa judul kolom), lalu tekan <b>Paste</b> lagi.');
    return 0;
  }
  MODAL = null;
  hitungUlang();
  render();
  notify('ok', 'Angka ditempel', n + ' sel diperbarui lalu dihitung ulang.');
  return n;
}

/** Kembalikan isian karakteristik ini ke nilai awal saat Hitung, lalu hitung ulang. */
function resetIsian(ind, kar) {
  const awal = bucketAwal(ind, kar), b = bucketLaju(ind, kar);
  if (!awal) { notify('warn', 'Belum ada nilai awal', 'Tekan Hitung lebih dulu.'); return; }
  labelIsian(ind, kar).forEach(l => { if (awal[l]) b[l] = awal[l].slice(); });
  if (ind.pdrbMode) { P.trenSektor = {}; if (P.trenUmum) P.trenUmum.aktif = false; }
  hitungUlang();
  render();
  notify('ok', 'Isian dikembalikan', kar.label + ' kembali ke nilai awal saat Hitung, lalu dihitung ulang.');
}

/* — Jendela Paste (dan salin manual) — */
/** Tombol "Unduh template Excel": buka jendela pilihan provinsi → kabupaten/kota. */
function bukaPilihTemplate() {
  MODAL = { jenis: 'template', prov: '', kab: '' };
  fokusBerikut = 'pilihProvinsi';
  render();
}

/**
 * Jendela "Unduh template Excel": pilih provinsi (38, wilayah-indonesia.js), lalu
 * SATU kabupaten/kota. Template tidak berisi 17 sheet ★ (tabel menurut Kabupaten/Kota); nama wilayah
 * ditulis di sheet Setting (unduhTemplateKosong di unduh-template.js).
 * PR: di SIRENATA, wilayah akan terisi otomatis dari profil ASN (belum selesai — lihat docs/RIWAYAT-PROYEK.md).
 */
function jendelaTemplate() {
  const tutup = () => { MODAL = null; render(); };
  const latar = el('div', 'modal-latar');
  latar.onclick = e => { if (e && e.target === latar) tutup(); };
  const m = el('div', 'modal modal-template');
  m.setAttribute('role', 'dialog');
  m.setAttribute('aria-modal', 'true');
  const kep = el('div', 'modal-h');
  const ic = el('span', 'modal-ic');
  const img = el('img', 'modal-ic-img');
  img.src = 'icons8-excel-24.png'; img.alt = ''; img.width = 24; img.height = 24;
  ic.appendChild(img);
  kep.appendChild(ic);
  kep.appendChild(el('div', 'modal-j', 'Unduh template Excel'));
  const x = el('button', 'modal-x', '×');
  x.type = 'button'; x.setAttribute('aria-label', 'Tutup'); x.onclick = tutup;
  kep.appendChild(x);
  m.appendChild(kep);

  const p = el('p', 'modal-p');
  p.innerHTML = 'Pilih <b>provinsi</b>, lalu <b>kabupaten atau kota</b> Anda. Nama wilayah langsung tertulis di sheet ' +
    '<b>Setting</b>; angkanya tetap kosong untuk Anda isi.';
  m.appendChild(p);
  // Jalan pintas ke panduan ambil data BPS.
  const keBps = el('button', 'tpl-ke-bps', 'Belum punya datanya? Lihat panduan ambil data dari BPS →');
  keBps.type = 'button'; keBps.id = 'btnTplKeBps'; keBps.onclick = () => bukaPanduanBps(0);
  m.appendChild(keBps);

  const wilayah = (typeof window !== 'undefined' && window.RTK_WILAYAH) || [];
  const pilihan = (id, label, kelas) => {
    const s = el('select', 'inp ' + kelas);
    s.id = id; s.setAttribute('aria-label', label);
    return s;
  };
  const opsiKe = (s, v, t, nonaktif, terpilih) => {
    const o = el('option', null, t); o.value = v;
    if (nonaktif) o.disabled = true;
    if (terpilih) o.selected = true;
    s.appendChild(o);
  };
  const sel = pilihan('pilihProvinsi', 'Provinsi', 'tpl-provinsi');
  opsiKe(sel, '', '— Pilih provinsi —', true, !MODAL.prov);
  wilayah.forEach(w => opsiKe(sel, w.provinsi, w.provinsi, false, MODAL.prov === w.provinsi));
  m.appendChild(sel);
  const selKab = pilihan('pilihKabKota', 'Kabupaten atau kota', 'tpl-provinsi tpl-kabkota');
  m.appendChild(selKab);

  const pratinjau = el('div', 'tpl-pratinjau');
  m.appendChild(pratinjau);

  const bar = el('div', 'modal-bar');
  const batal = el('button', 'btn btn-ghost', 'Batal');
  batal.type = 'button'; batal.onclick = tutup;
  const ok = el('button', 'btn btn-ok', '✓ Unduh');
  ok.type = 'button';
  /** Isi pilihan kabupaten/kota mengikuti provinsi; nonaktif sebelum provinsi dipilih. */
  const isiKab = () => {
    selKab.innerHTML = '';
    const w = wilayah.find(x => x.provinsi === MODAL.prov);
    selKab.disabled = !w;
    opsiKe(selKab, '', w ? '— Pilih kabupaten atau kota —' : '— Pilih provinsi dahulu —', true, !MODAL.kab);
    (w ? w.wilayah : []).forEach(s => opsiKe(selKab, s, s, false, MODAL.kab === s));
  };
  const perbarui = () => {
    const siap = !!(MODAL.prov && MODAL.kab);
    pratinjau.innerHTML = '';
    ok.disabled = !siap;
    ok.className = 'btn btn-ok' + (siap ? ' is-siap' : '');
    if (!MODAL.prov) { pratinjau.appendChild(el('div', 'tpl-ket', 'Belum ada provinsi yang dipilih.')); return; }
    if (!MODAL.kab) { pratinjau.appendChild(el('div', 'tpl-ket', 'Pilih kabupaten atau kota di Provinsi ' + MODAL.prov + '.')); return; }
    pratinjau.appendChild(el('div', 'tpl-ket', 'Template untuk ' + MODAL.kab + ', Provinsi ' + MODAL.prov +
      '. Tabel menurut Kabupaten/Kota tidak disertakan karena template ini untuk satu wilayah.'));
    // Data existing minimal agar mesin dapat menghitung.
    const minimal = el('div', 'tpl-ket tpl-minimal');
    minimal.innerHTML = '<b>Minimal diisi</b> (bertanda WAJIB di Daftar Isi): ' +
      '<code>2.C.1</code> PUK, <code>2.D.1</code> TPAK, <code>2.F.1</code> Penduduk yang Bekerja, ' +
      '<code>2.A.2</code> PDRB (nilai miliar Rp, atau struktur + baris "PDRB ( miliar )"), cukup untuk tahun awal dan tahun akhir historis ' +
      '(sheet Setting). Sheet lain boleh dikosongkan.';
    pratinjau.appendChild(minimal);
  };
  sel.onchange = () => { MODAL.prov = sel.value; MODAL.kab = ''; isiKab(); perbarui(); };
  selKab.onchange = () => { MODAL.kab = selKab.value; perbarui(); };
  ok.onclick = () => {
    const prov = MODAL.prov, kab = MODAL.kab;
    if (!prov || !kab) return;
    MODAL = null; render();
    unduhTemplateKosong(prov, kab);   // didefinisikan di unduh-template.js
  };
  isiKab();
  perbarui();
  bar.appendChild(batal);
  bar.appendChild(ok);
  m.appendChild(bar);
  latar.appendChild(m);
  return latar;
}

/* — Panduan ambil data dari BPS —
   Banyak ASN daerah belum paham asal data RTK Makro. Sebelum mengunduh template, pengguna diarahkan mengambil
   data awal dari bps.go.id (Sakernas & PDRB), lalu mengisinya ke sheet WAJIB template.
 Gambar beranotasi ada di folder panduan-bps/ (dibuat dari tangkapan layar situs BPS, 10 Des 2026). */
/** Lencana nomor (bulatan merah, angka putih) — sama dengan penanda bernomor di gambar panduan-bps/. */
const noBps = k => '<span class="bps-no">' + k + '</span>';
const PANDUAN_BPS = [
  { judul: 'Buka situs BPS', gambar: 'bps-1-beranda.jpg', w: 1300, h: 607,
    isi: 'Buka <a href="https://www.bps.go.id/id" target="_blank" rel="noopener">bps.go.id</a>. ' +
      noBps(1) + 'Untuk data kabupaten/kota, klik ikon lokasi lalu pilih <b>BPS kabupaten/kota Anda</b>. ' +
      noBps(2) + 'Buka menu <b>Produk</b>. ' +
      noBps(3) + 'Bisa juga langsung mengetik kata kunci di kotak pencarian (lihat langkah 7).' },
  { judul: 'Pilih BPS kabupaten/kota Anda', gambar: 'bps-1b-pilih-lokasi.jpg', w: 1300, h: 605,
    isi: noBps(1) + 'Klik ikon lokasi di kanan atas. ' +
      noBps(2) + 'Ketik nama kabupaten/kota Anda di kotak <b>Ubah Lokasi</b>. ' +
      noBps(3) + 'Pilih <b>BPS kabupaten/kota</b> Anda (bukan Indonesia atau provinsi), supaya tabel yang muncul berisi angka daerah Anda.' },
  { judul: 'Pilih Tabel Dinamis', gambar: 'bps-2-menu-produk.jpg', w: 640, h: 521,
    isi: 'Di menu <b>Produk</b>, pilih <b>Tabel Dinamis</b>. Di sini tabel bisa dipilih menurut subjek, tahun, dan wilayah.' },
  { judul: 'Pilih kategori, subjek, tabel, dan tahun', gambar: 'bps-3-pilih-tabel.jpg', w: 1300, h: 606,
    isi: noBps(1) + 'Kategori: <b>Statistik Demografi dan Sosial</b> untuk data tenaga kerja, <b>Statistik Ekonomi</b> untuk PDRB. ' +
      noBps(2) + 'Subjek: <b>Tenaga Kerja</b> atau <b>Neraca Ekonomi</b>. ' +
      noBps(3) + 'Klik judul tabel (sekali pilih maksimal 2 tabel). ' +
      noBps(4) + 'Centang tahunnya, minimal <b>tahun awal dan tahun akhir historis</b> yang akan dipakai. ' +
      'Pilih rentang historis <b>minimal 4 tahun</b> (mis. 2021-2024) supaya pemeriksaan konsistensi lulus.' },
  { judul: 'Pilih wilayah, Tambah, lalu Submit', gambar: 'bps-4-wilayah-submit.jpg', w: 1300, h: 598,
    isi: noBps(1) + 'Pilih karakteristik bila ada (mis. Perkotaan+Perdesaan = total). ' +
      noBps(2) + 'Centang <b>wilayah Anda</b> saja. ' +
      noBps(3) + 'Klik <b>Tambah</b>; ulangi untuk tabel kedua bila perlu. ' +
      noBps(4) + 'Klik <b>Submit</b>.' },
  { judul: 'Unduh tabel sebagai Excel', gambar: 'bps-5-unduh-xlsx.jpg', w: 1300, h: 604,
    isi: noBps(1) + 'Klik <b>Unduh</b>. ' +
      noBps(2) + 'Pilih <b>XLSX</b>, lalu simpan berkasnya karena angkanya akan disalin ke template pada langkah 8.' },
  { judul: 'Cara cepat: lewat kotak pencarian', gambar: 'bps-6-cari-cepat.jpg', w: 1300, h: 604,
    isi: 'Tabel juga bisa dibuka dari hasil pencarian di beranda atau dari <b>Produk → Statistik menurut Subjek</b>. ' +
      noBps(1) + 'Pastikan subjeknya Tenaga Kerja (atau Neraca Ekonomi). ' +
      noBps(2) + 'Pilih tahunnya. ' +
      noBps(3) + 'Klik <b>Unduh</b> → XLSX.' },
  { judul: 'Salin angkanya ke template', gambar: null, tabel: true,
    isi: 'Unduh template (tombol di bawah), lalu salin angka BPS ke <b>4 sheet bertanda WAJIB</b>. Cukup tahun awal dan ' +
      'tahun akhir historis; isi tahunnya di sheet <b>Setting</b>, dengan rentang historis <b>minimal 4 tahun</b> ' +
      '(mis. 2021-2024; kurang dari itu hasil tetap dihitung, tetapi berstatus &quot;Perlu diperiksa&quot;). Sheet lain boleh dikosongkan.' }
];

/** Pecah isi panduan menjadi pembuka + butir bernomor (satu baris per butir). Hanya span, supaya sah di dalam <p>. */
function susunIsiBps(html) {
  const bagian = String(html || '').split(/(?=<span class="bps-no">)/);
  const pembuka = /^<span class="bps-no">/.test(bagian[0]) ? '' : bagian.shift().trim();
  if (!bagian.length) return pembuka;
  const butir = bagian.map(b => {
    const m = /^(<span class="bps-no">[^<]*<\/span>)([\s\S]*)$/.exec(b);
    return '<span class="bps-butir-i">' + m[1] + '<span class="bps-butir-t">' + m[2].trim() + '</span></span>';
  }).join('');
  return (pembuka ? '<span class="bps-isi-p">' + pembuka + '</span>' : '') + '<span class="bps-butir">' + butir + '</span>';
}

/** Tombol "Lihat panduan ambil data" (Langkah 1). */
function bukaPanduanBps(langkah) {
  MODAL = { jenis: 'bps', langkah: langkah || 0 };
  render();
}

/** Jendela panduan ambil data BPS: satu langkah per halaman, gambar beranotasi, Sebelumnya / Berikutnya. */
function jendelaPanduanBps() {
  const n = PANDUAN_BPS.length;
  const i = Math.max(0, Math.min(n - 1, MODAL.langkah || 0));
  const lk = PANDUAN_BPS[i];
  const tutup = () => { MODAL = null; render(); };
  const ke = j => { MODAL.langkah = j; render(); };
  const latar = el('div', 'modal-latar');
  latar.onclick = e => { if (e && e.target === latar) tutup(); };
  const m = el('div', 'modal modal-bps');
  m.setAttribute('role', 'dialog');
  m.setAttribute('aria-modal', 'true');
  m.setAttribute('aria-label', 'Panduan ambil data dari BPS');
  m.tabIndex = -1;
  m.onkeydown = e => {
    if (e.key === 'ArrowRight' && i < n - 1) { e.preventDefault(); ke(i + 1); }
    else if (e.key === 'ArrowLeft' && i > 0) { e.preventDefault(); ke(i - 1); }
  };
  const kep = el('div', 'modal-h');
  kep.appendChild(ikonSvg('modal-ic', SVG_IKON.grafik));
  kep.appendChild(el('div', 'modal-j', 'Panduan ambil data dari BPS'));
  const x = el('button', 'modal-x', '×');
  x.type = 'button'; x.setAttribute('aria-label', 'Tutup'); x.onclick = tutup;
  kep.appendChild(x);
  m.appendChild(kep);

  // Penanda langkah (titik) — bisa diklik untuk loncat.
  const titik = el('div', 'bps-titik');
  PANDUAN_BPS.forEach((p, j) => {
    const b = el('button', 'bps-titik-b' + (j === i ? ' is-aktif' : '') + (j < i ? ' is-lewat' : ''), String(j + 1));
    b.type = 'button'; b.title = p.judul; b.setAttribute('aria-label', 'Langkah ' + (j + 1) + ': ' + p.judul);
    if (j === i) b.setAttribute('aria-current', 'step');
    b.onclick = () => ke(j);
    titik.appendChild(b);
  });
  m.appendChild(titik);

  const badan = el('div', 'bps-badan');
  badan.appendChild(el('div', 'bps-ke', 'Langkah ' + (i + 1) + ' dari ' + n));
  badan.appendChild(el('h3', 'bps-judul', lk.judul));
  // Tiap butir bernomor (lencana noBps) tampil di barisnya sendiri; kalimat sebelum butir pertama jadi pembuka.
  const isi = el('p', 'bps-isi'); isi.innerHTML = susunIsiBps(lk.isi); badan.appendChild(isi);
  if (lk.gambar) {
    const a = el('a', 'bps-gambar');
    a.href = 'panduan-bps/' + lk.gambar; a.target = '_blank'; a.rel = 'noopener';
    a.title = 'Buka gambar ukuran penuh';
    const img = el('img');
    img.src = 'panduan-bps/' + lk.gambar; img.alt = 'Tangkapan layar situs BPS: ' + lk.judul; img.loading = 'lazy';
    if (lk.w && lk.h) { img.width = lk.w; img.height = lk.h; }
    a.appendChild(img);
    badan.appendChild(a);
  }
  if (lk.tabel) {
    const t = el('table', 'bps-peta');
    t.innerHTML = '<thead><tr><th>Sheet template</th><th>Tabel BPS (kata kunci)</th><th>Yang diisi</th></tr></thead><tbody>' +
      '<tr><td><code>2.C.1</code> PUK menurut Golongan Umur</td><td data-label="Tabel BPS">Tenaga Kerja: ' +
        'Penduduk berumur 15 tahun ke atas menurut golongan umur dan jenis kegiatan (Sakernas ' +
        'Agustus)</td><td data-label="Yang diisi">Jumlah penduduk 15+ tiap golongan umur (orang)</td></tr>' +
      '<tr><td><code>2.D.1</code> TPAK menurut Golongan Umur</td><td data-label="Tabel BPS">Tabel yang ' +
        'sama, atau Tingkat Partisipasi Angkatan Kerja menurut golongan umur</td><td data-label="Yang ' +
        'diisi">TPAK (%) = angkatan kerja ÷ penduduk 15+ × 100</td></tr>' +
      '<tr><td><code>2.F.1</code> Penduduk yang Bekerja menurut Lapangan Usaha</td><td data-label="Tabel ' +
        'BPS">Tenaga Kerja: Penduduk 15 tahun ke atas yang bekerja menurut lapangan pekerjaan utama</td><td ' +
        'data-label="Yang diisi">Jumlah orang tiap lapangan usaha</td></tr>' +
      '<tr><td><code>2.A.2</code> PDRB menurut Lapangan Usaha</td><td data-label="Tabel BPS">Di situs BPS ' +
        'kab/kota Anda: Statistik Ekonomi → Neraca Ekonomi: PDRB (Seri 2010) atas dasar harga konstan ' +
        'menurut lapangan usaha</td><td data-label="Yang diisi">Ketik <b>nilai (miliar Rp)</b> tiap lapangan ' +
        'usaha, atau struktur (%) + baris "PDRB ( miliar )". <b>Cek satuan:</b> bila tabel BPS dalam ' +
        '<b>juta</b> Rupiah, bagi 1.000 dulu.</td></tr>' +
      '</tbody>';
    badan.appendChild(t);
    const cat = el('div', 'tpl-ket bps-catatan');
    cat.innerHTML = 'Judul tabel di situs BPS bisa sedikit berbeda; cari dengan kata kuncinya. ' +
      '<b>Perlu diingat:</b> data BPS hanyalah data awal. Laju dan elastisitas (sel kuning di Lembar Kerja) awalnya ' +
      'mengikuti tren historis, jadi periksa dan sesuaikan bersama tenaga ahli sebelum hasilnya dipakai.';
    badan.appendChild(cat);
  }
  m.appendChild(badan);

  const bar = el('div', 'modal-bar');
  const kiri = el('button', 'btn btn-ghost', i === 0 ? 'Tutup' : '← Sebelumnya');
  kiri.type = 'button'; kiri.onclick = i === 0 ? tutup : () => ke(i - 1);
  bar.appendChild(kiri);
  if (i < n - 1) {
    const kanan = el('button', 'btn btn-ok is-siap', 'Berikutnya →');
    kanan.type = 'button'; kanan.onclick = () => ke(i + 1);
    bar.appendChild(kanan);
  } else {
    const tpl = el('button', 'btn btn-ok is-siap', 'Unduh template Excel');
    tpl.type = 'button'; tpl.id = 'btnBpsTemplate'; tpl.onclick = bukaPilihTemplate;
    bar.appendChild(tpl);
  }
  m.appendChild(bar);
  latar.appendChild(m);
  return latar;
}

/** Jendela Paste: kotak tempel, status & pratinjau langsung, lalu Terapkan (atau Ctrl+Enter). */
function jendelaModal() {
  if (!MODAL) return null;
  if (MODAL.jenis === 'template') return jendelaTemplate();
  if (MODAL.jenis === 'bps') return jendelaPanduanBps();
  if (MODAL.jenis === 'tren') return jendelaTren();
  const ind = INDIKATOR.find(i => i.id === MODAL.ind);
  const kar = ind && ind.kar.find(k => k.id === MODAL.kar);
  const tutupModal = () => { MODAL = null; render(); };
  const latar = el('div', 'modal-latar');
  latar.onclick = e => { if (e && e.target === latar) tutupModal(); };
  const m = el('div', 'modal modal-' + MODAL.jenis);
  m.setAttribute('role', 'dialog');
  m.setAttribute('aria-modal', 'true');
  const sebutan = ind && kar ? sebutanIsian(ind, kar) : 'Laju';
  const labs = ind && kar ? labelIsian(ind, kar) : [];
  const py = tahunProyeksi();

  const kep = el('div', 'modal-h');
  kep.appendChild(ikonSvg('modal-ic', MODAL.jenis === 'salin' ? SVG_IKON.salin : SVG_IKON.papan));
  kep.appendChild(el('div', 'modal-j', MODAL.judul || (MODAL.jenis === 'salin'
    ? 'Salin ' + sebutan + ' ke Excel' : 'Paste ' + sebutan + ' dari Excel')));
  if (MODAL.jenis === 'tempel' && pustakaTur()) {
    const bp = el('button', 'modal-panduan', 'Panduan');
    bp.type = 'button';
    bp.title = 'Putar panduan jendela Paste';
    bp.onclick = () => mulaiTur('tempel');
    kep.appendChild(bp);
  }
  const x = el('button', 'modal-x', '×');
  x.type = 'button';
  x.setAttribute('aria-label', 'Tutup');
  x.onclick = tutupModal;
  kep.appendChild(x);
  m.appendChild(kep);

  const ta = el('textarea', 'modal-ta');
  ta.id = 'modalTa';
  ta.value = MODAL.teks || '';
  ta.rows = 7;
  ta.spellcheck = false;
  const bar = el('div', 'modal-bar');
  const batal = el('button', 'btn btn-ghost', MODAL.jenis === 'salin' ? 'Tutup' : 'Batal');
  batal.type = 'button';
  batal.onclick = tutupModal;

  if (MODAL.jenis === 'salin') {
    const p = el('p', 'modal-p');
    p.innerHTML = 'Browser tidak mengizinkan penyalinan otomatis. Teks di bawah sudah terpilih — tekan ' +
      '<kbd>Ctrl</kbd> + <kbd>C</kbd>, lalu tempel di Excel.';
    m.appendChild(p);
    m.appendChild(el('div', 'modal-meta', MODAL.meta || (labs.length + ' baris × ' + py.length + ' kolom · ' +
      'Kolom: ' + py.join(', '))));
    ta.readOnly = true;
    ta.onfocus = () => { if (typeof ta.select === 'function') ta.select(); };
    m.appendChild(ta);
    bar.appendChild(batal);
    m.appendChild(bar);
    latar.appendChild(m);
    return latar;
  }

  // ── Paste ──
  const p = el('p', 'modal-p');
  p.innerHTML = 'Salin <b>' + labs.length + ' baris × ' + py.length + ' kolom</b> nilai ' +
    sebutan.toLowerCase() + ' dari Excel <i>(tanpa header, tanpa tanda %)</i>, lalu paste di kotak di bawah.';
  m.appendChild(p);
  const contohLab = labs.slice(0, 3).map(l => pecahLabel(l).nama).join(', ') +
    (labs.length > 3 ? ', …(' + labs.length + ')' : '');
  m.appendChild(el('div', 'modal-meta', 'Baris: ' + contohLab + '  |  Kolom: ' + py.join(', ')));
  ta.placeholder = 'Paste data dari Excel di sini (Ctrl+V)…';
  ta.rows = 3;
  ta.className += ' is-tempel';
  m.appendChild(ta);

  const status = el('div', 'modal-status');
  status.setAttribute('aria-live', 'polite');
  m.appendChild(status);
  const pratinjau = el('div', 'modal-pratinjau');
  m.appendChild(pratinjau);

  const ok = el('button', 'btn btn-ok', '✓ Terapkan');
  ok.type = 'button';
  ok.title = 'Pasang angka di tabel ke isian lalu hitung ulang (Ctrl+Enter)';

  // Tabel isian: baris × tahun, berlabel. Sel kosong = nilai lama tidak berubah
  // (nilai lama tampil samar sebagai petunjuk). Menempel di kotak di atas mengisi
  // tabel ini; angka bisa diubah langsung per sel tanpa mencarinya di teks tempelan.
  const n = labs.length, nK = py.length;
  if (!MODAL.grid) MODAL.grid = labs.map(() => new Array(nK).fill(null));
  const bucket = ind && kar ? bucketLaju(ind, kar) : {};
  const sel = labs.map(() => []);
  const salah = new Set();
  // Tampil ringkas (4 desimal) seperti tabel isian; nilai lengkap saat sel diklik.
  const isiSel = (inp, v, lengkap) => {
    inp.value = !RTK.isNum(v) ? '' : lengkap ? String(v).replace('.', ',') : fmtLaju(v, 4);
    inp.className = 'tempel-sel' + (RTK.isNum(v) ? ' is-isi' : '');
  };
  const terapkan = () => { if (ind && kar && !ok.disabled) terapkanTempel(ind, kar, MODAL.grid); };
  ok.onclick = terapkan;

  // Status: dari bentuk tempelan bila baru ditempel; sesudah sel diubah manual, dari isi tabel.
  const tulisStatus = (jenis, pesan) => {
    status.className = 'modal-status is-' + jenis;
    status.innerHTML = '<span class="modal-status-ic">' +
      ({ ok: '✓', warn: '!', bad: '✕', kosong: '…' })[jenis] + '</span><span>' + pesan + '</span>';
  };
  const perbaruiStatus = ringkas => {
    const nIsi = MODAL.grid.reduce((a, r) => a + r.filter(RTK.isNum).length, 0);
    if (salah.size) tulisStatus('bad', '<b>' + salah.size + ' sel</b> bukan angka (ditandai merah) — perbaiki dulu sebelum Terapkan.');
    else if (ringkas && !MODAL.manual) tulisStatus(ringkas.jenis, ringkas.pesan);
    else if (!nIsi) tulisStatus('kosong', 'Belum ada angka — paste dari Excel di kotak di atas (<b>Ctrl+V</b>), atau ketik langsung di tabel.');
    else tulisStatus(nIsi === n * nK ? 'ok' : 'warn', '<b>' + nIsi + ' dari ' + (n * nK) + ' sel</b> akan diubah' +
      (nIsi === n * nK ? ' — siap diterapkan.' : '; sel yang kosong tidak mengubah nilai lama.'));
    ok.disabled = !nIsi || salah.size > 0;
    ok.className = 'btn btn-ok' + (ok.disabled ? '' : ' is-siap');
  };

  const t = el('table', 'modal-tabel tempel-tabel');
  const th = el('tr');
  th.appendChild(el('th', 'c-lab', 'Baris'));
  py.forEach(y => th.appendChild(el('th', 'c-num', String(y))));
  const thead = el('thead'); thead.appendChild(th); t.appendChild(thead);
  const tb = el('tbody');
  labs.forEach((lab, i) => {
    const tr = el('tr');
    tr.appendChild(el('td', 'c-lab', pecahLabel(lab).nama));
    py.forEach((y, j) => {
      const td = el('td', 'c-num');
      const inp = el('input', 'tempel-sel');
      inp.type = 'text';
      inp.inputMode = 'decimal';
      inp.id = 'tempel_' + i + '_' + j;
      const lama = (bucket[lab] || [])[j];
      inp.placeholder = RTK.isNum(lama) ? fmtLaju(lama, 4) : '·';
      inp.title = pecahLabel(lab).nama + ' · ' + y + (RTK.isNum(lama) ? ' — nilai sekarang ' + fmtFull(lama) : '');
      inp.setAttribute('aria-label', pecahLabel(lab).nama + ', ' + y);
      isiSel(inp, MODAL.grid[i][j]);
      inp.oninput = () => {
        const teks = String(inp.value).trim();
        const v = teks === '' ? null : angkaIsian(teks);
        const kunci = i + '_' + j;
        if (teks !== '' && v === null) { salah.add(kunci); inp.className = 'tempel-sel is-salah'; }
        else { salah.delete(kunci); MODAL.grid[i][j] = v; inp.className = 'tempel-sel' + (v === null ? '' : ' is-isi'); }
        MODAL.manual = true;
        perbaruiStatus();
      };
      inp.onfocus = () => {
        if (!salah.has(i + '_' + j) && RTK.isNum(MODAL.grid[i][j])) isiSel(inp, MODAL.grid[i][j], true);
        if (typeof inp.select === 'function') inp.select();
      };
      inp.onblur = () => { if (!salah.has(i + '_' + j)) isiSel(inp, MODAL.grid[i][j]); };
      inp.onkeydown = e => {
        if (!e || e.key !== 'Enter') return;
        if (e.preventDefault) e.preventDefault();
        if (e.ctrlKey || e.metaKey) { terapkan(); return; }
        const bawah = (sel[i + 1] || [])[j];                 // Enter: turun ke baris di bawahnya
        if (bawah && typeof bawah.focus === 'function') { bawah.focus(); if (bawah.select) bawah.select(); }
      };
      sel[i][j] = inp;
      td.appendChild(inp);
      tr.appendChild(td);
    });
    tb.appendChild(tr);
  });
  t.appendChild(tb);
  pratinjau.appendChild(t);

  // Menempel di kotak atas mengisi ulang seluruh tabel menurut posisi baris & kolom.
  const perbarui = () => {
    MODAL.teks = ta.value;
    const r = ringkasTempel(ta.value, n, nK);
    MODAL.grid = labs.map((_, i) => py.map((_, j) => {
      const v = (r.grid[i] || [])[j];
      return RTK.isNum(v) ? v : null;
    }));
    MODAL.manual = false;
    salah.clear();
    sel.forEach((baris, i) => baris.forEach((inp, j) => isiSel(inp, MODAL.grid[i][j])));
    perbaruiStatus(r);
  };
  ta.oninput = perbarui;
  ta.onkeydown = e => {
    if (e && e.key === 'Enter' && (e.ctrlKey || e.metaKey)) { if (e.preventDefault) e.preventDefault(); terapkan(); }
  };
  // Tabel yang sudah diisi (mis. sesudah render ulang) dipertahankan; bila belum, dibaca dari kotak tempel.
  if (MODAL.teks && !MODAL.manual && !MODAL.grid.some(r => r.some(RTK.isNum))) perbarui();
  else perbaruiStatus(MODAL.manual ? null : ringkasTempel(MODAL.teks || '', n, nK));

  bar.appendChild(batal);
  bar.appendChild(ok);
  m.appendChild(bar);
  latar.appendChild(m);
  return latar;
}

/* — Popup rumus — */

/** Pecahan-pecahan MathML untuk popup rumus. */
const MM = {
  i: s => '<mi>' + s + '</mi>',
  n: s => '<mn>' + s + '</mn>',
  o: s => '<mo>' + s + '</mo>',
  sub: (a, b) => '<msub>' + a + b + '</msub>',
  sup: (a, b) => '<msup>' + a + b + '</msup>',
  frac: (a, b) => '<mfrac>' + a + b + '</mfrac>',
  row: (...x) => '<mrow>' + x.join('') + '</mrow>',
  kurung: (x, l, r) => '<mrow><mo stretchy="true">' + (l || '(') + '</mo>' + x +
    '<mo stretchy="true">' + (r || ')') + '</mo></mrow>',
  blok: (...x) => '<math display="block">' + x.join('') + '</math>'
};

/** Isi popup rumus { judul, rumus: [MathML], ket } — notasi rumus engine.js, tidak dihitung di sini. */
function isiRumus(kunci) {
  const P0 = MM.sub(MM.i('P'), MM.n('0')), Pt = MM.sub(MM.i('P'), MM.i('t'));
  const jenis = String(kunci).split('|').pop();
  switch (jenis) {
    case 'laju': return {
      judul: 'Hitung Laju Pertumbuhan',
      rumus: [MM.blok(MM.i('r'), MM.o('='),
        MM.kurung(MM.row(MM.sup(MM.kurung(MM.frac(Pt, P0)), MM.frac(MM.n('1'), MM.i('n'))), MM.o('−'), MM.n('1')), '[', ']'),
        MM.o('×'), MM.n('100'), MM.o('%'))],
      ket: 'P<sub>t</sub> = nilai akhir | P<sub>0</sub> = nilai awal | n = rentang tahun'
    };
    case 'kk': return {
      judul: 'Hitung Kesempatan Kerja',
      rumus: [MM.blok(MM.sub(MM.i('KK'), MM.i('t')), MM.o('='), MM.sub(MM.i('PYB'), MM.n('0')), MM.o('×'),
        MM.sup(MM.kurung(MM.row(MM.n('1'), MM.o('+'), MM.frac(MM.row(MM.i('E'), MM.o('·'), MM.i('g')), MM.n('100')))),
          MM.row(MM.i('t'), MM.o('−'), MM.sub(MM.i('t'), MM.n('0')))))],
      ket: 'PYB<sub>0</sub> = penduduk bekerja tahun dasar | E = elastisitas | g = laju PDRB | t − t<sub>0</sub> = jarak dari tahun dasar'
    };
    case 'elas': return {
      judul: 'Hitung Elastisitas',
      rumus: [MM.blok(MM.i('E'), MM.o('='), MM.frac(MM.sub(MM.i('r'), MM.i('PYB')), MM.sub(MM.i('r'), MM.i('PDRB'))))],
      ket: 'r<sub>PYB</sub> = laju penduduk yang bekerja | r<sub>PDRB</sub> = laju PDRB (keduanya laju historis)'
    };
    case 'pdrb': return {
      judul: 'Hitung Nilai PDRB',
      rumus: [MM.blok(MM.sub(MM.i('PDRB'), MM.i('t')), MM.o('='), MM.sub(MM.i('PDRB'), MM.row(MM.i('t'), MM.o('−'), MM.n('1'))),
        MM.o('×'), MM.kurung(MM.row(MM.n('1'), MM.o('+'), MM.frac(MM.sub(MM.i('g'), MM.i('t')), MM.n('100')))))],
      ket: 'g<sub>t</sub> = laju pertumbuhan PDRB tahun t | tahun pertama dihitung dari nilai tahun dasar'
    };
    case 'ak': return {
      judul: 'Hitung Angkatan Kerja',
      rumus: [MM.blok(MM.i('AK'), MM.o('='), MM.frac(MM.row(MM.i('PUK'), MM.o('×'), MM.i('TPAK')), MM.n('100')))],
      ket: 'PUK = penduduk usia kerja | TPAK = tingkat partisipasi angkatan kerja (%)'
    };
    case 'prod': return {
      judul: 'Hitung Produktivitas',
      rumus: [MM.blok(MM.i('Produktivitas'), MM.o('='), MM.frac(MM.i('PDRB'), MM.i('KK')), MM.o('×'), MM.n('1000'))],
      ket: 'PDRB dalam miliar rupiah | KK dalam orang | hasil dalam juta rupiah per tenaga kerja'
    };
    case 'pt': return {
      judul: 'Hitung Penganggur Terbuka',
      rumus: [MM.blok(MM.i('PT'), MM.o('='), MM.i('AK'), MM.o('−'), MM.i('KK'))],
      ket: 'AK = angkatan kerja | KK = kesempatan kerja'
    };
    case 'tpt': return {
      judul: 'Hitung Tingkat Penganggur Terbuka',
      rumus: [MM.blok(MM.i('TPT'), MM.o('='), MM.frac(MM.i('PT'), MM.i('AK')), MM.o('×'), MM.n('100'), MM.o('%'))],
      ket: 'PT = penganggur terbuka | AK = angkatan kerja'
    };
    case 'bantu1': return {
      judul: 'Tabel Bantu Analisa Proyeksi 1',
      rumus: [MM.blok(MM.sub(MM.i('TB'), MM.i('t')), MM.o('='), MM.sub(MM.i('V'), MM.i('t')), MM.o('−'),
        MM.sub(MM.i('V'), MM.row(MM.i('t'), MM.o('−'), MM.n('1'))))],
      ket: 'V = PUK hasil proyeksi | tahun proyeksi pertama dikurangi nilai tahun dasar | ' +
        'Rata Tambahan / Tahun = rata-rata angka satu baris'
    };
    case 'bantu2': return {
      judul: 'Tabel Bantu Analisa Proyeksi 2',
      rumus: [MM.blok(MM.sub(MM.i('ΔTB'), MM.i('t')), MM.o('='), MM.sub(MM.i('TB'), MM.i('t')), MM.o('−'),
        MM.sub(MM.i('TB'), MM.row(MM.i('t'), MM.o('−'), MM.n('1'))))],
      ket: 'TB = angka Tabel Bantu 1 | mulai tahun proyeksi kedua | Rata Tambahan / Tahun = rata-rata angka satu baris'
    };
    case 'tren': return {
      judul: 'Tren Linier PDRB (TREND)',
      rumus: [MM.blok(MM.sub(MM.i('T'), MM.i('t')), MM.o('='), MM.i('a'), MM.o('+'), MM.i('b'), MM.o('·'), MM.i('t')),
        MM.blok(MM.sub(MM.i('g'), MM.i('t')), MM.o('='),
          MM.frac(MM.row(MM.sub(MM.i('T'), MM.i('t')), MM.o('−'), MM.sub(MM.i('T'), MM.row(MM.i('t'), MM.o('−'), MM.n('1')))),
            MM.sub(MM.i('T'), MM.row(MM.i('t'), MM.o('−'), MM.n('1')))), MM.o('×'), MM.n('100'))],
      ket: 'a, b = garis kuadrat terkecil atas PDRB historis pada rentang terpilih (sama dengan TREND di Excel) | ' +
        'T tahun dasar = nilai PDRB asli tahun dasar'
    };
    case 'struktur': return {
      judul: 'Hitung Struktur',
      rumus: [MM.blok(MM.i('Struktur'), MM.o('='), MM.frac(MM.sub(MM.i('V'), MM.i('i')), MM.row(MM.o('∑'), MM.i('V'))), MM.o('×'), MM.n('100'), MM.o('%'))],
      ket: 'V<sub>i</sub> = nilai satu baris | ∑V = jumlah seluruh baris pada tahun yang sama'
    };
    default: return null;
  }
}

/** Buka/tutup popup rumus di bawah tombol yang diklik. */
function bukaRumus(kunci, tombol) {
  if (rumusPop && rumusPop.kunci === kunci) { rumusPop = null; render(); return; }
  let x = 24, y = 140;
  if (tombol && typeof tombol.getBoundingClientRect === 'function') {
    const r = tombol.getBoundingClientRect();
    x = r.left; y = r.bottom + 8;
  }
  const lebar = typeof window.innerWidth === 'number' ? window.innerWidth : 1280;
  x = Math.max(12, Math.min(x, lebar - 452));
  rumusPop = { kunci, x, y };
  render();
}

function popRumus() {
  if (!rumusPop) return null;
  const p = kotakRumus(rumusPop.kunci);
  if (!p) return null;
  p.className += ' is-kunci';
  p.setAttribute('role', 'dialog');
  p.style.left = rumusPop.x + 'px';
  p.style.top = rumusPop.y + 'px';
  const x = el('button', 'rumus-x', '×');
  x.type = 'button';
  x.setAttribute('aria-label', 'Tutup rumus');
  x.onclick = () => { rumusPop = null; render(); };
  p.insertBefore ? p.insertBefore(x, p.firstChild) : p.appendChild(x);
  return p;
}

/** Popup rumus terkunci (posisi tetap) ditaruh lagi di bawah tombolnya sesudah render & saat menggulir. */
function posisikanRumusKunci() {
  if (!rumusPop || typeof document.querySelector !== 'function') return;
  const p = document.querySelector('.rumus-pop.is-kunci');
  if (!p || !p.style) return;
  const t = $$('.alat.is-rumus').find(b => b.dataset && b.dataset.rumus === rumusPop.kunci);
  if (!t || typeof t.getBoundingClientRect !== 'function') return;
  const r = t.getBoundingClientRect();
  const lebar = typeof window.innerWidth === 'number' ? window.innerWidth : 1280;
  p.style.left = Math.max(12, Math.min(r.left, lebar - 452)) + 'px';
  p.style.top = (r.bottom + 8) + 'px';
}

/** Kotak rumus (judul, rumus MathML, keterangan simbol) tanpa posisi. */
function kotakRumus(kunci) {
  const isi = isiRumus(kunci);
  if (!isi) return null;
  const p = el('div', 'rumus-pop');
  p.appendChild(el('div', 'rumus-j', isi.judul));
  isi.rumus.forEach(m => { const d = el('div', 'rumus-f'); d.innerHTML = m; p.appendChild(d); });
  const k = el('div', 'rumus-ket');
  k.innerHTML = isi.ket;
  p.appendChild(k);
  return p;
}

/** Popup rumus melayang (tanpa render ulang); kursor boleh pindah ke dalam popup. */
let rumusMelayang = null;
function tampilRumusMelayang(kunci, tombol) {
  batalSembunyiRumus();
  if (rumusPop && rumusPop.kunci === kunci) return;
  if (rumusMelayang && rumusMelayang.kunci === kunci) return;
  sembunyikanRumusMelayang();
  const p = kotakRumus(kunci);
  if (!p) return;
  p.className += ' is-melayang';
  p.setAttribute('role', 'tooltip');
  let x = 24, y = 140, atas = y;
  if (tombol && typeof tombol.getBoundingClientRect === 'function') {
    const r = tombol.getBoundingClientRect();
    x = r.left; y = r.bottom + 8; atas = r.top - 8;
  }
  const lebar = typeof window.innerWidth === 'number' ? window.innerWidth : 1280;
  p.style.left = Math.max(12, Math.min(x, lebar - 452)) + 'px';
  p.style.top = y + 'px';
  p.onmouseenter = batalSembunyiRumus;
  p.onmouseleave = () => jadwalSembunyiRumus();
  (document.body || $('#main')).appendChild(p);
  const tinggi = p.offsetHeight || 0, layar = window.innerHeight || 0;
  if (tinggi && layar && y + tinggi > layar - 8 && atas - tinggi > 8) p.style.top = (atas - tinggi) + 'px';
  rumusMelayang = { el: p, kunci, timer: 0 };
}
function jadwalSembunyiRumus() {
  if (!rumusMelayang) return;
  batalSembunyiRumus();
  rumusMelayang.timer = setTimeout(sembunyikanRumusMelayang, 140);
}
function batalSembunyiRumus() {
  if (rumusMelayang && rumusMelayang.timer && typeof clearTimeout === 'function') clearTimeout(rumusMelayang.timer);
  if (rumusMelayang) rumusMelayang.timer = 0;
}
function sembunyikanRumusMelayang() {
  if (!rumusMelayang) return;
  batalSembunyiRumus();
  const e = rumusMelayang.el;
  if (e && e.parentNode) e.parentNode.removeChild(e);
  rumusMelayang = null;
}

/* — Lembar standar: PUK · TPAK · AK · PDRB · KK · Penganggur · Produktivitas — */

function lembarStandar(ind, kar) {
  const w = el('div', 'lembar');
  const isian = bisaDiisi(ind, kar);
  const sebutan = kar.elas ? 'Perkiraan Elastisitas' : 'Perkiraan Laju Pertumbuhan';
  if (isian) w.appendChild(petunjukIsian(sebutan));

  const kunciR = ind.id + '|' + kar.id + '|' +
    (kar.elas ? 'kk' : ind.pdrbMode ? 'pdrb' : ind.id === 'ak' ? 'ak' : ind.id === 'prod' ? 'prod' :
     ind.id === 'tpt' ? 'pt' : 'laju');
  // Tugas 1 review mentor: asal nilai awal laju PDRB (berkas / hitung balik / baseline historis).
  if (ind.pdrbMode && isian) { const as = catatanAsalIsian('gpdrb', labelIsian(ind, kar)); if (as) w.appendChild(as); }
  if (ind.pdrbMode) { const tr = seksiTrenPdrb(ind, kar); if (tr) w.appendChild(tr); }
  // PDRB: Input Data memakai tabel bernilai rupiah — lihat kodeNilaiPdrb().
  // Subbab Produktivitas: kar.tampil memilih blok historis saja atau proyeksi saja;
  // tombol Rumus ikut di blok yang tampil.
  const spek = spekLembar({
    kunci: ind.id + '-' + kar.id,
    ind, kar,
    kodeH: kar.tampil === 'proj' ? null : ind.pdrbMode ? kodeNilaiPdrb() : kar.hist,
    kodeJ: kar.tampil === 'hist' ? null : kar.proj,
    judul: ind.judul,
    persen: !!ind.persen,
    isian, sebutan, kunciR,
    alatA: kar.tampil === 'hist' ? alatRumus(kunciR) : null,
    tanpaLabelC: kar.tampil === 'proj'   // blok Proyeksi berdiri sendiri: kolom label kedua tidak perlu
  });
  // PDRB · Nilai PDRB: 2.A.1 · laju isian · 4.A.2 · Rentang Tren berjajar dalam satu tabel yang digeser ke samping.
  // Blok Laju Pertumbuhan PDRB (4.A.1) ada di subbab "Laju Pertumbuhan PDRB" (lembarLajuPdrb).
  if (ind.pdrbMode) { const bt = blokTrenPdrb(ind, kar); if (bt) spek.blok.push(bt); }   // Rentang Tren paling kanan
  // PUK: Tabel Bantu Analisa Proyeksi 1 & 2 di kanan blok Proyeksi (digeser ke samping, seperti PDRB).
  if (ind.id === 'puk') blokBantuPuk(ind, kar).forEach(b => spek.blok.push(b));
  // Penganggur: blok TPT (historis & proyeksi) di kanan blok PT — satu tabel yang digeser ke samping.
  // Baris Target/Selisih hanya diisi bila TPT sendiri punya target.
  if (ind.id === 'tpt' && kar.projT) {
    const spekT = spekLembar({
      kunci: ind.id + '-' + kar.id + '-tpt',
      ind, kar, kodeH: kar.histT, kodeJ: kar.projT,
      judul: 'Tingkat Penganggur Terbuka',
      persen: true, isian: false, kunciR: ind.id + '|' + kar.id + '|tpt'
    });
    const adaTargetT = !!(C['_TARGET'] && C['_TARGET'][kar.projT]);
    spekT.blok.forEach(bt => spek.blok.push(Object.assign({}, bt, {
      sel: row => ((row.jenis === 'target' || row.jenis === 'selisih') && !adaTargetT) ? [] : bt.sel(row)
    })));
  }
  w.appendChild(tabelLembar(spek));
  return w;
}

/* — Tabel Bantu Analisa Proyeksi (PUK) — sheet Persediaan, kolom AO–AV & baris 42 — */

// Tabel Bantu 2 TERSEMBUNYI secara bawaan; tombol "+ Tabel Bantu 2" memunculkannya.
const BANTU2_BUKA = {};    // { kodeProyeksi: true } bila Tabel Bantu 2 sedang ditampilkan

/**
 * Deret Tabel Bantu satu baris. TB1 = V(t) − V(t−1); tahun proyeksi pertama dikurangi nilai tahun dasar.
 * TB2 = TB1(t) − TB1(t−1), mulai tahun proyeksi kedua.
 */
function deretBantu(proj, dasar) {
  const tb1 = proj.map((v, c) => {
    const prev = c === 0 ? dasar : proj[c - 1];
    return RTK.isNum(v) && RTK.isNum(prev) ? v - prev : null;
  });
  const tb2 = tb1.slice(1).map((v, c) => (RTK.isNum(v) && RTK.isNum(tb1[c]) ? v - tb1[c] : null));
  return { tb1, tb2 };
}

/** Rata Tambahan / Tahun = rata-rata angka satu baris tabel bantu. */
const rataDeret = d => {
  const a = (d || []).filter(RTK.isNum);
  return a.length ? a.reduce((s, v) => s + v, 0) / a.length : null;
};

/** Teks tab-separated (koma desimal) untuk tombol Copy tabel bantu. */
function teksTabelBantu(judulKol, baris) {
  const angka = v => (RTK.isNum(v) ? String(v).replace('.', ',') : '');
  return [judulKol.join('\t')].concat(baris.map(b => [b.label].concat(b.vals.map(angka)).join('\t'))).join('\n');
}

/** Salin teks bebas ke clipboard; bila ditolak browser, tampilkan jendela Salin. */
function salinTeks(teks, judul, meta) {
  const berhasil = () => notify('ok', judul + ' disalin', meta + '. Tempel di Excel.');
  const manual = () => {
    MODAL = { jenis: 'salin', teks, judul: 'Salin ' + judul + ' ke Excel', meta };
    fokusBerikut = 'modalTa';
    render();
  };
  const clip = typeof navigator !== 'undefined' && navigator.clipboard;
  if (clip && typeof clip.writeText === 'function') clip.writeText(teks).then(berhasil, manual);
  else manual();
}

/**
 * Tabel Bantu Analisa Proyeksi 1 & 2 untuk satu karakteristik PUK (hasil proyeksi akhir), sebagai
 * blok tambahan di kanan tabel utama — digeser ke samping, seperti PDRB. Baris Target/Selisih kosong.
 */
function blokBantuPuk(ind, kar) {
  const H = C[kar.hist], J = C[kar.proj];
  if (!J || !J.rows.length) return [];
  const py = J.years;
  const iD = H ? H.years.indexOf(P.thDasar) : -1;
  const jumH = jumlahHistoris(ind, kar.hist), barJ = RTK.barisJumlah(J);
  const labelJumlah = (barJ && barJ.label) || 'Jumlah';
  const baris = labelGabung(H, J).map(lab => ({ lab, jenis: 'data' }));
  if (barJ) baris.push({ jenis: 'jumlah', kelas: 'is-jml' });
  const deret = row => {
    let proj = null, dasar = null;
    if (row.jenis === 'data') {
      const rj = RTK.cari(J, row.lab), rh = H ? RTK.cari(H, row.lab) : null;
      proj = rj ? rj.vals : null;
      dasar = rh && iD >= 0 ? rh.vals[iD] : null;
    } else if (row.jenis === 'jumlah') {
      proj = barJ ? barJ.vals : null;
      dasar = jumH && iD >= 0 ? jumH[iD] : null;
    }
    return proj ? deretBantu(proj, dasar) : null;
  };
  const tutup2 = !BANTU2_BUKA[kar.proj];
  const labelBaris = row => (row.jenis === 'data' ? row.lab : labelJumlah);

  const satuBlok = (no, tahun, ambil) => {
    const judul = 'Tabel Bantu Analisa Proyeksi ' + no;
    const bar = el('div', 'alat-bar');
    bar.appendChild(tombolRumus(ind.id + '|' + kar.id + '|bantu' + no));
    bar.appendChild(tombolAlat('⧉ Copy', 'Salin ' + judul + ' ke clipboard', () => {
      const isi = baris.map(row => {
        const d = deret(row), v = d ? ambil(d) : [];
        return { label: labelBaris(row), vals: tahun.map((_, i) => v[i]).concat([rataDeret(v)]) };
      });
      salinTeks(teksTabelBantu([kar.label].concat(tahun.map(String), ['Rata Tambahan / Tahun']), isi),
        judul, baris.length + ' baris × ' + (tahun.length + 1) + ' kolom');
    }, 'is-copy'));
    if (no === 1) {
      const t2 = tombolAlat(tutup2 ? '+ Tabel Bantu 2' : '− Tabel Bantu 2',
        tutup2 ? 'Tampilkan Tabel Bantu Analisa Proyeksi 2' : 'Sembunyikan Tabel Bantu Analisa Proyeksi 2',
        () => { BANTU2_BUKA[kar.proj] = tutup2; render(); }, 'is-bantu2');
      t2.setAttribute('aria-expanded', tutup2 ? 'false' : 'true');
      bar.appendChild(t2);
    }
    return {
      kelas: 'blk-bantu', kepala: kepalaBlok(judul, null, bar),
      kolom: tahun.map(y => ({ grup: 'Tahun Proyeksi', label: String(y) }))
        .concat([{ label: 'Rata Tambahan / Tahun', kelas: 'k-rt' }]),
      sel: row => {
        if (row.jenis !== 'data' && row.jenis !== 'jumlah') return [];
        const d = deret(row), v = d ? ambil(d) : [];
        return tahun.map((_, i) => tdAngka(v[i], false, 'c-bantu')).concat([tdAngka(rataDeret(v), false, 'k-rt')]);
      }
    };
  };

  const blok = [satuBlok(1, py, d => d.tb1)];
  if (!tutup2 && py.length > 1) blok.push(satuBlok(2, py.slice(1), d => d.tb2));
  return blok;
}

/* — Rentang tren historis PDRB (R17 Tren Linier = TREND Excel, sheet Input PDRB) — */

/** Tabel nilai PDRB historis & tahun yang bisa ditarik trennya (sebelum tahun proyeksi). */
function sumberTren() {
  const H = C[kodeNilaiPdrb()];
  if (!H) return null;
  const tahun = H.years.filter(y => y < P.pA && H.rows.some(r => !RTK.isSkip(r.label) && RTK.isNum(r.vals[H.years.indexOf(y)])));
  return tahun.length >= 2 ? { H, tahun } : null;
}

/** Setelan umum: rentang bawaan (tahun awal PDRB s.d. tahun dasar) dan apakah tren dipakai untuk semua sektor. */
function setelanTren() {
  const s = sumberTren();
  if (!P.trenUmum && s) {
    const sampai = s.tahun.filter(y => y <= P.thDasar).pop() || s.tahun[s.tahun.length - 1];
    const dari = s.tahun.find(y => y >= P.hA && y < sampai) || s.tahun[0];
    P.trenUmum = { dari, sampai, aktif: false };
  }
  P.trenSektor = P.trenSektor || {};
  return P.trenUmum;
}

/** Rentang yang berlaku untuk satu sektor: miliknya sendiri, setelan umum (bila aktif), atau null = laju berkas. */
function rentangBerlaku(lab) {
  const u = setelanTren();
  return (P.trenSektor || {})[lab] || (u && u.aktif ? { dari: u.dari, sampai: u.sampai } : null);
}

/** Rentang per sektor yang tertulis di berkas (sheet Adj-PDRB-RentangTren-4.A.1), bila ada. */
function rentangBerkas(lab) {
  const nm = Object.keys(LEMBAR_ASLI || {}).find(n => /^Adj-PDRB-RentangTren/i.test(n));
  const g = nm ? LEMBAR_ASLI[nm] : null;
  if (!g) return null;
  const r = g.slice(2).find(b => b && b[0] != null && RTK.norm(String(b[0])) === RTK.norm(lab));
  const a = r ? +r[1] : NaN, z = r ? +r[2] : NaN;
  return isFinite(a) && isFinite(z) && a >= 1900 && z > a ? { dari: a, sampai: z } : null;
}

/** Tren satu sektor untuk rentang tertentu: { tren, laju } atau null bila titiknya kurang dari dua. */
function hitungTren(lab, rentang) {
  const s = sumberTren();
  if (!s || !rentang) return null;
  const r = RTK.cari(s.H, lab);
  if (!r) return null;
  const iD = s.H.years.indexOf(P.thDasar);
  const t = RTK.lajuTren(s.H.years, r.vals, rentang.dari, rentang.sampai, tahunProyeksi(), iD >= 0 ? r.vals[iD] : null);
  return t && t.laju.every(RTK.isNum) ? t : null;
}

/** Pasang laju PDRB sektor-sektor ini menurut rentang yang berlaku (tanpa rentang → laju berkas), lalu hitung ulang. */
function terapkanTren(labs) {
  labs.forEach(lab => {
    const rg = rentangBerlaku(lab);
    const t = rg ? hitungTren(lab, rg) : null;
    if (t) P.gpdrb[lab] = t.laju.slice();
    else if (LAJU_AWAL && LAJU_AWAL.gpdrb[lab]) P.gpdrb[lab] = LAJU_AWAL.gpdrb[lab].slice();
  });
  hitungUlang();
}

/** Asal laju PDRB satu sektor saat ini: 'tren' (sesuai rentang), 'berkas', atau 'manual'. */
function asalLajuPdrb(lab) {
  const sama = (a, b) => !!a && !!b && a.length === b.length && a.every((v, i) => RTK.isNum(v) && RTK.isNum(b[i]) && Math.abs(v - b[i]) < 1e-9);
  const g = P.gpdrb[lab];
  const rg = rentangBerlaku(lab), t = rg ? hitungTren(lab, rg) : null;
  if (t && sama(g, t.laju)) return 'tren';
  if (LAJU_AWAL && sama(g, LAJU_AWAL.gpdrb[lab])) return 'berkas';
  return 'manual';
}

/** Nama sektor bernomor; label berkas yang sudah diawali nomor dipakai apa adanya. */
const namaSektor = (lab, no) => (/^\s*\d+[.)]/.test(lab) ? lab : no + '. ' + lab);

const fmtRp = v => (RTK.isNum(v) ? v.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '–');

/** Baris info di atas tabel PDRB (Tahun Awal PDRB · Tahun Dasar TREND · …). */
function seksiTrenPdrb(ind, kar) {
  const s = sumberTren();
  if (!s || !LAJU_AWAL) return null;
  const u = setelanTren();
  const labs = labelIsian(ind, kar);
  const w = el('div', 'tren');
  w.id = 'trenPdrb';
  const info = el('div', 'tren-info');
  info.innerHTML = '<span class="tren-info-ic" aria-hidden="true">' + SVG_IKON.info + '</span> <b>Tahun Awal PDRB:</b> ' + s.tahun[0] +
    ' <span class="tren-sep">|</span> <b>Tahun Dasar TREND:</b> ' + u.dari +
    ' <span class="tren-sep">|</span> <b>Sektor:</b> ' + labs.length +
    ' <span class="tren-sep">|</span> <b>Historis:</b> ' + P.hA + '–' + P.hZ +
    ' <span class="tren-sep">|</span> <b>Proyeksi:</b> ' + P.pA + '–' + P.pZ;
  w.appendChild(info);
  w.appendChild(el('p', 'geser-hint',
    '↔ Tabel PDRB bisa digeser ke samping dengan touchpad, Shift + roda mouse, atau scrollbar di bawah tabel. ' +
    'Paling kanan: Rentang Tren Historis — pilih rentang tahun untuk menarik garis tren laju PDRB.'));
  return w;
}

/**
 * Blok terakhir tabel PDRB: Rentang Tren Historis. Kepala blok memuat setelan umum;
 * tiap baris sektor memuat rentang yang berlaku, asal laju, dan tombol Atur rentang.
 */
function blokTrenPdrb(ind, kar) {
  const s = sumberTren();
  if (!s || !LAJU_AWAL) return null;
  const u = setelanTren();
  const labs = labelIsian(ind, kar);

  const alat = el('div', 'alat-bar tren-umum');
  alat.appendChild(tombolRumus(ind.id + '|' + kar.id + '|tren'));
  const pilihTahun = (id, nilai, ubah) => {
    const sel = el('select', 'inp tren-sel');
    sel.id = id;
    s.tahun.forEach(y => { const o = el('option', '', String(y)); o.value = String(y); if (y === nilai) o.selected = true; sel.appendChild(o); });
    sel.value = String(nilai);
    sel.onchange = () => ubah(+sel.value);
    return sel;
  };
  const ubahUmum = (dari, sampai) => {
    if (sampai - dari < 1) {
      notify('warn', 'Rentang terlalu pendek', 'Garis tren butuh paling sedikit <b>2 tahun</b> historis.');
      render();
      return;
    }
    u.dari = dari; u.sampai = sampai;
    if (u.aktif) terapkanTren(labs.filter(l => !P.trenSektor[l]));
    render();
  };
  alat.appendChild(el('span', 'tren-l', 'Umum'));
  alat.appendChild(pilihTahun('trenDari', u.dari, v => ubahUmum(v, u.sampai)));
  alat.appendChild(el('span', 'tren-sd', 's.d.'));
  alat.appendChild(pilihTahun('trenSampai', u.sampai, v => ubahUmum(u.dari, v)));
  const bT = tombolAlat(u.aktif ? '✓ Tren semua sektor' : 'Pakai tren semua sektor',
    'Laju PDRB semua sektor (yang mengikuti setelan umum) dihitung dari tren ' + u.dari + '–' + u.sampai,
    () => {
      u.aktif = true;
      terapkanTren(labs.filter(l => !P.trenSektor[l]));
      render();
      notify('ok', 'Laju PDRB mengikuti tren', 'Rentang ' + u.dari + '–' + u.sampai + ' dipakai untuk sektor yang mengikuti setelan umum, lalu dihitung ulang.');
    }, 'btn-tren' + (u.aktif ? ' is-aktif' : ''));
  bT.id = 'btnTrenSemua';
  alat.appendChild(bT);
  const bB = tombolAlat('↺ Laju berkas', 'Kembalikan semua sektor ke laju dari berkas', () => {
    u.aktif = false; P.trenSektor = {};
    terapkanTren(labs);
    render();
    notify('ok', 'Laju PDRB kembali ke berkas', 'Semua sektor memakai laju dari berkas lagi, lalu dihitung ulang.');
  }, 'is-reset');
  bB.id = 'btnTrenBalik';
  alat.appendChild(bB);

  return {
    kelas: 'blk-tren', kepala: kepalaBlok('Rentang Tren Historis PDRB', null, alat),
    kolom: [{ label: 'Rentang tren', kelas: 'k-tren' }, { label: 'Asal laju', kelas: 'k-tren' }, { label: 'Atur', kelas: 'k-tren' }],
    sel: row => {
      if (row.jenis !== 'data') return [];
      const lab = row.lab;
      const no = labs.indexOf(lab) + 1;
      const rg = rentangBerlaku(lab), asal = asalLajuPdrb(lab);
      const sendiri = !!P.trenSektor[lab];
      const tdR = el('td', 'c-tren tren-rg', rg ? rg.dari + '–' + rg.sampai + (sendiri ? ' · sendiri' : ' · umum') : '–');
      const lencana = { tren: ['is-tren', 'Tren'], berkas: ['is-berkas', 'Berkas'], manual: ['is-manual', 'Diubah manual'] }[asal];
      const tdA = el('td', 'c-tren');
      tdA.appendChild(el('span', 'tren-asal ' + lencana[0], lencana[1]));
      const tdB = el('td', 'c-tren');
      const b = el('button', 'alat tren-atur', 'Atur rentang');
      b.type = 'button';
      b.title = 'Atur rentang tren historis ' + lab;
      b.onclick = () => bukaTren(lab, no);
      tdB.appendChild(b);
      return [tdR, tdA, tdB];
    }
  };
}

/** Buka jendela rentang tren satu sektor (posisi awal: rentang berlaku → rentang di berkas → setelan umum). */
function bukaTren(lab, no) {
  const u = setelanTren();
  const rg = rentangBerlaku(lab) || rentangBerkas(lab) || { dari: u.dari, sampai: u.sampai };
  MODAL = { jenis: 'tren', lab, no, dari: rg.dari, sampai: rg.sampai };
  fokusBerikut = 'trenGeserDari';
  render();
}

/** Jendela rentang tren: dua penggeser tahun, pratinjau PDRB proyeksi & laju akhir yang berubah seketika. */
function jendelaTren() {
  const s = sumberTren(), u = setelanTren();
  if (!s) { MODAL = null; return null; }
  const { lab } = MODAL;
  const tutup = () => { MODAL = null; render(); };
  const latar = el('div', 'modal-latar');
  latar.onclick = e => { if (e && e.target === latar) tutup(); };
  const m = el('div', 'modal modal-tren');
  m.setAttribute('role', 'dialog');
  m.setAttribute('aria-modal', 'true');
  m.setAttribute('aria-label', 'Rentang tren ' + lab);

  const kep = el('div', 'modal-h');
  kep.appendChild(el('div', 'modal-j', namaSektor(lab, MODAL.no)));
  const x = el('button', 'modal-x', '×');
  x.type = 'button'; x.setAttribute('aria-label', 'Tutup'); x.onclick = tutup;
  kep.appendChild(x);
  m.appendChild(kep);
  m.appendChild(el('p', 'modal-p', 'Rentang tahun historis yang ditarik trennya. Geser, angkanya berubah seketika.'));
  m.appendChild(el('p', 'tren-ket-excel', 'Bisa juga digeser di Excel — sheet Adj-PDRB-RentangTren-4.A.1.'));

  const besar = el('div', 'tren-besar');
  const ket = el('div', 'tren-ket');
  m.appendChild(besar);
  m.appendChild(ket);

  // Dua penggeser bertumpuk pada satu jalur
  const thn = s.tahun, min = thn[0], max = thn[thn.length - 1];
  const geser = el('div', 'tren-geser');
  const isi = el('div', 'tren-jalur-isi');
  geser.appendChild(el('div', 'tren-jalur'));
  geser.appendChild(isi);
  const buatGeser = (id, nilai, label) => {
    const g = el('input', 'tren-range');
    g.type = 'range'; g.id = id; g.min = String(min); g.max = String(max); g.step = '1'; g.value = String(nilai);
    g.setAttribute('aria-label', label);
    geser.appendChild(g);
    return g;
  };
  const gDari = buatGeser('trenGeserDari', MODAL.dari, 'Tahun awal tren');
  const gSampai = buatGeser('trenGeserSampai', MODAL.sampai, 'Tahun akhir tren');
  m.appendChild(geser);
  const skala = el('div', 'tren-skala');
  thn.forEach(y => skala.appendChild(el('span', '', String(y))));
  m.appendChild(skala);

  // Pratinjau
  const r = RTK.cari(s.H, lab);
  const py = tahunProyeksi();
  const sc = el('div', 'tscroll tren-pratinjau');
  const tb = el('table', 'tren-pt');
  const baris = (judul, kolom, kelas) => {
    const tr = el('tr', kelas || '');
    tr.appendChild(el('td', 'c-lab', judul));
    const sel = kolom.map(k => { const td = el('td', 'c-num', k); tr.appendChild(td); return td; });
    tb.appendChild(tr);
    return sel;
  };
  const kepalaTahun = ys => {
    const tr = el('tr', 'tren-pt-th');
    tr.appendChild(el('td', '', ''));
    ys.forEach(y => tr.appendChild(el('td', 'c-num', String(y))));
    tb.appendChild(tr);
  };
  kepalaTahun(thn);
  const selHist = baris('PDRB historis', thn.map(y => fmtRp(r ? r.vals[s.H.years.indexOf(y)] : null)));
  kepalaTahun(py);
  const selProj = baris('PDRB proyeksi', py.map(() => '–'));
  const selLaju = baris('Laju akhir (%)', py.map(() => '–'));
  sc.appendChild(tb);
  m.appendChild(sc);

  const perbarui = sumber => {
    let a = +gDari.value, z = +gSampai.value;
    if (z - a < 1) {                       // minimal 2 tahun: penggeser yang digeser ditahan
      if (sumber === gDari) { a = Math.max(min, z - 1); gDari.value = String(a); }
      else { z = Math.min(max, a + 1); gSampai.value = String(z); }
      a = +gDari.value; z = +gSampai.value;
    }
    MODAL.dari = a; MODAL.sampai = z;
    besar.textContent = a + ' - ' + z;
    const samaUmum = a === u.dari && z === u.sampai;
    ket.textContent = (z - a + 1) + ' tahun masuk hitungan' + (samaUmum ? ' (sama dengan setelan umum)' : ' (beda dari setelan umum ' + u.dari + '–' + u.sampai + ')');
    const lebar = max - min || 1;
    isi.style.left = ((a - min) / lebar * 100) + '%';
    isi.style.right = ((max - z) / lebar * 100) + '%';
    selHist.forEach((td, i) => { td.className = 'c-num' + (thn[i] >= a && thn[i] <= z ? ' is-masuk' : ''); });
    const t = hitungTren(lab, { dari: a, sampai: z });
    selProj.forEach((td, i) => { td.textContent = t ? fmtRp(t.tren[i]) : '–'; });
    selLaju.forEach((td, i) => { td.textContent = t ? fmtLaju(t.laju[i], 3) : '–'; });
  };
  gDari.oninput = () => perbarui(gDari);
  gSampai.oninput = () => perbarui(gSampai);
  perbarui(null);

  const bar = el('div', 'modal-bar tren-bar');
  const bU = el('button', 'btn btn-ghost', 'Ikut setelan umum');
  bU.type = 'button'; bU.id = 'btnTrenUmum';
  bU.title = u.aktif ? 'Pakai rentang umum ' + u.dari + '–' + u.sampai : 'Kembali ke laju dari berkas (setelan umum belum memakai tren)';
  bU.onclick = () => {
    delete P.trenSektor[lab];
    terapkanTren([lab]);
    MODAL = null;
    render();
    notify('ok', lab + ' ikut setelan umum',
      u.aktif ? 'Laju dihitung dari tren ' + u.dari + '–' + u.sampai + '.' : 'Laju kembali memakai laju dari berkas.');
  };
  const bS = el('button', 'btn btn-primary btn-ok', 'Selesai');
  bS.type = 'button'; bS.id = 'btnTrenSelesai';
  bS.onclick = () => {
    const rg = { dari: MODAL.dari, sampai: MODAL.sampai };
    if (!hitungTren(lab, rg)) { notify('warn', 'Tren tidak bisa dihitung', 'Data PDRB historis pada rentang ini kurang dari 2 tahun.'); return; }
    if (u.aktif && rg.dari === u.dari && rg.sampai === u.sampai) delete P.trenSektor[lab];
    else P.trenSektor[lab] = rg;
    terapkanTren([lab]);
    MODAL = null;
    render();
    notify('ok', 'Laju PDRB ' + lab + ' mengikuti tren', 'Rentang ' + rg.dari + '–' + rg.sampai + ', lalu dihitung ulang.');
  };
  bar.appendChild(bU);
  bar.appendChild(bS);
  m.appendChild(bar);
  latar.appendChild(m);
  return latar;
}

/** Spesifikasi tabel tiga blok untuk pasangan historis (o.kodeH) → hasil (o.kodeJ). */
function spekLembar(o) {
  const { ind, kar } = o;
  const H = C[o.kodeH] || null, J = C[o.kodeJ] || null;
  const py = tahunProyeksi(), hy = H ? H.years : [];
  const persen = o.persen || !!(J && J.persen) || !!(H && H.persen);
  const jumH = jumlahHistoris(ind, o.kodeH);
  const barJ = RTK.barisJumlah(J);
  const labelJumlah = (barJ && barJ.label) || 'Jumlah';
  const tg = C['_TARGET'] && C['_TARGET'][o.kodeJ];
  const labs = labelGabung(H, J);
  const n = P.hZ - P.hA;
  const ia = H ? H.years.indexOf(P.hA) : -1, iz = H ? H.years.indexOf(P.hZ) : -1;
  const ujung = vals => (vals && ia >= 0 && iz >= 0) ? [vals[ia], vals[iz]] : [null, null];

  const baris = labs.map(lab => ({ lab, jenis: 'data' }));
  if (jumH || barJ) baris.push({ jenis: 'jumlah', kelas: 'is-jml' });
  if (tg) {
    baris.push({ jenis: 'target', kelas: 'is-target' });
    baris.push({ jenis: 'selisih', kelas: 'is-selisih' });
  }
  const blok = [];

  /* Blok A — Input Data (historis) */
  if (H) {
    blok.push({
      kelas: 'blk-a',
      kepala: kepalaBlok('Input Data ' + o.judul, o.kodeH, o.alatA || null),
      kolom: hy.map(y => ({ grup: 'Tahun Historis', label: String(y) }))
        .concat([{ label: 'Rata Tambahan / Tahun', kelas: 'k-rt' }]),
      sel: row => {
        let vals = null;
        if (row.jenis === 'data') { const r = RTK.cari(H, row.lab); vals = r ? r.vals : null; }
        else if (row.jenis === 'jumlah') vals = jumH;
        else return [];
        const [va, vz] = ujung(vals);
        return hy.map((_, i) => tdAngka(vals ? vals[i] : null, persen))
          .concat([tdAngka(RTK.rataTambahan(va, vz, n), persen, 'k-rt')]);
      }
    });
  }

  /* Blok B — isian laju / elastisitas / laju PDRB */
  if (o.isian) {
    const bucket = bucketLaju(ind, kar);
    const labIsi = labelIsian(ind, kar);
    const eh = C['_ELAS_HIST'];
    const kolomR = kar.elas ? 'Elastisitas Historis (E)' : 'Laju Pertumbuhan (r)';
    const nilaiR = row => {
      if (kar.elas) {
        if (row.jenis !== 'data' || !eh) return null;
        const r = eh.rows.find(x => RTK.norm(x.label) === RTK.norm(row.lab));
        return r ? r.E : null;
      }
      const vals = row.jenis === 'data' ? ((RTK.cari(H, row.lab) || {}).vals || null) : jumH;
      const [va, vz] = ujung(vals);
      return RTK.lajuCAGR(va, vz, n);
    };
    const des = 4;
    blok.push({
      kelas: 'blk-b',
      kepala: kepalaBlok(kar.elas ? 'Perubahan Elastisitas (E)'
        : ind.pdrbMode ? 'Perubahan Laju Pertumbuhan PDRB' : 'Perubahan Laju Pertumbuhan', null,
        alatIsian(ind, kar, o.kunciR, o.sebutan), '✎ bisa diubah'),
      kolom: [{ label: kolomR, kelas: 'k-r' }]
        .concat(py.map(y => ({ grup: o.sebutan, label: String(y), kelas: 'k-isian' })))
        .concat([{ label: 'Catatan', kelas: 'k-cat' }]),
      sel: row => {
        if (row.jenis === 'data') {
          const td0 = el('td', 'c-num c-r', fmtLaju(nilaiR(row), 4));
          td0.title = fmtFull(nilaiR(row));
          const iLab = labIsi.findIndex(l => RTK.norm(l) === RTK.norm(row.lab));
          if (iLab < 0) return [td0];
          const lab = labIsi[iLab], labBawah = labIsi[iLab + 1];
          return [td0]
            .concat(py.map((y, i) => selIsian(bucket, lab, i, py.length, idSel(o.kodeJ, lab, y),
              labBawah ? idSel(o.kodeJ, labBawah, y) : null, des)))
            .concat([selCatatan(o.kodeJ, lab)]);
        }
        if (row.jenis === 'jumlah') {
          const td0 = el('td', 'c-num c-r', fmtLaju(nilaiR(row), 4));
          return [td0].concat(py.map(() => el('td', 'c-isian-jml'))).concat([el('td', 'c-catatan')]);
        }
        return [];
      }
    });
  }

  /* Blok C — Proyeksi */
  if (J) {
    const alat = o.isian ? null : alatRumus(o.kunciR);
    // Kolom label kedua hanya dilepas bila tidak ada baris Target/Selisih (labelnya ada di kolom ini).
    const labelC = !(o.tanpaLabelC && !tg);
    blok.push({
      kelas: 'blk-c',
      kepala: kepalaBlok('Proyeksi ' + o.judul, o.kodeJ, alat),
      kolom: (labelC ? [{ label: J.rowLabel || (H && H.rowLabel) || kar.label, kelas: 'k-lab2' }] : [])
        .concat(py.map(y => ({ grup: 'Tahun Proyeksi', label: String(y) }))),
      sel: row => {
        let lab = '', vals = null, kelasLab = 'c-lab c-lab2';
        if (row.jenis === 'data') { const r = RTK.cari(J, row.lab); vals = r ? r.vals : null; }
        else if (row.jenis === 'jumlah') { lab = labelJumlah; vals = barJ ? barJ.vals : null; }
        else if (row.jenis === 'target') { lab = 'Target'; vals = tg.target; kelasLab += ' is-tg'; }
        else if (row.jenis === 'selisih') { lab = 'Selisih (Hasil − Target)'; vals = tg.selisih; kelasLab += ' is-sl'; }
        const tdL = row.jenis === 'data' ? tdLabel(row.lab) : el('td', kelasLab, lab);
        if (row.jenis === 'data') tdL.className += ' c-lab2';
        return (labelC ? [tdL] : []).concat(py.map(y => {
          const i = J.years.indexOf(y);
          const v = vals && i >= 0 ? vals[i] : null;
          const td = tdAngka(v, persen);
          if (row.jenis === 'selisih') td.className += Math.abs(v || 0) < 1e-6 ? ' is-pas' : ' is-beda';
          return td;
        }));
      }
    });
  }

  return {
    kunci: o.kunci,
    pojok: (H && H.rowLabel) || (J && J.rowLabel) || kar.label,
    baris, blok,
    labelSel: row => tdLabelLembar(row, labelJumlah)
  };
}

/* — Lembar Elastisitas (di dalam KK) — */

function lembarElastisitas(ind, kar) {
  const w = el('div', 'lembar');
  w.appendChild(petunjukIsian('Perkiraan Elastisitas'));
  const eh = C['_ELAS_HIST'];
  const py = tahunProyeksi();
  const labIsi = labelIsian(ind, kar);
  const labs = labIsi.length ? labIsi : (eh ? eh.rows.map(r => r.label) : []);
  const asal = catatanAsalIsian('elas', labs);     // tugas 1 review mentor: asal nilai awal
  if (asal) w.appendChild(asal);
  const baris = labs.map(lab => ({ lab, jenis: 'data' }));
  const cariEh = lab => eh ? eh.rows.find(r => RTK.norm(r.label) === RTK.norm(lab)) : null;
  const sebutan = 'Perkiraan Elastisitas';
  w.appendChild(tabelLembar({
    kunci: ind.id + '-' + kar.id,
    pojok: 'Lapangan Usaha',
    baris,
    labelSel: row => tdLabelLembar(row, ''),
    blok: [
      {
        kelas: 'blk-a',
        kepala: kepalaBlok('Elastisitas Historis', '2.F.1 · ' + kodeNilaiPdrb()),
        kolom: [
          { grup: 'Laju ' + P.hA + '–' + P.hZ + ' (%)', label: 'Penduduk Bekerja' },
          { grup: 'Laju ' + P.hA + '–' + P.hZ + ' (%)', label: 'PDRB' },
          { label: 'Elastisitas (E)', kelas: 'k-r' }
        ],
        sel: row => {
          const r = cariEh(row.lab);
          const e = el('td', 'c-num c-r', r ? fmtLaju(r.E, 4) : '–');
          if (r) e.title = fmtFull(r.E);
          if (r && RTK.isNum(r.E) && r.E < 0) e.className += ' is-neg';
          return [el('td', 'c-num', r ? fmtLaju(r.Rl) : '–'), el('td', 'c-num', r ? fmtLaju(r.Ry) : '–'), e];
        }
      },
      {
        kelas: 'blk-b',
        kepala: kepalaBlok('Perubahan Elastisitas (E)', null, alatIsian(ind, kar, ind.id + '|' + kar.id + '|elas', sebutan),
          '✎ bisa diubah'),
        kolom: py.map(y => ({ grup: sebutan, label: String(y), kelas: 'k-isian' }))
          .concat([{ label: 'Catatan', kelas: 'k-cat' }]),
        sel: row => {
          const i = labs.indexOf(row.lab), bawah = labs[i + 1];
          return py.map((y, c) => selIsian(P.elas, row.lab, c, py.length, idSel('elas', row.lab, y),
            bawah ? idSel('elas', bawah, y) : null, 4))
            .concat([selCatatan('elas', row.lab)]);
        }
      },
      {
        kelas: 'blk-c',
        kepala: kepalaBlok('Laju Kesempatan Kerja (E × g)', null),
        kolom: py.map(y => ({ grup: 'Tahun Proyeksi (%)', label: String(y) })),
        sel: row => py.map((_, c) => {
          const E = (P.elas[row.lab] || [])[c], g = (P.gpdrb[row.lab] || [])[c];
          const v = (RTK.isNum(E) && RTK.isNum(g)) ? E * g : null;
          return el('td', 'c-num', fmtLaju(v));
        })
      }
    ]
  }));
  w.appendChild(el('p', 'lembar-cat',
    'Elastisitas boleh negatif — sektor yang menyusut memang ada. Elastisitas isian dikalikan laju PDRB ' +
    'untuk menggerakkan Kesempatan Kerja Lapangan Usaha. Auto Adj memutar elastisitas sampai Selisih KK ' +
    'terhadap Target = 0.'));
  return w;
}

/* — Hasil Proyeksi: seluruh tabel, disusun seperti sheet 'Hasil Proyeksi' — */

/** Pasangan historis → hasil untuk satu kelompok Hasil Proyeksi. */
function pasanganHasil(kar) {
  const ind = INDIKATOR.find(i => i.id === kar.ind);
  if (!ind) return [];
  return ind.kar.filter(k => !k.elasMode && !k.lajuPdrb && k.tampil !== 'proj').map(k => ({
    label: k.labelHasil || k.label,
    hist: kar.pakaiT ? k.histT : (k.hist === '2.A.1' ? kodeNilaiPdrb() : k.hist),
    proj: kar.pakaiT ? k.projT : k.proj
  })).filter(p => p.hist || p.proj);
}

/**
 * Kode tabel PDRB historis bernilai rupiah: KUNCI = 2.A.1, Template = 2.A.2. Aturannya sama
 * dengan pisahPdrb() di engine (angka terbesar = nilai). Hanya memilih tabel yang ditampilkan.
 */
function kodeNilaiPdrb() {
  // Aturan yang sama dengan engine — judul sheet dulu, besar angka cadangan.
  const p = RTK.pisahPdrb(C);
  if (p.nilai) return p.nilai === C['2.A.1'] ? '2.A.1' : '2.A.2';
  return p.laju && p.laju === C['2.A.1'] ? '2.A.2' : '2.A.1';
}

/**
 * Laju pertumbuhan PDRB historis untuk subbab "Laju Pertumbuhan PDRB".
 * Sama dengan aturan laporan Word: pakai tabel laju dari berkas bila ada (angka < 100), bila tidak
 * dihitung dari nilai PDRB: (nilai t ÷ nilai t−1 − 1) × 100. Tidak menulis ke C / P.
 * @returns {{kode:string, dariBerkas:boolean, years:number[], baris:(lab:string)=>Array, jumlah:Array}|null}
 */
function lajuPdrbHistoris() {
  const kN = kodeNilaiPdrb(), kL = kN === '2.A.1' ? '2.A.2' : '2.A.1';
  const nilai = C[kN], lain = C[kL];
  const skala = t => { let m = 0; (t ? t.rows : []).forEach(r => (r.vals || []).forEach(v => { if (RTK.isNum(v)) m = Math.max(m, Math.abs(v)); })); return m; };
  const labTotal = r => r.isJumlah || /^(laju pertumbuhan( ekonomi| pdrb)?|laju pdrb|pdrb|jumlah|total)$/i.test(String(r.label || '').trim());
  const adaNilai = !!(nilai && nilai.years && nilai.years.length >= 2);
  const yoy = (a, b) => (RTK.isNum(a) && RTK.isNum(b) && a) ? (b / a - 1) * 100 : null;
  const deret = vals => nilai.years.slice(1).map((_, i) => yoy(vals[i], vals[i + 1]));
  const inti = adaNilai ? nilai.rows.filter(r => !RTK.isSkip(r.label) && !r.isJumlah) : [];
  const j = adaNilai ? RTK.barisJumlah(nilai) : null;
  const totNilai = !adaNilai ? null
    : j ? j.vals : nilai.years.map((_, c) => inti.reduce((a, r) => a + (RTK.isNum(r.vals[c]) ? r.vals[c] : 0), 0));
  if (adaAngkaTabel(lain) && skala(lain) < 100) {
    const tot = lain.rows.find(labTotal);
    // Baris total laju tidak ada di tabel laju berkas → laju total dari total nilai PDRB, diselaraskan per tahun.
    const jumlah = tot ? tot.vals : totNilai ? lain.years.map(y => {
      const i = nilai.years.indexOf(y); return i > 0 ? yoy(totNilai[i - 1], totNilai[i]) : null; }) : null;
    return { kode: kL, dariBerkas: true, years: lain.years,
      baris: lab => { const r = RTK.cari(lain, lab); return r && !labTotal(r) ? r.vals : null; }, jumlah };
  }
  if (!adaNilai) return null;
  return { kode: kN, dariBerkas: false, years: nilai.years.slice(1),
    baris: lab => { const r = RTK.cari(nilai, lab); return r ? deret(r.vals) : null; },
    jumlah: deret(totNilai) };
}

/** Subbab PDRB · Laju Pertumbuhan PDRB: laju historis + laju proyeksi 4.A.1, tanpa isian. */
function lembarLajuPdrb(ind, kar) {
  const w = el('div', 'lembar');
  const H = lajuPdrbHistoris(), J = C[kar.proj] || null;
  const indN = ind.kar.find(k => !k.lajuPdrb);
  const labs = labelIsian(ind, indN);
  const barJ = RTK.barisJumlah(J);
  const baris = labs.map(lab => ({ lab, jenis: 'data' }));
  if ((H && H.jumlah) || barJ) baris.push({ jenis: 'jumlah', kelas: 'is-jml' });
  const blok = [];
  if (H) {
    blok.push({
      kelas: 'blk-a',
      kepala: kepalaBlok('Laju Pertumbuhan PDRB Historis (%)', H.kode),
      kolom: H.years.map(y => ({ grup: 'Tahun Historis', label: String(y) })),
      sel: row => {
        const vals = row.jenis === 'data' ? H.baris(row.lab) : row.jenis === 'jumlah' ? H.jumlah : null;
        return H.years.map((_, i) => tdAngka(vals ? vals[i] : null, true));
      }
    });
  }
  if (J) {
    blok.push({
      kelas: 'blk-c', kepala: kepalaBlok('Laju Pertumbuhan PDRB Proyeksi (%)', kar.proj),
      kolom: J.years.map(y => ({ grup: 'Tahun Proyeksi', label: String(y) })),
      sel: row => {
        if (row.jenis !== 'data' && row.jenis !== 'jumlah') return [];
        const r = row.jenis === 'jumlah' ? barJ : RTK.cari(J, row.lab);
        return J.years.map((_, i) => tdAngka(r ? r.vals[i] : null, true));
      }
    });
  }
  if (!blok.length) { w.appendChild(el('p', 'hint', 'Belum ada data PDRB untuk ditampilkan.')); return w; }
  const p = el('div', 'hint');
  p.innerHTML = '<span class="hint-ic">ⓘ</span><span>Laju pertumbuhan PDRB hanya untuk dilihat. Untuk mengubah laju proyeksi, buka subbab <b>Nilai PDRB</b>.' +
    (H && !H.dariBerkas ? ' Laju historis dihitung dari nilai PDRB tahun sebelumnya.' : '') + '</span>';
  w.appendChild(p);
  w.appendChild(tabelLembar({
    kunci: ind.id + '-' + kar.id, pojok: (J && J.rowLabel) || 'LAPANGAN USAHA', baris, blok,
    labelSel: row => tdLabelLembar(row, (barJ && barJ.label) || 'Jumlah')
  }));
  return w;
}

/**
 * Satu kelompok Hasil Proyeksi (dipilih lewat dropdown tombol Hasil Proyeksi ▾ di bar indikator),
 * disusun seperti sheet Hasil Proyeksi resmi.
 */
function lembarHasilKelompok(ind, k) {
  const w = el('div', 'lembar');
  w.appendChild(el('p', 'lembar-cat',
    'Seluruh angka di halaman ini adalah hasil hitung mesin, disusun seperti sheet Hasil Proyeksi pada ' +
    'berkas resmi: data historis, hasil proyeksi, dan strukturnya (%) untuk indikator bersatuan orang ' +
    'atau rupiah. Kelompok lain dipilih lewat ' +
    (TAMPILAN === 'lembar' ? 'tab di bagian bawah layar.' : 'tombol ' + ind.label + ' ▾ di bar indikator.')));
  const bag = el('section', 'hasil-grup g-' + k.id);
  bag.id = 'hasil-' + k.id;
  const sumber = INDIKATOR.find(i => i.id === k.ind);
  const h = el('h3', 'hasil-grup-j', k.label + (sumber && k.label !== sumber.judul
    ? ' — ' + (k.pakaiT ? 'Tingkat Penganggur Terbuka' : sumber.judul) : ''));
  bag.appendChild(h);
  bag.appendChild(lembarHasil(k));
  w.appendChild(bag);
  return w;
}

function lembarHasil(kar) {
  const w = el('div', 'lembar');
  const persen = !!kar.persen;
  const struktur = !persen && !kar.tanpaStruktur;
  pasanganHasil(kar).forEach((p, idx) => {
    const H = C[p.hist] || null, J = C[p.proj] || null;
    const judul = el('div', 'lembar-sela');
    judul.appendChild(el('span', null, kar.label + ' · ' + p.label));
    if (p.hist) judul.appendChild(el('span', 'blk-kode', p.hist));
    if (p.proj) judul.appendChild(el('span', 'blk-kode', p.proj));
    w.appendChild(judul);
    if (!H && !J) { w.appendChild(el('div', 'kosong', 'Tabel belum tersedia pada berkas sumber.')); return; }
    const indSumber = INDIKATOR.find(i => i.id === kar.ind);
    const jumH = jumlahHistoris(persen ? { persen: true } : indSumber, p.hist);
    const barJ = RTK.barisJumlah(J);
    const labelJumlah = (barJ && barJ.label) || 'Jumlah';
    const baris = labelGabung(H, J).map(lab => ({ lab, jenis: 'data' }));
    if (jumH || barJ) baris.push({ jenis: 'jumlah', kelas: 'is-jml' });
    const py = J ? J.years : [];
    const hy = H ? H.years : [];
    const nilai = (tbl, row, jumlahVals) => row.jenis === 'jumlah' ? jumlahVals
      : ((RTK.cari(tbl, row.lab) || {}).vals || null);
    const pct = (vals, tot, i) => (vals && tot) ? RTK.strukturPersen(vals[i], tot[i]) : null;
    const blok = [];
    if (H) {
      blok.push({
        kelas: 'blk-a', kepala: kepalaBlok('Data Historis', p.hist),
        kolom: hy.map(y => ({ grup: 'Tahun Historis', label: String(y) })),
        sel: row => { const v = nilai(H, row, jumH); return hy.map((_, i) => tdAngka(v ? v[i] : null, persen)); }
      });
      if (struktur && jumH) blok.push({
        kelas: 'blk-a2', kepala: kepalaBlok('Struktur Historis (%)', null, idx === 0 ? alatRumus('hasil|' + kar.id + '|struktur') : null),
        kolom: hy.map(y => ({ grup: 'Tahun Historis', label: String(y) })),
        sel: row => { const v = nilai(H, row, jumH); return hy.map((_, i) => tdAngka(pct(v, jumH, i), true)); }
      });
    }
    if (J) {
      blok.push({
        kelas: 'blk-c', kepala: kepalaBlok('Hasil Proyeksi', p.proj),
        kolom: py.map(y => ({ grup: 'Tahun Proyeksi', label: String(y) })),
        sel: row => { const v = nilai(J, row, barJ ? barJ.vals : null); return py.map((_, i) => tdAngka(v ? v[i] : null, persen)); }
      });
      if (struktur && barJ) blok.push({
        kelas: 'blk-c2', kepala: kepalaBlok('Struktur Proyeksi (%)', null),
        kolom: py.map(y => ({ grup: 'Tahun Proyeksi', label: String(y) })),
        sel: row => { const v = nilai(J, row, barJ.vals); return py.map((_, i) => tdAngka(pct(v, barJ.vals, i), true)); }
      });
    }
    w.appendChild(tabelLembar({
      kunci: 'hasil-' + kar.id + '-' + idx,
      pojok: (H && H.rowLabel) || (J && J.rowLabel) || p.label,
      baris, blok,
      labelSel: row => tdLabelLembar(row, labelJumlah)
    }));
  });
  return w;
}

/* — Data Dukung & Tambahan KK: hanya ditampilkan dari berkas — */

function lembarDukung(kar) {
  const w = el('div', 'lembar');
  w.appendChild(el('p', 'lembar-cat',
    'Data dukung ditampilkan apa adanya dari berkas sumber — tidak diproyeksikan dan tidak masuk ' +
    'rantai perhitungan indikator lain.'));
  const baris = el('div', 'lembar-scroll lembar-kartu');
  baris.dataset.kunci = 'dukung-' + kar.id;
  [['Data Historis', kar.hist], ['Target / Proyeksi', kar.proj]].forEach(([jd, kode]) => {
    if (!kode) return;
    const k = el('div', 'kartu-tabel');
    k.appendChild(kepalaBlok(jd, kode));
    const tbl = C[kode] || EXCEL[kode];
    if (tbl && tbl.rows) k.appendChild(tabelHTML(tbl, {}));
    else if (ODD[kode]) k.appendChild(gridHTML(ODD[kode].grid));
    else k.appendChild(el('div', 'kosong', 'Tabel belum tersedia pada berkas sumber.'));
    baris.appendChild(k);
  });
  w.appendChild(baris);
  return w;
}

/* — Pelatihan & Penempatan — */

/** Label status pekerjaan untuk tampilan ("1 Brsh …" → "1. Berusaha …"); data asli tidak diubah. */
function rapikanStatus(lab) {
  return String(lab == null ? '' : lab).trim()
    .replace(/^(\d+)\.?\s+/, '$1. ')
    .replace(/\bBrsh\b\.?/gi, 'Berusaha');
}

function lembarPelatihan(kar) {
  const w = el('div', 'lembar');
  if (kar.id === 'e1' || kar.id === 'f1') return lembarTambahanKk(kar);
  const blok = PELATIHAN.filter(b => b.jenis === kar.jenis);
  if (!blok.length) {
    w.appendChild(el('div', 'kosong',
      PELATIHAN.length ? 'Tabel ' + kar.label.toLowerCase() + ' tidak ditemukan pada sheet P PENEMPATAN PELATIHAN.'
        : 'Sheet "P PENEMPATAN PELATIHAN" tidak ada pada berkas yang sedang dipakai. Unggah berkas ' +
          'KUNCI APLIKASI RTK (atau pakai data contoh) untuk menampilkan tabel ini.'));
    return w;
  }
  w.appendChild(el('p', 'lembar-cat',
    'Ditampilkan apa adanya dari sheet P PENEMPATAN PELATIHAN pada berkas — mesin tidak menghitung ' +
    'tabel ini. Sel yang kosong atau berisi galat di Excel (mis. #VALUE!) ditampilkan sebagai “–”.'));
  const kembar = {};
  blok.forEach(b => { kembar[b.judul] = (kembar[b.judul] || 0) + 1; });
  const ke = {};
  blok.forEach((b, idx) => {
    ke[b.judul] = (ke[b.judul] || 0) + 1;
    const judul = el('div', 'lembar-sela');
    judul.appendChild(el('span', null, b.judul));
    if (kembar[b.judul] > 1) judul.appendChild(el('span', 'blk-kode', 'blok ' + ke[b.judul] + ' dari ' + kembar[b.judul]));
    if (b.sub) judul.appendChild(el('span', 'lembar-sub', b.sub));
    w.appendChild(judul);
    const baris = b.baris.map(r => ({ lab: r.label, jenis: r.jumlah ? 'jumlah' : 'data', kelas: r.jumlah ? 'is-jml' : '', r }));
    const kolom = b.kolom.map(k => ({ grup: b.grupKolom, label: k.nama ? k.kode + ' · ' + k.nama : k.kode, kelas: 'k-kat' }))
      .concat([{ label: 'Jumlah', kelas: 'k-rt' }]);
    w.appendChild(tabelLembar({
      kunci: 'latih-' + kar.id + '-' + idx,
      pojok: 'Status Pekerjaan',
      baris,
      labelSel: row => el('td', 'c-lab lt-lab', row.jenis === 'data' ? rapikanStatus(row.lab) : row.lab),
      blok: [{
        kelas: 'blk-c', kepala: kepalaBlok(b.jenis === 'PELATIHAN' ? 'Perkiraan Pelatihan' : 'Perkiraan Penempatan', null),
        kolom,
        sel: row => row.r.vals.map(v => tdAngka(v, false)).concat([tdAngka(row.r.total, false, 'k-rt')])
      }]
    }));
  });
  return w;
}

/** Tambahan KK (4.E.1 / 4.F.1): tabel dari berkas + selisih KK antar tahun. */
function lembarTambahanKk(kar) {
  const w = el('div', 'lembar');
  const baris = el('div', 'lembar-scroll lembar-kartu');
  baris.dataset.kunci = 'latih-' + kar.id;
  const k1 = el('div', 'kartu-tabel');
  k1.appendChild(kepalaBlok('Tabel pada berkas', kar.proj));
  const tbl = C[kar.proj] || EXCEL[kar.proj];
  if (tbl && tbl.rows) k1.appendChild(tabelHTML(tbl, {}));
  else if (ODD[kar.proj]) k1.appendChild(gridHTML(ODD[kar.proj].grid));
  else k1.appendChild(el('div', 'kosong', 'Tabel belum tersedia pada berkas sumber.'));
  baris.appendChild(k1);

  const kk = C['4.C.1'];
  if (kk) {
    const k2 = el('div', 'kartu-tabel');
    k2.appendChild(kepalaBlok('Tambahan KK per tahun', '4.C.1'));
    const src = C['2.F.1'];
    const iB = src ? src.years.indexOf(P.thDasar) : -1;
    const view = { years: kk.years, rowLabel: 'Lapangan Usaha',
      rows: kk.rows.map(r => {
        const rh = src ? RTK.cari(src, r.label) : null;
        const base = (rh && iB >= 0) ? rh.vals[iB] : null;
        return { label: r.label, isJumlah: r.isJumlah,
          vals: r.vals.map((v, c) => { const p = c === 0 ? base : r.vals[c - 1];
            return (RTK.isNum(v) && RTK.isNum(p)) ? v - p : null; }) };
      }) };
    k2.appendChild(tabelHTML(view, {}));
    k2.appendChild(el('div', 'lembar-cat', 'Selisih 4.C.1 antar tahun; tahun pertama diukur terhadap PYB tahun dasar.'));
    baris.appendChild(k2);
  }
  w.appendChild(baris);
  return w;
}

/* — Crosstab (R18) — */

/** Baris data (tanpa Jumlah) suatu tabel. */
const barisData = tbl => (tbl && tbl.rows ? tbl.rows.filter(r => !r.isJumlah && !RTK.isSkip(r.label)) : []);

/** Judul kolom pendidikan yang ringkas; label asli tetap di keterangan. */
function singkatDidik(lab) {
  const s = String(lab == null ? '' : lab).trim();
  if (/dasar/i.test(s)) return '≤ SD';
  if (/menengah\s+pertama|^smp|smtp/i.test(s)) return 'SMP';
  if (/kejuruan|^smk/i.test(s)) return 'SMK';
  if (/menengah\s+atas|^sma|smta/i.test(s)) return 'SMA';
  if (/diploma\s*i\s*\/\s*ii|d\s*i\s*\/\s*ii|akademi/i.test(s)) return 'D-I/II/III';
  if (/universitas|s1|d\s*-?\s*iv/i.test(s)) return 'D-IV/S1–S3';
  return s;
}

/**
 * Bahan & hasil R18 untuk satu karakteristik: tambahan KK (tahun akhir − tahun awal) menurut status
 * (4.C.5 / 2.F.5) dan menurut kolom (4.C.1 / 4.C.3), lalu RTK.crosstab. Tidak mengubah C maupun P.
 */
function dataCrosstab(kar) {
  const ambil = k => C[k] || RAW[k];
  const akhir = P.pZ, pakaiDasar = XTAB.awal !== 'proj';
  const awal = pakaiDasar ? P.thDasar : P.pA;
  const tambahan = (kode, kodeHist) => {
    const tp = ambil(kode), th = ambil(kodeHist);
    if (!tp || !tp.years) return { galat: 'Tabel ' + kode + ' belum tersedia.' };
    const iZ = tp.years.indexOf(akhir);
    const sumber = pakaiDasar ? th : tp;
    const iA = sumber && sumber.years ? sumber.years.indexOf(awal) : -1;
    if (iZ < 0 || iA < 0) return { galat: 'Tahun ' + (iZ < 0 ? akhir : awal) + ' tidak ada pada tabel ' + (iZ < 0 ? kode : (pakaiDasar ? kodeHist : kode)) + '.' };
    const rows = barisData(tp).map(r => {
      const ra = pakaiDasar ? RTK.cari(th, r.label) : r;
      const a = ra ? ra.vals[iA] : null, z = r.vals[iZ];
      return { label: r.label, nilai: RTK.isNum(a) && RTK.isNum(z) ? z - a : null };
    });
    if (!rows.length) return { galat: 'Tabel ' + kode + ' tidak berisi baris data.' };
    const kosong = rows.filter(r => r.nilai === null);
    if (kosong.length) return { galat: 'Angka ' + awal + '/' + akhir + ' kosong pada tabel ' + kode + ' (' + kosong[0].label + ').' };
    return { rows };
  };
  const st = tambahan('4.C.5', '2.F.5');
  if (st.galat) return { awal, akhir, galat: st.galat };
  const ko = tambahan(kar.kolom, kar.kolomHist);
  if (ko.galat) return { awal, akhir, galat: ko.galat };
  const baris = st.rows.map(r => r.nilai), kolom = ko.rows.map(r => r.nilai);
  const opsi = {};
  if (kar.id === 'lu') {
    const iN = st.rows.findIndex(r => /bebas/i.test(r.label) && /non\s*-?\s*pertanian/i.test(r.label));
    const iP = st.rows.findIndex((r, i) => i !== iN && /bebas/i.test(r.label) && /pertanian/i.test(r.label));
    if (iP >= 0) opsi.bebasPertanian = iP;
    if (iN >= 0) opsi.bebasNonPertanian = iN;
  }
  const stabAuto = RTK.penyetabilCrosstab(baris, kolom, opsi);
  const stabManual = opsi.bebasNonPertanian !== undefined && RTK.isNum(XTAB.stab);
  opsi.penyetabil = stabManual ? XTAB.stab : stabAuto;
  const x = RTK.crosstab(baris, kolom, opsi);
  if (!x) return { awal, akhir, galat: 'Tambahan KK menurut status berjumlah 0, jadi tidak bisa dibagi.' };
  return { awal, akhir, status: st.rows, kolom: ko.rows, baris, nilaiKolom: kolom, opsi, stabAuto, stabManual, x };
}

/** Isian angka penyetabil: Enter/keluar menyimpan, kosong = otomatis. */
function isianPenyetabil(d) {
  const w = el('label', 'xt-f');
  w.appendChild(el('span', 'xt-l', 'Angka penyetabil'));
  const i = el('input', 'xt-isian');
  i.id = 'xtStab';
  i.type = 'text';
  i.inputMode = 'decimal';
  i.value = fmtLaju(d.opsi.penyetabil, 2);
  i.title = 'Ditambahkan pada tambahan KK Pekerja Bebas di Non Pertanian sebelum proporsi dihitung. ' +
    'Kosongkan untuk kembali ke angka otomatis.';
  const simpan = () => {
    const t = String(i.value).trim();
    const v = t ? angkaIsian(t) : null;
    if (t && v === null) {
      i.value = fmtLaju(d.opsi.penyetabil, 2);
      notify('warn', 'Angka penyetabil tidak terbaca', 'Isi dengan angka, mis. <code>-223</code> atau <code>-222,67</code>.');
      return;
    }
    const baru = v === null || Math.abs(v - d.stabAuto) < 1e-9 ? null : v;
    if (baru === XTAB.stab) return;
    XTAB.stab = baru;
    render();
  };
  i.onkeydown = e => {
    if (e.key === 'Enter') { e.preventDefault(); simpan(); }
    else if (e.key === 'Escape') { i.value = fmtLaju(d.opsi.penyetabil, 2); }
  };
  i.onchange = simpan;
  w.appendChild(i);
  w.appendChild(el('span', 'xt-chip' + (d.stabManual ? ' is-manual' : ''), d.stabManual ? 'diisi manual' : 'otomatis'));
  if (d.stabManual) {
    const b = el('button', 'alat xt-auto', 'Otomatis (' + fmtLaju(d.stabAuto, 2) + ')');
    b.id = 'xtStabAuto';
    b.type = 'button';
    b.onclick = () => { XTAB.stab = null; render(); };
    w.appendChild(b);
  }
  return w;
}

/** Lembar Crosstab: setelan tahun awal & penyetabil, tabel silang R18, pemeriksaan, dan tabel berkas. */
function lembarCrosstab(_ind, kar) {
  const w = el('div', 'lembar');
  const d = dataCrosstab(kar);
  const lu = kar.id === 'lu';
  const namaKolom = lu ? 'Lapangan Usaha' : 'Tingkat Pendidikan';

  const set = el('div', 'xt-set');
  const fa = el('label', 'xt-f');
  fa.appendChild(el('span', 'xt-l', 'Tahun awal'));
  const s = el('select', 'xt-pilih');
  s.id = 'xtAwal';
  [['dasar', 'Tahun dasar ' + P.thDasar], ['proj', 'Tahun proyeksi pertama ' + P.pA]].forEach(([v, t]) => {
    const o = el('option', null, t);
    o.value = v;
    if ((XTAB.awal === 'proj') === (v === 'proj')) o.selected = true;
    s.appendChild(o);
  });
  s.onchange = () => { XTAB.awal = s.value === 'proj' ? 'proj' : 'dasar'; render(); };
  fa.appendChild(s);
  set.appendChild(fa);
  const fz = el('div', 'xt-f');
  fz.appendChild(el('span', 'xt-l', 'Tahun akhir'));
  fz.appendChild(el('span', 'xt-nilai', String(P.pZ)));
  set.appendChild(fz);
  if (lu && !d.galat && d.opsi.bebasNonPertanian !== undefined) set.appendChild(isianPenyetabil(d));
  w.appendChild(set);

  w.appendChild(el('p', 'lembar-cat',
    'Tambahan kesempatan kerja ' + d.awal + '–' + d.akhir + ' menurut status pekerjaan disilangkan dengan tambahan menurut ' +
    namaKolom.toLowerCase() + ' (R18, seperti sheet CROSSTAB). Tiap sel = proporsi status × tambahan kolomnya; ' +
    'kolom pertama (' + (lu ? 'Pertanian' : '≤ SD') + ') berisi sisa agar jumlah baris pas.' +
    (lu ? ' Pekerja bebas di pertanian hanya diisikan ke kolom Pertanian, pekerja bebas non-pertanian tidak diisikan ke kolom itu; ' +
      'angka penyetabil menjaga baris Cek tetap 0.' : '')));

  if (d.galat) {
    w.appendChild(el('div', 'kosong', 'Crosstab belum bisa dihitung: ' + d.galat));
    return w;
  }

  const x = d.x;
  const judulKolom = d.kolom.map((k, j) => {
    if (lu) { const p = pecahLabel(k.label); return p.kode || String(j + 1); }
    return singkatDidik(k.label);
  });
  const jml = a => a.reduce((s, v) => s + (RTK.isNum(v) ? v : 0), 0);
  const tdCek = v => {
    const td = el('td', 'c-num xt-cek-sel ' + (Math.abs(v) < 0.5 ? 'is-cek-ok' : 'is-cek-salah'), fmtLaju(v, 2));
    td.title = Math.abs(v) < 0.5 ? 'Sesuai (selisih < 0,5)' : 'Belum sesuai — ubah angka penyetabil atau pakai Otomatis';
    return td;
  };
  const tdTanpa = () => { const td = el('td', 'c-num xt-tanpa', '–'); td.title = 'Tidak diisikan untuk status ini'; return td; };
  const baris = d.status.map((r, i) => ({ lab: r.label, jenis: 'data', i }))
    .concat([{ lab: 'Jumlah', jenis: 'jumlah', kelas: 'is-jml' },
      { lab: 'Tambahan KK menurut ' + namaKolom.toLowerCase(), jenis: 'target', kelas: 'xt-target' },
      { lab: 'Cek (Jumlah − Tambahan)', jenis: 'cek', kelas: 'xt-cek' }]);
  w.appendChild(tabelLembar({
    kunci: 'xtab-' + kar.id,
    pojok: 'Status Pekerjaan',
    baris,
    labelSel: row => el('td', 'c-lab lt-lab', row.jenis === 'data' ? rapikanStatus(row.lab) : row.lab),
    blok: [{
      kelas: 'blk-c', kepala: kepalaBlok('Hasil Crosstab ' + d.awal + '–' + d.akhir, kar.proj + ' · R18'),
      kolom: judulKolom.map(t => ({ grup: namaKolom, label: t, kelas: 'k-kat' })).concat([{ label: 'Jumlah', kelas: 'k-rt' }]),
      sel: row => {
        if (row.jenis === 'data') return x.sel[row.i].map(v => v === null ? tdTanpa() : tdAngka(v, false))
          .concat([tdAngka(x.jumlahBaris[row.i], false, 'k-rt')]);
        if (row.jenis === 'jumlah') return x.jumlahKolom.map(v => tdAngka(v, false)).concat([tdAngka(jml(x.jumlahKolom), false, 'k-rt')]);
        if (row.jenis === 'target') return d.nilaiKolom.map(v => tdAngka(v, false)).concat([tdAngka(jml(d.nilaiKolom), false, 'k-rt')]);
        return x.cek.map(tdCek).concat([tdCek(jml(x.cek))]);
      }
    }, {
      kelas: 'blk-a', kepala: kepalaBlok('Pemeriksaan per status', '4.C.5'),
      kolom: [{ grup: 'Status Pekerjaan', label: 'Tambahan KK', kelas: 'k-kat' },
        { grup: 'Status Pekerjaan', label: 'Proporsi (%)', kelas: 'k-kat' },
        { grup: 'Status Pekerjaan', label: 'Selisih', kelas: 'k-kat' }],
      sel: row => {
        if (row.jenis === 'data') {
          const t = d.baris[row.i];
          return [tdAngka(t, false), tdAngka(x.proporsi[row.i] * 100, true), tdCek(x.jumlahBaris[row.i] - t)];
        }
        if (row.jenis === 'jumlah') return [tdAngka(jml(d.baris), false), tdAngka(jml(x.proporsi) * 100, true),
          tdCek(jml(x.jumlahBaris) - jml(d.baris))];
        return [];
      }
    }]
  }));

  const ket = el('div', 'xt-ket');
  ket.appendChild(el('div', 'xt-ket-j', 'Keterangan ' + namaKolom.toLowerCase()));
  const daf = el('ol', 'xt-ket-d');
  d.kolom.forEach((k, j) => {
    const li = el('li');
    li.appendChild(el('b', null, judulKolom[j]));
    // Nama dibungkus span supaya baris kedua rata dengan baris pertama (bukan turun ke bawah kode).
    // Label "… Jaminan Sosial W" (terpotong di berkas Excel) ditampilkan utuh "… Jaminan Sosial Wajib"; data tidak diubah.
    const nama = String(lu ? pecahLabel(k.label).nama : k.label).replace(/Jaminan Sosial W\s*$/i, 'Jaminan Sosial Wajib');
    li.appendChild(el('span', null, nama));
    daf.appendChild(li);
  });
  ket.appendChild(daf);
  w.appendChild(ket);

  const tbl = EXCEL[kar.proj];
  const odd = ODD[kar.proj];
  if ((tbl && tbl.rows) || odd) {
    const b = el('div', 'lembar-scroll lembar-kartu');
    b.dataset.kunci = 'xtab-berkas-' + kar.id;
    const k = el('div', 'kartu-tabel');
    k.appendChild(kepalaBlok('Tabel pada berkas (pembanding)', kar.proj));
    k.appendChild(tbl && tbl.rows ? tabelHTML(tbl, {}) : gridHTML(odd.grid));
    b.appendChild(k);
    w.appendChild(b);
  }
  return w;
}

/* — Tabel sederhana (Data Dukung & Tambahan KK) — */

function tabelHTML(tbl, opsi) {
  opsi = opsi || {};
  const sc = el('div', 'tscroll');
  const t = el('table');
  const th = el('thead'), tr = el('tr');
  tr.appendChild(el('th', 'c-lab', opsi.rowLabel || tbl.rowLabel || ''));
  tbl.years.forEach(y => tr.appendChild(el('th', 'c-num', String(y))));
  th.appendChild(tr); t.appendChild(th);
  const tb = el('tbody');
  tbl.rows.forEach(r => {
    const row = el('tr', r.isJumlah ? 'is-jml' : '');
    row.appendChild(tdLabel(r.label));
    r.vals.forEach(v => row.appendChild(tdAngka(v, opsi.persen)));
    tb.appendChild(row);
  });
  t.appendChild(tb); sc.appendChild(t);
  return sc;
}

function gridHTML(grid) {
  const sc = el('div', 'tscroll');
  const t = el('table');
  const tb = el('tbody');
  grid.forEach((r, ri) => {
    const row = el('tr');
    r.forEach(v => {
      const c = el(ri < 2 ? 'th' : 'td', typeof v === 'number' ? 'c-num' : 'c-lab',
        typeof v === 'number' ? fmt(v) : (v == null ? '' : String(v)));
      row.appendChild(c);
    });
    tb.appendChild(row);
  });
  t.appendChild(tb); sc.appendChild(t);
  return sc;
}

/* ── Sheet 'P PENEMPATAN PELATIHAN' ───────────────────────────────── */
/**
 * Tabel Pelatihan (34) & Penempatan (33) dari sheet 'P PENEMPATAN PELATIHAN' — hanya ditampilkan.
 * Tabel dikenali dari judul "Tabel NN" lalu header STATUS … JUMLAH; nama kategori dari "Keterangan".
 */
function bacaSheetPelatihan(wb) {
  const nama = wb && wb.SheetNames ? wb.SheetNames : [];
  const ambil = nm => (nm && wb.Sheets[nm])
    ? XLSX.utils.sheet_to_json(wb.Sheets[nm], { header: 1, defval: null, raw: true }) : null;
  const namaP = nama.find(n => /^p\s*penempatan\s*pelatihan$/i.test(String(n).trim()));
  if (!namaP) return [];
  const namaKet = nama.find(n => /^penempatan\s*pelatihan$/i.test(String(n).trim()));
  const legenda = namaKet ? legendaPelatihan(ambil(namaKet) || []) : [];
  return blokPelatihan(ambil(namaP) || [], legenda);
}

/** Posisi judul "Tabel NN" pada grid. */
function judulTabelGrid(g) {
  const out = [];
  g.forEach((r, i) => {
    const sel = (r || []).find(v => typeof v === 'string' && /^tabel\s+\d+/i.test(v.trim()));
    if (sel) out.push({ i, teks: sel.trim().replace(/\s+/g, ' '), nomor: /^tabel\s+(\d+)/i.exec(sel.trim())[1] });
  });
  return out;
}

/** Keterangan kategori ("Keterangan :" lalu pasangan nomor → nama) per nomor tabel. */
function legendaPelatihan(g) {
  const judul = judulTabelGrid(g);
  const out = [];
  g.forEach((r, i) => (r || []).forEach((v, c) => {
    if (typeof v !== 'string' || !/^keterangan/i.test(v.trim())) return;
    const ju = judul.filter(j => j.i <= i).pop();
    if (!ju) return;
    const peta = {};
    let n = 0;
    for (let k = i + 1; k < g.length; k++) {
      const rr = g[k] || [];
      const no = rr[c], nm = rr[c + 1];
      if (no === null || no === undefined || String(no).trim() === '') break;
      if (typeof nm !== 'string' || !nm.trim()) break;
      peta[String(no).trim()] = nm.trim();
      n++;
    }
    if (n) out.push({ nomor: ju.nomor, peta, n });
  }));
  return out;
}

function blokPelatihan(g, legenda) {
  const judul = judulTabelGrid(g);
  return judul.map((ju, idx) => {
    const akhir = idx + 1 < judul.length ? judul[idx + 1].i : g.length;
    let sub = '', jenis = '', iHdr = -1, cStat = -1;
    for (let i = ju.i + 1; i < akhir && iHdr < 0; i++) {
      (g[i] || []).forEach((v, c) => {
        if (typeof v !== 'string') return;
        const t = v.trim();
        if (!sub && /^di\s+/i.test(t)) sub = t;
        if (!jenis && /^(pelatihan|penempatan)$/i.test(t)) jenis = t.toUpperCase();
        if (iHdr < 0 && /^status$/i.test(t)) { iHdr = i; cStat = c; }
      });
    }
    if (iHdr < 0) return null;
    const hdr = g[iHdr] || [];
    let cJml = -1;
    for (let c = cStat + 1; c < hdr.length; c++) {
      if (typeof hdr[c] === 'string' && /^jumlah$/i.test(hdr[c].trim())) { cJml = c; break; }
    }
    if (cJml < 0) return null;
    const kolom = [];
    for (let c = cStat + 1; c < cJml; c++) {
      if (hdr[c] !== null && hdr[c] !== undefined && String(hdr[c]).trim() !== '') {
        kolom.push({ c, kode: String(hdr[c]).trim(), nama: null });
      }
    }
    const baris = [];
    for (let i = iHdr + 1; i < akhir; i++) {
      const r = g[i] || [];
      const lab = r[cStat];
      if (lab === null || lab === undefined || String(lab).trim() === '') continue;
      const t = String(lab).trim().replace(/\s+/g, ' ');
      const jml = /^jumlah$/i.test(t);
      baris.push({
        label: t, jumlah: jml,
        vals: kolom.map(k => (typeof r[k.c] === 'number' ? r[k.c] : null)),
        total: typeof r[cJml] === 'number' ? r[cJml] : null
      });
      if (jml) break;
    }
    const leg = legenda.find(L => L.nomor === ju.nomor && L.n === kolom.length &&
      kolom.every(k => L.peta[k.kode] !== undefined));
    if (leg) kolom.forEach(k => { k.nama = leg.peta[k.kode]; });
    const jenisAkhir = jenis || (/pelatihan/i.test(ju.teks) ? 'PELATIHAN' : 'PENEMPATAN');
    const grupKolom = leg ? (jenisAkhir === 'PELATIHAN' ? 'Tingkat Pendidikan' : 'Lapangan Usaha') : 'Kategori';
    return {
      judul: ju.teks, sub, jenis: jenisAkhir, grupKolom,
      kolom: kolom.map(k => ({ kode: k.kode, nama: k.nama })),
      baris
    };
  }).filter(b => b && b.baris.length);
}

/* ── Goal seek ────────────────────────────────────────────────────── */
function goalSeek(_ind, kar) {
  const tg = C['_TARGET'] && C['_TARGET'][kar.proj];
  if (!tg) return;
  const src = C[kar.hist];
  const iB = src ? src.years.indexOf(P.thDasar) : -1;
  if (iB < 0) {
    notify('bad', 'Auto Adj tidak dijalankan',
      'Tahun dasar ' + P.thDasar + ' tidak ada di tabel <code>' + kar.hist + '</code>, jadi target tidak bisa dikejar.');
    return;
  }
  const tercapai = [], takTercapai = [];
  const py = []; for (let y = P.pA; y <= P.pZ; y++) py.push(y);
  const bucket = kar.elas ? P.elas : (P.laju[kar.proj] = P.laju[kar.proj] || {});

  // TPAK dikejar sebagai TPAK agregat = ΣAK ÷ ΣPUK × 100 (bukan jumlah persen tiap baris),
  // sama dengan baris "TPAK" di tabel hasil.
  const iTpak = RTK.TPAK_KAR.findIndex(([k]) => k === kar.proj);
  const pukProj = iTpak >= 0 ? C[RTK.PUK_KAR[iTpak][0]] : null;
  const pukJml = pukProj ? RTK.barisJumlah(pukProj) : null;

  // Geser seluruh baris dengan nilai yang sama sampai Jumlah (TPAK: TPAK agregat) = Target.
  py.forEach((y, i) => {
    const target = tg.target[i];
    if (!RTK.isNum(target)) return;
    let lo = -50, hi = 50;
    // KK: yang digeser elastisitas E; rentangnya dipersempit supaya 1 + E·g ÷ 100 tidak negatif.
    if (kar.elas) {
      src.rows.filter(r => !RTK.isSkip(r.label)).forEach(r => {
        const g = (P.gpdrb[r.label] || [])[i] || 0;
        if (!g) return;
        const batas = -100 / g - ((bucket[r.label] || [])[i] || 0);
        if (g > 0) lo = Math.max(lo, batas); else hi = Math.min(hi, batas);
      });
      if (!(lo < hi)) { takTercapai.push(y); return; }
    }
    const totalDengan = geser => {
      if (pukProj) {
        // Urutan engine: TPAK sementara (R01, 0–100) → AK (R15) → TPAK agregat.
        let ak = 0;
        pukProj.rows.filter(r => !r.isJumlah).forEach(rp => {
          const rt = RTK.cari(src, rp.label);
          if (!rt) return;
          const l = (bucket[rt.label] || [])[i] || 0;
          let t = RTK.proyeksiGeometrik(rt.vals[iB], l + geser, y, P.thDasar);
          if (!RTK.isNum(t)) return;
          t = Math.min(100, Math.max(0, t));
          const a = RTK.akDariPukTpak(rp.vals[i], t);
          if (RTK.isNum(a)) ak += a;
        });
        const v = RTK.tpakBalik(ak, pukJml ? pukJml.vals[i] : null);
        return RTK.isNum(v) ? v : 0;
      }
      let s = 0;
      src.rows.filter(r => !RTK.isSkip(r.label)).forEach(r => {
        const base = r.vals[iB];
        const l = (bucket[r.label] || [])[i] || 0;
        let v;
        if (kar.elas) {
          const g = (P.gpdrb[r.label] || [])[i] || 0;
          v = RTK.kkLapanganUsaha(base, l + geser, g, y, P.thDasar);
        } else {
          v = RTK.proyeksiGeometrik(base, l + geser, y, P.thDasar);
        }
        s += RTK.isNum(v) ? Math.max(0, v) : 0;
      });
      return s;
    };
    if (totalDengan(lo) > target || totalDengan(hi) < target) { takTercapai.push(y); return; }
    for (let it = 0; it < 80; it++) {
      const mid = (lo + hi) / 2;
      if (totalDengan(mid) < target) lo = mid; else hi = mid;
    }
    const geser = (lo + hi) / 2;
    src.rows.filter(r => !RTK.isSkip(r.label)).forEach(r => {
      bucket[r.label] = bucket[r.label] || new Array(py.length).fill(0);
      bucket[r.label][i] = bucket[r.label][i] + geser;
    });
    tercapai.push(y);
  });
  hitungUlang();
  render();
  const sebutan = kar.elas ? 'Elastisitas' : 'Laju';
  if (takTercapai.length) {
    notify(tercapai.length ? 'warn' : 'bad',
      tercapai.length ? 'Auto Adj: sebagian target tidak tercapai' : 'Auto Adj: target tidak tercapai',
      'Target tahun <b>' + takTercapai.join(', ') + '</b> berada di luar jangkauan ' + sebutan.toLowerCase() +
      ' yang masuk akal' + (kar.elas ? ' (mis. laju PDRB sektornya 0, sehingga elastisitas tidak menggerakkan KK)' : '') +
      ', jadi ' + sebutan.toLowerCase() + ' tahun itu tidak diubah.' +
      (tercapai.length ? '<br>Tahun ' + tercapai.join(', ') + ': Selisih terhadap Target = 0.' : ''));
  } else if (tercapai.length) {
    notify('ok', 'Auto Adj selesai',
      sebutan + ' ' + kar.label + ' diputar sampai Selisih terhadap Target = 0 (' + tercapai.join(', ') + '), lalu dihitung ulang.');
  }
}

/* ── Audit kelengkapan tabel sumber ───────────────────────────────────
 * Cek konsistensi engine melewati karakteristik tanpa baris, sehingga sheet yang hilang
 * lolos diam-diam. Audit ini menandainya di lapisan tampilan; engine tidak disentuh.
 */
/**
 * Karakteristik yang tabel historisnya menjadi masukan proyeksi (turunan, PDRB, dan
 * indikator tampilan tidak diaudit).
 */
function karMasukan(ind) {
  if (ind.dukungMode || ind.pdrbMode || ind.pelatihanMode || ind.hasilMode || ind.crosstabMode || ind.turunan) return [];
  return ind.kar.filter(k => k.hist && !k.elasMode);
}

function auditKelengkapan() {
  const keluar = [];
  INDIKATOR.forEach(ind => {
    karMasukan(ind).forEach(k => {
      const t = RAW[k.hist];
      const baris = (t && t.rows) ? t.rows.filter(r => !RTK.isSkip(r.label)) : [];
      const adaAngka = baris.some(r =>
        (r.vals || []).some(v => RTK.isNum(v) && v !== 0));
      if (baris.length && adaAngka) return;
      keluar.push({
        ind: ind.label, kar: k.label, id: k.id, hist: k.hist, proj: k.proj || '—',
        nBaris: baris.length,
        status: baris.length ? 'kosong' : 'hilang'
      });
    });
  });
  return keluar;
}

/**
 * Daerah yang dihitung adalah kabupaten/kota (bukan provinsi), menurut nama daerahnya
 * ("Kabupaten …", "Kab. …", "Kota …"). Nama kosong / tak dikenal → false.
 */
function daerahKabKota() {
  return /^\s*(kabupaten|kab\.?|kota)\s/i.test(String(P.daerah || ''));
}

/**
 * Audit kelengkapan untuk DILAPORKAN ke pengguna:
 * bila daerahnya kabupaten/kota, tabel menurut Kabupaten/Kota (2.C.4, 2.D.4, 2.F.8, …) tidak relevan,
 * jadi tidak disebut sebagai kekurangan. Untuk provinsi tetap disebut. Cek konsistensi tetap memakai
 * auditKelengkapan() lengkap; rumus tidak berubah.
 */
function auditKelengkapanLapor(audit) {
  const a = audit || auditKelengkapan();
  return daerahKabKota() ? a.filter(x => x.id !== 'kab') : a;
}

/** Ringkasan satu kalimat untuk toast & tab Uji; '' bila semuanya lengkap. */
function ringkasKelengkapan(audit) {
  const nH = audit.filter(a => a.status === 'hilang').length;
  const nK = audit.filter(a => a.status === 'kosong').length;
  if (!nH && !nK) return '';
  const bagian = [];
  if (nH) bagian.push(`${nH} tabel tidak ada di berkas`);
  if (nK) bagian.push(`${nK} tabel ada tapi kosong`);
  return bagian.join(' · ');
}

/* ── Panel: Uji ───────────────────────────────────────────────────── */
function panelUji() {
  const w = el('div', 'panel');
  w.appendChild(el('h2', null, 'Uji konsistensi & kecocokan Excel'));
  w.appendChild(el('p', 'lede', 'Dua lapis pemeriksaan berjalan atas hasil hitung yang sedang tampil. Lapis pertama adalah identitas ' +
    'yang harus benar apa pun datanya. Lapis kedua mengadu tiap tabel dengan angka Excel dari berkas ' +
    'sumber.'));

  const cek = RTK.cekKonsistensi(C);
  const lulus = cek.filter(c => c.lulus).length;

  const sum = el('div', 'usum');
  const mkStat = (n, tot, lab, ok) => {
    const d = el('div', 'ucell');
    const v = el('div', 'unum' + (ok ? '' : ' is-bad'));
    v.appendChild(document.createTextNode(String(n)));
    const s = el('span', 'uslash', '/' + tot); v.appendChild(s);
    d.appendChild(v); d.appendChild(el('div', 'ulabel', lab));
    return d;
  };
  sum.appendChild(mkStat(lulus, cek.length, 'Cek konsistensi lulus', lulus === cek.length));

  const banding = RTK.bandingExcel(C, EXCEL, P.pA, P.pZ);
  const cocok = banding.filter(b => b.cocok).length;
  sum.appendChild(mkStat(cocok, banding.length, 'Tabel cocok dengan Excel', cocok === banding.length));
  const selMaks = banding.reduce((m, b) => Math.max(m, b.worst), 0);
  const d3 = el('div', 'ucell');
  d3.appendChild(el('div', 'unum2', selMaks < 1e-6 ? '< 10⁻⁶' : selMaks.toExponential(1).replace('.', ',')));
  d3.appendChild(el('div', 'ulabel', 'Selisih terbesar terhadap Excel'));
  sum.appendChild(d3);

  const audit = auditKelengkapanLapor();
  // Daerah kab/kota: tabel menurut Kabupaten/Kota tidak ikut dihitung (tidak relevan).
  const nKar = INDIKATOR.reduce((n, i) => n + karMasukan(i).filter(k => !(daerahKabKota() && k.id === 'kab')).length, 0);
  sum.appendChild(mkStat(nKar - audit.length, nKar, 'Tabel sumber berisi data', !audit.length));
  w.appendChild(sum);

  w.appendChild(el('h3', null, 'Cek konsistensi wajib'));
  const sc1 = el('div', 'tscroll');
  const t1 = el('table');
  const th1 = el('thead'), tr1 = el('tr');
  ['#', 'Identitas', 'Toleransi', 'Selisih maks', 'Hasil'].forEach((h, i) =>
    tr1.appendChild(el('th', i === 1 ? 'c-lab' : 'c-num', h)));
  th1.appendChild(tr1); t1.appendChild(th1);
  const tb1 = el('tbody');
  cek.forEach(c => {
    const r = el('tr');
    r.appendChild(el('td', 'c-num', String(c.no)));
    const lab = el('td', 'c-lab');
    lab.appendChild(el('div', null, c.nama));
    if (c.cat) lab.appendChild(el('div', 'c-sub', c.cat));
    r.appendChild(lab);
    r.appendChild(el('td', 'c-num c-mono', c.tol >= 1 ? String(c.tol) : c.tol.toExponential(0)));
    r.appendChild(el('td', 'c-num c-mono', c.w === 0 ? '0' : c.w.toExponential(1).replace('.', ',')));
    const v = el('td', 'c-num');
    const dilewati = c.lulus && /dilewati/.test(c.cat || '');
    v.appendChild(el('span', 'pil ' + (!c.lulus ? 'pil-bad' : dilewati ? 'pil-warn' : 'pil-ok'),
      !c.lulus ? 'gagal' : dilewati ? 'lulus sebagian' : 'lulus'));
    r.appendChild(v);
    tb1.appendChild(r);
  });
  t1.appendChild(tb1); sc1.appendChild(t1); w.appendChild(sc1);
  w.appendChild(el('p', 'tcap', 'Cek 11 — Sakernas Agustus konsisten, tidak dicampur Februari — tidak dapat diuji dari isi berkas dan ' +
    'harus dipastikan saat menyusun data.'));

  w.appendChild(el('h3', null, 'Kelengkapan tabel sumber'));
  if (!audit.length) {
    const ok = el('div', 'note');
    ok.appendChild(el('p', null,
      `Seluruh ${nKar} tabel historis yang dipakai proyeksi berisi angka. Tidak ada karakteristik ` +
      'yang dilewati diam-diam oleh cek konsistensi.'));
    w.appendChild(ok);
  } else {
    const nt = el('div', 'note is-warn');
    nt.appendChild(el('p', null,
      `${ringkasKelengkapan(audit)}. Cek konsistensi melewati karakteristik yang tidak punya baris ` +
      'sama sekali, jadi tabel yang hilang bisa lolos tanpa terlihat. Daftar di bawah menutup celah itu.'));
    w.appendChild(nt);
    const sc0 = el('div', 'tscroll');
    const t0 = el('table');
    const th0 = el('thead'), tr0 = el('tr');
    ['Indikator', 'Karakteristik', 'Tabel historis', 'Tabel hasil', 'Keadaan'].forEach((h, i) =>
      tr0.appendChild(el('th', i < 2 ? 'c-lab' : 'c-num', h)));
    th0.appendChild(tr0); t0.appendChild(th0);
    const tb0 = el('tbody');
    audit.forEach(a => {
      const r = el('tr');
      r.appendChild(el('td', 'c-lab', a.ind));
      r.appendChild(el('td', 'c-lab', a.kar));
      r.appendChild(el('td', 'c-num c-mono', a.hist));
      r.appendChild(el('td', 'c-num c-mono', a.proj));
      const v = el('td', 'c-num');
      v.appendChild(el('span', 'pil pil-warn',
        a.status === 'hilang' ? 'tabel tidak ada' : `kosong · ${a.nBaris} baris`));
      r.appendChild(v);
      tb0.appendChild(r);
    });
    t0.appendChild(tb0); sc0.appendChild(t0); w.appendChild(sc0);
    w.appendChild(el('p', 'tcap',
      '"Tabel tidak ada" berarti sheet-nya tidak ditemukan di berkas — cek konsistensi melewatinya, ' +
      'sehingga statusnya bisa terbaca lulus. "Kosong" berarti barisnya ada tapi seluruh angkanya nihil ' +
      '— ini yang membuat cek konsistensi gagal. Daftar ini memberi tahu, bukan memvonis: pada berkas ' +
      'satu kota, rincian Kabupaten/Kota memang tidak ada dan itu wajar. Yang penting ketiadaannya ' +
      'terlihat, bukan lewat tanpa disadari.'));
  }

  w.appendChild(el('h3', null, 'Kecocokan dengan angka Excel'));
  const sc2 = el('div', 'tscroll');
  const t2 = el('table');
  const th2 = el('thead'), tr2 = el('tr');
  ['Kode', 'Sel diuji', 'Selisih maks', 'Hasil'].forEach((h, i) =>
    tr2.appendChild(el('th', i === 0 ? 'c-lab' : 'c-num', h)));
  th2.appendChild(tr2); t2.appendChild(th2);
  const tb2 = el('tbody');
  banding.forEach(b => {
    const r = el('tr');
    r.appendChild(el('td', 'c-lab c-mono', b.kode));
    r.appendChild(el('td', 'c-num', String(b.n)));
    r.appendChild(el('td', 'c-num c-mono', b.worst === 0 ? '0' : b.worst.toExponential(1).replace('.', ',')));
    const v = el('td', 'c-num');
    v.appendChild(el('span', 'pil ' + (b.cocok ? 'pil-ok' : 'pil-warn'), b.cocok ? 'cocok' : 'beda'));
    r.appendChild(v);
    tb2.appendChild(r);
  });
  t2.appendChild(tb2); sc2.appendChild(t2); w.appendChild(sc2);
  w.appendChild(el('p', 'tcap', 'Tabel yang ditandai “beda” berarti hasil hitung menyimpang dari angka pada berkas sumber. Wajar bila ' +
    'kolom isian sudah diubah tangan atau goal seek sudah dijalankan — yang diadu adalah hitungan saat ' +
    'ini dengan angka Excel apa adanya.'));

  const dariContoh = !!(BERKAS && BERKAS.sumber === 'contoh' && BERKAS.diterapkan);
  const tb = (dariContoh && window.RTK_KALTARA && window.RTK_KALTARA.takBanding) || {};
  const takAda = Object.keys(tb).filter(k => !/dipadankan menurut urutan/.test(String(tb[k][0])));
  if (takAda.length) {
    const n = el('div', 'note');
    n.innerHTML = '<b>Tidak dapat dibandingkan.</b> ' +
      takAda.map(k => '<code>' + k + '</code>').join(' ') +
      ' — daftar barisnya berbeda antara berkas historis dan workbook rujukan, jadi tidak ada pasangan baris untuk diadu. ' +
      'Pada data Kaltara ini terjadi pada tabel jabatan: berkas historis memakai sembilan golongan KBJI, sedangkan workbook memakai tujuh golongan lama. ' +
      'Hitungannya tetap berjalan; yang tidak tersedia hanya pembandingnya.';
    w.appendChild(n);
  }

  const catatan = dariContoh && window.RTK_KALTARA && window.RTK_KALTARA.catatanUji;
  if (catatan) {
    const n2 = el('div', 'note');
    n2.innerHTML = catatan;
    w.appendChild(n2);
  }

  return w;
}

/**
 * Langkah 4 — Unduh Hasil: halaman sendiri berisi dua unduhan:
 * Excel (Template RTK Makro lengkap, sama dengan tombol "Unduh Data" lama) dan Word (laporan berformat
 * buku RTKD, unduh-word.js). Tidak menghitung apa pun — hanya mengemas angka yang sudah ada.
 */
const SVG_UNDUH = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" ' +
  'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg>';
function panelUnduhHasil() {
  const w = el('div', 'panel panel-unggah');
  const kartuUtama = el('section', 'ug-kartu unduh-utama');
  const pad = el('div', 'ug-pad');
  // Judul dikelompokkan seperti Langkah 1–2 supaya jaraknya sama (bukan berjarak 24px per baris).
  const kepala = el('div', 'ug-kepala');
  kepala.appendChild(el('p', 'ug-label ug-alis', 'Langkah 4 dari 4'));
  kepala.appendChild(el('h2', 'ug-h2', 'Unduh Hasil'));
  kepala.appendChild(el('p', 'ug-lede', 'Hasil perhitungan sudah siap. Pilih bentuk unduhan yang Anda perlukan.'));
  pad.appendChild(kepala);
  const r = el('div', 'unduh-ringkas');
  const item = (lab, isi) => { const s = el('span'); s.appendChild(document.createTextNode(lab + ' ')); s.appendChild(el('b', null, isi)); r.appendChild(s); };
  if (P.daerah) item('Daerah:', P.daerah);
  item('Data:', P.hA + '–' + P.hZ);
  item('Proyeksi:', P.pA + '–' + P.pZ);
  item('Tahun dasar:', String(P.thDasar));
  // Status dengan kata yang jelas, rinciannya di catatan tepat di bawah.
  const st = STATUS_HASIL;
  if (st) item('Status:', st.jenis === 'ok' ? 'Terverifikasi' : st.jenis === 'warn' ? 'Data belum lengkap' : 'Perlu diperiksa');
  pad.appendChild(r);
  const catStatus = catatanStatusUnduh(st);
  if (catStatus) pad.appendChild(catStatus);
  if (BERKAS && !BERKAS.diterapkan) {
    const n = el('div', 'note is-warn');
    n.appendChild(el('p', null, 'Ada berkas atau parameter baru yang belum dihitung. Tekan Hitung di Langkah 2 — ' +
      'Konfigurasi Awal dulu supaya unduhan memakai angka terbaru.'));
    pad.appendChild(n);
  }

  const grid = el('div', 'unduh-grid');
  const kartu = (jenis, ikon, judul, format, poin, teksTombol, id, aksi) => {
    const k = el('section', 'unduh-kartu is-' + jenis);
    const h = el('div', 'unduh-kartu-h');
    // Ikon yang sudah ada — Excel = icons8-excel-24.png (sama dengan kartu berkas), Word = Font Awesome fa-file-word.
    const ik = el('span', 'unduh-ikon is-' + jenis);
    ik.setAttribute('aria-hidden', 'true');
    ik.innerHTML = ikon;
    h.appendChild(ik);
    const t = el('div');
    t.appendChild(el('div', 'unduh-j', judul));
    t.appendChild(el('div', 'unduh-format', format));
    h.appendChild(t);
    k.appendChild(h);
    const ul = el('ul');
    poin.forEach(p => ul.appendChild(el('li', null, p)));
    k.appendChild(ul);
    // Ikon unduh SVG + jarak (glyph ⤓ sebelumnya menempel ke tulisan).
    const b = el('button', 'ug-btn ug-btn-primer');
    b.innerHTML = SVG_UNDUH + '<span>' + esc(teksTombol) + '</span>';
    b.type = 'button'; b.id = id;
    b.onclick = aksi;
    k.appendChild(b);
    grid.appendChild(k);
  };
  kartu('xlsx', '<img src="icons8-excel-24.png" alt="" width="26" height="26">', 'Unduh Excel', 'Data & hasil perhitungan', [
    'Berisi seluruh data dan hasil perhitungan.',
    'Bisa dibuka lagi di mesin ini untuk melanjutkan pekerjaan.'
  ], 'Unduh Excel', 'btnUnduhExcel', () => unduhDataTemplate());
  kartu('docx', '<i class="fa-solid fa-file-word"></i>', 'Unduh Word', 'Laporan Rencana Tenaga Kerja Makro', [
    'Dokumen laporan yang sudah berisi tabel hasil perhitungan.',
    'Tinggal lengkapi bagian yang bertanda "...".'
  ], 'Unduh Word', 'btnUnduhWord', () => {
    if (typeof unduhLaporanWord === 'function') unduhLaporanWord();   // didefinisikan di unduh-word.js
    else notify('bad', 'Laporan Word belum termuat', 'Berkas <code>unduh-word.js</code> tidak termuat. Muat ulang halaman.');
  });
  pad.appendChild(grid);
  kartuUtama.appendChild(pad);
  w.appendChild(kartuUtama);
  return w;
}

/**
 * Catatan status di halaman Unduh Hasil: sebut tabel yang kurang / cek yang gagal,
 * tegaskan hasil tetap bisa diunduh, dan beri jalan ke Lembar Kerja untuk memeriksanya. null bila semua beres.
 */
function catatanStatusUnduh(st) {
  if (!st || st.jenis === 'ok') return null;
  const kurang = st.kurang || [], gagal = st.gagal || [];
  const n = el('div', 'unduh-status is-' + st.jenis);
  n.setAttribute('role', 'note');
  const ik = el('span', 'unduh-status-ik', 'i');
  ik.setAttribute('aria-hidden', 'true');
  n.appendChild(ik);
  const isi = el('div', 'unduh-status-isi');
  const nH = kurang.filter(a => a.status === 'hilang').length, nK = kurang.length - nH;
  const sebut = kurang.slice(0, 4).map(a => esc(a.ind + ' · ' + a.kar) + ' <span class="unduh-status-kode">' + esc(a.hist) + '</span>');
  const lebih = kurang.length > 4 ? ' dan ' + (kurang.length - 4) + ' lainnya' : '';
  const p = el('p');
  let html = '';
  if (gagal.length) html += '<b>' + gagal.length + ' pemeriksaan konsistensi tidak lulus</b> (' + gagal.map(esc).join(', ') + '). ';
  if (kurang.length) {
    html += '<b>' + [nH ? nH + ' tabel tidak ada di berkas' : '', nK ? nK + ' tabel masih kosong' : ''].filter(Boolean).join(' dan ') +
      '</b>: ' + sebut.join(', ') + lebih + '. ';
  }
  html += gagal.length
    ? 'Periksa angkanya di Lembar Kerja sebelum laporan dipakai. Hasil tetap bisa diunduh.'
    : 'Tabel lain tetap dihitung dan hasilnya tetap bisa diunduh.';
  p.innerHTML = html;
  isi.appendChild(p);
  // Tautan ke tabel pertama yang kurang di Lembar Kerja.
  const a0 = kurang[0];
  const ind = a0 ? INDIKATOR.find(i => i.label === a0.ind) : null;
  const kar = ind ? ind.kar.find(k => k.label === a0.kar && k.hist === a0.hist) || ind.kar.find(k => k.hist === a0.hist) : null;
  const b = el('button', 'unduh-status-b', 'Lihat di Lembar Kerja →');
  b.type = 'button'; b.id = 'btnStatusLembar';
  b.onclick = () => {
    if (ind && kar) { indAktif = ind.id; karAktif = kar.id; }
    keHalaman('hasil');
  };
  isi.appendChild(b);
  n.appendChild(isi);
  return n;
}


/* ── Panduan interaktif (driver.js) ───────────────────────────────── */
/**
 * Panduan (driver.js): babak unggah · berkas · hasil, masing-masing otomatis SEKALI per browser.
 * Hanya menyorot & menjelaskan; dilewati bila driver.js tidak termuat.
 */
const TUR_KUNCI = 'rtk-makro-tur-';
const TUR_DILIHAT = {};    // cadangan bila penyimpanan browser tidak bisa dipakai
let TUR = null;
let TUR_BABAK = null;
let turTunda = 0;

const pustakaTur = () => (window.driver && window.driver.js && window.driver.js.driver) || null;

/** Babak tur untuk keadaan halaman sekarang (mengikuti pilihan halaman di render). */
function babakTur() {
  if (MODAL && MODAL.jenis === 'tempel') return 'tempel';
  if (TAMPILAN === 'lembar') return SIAP ? 'lembar' : 'lembarAwal';
  if (halaman === 'unduh' && SIAP) return 'unduh';
  if (halaman === 'hasil' && SIAP) return indAktif === 'hasil' ? 'hasilProyeksi' : 'hasil';
  return BERKAS ? 'berkas' : 'unggah';
}

function turSudah(babak) {
  if (TUR_DILIHAT[babak]) return true;
  try { return !!(window.localStorage && window.localStorage.getItem(TUR_KUNCI + babak)); }
  catch (e) { return false; }
}
function tandaiTur(babak) {
  TUR_DILIHAT[babak] = true;
  try { if (window.localStorage) window.localStorage.setItem(TUR_KUNCI + babak, '1'); } catch (e) { /* cukup di memori */ }
}

const langkahTur = (element, title, description, side) =>
  ({ element, popover: { title, description, side, align: 'start' } });

/** Isi tiap babak. Langkah yang elemennya tidak ada di halaman dilewati. */
const LANGKAH_TUR = {
  unggah: () => [
    langkahTur('.brand', 'Selamat datang di Mesin Hitung RTK Makro',
      'Panduan singkat ini menunjukkan cara memakai mesin. Keterangan di bawah judul ' +
      'menunjukkan keadaan data — sekarang masih <b>menunggu berkas Excel</b>.', 'bottom'),
    langkahTur('.steps', 'Empat langkah kerja',
      'Mesin selalu bekerja dengan urutan ini: <b>Unggah Data</b> → <b>Konfigurasi Awal</b> (parameter & Hitung) → ' +
      '<b>Lembar Kerja</b> → <b>Unduh Hasil</b>. Bar ini selalu ada di atas (termasuk di Lembar Kerja) jadi Anda tahu ' +
      'sedang di langkah mana. Bar ini hanya penanda: langkah yang sudah selesai berwarna hijau (✓), ' +
      'langkah yang sedang dikerjakan berwarna biru.', 'bottom'),
    // Daftar isi panduan juga mengarah ke kartu Cara penggunaan & panduan BPS.
    langkahTur('#kartuCara', 'Cara penggunaan',
      'Lima langkah memakai mesin, berurutan: <b>ambil data dari BPS</b> → unduh & isi template Excel → ' +
      'unggah berkasnya → periksa pengaturan lalu <b>Hitung</b> → lihat hasil dan unduh Excel/Word.', 'left'),
    langkahTur('#btnPanduanBps', 'Panduan ambil data dari BPS',
      'Belum punya data? Tombol ini membuka panduan <b>8 langkah bergambar</b>: pilih BPS kabupaten/kota Anda, ' +
      'buka Tabel Dinamis, pilih tabel, tahun (minimal 4 tahun) & wilayah, unduh Excel, lalu salin angkanya ' +
      'ke <b>4 sheet WAJIB</b> template.', 'left'),
    langkahTur('#kotakUnggah', 'Unggah Data',
      'Pilih berkas Template RTK Makro (<b>.xlsx</b>) dari komputer Anda. Mesin langsung memeriksa ' +
      'isinya; belum ada rumus yang dijalankan pada tahap ini.', 'bottom'),
    langkahTur('#btnTemplate', 'Unduh template Excel',
      'Template RTK Makro yang masih kosong: Daftar Isi, Setting, Target, tabel 2.x-5.x, dan sheet Adj. ' +
      'Klik, lalu <b>pilih provinsi</b> dan <b>kabupaten/kota</b> Anda sehingga nama wilayah langsung tertulis di sheet ' +
      'Setting. Isi tahun di sheet Setting dan angkanya, lalu masukkan berkasnya di kotak di atas. ' +
      'Minimal isi 4 sheet bertanda <b>WAJIB</b> (PUK, TPAK, Penduduk yang Bekerja, PDRB) pada tahun awal dan ' +
      'akhir historis; sheet lain boleh kosong.', 'top'),
    langkahTur('#btnContoh', 'Belum punya berkas?',
      'Klik <b>Coba dengan data contoh</b> untuk mencoba perhitungan mesin dengan data yang sudah kami ' +
        'sediakan, pilih <b>Ya</b> pada konfirmasi yang muncul.', 'top'),
    langkahTur('#btnPanduan', 'Panduan & daftar isinya',
      'Ikon ⓘ di navbar ini membuka <b>daftar isi panduan</b> halaman yang sedang dibuka: putar dari awal, ' +
      'atau pilih langsung bagian yang belum dipahami. Di sebelahnya: pilihan mode buta warna dan mode gelap.', 'bottom'),
    langkahTur('#themeToggle', 'Mode gelap & terang',
      'Tukar tampilan sesuai kenyamanan mata Anda. Pilihan ini diingat oleh browser.', 'bottom')
  ],
  berkas: () => [
    langkahTur('#kartuBerkas', 'Berkas sudah divalidasi',
      'Kartu ini menunjukkan nama dan ukuran berkas serta statusnya (<b>Valid</b>, menunggu/sudah dihitung). ' +
      'Kotak <b>Isi berkas</b> merangkum nama daerah, tahun proyeksi, dan ada-tidaknya laju pertumbuhan & ' +
      'Target di berkas. Salah berkas? Tekan <b>Ganti berkas</b>.', 'bottom'),
    langkahTur('#kartuParam', 'Konfigurasi Awal',
      'Tahun historis, tahun proyeksi, dan tahun dasar terisi otomatis dari sheet <b>Setting</b> berkas dan umumnya ' +
      'tidak perlu diubah. Bila perlu, klik <b>Ubah parameter</b>: isian yang salah langsung ditandai ' +
      'merah, dan garis waktu menunjukkan rentang historis, proyeksi, serta tahun dasar.', 'top'),
    langkahTur('#btnGanti', 'Salah berkas?',
      '<b>Ganti berkas</b> mengosongkan mesin supaya Anda bisa memasukkan berkas lain. ' +
      'Sebelumnya Anda diminta memastikan dulu (Ya / Kembali).', 'top'),
    langkahTur('#btnHitung', 'Hitung',
      'Tombol ini menjalankan rumus RTK Makro atas berkas Anda, lalu hasilnya langsung ditampilkan. ' +
      'Sesudahnya, bar indikator muncul di bawah layar.', 'top')
  ],
  hasil: () => [
    langkahTur('#indBar', '11 indikator',
      'Pindah antarindikator lewat bar ini: PUK, TPAK, AK, PDRB, KK, Penganggur, Produktivitas, ' +
      'Pelatihan & Penempatan, Hasil Proyeksi, Crosstab, dan Data Dukung. Tombol bertanda <b>▾</b> membuka ' +
      'daftar karakteristiknya dulu (mis. golongan umur, tingkat pendidikan, jenis kelamin, ' +
      'kabupaten/kota); halaman baru berganti sesudah karakteristik dipilih. Bar ini menempel ' +
      'di bawah layar seperti tab sheet Excel, jadi selalu terlihat saat halaman digulir.', 'top'),
    langkahTur('.ipanel-kar', 'Karakteristik yang dibuka',
      'Karakteristik yang sedang ditampilkan. Untuk menggantinya, klik tombol indikator bertanda ' +
      '<b>▾</b> di bar indikator (bawah layar), lalu pilih karakteristiknya.', 'bottom'),
    langkahTur('.lt-blk', 'Tabel tiga blok',
      'Kiri: <b>Input Data</b> dari berkas. Tengah: <b>Perubahan Laju Pertumbuhan</b> yang bisa diisi. ' +
      'Kanan: <b>Proyeksi</b>, beserta Target dan Selisih bila ada. Geser tabel ke samping untuk ' +
      'melihat semuanya.', 'top'),
    langkahTur('.cell-isian', 'Ubah laju pertumbuhan',
      'Sel <b>berwarna kuning</b> (seperti sel input di Excel) adalah angka yang boleh diubah oleh Ketua Tim. Klik, ketik, ' +
      'lalu tekan <b>Enter</b>; mesin langsung menghitung ulang seluruh proyeksi. <b>Esc</b> membatalkan ketikan. ' +
      'Tombol <b>▲▼</b> di sel (atau tombol panah ↑/↓) menaikkan/menurunkan angkanya 0,01.', 'bottom'),
    langkahTur('.alat-bar', 'Tombol bantu',
      '<b>Rumus</b> (ikon fx) menampilkan rumus yang dipakai · <b>Paste</b> menempel angka dari Excel · ' +
      '<b>Auto Adj</b> memutar laju sampai Selisih terhadap Target = 0 · <b>Reset Laju</b> mengembalikan angka ' +
      'saat Hitung · <b>⋯ Lainnya</b>: Copy angka dan Hapus Catatan karakteristik ini (dengan konfirmasi).', 'bottom'),
    ...(window.SIRENATA_RTK && window.SIRENATA_RTK.mode === 'project' ? [
      ...(window.SIRENATA_RTK.canEdit ? [langkahTur('#sirenataBtnSave', 'Simpan ke Proyek (Ketua Tim)',
        'Perubahan oleh Ketua Tim tersimpan otomatis ke server dan langsung disinkronkan ke layar Anggota Tim. ' +
        'Klik <b>Simpan ke Proyek</b> kapan saja untuk menyimpan segera.', 'bottom')] : []),
      langkahTur('#sirenataBtnComments', 'Kolaborasi & Komentar Sel',
        'Buka panel diskusi tim lewat tombol ini. Gunakan <b>Alt+Klik</b> pada sel tabel untuk memberi komentar pada baris & tahun tertentu, ' +
        'lalu klik penanda segitiga kuning di sudut sel untuk membuka popover komentar atau klik kartu komentar untuk melompat langsung ke selnya.', 'bottom')
    ] : []),
    ...(LENCANA_STATUS_TAMPIL ? [langkahTur('#hdStatus', 'Ringkasan perhitungan',
      'Lencana ini merangkum hasil Hitung: hijau terverifikasi, kuning data belum lengkap, merah ada ' +
      'cek yang gagal. Arahkan kursor atau klik untuk melihat rincian cek konsistensi dan kelengkapan data.', 'bottom')] : []),
    langkahTur('.steps', 'Pindah halaman lewat langkah',
      'Anda sedang di <b>Langkah 3: Lembar Kerja</b>. Klik <b>Langkah 2</b> untuk memeriksa berkas atau mengubah parameter, ' +
      'atau klik <b>Langkah 4</b> untuk mengunduh hasil dalam bentuk <b>Excel</b> atau <b>Word</b>. ' +
      'Berkas, hasil hitung, dan laju yang sudah Anda ubah tetap ada.', 'bottom'),
    langkahTur('#btnPanduan', 'Selesai!',
      'Panduan ini bisa dibuka lagi kapan saja lewat ikon <b>ⓘ Panduan</b> di navbar: pilih <b>Putar dari awal</b>, ' +
      'atau pilih langsung bagian yang belum dipahami dari daftar isinya.', 'bottom')
  ],
  // Langkah 4: Unduh Hasil
  unduh: () => [
    langkahTur('.unduh-ringkas', 'Ringkasan & status',
      'Daerah, rentang data, proyeksi, dan tahun dasar yang dihitung. <b>Status</b>: <b>Terverifikasi</b> (semua ' +
      'cek lulus), <b>Data belum lengkap</b>, atau <b>Perlu diperiksa</b>; rinciannya ada tepat di bawah, beserta ' +
      'tautan ke tabelnya di Lembar Kerja.', 'bottom'),
    langkahTur('#btnUnduhExcel', 'Unduh Excel',
      'Berisi seluruh data dan hasil perhitungan. Berkas ini bisa dibuka lagi di mesin untuk melanjutkan pekerjaan.', 'top'),
    langkahTur('#btnUnduhWord', 'Unduh Word',
      'Dokumen laporan Rencana Tenaga Kerja Makro yang sudah berisi tabel hasil perhitungan. ' +
      'Tinggal lengkapi bagian yang bertanda "...".', 'top'),
    langkahTur('.steps', 'Kembali ke Lembar Kerja',
      'Klik <b>Langkah 3: Lembar Kerja</b> di bar langkah untuk memeriksa atau mengubah angka lagi sebelum mengunduh.', 'bottom')
  ],
  // Tampilan lembar kerja (Opsi C)
  lembarAwal: () => [
    langkahTur('#pita', 'Pita kerja',
      'Semua yang Anda butuhkan ada di pita ini, dari kiri ke kanan: <b>Berkas</b> (buka/ganti berkas Excel), ' +
      '<b>Parameter</b> (terisi otomatis dari berkas, klik ✎ Ubah bila perlu), dan <b>Hitung</b>.', 'bottom'),
    langkahTur('#kotakUnggah', 'Buka berkas Excel',
      'Tarik berkas Template RTK Makro (.xlsx) ke sini, atau klik untuk memilih dari komputer.', 'bottom'),
    langkahTur('#btnTemplate', 'Belum punya berkas?',
      'Unduh template kosong (pilih provinsi lalu kabupaten/kota), atau coba dulu dengan data contoh di sebelahnya.', 'top'),
    langkahTur('#btnTampilan', 'Tukar tampilan',
      'Lebih nyaman dengan urutan langkah? Klik di sini untuk kembali ke <b>tampilan langkah</b>. ' +
      'Data dan hasil hitung tetap sama.', 'bottom')
  ],
  lembar: () => [
    langkahTur('#pita', 'Pita kerja',
      '<b>Berkas</b> · <b>Parameter</b> (klik ✎ Ubah untuk mengubah tahun) · <b>Hitung</b>. ' +
      'Sesudah parameter diubah, tekan Hitung ulang.', 'bottom'),
    langkahTur('#tabLembar', 'Tab lembar, seperti sheet Excel',
      '11 indikator berjajar seperti tab sheet Excel. Tab bertanda <b>▴</b> membuka daftar karakteristiknya ' +
      '(golongan umur, pendidikan, ...) ke atas; lembar baru berganti sesudah karakteristik dipilih. ' +
      'Karakteristik yang sedang dibuka tertulis di samping judul halaman.', 'top'),
    langkahTur('.ipanel-kar', 'Karakteristik yang dibuka',
      'Karakteristik yang sedang ditampilkan. Untuk menggantinya, klik tab indikatornya di bawah, lalu pilih.', 'bottom'),
    langkahTur('.cell-isian', 'Sel kuning bisa diubah',
      'Seperti sel input di Excel: klik, ketik, lalu tekan <b>Enter</b> agar mesin langsung menghitung ulang.', 'bottom'),
    langkahTur('#btnUnduhData', 'Unduh Data',
      'Simpan data berkas, hasil hitung, dan laju terbaru sebagai Template RTK Makro (.xlsx).', 'bottom'),
    langkahTur('#btnTampilan', 'Tukar tampilan',
      'Klik untuk kembali ke <b>tampilan langkah</b>. Data dan hasil hitung tetap sama.', 'bottom')
  ],
  hasilProyeksi: () => [
    langkahTur('.ipanel-kar', 'Kelompok yang dibuka',
      'Halaman ini menampilkan satu kelompok hasil. Untuk berganti (<b>PUK</b>, <b>TPAK</b>, <b>AK</b>, ' +
      '<b>KK</b>, <b>Penganggur</b>, <b>TPT</b>, <b>PDRB</b>, atau <b>Produktivitas</b>), klik tombol ' +
      '<b>Hasil Proyeksi ▾</b> di bar indikator, lalu pilih kelompoknya.', 'bottom'),
    langkahTur('.hasil-grup-j', 'Judul kelompok',
      'Kelompok diawali judul berwarna, lalu berisi tabel untuk setiap karakteristiknya ' +
      '(golongan umur, pendidikan, jenis kelamin, kabupaten/kota, …).', 'bottom'),
    langkahTur('.lembar-sela', 'Karakteristik & kode tabel',
      'Nama karakteristik beserta kode tabelnya: kode <b>2.x</b> = data historis dari berkas, ' +
      'kode <b>3.x / 4.x / 5.x</b> = hasil proyeksi mesin.', 'bottom'),
    // Layar sempit: judul tiap blok lebih lebar dari layar, jadi keempat blok dijelaskan sekaligus.
    ...((window.innerWidth || 1024) < 640 ? [
      langkahTur('.lt-r1', 'Empat blok tabel',
        'Tiap tabel berisi empat blok berjajar: <b>Data Historis</b> (dari berkas) · <b>Struktur Historis (%)</b> · ' +
        '<b>Hasil Proyeksi</b> (hitungan mesin) · <b>Struktur Proyeksi (%)</b>. Struktur = nilai baris ÷ jumlah × 100. ' +
        'Geser tabel ke samping untuk melihat semuanya; ketuk tombol <b>Rumus</b> untuk melihat rumusnya.', 'bottom')
    ] : [
      langkahTur('.blk-a', 'Data Historis',
        'Angka tahun historis dari berkas Excel Anda (tabel BAB II). Geser tabel ke samping untuk melihat blok berikutnya.', 'top'),
      langkahTur('.blk-a2', 'Struktur Historis (%)',
        'Porsi tiap baris terhadap jumlahnya pada tahun yang sama: nilai baris ÷ jumlah × 100. ' +
        'Arahkan kursor ke tombol <b>Rumus</b> untuk melihat rumusnya.', 'top'),
      langkahTur('.blk-c', 'Hasil Proyeksi',
        'Angka tahun proyeksi hasil hitung mesin — berubah bila laju, elastisitas, atau laju PDRB ' +
        'di indikator lain diubah.', 'top'),
      langkahTur('.blk-c2', 'Struktur Proyeksi (%)',
        'Porsi tiap baris terhadap jumlah pada tahun proyeksi. Kelompok bersatuan persen (TPAK, TPT) ' +
        'dan Produktivitas tidak punya blok struktur.', 'top')
    ]),
    langkahTur('#btnPanduan', 'Selesai!',
      'Panduan halaman ini bisa dibuka lagi kapan saja lewat ikon <b>ⓘ Panduan</b> di navbar — putar dari awal, ' +
      'atau pilih langsung bagian yang belum dipahami dari daftar isinya.', 'bottom')
  ],
  tempel: () => [
    langkahTur('.modal-p', 'Paste dari Excel',
      'Jendela ini memasang banyak angka sekaligus. Perhatikan ukurannya: jumlah <b>baris</b> ' +
      '(mis. golongan umur) × jumlah <b>kolom tahun</b> yang dibutuhkan.', 'bottom'),
    langkahTur('#modalTa', 'Tempel di sini',
      'Di Excel, blok <b>sel angkanya saja</b> (tanpa judul & tanpa tanda %), salin dengan <b>Ctrl+C</b>, ' +
      'lalu klik kotak ini dan tekan <b>Ctrl+V</b>.', 'bottom'),
    langkahTur('.modal-status', 'Cek hasil bacaan',
      'Status ini langsung memberi tahu: <b>hijau</b> ukurannya pas, <b>kuning</b> ada baris/kolom yang ' +
      'kurang atau lebih, <b>merah</b> tidak ada angka yang terbaca.', 'bottom'),
    langkahTur('.modal-pratinjau', 'Tabel berlabel baris & tahun',
      'Angka yang ditempel tersusun di sini menurut baris dan tahunnya, jadi mudah diperiksa. ' +
      'Sel yang masih kosong menampilkan nilai sekarang (samar) dan <b>tidak berubah</b>.', 'top'),
    langkahTur('#tempel_0_0', 'Ubah satu angka langsung',
      'Klik sel mana pun untuk mengubah angkanya — tidak perlu mencari di teks tempelan. ' +
      '<b>Enter</b> pindah ke baris di bawahnya; sel yang bukan angka ditandai merah.', 'bottom'),
    langkahTur('.btn-ok', 'Terapkan',
      'Pasang angka di tabel ke isian lalu hitung ulang. Bisa juga dengan <b>Ctrl+Enter</b>. ' +
      '<b>Batal</b> menutup jendela tanpa mengubah apa pun.', 'top'),
    langkahTur('.modal-panduan', 'Panduan bisa diulang',
      'Klik tombol ini kapan saja untuk memutar lagi panduan jendela Paste.', 'bottom')
  ]
};

/** Kalimat penutup babak: apa yang dilakukan user sesudah panduan ditutup. */
const TUR_PENUTUP = {
  unggah: '<span class="tur-lanjut">Tutup panduan, lalu masukkan berkas Excel atau klik ' +
          '<b>Coba dengan data contoh</b> — panduan berlanjut begitu berkas masuk.</span>',
  berkas: '<span class="tur-lanjut">Tutup panduan, lalu tekan <b>Hitung</b> — panduan halaman ' +
          'hasil menyusul.</span>'
};

/** Langkah satu babak yang elemennya ada di halaman sekarang (dipakai tur & daftar isi panduan). */
const langkahBabak = babak => LANGKAH_TUR[babak] ? LANGKAH_TUR[babak]().filter(s => document.querySelector(s.element)) : [];

/**
 * Memutar satu babak tur, mulai dari langkah ke-`mulaiDari` (0 = awal; dari daftar isi panduan).
 * Mengembalikan true bila tur benar-benar dimulai.
 */
function mulaiTur(babak, mulaiDari) {
  const buat = pustakaTur();
  if (!buat || !LANGKAH_TUR[babak]) return false;
  const langkah = langkahBabak(babak);
  if (!langkah.length) return false;
  const penutup = TUR_PENUTUP[babak];
  if (penutup && !(babak === 'berkas' && BERKAS && BERKAS.diterapkan)) {
    const akhir = langkah[langkah.length - 1].popover;
    akhir.description += penutup;
  }
  if ((window.innerWidth || 1024) < 640) langkah.forEach(s => { delete s.popover.side; });
  tandaiTur(babak);
  tutupTur();
  const akar = document.documentElement;
  const gelap = !!(akar && akar.getAttribute && akar.getAttribute('data-theme') === 'dark');
  const gerakMinimal = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
  const t = buat({
    steps: langkah,
    // Gulir langsung supaya posisi kotak penjelasan tidak tertinggal di layar kecil.
    animate: !gerakMinimal, smoothScroll: false,
    allowClose: true, allowKeyboardControl: true, disableActiveInteraction: true,
    showProgress: true, progressText: '{{current}} dari {{total}}',
    nextBtnText: 'Lanjut', prevBtnText: 'Kembali', doneBtnText: 'Selesai',
    popoverClass: 'tur-pop', popoverOffset: 12, stagePadding: 6, stageRadius: 12,
    overlayColor: gelap ? '#03050C' : '#1B2240', overlayOpacity: gelap ? 0.7 : 0.5,
    onPopoverRender: (pop, opsi) => {
      if (pop.closeButton) pop.closeButton.setAttribute('aria-label', 'Tutup panduan');
      // Suara panduan: tombol 🔊/🔇 di pojok kotak + bacakan langkah ini.
      const langkahIni = opsi && opsi.state && opsi.state.activeStep && opsi.state.activeStep.popover;
      const judulL = langkahIni ? langkahIni.title : (pop.title && pop.title.textContent);
      const isiL = langkahIni ? langkahIni.description : (pop.description && pop.description.textContent);
      if (suaraDidukung() && pop.wrapper) {
        pop.wrapper.appendChild(tombolSuara(judulL, isiL));
        // Langkah yang sama digambar ulang (render) tidak dibacakan dari awal lagi.
        const kunciSuara = babak + '|' + teksPolos(judulL);
        if (kunciSuara !== suaraTerakhir) { suaraTerakhir = kunciSuara; bacakan(judulL, isiL); }
      }
      // Daftar isi panduan: kembali ke daftar bagian untuk memilih bagian lain.
      if (pop.footer && babak !== 'tempel' && document.getElementById && document.getElementById('btnPanduan')) {
        const di = el('button', 'driver-popover-footer-btn tur-daftar', '☰ Daftar isi');
        di.type = 'button';
        di.title = 'Kembali ke daftar isi panduan — pilih bagian lain';
        di.onclick = () => { tutupTur(); bukaMenuPanduan(); };
        pop.footer.insertBefore(di, pop.footer.firstChild);
      }
      if (!pop.footer || (t && t.isLastStep && t.isLastStep())) return;
      const lewati = el('button', 'driver-popover-footer-btn tur-lewati', 'Lewati');
      lewati.type = 'button';
      lewati.onclick = () => tutupTur();
      const daftar = pop.footer.querySelector ? pop.footer.querySelector('.tur-daftar') : null;
      pop.footer.insertBefore(lewati, daftar ? daftar.nextSibling : pop.footer.firstChild);
    },
    // Blok di dalam tabel lebar: tabelnya digeser ke samping dulu supaya bagian yang disorot terlihat.
    onHighlightStarted: elemen => {
      if (elemen && typeof elemen.closest === 'function' && elemen.closest('.lembar-scroll') &&
          typeof elemen.scrollIntoView === 'function') elemen.scrollIntoView({ block: 'nearest', inline: 'nearest' });
    },
    onDestroyed: () => { hentikanSuara(); if (TUR === t) { TUR = null; TUR_BABAK = null; } }
  });
  TUR = t; TUR_BABAK = babak;
  t.drive(Math.max(0, Math.min(Number(mulaiDari) || 0, langkah.length - 1)));
  return true;
}

function tutupTur() {
  const t = TUR;
  TUR = null; TUR_BABAK = null;
  hentikanSuara();
  if (t && typeof t.destroy === 'function') t.destroy();
}

/* — Suara panduan —
 * Setiap langkah panduan dibacakan dengan suara browser (Web Speech API, bahasa Indonesia).
 * Bisa dinyalakan/dimatikan lewat tombol 🔊/🔇 di kotak panduan; pilihan diingat (rtk-suara).
 * Bawaan: menyala. Tanpa dukungan speechSynthesis tombolnya tidak ditampilkan.
 */
const SUARA_KUNCI = 'rtk-suara';
const suaraDidukung = () => !!(window.speechSynthesis && typeof window.SpeechSynthesisUtterance === 'function');
function suaraAktif() {
  try { return !(window.localStorage && window.localStorage.getItem(SUARA_KUNCI) === '0'); }
  catch (e) { return true; }
}
function aturSuara(nyala) {
  try { if (window.localStorage) window.localStorage.setItem(SUARA_KUNCI, nyala ? '1' : '0'); } catch (e) { /* cukup sekali ini */ }
  if (!nyala) hentikanSuara();
}
/** Langkah panduan terakhir yang dibacakan (kosong = belum ada / tur ditutup). */
let suaraTerakhir = '';
/** Hentikan ucapan yang sedang berjalan (tanpa melupakan langkah terakhir). */
function batalkanUcapan() {
  try { if (suaraDidukung()) window.speechSynthesis.cancel(); } catch (e) { /* abaikan */ }
}
/** Panduan ditutup / suara dimatikan: hentikan ucapan dan lupakan langkah terakhir. */
function hentikanSuara() {
  suaraTerakhir = '';
  batalkanUcapan();
}
/** Teks polos dari HTML panduan (tag dibuang, spasi dirapikan). */
function teksPolos(html) {
  return String(html == null ? '' : html)
    .replace(/<br\s*\/?>/gi, '. ').replace(/<[^>]+>/g, ' ')
    .replace(/&nbsp;/g, ' ').replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>')
    .replace(/[→←↑↓▾▴✎⋯]/g, ' ').replace(/\s+/g, ' ').trim();
}
/** Suara berbahasa Indonesia terbaik yang tersedia di perangkat (null = suara bawaan + lang id-ID). */
function suaraIndonesia() {
  const daftar = (window.speechSynthesis && window.speechSynthesis.getVoices && window.speechSynthesis.getVoices()) || [];
  const id = daftar.filter(v => /^id([-_]|$)/i.test(v.lang || '') || /indonesia/i.test(v.name || ''));
  return id.find(v => /google/i.test(v.name)) || id.find(v => /online|natural/i.test(v.name)) || id[0] || null;
}
/** Bacakan judul + isi satu langkah panduan (bila suara menyala). */
function bacakan(judul, isi) {
  if (!suaraDidukung() || !suaraAktif()) return false;
  const teks = [teksPolos(judul), teksPolos(isi)].filter(Boolean).join('. ');
  if (!teks) return false;
  batalkanUcapan();
  const u = new window.SpeechSynthesisUtterance(teks);
  u.lang = 'id-ID'; u.rate = 1; u.pitch = 1;
  const v = suaraIndonesia();
  if (v) u.voice = v;
  try { window.speechSynthesis.speak(u); return true; } catch (e) { return false; }
}
/** Tombol suara di kotak panduan (ikon pengeras suara nyala/mati). */
function tombolSuara(judul, isi) {
  const b = el('button', 'tur-suara');
  b.type = 'button';
  const gambar = () => {
    const on = suaraAktif();
    b.innerHTML = on ? SVG_IKON.suaraNyala : SVG_IKON.suaraMati;
    b.className = 'tur-suara' + (on ? ' is-on' : '');
    b.setAttribute('aria-pressed', on ? 'true' : 'false');
    b.setAttribute('aria-label', on ? 'Suara panduan menyala — klik untuk mematikan' : 'Suara panduan mati — klik untuk menyalakan');
    b.title = on ? 'Suara menyala · klik untuk mematikan' : 'Suara mati · klik untuk menyalakan';
  };
  b.onclick = e => {
    if (e && e.stopPropagation) e.stopPropagation();
    const on = !suaraAktif();
    aturSuara(on);
    if (on) bacakan(judul, isi);
    gambar();
  };
  gambar();
  return b;
}
if (suaraDidukung() && typeof window.speechSynthesis.addEventListener === 'function') {
  // Daftar suara dimuat menyusul di Chrome; cukup dipanggil supaya tersedia saat dibutuhkan.
  window.speechSynthesis.addEventListener('voiceschanged', () => { suaraIndonesia(); });
}

/** Diputar otomatis bila babak halaman ini belum pernah dilihat di browser ini. */
function turOtomatis() {
  turTunda = 0;
  if (TUR || MENU_PANDUAN || !pustakaTur()) return false;
  const babak = babakTur();
  if (babak === 'berkas' && BERKAS && BERKAS.diterapkan) return false;
  if (turSudah(babak)) return false;
  return mulaiTur(babak);
}

/**
 * Dipanggil di akhir render(): sorot ulang langkah yang sama pada elemen baru, atau tutup tur
 * bila babaknya berganti.
 */
function jadwalTur() {
  if (TUR) {
    if (TUR_BABAK !== babakTur()) { tutupTur(); }
    else if (typeof TUR.isActive === 'function' && TUR.isActive()) {
      const i = TUR.getActiveIndex();
      if (i !== undefined && i !== null) TUR.moveTo(i);
      return;
    }
  }
  if (!pustakaTur() || turSudah(babakTur())) return;
  if (turTunda && typeof clearTimeout === 'function') clearTimeout(turTunda);
  turTunda = setTimeout(turOtomatis, 800);
}

/** Putar panduan halaman yang sedang dibuka dari awal (atau dari langkah ke-`mulaiDari`). */
function putarPanduan(mulaiDari) {
  if (turTunda && typeof clearTimeout === 'function') clearTimeout(turTunda);
  turTunda = 0;
  MENU_PANDUAN = false;
  if (rumusPop) { rumusPop = null; render(); }
  renderMenuPanduan();
  return mulaiTur(babakTur(), mulaiDari);
}

/* — Daftar isi panduan —
 * Ikon ⓘ di navbar membuka daftar bagian panduan halaman yang sedang dibuka: "Putar dari awal", atau pilih
 * langsung bagian yang belum dipahami — panduan menyorot bagian itu dan bisa dilanjutkan (Lanjut/Kembali).
 * Kotak panduan punya tombol "☰ Daftar isi" untuk kembali ke daftar ini. Daftar isi tabel (☰ di bar
 * indikator, Ctrl+K) dihapus — ternyata yang dimaksud mentor adalah daftar isi DI DALAM panduan.
 */
let MENU_PANDUAN = false;
/** Nama halaman tiap babak (judul kecil di daftar isi panduan). */
const NAMA_BABAK = {
  unggah: 'Unggah Data', berkas: 'Konfigurasi Awal', hasil: 'Lembar Kerja', unduh: 'Unduh Hasil',
  hasilProyeksi: 'Hasil Proyeksi', tempel: 'Jendela Paste', lembarAwal: 'Buka berkas', lembar: 'Lembar kerja'
};
/** Teks ringkas satu langkah untuk daftar isi: tag dibuang tanpa menyisakan spasi, simbol (→ ✓) dipertahankan. */
const ringkasPanduan = html => String(html == null ? '' : html)
  .replace(/<br\s*\/?>/gi, ' ').replace(/<[^>]+>/g, '')
  .replace(/&nbsp;/g, ' ').replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>')
  .replace(/\s+/g, ' ').trim();
/** Bagian panduan halaman ini: [{ i (urutan langkah tur), judul, ringkas }] — langkah penutup "Selesai!" tidak dicantumkan. */
function topikPanduan(babak) {
  return langkahBabak(babak)
    .map((s, i) => ({ i, judul: s.popover.title, ringkas: ringkasPanduan(s.popover.description) }))
    .filter(tp => tp.judul !== 'Selesai!');
}
function bukaMenuPanduan() {
  if (!pustakaTur()) return false;
  if (turTunda && typeof clearTimeout === 'function') clearTimeout(turTunda);
  turTunda = 0;
  tutupTur();
  menuInd = null;
  MENU_PANDUAN = true;
  renderKepala();
  if (rumusPop) { rumusPop = null; render(); } else { renderMenuInd(); renderMenuPanduan(); }
  const awal = $('#pdMulai');
  if (awal && typeof awal.focus === 'function') awal.focus();
  return true;
}
function tutupMenuPanduan(kembalikanFokus) {
  if (!MENU_PANDUAN) return false;
  MENU_PANDUAN = false;
  renderMenuPanduan();
  const bp = $('#btnPanduan');
  if (kembalikanFokus && bp && typeof bp.focus === 'function') bp.focus();
  return true;
}
/** Ikon ⓘ Panduan di navbar: buka/tutup daftar isi panduan. */
function klikPanduan() {
  return MENU_PANDUAN ? (tutupMenuPanduan(false), false) : bukaMenuPanduan();
}
/** Pilih satu bagian di daftar isi panduan: panduan langsung menyorot bagian itu. */
function pilihTopikPanduan(i) {
  return putarPanduan(i);
}
/** Menu daftar isi panduan menempel di bawah ikon ⓘ (fixed, dijepit di dalam layar). */
function posisikanMenuPanduan() {
  const m = $('#menuPanduan'), bp = $('#btnPanduan');
  if (!m || !bp || typeof bp.getBoundingClientRect !== 'function' || !m.style) return;
  const r = bp.getBoundingClientRect();
  const lebarLayar = (document.documentElement && document.documentElement.clientWidth) || window.innerWidth || 1024;
  const tinggiLayar = window.innerHeight || 800;
  const lebar = Math.min(380, lebarLayar - 24);
  const kiri = Math.max(12, Math.min(r.right - lebar, lebarLayar - lebar - 12));
  const atas = Math.max(8, r.bottom + 10);
  m.style.width = lebar + 'px';
  m.style.left = kiri + 'px';
  m.style.top = atas + 'px';
  m.style.maxHeight = Math.max(220, tinggiLayar - atas - 16) + 'px';
  // Ekor menu menunjuk ke ikon ⓘ.
  m.style.setProperty && m.style.setProperty('--pd-ekor', Math.max(18, Math.min(lebar - 18, r.left + r.width / 2 - kiri)) + 'px');
}
/** Gambar (ulang) daftar isi panduan di #main. */
function renderMenuPanduan() {
  const lama = $('#menuPanduan');
  if (lama && lama.parentNode) lama.parentNode.removeChild(lama);
  const bp = $('#btnPanduan');
  if (bp && typeof bp.setAttribute === 'function') bp.setAttribute('aria-expanded', MENU_PANDUAN ? 'true' : 'false');
  if (!MENU_PANDUAN) return;
  const main = $('#main');
  if (!main) return;
  const babak = babakTur();
  const topik = topikPanduan(babak);
  const m = el('div', 'pd-menu');
  m.id = 'menuPanduan';
  m.setAttribute('role', 'dialog');
  m.setAttribute('aria-label', 'Daftar isi panduan');
  const kep = el('div', 'pd-kep');
  const jud = el('div', 'pd-jud');
  jud.appendChild(el('b', 'pd-judul', 'Daftar isi panduan'));
  jud.appendChild(el('span', 'pd-hal', 'Halaman: ' + (NAMA_BABAK[babak] || 'ini')));
  kep.appendChild(jud);
  const x = el('button', 'pd-x', '×');
  x.type = 'button'; x.setAttribute('aria-label', 'Tutup daftar isi panduan');
  x.onclick = () => tutupMenuPanduan(true);
  kep.appendChild(x);
  m.appendChild(kep);
  const awal = el('button', 'pd-mulai');
  awal.id = 'pdMulai'; awal.type = 'button';
  awal.appendChild(el('span', 'pd-mulai-ic', '▶'));
  const awalT = el('span', 'pd-mulai-t');
  awalT.appendChild(el('b', '', 'Putar dari awal'));
  awalT.appendChild(el('span', '', topik.length + ' bagian, berurutan'));
  awal.appendChild(awalT);
  awal.onclick = () => putarPanduan(0);
  m.appendChild(awal);
  m.appendChild(el('div', 'pd-tip', 'Atau pilih bagian yang belum dipahami:'));
  const ol = el('ol', 'pd-list');
  topik.forEach(tp => {
    const li = el('li');
    const b = el('button', 'pd-item');
    b.type = 'button';
    b.dataset.i = String(tp.i);
    b.title = tp.ringkas;
    b.appendChild(el('span', 'pd-no', String(tp.i + 1)));
    const t = el('span', 'pd-t');
    t.appendChild(el('b', 'pd-tj', tp.judul));
    t.appendChild(el('span', 'pd-ts', tp.ringkas));
    b.appendChild(t);
    b.onclick = () => pilihTopikPanduan(tp.i);
    li.appendChild(b);
    ol.appendChild(li);
  });
  m.appendChild(ol);
  // Pintasan langsung ke jendela "Panduan ambil data dari BPS" bila tombolnya ada di halaman ini (Langkah 1).
  if ($('#btnPanduanBps')) {
    const pb = el('button', 'pd-pintas');
    pb.id = 'pdBps'; pb.type = 'button';
    pb.appendChild(ikonSvg('pd-pintas-ic', SVG_IKON.grafik));
    const pbT = el('span', 'pd-mulai-t');
    pbT.appendChild(el('b', '', 'Buka panduan ambil data dari BPS'));
    pbT.appendChild(el('span', '', '8 langkah bergambar, dari situs BPS sampai template'));
    pb.appendChild(pbT);
    pb.onclick = () => { tutupMenuPanduan(false); bukaPanduanBps(0); };
    m.appendChild(pb);
  }
  // Panah atas/bawah berpindah antarpilihan.
  m.onkeydown = e => {
    if (e.key !== 'ArrowDown' && e.key !== 'ArrowUp') return;
    const semua = typeof m.querySelectorAll === 'function' ? Array.prototype.slice.call(m.querySelectorAll('.pd-mulai,.pd-item,.pd-pintas')) : [];
    if (!semua.length) return;
    const k = semua.indexOf(document.activeElement);
    const n = e.key === 'ArrowDown' ? (k + 1) % semua.length : (k - 1 + semua.length) % semua.length;
    if (e.preventDefault) e.preventDefault();
    semua[n].focus();
  };
  main.appendChild(m);
  posisikanMenuPanduan();
}

/* ── Mulai ────────────────────────────────────────────────────────── */
function mulai() {
  // Mesin dimulai KOSONG: rumus baru dijalankan sesudah berkas masuk dan Hitung ditekan.
  siapkanAwal();
  const bp = typeof document.getElementById === 'function' ? document.getElementById('btnPanduan') : null;
  if (bp) {
    if (pustakaTur()) {
      bp.onclick = klikPanduan;
      bp.setAttribute('aria-haspopup', 'dialog');
      bp.setAttribute('aria-expanded', 'false');
      bp.title = 'Panduan — daftar isi panduan halaman ini';
      bp.setAttribute('aria-label', 'Panduan — daftar isi panduan halaman ini');
    } else bp.hidden = true;
  }
  // Tukar tampilan: langkah (Opsi A) ⇄ lembar kerja ala Excel (Opsi C)
  const bt = typeof document.getElementById === 'function' ? document.getElementById('btnTampilan') : null;
  if (bt) bt.onclick = () => gantiTampilan(TAMPILAN === 'lembar' ? 'langkah' : 'lembar');
  // Esc menutup konfirmasi/popup/jendela/menu; klik di luar menu menutup menu.
  if (typeof document.addEventListener === 'function') {
    // Popup melayang ditutup saat menggulir; popup terkunci ikut bergeser bersama tombolnya.
    if (typeof window.addEventListener === 'function') {
      window.addEventListener('scroll', () => { sembunyikanRumusMelayang(); posisikanRumusKunci(); posisikanMenuInd(); posisikanMenuPanduan(); }, true);
      window.addEventListener('resize', () => { posisikanMenuInd(); posisikanMenuPanduan(); });
    }
    document.addEventListener('keydown', e => {
      if (e.key !== 'Escape') return;
      if (TUR && typeof TUR.isActive === 'function' && TUR.isActive()) return;
      if (tutupKonfirmasi()) return;      // Esc pada konfirmasi = Kembali
      if (tutupMenuPanduan(true)) return; // Esc menutup daftar isi panduan, fokus kembali ke ikon ⓘ
      if (tutupRincian()) return;
      if (tutupMenuInd(true)) return;     // Esc pada dropdown karakteristik: tutup, fokus kembali ke tombolnya
      if (pitaParam) { pitaParam = false; renderPita(); return; }   // Esc pada jendela parameter di pita
      const lainBuka = typeof document.querySelectorAll === 'function' ? document.querySelectorAll('details.alat-lain[open]') : [];
      if (lainBuka.length) { Array.prototype.forEach.call(lainBuka, d => { d.open = false; }); return; }
      if (!rumusPop && !MODAL) return;
      rumusPop = null; MODAL = null; render();
    });
    document.addEventListener('click', e => {
      const t = e.target;
      // Rincian lencana status / tombol "i" yang terkunci: klik di luarnya menutupnya.
      if (!(t && document.documentElement && !document.documentElement.contains(t))) tutupRincian(t);
      // Jendela parameter di pita: klik di luar kelompok Parameter menutupnya.
      if (pitaParam && !(t && document.documentElement && !document.documentElement.contains(t)) &&
          !(t && typeof t.closest === 'function' && t.closest('#pitaParamG'))) {
        pitaParam = false; renderPita();
      }
      // Menu "⋯ Lainnya" di deret tombol tabel: klik di luarnya menutupnya.
      if (typeof document.querySelectorAll === 'function') {
        Array.prototype.forEach.call(document.querySelectorAll('details.alat-lain[open]'), d => {
          if (!(t && typeof d.contains === 'function' && d.contains(t))) d.open = false;
        });
      }
      // Daftar isi panduan: klik di luar menu & di luar ikon ⓘ menutupnya.
      if (MENU_PANDUAN && !(t && document.documentElement && !document.documentElement.contains(t)) &&
          !(t && typeof t.closest === 'function' && (t.closest('#menuPanduan') || t.closest('#btnPanduan')))) {
        tutupMenuPanduan(false);
      }
      // Dropdown karakteristik: klik di luar dropdown & di luar tombolnya menutupnya.
      if (menuInd && !(t && document.documentElement && !document.documentElement.contains(t)) &&
          !(t && typeof t.closest === 'function' && (t.closest('#menuInd') || t.closest(SEL_TOMBOL_IND() + '[data-ind="' + menuInd + '"]')))) {
        tutupMenuInd(false);
      }
    });
  }
  keAtas = true;
  render();
  // Simpan otomatis: tawarkan melanjutkan pekerjaan terakhir; kirim antrean ke server berkala/saat online lagi.
  tawarkanPemulihan();
  if (typeof setInterval === 'function') setInterval(kirimAntrean, SINKRON.tiap);
  if (typeof window.addEventListener === 'function') window.addEventListener('online', kirimAntrean);
}
if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', mulai);
else mulai();
