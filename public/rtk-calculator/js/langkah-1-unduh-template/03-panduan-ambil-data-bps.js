/* ═══ js/langkah-1-unduh-template/03-panduan-ambil-data-bps.js — Jendela panduan ambil data BPS
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/11-unduh-data-panduan-bps.js ═══ */
'use strict';

/** Judul panduan (masukan mentor 15 Des: BPS untuk PDRB, Pusdatik untuk data lain). */
const JUDUL_PANDUAN_DATA = 'Panduan mendapatkan data PDRB di BPS dan Pusdatik';

/** Lencana nomor (bulatan merah, angka putih) — sama dengan penanda bernomor di gambar panduan-bps/. */
const noBps = k => '<span class="bps-no">' + k + '</span>';

/** Naikkan bila gambar panduan-bps/ dibuat ulang, supaya cache browser tidak menampilkan gambar lama. */
const VERSI_GAMBAR_BPS = 3;

const PANDUAN_BPS = [
  { judul: 'Buka situs BPS', gambar: 'bps-1-beranda.jpg',
    isi: 'Buka <a href="https://www.bps.go.id/id" target="_blank" rel="noopener">bps.go.id</a>. ' +
      noBps(1) + 'Untuk data kabupaten/kota, klik ikon lokasi lalu pilih <b>BPS kabupaten/kota Anda</b>. ' +
      noBps(2) + 'Buka menu <b>Produk</b>. ' +
      noBps(3) + 'Bisa juga langsung mengetik kata kunci di kotak pencarian (lihat langkah 7).' },
  { judul: 'Pilih BPS kabupaten/kota Anda', gambar: 'bps-1b-pilih-lokasi.jpg',
    isi: noBps(1) + 'Klik ikon lokasi di kanan atas. ' +
      noBps(2) + 'Ketik nama kabupaten/kota Anda di kotak <b>Ubah Lokasi</b>. ' +
      noBps(3) + 'Pilih <b>BPS kabupaten/kota</b> Anda (bukan Indonesia atau provinsi), supaya tabel yang muncul berisi angka daerah Anda.' },
  { judul: 'Pilih Tabel Dinamis', gambar: 'bps-2-menu-produk.jpg',
    isi: 'Di menu <b>Produk</b>, pilih <b>Tabel Dinamis</b>. Di sini tabel bisa dipilih menurut subjek, tahun, dan wilayah.' },
  { judul: 'Pilih kategori, subjek, tabel, dan tahun', gambar: 'bps-3-pilih-tabel.jpg',
    isi: noBps(1) + 'Kategori: <b>Statistik Demografi dan Sosial</b> untuk data tenaga kerja, <b>Statistik Ekonomi</b> untuk PDRB. ' +
      noBps(2) + 'Subjek: <b>Tenaga Kerja</b> atau <b>Neraca Ekonomi</b>. ' +
      noBps(3) + 'Klik judul tabel (sekali pilih maksimal 2 tabel). ' +
      noBps(4) + 'Centang tahunnya, minimal <b>tahun awal & akhir historis</b> (rentang minimal <b>4 tahun</b>, mis. 2021-2024).' },
  { judul: 'Pilih wilayah, Tambah, lalu Submit', gambar: 'bps-4-wilayah-submit.jpg',
    isi: noBps(1) + 'Pilih karakteristik bila ada (mis. Perkotaan+Perdesaan = total). ' +
      noBps(2) + 'Centang <b>wilayah Anda</b> saja. ' +
      noBps(3) + 'Klik <b>Tambah</b>; ulangi untuk tabel kedua bila perlu. ' +
      noBps(4) + 'Klik <b>Submit</b>.' },
  { judul: 'Unduh tabel sebagai Excel', gambar: 'bps-5-unduh-xlsx.jpg',
    isi: noBps(1) + 'Klik <b>Unduh</b>. ' +
      noBps(2) + 'Pilih <b>XLSX</b> lalu simpan berkasnya untuk disalin ke template pada langkah 9.' },
  { judul: 'Cara cepat: lewat kotak pencarian', gambar: 'bps-6-cari-cepat.jpg',
    isi: 'Tabel juga bisa dibuka dari hasil pencarian di beranda atau dari <b>Produk → Statistik menurut Subjek</b>. ' +
      noBps(1) + 'Pastikan subjeknya Tenaga Kerja (atau Neraca Ekonomi). ' +
      noBps(2) + 'Pilih tahunnya. ' +
      noBps(3) + 'Klik <b>Unduh</b> → XLSX.' },
  // 15 Des (masukan mentor): di BPS hanya data PDRB; data lain (Sakernas dll.) diminta ke Pusdatik.
  { judul: 'Ambil data Sakernas & lainnya dari Pusdatik', gambar: null, pusdatik: true,
    isi: 'Dari BPS cukup ambil data <b>PDRB</b>. Data lainnya (Sakernas & sisa data template) diminta ke <b>Pusdatik Kemnaker</b>. ' +
      noBps(1) + 'Hubungi <b>Pusdatik</b> untuk meminta raw data dan sisa data lainnya. ' +
      noBps(2) + 'Sebutkan <b>wilayah</b> dan <b>rentang tahun historis</b> yang sama dengan pilihan template. ' +
      noBps(3) + 'Minta data Penduduk Usia Kerja, TPAK, Angkatan Kerja, Penduduk Bekerja, Pengangguran, dan data lain di luar BPS.' },
  { judul: 'Salin angkanya ke template', gambar: null, tabel: true,
    // 14 Des (uji pengguna): diringkas — pengguna enggan membaca teks panjang; hanya poin penting.
    isi: 'Unduh template, lalu salin angka BPS ke sheet di bawah. Cukup <b>tahun awal &amp; akhir historis</b> ' +
      '(minimal 4 tahun), sesuai tahun yang dipilih saat mengunduh template.' }
];

/** Pecah isi panduan menjadi pembuka + butir bernomor (satu baris per butir). Hanya span, supaya sah di dalam <p>. */
function susunIsiBps(html) {
  const bagian = String(html || '').split(/(?=<span class="bps-no">)/);
  const pembuka = /^<span class="bps-no">/.test(bagian[0]) ? '' : bagian.shift().trim();
  if (!bagian.length) return pembuka;
  const butir = bagian.map(b => {
    const m = /^(<span class="bps-no">[^<]*<\/span>)([\s\S]*)$/.exec(b);
    return '<span class="bps-butir-i">' + m[1] + '<span class="bps-butir-t">' + m[2].trim() + '</span></span>';
  }).join('');
  return (pembuka ? '<span class="bps-isi-p">' + pembuka + '</span>' : '') + '<span class="bps-butir">' + butir + '</span>';
}

/** Tombol "Lihat panduan ambil data" (Langkah 1). */
function bukaPanduanBps(langkah) {
  MODAL = { jenis: 'bps', langkah: langkah || 0 };
  render();
}

/** Jendela panduan ambil data BPS: satu langkah per halaman, gambar beranotasi, Sebelumnya / Berikutnya. */
function jendelaPanduanBps() {
  const n = PANDUAN_BPS.length;
  const i = Math.max(0, Math.min(n - 1, MODAL.langkah || 0));
  const lk = PANDUAN_BPS[i];
  const tutup = () => { MODAL = null; render(); };
  const ke = j => { MODAL.langkah = j; render(); };
  const latar = el('div', 'modal-latar');
  latar.onclick = e => { if (e && e.target === latar) tutup(); };
  const m = el('div', 'modal modal-bps');
  m.setAttribute('role', 'dialog');
  m.setAttribute('aria-modal', 'true');
  m.setAttribute('aria-label', JUDUL_PANDUAN_DATA);
  m.tabIndex = -1;
  m.onkeydown = e => {
    if (e.key === 'ArrowRight' && i < n - 1) { e.preventDefault(); ke(i + 1); }
    else if (e.key === 'ArrowLeft' && i > 0) { e.preventDefault(); ke(i - 1); }
  };
  const kep = el('div', 'modal-h');
  const kepTeks = el('div', 'bps-kep-t');
  kepTeks.appendChild(el('span', 'bps-kep-kicker', 'Panduan Pengambilan Data | Langkah ' + (i + 1) + ' dari ' + n));
  kepTeks.appendChild(el('div', 'modal-j', JUDUL_PANDUAN_DATA));
  kep.appendChild(kepTeks);
  const x = el('button', 'modal-x', '×');
  x.type = 'button'; x.setAttribute('aria-label', 'Tutup'); x.onclick = tutup;
  kep.appendChild(x);
  m.appendChild(kep);

  // Penanda langkah (progress bar 9 segmen) — bisa diklik untuk loncat.
  const titik = el('div', 'bps-titik');
  PANDUAN_BPS.forEach((p, j) => {
    const b = el('button', 'bps-titik-b' + (j === i ? ' is-aktif' : '') + (j < i ? ' is-lewat' : ''), String(j + 1));
    b.type = 'button'; b.title = 'Langkah ' + (j + 1) + ': ' + p.judul; b.setAttribute('aria-label', 'Langkah ' + (j + 1) + ': ' + p.judul);
    if (j === i) b.setAttribute('aria-current', 'step');
    b.onclick = () => ke(j);
    titik.appendChild(b);
  });
  m.appendChild(titik);

  const badan = el('div', 'bps-badan');
  badan.appendChild(el('h3', 'bps-judul', (i + 1) + '. ' + lk.judul));
  // Tiap butir bernomor (lencana noBps) tampil di barisnya sendiri; kalimat sebelum butir pertama jadi pembuka.
  const isi = el('p', 'bps-isi'); isi.innerHTML = susunIsiBps(lk.isi); badan.appendChild(isi);
  if (lk.gambar) {
    const a = el('a', 'bps-gambar');
    // ?v= memaksa browser memuat gambar terbaru (14 Des: gambar dibuat ulang tanpa nomor dobel).
    a.href = 'assets/gambar/panduan-bps/' + lk.gambar + '?v=' + VERSI_GAMBAR_BPS; a.target = '_blank'; a.rel = 'noopener';
    a.title = 'Buka gambar ukuran penuh';
    const img = el('img');
    img.src = 'assets/gambar/panduan-bps/' + lk.gambar + '?v=' + VERSI_GAMBAR_BPS; img.alt = 'Tangkapan layar situs BPS: ' + lk.judul; img.loading = 'lazy';
    a.appendChild(img);
    badan.appendChild(a);
  }
  if (lk.tabel) {
    const t = el('table', 'bps-peta');
    t.innerHTML = '<thead><tr><th>Sheet</th><th>Sumber data</th><th>Isi</th></tr></thead><tbody>' +
      '<tr><td><code>2.C.1</code> PUK</td><td data-label="Sumber data">Pusdatik: penduduk 15+ menurut golongan umur</td>' +
        '<td data-label="Isi">Jumlah orang</td></tr>' +
      '<tr><td><code>2.D.1</code> TPAK</td><td data-label="Sumber data">Pusdatik: TPAK menurut golongan umur</td>' +
        '<td data-label="Isi">Persen (%)</td></tr>' +
      '<tr><td><code>2.F.1</code> Penduduk bekerja</td><td data-label="Sumber data">Pusdatik: penduduk bekerja menurut lapangan usaha</td>' +
        '<td data-label="Isi">Jumlah orang</td></tr>' +
      '<tr><td><code>2.A.2</code> PDRB</td><td data-label="Sumber data">BPS: PDRB harga konstan menurut lapangan usaha</td>' +
        '<td data-label="Isi">Miliar Rp (bila juta, bagi 1.000)</td></tr>' +
      '</tbody>';
    badan.appendChild(t);
    const cat = el('div', 'tpl-ket bps-catatan');
    cat.innerHTML = '<b>Wajib:</b> isi keempat sheet di atas. AK, Pengangguran, dan Produktivitas sebaiknya ikut diisi, ' +
      'lalu cek kembali laju di Lembar Kerja bersama tenaga ahli.';
    badan.appendChild(cat);
  }
  m.appendChild(badan);

  const bar = el('div', 'modal-bar');
  const kiri = el('button', 'btn btn-ghost');
  kiri.innerHTML = i === 0
    ? 'Tutup'
    : '<i class="fa-solid fa-chevron-left" aria-hidden="true"></i><span>Sebelumnya</span>';
  kiri.type = 'button'; kiri.onclick = i === 0 ? tutup : () => ke(i - 1);
  bar.appendChild(kiri);
  if (i < n - 1) {
    const kanan = el('button', 'btn btn-ok is-siap');
    kanan.innerHTML = '<span>Berikutnya</span><i class="fa-solid fa-chevron-right" aria-hidden="true"></i>';
    kanan.type = 'button'; kanan.onclick = () => ke(i + 1);
    bar.appendChild(kanan);
  } else {
    const tpl = el('button', 'btn btn-ok is-siap', 'Unduh template Excel');
    tpl.type = 'button'; tpl.id = 'btnBpsTemplate'; tpl.onclick = bukaPilihTemplate;
    bar.appendChild(tpl);
  }
  m.appendChild(bar);
  latar.appendChild(m);
  return latar;
}
