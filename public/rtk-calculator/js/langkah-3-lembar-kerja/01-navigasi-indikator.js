/* ═══ js/langkah-3-lembar-kerja/01-navigasi-indikator.js — Bar 11 indikator, dropdown karakteristik, tuju tabel isian ═══ */
'use strict';

function kotakCss(e) {
  const r = e.getBoundingClientRect(), z = zoomHalaman();
  return z === 1 ? r : { left: r.left / z, right: r.right / z, top: r.top / z, bottom: r.bottom / z, width: r.width / z, height: r.height / z };
}

const lebarLayarCss = () => (typeof window.innerWidth === 'number' ? window.innerWidth : 1280) / zoomHalaman();

const tinggiLayarCss = () => (window.innerHeight || 0) / zoomHalaman();

/** Pilih indikator di bar atas — karakteristik kembali ke yang pertama. */
function pilihIndikator(id) {
  const ind = INDIKATOR.find(i => i.id === id);
  if (!ind) return;
  indAktif = id; karAktif = ind.kar[0].id; rumusPop = null; menuInd = null; keAtas = true;
  tujuAdj();
  render();
}

/** Pilih karakteristik di dalam indikator yang sedang dibuka. */
function pilihKar(id) {
  karAktif = id; rumusPop = null; menuInd = null; animKar = true;
  tujuAdj();
  render();
}

/**
 * Karakteristik yang lajunya bisa diisi manual (bisaDiisi) langsung dibuka di tabel Adj-nya (mis.
 * Adj-PUK-Umur-3.A.1): sesudah render, sel isian pertama digulir ke layar dan difokus (arahan mentor, Des 2026).
 * Di layar sempit cukup digulir supaya papan ketik ponsel tidak muncul sendiri.
 */
let TUJU_ADJ = false;

function tujuAdj() {
  const ind = INDIKATOR.find(i => i.id === indAktif);
  const kar = ind && ind.kar.find(k => k.id === karAktif);
  TUJU_ADJ = !!(SIAP && halaman === 'hasil' && ind && kar && bisaDiisi(ind, kar));
}

function sorotTabelAdj() {
  if (!TUJU_ADJ) return;
  TUJU_ADJ = false;
  const sel = $('.cell-isian');
  if (!sel) return;
  const blok = $('#blokAdj');
  const sempit = typeof window !== 'undefined' && window.innerWidth && window.innerWidth < 700;
  if (blok && typeof blok.scrollIntoView === 'function') blok.scrollIntoView({ block: 'nearest', inline: 'nearest' });
  if (!sempit && typeof sel.focus === 'function') {
    try { sel.focus({ preventScroll: true }); } catch (e) { sel.focus(); }
    if (typeof sel.select === 'function') sel.select();
  }
  geserKeKolomIsian(sel, blok);
}

/**
 * Gulir mendatar wadah tabel supaya kolom sel isian pertama tampil utuh tepat di kanan kolom label yang
 * menempel (sticky). Tanpa ini browser hanya menggulir sampai sel "terlihat", sehingga sel itu tertutup
 * kolom label. Bila judul blok (kepala) ikut muat bersama sel isian, gulir berhenti di awal judul blok
 * supaya judul tidak terpotong di balik kolom label.
 */
function geserKeKolomIsian(sel, kepala) {
  if (typeof getComputedStyle !== 'function' || typeof sel.closest !== 'function') return;
  const td = sel.closest('td') || sel;
  let wadah = td.parentElement;
  while (wadah && !(wadah.scrollWidth > wadah.clientWidth && /auto|scroll/.test(getComputedStyle(wadah).overflowX))) {
    wadah = wadah.parentElement;
  }
  if (!wadah || typeof td.getBoundingClientRect !== 'function') return;
  const baris = td.closest('tr');
  const label = baris && baris.firstElementChild;
  const lebarLabel = label && label !== td && getComputedStyle(label).position === 'sticky'
    ? label.getBoundingClientRect().width : 0;
  const kotakTd = td.getBoundingClientRect();
  let kiri = kotakTd.left;
  const th = kepala && typeof kepala.closest === 'function' ? kepala.closest('th') : null;
  if (th && typeof th.getBoundingClientRect === 'function') {
    const kiriTh = th.getBoundingClientRect().left;
    const ruang = wadah.clientWidth - lebarLabel - 12;
    if (kiriTh < kiri && kotakTd.right - kiriTh <= ruang) kiri = kiriTh;
  }
  const geser = kiri - wadah.getBoundingClientRect().left - lebarLabel - 6;
  wadah.scrollLeft = Math.max(0, wadah.scrollLeft + geser);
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
  tujuAdj();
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
const menuKeAtas = r => TAMPILAN === 'lembar' || (r && r.top > tinggiLayarCss() / 2);   // r dalam satuan CSS (kotakCss)

function posisikanMenuInd() {
  const m = $('#menuInd');
  if (!m || !menuInd || !document.querySelector) return;
  const b = tombolMenuInd(menuInd);
  if (!b || typeof b.getBoundingClientRect !== 'function') return;
  const r = kotakCss(b);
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
  if (window.innerHeight) m.style.maxHeight = Math.max(160, tinggiLayarCss() - r.bottom - 18) + 'px';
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
      const r = kotakCss(b);
      const pos = Math.round(r.left) + ',' + Math.round(r.top) + ',' + Math.round(r.bottom);
      // Dropdown ke bawah: atasnya harus 6px di bawah tombol; bila menyimpang (apa pun sebabnya), pasang ulang.
      const rm = typeof m.getBoundingClientRect === 'function' ? kotakCss(m) : null;
      const melenceng = !!rm && (menuKeAtas(r) ? Math.abs(rm.bottom - (r.top - 6)) > 1 : Math.abs(rm.top - (r.bottom + 6)) > 1);
      if (pos !== posTerakhir || melenceng) { posTerakhir = pos; posisikanMenuInd(); }
    }
    ikutMenuId = requestAnimationFrame(langkah);
  };
  ikutMenuId = requestAnimationFrame(langkah);
}

function renderKepala() {
  const bHistA = BERKAS && ((BERKAS.param && BERKAS.param.hA) || BERKAS.hA);
  const bHistZ = BERKAS && ((BERKAS.param && BERKAS.param.hZ) || BERKAS.hZ);
  const sep = '<span class="sirenata-sync-sep" aria-hidden="true">|</span>';
  $('#hdTahun').innerHTML = SIAP ? `data ${P.hA}–${P.hZ}${sep}proyeksi ${P.pA}–${P.pZ}`
    : BERKAS ? `berkas siap dihitung${sep}historis ${bHistA}–${bHistZ}`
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
  bar.onscroll = () => { posisikanMenuInd(); tandaiTepiBarIndikator(); };
  tandaiTepiBarIndikator();
  if (!tandaiTepiBarIndikator.dipasang && typeof window !== 'undefined' && typeof window.addEventListener === 'function') {
    window.addEventListener('resize', tandaiTepiBarIndikator);
    tandaiTepiBarIndikator.dipasang = true;
  }
}

/** Kelas is-lebih-kanan selama masih ada tombol indikator tersembunyi di kanan (CSS menampilkan tepi pudar). */
function tandaiTepiBarIndikator() {
  const bar = $('#indBar');
  if (!bar || typeof bar.scrollWidth !== 'number') return;
  aturKelas(bar, 'is-lebih-kanan', bar.scrollLeft + bar.clientWidth < bar.scrollWidth - 2);
}
