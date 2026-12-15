/* ═══════════════════════════════════════════════════════════════════
   unduh-template.js — Unduh template Excel & Unduh Data
   Hanya tampilan/keluaran: tidak ada rumus RTK di berkas ini, dan tidak ada
   angka yang dihitung ulang. Angka yang ditulis ke berkas unduhan diambil
   apa adanya dari keadaan mesin (EXCEL, C, P, TARGET) yang dibentuk app.js
   dan engine.js.

   Bentuk berkas mengikuti Template RTK Makro (Daftar Isi, Setting, Target,
   tabel 2.x–5.x, sheet Adj-…). Template kosongnya (window.RTK_TEMPLATE_XLSX,
   di template-rtk-makro.js) sudah bersih dari komentar sel, catatan kerja,
   dan angka. Unduh Data mengisi template itu dengan menyunting XML tiap
   sheet secara langsung — gaya sel, lebar kolom, tautan "Lihat ▶" /
   "◀ Daftar Isi", dan rumus Jumlah tetap utuh. Berkasnya bisa diunggah
   ulang ke mesin (dibaca bacaFormatTemplate di app.js).

   Membutuhkan JSZip (dimuat dari CDN di index.html).
   ═══════════════════════════════════════════════════════════════════ */
'use strict';

/* ── 1. Model XML sheet ───────────────────────────────────────────── */

/** 'A' → 0, 'AB' → 27 */
function kolomKeIndeks(h) {
  let n = 0;
  for (let i = 0; i < h.length; i++) n = n * 26 + (h.charCodeAt(i) - 64);
  return n - 1;
}
/** 0 → 'A', 27 → 'AB' */
function indeksKeKolom(i) {
  let s = '';
  for (i = i + 1; i > 0; i = Math.floor((i - 1) / 26)) s = String.fromCharCode(65 + ((i - 1) % 26)) + s;
  return s;
}
const escXml = s => String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
const unescXml = s => String(s).replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/&quot;/g, '"')
  .replace(/&apos;/g, "'").replace(/&#(\d+);/g, (_, d) => String.fromCharCode(+d)).replace(/&amp;/g, '&');

function uraiAtribut(s) {
  const a = {};
  String(s || '').replace(/([\w:]+)="([^"]*)"/g, (_, k, v) => { a[k] = v; return ''; });
  return a;
}
function susunAtribut(a, urutan) {
  const kunci = urutan.filter(k => k in a).concat(Object.keys(a).filter(k => urutan.indexOf(k) < 0));
  return kunci.map(k => ' ' + k + '="' + a[k] + '"').join('');
}

/**
 * Mengurai XML satu sheet menjadi { kepala, ekor, baris: Map<nomorBaris, {atr, sel: Map<kolom, {atr, isi}>}> }.
 * Bagian di luar <sheetData> disimpan apa adanya.
 */
function uraiLembar(xml) {
  const m = /<sheetData\s*\/>|<sheetData>([\s\S]*?)<\/sheetData>/.exec(xml);
  if (!m) throw new Error('sheetData tidak ditemukan');
  const lembar = { kepala: xml.slice(0, m.index), ekor: xml.slice(m.index + m[0].length), baris: new Map() };
  const reRow = /<row\b([^>]*?)(?:\/>|>([\s\S]*?)<\/row>)/g;
  let rr;
  while ((rr = reRow.exec(m[1] || ''))) {
    const atr = uraiAtribut(rr[1]);
    const sel = new Map();
    const reC = /<c\b([^>]*?)(?:\/>|>([\s\S]*?)<\/c>)/g;
    let cc;
    while ((cc = reC.exec(rr[2] || ''))) {
      const ca = uraiAtribut(cc[1]);
      const k = kolomKeIndeks(/^[A-Z]+/.exec(ca.r)[0]);
      sel.set(k, { atr: ca, isi: cc[2] || '' });
    }
    lembar.baris.set(+atr.r, { atr, sel });
  }
  return lembar;
}

/** Menyusun kembali XML sheet; nomor baris/sel & dimensi mengikuti isi terbaru. */
function susunLembar(lembar) {
  const nomor = Array.from(lembar.baris.keys()).sort((a, b) => a - b);
  let maxR = 1, maxC = 0;
  const isi = nomor.map(r => {
    const b = lembar.baris.get(r);
    const atr = Object.assign({}, b.atr, { r: String(r) });
    delete atr.spans;                        // opsional; dihapus supaya tidak bertentangan dengan isi baru
    const kol = Array.from(b.sel.keys()).sort((a, c) => a - c);
    if (kol.length) { maxR = Math.max(maxR, r); maxC = Math.max(maxC, kol[kol.length - 1]); }
    const sel = kol.map(k => {
      const c = b.sel.get(k);
      const ca = Object.assign({}, c.atr, { r: indeksKeKolom(k) + r });
      return '<c' + susunAtribut(ca, ['r', 's', 't']) + (c.isi ? '>' + c.isi + '</c>' : '/>');
    }).join('');
    return '<row' + susunAtribut(atr, ['r']) + (sel ? '>' + sel + '</row>' : '/>');
  }).join('');
  const dim = 'A1:' + indeksKeKolom(maxC) + maxR;
  const kepala = lembar.kepala.replace(/<dimension ref="[^"]*"\/>/, '<dimension ref="' + dim + '"/>');
  return kepala + (isi ? '<sheetData>' + isi + '</sheetData>' : '<sheetData/>') + lembar.ekor;
}

/** Daftar teks shared strings (indeks → teks polos). */
function bacaSharedStrings(xml) {
  const out = [];
  const reSi = /<si>([\s\S]*?)<\/si>/g;
  let m;
  while ((m = reSi.exec(xml || ''))) {
    const teks = [];
    m[1].replace(/<rPh\b[\s\S]*?<\/rPh>/g, '').replace(/<t(?:\s[^>]*)?>([\s\S]*?)<\/t>/g, (_, t) => { teks.push(unescXml(t)); return ''; });
    out.push(teks.join(''));
  }
  return out;
}

/** Nilai sebuah sel: angka, teks, atau null. */
function nilaiSel(c, ss) {
  if (!c || !c.isi) return null;
  const t = c.atr.t;
  if (t === 's') { const v = /<v>([\s\S]*?)<\/v>/.exec(c.isi); return v ? (ss[+v[1]] != null ? ss[+v[1]] : null) : null; }
  if (t === 'inlineStr') { const v = /<t(?:\s[^>]*)?>([\s\S]*?)<\/t>/.exec(c.isi); return v ? unescXml(v[1]) : null; }
  if (t === 'str') { const v = /<v>([\s\S]*?)<\/v>/.exec(c.isi); return v ? unescXml(v[1]) : null; }
  const v = /<v>([\s\S]*?)<\/v>/.exec(c.isi);
  return v ? (isFinite(+v[1]) ? +v[1] : v[1]) : null;
}

const salinSel = c => ({ atr: Object.assign({}, c.atr), isi: c.isi });
const selGaya = c => ({ atr: c && c.atr.s ? { s: c.atr.s } : {}, isi: '' });   // gaya saja, tanpa isi

function setKosong(c) { delete c.atr.t; c.isi = ''; }
function setAngka(c, v) { delete c.atr.t; c.isi = '<v>' + v + '</v>'; }
function setTeks(c, s) { c.atr.t = 'inlineStr'; c.isi = '<is><t xml:space="preserve">' + escXml(s) + '</t></is>'; }
function setRumus(c, f, v) { delete c.atr.t; c.isi = '<f>' + escXml(f) + '</f>' + (typeof v === 'number' && isFinite(v) ? '<v>' + v + '</v>' : ''); }
/** Isi sel dari nilai JS: angka, teks, atau kosong. */
function setNilai(c, v) {
  if (typeof v === 'number' && isFinite(v)) setAngka(c, v);
  else if (v !== null && v !== undefined && String(v).trim() !== '') setTeks(c, String(v));
  else setKosong(c);
}
const adaRumus = c => !!(c && /<f[\s>\/]/.test(c.isi));

/** Ambil/buat sel pada baris & kolom (baris dibuat bila belum ada). */
function selDi(lembar, r, k) {
  let b = lembar.baris.get(r);
  if (!b) { b = { atr: { r: String(r) }, sel: new Map() }; lembar.baris.set(r, b); }
  let c = b.sel.get(k);
  if (!c) { c = { atr: {}, isi: '' }; b.sel.set(k, c); }
  return c;
}

/** Teks label baris (kolom A) di template. */
const labelBaris = (lembar, r, ss) => {
  const b = lembar.baris.get(r);
  const v = b ? nilaiSel(b.sel.get(0), ss) : null;
  return v === null ? '' : String(v).trim();
};

/**
 * Baris jumlah/rata-rata (bukan baris data): label yang dilewati engine (RTK.isSkip),
 * ditambah label baris total yang dipakai Template RTK Makro sendiri.
 */
function barisJumlah(label) {
  const t = String(label || '').trim();
  if (/^(perkiraan )?laju pertumbuhan$|^produktivitas( jumlah)?$/i.test(t)) return true;
  if (typeof RTK !== 'undefined' && RTK && typeof RTK.isSkip === 'function') return RTK.isSkip(t);
  return /^(jumlah|total|tpak|tpt|rata-rata|laju pdrb|pdrb)/i.test(t);
}

/* ── 2. Menulis isi ke sheet ──────────────────────────────────────── */

/**
 * Menulis tabel bertahun ke sheet template.
 *   spec = { tahun: [..], baris: [{ label, nilai: [..], ekstra?: {kolom: nilai} }] }
 * - Kolom tahun dicari dari header baris 2 (teks 4 digit); jumlahnya disesuaikan
 *   dengan spec.tahun (kolom baru meniru gaya kolom tahun terakhir; kolom di
 *   kanannya ikut bergeser).
 * - Baris data ditulis berurutan mulai baris 3 memakai gaya baris template;
 *   baris jumlah terakhir (Jumlah/TPAK/TPT/…) memakai gaya baris jumlah template,
 *   dan rumus SUM-nya disesuaikan dengan jumlah baris baru.
 * Mengembalikan false bila sheet tidak punya header tahun.
 */
function tulisTabel(lembar, ss, spec) {
  const hdr = lembar.baris.get(2);
  if (!hdr) return false;
  const kolTahun = Array.from(hdr.sel.keys()).filter(k => k > 0 && /^\d{4}$/.test(String(nilaiSel(hdr.sel.get(k), ss) || '').trim()))
    .sort((a, b) => a - b);
  if (!kolTahun.length) return false;
  const a = kolTahun[0], b = kolTahun[kolTahun.length - 1];
  // Header tahun berselang (mis. 4.B.1: tahun digabung di atas dua kolom) bukan tabel baku.
  if (b - a + 1 !== kolTahun.length) return false;
  const nT = spec.tahun.length, geser = nT - (b - a + 1);

  // 1) Susun ulang kolom tiap baris: blok tahun disesuaikan, kolom di kanannya bergeser.
  lembar.baris.forEach(bar => {
    const baru = new Map();
    const contoh = bar.sel.get(b);
    bar.sel.forEach((c, k) => {
      if (k < a) baru.set(k, c);
      else if (k <= b) { if (k - a < nT) baru.set(k, c); }
      else baru.set(k + geser, c);
    });
    for (let i = b - a + 1; i < nT; i++) if (contoh) baru.set(a + i, selGaya(contoh));
    bar.sel = baru;
  });
  const kolIdx = spec.tahun.map((_, i) => a + i);
  spec.tahun.forEach((th, i) => setTeks(selDi(lembar, 2, kolIdx[i]), String(th)));

  // 2) Baris data template (baris 3 s.d. baris berlabel terakhir).
  const nomor = Array.from(lembar.baris.keys()).filter(r => r >= 3).sort((x, y) => x - y);
  const berlabel = nomor.filter(r => labelBaris(lembar, r, ss));
  const akhir = berlabel.length ? berlabel[berlabel.length - 1] : 2;
  const tBaris = nomor.filter(r => r <= akhir);
  const tJumlah = tBaris.length && barisJumlah(labelBaris(lembar, akhir, ss)) ? akhir : null;
  const tIsi = tBaris.filter(r => r !== tJumlah);
  const sesudah = nomor.filter(r => r > akhir).map(r => lembar.baris.get(r));
  const gayaBaris = r => lembar.baris.get(r);
  const polaIsi = tIsi.map(gayaBaris), polaJumlah = tJumlah ? gayaBaris(tJumlah) : null;
  tBaris.concat(nomor.filter(r => r > akhir)).forEach(r => lembar.baris.delete(r));

  const dBaris = spec.baris || [];
  const dJumlah = dBaris.length && barisJumlah(dBaris[dBaris.length - 1].label) ? dBaris[dBaris.length - 1] : null;
  const dIsi = dJumlah ? dBaris.slice(0, -1) : dBaris;

  const bangunBaris = (pola, r, isi, jumlah) => {
    const bar = { atr: Object.assign({}, pola ? pola.atr : {}), sel: new Map() };
    if (pola) pola.sel.forEach((c, k) => bar.sel.set(k, selGaya(c)));
    lembar.baris.set(r, bar);
    const cA = selDi(lembar, r, 0);
    setNilai(cA, isi.label);
    const rumus = jumlah && pola && Array.from(pola.sel.values()).some(adaRumus);
    kolIdx.forEach((k, j) => {
      const c = selDi(lembar, r, k);
      const v = isi.nilai ? isi.nilai[j] : null;
      if (rumus && dIsi.length) {
        const h = indeksKeKolom(k);
        setRumus(c, 'SUM(' + h + '3:' + h + (2 + dIsi.length) + ')', typeof v === 'number' ? v : null);
      } else setNilai(c, v);
    });
    Object.keys(isi.ekstra || {}).forEach(k => setNilai(selDi(lembar, r, +k), isi.ekstra[k]));
  };

  let r = 3;
  dIsi.forEach((isi, i) => {
    const pola = polaIsi.length ? polaIsi[Math.min(i, polaIsi.length - 1)] : polaJumlah;
    bangunBaris(pola, r++, isi, false);
  });
  if (dJumlah) bangunBaris(polaJumlah || polaIsi[polaIsi.length - 1], r++, dJumlah, !!polaJumlah);
  else if (polaJumlah) {
    // Data tanpa baris jumlah: baris jumlah template dipertahankan (label & rumusnya).
    const lab = String(nilaiSel(polaJumlah.sel.get(0), ss) || 'Jumlah');
    bangunBaris(polaJumlah, r++, { label: lab, nilai: [] }, true);
  }
  // Baris sesudah tabel (bila ada) ikut bergeser.
  sesudah.forEach(bar => { lembar.baris.set(r++, bar); });
  return true;
}

/**
 * Menulis grid (hasil sheet_to_json header:1) mulai baris ke-(mulai+1) Excel,
 * sel demi sel. Dipakai untuk sheet yang bentuknya tidak baku (mis. 2.B.2,
 * 4.E.1) dan untuk mengembalikan isian yang tidak dikelola mesin.
 */
function tulisGrid(lembar, grid, mulai) {
  const awal = mulai == null ? 2 : mulai;
  let polaTerakhir = null;
  for (let i = awal; i < (grid || []).length; i++) {
    const r = i + 1;
    const ada = lembar.baris.get(r);
    if (ada) polaTerakhir = ada;
    else if (polaTerakhir) {
      const bar = { atr: Object.assign({}, polaTerakhir.atr), sel: new Map() };
      polaTerakhir.sel.forEach((c, k) => bar.sel.set(k, selGaya(c)));
      lembar.baris.set(r, bar);
    }
    (grid[i] || []).forEach((v, k) => {
      if (v === null || v === undefined || v === '') return;
      const c = selDi(lembar, r, k);
      if (adaRumus(c)) return;              // rumus template (mis. Jumlah) dibiarkan
      setNilai(c, v);
    });
  }
  // Baris template sesudah akhir grid (mis. daftar Kabupaten/Kota daerah lain yang
  // lebih panjang) dibuang, supaya isi sheet persis mengikuti data.
  const akhirGrid = (grid || []).length;
  if (akhirGrid > awal) Array.from(lembar.baris.keys()).forEach(r => { if (r > akhirGrid) lembar.baris.delete(r); });
}

/**
 * Sheet proyeksi yang TIDAK diisi Unduh Data (mis. Data Dukung 4.E.2–4.H.1, 4.B.1, Bantu-Neraca):
 * judul kolom tahun bawaan template (2025–2029) disamakan dengan rentang proyeksi mesin `Y`,
 * supaya berkas berproyeksi lain (mis. Kaltara 2021–2026) tidak membawa tahun yang salah.
 * Hanya kolom tahun yang ditata ulang (seperti langkah 1 tulisTabel); baris tidak disentuh.
 * Header berselang (4.B.1: tiap tahun dua kolom Investasi / Tenaga Kerja) ditata per pasangan kolom;
 * kolom tambahan meniru gaya — dan teks sub-judulnya — blok tahun terakhir.
 * Mengembalikan true bila sheet diubah.
 */
function samakanTahunKosong(lembar, ss, Y) {
  const hdr = lembar.baris.get(2);
  if (!hdr || !Y.length) return false;
  const kol = Array.from(hdr.sel.keys()).filter(k => k > 0 && /^\d{4}$/.test(String(nilaiSel(hdr.sel.get(k), ss) || '').trim()))
    .sort((x, y) => x - y);
  if (!kol.length) return false;
  const tahun = kol.map(k => +String(nilaiSel(hdr.sel.get(k), ss)).trim());
  if (tahun.length === Y.length && tahun.every((t, i) => t === Y[i])) return false;
  const lebar = kol.length > 1 ? kol[1] - kol[0] : 1;
  if (lebar < 1 || lebar > 2 || kol.some((k, i) => i && k - kol[i - 1] !== lebar)) return false;   // bentuk lain: biarkan
  const a = kol[0], b = kol[kol.length - 1] + lebar - 1;
  const nBaru = Y.length * lebar, geser = nBaru - (b - a + 1);
  lembar.baris.forEach((bar, r) => {
    const baru = new Map();
    bar.sel.forEach((c, k) => {
      if (k < a) baru.set(k, c);
      else if (k <= b) { if (k - a < nBaru) baru.set(k, c); }
      else baru.set(k + geser, c);
    });
    for (let i = b - a + 1; i < nBaru; i++) {
      const asal = bar.sel.get(b - lebar + 1 + (i % lebar));
      if (!asal) continue;
      baru.set(a + i, r >= 3 && typeof nilaiSel(asal, ss) === 'string' ? salinSel(asal) : selGaya(asal));
    }
    bar.sel = baru;
  });
  Y.forEach((th, i) => setTeks(selDi(lembar, 2, a + i * lebar), String(th)));
  return true;
}

/**
 * Ganti daftar baris wilayah (kolom A) sebuah sheet Kabupaten/Kota dengan `nama`.
 * Baris data = baris berlabel mulai baris 3 sampai sebelum baris Jumlah/Total;
 * baris tanpa label di atasnya (mis. sub-header Investasi/Tenaga Kerja 4.B.1)
 * tidak disentuh. Baris baru meniru gaya baris template dan dikosongkan;
 * baris Jumlah/Total & baris sesudahnya ikut bergeser.
 */
function gantiDaftarWilayah(lembar, ss, nama) {
  const nomor = Array.from(lembar.baris.keys()).filter(r => r >= 3).sort((x, y) => x - y);
  const berlabel = nomor.filter(r => labelBaris(lembar, r, ss));
  if (!berlabel.length) return false;
  const mulai = berlabel[0];
  const akhir = berlabel[berlabel.length - 1];
  const rTotal = barisJumlah(labelBaris(lembar, akhir, ss)) ? akhir : null;
  const rData = berlabel.filter(r => r !== rTotal);
  const pola = rData.map(r => lembar.baris.get(r));
  const polaTotal = rTotal ? lembar.baris.get(rTotal) : null;
  const sesudah = nomor.filter(r => r > akhir).map(r => lembar.baris.get(r));
  nomor.filter(r => r >= mulai).forEach(r => lembar.baris.delete(r));
  const salinGaya = p => {
    const bar = { atr: Object.assign({}, p ? p.atr : {}), sel: new Map() };
    if (p) p.sel.forEach((c, k) => bar.sel.set(k, selGaya(c)));
    return bar;
  };
  let r = mulai;
  nama.forEach((n, i) => {
    lembar.baris.set(r, salinGaya(pola.length ? pola[Math.min(i, pola.length - 1)] : polaTotal));
    setNilai(selDi(lembar, r, 0), n);
    r++;
  });
  if (polaTotal) {
    const lab = String(nilaiSel(polaTotal.sel.get(0), ss) || 'Jumlah').trim();
    lembar.baris.set(r, salinGaya(polaTotal));
    setNilai(selDi(lembar, r, 0), lab);
    r++;
  }
  sesudah.forEach(bar => { lembar.baris.set(r++, bar); });
  return true;
}

/** Sheet berbaris Kabupaten/Kota: judulnya (sel B1) menyebut "Kabupaten/Kota". */
const lembarWilayah = (lembar, ss) => {
  const b1 = lembar.baris.get(1);
  return /kabupaten\/kota/i.test(String(b1 ? nilaiSel(b1.sel.get(1), ss) || '' : ''));
};

/* ── 3. Isi berkas dari keadaan mesin ─────────────────────────────── */

const RE_ADJ = /^Adj-.*-(\d\.[A-Z]\.\d)$/i;
const angkaAtauNull = v => (typeof v === 'number' && isFinite(v) ? v : null);
const labelSel = v => (v === null || v === undefined ? '' : String(v).trim());

/**
 * Pembaca grid mentah berkas asal (sheet_to_json header:1): tahun dari header
 * baris 2, baris data mulai baris 3 (yang berlabel).
 */
function gridAsli(g) {
  if (!g) return null;
  const hdr = g[1] || [];
  const kol = {};
  hdr.forEach((v, i) => { if (i > 0 && /^\d{4}$/.test(labelSel(v))) kol[+labelSel(v)] = i; });
  const baris = g.slice(2).filter(r => r && labelSel(r[0]));
  return {
    tahun: Object.keys(kol).map(Number).sort((a, b) => a - b), kol, baris,
    /** Nilai asli baris ke-i pada tahun y: angka, null (kosong), atau undefined (tak diketahui). */
    nilai: (i, y) => (baris[i] && y in kol ? angkaAtauNull(baris[i][kol[y]]) : undefined)
  };
}

/** Grid berbentuk tabel bertahun → spec tabel (nilai persis seperti berkas asal). */
function specDariGrid(g) {
  const a = gridAsli(g);
  if (!a || !a.tahun.length) return null;
  return { tahun: a.tahun, baris: a.baris.map(r => ({ label: labelSel(r[0]), nilai: a.tahun.map(y => angkaAtauNull(r[a.kol[y]])) })) };
}

/**
 * Tabel mesin → spec. Label baris memakai ejaan berkas asal bila jumlah barisnya
 * sama (mis. "Perkiraan Laju Pertumbuhan", bukan "Laju PDRB"); angka 0 yang di
 * berkas asal sel kosong (mis. Kabupaten/Kota tanpa data) ditulis kosong lagi.
 */
function specDariTabel(t, asli, excel) {
  const a = gridAsli(asli);
  const labelAsal = a && a.baris.length === t.rows.length ? a.baris.map(r => labelSel(r[0]))
    : excel && excel.rows && excel.rows.length === t.rows.length ? excel.rows.map(r => r.label) : null;
  return {
    tahun: t.years.slice(),
    baris: t.rows.map((r, i) => ({
      label: labelAsal ? labelAsal[i] : r.label,
      nilai: r.vals.map((v, j) => {
        const x = angkaAtauNull(v);
        return x === 0 && a && a.nilai(i, t.years[j]) === null ? null : x;
      })
    }))
  };
}

/**
 * PDRB rupiah per sektor → struktur (%) seperti sheet 2.A.2 / 4.A.2 template:
 * baris sektor = nilai ÷ total sektor × 100, lalu "Jumlah" = 100 dan
 * "PDRB ( miliar )" = total sektor. Pembaginya total sektor (bukan baris Jumlah
 * berkas), supaya strukturnya tepat 100% dan mesin bisa membentuk kembali nilai
 * tiap sektor persis saat berkas ini diunggah ulang.
 */
function strukturDariNilai(t) {
  const sektor = t.rows.filter(r => !RTK.isSkip(r.label));
  const tot = t.years.map((_, i) => sektor.reduce((s, r) => s + (RTK.isNum(r.vals[i]) ? r.vals[i] : 0), 0));
  return {
    years: t.years.slice(),
    rows: sektor.map(r => ({ label: r.label, vals: r.vals.map((v, i) => (RTK.isNum(v) && tot[i] ? v / tot[i] * 100 : null)) }))
      .concat([{ label: 'Jumlah', vals: tot.map(v => (v ? 100 : null)) }, { label: 'PDRB ( miliar )', vals: tot.slice() }])
  };
}

/**
 * Rencana isi tiap sheet dari keadaan mesin sekarang.
 * Hasil: { namaSheet: {jenis:'tabel', spec, cadangan?} | {jenis:'grid', grid} | {jenis:'sel', sel} | {jenis:'target', …} }.
 * Aturan umum: isian yang dikelola mesin ditulis dari keadaan mesin; isian yang
 * tidak dikelola mesin (atau belum diubah sejak Hitung) dikembalikan persis
 * seperti berkas asal. Sheet tanpa isi dibiarkan kosong seperti template.
 */
function rencanaUnduhan(namaLembar) {
  const rencana = {};
  const Y = [];
  for (let y = P.pA; y <= P.pZ; y++) Y.push(y);
  const asli = (typeof LEMBAR_ASLI !== 'undefined' && LEMBAR_ASLI) || {};
  const awal = (typeof LAJU_AWAL !== 'undefined' && LAJU_AWAL) || {};
  const sama = (x, y) => JSON.stringify(x || {}) === JSON.stringify(y || {});
  const proj2hist = {};
  RTK.PUK_KAR.concat(RTK.TPAK_KAR).concat(RTK.KK_KAR).forEach(([proj, hist]) => { proj2hist[proj] = hist; });
  const barisSumber = hist => (RAW[hist] ? RAW[hist].rows.filter(r => !RTK.isSkip(r.label)) : []);
  const deret = (obj, lab) => Y.map((_, i) => angkaAtauNull(((obj || {})[lab] || [])[i]));
  const barisTotal = t => (t && t.rows.length ? t.rows[t.rows.length - 1] : null);
  // Tabel PDRB mesin: laju (%) dan nilai (rupiah) — letaknya berbeda per format berkas.
  const pdrbHist = jenis => ['2.A.1', '2.A.2'].map(k => EXCEL[k] || RAW[k])
    .find(t => t && t.rows && (jenis === 'laju'
      ? /laju/i.test(t.title || '') || t.rows.some(r => /laju pertumbuhan/i.test(r.label))
      : /nilai|miliar/i.test(t.title || '')));

  namaLembar.forEach(nm => {
    const g = asli[nm];
    if (/^daftar isi$/i.test(nm)) {
      // Nama wilayah pindah ke sheet Setting; judul Daftar Isi tanpa nama daerah.
      rencana[nm] = { jenis: 'sel', sel: { B1: 'Data Input RTK Makro' } };
      return;
    }
    if (/^setting$/i.test(nm)) {
      // Sheet Setting kini DIBACA mesin (rentang tahun), jadi ditulis parameter yang sedang dipakai
      // (bukan nilai lama berkas) supaya perubahan di Langkah 2 ikut tersimpan. Baris PDRB (B6/B7) disalin apa adanya.
      const lama = i => (g && g[i] && g[i][1] != null && g[i][1] !== '' ? g[i][1] : null);
      const cariLama = re => {
        const r = (g || []).find(b => b && re.test(String(b[0] || '').trim()));
        return r && r[1] != null && String(r[1]).trim() ? r[1] : null;
      };
      const baris = [['Nama Wilayah', P.daerah || cariLama(/^nama wilayah$/i)]];
      if (cariLama(/^provinsi$/i)) baris.push(['Provinsi', cariLama(/^provinsi$/i)]);
      rencana[nm] = { jenis: 'setting', sel: { B2: P.hA, B3: P.hZ, B4: P.pA, B5: P.pZ, B6: lama(5), B7: lama(6) },
        baris: baris.filter(b => b[1] !== null && b[1] !== undefined && String(b[1]).trim() !== '') };
      return;
    }
    if (/^target$/i.test(nm)) {
      const a = gridAsli(g);
      rencana[nm] = {
        jenis: 'target', tahun: Y,
        nilai: label => {
          const k = labelTargetBaku(label);
          if (k && TARGET[k]) return TARGET[k].map(angkaAtauNull);
          // Indikator yang tidak dikelola mesin (mis. Laju Pertumbuhan Ekonomi): salin dari berkas.
          const i = a ? a.baris.findIndex(r => labelSel(r[0]) === label) : -1;
          return Y.map(y => (i >= 0 ? (a.nilai(i, y) === undefined ? null : a.nilai(i, y)) : null));
        }
      };
      return;
    }
    if (/^\d\.[A-Z]\.\d$/.test(nm)) {
      // Data historis (2.x) tidak diubah mesin: dari berkas asal persis bila ada.
      if (nm.startsWith('2.') && g) {
        const spec = specDariGrid(g);
        rencana[nm] = spec ? { jenis: 'tabel', spec, cadangan: g } : { jenis: 'grid', grid: g };
        return;
      }
      let t;
      if (nm === '2.A.1') t = pdrbHist('laju');
      else if (nm === '2.A.2') { const n = pdrbHist('nilai'); t = n ? strukturDariNilai(n) : null; }
      else if (nm === '4.A.2') t = C[nm] ? strukturDariNilai(C[nm]) : null;
      else t = nm.startsWith('2.') ? (EXCEL[nm] || C[nm]) : (C[nm] || EXCEL[nm]);
      if (t && t.years && t.rows) rencana[nm] = { jenis: 'tabel', spec: specDariTabel(t, g, nm === '4.A.2' ? null : EXCEL[nm]), cadangan: g || (ODD[nm] && ODD[nm].grid) };
      else if (ODD[nm]) rencana[nm] = { jenis: 'grid', grid: ODD[nm].grid };
      else if (g) rencana[nm] = { jenis: 'grid', grid: g };
      return;
    }
    // Laju PDRB & elastisitas: bila belum diubah sejak Hitung, sheet berkas asal dikembalikan apa adanya.
    if (/^Adj-PDRB-|^Adj-Elastisitas/i.test(nm) && g &&
        sama(P.gpdrb, awal.gpdrb) && sama(P.elas, awal.elas)) {
      rencana[nm] = { jenis: 'grid', grid: g };
      return;
    }
    if (/^Adj-PDRB-Blok3/i.test(nm)) {
      const tot = barisTotal(C['4.A.1']);
      if (tot) rencana[nm] = { jenis: 'tabel', spec: { tahun: Y, baris: [{ label: 'Laju pertumbuhan ekonomi TOTAL (%)', nilai: tot.vals.map(angkaAtauNull) }] } };
      return;
    }
    if (/^Adj-PDRB-RentangTren/i.test(nm)) {
      const a = gridAsli(g);
      const sektor = (RAW['2.A.1'] || RAW['2.A.2'] || { rows: [] }).rows.filter(r => !barisJumlah(r.label)).map(r => r.label);
      const labs = Object.keys(P.gpdrb || {}).filter(lab => !barisJumlah(lab) && (!sektor.length || sektor.indexOf(lab) >= 0));
      if (!labs.length) return;
      // Kolom "Tren dari / Tren sampai": rentang tren yang sedang dipakai sektor itu, bila ada.
      const baris = labs.map((lab, i) => {
        const rg = typeof rentangBerlaku === 'function' ? rentangBerlaku(lab) : null;
        return {
          label: a && a.baris[i] ? labelSel(a.baris[i][0]) : lab, nilai: deret(P.gpdrb, lab),
          ekstra: {
            1: rg ? rg.dari : (a && a.baris[i] ? a.baris[i][1] : null),
            2: rg ? rg.sampai : (a && a.baris[i] ? a.baris[i][2] : null)
          }
        };
      });
      const tot = barisTotal(C['4.A.1']);
      if (tot) baris.push({ label: 'Perkiraan Laju Pertumbuhan', nilai: tot.vals.map(angkaAtauNull) });
      rencana[nm] = { jenis: 'tabel', spec: { tahun: Y, baris } };
      return;
    }
    if (/^Adj-Elastisitas/i.test(nm)) {
      const a = gridAsli(g);
      const labs = Object.keys(P.elas || {});
      if (labs.length) rencana[nm] = { jenis: 'tabel', spec: { tahun: Y, baris: labs.map((lab, i) => ({
        label: a && a.baris.length === labs.length ? labelSel(a.baris[i][0]) : lab, nilai: deret(P.elas, lab) })) } };
      return;
    }
    const mAdj = RE_ADJ.exec(nm);
    if (mAdj && P.laju && P.laju[mAdj[1]]) {
      const kode = mAdj[1];
      const a = gridAsli(g);
      const sumber = barisSumber(proj2hist[kode]);
      const baris = sumber.map((r, i) => ({
        label: a && a.baris.length === sumber.length ? labelSel(a.baris[i][0]) : r.label,
        nilai: deret(P.laju[kode], r.label).map((v, j) => (v === 0 && a && a.nilai(i, Y[j]) === null ? null : v))
      }));
      rencana[nm] = { jenis: 'tabel', spec: { tahun: Y, baris } };
      return;
    }
    if (g) rencana[nm] = { jenis: 'grid', grid: g };
  });
  return rencana;
}

/** Menerapkan satu rencana ke XML sheet template; mengembalikan XML baru. */
function terapkanRencana(xml, ss, rencana) {
  const lembar = uraiLembar(xml);
  if (rencana.jenis === 'sel' || rencana.jenis === 'setting') {
    Object.keys(rencana.sel).forEach(ref => {
      const m = /^([A-Z]+)(\d+)$/.exec(ref);
      setNilai(selDi(lembar, +m[2], kolomKeIndeks(m[1])), rencana.sel[ref]);
    });
    (rencana.baris || []).forEach(([label, nilai]) => pasangBarisSetting(lembar, ss, label, nilai));
  } else if (rencana.jenis === 'tabel') {
    // Bentuk header yang tidak baku (mis. tahun berselang) ditulis sel demi sel dari berkas asal.
    if (!tulisTabel(lembar, ss, rencana.spec) && rencana.cadangan) tulisGrid(lembar, rencana.cadangan, 2);
  } else if (rencana.jenis === 'grid') {
    tulisGrid(lembar, rencana.grid, 2);
  } else if (rencana.jenis === 'target') {
    const nomor = Array.from(lembar.baris.keys()).filter(r => r >= 3).sort((a, b) => a - b);
    const baris = nomor.map(r => labelBaris(lembar, r, ss)).filter(Boolean)
      .map(lab => ({ label: lab, nilai: rencana.nilai(lab) }));
    tulisTabel(lembar, ss, { tahun: rencana.tahun, baris });
  }
  return susunLembar(lembar);
}

/* ── 4. Berkas xlsx (JSZip) ───────────────────────────────────────── */

/** Peta nama sheet → path XML-nya di dalam berkas. */
async function petaLembar(zip) {
  const wb = await zip.file('xl/workbook.xml').async('string');
  const rels = await zip.file('xl/_rels/workbook.xml.rels').async('string');
  const target = {};
  rels.replace(/<Relationship\b([^>]*)\/?>/g, (_, a) => { const at = uraiAtribut(a); target[at.Id] = at.Target; return ''; });
  const peta = {};
  wb.replace(/<sheet\b([^>]*)\/>/g, (_, a) => {
    const at = uraiAtribut(a);
    const t = target[at['r:id']];
    if (t) peta[unescXml(at.name)] = 'xl/' + t.replace(/^\/?xl\//, '');
    return '';
  });
  return peta;
}

/** Isian (fill) kuning di styles.xml dijadikan tanpa warna. */
const tanpaKuning = xml => xml.replace(/<fill>\s*<patternFill patternType="solid">\s*<fgColor rgb="FFFFFF00"\/>[\s\S]*?<\/fill>/gi,
  '<fill><patternFill patternType="none"/></fill>');

/** Template kosong (JSZip) dari aset base64, tanpa warna kuning. */
async function bukaTemplate() {
  if (typeof JSZip === 'undefined') throw new Error('Pustaka JSZip tidak termuat (periksa koneksi internet).');
  if (!window.RTK_TEMPLATE_XLSX) throw new Error('Template Excel tidak termuat (template-rtk-makro.js).');
  const zip = await JSZip.loadAsync(window.RTK_TEMPLATE_XLSX, { base64: true });
  const gaya = zip.file('xl/styles.xml');
  if (gaya) zip.file('xl/styles.xml', tanpaKuning(await gaya.async('string')));
  return zip;
}

const MIME_XLSX = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

/** Menyerahkan berkas ke browser untuk disimpan. */
function simpanBerkas(blob, nama) {
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url; a.download = nama;
  document.body.appendChild(a); a.click(); a.remove();
  setTimeout(() => URL.revokeObjectURL(url), 4000);
}

const slugNama = s => String(s || '').replace(/[^A-Za-z0-9]+/g, '_').replace(/^_+|_+$/g, '');

/** Daftar kabupaten/kota sebuah provinsi (wilayah-indonesia.js); null bila tidak dikenal. */
function wilayahProvinsi(provinsi) {
  const w = (typeof window !== 'undefined' && window.RTK_WILAYAH) || [];
  const p = w.find(x => x.provinsi === provinsi);
  return p ? p.wilayah.slice() : null;
}

/* ── 5. Template per kabupaten/kota ──────
   Template diunduh untuk SATU kabupaten/kota (pilih provinsi → kabupaten/kota):
   - 17 sheet bertanda ★ di Daftar Isi (tabel menurut Kabupaten/Kota, Tabel Bantu-nya, 2.L.1 & 4.H.1)
     tidak disertakan, beserta barisnya di Daftar Isi;
   - nama wilayah ditulis di sheet Setting (baris "Nama Wilayah" & "Provinsi"), bukan di judul Daftar Isi;
   - sheet lain yang berbaris kabupaten/kota (mis. 4.B.1) berisi satu baris: wilayah terpilih.
   PR (belum selesai): di SIRENATA, wilayah akan diambil otomatis dari profil ASN tanpa memilih. */

/** Baris Daftar Isi yang bertanda ★: [{ baris, kode }]. */
function barisBintang(daftarIsi, ss) {
  const out = [];
  daftarIsi.baris.forEach((b, r) => {
    if (r < 3) return;
    const judul = String(nilaiSel(b.sel.get(2), ss) || '');
    const kode = String(nilaiSel(b.sel.get(1), ss) || '').trim();
    if (/★/.test(judul) && kode) out.push({ baris: r, kode });
  });
  return out;
}

/**
 * Hapus baris-baris Daftar Isi (baris di bawahnya naik), nomor urut kolom A disusun ulang, dan
 * tautan "Lihat ▶" ikut menyesuaikan barisnya. Tautan ke sheet yang dihapus ikut dibuang.
 */
function hapusBarisDaftarIsi(lembar, ss, hapus) {
  const set = new Set(hapus);
  const naik = r => r - hapus.filter(h => h < r).length;
  const baru = new Map();
  Array.from(lembar.baris.keys()).sort((a, b) => a - b).forEach(r => { if (!set.has(r)) baru.set(naik(r), lembar.baris.get(r)); });
  lembar.baris = baru;
  let no = 1;
  Array.from(baru.keys()).sort((a, b) => a - b).forEach(r => {
    if (r < 3) return;
    const c = baru.get(r).sel.get(0);
    if (c && typeof nilaiSel(c, ss) === 'number') setAngka(c, no++);
  });
  lembar.ekor = lembar.ekor.replace(/<hyperlink\b([^>]*?)\/>/g, (m, a) => {
    const ref = /ref="([A-Z]+)(\d+)"/.exec(a);
    if (!ref) return m;
    const r = +ref[2];
    if (set.has(r)) return '';
    return '<hyperlink' + a.replace(/ref="[A-Z]+\d+"/, 'ref="' + ref[1] + naik(r) + '"') + '/>';
  }).replace(/<hyperlinks>\s*<\/hyperlinks>/, '');
}

/** Buang sheet dari berkas xlsx: workbook, relasi, content types, daftar judul (app.xml), dan berkasnya. */
async function hapusLembarXlsx(zip, peta, nama) {
  if (!nama.length) return;
  const set = new Set(nama);
  let wb = await zip.file('xl/workbook.xml').async('string');
  const rid = [];
  wb = wb.replace(/<sheet\b([^>]*)\/>/g, (m, a) => {
    const at = uraiAtribut(a);
    if (!set.has(unescXml(at.name))) return m;
    rid.push(at['r:id']);
    return '';
  });
  wb = wb.replace(/activeTab="\d+"/, 'activeTab="0"');
  zip.file('xl/workbook.xml', wb);
  let rels = await zip.file('xl/_rels/workbook.xml.rels').async('string');
  rels = rels.replace(/<Relationship\b([^>]*)\/>/g, (m, a) => (rid.indexOf(uraiAtribut(a).Id) >= 0 ? '' : m));
  zip.file('xl/_rels/workbook.xml.rels', rels);
  const ct = zip.file('[Content_Types].xml');
  let ctx = ct ? await ct.async('string') : '';
  nama.forEach(nm => {
    const p = peta[nm];
    if (!p) return;
    zip.remove(p);
    const relSheet = p.replace(/([^/]+)$/, '_rels/$1.rels');
    if (zip.file(relSheet)) zip.remove(relSheet);
    ctx = ctx.replace(new RegExp('<Override PartName="/' + p.replace(/[.]/g, '\\.') + '"[^>]*/>'), '');
  });
  if (ct) zip.file('[Content_Types].xml', ctx);
  const app = zip.file('docProps/app.xml');
  if (app) {
    let a = await app.async('string');
    nama.forEach(nm => { a = a.replace('<vt:lpstr>' + escXml(nm) + '</vt:lpstr>', ''); });
    const nJudul = (/<TitlesOfParts>[\s\S]*?<\/TitlesOfParts>/.exec(a) || [''])[0].split('<vt:lpstr>').length - 1;
    a = a.replace(/(<TitlesOfParts>\s*<vt:vector size=")\d+/, '$1' + nJudul)
      .replace(/(<vt:lpstr>Worksheets<\/vt:lpstr><\/vt:variant><vt:variant><vt:i4>)\d+/, '$1' + nJudul);
    zip.file('docProps/app.xml', a);
  }
}

/**
 * Isi (atau tambah) baris berlabel di sheet Setting: kolom A = label, kolom B = nilai.
 * Baris baru disisipkan sebelum tautan "◀ Daftar Isi" (baris itu & tautannya turun satu), gaya meniru baris di atasnya.
 */
function pasangBarisSetting(lembar, ss, label, nilai) {
  const nomor = Array.from(lembar.baris.keys()).sort((a, b) => a - b);
  const ada = nomor.find(r => labelBaris(lembar, r, ss).toLowerCase() === label.toLowerCase());
  if (ada) { setNilai(selDi(lembar, ada, 1), nilai); return; }
  const rTaut = nomor.find(r => /daftar isi/i.test(labelBaris(lembar, r, ss)));
  const diisi = nomor.filter(r => r < (rTaut || Infinity) && labelBaris(lembar, r, ss));
  const sisip = diisi.length ? diisi[diisi.length - 1] + 1 : 2;
  const pola = lembar.baris.get(diisi.length ? diisi[diisi.length - 1] : 2);
  if (lembar.baris.has(sisip)) {
    const geser = nomor.filter(r => r >= sisip).sort((a, b) => b - a);
    geser.forEach(r => { lembar.baris.set(r + 1, lembar.baris.get(r)); lembar.baris.delete(r); });
    lembar.ekor = lembar.ekor.replace(/(<hyperlink\b[^>]*?ref="[A-Z]+)(\d+)"/g, (m, a, r) => a + (+r >= sisip ? +r + 1 : +r) + '"');
  }
  const bar = { atr: {}, sel: new Map() };
  if (pola) pola.sel.forEach((c, k) => { if (k <= 1) bar.sel.set(k, selGaya(c)); });
  lembar.baris.set(sisip, bar);
  setNilai(selDi(lembar, sisip, 0), label);
  setNilai(selDi(lembar, sisip, 1), nilai);
}

/**
 * Sheet data existing minimal agar mesin dapat menghitung
 * (sama dengan DATA_MINIMUM di app.js; template menyimpan nilai PDRB sebagai struktur 2.A.2 + baris "PDRB ( miliar )").
 */
const SHEET_WAJIB = {
  '2.A.2': 'ketik nilai PDRB ADHK (miliar Rp) tiap lapangan usaha — atau struktur (%) + baris PDRB ( miliar ) — minimal tahun awal & akhir historis',
  '2.C.1': 'isi minimal tahun awal & akhir historis',
  '2.D.1': 'isi minimal tahun awal & akhir historis',
  '2.F.1': 'isi minimal tahun awal & akhir historis'
};

/**
 * Tandai sheet WAJIB: judul Daftar Isi (kolom C) diberi akhiran "— WAJIB", dan judul sheet-nya (B1) diberi
 * catatan "[WAJIB: …]". Pembaca berkas (bacaFormatTemplate) membuang catatan itu dari judul tabel.
 */
function tandaiWajib(daftarIsi, ss, lembarWajib) {
  daftarIsi.baris.forEach((b, r) => {
    if (r < 3) return;
    const kode = String(nilaiSel(b.sel.get(1), ss) || '').trim();
    if (!SHEET_WAJIB[kode]) return;
    const c = selDi(daftarIsi, r, 2);
    const judul = String(nilaiSel(c, ss) || '');
    if (!/WAJIB/.test(judul)) setNilai(c, judul + ' — WAJIB');
  });
  Object.keys(lembarWajib).forEach(kode => {
    const lembar = lembarWajib[kode];
    const c = selDi(lembar, 1, 1);
    const judul = String(nilaiSel(c, ss) || '');
    if (!/\[WAJIB/.test(judul)) setNilai(c, judul + '  [WAJIB: ' + SHEET_WAJIB[kode] + ' — lihat sheet Setting]');
  });
}

/**
 * Template kosong untuk satu kabupaten/kota: tanpa 17 sheet ★, nama wilayah & provinsi di sheet Setting,
 * judul Daftar Isi tanpa nama daerah. Sheet lain yang berbaris kab/kota berisi wilayah terpilih saja.
 */
async function susunTemplateKosong(provinsi, kabkota) {
  if (!provinsi || !kabkota) throw new Error('Pilih provinsi dan kabupaten/kota terlebih dahulu.');
  const daftar = wilayahProvinsi(provinsi);
  if (!daftar) throw new Error('Provinsi "' + provinsi + '" tidak ada di daftar wilayah.');
  if (daftar.indexOf(kabkota) < 0) throw new Error('"' + kabkota + '" tidak ada di Provinsi ' + provinsi + '.');
  const zip = await bukaTemplate();
  const peta = await petaLembar(zip);
  const ssFile = zip.file('xl/sharedStrings.xml');
  const ss = bacaSharedStrings(ssFile ? await ssFile.async('string') : '');
  // Daftar Isi: buang baris ★, judul tanpa nama daerah.
  const nmDi = Object.keys(peta).find(nm => /^daftar isi$/i.test(nm));
  const di = uraiLembar(await zip.file(peta[nmDi]).async('string'));
  const bintang = barisBintang(di, ss);
  hapusBarisDaftarIsi(di, ss, bintang.map(b => b.baris));
  setNilai(selDi(di, 1, 1), 'Data Input RTK Makro');
  // Penanda WAJIB (data existing minimal) di Daftar Isi dan di judul sheet-nya.
  const lembarWajib = {};
  for (const k of Object.keys(SHEET_WAJIB)) {
    if (peta[k] && zip.file(peta[k])) lembarWajib[k] = uraiLembar(await zip.file(peta[k]).async('string'));
  }
  tandaiWajib(di, ss, lembarWajib);
  Object.keys(lembarWajib).forEach(k => zip.file(peta[k], susunLembar(lembarWajib[k])));
  zip.file(peta[nmDi], susunLembar(di));
  const kodeBintang = bintang.map(b => b.kode).filter(k => peta[k]);
  await hapusLembarXlsx(zip, peta, kodeBintang);
  // Setting: nama wilayah & provinsi.
  const nmSet = Object.keys(peta).find(nm => /^setting$/i.test(nm));
  if (nmSet) {
    const st = uraiLembar(await zip.file(peta[nmSet]).async('string'));
    pasangBarisSetting(st, ss, 'Nama Wilayah', kabkota);
    pasangBarisSetting(st, ss, 'Provinsi', provinsi);
    zip.file(peta[nmSet], susunLembar(st));
  }
  // Sheet lain yang berbaris kab/kota (bukan ★, mis. 4.B.1): satu baris wilayah terpilih.
  for (const nm of Object.keys(peta)) {
    if (kodeBintang.indexOf(nm) >= 0 || nm === nmDi || nm === nmSet) continue;
    const f = zip.file(peta[nm]);
    if (!f) continue;
    const lembar = uraiLembar(await f.async('string'));
    if (lembarWilayah(lembar, ss) && gantiDaftarWilayah(lembar, ss, [kabkota])) zip.file(peta[nm], susunLembar(lembar));
  }
  return zip;
}

/** Tombol "Unduh template Excel" → pilih provinsi → kabupaten/kota → template kosong, siap diisi. */
async function unduhTemplateKosong(provinsi, kabkota) {
  try {
    const zip = await susunTemplateKosong(provinsi, kabkota);
    const blob = await zip.generateAsync({ type: 'blob', mimeType: MIME_XLSX, compression: 'DEFLATE' });
    simpanBerkas(blob, 'T1-Template_RTK_Makro_' + slugNama(kabkota) + '.xlsx');
    notify('ok', 'Template Excel diunduh',
      '<b>' + esc(kabkota) + '</b>, Provinsi ' + esc(provinsi) + ' — nama wilayah sudah tertulis di sheet <b>Setting</b>. ' +
      'Isi tahun di sheet Setting dan angka pada tiap sheet (lihat <b>Daftar Isi</b>), lalu masukkan berkasnya di kotak ' +
      '<b>Masukkan berkas Excel</b>.');
  } catch (err) {
    notify('bad', 'Template tidak bisa diunduh', esc(String(err && err.message || err)));
  }
}

/**
 * Daftar kabupaten/kota berkas yang sedang dihitung, untuk sheet Kab/Kota yang dibiarkan kosong di Unduh Data:
 * 1) label baris tabel Kab/Kota berkas (2.C.4 / 2.D.4 / 2.F.8) yang berisi angka;
 * 2) bila tidak ada: daftar resmi provinsinya (wilayah-indonesia.js), mis. "Provinsi Sumatera Utara";
 * 3) bila daerah tidak dikenal: 5 baris kosong (seperti template kosong tanpa provinsi).
 */
function daftarWilayahBerkas() {
  const raw = (typeof RAW !== 'undefined' && RAW) || {};
  for (const k of ['2.C.4', '2.D.4', '2.F.8']) {
    const t = raw[k];
    const baris = t && t.rows ? t.rows.filter(r => !barisJumlah(r.label) && (r.vals || []).some(v => typeof v === 'number' && v !== 0)) : [];
    if (baris.length) return baris.map(r => String(r.label).trim());
  }
  const nama = String((typeof P !== 'undefined' && P && P.daerah) || '').replace(/^provinsi\s+/i, '').trim();
  const w = nama ? wilayahProvinsi(nama) : null;
  return w || ['', '', '', '', ''];
}

/** Template yang sudah diisi keadaan mesin sekarang (JSZip, belum disimpan). */
async function susunBerkasData() {
  const zip = await bukaTemplate();
  const peta = await petaLembar(zip);
  const ssFile = zip.file('xl/sharedStrings.xml');
  const ss = bacaSharedStrings(ssFile ? await ssFile.async('string') : '');
  const rencana = rencanaUnduhan(Object.keys(peta));
  for (const nm of Object.keys(rencana)) {
    const f = zip.file(peta[nm]);
    if (!f) continue;
    zip.file(peta[nm], terapkanRencana(await f.async('string'), ss, rencana[nm]));
  }
  // Sheet yang dibiarkan kosong: judul tahun sheet proyeksi mengikuti rentang proyeksi (historis 2.x tidak),
  // dan sheet berbaris Kabupaten/Kota memakai daftar wilayah berkas ini, bukan daftar bawaan template.
  const Y = [];
  for (let y = P.pA; y <= P.pZ; y++) Y.push(y);
  const wilayah = daftarWilayahBerkas();
  for (const nm of Object.keys(peta)) {
    if (rencana[nm]) continue;
    const f = zip.file(peta[nm]);
    if (!f) continue;
    const lembar = uraiLembar(await f.async('string'));
    let ubah = /^[345]\.[A-Z]\.\d$|^Adj-|^Bantu-/i.test(nm) && samakanTahunKosong(lembar, ss, Y);
    if (lembarWilayah(lembar, ss) && gantiDaftarWilayah(lembar, ss, wilayah)) ubah = true;
    if (ubah) zip.file(peta[nm], susunLembar(lembar));
  }
  return zip;
}

/** Tombol "Unduh Data": template yang diisi data berkas, hasil hitung, dan laju terbaru. */
async function unduhDataTemplate() {
  if (!SIAP) {
    notify('bad', 'Belum ada data untuk diunduh', 'Masukkan berkas Excel lalu tekan <b>Hitung</b> terlebih dahulu.');
    return;
  }
  if (BERKAS && !BERKAS.diterapkan) {
    notify('warn', 'Hasil belum diperbarui',
      'Ada berkas atau parameter baru yang belum dihitung. Tekan <b>Hitung</b> di halaman Unggah Data dulu supaya berkas unduhan memakai angka terbaru.');
    return;
  }
  try {
    const zip = await susunBerkasData();
    const blob = await zip.generateAsync({ type: 'blob', mimeType: MIME_XLSX, compression: 'DEFLATE' });
    const daerah = slugNama(P.daerah);
    simpanBerkas(blob, 'T1-Template_RTK_Makro_' + (daerah ? daerah + '_' : '') + 'Full.xlsx');
    notify('ok', 'Data diunduh',
      'Data dan hasil perhitungan sudah tersimpan. Berkas ini bisa dibuka lagi di mesin untuk melanjutkan pekerjaan.');
  } catch (err) {
    notify('bad', 'Data tidak bisa diunduh', esc(String(err && err.message || err)));
  }
}
