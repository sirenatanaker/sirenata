/* ═══ js/langkah-3-lembar-kerja/05-hasil-proyeksi-crosstab.js — Hasil Proyeksi, Data Dukung, Pelatihan, Tambahan KK, Crosstab
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/14-lembar-kerja-hasil-proyeksi.js ═══ */
'use strict';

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
          'KUNCI APLIKASI RTK untuk menampilkan tabel ini.'));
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
