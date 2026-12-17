/* ═══ js/kerangka-aplikasi/07-navbar-lencana-status.js — Lencana status hasil Hitung di navbar
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/02-unduh-data-data-contoh.js ═══ */
'use strict';

/**
 * Lencana status di navbar sementara disembunyikan. Kodenya tetap ada dan
 * tetap dirender ke #hdStatus; ubah ke true untuk menampilkannya lagi (langkah tur ikut kembali).
 */
const LENCANA_STATUS_TAMPIL = false;

/** Lencana status hasil Hitung di navbar; rinciannya muncul saat disorot, bisa dikunci dengan klik. */
function lencanaStatus(st) {
  const w = el('span', 'info-wrap status-wrap');
  const b = el('button', 'status-hasil is-' + st.jenis, st.label);
  b.type = 'button';
  b.title = 'Ringkasan hasil Hitung — arahkan kursor atau klik untuk rincian';
  b.setAttribute('aria-label', 'Status hasil: ' + st.label);
  const pop = el('div', 'info-pop is-' + st.jenis);
  pop.setAttribute('role', 'tooltip');
  pop.innerHTML = '<div class="status-j">' + st.judul + '</div>' + st.detail;
  // Rincian digeser ke kiri secukupnya di layar sempit supaya tidak keluar layar.
  const posisikan = () => {
    const vw = (document.documentElement && document.documentElement.clientWidth) || window.innerWidth || 0;
    if (!vw || typeof b.getBoundingClientRect !== 'function' || !pop.style) return;
    const r = kotakCss(b);
    const lebar = Math.min(520, vw - 32);
    const kiri = Math.min(-8, vw - 16 - lebar - r.left);
    pop.style.width = lebar + 'px';
    pop.style.left = kiri + 'px';
    pop.style.setProperty('--panah-kiri', (10 - kiri) + 'px');
  };
  w.onmouseenter = posisikan;
  b.onfocus = posisikan;
  pasangKunciRincian(w, b, 'info-wrap status-wrap', posisikan);
  w.appendChild(b);
  w.appendChild(pop);
  return w;
}
