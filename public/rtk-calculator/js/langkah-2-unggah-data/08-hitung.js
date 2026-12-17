/* ═══ js/langkah-2-unggah-data/08-hitung.js — Tombol Hitung, jalankan rumus (engine.js), laporan hasil & audit kelengkapan
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/02-unduh-data-data-contoh.js, app/06-konfigurasi-awal-target-perbarui.js, app/15-lembar-kerja-penempatan-autoadj-audit.js ═══ */
'use strict';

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
      'Masukkan berkas Template RTK Makro (<code>.xlsx</code>) pada kotak unggah di <b>Langkah 1 — Unduh Data</b>, ' +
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
        'Perbaiki isian parameter di <b>Langkah 2 — Unggah Data</b>, lalu tekan <b>Hitung</b> lagi.');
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
  delete BERKAS.ditempel;   // 17 Des: garis tepi sel Target hasil Paste hanya tampil sampai Hitung (02-target.js)
  SIAP = true;
  // Tidak memblokir, tetapi diberitahukan karena sesudah Hitung kartu Parameter tak terlihat.
  const luar = (pr && BERKAS.pilihanTahun && BERKAS.pilihanTahun.length)
    ? tahunHistorisLuar(pr, BERKAS.pilihanTahun) : [];
  if (luar.length) {
    notify('warn', 'Periksa rentang data historis',
      '<ul class="flist">' + luar.map(t => '<li>' + t + '</li>').join('') + '</ul>' +
      'Ubah di <b>Langkah 2 — Unggah Data</b> lalu tekan <b>Hitung</b> lagi bila ini tidak disengaja.');
  }
  // Laju PDRB / elastisitas yang tidak ada di berkas diisi baseline
  // historis — diberitahukan, bukan diam-diam (dulu KK jadi datar tanpa peringatan).
  // 16 Des (Gilang): peringatan ini disembunyikan dulu. Untuk menampilkannya lagi, ubah
  // TAMPILKAN_PERINGATAN_BASELINE menjadi true. Asal nilai awal tetap ditulis di lencana status
  // dan di halaman PDRB · Nilai PDRB / KK · Elastisitas.
  const baseline = pesanBaseline();
  if (baseline && TAMPILKAN_PERINGATAN_BASELINE) {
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
  // Catatan & kunci baris mulai dari isi berkas (kolom Catatan/Kunci sheet Adj berkas unduhan) — supaya
  // berkas yang diunduh, diubah di Excel, lalu diunggah lagi melanjutkan pekerjaan yang sama.
  CATATAN = Object.assign({}, BERKAS.catatanAwal || {});
  KUNCI = Object.assign({}, BERKAS.kunciAwal || {});
  USULAN = {}; rumusPop = null; MODAL = null;
  laporHasil('Perhitungan selesai', `Sumber data: <code>${esc(BERKAS.nama)}</code>.`);
  halaman = 'hasil';
  keAtas = true;
  tujuAdj();                // masuk Langkah 3: langsung ke tabel isian (Adj) karakteristik yang terbuka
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
    const kodeKosong = [];
    gagalKosong.forEach(c => {
      const k = c.no === 4 ? audit.filter(a => a.status === 'kosong' && /^4\.C\./.test(a.proj)).map(a => a.hist) : kosongPenyebabCek(c);
      k.forEach(x => { if (kodeKosong.indexOf(x) < 0) kodeKosong.push(x); });
    });
    detail += `<br>Cek ${gagalKosong.map(c => c.no).join(', ')} (${gagalKosong.map(c => c.nama).join(', ')}) ` +
      `tidak lulus karena tabel ${kodeKosong.map(k => '<code>' + k + '</code>').join(', ')} belum berisi angka — bukan kesalahan hitung. ` +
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
  // Tabel kuning (masukan tenaga ahli) yang belum lengkap → status "Perlu diperiksa" (tidak menolak, tidak menghentikan).
  const kuning = periksaTabelKuning(RAW, P.hA, P.hZ);
  if (kuning.length) {
    detail += '<br>Tabel yang perlu diisi belum lengkap (' + kuning.length + '): ' +
      kuning.slice(0, 6).map(k => '<code>' + k.kode + '</code>').join(' ') + (kuning.length > 6 ? ' …' : '') +
      ' — status hasil <b>Perlu diperiksa</b>.';
  }
  const bersih = lulusBersih && !ringkas && !kuning.length;
  const lulusEfektif = !gagalSungguhan.length;
  const judulHasil = bersih ? judul + ' & terverifikasi'
    : lulusEfektif ? judul + ', tetapi data belum lengkap'
                   : judul + ', sebagian cek gagal';
  const nKurang = lapor.length;
  const semuaHilang = lapor.every(a => a.status === 'hilang');
  const semuaKosong = lapor.every(a => a.status === 'kosong');
  STATUS_HASIL = {
    jenis: bersih ? 'ok' : lulusEfektif ? 'warn' : 'bad',
    // Tabel yang perlu diisi (masukan tenaga ahli) belum lengkap → "Perlu diperiksa" (keputusan P10).
    label: bersih ? 'Terverifikasi'
      : !lulusEfektif ? gagalSungguhan.length + ' cek gagal'
      : kuning.length ? 'Perlu diperiksa'
      : nKurang ? nKurang + ' tabel belum ' + (semuaHilang ? 'ada' : semuaKosong ? 'diisi' : 'lengkap')
      : 'Perlu diperiksa',
    judul: judulHasil, detail,
    // Rincian untuk halaman Unduh Hasil — tabel mana yang kurang & cek mana yang gagal.
    kurang: lapor.map(a => ({ ind: a.ind, kar: a.kar, hist: a.hist, status: a.status })),
    gagal: gagalSungguhan.map(c => c.nama),
    // Tabel kuning belum lengkap → kata status "Perlu diperiksa".
    kuning: kuning.map(k => ({ kode: k.kode, nama: k.nama, masalah: k.masalah })),
    perluDiperiksa: kuning.length > 0
  };
}

/** Sumber cek historis 2 & 3 di engine.js (cekKonsistensi): PT = AK − PYB dan TPT = PT ÷ AK × 100. */
const SUMBER_CEK_HIST = { 2: ['2.E.1', '2.F.2', '2.G.1'], 3: ['2.G.2', '2.G.1', '2.E.1'] };

/** Tabel historis berkas yang tidak ada atau belum berisi angka (selain 0) di baris mana pun. */
const tabelHistKosong = k => !RAW[k] || !RAW[k].rows || !RAW[k].rows.some(r => !RTK.isSkip(r.label) &&
  (r.vals || []).some(v => RTK.isNum(v) && v !== 0));

/** Tabel kosong penyebab cek historis (2/3) gagal; [] bila cek itu gagal karena hal lain. */
const kosongPenyebabCek = c => (!c.lulus && SUMBER_CEK_HIST[c.no] ? SUMBER_CEK_HIST[c.no].filter(tabelHistKosong) : []);

/**
 * Cek konsistensi yang gagal HANYA karena tabel sumbernya ada tetapi belum berisi angka:
 * - cek 4 (Σ4.C.1 = … = Σ4.C.8) — diulang tanpa karakteristik yang kosong, dengan toleransi engine yang sama;
 * - cek 2 & 3 (PT/TPT historis) — tabel 2.E/2.F/2.G sumbernya kosong (boleh: tabel yang perlu diisi tetapi tidak
 *   wajib, jadi cukup status "Perlu diperiksa").
 * Engine dan cek aslinya tidak diubah.
 */
function cekGagalKarenaKosong(cek, audit) {
  const kosong = audit.filter(a => a.status === 'kosong' && /^4\.C\./.test(a.proj)).map(a => a.proj);
  return cek.filter(c => {
    if (kosongPenyebabCek(c).length) return true;
    if (!kosong.length || c.lulus || c.no !== 4) return false;
    const tot = ['4.C.1', '4.C.2', '4.C.3', '4.C.4', '4.C.5', '4.C.6', '4.C.7', '4.C.8']
      .filter(k => kosong.indexOf(k) < 0 && C[k] && C[k].rows.some(r => !r.isJumlah))
      .map(k => RTK.barisJumlah(C[k])).filter(Boolean).map(r => r.vals);
    if (!tot.length) return false;
    let maks = 0;
    tot.forEach(v => v.forEach((x, i) => { maks = Math.max(maks, Math.abs((x || 0) - (tot[0][i] || 0))); }));
    return maks <= c.tol;
  });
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
