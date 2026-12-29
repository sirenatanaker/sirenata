/* ═══ js/langkah-3-lembar-kerja/04-lembar-indikator.js — Lembar standar, Tabel Bantu PUK, rentang tren PDRB, elastisitas ═══ */
'use strict';

/* — Lembar standar: PUK · TPAK · AK · PDRB · KK · Penganggur · Produktivitas — */

function lembarStandar(ind, kar) {
  const w = el('div', 'lembar');
  const isian = bisaDiisi(ind, kar);
  const sebutan = kar.elas ? 'Perkiraan Elastisitas' : 'Perkiraan Laju Pertumbuhan';
  if (isian) w.appendChild(petunjukIsian(sebutan));

  const kunciR = ind.id + '|' + kar.id + '|' +
    (kar.elas ? 'kk' : ind.pdrbMode ? 'pdrb' : ind.id === 'ak' ? 'ak' : ind.id === 'prod' ? 'prod' :
     ind.id === 'tpt' ? 'pt' : 'laju');
  // 22 Des (Gilang): kotak "Asal nilai awal laju PDRB" tidak ditampilkan lagi di halaman PDRB.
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
 * Sesudah "+ Tabel Bantu 2" diklik, tampilan digeser otomatis (halus) ke kepala Tabel Bantu 2,
 * supaya tabel yang baru dibuka langsung terlihat. Tanpa animasi bila pengguna memilih "kurangi gerakan".
 * Hanya tampilan; tidak menyentuh angka atau rumus.
 */
const bolehGerak = () => !(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

function geserKeBantu2() {
  const k = $('#kepalaBantu2');
  if (!k || typeof k.scrollIntoView !== 'function') return;
  const sel = (k.closest && k.closest('th')) || k;
  sel.scrollIntoView({ behavior: bolehGerak() ? 'smooth' : 'auto', block: 'nearest', inline: 'end' });
}

/**
 * Menutup Tabel Bantu 2 juga halus — tampilan digeser dulu (halus) ke Tabel Bantu 1, baru
 * Tabel Bantu 2 dihilangkan, supaya tidak melompat. Bila tidak akan melompat, kurangi gerakan aktif,
 * atau peramban tidak mendukung gulir, langsung ditutup.
 */
function tutupBantu2Halus(tutup) {
  const k = $('#kepalaBantu1');
  const th = k && ((k.closest && k.closest('th')) || k);
  const gulir = th && th.closest ? th.closest('.lembar-scroll') : null;
  if (!th || !gulir || typeof th.scrollIntoView !== 'function' || !bolehGerak()) { tutup(); return; }
  const rT = th.getBoundingClientRect(), rG = gulir.getBoundingClientRect();
  // Lompatan terjadi bila sesudah ditutup posisi gulir melewati batas baru, yaitu bila ujung kanan Tabel Bantu 1
  // ada di sebelah kiri tepi kanan area gulir. Bila tidak, tutup langsung.
  if (rT.right >= rG.right - 2) { tutup(); return; }
  let selesai = false;
  const lanjut = () => { if (selesai) return; selesai = true; gulir.removeEventListener('scrollend', lanjut); tutup(); };
  gulir.addEventListener('scrollend', lanjut);
  setTimeout(lanjut, 600);                                     // cadangan bila 'scrollend' tidak didukung
  th.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'end' });
}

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
        () => {
          if (tutup2) { BANTU2_BUKA[kar.proj] = true; render(); geserKeBantu2(); }
          else tutupBantu2Halus(() => { BANTU2_BUKA[kar.proj] = false; render(); });
        }, 'is-bantu2');
      t2.setAttribute('aria-expanded', tutup2 ? 'false' : 'true');
      bar.appendChild(t2);
    }
    const kepala = kepalaBlok(judul, null, bar);
    kepala.id = 'kepalaBantu' + no;             // sasaran geserKeBantu2() / tutupBantu2Halus()
    return {
      kelas: 'blk-bantu', kepala,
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
  // 22 Des (Gilang): kalimat petunjuk geser tabel PDRB tidak ditampilkan lagi.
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
    const judulIsian = kar.elas ? 'Perubahan Elastisitas (E)'
      : ind.pdrbMode ? 'Perubahan Laju Pertumbuhan PDRB' : 'Perubahan Laju Pertumbuhan';
    const namaAdj = namaSheetAdj(ind, kar);
    const pref = awalanIsian(kar);
    // Kunci baris hanya bermakna untuk isian yang bisa digeser Auto Adj (laju PDRB tidak punya target).
    const pakaiKunci = !ind.pdrbMode;
    const kepB =kepalaBlok(namaAdj || judulIsian, null, alatIsian(ind, kar, o.kunciR, o.sebutan), '✎ bisa diubah',
      namaAdj ? judulIsian : null);
    kepB.id = 'blokAdj';
    blok.push({
      kelas: 'blk-b',
      kepala: kepB,
      kolom: [{ label: kolomR, kelas: 'k-r' }]
        .concat(py.map(y => ({ grup: o.sebutan, label: String(y), kelas: 'k-isian' })))
        .concat(pakaiKunci ? [{ label: 'Kunci', kelas: 'k-kunci' }] : [])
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
              labBawah ? idSel(o.kodeJ, labBawah, y) : null, des, pakaiKunci ? pref : null)))
            .concat(pakaiKunci ? [selKunci(pref, lab)] : [])
            .concat([selCatatan(o.kodeJ, lab)]);
        }
        if (row.jenis === 'jumlah') {
          const td0 = el('td', 'c-num c-r', fmtLaju(nilaiR(row), 4));
          return [td0].concat(py.map(() => el('td', 'c-isian-jml')))
            .concat(pakaiKunci ? [el('td', 'c-kunci')] : []).concat([el('td', 'c-catatan')]);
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
        kepala: (() => {
          const k = kepalaBlok(namaSheetAdj(ind, kar), null, alatIsian(ind, kar, ind.id + '|' + kar.id + '|elas', sebutan),
            '✎ bisa diubah', 'Perubahan Elastisitas (E)');
          k.id = 'blokAdj';
          return k;
        })(),
        kolom: py.map(y => ({ grup: sebutan, label: String(y), kelas: 'k-isian' }))
          .concat([{ label: 'Kunci', kelas: 'k-kunci' }, { label: 'Catatan', kelas: 'k-cat' }]),
        sel: row => {
          const i = labs.indexOf(row.lab), bawah = labs[i + 1];
          return py.map((y, c) => selIsian(P.elas, row.lab, c, py.length, idSel('elas', row.lab, y),
            bawah ? idSel('elas', bawah, y) : null, 4, 'elas'))
            .concat([selKunci('elas', row.lab), selCatatan('elas', row.lab)]);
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
    'untuk menggerakkan Kesempatan Kerja Lapangan Usaha. Auto Adj menghitung elastisitas dengan faktor pengali sampai Selisih KK ' +
    'terhadap Target = 0.'));
  return w;
}
