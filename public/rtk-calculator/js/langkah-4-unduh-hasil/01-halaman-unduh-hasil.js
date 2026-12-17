/* ═══ js/langkah-4-unduh-hasil/01-halaman-unduh-hasil.js — Halaman Unduh Hasil (Excel & Word)
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/17-unduh-hasil.js ═══ */
'use strict';

/**
 * Langkah 4 — Unduh Hasil: halaman sendiri berisi dua unduhan:
 * Excel (Template RTK Makro lengkap, sama dengan tombol "Unduh Data" lama) dan Word (laporan berformat
 * buku RTKD, unduh-word.js). Tidak menghitung apa pun — hanya mengemas angka yang sudah ada.
 */
const SVG_UNDUH = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" ' +
  'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg>';

function panelUnduhHasil() {
  const w = el('div', 'panel panel-unggah');
  const kartuUtama = el('section', 'ug-kartu unduh-utama');
  const pad = el('div', 'ug-pad');
  // Judul dikelompokkan seperti Langkah 1–2 supaya jaraknya sama (bukan berjarak 24px per baris).
  const kepala = el('div', 'ug-kepala');
  kepala.appendChild(el('p', 'ug-label ug-alis', 'Langkah 4 dari 4'));
  kepala.appendChild(el('h2', 'ug-h2', 'Unduh Hasil'));
  kepala.appendChild(el('p', 'ug-lede', 'Hasil perhitungan sudah siap. Pilih bentuk unduhan yang Anda perlukan.'));
  pad.appendChild(kepala);
  const r = el('div', 'unduh-ringkas');
  const item = (lab, isi) => { const s = el('span'); s.appendChild(document.createTextNode(lab + ' ')); s.appendChild(el('b', null, isi)); r.appendChild(s); };
  if (P.daerah) item('Daerah:', P.daerah);
  item('Data:', P.hA + '–' + P.hZ);
  item('Proyeksi:', P.pA + '–' + P.pZ);
  item(LABEL_TAHUN_DASAR + ':', String(P.thDasar));
  // Status dengan kata yang jelas, rinciannya di catatan tepat di bawah.
  const st = STATUS_HASIL;
  if (st) item('Status:', st.jenis === 'ok' ? 'Terverifikasi' : st.jenis === 'warn' && !st.perluDiperiksa ? 'Data belum lengkap' : 'Perlu diperiksa');
  pad.appendChild(r);
  const catStatus = catatanStatusUnduh(st);
  if (catStatus) pad.appendChild(catStatus);
  if (BERKAS && !BERKAS.diterapkan) {
    const n = el('div', 'note is-warn');
    n.appendChild(el('p', null, 'Ada berkas atau parameter baru yang belum dihitung. Tekan Hitung di Langkah 2: ' +
      'Unggah Data terlebih dahulu agar unduhan memakai angka terbaru.'));
    pad.appendChild(n);
  }

  const grid = el('div', 'unduh-grid');
  const kartu = (jenis, ikon, judul, format, poin, teksTombol, id, aksi) => {
    const k = el('section', 'unduh-kartu is-' + jenis);
    const h = el('div', 'unduh-kartu-h');
    // Ikon yang sudah ada — Excel = icons8-excel-24.png (sama dengan kartu berkas), Word = Font Awesome fa-file-word.
    const ik = el('span', 'unduh-ikon is-' + jenis);
    ik.setAttribute('aria-hidden', 'true');
    ik.innerHTML = ikon;
    h.appendChild(ik);
    const t = el('div');
    t.appendChild(el('div', 'unduh-j', judul));
    t.appendChild(el('div', 'unduh-format', format));
    h.appendChild(t);
    k.appendChild(h);
    const ul = el('ul');
    poin.forEach(p => ul.appendChild(el('li', null, p)));
    k.appendChild(ul);
    // Ikon unduh SVG + jarak (glyph ⤓ sebelumnya menempel ke tulisan).
    const b = el('button', 'ug-btn ug-btn-primer');
    b.innerHTML = SVG_UNDUH + '<span>' + esc(teksTombol) + '</span>';
    b.type = 'button'; b.id = id;
    b.onclick = aksi;
    k.appendChild(b);
    grid.appendChild(k);
  };
  kartu('xlsx', '<i class="fa-solid fa-file-excel"></i>', 'Unduh Excel', 'Data & hasil perhitungan (.xlsx)', [
    'Berisi seluruh data historis dan hasil perhitungan proyeksi.',
    'Dapat dibuka kembali di mesin ini untuk melanjutkan pekerjaan.'
  ], 'Unduh Excel', 'btnUnduhExcel', () => unduhDataTemplate());
  kartu('docx', '<i class="fa-solid fa-file-word"></i>', 'Unduh Word', 'Laporan Rencana Tenaga Kerja Makro (.docx)', [
    'Dokumen laporan yang sudah memuat seluruh tabel hasil perhitungan.',
    'Lengkapi bagian bertanda "..." sebelum dokumen digunakan.'
  ], 'Unduh Word', 'btnUnduhWord', () => {
    if (typeof unduhLaporanWord === 'function') unduhLaporanWord();   // didefinisikan di unduh-word.js
    else notify('bad', 'Laporan Word belum termuat', 'Berkas <code>unduh-word.js</code> tidak termuat. Muat ulang halaman.');
  });
  pad.appendChild(grid);
  kartuUtama.appendChild(pad);
  w.appendChild(kartuUtama);
  return w;
}

/**
 * Catatan status di halaman Unduh Hasil: sebut tabel yang kurang / cek yang gagal,
 * tegaskan hasil tetap bisa diunduh, dan beri jalan ke Lembar Kerja untuk memeriksanya. null bila semua beres.
 */
function catatanStatusUnduh(st) {
  if (!st || st.jenis === 'ok') return null;
  const kurang = st.kurang || [], gagal = st.gagal || [];
  const n = el('div', 'unduh-status is-' + st.jenis);
  n.setAttribute('role', 'note');
  const ik = el('span', 'unduh-status-ik', 'i');
  ik.setAttribute('aria-hidden', 'true');
  n.appendChild(ik);
  const isi = el('div', 'unduh-status-isi');
  const nH = kurang.filter(a => a.status === 'hilang').length, nK = kurang.length - nH;
  const sebut = kurang.slice(0, 4).map(a => esc(a.ind + ' · ' + a.kar) + ' <span class="unduh-status-kode">' + esc(a.hist) + '</span>');
  const lebih = kurang.length > 4 ? ' dan ' + (kurang.length - 4) + ' lainnya' : '';
  const p = el('p');
  let html = '';
  if (gagal.length) html += '<b>' + gagal.length + ' pemeriksaan konsistensi tidak lulus</b> (' + gagal.map(esc).join(', ') + '). ';
  if (kurang.length) {
    html += '<b>' + [nH ? nH + ' tabel tidak ada di berkas' : '', nK ? nK + ' tabel masih kosong' : ''].filter(Boolean).join(' dan ') +
      '</b>: ' + sebut.join(', ') + lebih + '. ';
  }
  const kuning = st.kuning || [];
  if (kuning.length) {
    html += '<b>' + kuning.length + ' tabel yang perlu diisi belum lengkap</b>: ' +
      kuning.slice(0, 5).map(k => '<span class="unduh-status-kode">' + esc(k.kode) + '</span>').join(', ') +
      (kuning.length > 5 ? ' dan ' + (kuning.length - 5) + ' lainnya' : '') + ' (status <b>Perlu diperiksa</b>). ';
  }
  html += gagal.length
    ? 'Periksa angkanya di Lembar Kerja sebelum laporan dipakai. Hasil tetap bisa diunduh.'
    : 'Tabel lain tetap dihitung dan hasilnya tetap bisa diunduh.';
  p.innerHTML = html;
  isi.appendChild(p);
  // Tautan ke tabel pertama yang kurang di Lembar Kerja.
  const a0 = kurang[0];
  const ind = a0 ? INDIKATOR.find(i => i.label === a0.ind) : null;
  const kar = ind ? ind.kar.find(k => k.label === a0.kar && k.hist === a0.hist) || ind.kar.find(k => k.hist === a0.hist) : null;
  const b = el('button', 'unduh-status-b');
  b.innerHTML = '<span>Lihat di Lembar Kerja</span><i class="fa-solid fa-chevron-right" aria-hidden="true"></i>';
  b.type = 'button'; b.id = 'btnStatusLembar';
  b.onclick = () => {
    if (ind && kar) { indAktif = ind.id; karAktif = kar.id; }
    keHalaman('hasil');
  };
  isi.appendChild(b);
  n.appendChild(isi);
  return n;
}
