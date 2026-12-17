/* ═══ js/kerangka-aplikasi/05-kerangka-halaman.js — render() dan perpindahan halaman
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/03-umum-kerangka.js ═══ */
'use strict';

/* ── Kerangka ─────────────────────────────────────────────────────── */
/**
 * Menyusun ulang halaman (indikator hanya tampil bila sudah Hitung). Posisi gulir
 * dipertahankan; keAtas menggulung ke atas saat pindah halaman/indikator.
 */
function render() {
  const posisi = {};
  $$('.lembar-scroll').forEach(e => {
    if (e.dataset && e.dataset.kunci && e.scrollLeft) posisi[e.dataset.kunci] = e.scrollLeft;
  });
  const gulirY = window.scrollY || 0;
  const masuk = keAtas;
  const karMasuk = animKar;
  animKar = false;

  // Tampilan lembar kerja (Opsi C): tidak ada halaman Unggah Data terpisah — sesudah ada hasil, selalu lembar hasil.
  const lembar = TAMPILAN === 'lembar';
  if (lembar && SIAP && halaman !== 'hasil') halaman = 'hasil';
  renderTombolTampilan();
  renderKepala();
  renderPita();
  renderBarLangkah();
  renderBarIndikator(masuk);
  renderTabLembar();
  sembunyikanRumusMelayang();
  const main = $('#main');
  main.innerHTML = '';
  if (lembar && !SIAP) {
    const pb = panelBukaBerkas();
    if (masuk) pb.className += ' is-masuk';
    main.appendChild(pb);
  } else if (halaman === 'unduh' && SIAP) {
    // Langkah 4 — Unduh Hasil: unduhan Excel & Word di halaman sendiri, bukan di navbar.
    const pu = panelUnduhHasil();
    if (masuk) pu.className += ' is-masuk';
    main.appendChild(pu);
  } else if (halaman !== 'hasil' || !SIAP) {
    // Animasi masuk hanya saat halaman dibuka, bukan tiap parameter diubah.
    const pu = panelUnggah();
    if (masuk) pu.className += ' is-masuk';
    main.appendChild(pu);
  } else {
    const nota = notaTertunda();
    if (nota) main.appendChild(nota);
    const pi = panelIndikator();
    if (masuk) pi.className += ' is-masuk';
    else if (karMasuk) pi.className += ' is-kar-baru';
    main.appendChild(pi);
    const pop = popRumus();
    if (pop) main.appendChild(pop);
  }
  renderMenuInd();
  renderMenuPanduan();
  const modal = jendelaModal();
  if (modal) main.appendChild(modal);

  $$('.lembar-scroll').forEach(e => {
    const v = e.dataset && posisi[e.dataset.kunci];
    if (v) e.scrollLeft = v;
  });
  if (keAtas) { window.scrollTo({ top: 0, behavior: 'auto' }); keAtas = false; }
  else if (gulirY) window.scrollTo({ top: gulirY, behavior: 'auto' });
  posisikanRumusKunci();
  if (fokusBerikut) {
    const f = typeof document.getElementById === 'function'
      ? document.getElementById(fokusBerikut) : $('#' + fokusBerikut);
    const kursor = KURSOR_BERIKUT && KURSOR_BERIKUT.id === fokusBerikut ? KURSOR_BERIKUT : null;
    fokusBerikut = null;
    KURSOR_BERIKUT = null;
    if (f && typeof f.focus === 'function') {
      // Fokus yang dipulihkan (bukan klik pengguna): onfocus sel isian meneruskan penyuntingan & letak kursor.
      // Disimpan sampai dipakai, karena event focus bisa datang belakangan (jendela belum aktif).
      FOKUS_TUNDA = { id: f.id, pos: kursor ? kursor.pos : null };
      f.focus();
      // Mekanik panah/update langsung: kursor kembali ke letak semula; selain itu seluruh isi terpilih.
      if (kursor && kursor.pos !== null && typeof f.setSelectionRange === 'function') {
        const p = Math.min(kursor.pos, String(f.value || '').length);
        f.setSelectionRange(p, p);
      } else if (typeof f.select === 'function') f.select();
    }
  }
  sorotTabelAdj();
  selBaru = null;
  jadwalTur();
  renderStatusSimpan();
  jadwalSimpan();
}

/**
 * Langkah 1 punya tampilan sendiri walau berkas sudah masuk. Berisi BERKAS yang sedang
 * ditampilkan di Langkah 1 (null = halaman Unggah Data menampilkan Konfigurasi Awal). Berkas baru otomatis
 * kembali ke Konfigurasi Awal karena objeknya berbeda.
 */
let LIHAT_L1 = null;

const diLangkah1 = () => !!BERKAS && LIHAT_L1 === BERKAS && halaman === 'unggah' && !MENGHITUNG;

/** 15 Des (Gilang): kotak unggah & data contoh ada di Langkah 2. Sebelum berkas masuk, true = Langkah 2 yang dibuka. */
let BUKA_L2 = false;

/** Pindah halaman ('unggah' | 'hasil' | 'unduh') dan gulung ke atas. l1 = tampilkan Langkah 1 (Unggah Data). */
function keHalaman(h, l1) {
  halaman = h; rumusPop = null; menuInd = null; keAtas = true;
  LIHAT_L1 = l1 && h === 'unggah' ? BERKAS : null;
  if (l1) BUKA_L2 = false;
  if (h === 'hasil') tujuAdj();   // masuk Langkah 3 (tombol Lembar Kerja / bar langkah): langsung ke tabel isian
  render();
}

/** Peringatan: ada berkas baru yang belum dihitung, jadi angka yang tampil masih yang lama. */
function notaTertunda() {
  if (!BERKAS || BERKAS.diterapkan) return null;
  const n = el('div', 'note is-warn nota-atas');
  const lembar = TAMPILAN === 'lembar';
  n.innerHTML = '<b>Angka di bawah belum diperbarui.</b> Berkas <b>' + esc(BERKAS.nama) +
    '</b> beserta parameternya sudah siap, tetapi belum dihitung — ini muncul juga ' +
    'kalau parameter baru saja diubah. ' +
    (lembar ? 'Tekan <b>Hitung</b> di pita atas supaya hasilnya memakai setelan terbaru.'
            : 'Buka <b>Langkah 2 — Unggah Data</b> lalu tekan <b>Hitung</b> supaya hasilnya memakai setelan terbaru.');
  const b = el('button', 'mini nota-aksi', lembar ? 'Hitung sekarang' : 'Ke Unggah Data');
  b.type = 'button';
  b.onclick = lembar ? tekanHitung : () => keHalaman('unggah');
  n.appendChild(b);
  return n;
}
