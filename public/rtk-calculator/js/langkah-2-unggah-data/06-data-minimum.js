/* ═══ js/langkah-2-unggah-data/06-data-minimum.js — Data minimum, tabel kuning, daftar 40 tabel historis
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/04-umum-bar-langkah-halaman.js ═══ */
'use strict';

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
 * DAFTAR TABEL DATA HISTORIS (2.x) — penanda saja (permintaan Gilang 16 Des 2026).
 * Saat berkas Excel diunggah, tandaiTabel() memberi tiap tabel 1 = ada datanya, 0 = kosong / sheet tidak ada.
 * Hasilnya disimpan di BERKAS.tandaTabel dan hanya ditampilkan di jendela "Lihat isi berkas" Langkah 2
 * (✓ / ✗, 16 Des); tidak memengaruhi unduh template, validasi (DATA_MINIMUM / TABEL_KUNING), maupun perhitungan.
 * `true` di kolom ketiga = tabel menurut Kabupaten/Kota (sejak 16 Des ada di template provinsi maupun kab/kota).
 */
const DAFTAR_TABEL_HISTORIS = [
  ['2.A.1', 'Laju Pertumbuhan PDRB ADHK 2010 Menurut Lapangan Usaha'],
  ['2.A.2', 'Struktur / Nilai PDRB ADHK 2010 Menurut Lapangan Usaha'],
  ['2.B.1', 'Jumlah Sekolah Negeri dan Swasta Sederajat'],
  ['2.B.2', 'Realisasi Investasi Menurut Sektor Usaha'],
  ['2.C.0', 'Indikator Ketenagakerjaan Menurut Kegiatan'],
  ['2.C.1', 'Penduduk Usia Kerja (PUK) Menurut Golongan Umur'],
  ['2.C.2', 'Penduduk Usia Kerja (PUK) Menurut Tingkat Pendidikan'],
  ['2.C.3', 'Penduduk Usia Kerja (PUK) Menurut Jenis Kelamin'],
  ['2.C.4', 'Penduduk Usia Kerja (PUK) Menurut Kabupaten/Kota', true],
  ['2.D.1', 'TPAK Menurut Golongan Umur'],
  ['2.D.2', 'TPAK Menurut Tingkat Pendidikan'],
  ['2.D.3', 'TPAK Menurut Jenis Kelamin'],
  ['2.D.4', 'TPAK Menurut Kabupaten/Kota', true],
  ['2.E.1', 'Angkatan Kerja (AK) Menurut Golongan Umur'],
  ['2.E.2', 'Angkatan Kerja (AK) Menurut Tingkat Pendidikan'],
  ['2.E.3', 'Angkatan Kerja (AK) Menurut Jenis Kelamin'],
  ['2.E.4', 'Angkatan Kerja (AK) Menurut Kabupaten/Kota', true],
  ['2.F.1', 'Penduduk yang Bekerja (PYB) Menurut Lapangan Usaha'],
  ['2.F.2', 'PYB Menurut Golongan Umur'],
  ['2.F.3', 'PYB Menurut Tingkat Pendidikan'],
  ['2.F.4', 'PYB Menurut Jenis Kelamin'],
  ['2.F.5', 'PYB Menurut Status Pekerjaan Utama'],
  ['2.F.6', 'PYB Menurut Jabatan'],
  ['2.F.7', 'PYB Menurut Jam Kerja'],
  ['2.F.8', 'PYB Menurut Kabupaten/Kota', true],
  ['2.G.0', 'Pengangguran Terbuka Menurut Kategori'],
  ['2.G.1', 'Pengangguran Terbuka Menurut Golongan Umur'],
  ['2.G.2', 'TPT Menurut Golongan Umur'],
  ['2.G.3', 'Pengangguran Terbuka Menurut Tingkat Pendidikan'],
  ['2.G.4', 'TPT Menurut Tingkat Pendidikan'],
  ['2.G.5', 'Pengangguran Terbuka Menurut Jenis Kelamin'],
  ['2.G.6', 'TPT Menurut Jenis Kelamin'],
  ['2.G.7', 'Pengangguran Terbuka Menurut Kabupaten/Kota', true],
  ['2.G.8', 'TPT Menurut Kabupaten/Kota', true],
  ['2.H.1', 'Produktivitas Tenaga Kerja Menurut Lapangan Usaha'],
  ['2.I.1', 'Kapasitas Terpasang, Jumlah Instruktur dan Lulusan Pelatihan'],
  ['2.J.1', 'Jumlah Pencari Kerja, Bursa Kerja dan Pengantar Kerja'],
  ['2.K.1', 'Perangkat Hubungan Industrial dan Jaminan Sosial Tenaga Kerja'],
  ['2.K.2', 'Perkembangan Upah Minimum'],
  ['2.L.1', 'Jumlah Perusahaan dan Pegawai Pengawas Ketenagakerjaan', true]
];

/**
 * Penanda isi tabel berkas: { '2.A.1': 0|1, ... } untuk semua kode DAFTAR_TABEL_HISTORIS.
 * 1 = sheet ada dan minimal satu baris data berisi angka bukan nol (di tahun mana pun); 0 = kosong / tidak ada.
 */
function tandaiTabel(raw) {
  const tanda = {};
  DAFTAR_TABEL_HISTORIS.forEach(([kode]) => {
    const t = raw && raw[kode];
    tanda[kode] = t && t.rows && t.rows.some(r => !RTK.isSkip(r.label) &&
      (r.vals || []).some(v => RTK.isNum(v) && v !== 0)) ? 1 : 0;
  });
  return tanda;
}

/**
 * TABEL KUNING — data existing yang harus diisi sebelum dihitung (masukan tenaga ahli Mas Alfian, Des 2026;
 * di layar disebut "tabel yang perlu diisi"; Daftar Isi template tidak diwarnai, atas arahan pengguna).
 * Berbeda dengan DATA_MINIMUM (4 tabel, berkas ditolak bila kurang), tabel kuning lain yang belum berisi angka
 * di tahun awal & akhir historis TIDAK menolak berkas: hanya peringatan, dan status hasil "Perlu diperiksa".
 */
const TABEL_KUNING = [
  ['2.C.2', 'PUK menurut Tingkat Pendidikan'], ['2.C.3', 'PUK menurut Jenis Kelamin'],
  ['2.D.2', 'TPAK menurut Tingkat Pendidikan'], ['2.D.3', 'TPAK menurut Jenis Kelamin'],
  ['2.E.1', 'AK menurut Golongan Umur'], ['2.E.2', 'AK menurut Tingkat Pendidikan'], ['2.E.3', 'AK menurut Jenis Kelamin'],
  ['2.F.2', 'PYB menurut Golongan Umur'], ['2.F.3', 'PYB menurut Tingkat Pendidikan'], ['2.F.4', 'PYB menurut Jenis Kelamin'],
  ['2.F.5', 'PYB menurut Status Pekerjaan Utama'], ['2.F.6', 'PYB menurut Jabatan'], ['2.F.7', 'PYB menurut Jam Kerja'],
  ['2.G.1', 'Pengangguran Terbuka menurut Golongan Umur'], ['2.G.2', 'TPT menurut Golongan Umur'],
  ['2.G.3', 'Pengangguran Terbuka menurut Tingkat Pendidikan'], ['2.G.4', 'TPT menurut Tingkat Pendidikan'],
  ['2.G.5', 'Pengangguran Terbuka menurut Jenis Kelamin'], ['2.G.6', 'TPT menurut Jenis Kelamin'],
  ['2.H.1', 'Produktivitas Tenaga Kerja menurut Lapangan Usaha']
];

/**
 * Tabel kuning (TABEL_KUNING) yang belum lengkap di tahun awal (hA) atau akhir (hZ) historis.
 * @returns {Array<{kode, nama, masalah: string}>} kosong bila semuanya berisi angka.
 */
function periksaTabelKuning(raw, hA, hZ) {
  const out = [];
  TABEL_KUNING.forEach(([kode, nama]) => {
    const t = raw && raw[kode];
    if (!t || !t.rows || !t.years) { out.push({ kode, nama, masalah: 'sheet tidak ada' }); return; }
    const baris = t.rows.filter(r => !RTK.isSkip(r.label));
    const kurang = [hA, hZ].filter(y => {
      const i = t.years.indexOf(y);
      return i < 0 || !baris.some(r => RTK.isNum(r.vals[i]) && r.vals[i] !== 0);
    });
    if (kurang.length) out.push({ kode, nama, masalah: 'tahun ' + kurang.join(' dan ') + ' belum berisi angka' });
  });
  return out;
}

/** Peringatan tabel kuning yang belum lengkap (HTML). */
function htmlTabelKuning(kurang, hA, hZ) {
  return '<b>' + kurang.length + ' tabel yang perlu diisi belum lengkap</b> (data yang harus diisi sebelum dihitung, ' +
    'masukan tenaga ahli). Hasil tetap dihitung, tetapi berstatus <b>Perlu diperiksa</b>. Lengkapi minimal tahun ' +
    hA + ' dan ' + hZ + ':<ul class="flist">' + kurang.slice(0, 8).map(k => '<li><code>' + k.kode + '</code> ' + esc(k.nama) +
      ' — ' + k.masalah + '</li>').join('') +
    (kurang.length > 8 ? '<li>dan ' + (kurang.length - 8) + ' tabel lain</li>' : '') + '</ul>';
}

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
    // 17 Des (Gilang): sheet Setting disembunyikan di template → tidak lagi disebut "sesuai sheet Setting".
    hA + '</b>) dan tahun akhir (<b>' + hZ + '</b>) historis' + (dariSetting ? ' sesuai tahun yang dipilih saat mengunduh template' : '') +
    '. Tahun di antaranya boleh kosong.' +
    '<ul class="flist cek-minimum">' + cek.daftar.map(d =>
      '<li class="' + (d.ok ? 'is-ok' : 'is-bad') + '">' + (d.ok ? '✓' : '✗') + ' <code>' + d.kode + '</code> ' +
      esc(d.nama) + ' — ' + ket(d) + '</li>').join('') + '</ul>';
}
