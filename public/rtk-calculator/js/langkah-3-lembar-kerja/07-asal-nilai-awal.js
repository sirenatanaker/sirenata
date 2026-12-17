/* ═══ js/langkah-3-lembar-kerja/07-asal-nilai-awal.js — Keterangan asal nilai awal laju PDRB / elastisitas
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/08-konfigurasi-awal-baca-validasi.js ═══ */
'use strict';

/** Kalimat asal nilai awal untuk satu jenis isian ('gpdrb' | 'elas') pada sektor-sektor halaman ini. */
function teksAsalIsian(jenis, labs) {
  const peta = ASAL_ISIAN[jenis] || {}, kode = (ASAL_ISIAN.kode || {})[jenis] || 'berkas';
  const nama = {
    isian: 'dibaca langsung dari ' + kode,
    sheet: 'dibaca dari ' + kode,
    balik: 'dihitung balik dari ' + kode,
    baseline: 'baseline historis ' + P.hA + '–' + P.hZ + ' (tidak ada di berkas)'
  };
  const kunci = Object.keys(peta);
  const asalDari = lab => peta[lab] || peta[kunci.find(k => RTK.norm(k) === RTK.norm(lab))] || 'kosong';
  const hitung = {};
  (labs || []).forEach(lab => { const a = asalDari(lab); (hitung[a] = hitung[a] || []).push(lab); });
  const urut = ['isian', 'sheet', 'balik', 'baseline', 'kosong'];
  // Nama sektor hanya ditulis bila sedikit (≤ 5) supaya keterangan tetap ringkas.
  const sebut = daftar => daftar.length <= 5 ? ': ' + daftar.map(lab => esc(pecahLabel(lab).nama || lab)).join(', ') : '';
  const bagian = urut.filter(a => hitung[a]).map(a => {
    const daftar = hitung[a];
    if (a === 'kosong') return '<b>tidak tersedia</b>, dihitung sebagai 0 (' + daftar.length + ' sektor' + sebut(daftar) + ')';
    const semua = daftar.length === labs.length;
    return '<b>' + nama[a] + '</b>' + (semua ? '' : ' (' + daftar.length + ' sektor' +
      (a === 'baseline' ? sebut(daftar) : '') + ')');
  });
  return bagian.join(' · ');
}

/** Kotak keterangan asal nilai awal di atas tabel isian elastisitas / laju PDRB (tugas 1 review mentor). */
function catatanAsalIsian(jenis, labs) {
  if (!labs || !labs.length) return null;
  const d = el('div', 'hint asal-isian');
  d.dataset.asal = jenis;
  d.innerHTML = '<span class="hint-ic">ⓘ</span><span>Asal nilai awal ' +
    (jenis === 'elas' ? 'elastisitas' : 'laju PDRB') + ': ' + teksAsalIsian(jenis, labs) +
    '. Angka yang Anda ubah di sel kuning tetap dipakai.</span>';
  return d;
}
