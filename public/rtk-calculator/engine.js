/* ═══════════════════════════════════════════════════════════════════
   engine.js — Mesin hitung RTK Makro
   Terjemahan langsung dari rtk_engine.py yang sudah diverifikasi
   sel-per-sel terhadap workbook Kalimantan Utara 2021–2026.

   Aturan:
     R01 Proyeksi Geometrik  V(t) = V0 × (1 + r(t)/100)^(t − t0)
     R02 Proporsionalisasi   V(k,t) = (V*(k,t) / Σ V*(k,t)) × Total(t)
     R03 Selisih             hasil − target
     R05 Laju CAGR           ((Vz/Va)^(1/n) − 1) × 100
     R06 Struktur %          V / Σ V × 100
     R07 Produktivitas       (PDRB / KK) × 1000
     R09 Penjumlahan         Σ kolom
     R14 Rata Tambahan       (Vz − Va) / n
     R15 AK                  PUK × TPAK / 100
     R16 Elastisitas         laju PYB / laju PDRB
     R17 Tren Linier         TREND() Excel — garis kuadrat terkecil atas rentang tahun historis
     R18 Crosstab            sel(i,j) = U(i)/ΣU × kolom(j); kolom pertama = sisa (sheet CROSSTAB)
     KK  lapangan usaha      PYB0 × (1 + (E·g)/100)^(t − t0)
     Neraca                  PT = AK − KK ; TPT = PT/AK×100 ; TKK = KK/AK×100
   ═══════════════════════════════════════════════════════════════════ */
'use strict';

const RTK = (function () {

  /* ── Primitif ─────────────────────────────────────────────────── */

  const isNum = v => typeof v === 'number' && isFinite(v);

  function lajuCAGR(vAwal, vAkhir, n) {
    if (!isNum(vAwal) || !isNum(vAkhir) || !n) return null;
    if (vAwal <= 0 || vAkhir <= 0) return null;
    return (Math.pow(vAkhir / vAwal, 1 / n) - 1) * 100;
  }

  function rataTambahan(vAwal, vAkhir, n) {
    if (!isNum(vAwal) || !isNum(vAkhir) || !n) return null;
    return (vAkhir - vAwal) / n;
  }

  function proyeksiGeometrik(vBase, lajuPersen, tahun, tahunDasar) {
    if (!isNum(vBase) || !isNum(lajuPersen)) return null;
    return vBase * Math.pow(1 + lajuPersen / 100, tahun - tahunDasar);
  }

  function proporsionalisasi(vals, totalPengendali) {
    const s = vals.reduce((a, v) => a + (isNum(v) ? v : 0), 0);
    if (!s) return vals.map(() => 0);
    return vals.map(v => (isNum(v) ? v / s * totalPengendali : 0));
  }

  const akDariPukTpak = (puk, tpak) =>
    (!isNum(puk) || !isNum(tpak)) ? null : puk * tpak / 100;

  const tpakBalik = (ak, puk) => (!isNum(ak) || !puk) ? null : ak / puk * 100;

  const elastisitas = (lajuPyb, lajuPdrb) =>
    (!isNum(lajuPyb) || !lajuPdrb) ? null : lajuPyb / lajuPdrb;

  function kkLapanganUsaha(pybBase, E, g, tahun, tahunDasar) {
    if (!isNum(pybBase) || !isNum(E) || !isNum(g)) return null;
    return pybBase * Math.pow(1 + (E * g) / 100, tahun - tahunDasar);
  }

  const produktivitas = (pdrbMiliar, kkOrang) =>
    (!isNum(pdrbMiliar) || !kkOrang) ? null : pdrbMiliar / kkOrang * 1000;

  const penganggurTerbuka = (ak, kk) =>
    (!isNum(ak) || !isNum(kk)) ? null : ak - kk;           // boleh negatif

  const tpt = (pt, ak) => (!isNum(pt) || !ak) ? null : pt / ak * 100;
  const tkk = (kk, ak) => (!isNum(kk) || !ak) ? null : kk / ak * 100;
  const selisih = (h, t) => (!isNum(h) || !isNum(t)) ? null : h - t;
  const strukturPersen = (v, tot) => (!isNum(v) || !tot) ? null : v / tot * 100;
  const jumlah = vals => vals.reduce((a, v) => a + (isNum(v) ? v : 0), 0);

  const lajuTahunan = (now, prev) =>
    (!isNum(now) || !prev) ? null : (now - prev) / prev * 100;

  /** R17 Tren linier — sama dengan TREND() Excel: garis kuadrat terkecil atas titik (x, y), dibaca di xBaru. */
  function trenLinier(xs, ys, xBaru) {
    const titik = [];
    (xs || []).forEach((x, i) => { if (isNum(x) && isNum(ys[i])) titik.push([x, ys[i]]); });
    if (titik.length < 2 || !isNum(xBaru)) return null;
    const n = titik.length;
    const mx = titik.reduce((a, p) => a + p[0], 0) / n;
    const my = titik.reduce((a, p) => a + p[1], 0) / n;
    let sxx = 0, sxy = 0;
    titik.forEach(([x, y]) => { sxx += (x - mx) * (x - mx); sxy += (x - mx) * (y - my); });
    if (!sxx) return null;
    return my + (sxy / sxx) * (xBaru - mx);
  }

  /**
   * Laju PDRB dari rentang tren historis (R17): nilai tren tiap tahun proyeksi, lalu laju tahunan
   * terhadap tahun sebelumnya — tahun proyeksi pertama terhadap nilai tahun dasar, sehingga
   * nilai(t) = nilai(t−1) × (1 + g/100) tepat menghasilkan garis tren.
   * @returns {{tren: number[], laju: number[]}} atau null bila titik tren kurang dari dua.
   */
  function lajuTren(tahun, vals, dari, sampai, py, nilaiDasar) {
    const xs = [], ys = [];
    (tahun || []).forEach((y, i) => {
      if (y >= dari && y <= sampai && isNum(vals[i])) { xs.push(y); ys.push(vals[i]); }
    });
    if (xs.length < 2) return null;
    const tren = py.map(y => trenLinier(xs, ys, y));
    const laju = tren.map((v, c) => lajuTahunan(v, c === 0 ? nilaiDasar : tren[c - 1]));
    return { tren, laju };
  }

  /**
   * R18 Crosstab — sama dengan sheet CROSSTAB (Form Aplikasi Pelatihan PTK): tambahan KK menurut
   * status pekerjaan (baris) disilangkan dengan tambahan KK menurut lapangan usaha / pendidikan (kolom).
   *   U(i)      = baris(i); baris bebasPertanian → 0; baris bebasNonPertanian → baris(i) + penyetabil
   *   sel(i, j) = U(i) / ΣU × kolom(j)                       untuk kolom j ≥ 2
   *   sel(i, 1) = baris(i) − Σ_{j≥2} sel(i, j)               kolom pertama = sisa
   * Baris bebasPertanian hanya mengisi kolom pertama; baris bebasNonPertanian tidak mengisi kolom pertama.
   * cek(j) = Σ_i sel(i, j) − kolom(j) adalah sel merah di Excel (idealnya 0).
   * @param {number[]} baris  tambahan KK per status pekerjaan
   * @param {number[]} kolom  tambahan KK per lapangan usaha / pendidikan (kolom pertama = Pertanian / ≤SD)
   * @param {{bebasPertanian?:number, bebasNonPertanian?:number, penyetabil?:number}} [opsi] indeks baris
   * @returns {{sel:(number|null)[][], proporsi:number[], jumlahBaris:number[], jumlahKolom:number[], cek:number[]}|null}
   */
  function crosstab(baris, kolom, opsi) {
    opsi = opsi || {};
    if (!baris || !kolom || !baris.length || kolom.length < 2) return null;
    if (!baris.every(isNum) || !kolom.every(isNum)) return null;
    const iP = opsi.bebasPertanian, iN = opsi.bebasNonPertanian;
    const stab = isNum(opsi.penyetabil) ? opsi.penyetabil : 0;
    const U = baris.map((t, i) => i === iP ? 0 : i === iN ? t + stab : t);
    const sU = U.reduce((a, b) => a + b, 0);
    if (!sU) return null;
    const proporsi = U.map(u => u / sU);
    const sel = baris.map((t, i) => {
      const r = kolom.map((k, j) => (j === 0 || i === iP) ? null : proporsi[i] * k);
      if (i !== iN) r[0] = t - r.reduce((a, v) => a + (v || 0), 0);
      return r;
    });
    const jumlahBaris = sel.map(r => r.reduce((a, v) => a + (v || 0), 0));
    const jumlahKolom = kolom.map((_, j) => sel.reduce((a, r) => a + (r[j] || 0), 0));
    const cek = jumlahKolom.map((s, j) => s - kolom[j]);
    return { sel, proporsi, jumlahBaris, jumlahKolom, cek };
  }

  /**
   * Angka penyetabil yang pas untuk R18: membuat jumlah baris bebasNonPertanian sama dengan
   * tambahannya, sehingga cek kolom pertama = 0 bila Σbaris = Σkolom. Tanpa baris itu → 0.
   */
  function penyetabilCrosstab(baris, kolom, opsi) {
    opsi = opsi || {};
    const iP = opsi.bebasPertanian, iN = opsi.bebasNonPertanian;
    if (!isNum(iN) || !baris || !kolom || !isNum(baris[iN])) return 0;
    const lain = baris.reduce((a, t, i) => a + (i === iP || i === iN || !isNum(t) ? 0 : t), 0);
    const kolomLain = kolom.reduce((a, k, j) => a + (j === 0 || !isNum(k) ? 0 : k), 0);
    const tN = baris[iN];
    if (!(kolomLain - tN)) return 0;
    return tN * lain / (kolomLain - tN) - tN;
  }

  /** Invers R01 — laju yang dibutuhkan agar base mencapai target di tahun t. */
  function lajuYangDibutuhkan(vBase, vTarget, tahun, tahunDasar) {
    const t = tahun - tahunDasar;
    if (!isNum(vBase) || !isNum(vTarget) || t <= 0) return null;
    if (vBase <= 0 || vTarget <= 0) return null;
    return (Math.pow(vTarget / vBase, 1 / t) - 1) * 100;
  }

  /* ── Bantu tabel ──────────────────────────────────────────────── */

  const SKIP = new Set(['jumlah', 'tpak', 'tpt', 'rata-rata', 'total',
                        'pdrb ( miliar )', 'pdrb (miliar)', 'laju pdrb', 'pdrb']);
  const isSkip = lab => SKIP.has(String(lab || '').trim().toLowerCase());
  const norm = s => String(s || '').toLowerCase().replace(/[^a-z0-9]+/g, ' ').trim();
  /** Padanan longgar: buang penomoran depan dan kata wilayah. */
  function normLoose(s) {
    let t = String(s || '').trim().replace(/^[\d/]{1,6}\s*[.)]\s*/, '');
    t = norm(t);
    let k = t.split(' ');
    while (k.length && (k[0] === 'kabupaten' || k[0] === 'kota' || k[0] === 'kab')) k = k.slice(1);
    return k.join(' ');
  }

  /** Ambil tabel historis dari data mentah, dipotong ke rentang hA..hZ. */
  function irisHistoris(src, hA, hZ) {
    if (!src) return null;
    const idx = [];
    const years = [];
    src.years.forEach((y, i) => { if (y >= hA && y <= hZ) { idx.push(i); years.push(y); } });
    if (!years.length) return null;
    return {
      years,
      title: src.title,              // 3 Des: judul sheet ikut, supaya pisahPdrb() bisa mengenali nilai/laju
      rowLabel: src.rowLabel,
      rows: src.rows.filter(r => !isSkip(r.label))
        .map(r => ({ label: r.label, vals: idx.map(i => r.vals[i]) }))
    };
  }

  function tambahJumlah(tbl, label) {
    const inti = tbl.rows.filter(r => !isSkip(r.label));
    tbl.rows = inti.concat([{
      label: label || 'Jumlah', isJumlah: true,
      vals: tbl.years.map((_, c) => jumlah(inti.map(r => r.vals[c])))
    }]);
    return tbl;
  }

  const cari = (tbl, label) => {
    if (!tbl) return null;
    return tbl.rows.find(r => norm(r.label) === norm(label)) ||
           tbl.rows.find(r => normLoose(r.label) === normLoose(label)) || null;
  };
  const barisJumlah = tbl =>
    tbl ? (tbl.rows.find(r => r.isJumlah) || null) : null;

  /**
   * Deret Jumlah yang aman dipakai: tabel yang tidak terbentuk (sumber historis
   * hilang / tahun dasar di luar rentang) dianggap nol, bukan melempar TypeError.
   */
  const jumlahVals = (tbl, n) => {
    const r = barisJumlah(tbl);
    return r ? r.vals : new Array(Math.max(0, n)).fill(0);
  };

  /* ── Proyeksi satu tabel dengan R01 ───────────────────────────── */

  function proyeksiTabel(srcHist, lajuPeta, tahunDasar, py, batas100) {
    if (!srcHist) return null;
    const iBase = srcHist.years.indexOf(tahunDasar);
    if (iBase < 0) return null;
    const rows = srcHist.rows.filter(r => !isSkip(r.label)).map(r => {
      const base = r.vals[iBase];
      const laju = lajuPeta[r.label] || [];
      return {
        label: r.label,
        vals: py.map((y, i) => {
          let v = proyeksiGeometrik(base, laju[i], y, tahunDasar);
          if (v === null) return null;
          if (v < 0) v = 0;
          if (batas100 && v > 100) v = 100;
          return v;
        })
      };
    });
    return { years: py.slice(), rowLabel: srcHist.rowLabel, rows };
  }

  /** Laju bawaan tiap baris = R05 atas rentang historis. */
  function lajuBawaan(srcHist, hA, hZ, nKolom) {
    const out = {};
    if (!srcHist) return out;
    const nk = Math.max(0, Math.floor(nKolom) || 0);   // rentang proyeksi terbalik tidak boleh melempar RangeError
    const ia = srcHist.years.indexOf(hA), iz = srcHist.years.indexOf(hZ);
    const n = hZ - hA;
    srcHist.rows.forEach(r => {
      if (isSkip(r.label)) return;
      const r0 = (ia >= 0 && iz >= 0) ? lajuCAGR(r.vals[ia], r.vals[iz], n) : null;
      out[r.label] = new Array(nk).fill(isNum(r0) ? r0 : 0);
    });
    return out;
  }

  /* ── Orkestrasi ───────────────────────────────────────────────── */

  const PUK_KAR = [['3.A.1', '2.C.1'], ['3.A.2', '2.C.2'], ['3.A.3', '2.C.3'], ['3.A.4', '2.C.4']];
  const TPAK_KAR = [['3.B.1', '2.D.1'], ['3.B.2', '2.D.2'], ['3.B.3', '2.D.3'], ['3.B.4', '2.D.4']];
  const AK_KAR = ['3.C.1', '3.C.2', '3.C.3', '3.C.4'];
  const KK_KAR = [['4.C.1', '2.F.1'], ['4.C.3', '2.F.3'], ['4.C.4', '2.F.4'], ['4.C.2', '2.F.2'],
                  ['4.C.5', '2.F.5'], ['4.C.6', '2.F.6'], ['4.C.7', '2.F.7'], ['4.C.8', '2.F.8']];
  // Pasangan Bab V — SENGAJA tidak sejajar (lihat cek konsistensi no. 5)
  const NERACA = [['5.A.1', '5.A.2', '3.C.1', '4.C.2'],
                  ['5.B.1', '5.B.2', '3.C.2', '4.C.3'],
                  ['5.C.1', '5.C.2', '3.C.3', '4.C.4'],
                  ['5.D.1', '5.D.2', '3.C.4', '4.C.8']];

  /**
   * Jenis tabel PDRB menurut JUDUL sheet-nya: 'laju' (%), 'nilai' (rupiah), atau null bila judul tidak
   * menyebutnya. "Struktur PDRB" (Template) dihitung sebagai nilai, karena app.js mengubahnya menjadi
   * nilai rupiah (struktur × baris "PDRB ( miliar )") sebelum dihitung. 3 Des 2026 (review mentor).
   */
  function jenisPdrb(t) {
    const s = norm(t && t.title);
    if (!s) return null;
    if (/\blaju\b|pertumbuhan/.test(s)) return 'laju';
    if (/\bnilai\b|miliar|milyar|rupiah|\brp\b|struktur/.test(s)) return 'nilai';
    return null;
  }

  /**
   * Pisahkan sheet PDRB nilai (miliar) dan laju (%). Kodenya bisa tertukar antar-format
   * (KUNCI/format resmi: 2.A.1 = nilai; Template: 2.A.2 = nilai).
   *
   * 3 Des 2026 (review mentor 5.3): JUDUL sheet diperiksa lebih dulu, tetapi hanya untuk MEMASTIKAN
   * pilihan besar angka (angka terbesar = nilai), tidak untuk membaliknya. Alasannya, ditemukan saat uji
   * bolak-balik: template resmi selalu menamai 2.A.1 "Laju Pertumbuhan PDRB" dan 2.A.2 "Struktur PDRB",
   * apa pun isinya. Berkas format KUNCI yang diunduh ulang lewat mesin membawa nilai PDRB rupiah di sheet
   * berjudul "Laju". Bila judul dibiarkan menentukan, berkas yang sama bisa dihitung berbeda setelah
   * diunduh lalu diunggah ulang.
   *   dari = 'judul'   → judul sheet sejalan dengan besar angkanya (pengenalan pasti, tanpa peringatan)
   *   dari = 'besaran' → judul tidak ada / tidak menentukan / bertentangan → tebakan besar angka;
   *                      app.js memberi peringatan.
   * Hasil pemilihan SAMA dengan aturan sebelum 3 Des untuk semua berkas.
   * @returns {{nilai:object, laju:object, dari:'judul'|'besaran'}}
   */
  function pisahPdrb(raw, kodeA, kodeB) {
    const a = raw[kodeA || '2.A.1'], b = raw[kodeB || '2.A.2'];
    const skala = t => {
      if (!t) return 0;
      let m = 0;
      t.rows.forEach(r => r.vals.forEach(v => { if (isNum(v)) m = Math.max(m, Math.abs(v)); }));
      return m;
    };
    const hasil = skala(a) >= skala(b) ? { nilai: a, laju: b } : { nilai: b, laju: a };
    const jn = hasil.nilai ? jenisPdrb(hasil.nilai) : null, jl = hasil.laju ? jenisPdrb(hasil.laju) : null;
    // Judul "sejalan": setiap tabel yang ada berjudul sesuai perannya, dan laju PDRB wajar (< 100%).
    const sejalan = (hasil.nilai ? jn === 'nilai' : true) && (hasil.laju ? jl === 'laju' : true) &&
      (!hasil.laju || skala(hasil.laju) < 100) && !!(hasil.nilai || hasil.laju);
    hasil.dari = sejalan ? 'judul' : 'besaran';
    return hasil;
  }

  /**
   * Hitung seluruh tabel.
   * @param raw  {kode: {years, rows, rowLabel}}
   * @param P    {thDasar, hA, hZ, pA, pZ, laju:{kode:{baris:[6]}}, elas:{baris:[6]}, gpdrb:{baris:[6]}}
   * @param target {namaIndikator: [6]}
   */
  function hitung(raw, P, target) {
    const C = {};
    const py = []; for (let y = P.pA; y <= P.pZ; y++) py.push(y);
    const nK = py.length;
    const td = P.thDasar;
    const L = kode => (P.laju && P.laju[kode]) || {};

    /* — BAB II : historis — */
    Object.keys(raw).forEach(k => {
      if (k.startsWith('2.')) {
        const t = irisHistoris(raw[k], P.hA, P.hZ);
        if (t) C[k] = Object.assign(t, { status: 'input' });
      }
    });

    const pdrb = pisahPdrb(C);

    // 2.E.x  AK historis = PUK × TPAK / 100
    [['2.E.1', '2.C.1', '2.D.1'], ['2.E.2', '2.C.2', '2.D.2'],
     ['2.E.3', '2.C.3', '2.D.3'], ['2.E.4', '2.C.4', '2.D.4']].forEach(([k, cp, ct]) => {
      const p = C[cp], t = C[ct]; if (!p || !t) return;
      const rows = p.rows.filter(r => !isSkip(r.label)).map(rp => {
        const rt = cari(t, rp.label);
        return {
          label: rp.label,
          vals: p.years.map((y, i) => {
            const j = t.years.indexOf(y);
            return akDariPukTpak(rp.vals[i], (rt && j >= 0) ? rt.vals[j] : null);
          })
        };
      });
      C[k] = tambahJumlah({ years: p.years.slice(), rowLabel: p.rowLabel, rows, status: 'calc' });
    });

    // 2.G.x  Penganggur historis = AK − PYB ; TPT historis
    [['2.G.1', '2.G.2', '2.E.1', '2.F.2'], ['2.G.3', '2.G.4', '2.E.2', '2.F.3'],
     ['2.G.5', '2.G.6', '2.E.3', '2.F.4'], ['2.G.7', '2.G.8', '2.E.4', '2.F.8']]
      .forEach(([kp, kt, kak, kpyb]) => {
        const a = C[kak], b = C[kpyb]; if (!a || !b) return;
        const rows = a.rows.filter(r => !isSkip(r.label)).map(ra => {
          const rb = cari(b, ra.label);
          return {
            label: ra.label,
            vals: a.years.map((y, i) => {
              const j = b.years.indexOf(y);
              return penganggurTerbuka(ra.vals[i], (rb && j >= 0) ? rb.vals[j] : null);
            })
          };
        });
        C[kp] = tambahJumlah({ years: a.years.slice(), rowLabel: a.rowLabel, rows, status: 'calc' });
        const jp = barisJumlah(C[kp]), ja = barisJumlah(a);
        const rowsT = C[kp].rows.filter(r => !r.isJumlah).map(r => {
          const ra = cari(a, r.label);
          return { label: r.label, vals: r.vals.map((v, i) => tpt(v, ra ? ra.vals[i] : null)) };
        });
        rowsT.push({ label: 'TPT', isJumlah: true,
          vals: jp.vals.map((v, i) => tpt(v, ja ? ja.vals[i] : null)) });
        C[kt] = { years: a.years.slice(), rowLabel: a.rowLabel, rows: rowsT, status: 'calc', persen: true };
      });

    // 2.H.1  Produktivitas historis = PDRB / PYB × 1000
    if (pdrb.nilai && C['2.F.1']) {
      const pv = pdrb.nilai, kk = C['2.F.1'];
      const rows = pv.rows.filter(r => !isSkip(r.label)).map(rp => {
        const rk = cari(kk, rp.label);
        return {
          label: rp.label,
          vals: pv.years.map((y, i) => {
            const j = kk.years.indexOf(y);
            return produktivitas(rp.vals[i], (rk && j >= 0) ? rk.vals[j] : null);
          })
        };
      });
      const jp = pv.rows.find(r => isSkip(r.label)) ||
        { vals: pv.years.map((_, c) => jumlah(pv.rows.map(r => r.vals[c]))) };
      const jk = barisJumlah(kk) || { vals: kk.years.map((_, c) => jumlah(kk.rows.map(r => r.vals[c]))) };
      rows.push({ label: 'Rata-rata', isJumlah: true,
        vals: pv.years.map((y, i) => produktivitas(jp.vals[i], jk.vals[kk.years.indexOf(y)])) });
      C['2.H.1'] = { years: pv.years.slice(), rowLabel: pv.rowLabel, rows, status: 'calc' };
    }

    /* — BAB III : persediaan — */

    // ① PUK pengendali
    C['3.A.1'] = tambahJumlah(Object.assign(
      proyeksiTabel(C['2.C.1'], L('3.A.1'), td, py, false) ||
      { years: py.slice(), rows: [] }, { status: 'proj' }));
    const pukTot = jumlahVals(C['3.A.1'], nK);

    // ②⑦ PUK karakteristik lain — mandiri lalu R02
    PUK_KAR.slice(1).forEach(([kode, src]) => {
      const m = proyeksiTabel(C[src], L(kode), td, py, false);
      if (!m) { C[kode] = { years: py.slice(), rows: [], status: 'proj' }; return; }
      const mandiri = m.rows.map(r => r.vals.slice());
      const rows = m.rows.map((r, i) => ({ label: r.label, vals: r.vals.slice(), mandiri: mandiri[i] }));
      py.forEach((_, c) => {
        const norm2 = proporsionalisasi(rows.map(r => r.mandiri[c]), pukTot[c]);
        rows.forEach((r, i) => { r.vals[c] = norm2[i]; });
      });
      C[kode] = tambahJumlah({ years: py.slice(), rowLabel: m.rowLabel, rows, status: 'proj', antara: true });
    });

    // ③④ TPAK sementara
    const tpakSementara = {};
    TPAK_KAR.forEach(([kode, src]) => {
      tpakSementara[kode] = proyeksiTabel(C[src], L(kode), td, py, true);
    });

    // ⑤⑥⑦ AK
    AK_KAR.forEach((kode, idx) => {
      const pukKode = PUK_KAR[idx][0], tpKode = TPAK_KAR[idx][0];
      const puk = C[pukKode], tps = tpakSementara[tpKode];
      if (!puk || !tps) { C[kode] = { years: py.slice(), rows: [], status: 'proj' }; return; }
      const rows = puk.rows.filter(r => !r.isJumlah).map(rp => {
        const rt = cari(tps, rp.label);
        return {
          label: rp.label,
          mandiri: py.map((_, c) => akDariPukTpak(rp.vals[c], rt ? rt.vals[c] : null)),
          vals: []
        };
      });
      rows.forEach(r => { r.vals = r.mandiri.slice(); });
      if (idx > 0) {                                   // pita B–D diratakan
        const akTot = jumlahVals(C['3.C.1'], nK);
        py.forEach((_, c) => {
          const n2 = proporsionalisasi(rows.map(r => r.mandiri[c]), akTot[c]);
          rows.forEach((r, i) => { r.vals[c] = n2[i]; });
        });
      }
      C[kode] = tambahJumlah({ years: py.slice(), rowLabel: puk.rowLabel, rows, status: 'proj' });
    });

    // ⑧ TPAK akhir = AK ÷ PUK × 100
    const akTotJml = jumlahVals(C['3.C.1'], nK);
    TPAK_KAR.forEach(([kode], idx) => {
      const puk = C[PUK_KAR[idx][0]], ak = C[AK_KAR[idx]];
      const sem = tpakSementara[kode];
      const rows = (ak ? ak.rows.filter(r => !r.isJumlah) : []).map(ra => {
        const rp = cari(puk, ra.label);
        const rs = cari(sem, ra.label);
        return {
          label: ra.label,
          mandiri: rs ? rs.vals.slice() : null,
          vals: ra.vals.map((v, c) => tpakBalik(v, rp ? rp.vals[c] : null))
        };
      });
      rows.push({
        label: 'TPAK', isJumlah: true,
        vals: py.map((_, c) => tpakBalik(akTotJml[c], pukTot[c]))
      });
      C[kode] = { years: py.slice(), rowLabel: puk ? puk.rowLabel : '', rows, status: 'proj', persen: true };
    });

    /* — BAB IV : kebutuhan — */

    // 4.A — laju PDRB proyeksi (isian) dan nilai PDRB proyeksi
    if (pdrb.nilai) {
      const iBase = pdrb.nilai.years.indexOf(td);
      const gmap = P.gpdrb || {};
      const rowsLaju = pdrb.nilai.rows.filter(r => !isSkip(r.label)).map(r => ({
        label: r.label, vals: (gmap[r.label] || new Array(nK).fill(0)).slice()
      }));
      const rowsNilai = pdrb.nilai.rows.filter(r => !isSkip(r.label)).map(r => {
        const g = gmap[r.label] || new Array(nK).fill(0);
        const base = iBase >= 0 ? r.vals[iBase] : null;
        const vals = []; let prev = base;
        py.forEach((_, c) => {
          const v = (isNum(prev) && isNum(g[c])) ? prev * (1 + g[c] / 100) : null;
          vals.push(v); prev = v;
        });
        return { label: r.label, vals };
      });
      C['4.A.2'] = tambahJumlah({ years: py.slice(), rowLabel: pdrb.nilai.rowLabel, rows: rowsNilai, status: 'proj' });
      const nJml = jumlahVals(C['4.A.2'], nK);
      const iB = pdrb.nilai.years.indexOf(td);
      const totBase = jumlah(pdrb.nilai.rows.filter(r => !isSkip(r.label)).map(r => r.vals[iB]));
      rowsLaju.push({ label: 'Laju PDRB', isJumlah: true,
        vals: nJml.map((v, c) => lajuTahunan(v, c === 0 ? totBase : nJml[c - 1])) });
      C['4.A.1'] = { years: py.slice(), rowLabel: pdrb.nilai.rowLabel, rows: rowsLaju, status: 'proj', persen: true };
    }

    // Elastisitas historis
    if (pdrb.nilai && C['2.F.1']) {
      const n = P.hZ - P.hA;
      const ia = C['2.F.1'].years.indexOf(P.hA), iz = C['2.F.1'].years.indexOf(P.hZ);
      const ja = pdrb.nilai.years.indexOf(P.hA), jz = pdrb.nilai.years.indexOf(P.hZ);
      C['_ELAS_HIST'] = {
        years: [P.hA, P.hZ], rowLabel: 'Lapangan Usaha',
        rows: C['2.F.1'].rows.filter(r => !isSkip(r.label)).map(r => {
          const rp = cari(pdrb.nilai, r.label);
          const Rl = lajuCAGR(r.vals[ia], r.vals[iz], n);
          const Ry = rp ? lajuCAGR(rp.vals[ja], rp.vals[jz], n) : null;
          return { label: r.label, Rl, Ry, E: elastisitas(Rl, Ry) };
        })
      };
    }

    // 4.C.1 — KK lapangan usaha lewat elastisitas × laju PDRB
    {
      const src = C['2.F.1'];
      const iBase = src ? src.years.indexOf(td) : -1;
      const gmap = P.gpdrb || {}, emap = P.elas || {};
      const rows = (src ? src.rows.filter(r => !isSkip(r.label)) : []).map(r => {
        const base = iBase >= 0 ? r.vals[iBase] : null;
        const E = emap[r.label] || new Array(nK).fill(0);
        const g = gmap[r.label] || new Array(nK).fill(0);
        return { label: r.label, vals: py.map((y, c) => kkLapanganUsaha(base, E[c], g[c], y, td)) };
      });
      C['4.C.1'] = tambahJumlah({ years: py.slice(), rowLabel: src ? src.rowLabel : '', rows, status: 'proj' });
    }
    const kkTot = jumlahVals(C['4.C.1'], nK);

    // 4.C.2–4.C.8 — R01 mandiri lalu R02 ke total lapangan usaha
    KK_KAR.slice(1).forEach(([kode, src]) => {
      const m = proyeksiTabel(C[src], L(kode), td, py, false);
      if (!m) { C[kode] = { years: py.slice(), rows: [], status: 'proj' }; return; }
      const rows = m.rows.map(r => ({ label: r.label, mandiri: r.vals.slice(), vals: r.vals.slice() }));
      py.forEach((_, c) => {
        const n2 = proporsionalisasi(rows.map(r => r.mandiri[c]), kkTot[c]);
        rows.forEach((r, i) => { r.vals[c] = n2[i]; });
      });
      C[kode] = tambahJumlah({ years: py.slice(), rowLabel: m.rowLabel, rows, status: 'proj' });
    });

    // 4.D.1 — Produktivitas = PDRB / KK × 1000
    if (C['4.A.2'] && C['4.C.1']) {
      const pv = C['4.A.2'], kk = C['4.C.1'];
      const rows = pv.rows.filter(r => !r.isJumlah).map(rp => {
        const rk = cari(kk, rp.label);
        return { label: rp.label, vals: rp.vals.map((v, c) => produktivitas(v, rk ? rk.vals[c] : null)) };
      });
      const jp = jumlahVals(pv, nK), jk = jumlahVals(kk, nK);
      rows.push({ label: 'Rata-rata', isJumlah: true, vals: jp.map((v, c) => produktivitas(v, jk[c])) });
      C['4.D.1'] = { years: py.slice(), rowLabel: pv.rowLabel, rows, status: 'proj' };
    }

    /* — BAB V : neraca — */
    NERACA.forEach(([kPt, kTpt, kAk, kKk]) => {
      const ak = C[kAk], kk = C[kKk];
      if (!ak || !kk) return;
      const rows = ak.rows.filter(r => !r.isJumlah).map(ra => {
        const rk = cari(kk, ra.label);
        return { label: ra.label, vals: ra.vals.map((v, c) => penganggurTerbuka(v, rk ? rk.vals[c] : null)) };
      });
      C[kPt] = tambahJumlah({ years: py.slice(), rowLabel: ak.rowLabel, rows, status: 'proj' });
      const jp = jumlahVals(C[kPt], nK), ja = jumlahVals(ak, nK);
      const rowsT = C[kPt].rows.filter(r => !r.isJumlah).map(r => {
        const ra = cari(ak, r.label);
        return { label: r.label, vals: r.vals.map((v, c) => tpt(v, ra ? ra.vals[c] : null)) };
      });
      rowsT.push({ label: 'TPT', isJumlah: true, vals: jp.map((v, c) => tpt(v, ja[c])) });
      C[kTpt] = { years: py.slice(), rowLabel: ak.rowLabel, rows: rowsT, status: 'proj', persen: true };
    });

    /* — Neraca ringkas untuk papan atas — */
    C['_NERACA'] = py.map((y, c) => {
      const ak = akTotJml[c], kk = kkTot[c], pt = penganggurTerbuka(ak, kk);
      return { tahun: y, puk: pukTot[c], ak, kk, pt, tpt: tpt(pt, ak), tkk: tkk(kk, ak),
               tpak: tpakBalik(ak, pukTot[c]) };
    });

    /* — Target & selisih pada pita pengendali — */
    C['_TARGET'] = {};
    if (target) {
      const peta = {
        '3.A.1': 'Penduduk Usia Kerja (PUK)',
        '3.B.1': 'Tingkat Partisipasi Angkatan Kerja (TPAK)',
        '3.C.1': 'Angkatan Kerja (AK)',
        '4.C.1': 'Kesempatan Kerja (KK)',
        '5.A.1': 'Penganggur Terbuka (PT)',
        '5.A.2': 'Tingkat Penganggur Terbuka (TPT)'
      };
      Object.keys(peta).forEach(kode => {
        const tg = target[peta[kode]];
        if (!tg) return;
        const jml = barisJumlah(C[kode]);
        if (!jml) return;
        C['_TARGET'][kode] = {
          nama: peta[kode], target: tg,
          hasil: jml.vals.slice(),
          selisih: jml.vals.map((v, c) => selisih(v, tg[c]))
        };
      });
    }

    return C;
  }

  /* ── Dua belas cek konsistensi (no. 1–10, 12, 13; nomor 11 tidak dipakai) ── */
  // 3 Des 2026 (review mentor): komentar lama menyebut "tiga belas", padahal isinya 12 cek.
  // Penomoran dipertahankan (12 & 13) supaya sama dengan laporan dan dokumen yang sudah beredar.

  function cekKonsistensi(C) {
    const hasil = [];
    const maks = arr => arr.reduce((m, v) => Math.max(m, Math.abs(isNum(v) ? v : 0)), 0);
    const add = (no, nama, w, tol, cat) =>
      hasil.push({ no, nama, w, tol, lulus: isNum(w) && w <= tol, cat: cat || '' });

    // 1  AK = PUK × TPAK ÷ 100
    let d = [];
    [['3.A.1', '3.B.1', '3.C.1'], ['3.A.2', '3.B.2', '3.C.2'],
     ['3.A.3', '3.B.3', '3.C.3'], ['3.A.4', '3.B.4', '3.C.4']].forEach(([kp, kt, ka]) => {
      const p = C[kp], t = C[kt], a = C[ka]; if (!p || !t || !a) return;
      a.rows.filter(r => !r.isJumlah).forEach(ra => {
        const rp = cari(p, ra.label), rt = cari(t, ra.label);
        if (!rp || !rt) return;
        ra.vals.forEach((v, c) => d.push(v - akDariPukTpak(rp.vals[c], rt.vals[c])));
      });
    });
    add(1, 'AK = PUK × TPAK ÷ 100', maks(d), 5, 'orang');

    // 2  PT historis = AK − PYB
    d = [];
    if (C['2.E.1'] && C['2.F.2'] && C['2.G.1']) {
      C['2.G.1'].rows.filter(r => !r.isJumlah).forEach(rg => {
        const ra = cari(C['2.E.1'], rg.label), rb = cari(C['2.F.2'], rg.label);
        if (!ra || !rb) return;
        rg.vals.forEach((v, c) => d.push(v - (ra.vals[c] - rb.vals[c])));
      });
    }
    add(2, 'PT historis = AK − PYB', maks(d), 1e-6);

    // 3  TPT = PT ÷ AK × 100
    d = [];
    if (C['2.G.2'] && C['2.G.1'] && C['2.E.1']) {
      C['2.G.2'].rows.filter(r => !r.isJumlah).forEach(rt => {
        const rp = cari(C['2.G.1'], rt.label), ra = cari(C['2.E.1'], rt.label);
        if (!rp || !ra) return;
        rt.vals.forEach((v, c) => d.push((v || 0) - (tpt(rp.vals[c], ra.vals[c]) || 0)));
      });
    }
    add(3, 'TPT = PT ÷ AK × 100', maks(d), 1e-9);

    // 4  Σ4.C.1 = … = Σ4.C.8
    // Karakteristik yang sama sekali tidak berisi baris (mis. Kabupaten/Kota pada data
    // kota tunggal) dilewati — sama seperti cek 7: tidak ada yang bisa diadu, bukan berarti salah.
    const kodeKK = ['4.C.1', '4.C.2', '4.C.3', '4.C.4', '4.C.5', '4.C.6', '4.C.7', '4.C.8'];
    const terisi = kodeKK.filter(k => C[k] && C[k].rows.some(r => !r.isJumlah));
    const totals = terisi.map(k => barisJumlah(C[k])).filter(Boolean).map(r => r.vals);
    d = [];
    if (totals.length) totals.forEach(v => v.forEach((x, c) => d.push(x - totals[0][c])));
    const nKosong = kodeKK.length - terisi.length;
    add(4, 'Σ4.C.1 = Σ4.C.2 = … = Σ4.C.8', maks(d), 1,
        `${terisi.length} karakteristik diuji` + (nKosong ? ` · ${nKosong} tak berisi data, dilewati` : ''));

    // 5  5.X.1 = 3.C.X − 4.C.X
    d = [];
    NERACA.forEach(([kPt, , kAk, kKk]) => {
      const p = C[kPt], a = C[kAk], k = C[kKk]; if (!p || !a || !k) return;
      p.rows.filter(r => !r.isJumlah).forEach(rp => {
        const ra = cari(a, rp.label), rk = cari(k, rp.label);
        if (!ra || !rk) return;
        rp.vals.forEach((v, c) => d.push(v - (ra.vals[c] - rk.vals[c])));
      });
    });
    add(5, '5.X.1 = 3.C.X − 4.C.X (pasangan silang)', maks(d), 1,
      '3.C.1↔4.C.2 · 3.C.2↔4.C.3 · 3.C.3↔4.C.4 · 3.C.4↔4.C.8');

    // 6  5.X.2 = 5.X.1 ÷ 3.C.X × 100
    d = [];
    NERACA.forEach(([kPt, kTpt, kAk]) => {
      const p = C[kPt], t = C[kTpt], a = C[kAk]; if (!p || !t || !a) return;
      t.rows.filter(r => !r.isJumlah).forEach(rt => {
        const rp = cari(p, rt.label), ra = cari(a, rt.label);
        if (!rp || !ra) return;
        rt.vals.forEach((v, c) => d.push((v || 0) - (tpt(rp.vals[c], ra.vals[c]) || 0)));
      });
    });
    add(6, '5.X.2 = 5.X.1 ÷ 3.C.X × 100', maks(d), 1e-9);

    // 7  TPAK total = ΣAK ÷ ΣPUK
    d = [];
    ['1', '2', '3', '4'].forEach(i => {
      const t = C['3.B.' + i], a = barisJumlah(C['3.C.' + i]), p = barisJumlah(C['3.A.' + i]);
      const agg = t ? t.rows.find(r => r.isJumlah) : null;
      if (!agg || !a || !p) return;
      agg.vals.forEach((v, c) => {
        if (!p.vals[c]) return;   // karakteristik ini tidak berisi data (mis. kab/kota kosong) — tak bisa diuji
        d.push((v || 0) - (tpakBalik(a.vals[c], p.vals[c]) || 0));
      });
    });
    add(7, 'TPAK total = ΣAK ÷ ΣPUK × 100 (bukan SUM)', maks(d), 1e-9);

    // 8  Elastisitas negatif dibiarkan
    const eh = C['_ELAS_HIST'];
    const neg = eh ? eh.rows.filter(r => isNum(r.E) && r.E < 0).length : 0;
    add(8, 'Elastisitas negatif tidak dipaksa positif', 0, 1e-9, `${neg} sektor bernilai negatif`);

    // 9  KK boleh < PYB historis
    let turun = 0;
    if (C['4.C.1'] && C['2.F.1']) {
      C['4.C.1'].rows.filter(r => !r.isJumlah).forEach(r => {
        const rh = cari(C['2.F.1'], r.label);
        if (rh && isNum(r.vals[r.vals.length - 1]) && isNum(rh.vals[rh.vals.length - 1])
            && r.vals[r.vals.length - 1] < rh.vals[rh.vals.length - 1]) turun++;
      });
    }
    add(9, 'KK boleh lebih kecil dari PYB historis', 0, 1e-9, `${turun} sektor menyusut`);

    // 10 data historis ≥ 4 tahun
    const nH = C['2.C.1'] ? C['2.C.1'].years.length : 0;
    add(10, 'Data historis minimal 4 tahun', nH >= 4 ? 0 : 99, 1e-9, `n = ${nH} tahun`);

    // 12 Σ proporsi = 1
    d = [];
    ['4.C.2', '4.C.3', '4.C.4', '4.C.5', '4.C.6', '4.C.7', '4.C.8'].forEach(k => {
      const t = C[k]; if (!t) return;
      const j = barisJumlah(t); if (!j) return;
      j.vals.forEach((tot, c) => {
        if (!tot) return;
        d.push(jumlah(t.rows.filter(r => !r.isJumlah).map(r => r.vals[c])) / tot - 1);
      });
    });
    add(12, 'Σ proporsi = 1', maks(d), 1e-12);

    // 13 TKK + TPT = 100
    d = (C['_NERACA'] || []).map(n => (n.tkk || 0) + (n.tpt || 0) - 100);
    add(13, 'TKK + TPT = 100', maks(d), 1e-9);

    return hasil;
  }

  /* ── Perbandingan dengan angka Excel ──────────────────────────── */

  function bandingExcel(C, excelRaw, pA, pZ) {
    const out = [];
    Object.keys(excelRaw).forEach(kode => {
      if (!/^[345]\./.test(kode)) return;
      const mine = C[kode], theirs = excelRaw[kode];
      if (!mine || !theirs) return;
      let worst = 0, n = 0, ok = true;
      const AGG = new Set(['jumlah', 'tpak', 'tpt', 'rata rata', 'total']);
      // 3 Des (review mentor): label agregat berekor juga dikenali, mis. "Rata-rata Produktivitas TK"
      // di Excel = "Rata-rata" di mesin (dulu 4.D.1 tercatat BEDA hanya karena label ini).
      const agregat = s => AGG.has(s) || /^(jumlah|total|rata rata)\b/.test(s);
      const cocokLabel = (a, b) => {
        const na = norm(a), nb = norm(b);
        if (na === nb) return true;
        if (agregat(na) && agregat(nb)) return true;
        return normLoose(a) === normLoose(b);
      };
      theirs.rows.forEach(rt => {
        const rm = mine.rows.find(r => cocokLabel(r.label, rt.label));
        if (!rm) { ok = false; return; }
        theirs.years.forEach((y, i) => {
          if (y < pA || y > pZ) return;
          const c = mine.years.indexOf(y);
          if (c < 0) return;
          const a = rm.vals[c], b = rt.vals[i];
          if (!isNum(a) || !isNum(b)) return;
          n++; worst = Math.max(worst, Math.abs(a - b));
        });
      });
      if (n) out.push({ kode, n, worst, cocok: ok && worst <= (mine.persen ? 1e-7 : 1e-4) });
    });
    out.sort((a, b) => a.kode.localeCompare(b.kode));
    return out;
  }

  return {
    lajuCAGR, rataTambahan, proyeksiGeometrik, proporsionalisasi, akDariPukTpak,
    tpakBalik, elastisitas, kkLapanganUsaha, produktivitas, penganggurTerbuka,
    tpt, tkk, selisih, strukturPersen, jumlah, lajuTahunan, lajuYangDibutuhkan, trenLinier, lajuTren,
    crosstab, penyetabilCrosstab,
    irisHistoris, lajuBawaan, hitung, cekKonsistensi, bandingExcel, pisahPdrb, jenisPdrb,
    cari, barisJumlah, isSkip, norm, normLoose, isNum,
    PUK_KAR, TPAK_KAR, AK_KAR, KK_KAR, NERACA
  };
})();
