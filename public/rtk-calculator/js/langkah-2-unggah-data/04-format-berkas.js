/* ═══ js/langkah-2-unggah-data/04-format-berkas.js — Format Template & format resmi Aplikasi RTK, sheet Setting & Target
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/07-konfigurasi-awal-format-berkas.js, app/15-lembar-kerja-penempatan-autoadj-audit.js ═══ */
'use strict';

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

/** Target hasil bacaSheetTarget → semuanya menurut tahun (target tanpa header tahun dianggap mulai tahun pA berkas). */
function targetMenurutTahun(targetBaca, pA) {
  const out = {};
  Object.keys(targetBaca || {}).forEach(k => {
    const t = targetBaca[k];
    if (t.perTahun) { out[k] = { perTahun: Object.assign({}, t.perTahun) }; return; }
    const perTahun = {};
    (t.posisi || []).forEach((v, i) => { if (RTK.isNum(v) && isFinite(pA)) perTahun[pA + i] = v; });
    out[k] = { perTahun };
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
  const adjAwal = {}, kodeAdjTunggal = [], adjTanda = {};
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
      // Kolom Kunci & Catatan (sheet Adj 3.A.x/3.B.x template): dibaca per baris untuk alur pembaruan.
      const iKunci = hdr.findIndex(v => /^kunci$/i.test(String(v == null ? '' : v).trim()));
      const iCatatan = hdr.findIndex(v => /^catatan$/i.test(String(v == null ? '' : v).trim()));
      const baris = [], kunciBaris = [], catatanBaris = [];
      let adaAngka = false;
      g.slice(2).forEach(r => {
        const lab = r[0];
        if (lab === null || lab === undefined || !String(lab).trim()) return;
        if (RTK.isSkip(String(lab).trim())) return;
        const vals = iTahun.map(i => (typeof r[i] === 'number' ? r[i] : 0));
        if (vals.some(v => v !== 0)) adaAngka = true;
        baris.push(vals);
        const ku = iKunci > 0 ? r[iKunci] : null;
        kunciBaris.push(ku === true || (ku != null && /^(x|v|✓|✔|1|ya|y|true|kunci)$/i.test(String(ku).trim())));
        const ct = iCatatan > 0 && r[iCatatan] != null ? String(r[iCatatan]).trim() : '';
        catatanBaris.push(ct);
      });
      // Sheet kosong tidak didaftarkan supaya tetap memakai laju bawaan R05.
      if (adaAngka) { adjBaru[kode] = baris; adjAwal[kode] = tahunKol; }
      if (kunciBaris.some(Boolean) || catatanBaris.some(Boolean)) adjTanda[kode] = { kunci: kunciBaris, catatan: catatanBaris };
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
  return { baru, oddBaru, excelBaru, adjBaru, adjAwal, adjTanda, targetBaru, targetTakDikenal, catatanPdrb, daerahBaru, lembarAsli, setting };
}

/**
 * Sheet Setting (kolom A = keterangan, kolom B = nilai). Bentuk baku 6 isian: tahun awal/akhir historis,
 * tahun awal/akhir proyeksi, tahun dasar penghitungan proyeksi PDRB (16 Des, masukan mentor; → t0), nama wilayah.
 * Label dikenali longgar (huruf besar/kecil bebas). Tahun yang bukan angka 1900–2100 diabaikan. Baris berkas lama
 * "Tahun Dasar Penghitungan PDRB" (tanpa kata "proyeksi") dan "Parameter PDRB" tetap diabaikan;
 * baris "Provinsi" lama hanya dipakai bila Nama Wilayah tidak dikenal.
 * wilayah = data wilayah dari daftar (cariWilayah: jenis provinsi/kabkota + kode BPS), null bila tidak dikenal.
 * @returns {{hA?:number, hZ?:number, pA?:number, pZ?:number, nama?:string, provinsi?:string, wilayah?:object}}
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
    else if (/^tahun dasar penghitungan proyeksi/.test(lab)) s.t0 = tahun(v);
    else if (/^nama wilayah/.test(lab) && v != null && String(v).trim()) s.nama = String(v).trim();
    else if (/^provinsi$/.test(lab) && v != null && String(v).trim()) s.provinsi = String(v).trim();
  });
  if (s.nama && typeof cariWilayah === 'function') s.wilayah = cariWilayah(s.nama);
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
