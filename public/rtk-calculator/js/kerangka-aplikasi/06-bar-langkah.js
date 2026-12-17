/* ═══ js/kerangka-aplikasi/06-bar-langkah.js — Bar 4 langkah (atas halaman & navbar)
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/04-umum-bar-langkah-halaman.js ═══ */
'use strict';

/**
 * Langkah yang sedang dibuka — mengikuti HALAMAN, bukan hanya keadaan data:
 * halaman hasil = 4; Unggah Data: menghitung = 3, ada berkas = 2 (Periksa parameter), kosong = 1.
 */
/**
 * 4 langkah (sama dengan mesin RTK mentor):
 * 1 Unggah Data · 2 Konfigurasi Awal (parameter + tombol Hitung) · 3 Lembar Kerja (halaman indikator,
 * semua angka hasil hitung) · 4 Unduh Hasil (halaman unduhan Excel & Word).
 */
function langkahAktif() {
  if (halaman === 'unduh' && SIAP) return 4;
  if (halaman === 'hasil' && SIAP) return 3;
  if (MENGHITUNG) return 3;
  if (diLangkah1()) return 1;
  return BERKAS || (BUKA_L2 && halaman === 'unggah') ? 2 : 1;
}

/**
 * Bar langkah: Unggah Data → Konfigurasi Awal → Lembar Kerja → Unduh Hasil. Tampil di halaman Unggah Data
 * dan (sebagai langkah mini di navbar) di Lembar Kerja & Unduh Hasil, jadi pengguna selalu tahu posisinya.
 */
function daftarLangkah() {
  const sudahMasuk = !!BERKAS;
  const sudahHitung = !!(SIAP && BERKAS && BERKAS.diterapkan);
  const aktif = langkahAktif();
  const status = i => aktif === i ? 'now'
    : i === 1 ? (sudahMasuk ? 'done' : '')
    : i === 2 ? ((aktif > 2 || sudahHitung) ? 'done' : '')
    : i === 3 ? (sudahHitung ? 'done' : '')   // Lembar Kerja sudah terisi (✓) begitu Hitung dijalankan
    : '';
  // [label, keterangan, status, label pendek (langkah mini di navbar)] — keterangan "Langkah N" tampil di atas nama.
  return [
    ['Unduh Template',   'Langkah 1', status(1), 'Unduh Template'],
    ['Unggah Data',      'Langkah 2', status(2), 'Unggah Data'],
    ['Lembar Kerja',     'Langkah 3', status(3), 'Lembar Kerja'],
    ['Unduh Hasil',      'Langkah 4', status(4), 'Unduh Hasil']
  ];
}

/** Lingkaran nomor langkah: angka TETAP tampil; langkah selesai diberi lencana ✓ kecil. */
function dotLangkah(kelas, i, s) {
  const d = el('span', kelas, String(i + 1));
  if (s === 'done') d.appendChild(el('span', 'dot-cek', '✓'));
  return d;
}

function barLangkah() {
  const langkah = daftarLangkah();
  // Langkah BISA DIKLIK untuk pindah halaman (navbar tidak punya tombol pindah).
  // Langkah yang belum bisa dibuka (mis. Lembar Kerja sebelum Hitung) bertanda terkunci; bila diklik,
  // keLangkah() memberi tahu apa yang perlu dilakukan dulu. Langkah yang sedang dibuka tidak bisa diklik.
  const w = el('ol', 'steps');
  w.setAttribute('aria-label', 'Tahapan kerja — klik langkah untuk pindah halaman');
  const sudahHitung = !!(SIAP && BERKAS && BERKAS.diterapkan);
  // Langkah 2 selalu bisa dibuka (15 Des): kotak unggah berkas ada di sana.
  const bisaBuka = i => i <= 1 ? true : sudahHitung;
  langkah.forEach(([l, sub, s], i) => {
    const kunci = s !== 'now' && !bisaBuka(i);
    // Tiga wujud yang berbeda — siap dibuka (biru muda + "Siap"), terkunci (pudar + gembok),
    // sedang dibuka (tidak berubah saat disorot). Langkah selesai tetap hijau ✓.
    const siap = !s && !kunci;
    const d = el('li', 'step' + (s ? ' is-' + s : '') + (kunci ? ' is-terkunci' : '') + (siap ? ' is-siap' : ''));
    const ket = s === 'done' ? ' (selesai)' : s === 'now' ? ' (sedang dikerjakan)' : kunci ? ' (belum bisa dibuka)' : ' (siap dibuka)';
    d.setAttribute('aria-label', 'Langkah ' + (i + 1) + ': ' + l + ket);
    if (s === 'now') d.setAttribute('aria-current', 'step');
    else {
      d.setAttribute('role', 'button');
      d.setAttribute('tabindex', '0');
      // Keterangan sama dengan pesan yang muncul saat diklik.
      d.title = kunci ? (!BERKAS ? 'Unggah berkas Excel di Langkah 2 dulu' : 'Tekan Hitung di Langkah 2 dulu')
        : 'Buka Langkah ' + (i + 1) + ' — ' + l;
      d.onclick = () => keLangkah(i + 1);
      d.onkeydown = e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); keLangkah(i + 1); } };
    }
    d.appendChild(dotLangkah('step-dot', i, s));
    const t = el('span', 'step-txt');
    // Seperti mesin RTK mentor: "Langkah N" kecil di atas, nama langkah di bawahnya.
    t.appendChild(el('span', 'step-sub', sub));
    t.appendChild(el('b', 'step-l', l));
    d.appendChild(t);
    
    if (kunci) {
      const g = el('span', 'step-gembok');
      g.setAttribute('aria-hidden', 'true');
      g.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" ' +
        'stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>';
      d.appendChild(g);
    }
    w.appendChild(d);
  });
  return w;
}

/**
 * Menuju bagian sebuah langkah (gulir & sorot). Bar langkah kini hanya status (tidak bisa diklik);
 * fungsi ini tetap dipakai pemanggil lain/uji. Langkah 2–4 baru bisa setelah berkas Excel dimasukkan.
 */
function keLangkah(i) {
  // Belum ada berkas: Langkah 2 dibuka (kotak unggah ada di sana); Langkah 3–4 diberi tahu untuk mengunggah dulu.
  if (i > 1 && !BERKAS) {
    BUKA_L2 = true;
    if (halaman !== 'unggah') keHalaman('unggah');
    else { keAtas = true; render(); }
    if (i > 2) {
      notify('warn', 'Unggah berkas Excel dulu',
        'Langkah ' + i + ' baru bisa dibuka setelah berkas diunggah di <b>Langkah 2 — Unggah Data</b>. ' +
        'Pilih berkasnya, atau unduh template Excel di Langkah 1 bila belum punya.', 0, { kunci: 'langkah' });
      sorotBagian('kotakUnggah');
    }
    return;
  }
  if (i >= 3) {
    const tuju = i === 4 ? 'unduh' : 'hasil';
    if (SIAP && BERKAS.diterapkan) { if (halaman !== tuju) keHalaman(tuju); return; }
    if (halaman !== 'unggah' || diLangkah1()) keHalaman('unggah');
    notify('warn', 'Tekan Hitung dulu',
      (i === 4 ? 'Hasil baru bisa diunduh' : 'Lembar Kerja baru terisi') +
      ' setelah tombol <b>Hitung</b> di <b>Langkah 2 — Unggah Data</b> dijalankan atas berkas ini.', 0, { kunci: 'langkah' });
    sorotBagian('btnHitung');
    return;
  }
  // Dari Lembar Kerja / Unduh Hasil: kembali ke Unggah Data dulu (berkas, hasil, dan laju tetap), lalu sorot bagiannya.
  // Langkah 1 membuka tampilan Unggah Data sendiri (Langkah 1 tersorot), bukan Konfigurasi Awal.
  if (i === 1) {
    keHalaman('unggah', true);
    sorotBagian('kartuTemplate');
    return;
  }
  if (halaman !== 'unggah' || diLangkah1()) keHalaman('unggah');
  sorotBagian($('#kartuParam') ? 'kartuParam' : 'kartuBerkas');
}

/**
 * Langkah mini di navbar: di halaman hasil bar 4 langkah pindah ke tengah
 * navbar sebagai satu pil kecil — ✓ Berkas — ✓ Parameter — ✓ Hitung — ④ Lihat hasil — supaya tabel dapat
 * ruang lebih. Tetap HANYA PENANDA STATUS (tidak bisa diklik). Di layar sempit hanya langkah aktif bertulisan.
 */
function barLangkahMini() {
  const w = el('ol', 'mini-langkah');
  w.setAttribute('aria-label', 'Tahapan kerja');
  daftarLangkah().forEach(([l, , s, pendek], i) => {
    const d = el('li', 'ml' + (s ? ' is-' + s : ''));
    const ket = s === 'done' ? ' (selesai)' : s === 'now' ? ' (sedang dikerjakan)' : '';
    d.setAttribute('aria-label', 'Langkah ' + (i + 1) + ': ' + l + ket);
    d.title = 'Langkah ' + (i + 1) + ' — ' + l + ket;
    if (s === 'now') d.setAttribute('aria-current', 'step');
    d.appendChild(dotLangkah('ml-dot', i, s));
    d.appendChild(el('span', 'ml-l', pendek));
    w.appendChild(d);
  });
  return w;
}

/** Gambar bar langkah: di #langkahBar (halaman Unggah Data) atau sebagai langkah mini di navbar (#hdLangkah, halaman hasil). */
function renderBarLangkah() {
  const w = $('#langkahBar');
  if (!w) return;
  w.innerHTML = '';
  const hd = $('#hdLangkah');
  // Lembar Kerja & Unduh Hasil memakai bar 4 langkah yang SAMA dengan Langkah 1–2
  // (bentuk panah, "Langkah N" + nama), bukan langkah mini di navbar. barLangkahMini() disimpan bila diperlukan lagi.
  const diNavbar = false;
  if (hd) {
    hd.innerHTML = '';
    hd.hidden = true;
  }
  w.className = 'langkah-bar panel-unggah';
  if (TAMPILAN === 'lembar' || diNavbar) return;  // lembar kerja memakai pita & tab lembar; hasil memakai navbar
  w.appendChild(barLangkah());
}
