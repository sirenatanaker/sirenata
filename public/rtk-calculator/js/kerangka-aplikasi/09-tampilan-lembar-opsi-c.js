/* ═══ js/kerangka-aplikasi/09-tampilan-lembar-opsi-c.js — Tampilan lembar ala Excel (Opsi C, sedang tidak dipakai)
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/05-lembar-kerja-tampilan-excel.js ═══ */
'use strict';

/* ── Tampilan "Lembar kerja" ala Excel (Opsi C — uji coba, bisa ditukar dengan tampilan langkah) ── */
/**
 * Dua tampilan memakai mesin, data, dan tabel yang sama — hanya bingkainya berbeda:
 *  · 'langkah' (Opsi A): bar 4 langkah + bar indikator berdropdown + halaman Unggah Data.
 *  · 'lembar'  (Opsi C): pita atas (Berkas · Parameter · Hitung) + tab lembar di bawah seperti
 *    sheet Excel; tanpa berkas, isi halaman berupa jendela "Buka berkas".
 * Pilihan disimpan di browser (rtk-tampilan).
 */
const KUNCI_TAMPILAN = 'rtk-tampilan';

/**
 * Opsi C disimpan (commit 66d7140) tetapi SEDANG TIDAK DIPAKAI — keputusan pengguna: pakai Opsi A dulu.
 * false = tombol tukar disembunyikan & tampilan selalu 'langkah' (pilihan lama di browser diabaikan).
 * Ubah ke true untuk menyalakan lagi tombol "Tampilan Excel".
 */
const OPSI_C_AKTIF = false;

let TAMPILAN = (() => {
  if (!OPSI_C_AKTIF) return 'langkah';
  try { return window.localStorage && window.localStorage.getItem(KUNCI_TAMPILAN) === 'lembar' ? 'lembar' : 'langkah'; }
  catch (e) { return 'langkah'; }
})();

/** Jendela parameter di pita sedang terbuka? */
let pitaParam = false;

function gantiTampilan(t) {
  TAMPILAN = t === 'lembar' ? 'lembar' : 'langkah';
  try { if (window.localStorage) window.localStorage.setItem(KUNCI_TAMPILAN, TAMPILAN); } catch (e) { /* cukup di memori */ }
  pitaParam = false; menuInd = null; rumusPop = null;
  if (TAMPILAN === 'lembar' && SIAP) halaman = 'hasil';
  if (TUR) tutupTur();
  keAtas = true;
  render();
}

/** Tombol tukar tampilan di navbar (#btnTampilan, ada di index.html). */
function renderTombolTampilan() {
  const b = $('#btnTampilan');
  if (!b) return;
  // Opsi C sedang tidak dipakai: tombol tukar disembunyikan.
  b.hidden = !OPSI_C_AKTIF;
  if (b.style) b.style.display = OPSI_C_AKTIF ? '' : 'none';
  const lembar = TAMPILAN === 'lembar';
  b.setAttribute('aria-pressed', lembar ? 'true' : 'false');
  b.title = lembar ? 'Kembali ke tampilan langkah (Unduh Data → Hitung → Hasil)'
                   : 'Coba tampilan lembar kerja ala Excel (pita atas + tab lembar di bawah)';
  const l = b.querySelector ? b.querySelector('.tt-label') : null;
  if (l) l.textContent = lembar ? 'Tampilan Langkah' : 'Tampilan Excel';
  const i = b.querySelector ? b.querySelector('.tt-icon') : null;
  if (i) i.textContent = lembar ? '☰' : '⊞';
  if (document.documentElement && typeof document.documentElement.setAttribute === 'function') {
    document.documentElement.setAttribute('data-tampilan', TAMPILAN);
  }
}

/** Pita atas (tampilan lembar): Berkas · Parameter · Hitung. */
function renderPita() {
  const w = $('#pita');
  if (!w) return;
  w.innerHTML = '';
  if (TAMPILAN !== 'lembar') { w.className = 'pita-kerja is-sembunyi'; pitaParam = false; return; }
  w.className = 'pita-kerja';
  const grup = (judul, id, kelas) => {
    const g = el('div', 'pita-g' + (kelas ? ' ' + kelas : ''));
    if (id) g.id = id;
    g.appendChild(el('div', 'pita-k', judul));
    const isi = el('div', 'pita-i');
    g.appendChild(isi);
    return { g, isi };
  };
  const tombol = (teks, aksi, kelas, id) => {
    const b = el('button', 'pita-btn' + (kelas ? ' ' + kelas : ''), teks);
    b.type = 'button';
    if (id) b.id = id;
    b.onclick = aksi;
    return b;
  };
  const sudah = !!(BERKAS && SIAP && BERKAS.diterapkan);

  // Tombol Hitung dibuat lebih dulu: formulir parameter memakainya (nonaktif bila isian salah).
  const h = el('button', 'pita-hitung' + (!BERKAS || MENGHITUNG ? ' is-off' : sudah ? '' : ' is-siap'));
  h.id = 'pitaHitung'; h.type = 'button';
  h.innerHTML = SVG_UG.hitung + '<span>' + (MENGHITUNG ? 'Menghitung…' : sudah ? 'Hitung ulang' : 'Hitung') + '</span>';
  h.title = BERKAS ? 'Jalankan rumus RTK Makro atas berkas ini' : 'Buka berkas Excel dulu';
  if (!BERKAS || MENGHITUNG) h.setAttribute('aria-disabled', 'true');
  h.onclick = tekanHitung;

  // 1. Berkas
  const gb = grup('Berkas', 'pitaBerkas');
  if (BERKAS) {
    const n = el('span', 'pita-nama', BERKAS.nama || 'Berkas');
    n.title = BERKAS.nama || '';
    gb.isi.appendChild(n);
    gb.isi.appendChild(el('span', 'pita-lencana ' + (BERKAS.diterapkan ? 'is-ok' : 'is-tunggu'),
      BERKAS.diterapkan ? 'sudah dihitung' : 'menunggu dihitung'));
    gb.isi.appendChild(tombol('Reset', konfirmasiGanti, '', 'pitaGanti'));
  } else {
    gb.isi.appendChild(el('span', 'pita-kosong', 'Belum ada berkas'));
    gb.isi.appendChild(tombol('Buka berkas…', () => {
      const f = $('#fileIn');
      if (f && typeof f.click === 'function') f.click();
    }, 'is-utama', 'pitaBuka'));
  }
  w.appendChild(gb.g);

  // 2. Parameter — satu tombol ringkas; klik membuka formulir lengkap di bawahnya
  const gp = grup('Parameter', 'pitaParamG', 'pita-g-param');
  if (BERKAS && BERKAS.param) {
    const pr = BERKAS.param;
    const b = el('button', 'pita-param' + (pitaParam ? ' is-buka' : ''));
    b.id = 'pitaParam'; b.type = 'button';
    b.setAttribute('aria-expanded', pitaParam ? 'true' : 'false');
    b.innerHTML = '<span>Historis <b>' + esc(pr.hA) + '–' + esc(pr.hZ) + '</b></span>' +
      '<span>Proyeksi <b>' + esc(pr.pA) + '–' + esc(pr.pZ) + '</b></span>' +
      '<span>' + LABEL_TAHUN_DASAR + ' <b>' + esc(pr.thDasar) + '</b></span>' +
      '<span class="pita-ubah">' + (pitaParam ? 'Tutup' : '✎ Ubah') + '</span>';
    b.onclick = () => { pitaParam = !pitaParam; renderPita(); };
    gp.isi.appendChild(b);
    if (pitaParam) {
      const pop = el('div', 'pita-pop panel-unggah');
      pop.id = 'pitaParamPop';
      const k = kartuParameter({ hitung: h }, true);
      if (k) pop.appendChild(k);
      const bar = el('div', 'pita-pop-bar');
      bar.appendChild(tombol('Selesai', () => { pitaParam = false; renderPita(); }, 'is-utama'));
      pop.appendChild(bar);
      gp.isi.appendChild(pop);
    }
  } else {
    gp.isi.appendChild(el('span', 'pita-kosong', 'Terisi otomatis dari berkas'));
  }
  w.appendChild(gp.g);

  // 3. Hitung
  const gh = grup('Hitung', 'pitaHitungG', 'pita-g-hitung');
  gh.isi.appendChild(h);
  w.appendChild(gh.g);
}

/**
 * Tab lembar di bawah (tampilan lembar): 11 indikator seperti tab sheet Excel. Indikator yang punya
 * beberapa karakteristik membuka dropdown ke atas (sama seperti bar indikator tampilan langkah);
 * karakteristik yang sedang dibuka tertulis di samping judul halaman.
 */
function renderTabLembar() {
  const w = $('#tabLembar');
  if (!w) return;
  // Posisi gulir baris tab dipertahankan saat digambar ulang (supaya tab yang diklik tidak "lari").
  const lama = w.querySelector ? w.querySelector('.tl-ind') : null;
  const gulirLama = lama && typeof lama.scrollLeft === 'number' ? lama.scrollLeft : 0;
  w.innerHTML = '';
  if (TAMPILAN !== 'lembar' || !SIAP) { w.className = 'tab-lembar is-sembunyi'; return; }
  w.className = 'tab-lembar';
  const r2 = el('div', 'tl-baris tl-ind');
  r2.setAttribute('role', 'tablist');
  r2.setAttribute('aria-label', 'Indikator');
  INDIKATOR.forEach(i => {
    const on = i.id === indAktif;
    const b = el('button', 'tl-tab tl-tab-ind' + (on ? ' is-on' : ''));
    b.type = 'button'; b.dataset.ind = i.id;
    b.setAttribute('role', 'tab');
    b.setAttribute('aria-selected', on ? 'true' : 'false');
    b.title = i.judul;
    b.appendChild(el('span', 'tl-no', String(i.no)));
    b.appendChild(el('span', null, i.label));
    if (pakaiDropdown(i)) {
      const buka = menuInd === i.id;
      if (buka) b.className += ' is-buka';
      b.setAttribute('aria-haspopup', 'menu');
      b.setAttribute('aria-expanded', buka ? 'true' : 'false');
      b.title = i.judul + ' — pilih ' + (i.hasilMode ? 'kelompok' : 'karakteristik');
      b.appendChild(el('span', 'ib-caret', '▴'));
      b.onclick = () => bukaMenuInd(i.id);
      b.onkeydown = e => {
        if (e.key === 'ArrowUp' && menuInd !== i.id) { e.preventDefault(); bukaMenuInd(i.id); }
      };
    } else {
      b.onclick = () => pilihIndikator(i.id);
    }
    r2.appendChild(b);
  });
  r2.onscroll = posisikanMenuInd;
  w.appendChild(r2);
  r2.scrollLeft = gulirLama;
  // Tab yang dropdown-nya terbuka (atau tab aktif) digeser masuk ke layar bila tersembunyi.
  [w.querySelector ? w.querySelector(menuInd ? '.tl-ind .is-buka' : '.tl-ind .is-on') : null]
    .forEach(t => {
      const p = t && t.parentNode;
      if (!p || typeof t.offsetLeft !== 'number' || !p.clientWidth) return;
      if (t.offsetLeft < p.scrollLeft || t.offsetLeft + t.offsetWidth > p.scrollLeft + p.clientWidth) {
        p.scrollLeft = Math.max(0, t.offsetLeft - 24);
      }
    });
}

/** Isi halaman tampilan lembar sebelum ada hasil: jendela "Buka berkas" di atas lembar kosong. */
function panelBukaBerkas() {
  const w = el('div', 'panel panel-unggah lb-wrap');
  const kartu = el('section', 'ug-kartu lb-kartu');
  kartu.setAttribute('role', 'dialog');
  kartu.setAttribute('aria-label', BERKAS ? 'Berkas siap dihitung' : 'Buka berkas Excel');
  const pad = el('div', 'ug-pad');
  const kepala = el('div', 'ug-kepala');
  kepala.appendChild(el('p', 'ug-label ug-alis', 'Lembar kerja RTK Makro'));
  kepala.appendChild(el('h2', 'ug-h2', MENGHITUNG ? 'Menghitung…' : BERKAS ? 'Berkas siap dihitung' : 'Buka berkas Excel'));
  kepala.appendChild(el('p', 'ug-lede', !BERKAS
    ? 'Mulai dengan membuka berkas Template RTK Makro (.xlsx). Sesudah itu, periksa parameter dan tekan Hitung di pita atas.'
    : 'Parameter sudah terisi otomatis dari berkas (lihat pita atas — klik ✎ Ubah bila perlu). Tekan Hitung di pita atas untuk menjalankan rumus.'));
  pad.appendChild(kepala);
  pad.appendChild(zonaUnggah());
  if (!BERKAS) {
    // Belum punya berkas: kartu unduh template yang sama dengan Langkah 1 (v195).
    // 16 Des (Mas Heril): tombol "Coba dengan data contoh" dihapus.
    pad.appendChild(kartuTemplateL1());
  } else {
    const n = el('div', 'ug-note');
    n.innerHTML = SVG_UG.hitung + '<span><b>Langkah berikutnya:</b> tekan tombol <b>Hitung</b> di pita atas. ' +
      'Hasilnya tampil sebagai lembar-lembar; pindah lembar lewat tab di bagian bawah layar, seperti di Excel.</span>';
    pad.appendChild(n);
  }
  kartu.appendChild(pad);
  w.appendChild(kartu);
  return w;
}
