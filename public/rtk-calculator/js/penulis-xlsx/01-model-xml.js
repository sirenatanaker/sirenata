/* ═══ js/penulis-xlsx/01-model-xml.js — Penulis berkas xlsx (dipakai Langkah 1 & 4)
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: unduh-template/01-model-xml.js ═══ */
'use strict';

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
