/* ═══ js/penulis-xlsx/02-menulis-sheet.js — Penulis berkas xlsx (dipakai Langkah 1 & 4)
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: unduh-template/02-menulis-sheet.js ═══ */
'use strict';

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
  // Kolom berjudul di header (mis. "Kunci", "Catatan" di sheet Adj): nama kecil → indeks kolom sesudah digeser.
  const kolNama = {};
  lembar.baris.get(2).sel.forEach((c, k) => {
    const t = String(nilaiSel(c, ss) || '').trim().toLowerCase();
    if (t && !/^\d{4}$/.test(t)) kolNama[t] = k;
  });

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
    // Isi kolom menurut judulnya (hanya bila kolom itu ada di template).
    Object.keys(isi.ekstraNama || {}).forEach(n => {
      const k = kolNama[n.toLowerCase()];
      if (k !== undefined) setNilai(selDi(lembar, r, k), isi.ekstraNama[n]);
    });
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
