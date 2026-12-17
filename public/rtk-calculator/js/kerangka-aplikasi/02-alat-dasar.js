/* ═══ js/kerangka-aplikasi/02-alat-dasar.js — Alat kecil dipakai semua langkah: $, el, esc, format angka, ikon SVG
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/01-umum-dasar.js, app/04-umum-bar-langkah-halaman.js, app/05-lembar-kerja-tampilan-excel.js ═══ */
'use strict';

const $ = s => document.querySelector(s);

const $$ = s => Array.prototype.slice.call(document.querySelectorAll(s));

const el = (t, cls, txt) => { const e = document.createElement(t); if (cls) e.className = cls; if (txt != null) e.textContent = txt; return e; };

/** Amankan teks dari luar program (nama berkas, isi sel Excel, pesan galat) sebelum masuk HTML. */
const esc = s => String(s == null ? '' : s).replace(/[&<>"']/g,
  c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);

/* ── Perbesaran halaman (Aksesibilitas · Teks Besar, 8 Des; dipasang kembali 15 Des) ──────────
   Teks Besar memakai CSS zoom di <html>. getBoundingClientRect() & innerWidth/innerHeight memberi ukuran
   SESUDAH diperbesar, sedangkan style.left/top & offsetWidth memakai ukuran SEBELUM diperbesar. Popup
   position:fixed karena itu memakai kotakCss()/lebarLayarCss()/tinggiLayarCss() supaya tetap menempel pada
   tombolnya. Tanpa zoom, ketiganya sama persis dengan nilai aslinya. */

function zoomHalaman() {
  try { return parseFloat(getComputedStyle(document.documentElement).zoom) || 1; } catch (e) { return 1; }
}

/* ── Format angka ─────────────────────────────────────────────────── */
/** "-0,00" (sisa pembulatan, mis. −1e-10) ditampilkan "0,00": minus hanya bila ada digit bukan nol. */
const tanpaMinusNol = s => (/[1-9]/.test(s) ? s : s.replace(/^[-−]/, ''));

function fmt(v, persen) {
  if (v === null || v === undefined || !isFinite(v)) return '–';
  const d = persen ? P.desPersen : P.desOrang;
  return tanpaMinusNol(v.toLocaleString('id-ID', { minimumFractionDigits: d, maximumFractionDigits: d }));
}

const fmtP = v => fmt(v, true);

const fmtFull = v => (v === null || v === undefined || !isFinite(v)) ? '' :
  v.toLocaleString('id-ID', { maximumFractionDigits: 10 });

const fmtJam = () => new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });

/**
 * Ikon garis (SVG) untuk judul jendela, pintasan, dan tombol kecil — satu gaya dengan SVG_UG, warna = currentColor.
 * Dipakai sebagai pengganti emoji supaya tampilannya sama di semua sistem operasi. Ikon berkas Excel tetap gambar Excel.
 */
const GARIS = 'fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';

const SVG_IKON = {
  grafik: '<svg width="24" height="24" viewBox="0 0 24 24" ' + GARIS + '><path d="M4 20h16"/><path d="M7 16v-5M12 16V7M17 16v-9"/></svg>',
  papan: '<svg width="24" height="24" viewBox="0 0 24 24" ' + GARIS + '><rect x="5" y="4" width="14" height="17" rx="2"/>' +
    '<path d="M9 2.5h6v3H9z"/><path d="M8.5 11h7M8.5 15h5"/></svg>',
  salin: '<svg width="24" height="24" viewBox="0 0 24 24" ' + GARIS + '><rect x="9" y="9" width="11" height="11" rx="2"/>' +
    '<path d="M5 15V6a2 2 0 0 1 2-2h8"/></svg>',
  info: '<svg width="16" height="16" viewBox="0 0 24 24" ' + GARIS + '><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>',
  suaraNyala: '<svg width="18" height="18" viewBox="0 0 24 24" ' + GARIS + '><path d="M4 9h3l5-4v14l-5-4H4z"/>' +
    '<path d="M16 9.5a3.5 3.5 0 0 1 0 5M18.5 7a7 7 0 0 1 0 10"/></svg>',
  suaraMati: '<svg width="18" height="18" viewBox="0 0 24 24" ' + GARIS + '><path d="M4 9h3l5-4v14l-5-4H4z"/>' +
    '<path d="m16 10 5 5M21 10l-5 5"/></svg>'
};

/** Span ikon SVG (dekoratif, disembunyikan dari pembaca layar). */
function ikonSvg(kelas, svg) {
  const s = el('span', kelas);
  s.setAttribute('aria-hidden', 'true');
  s.innerHTML = svg;
  return s;
}

/** Gulir ke elemen ber-id lalu beri kilatan singkat supaya mata langsung menemukannya. */
function sorotBagian(id) {
  const t = $('#' + id);
  if (!t) return;
  const gerak = !(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
  if (typeof t.scrollIntoView === 'function') t.scrollIntoView({ behavior: gerak ? 'smooth' : 'auto', block: 'center' });
  t.className = t.className.replace(/ is-dituju/g, '');
  void t.offsetWidth;
  t.className += ' is-dituju';
  setTimeout(() => { t.className = t.className.replace(/ is-dituju/g, ''); }, 1800);
  if (id === 'btnHitung' && typeof t.focus === 'function') t.focus({ preventScroll: true });
}

/** Tambah/lepas satu kelas tanpa classList (aman juga untuk DOM tiruan di uji). */
function aturKelas(e, nama, nyala) {
  if (!e) return;
  const ada = (' ' + e.className + ' ').indexOf(' ' + nama + ' ') >= 0;
  if (nyala && !ada) e.className += ' ' + nama;
  if (!nyala && ada) e.className = (' ' + e.className + ' ').replace(' ' + nama + ' ', ' ').trim();
}
