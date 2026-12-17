/* ═══ js/kerangka-aplikasi/11-panduan-interaktif.js — Panduan interaktif (driver.js) & suara
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/18-umum-panduan-interaktif.js ═══ */
'use strict';

/* ── Panduan interaktif (driver.js) ───────────────────────────────── */
/**
 * Panduan (driver.js): babak unggah · berkas · hasil, masing-masing otomatis SEKALI per browser.
 * Hanya menyorot & menjelaskan; dilewati bila driver.js tidak termuat.
 */
const TUR_KUNCI = 'rtk-makro-tur-';

const TUR_DILIHAT = {};    // cadangan bila penyimpanan browser tidak bisa dipakai

let TUR = null;

let TUR_BABAK = null;

let turTunda = 0;

const pustakaTur = () => (window.driver && window.driver.js && window.driver.js.driver) || null;

/** Babak tur untuk keadaan halaman sekarang (mengikuti pilihan halaman di render). */
function babakTur() {
  if (MODAL && MODAL.jenis === 'tempel') return 'tempel';
  if (TAMPILAN === 'lembar') return SIAP ? 'lembar' : 'lembarAwal';
  if (halaman === 'unduh' && SIAP) return 'unduh';
  if (halaman === 'hasil' && SIAP) return indAktif === 'hasil' ? 'hasilProyeksi' : 'hasil';
  // 15 Des: Langkah 1 = babak "unggah" (Unduh Data); Langkah 2 sebelum berkas masuk = "unggahBerkas"
  // (kotak unggah & data contoh); Langkah 2 sesudah berkas masuk = "berkas".
  if (langkahAktif() === 1) return 'unggah';
  return BERKAS ? 'berkas' : 'unggahBerkas';
}

function turSudah(babak) {
  if (TUR_DILIHAT[babak]) return true;
  try { return !!(window.localStorage && window.localStorage.getItem(TUR_KUNCI + babak)); }
  catch (e) { return false; }
}

function tandaiTur(babak) {
  TUR_DILIHAT[babak] = true;
  try { if (window.localStorage) window.localStorage.setItem(TUR_KUNCI + babak, '1'); } catch (e) { /* cukup di memori */ }
}

const langkahTur = (element, title, description, side) =>
  ({ element, popover: { title, description, side, align: 'start' } });

/** Isi tiap babak. Langkah yang elemennya tidak ada di halaman dilewati. */
const LANGKAH_TUR = {
  unggah: () => [
    langkahTur('.brand', 'Selamat datang di Mesin Hitung RTK Makro',
      'Panduan singkat ini menunjukkan cara memakai mesin. Keterangan di bawah judul ' +
      'menunjukkan keadaan data — sekarang masih <b>menunggu berkas Excel</b>.', 'bottom'),
    langkahTur('.steps', 'Empat langkah kerja',
      'Mesin selalu bekerja dengan urutan ini: <b>Unduh Data</b> → <b>Unggah Data</b> (unggah berkas, parameter & Hitung) → ' +
      '<b>Lembar Kerja</b> → <b>Unduh Hasil</b>. Bar ini selalu ada di atas — juga di Lembar Kerja — jadi Anda tahu ' +
      'sedang di langkah mana. Bar ini hanya penanda: langkah yang sudah selesai berwarna hijau (✓), ' +
      'langkah yang sedang dikerjakan berwarna biru.', 'bottom'),
    // Daftar isi panduan juga mengarah ke kartu Cara penggunaan & panduan BPS.
    langkahTur('#kartuCara', 'Cara penggunaan',
      'Lima langkah memakai mesin, berurutan: <b>ambil data dari BPS & Pusdatik</b> → unduh & isi template Excel → ' +
      'unggah berkasnya → periksa pengaturan lalu <b>Hitung</b> → lihat hasil dan unduh Excel/Word.', 'left'),
    langkahTur('#btnPanduanBps', JUDUL_PANDUAN_DATA,
      'Belum punya data? Tombol ini membuka panduan <b>9 langkah</b>: PDRB dari BPS (pilih BPS kabupaten/kota Anda, ' +
      'Tabel Dinamis, tabel, tahun & wilayah, unduh Excel), data Sakernas & lainnya diminta ke <b>Pusdatik</b>, ' +
      'lalu salin angkanya ke <b>tabel yang perlu diisi</b> di template.', 'left'),
    langkahTur('#kartuTemplate', 'Unduh template Excel',
      'Pilih <b>provinsi</b>, lalu <b>kabupaten/kota</b> Anda (kode wilayah BPS 4 digit tampil di bawahnya), ' +
      'rentang <b>historis</b> & <b>proyeksi</b>, dan <b>' + LABEL_TAHUN_DASAR + '</b>. Tekan <b>Unduh template</b> — ' +
      'ringkasannya ditampilkan dulu untuk dikonfirmasi. Wilayah & tahun langsung tertulis di template dan judul kolom tabel;' +
      'isi <b>tabel yang perlu diisi</b> pada tahun awal & akhir historis.', 'top'),
    langkahTur('#btnPanduan', 'Panduan & daftar isinya',
      'Ikon ⓘ di navbar ini membuka <b>daftar isi panduan</b> halaman yang sedang dibuka: putar dari awal, ' +
      'atau pilih langsung bagian yang belum dipahami. Di sebelahnya: tombol Aksesibilitas.', 'bottom'),
    langkahTur('#btnAksesibilitas', 'Aksesibilitas',
      'Satu tombol untuk <b>mode terang/gelap</b>, <b>mode buta warna</b>, dan bantuan baca (teks besar, kontras tinggi, ' +
      'panduan baca, mode suara, dan lainnya). Pilihan ini diingat oleh browser.', 'bottom')
  ],
  // Langkah 2 sebelum berkas masuk (15 Des: kotak unggah dipindah dari Langkah 1; 16 Des: data contoh dihapus)
  unggahBerkas: () => [
    langkahTur('#kotakUnggah', 'Unggah berkas',
      'Sesudah template diisi, pilih berkasnya (<b>.xlsx</b>) dari komputer Anda di sini. Mesin langsung memeriksa ' +
      'isinya — belum ada rumus yang dijalankan pada tahap ini.', 'top')
  ],
  berkas: () => [
    langkahTur('#kartuBerkas', 'Berkas sudah divalidasi',
      'Kartu ini menunjukkan nama dan ukuran berkas. Kotak <b>Isi berkas</b> merangkum nama daerah dan ' +
      'tahun proyeksi. Salah berkas sama sekali? Tekan <b>Reset</b>.', 'bottom'),
    langkahTur('#kartuParam', 'Parameter perhitungan',
      'Nama wilayah, tahun historis, tahun proyeksi, dan tahun dasar penghitungan proyeksi PDRB terisi otomatis sesuai pilihan saat mengunduh template — umumnya ' +
      'tidak perlu diubah. Bila perlu, klik <b>Ubah parameter</b>: isian yang salah langsung ditandai ' +
      'merah, dan garis waktu menunjukkan rentang historis, proyeksi, serta tahun dasar.', 'top'),
    langkahTur('#btnGanti', 'Salah berkas?',
      '<b>Reset</b> mengosongkan mesin supaya Anda bisa memasukkan berkas lain. ' +
      'Sebelumnya Anda diminta memastikan dulu (Ya / Kembali).', 'top'),
    langkahTur('#btnHitung', 'Hitung',
      'Tombol ini menjalankan rumus RTK Makro atas berkas Anda, lalu hasilnya langsung ditampilkan. ' +
      'Sesudahnya, bar indikator muncul di bawah layar.', 'top')
  ],
  hasil: () => [
    langkahTur('#indBar', '11 indikator',
      'Pindah antarindikator lewat bar ini — PUK, TPAK, AK, PDRB, KK, Penganggur, Produktivitas, ' +
      'Pelatihan & Penempatan, Hasil Proyeksi, Crosstab, dan Data Dukung. Tombol bertanda <b>▾</b> membuka ' +
      'daftar karakteristiknya dulu (mis. golongan umur, tingkat pendidikan, jenis kelamin, ' +
      'kabupaten/kota); halaman baru berganti sesudah karakteristik dipilih. Bar ini menempel ' +
      'di bawah layar seperti tab sheet Excel, jadi selalu terlihat saat halaman digulir.', 'top'),
    langkahTur('.ipanel-kar', 'Karakteristik yang dibuka',
      'Karakteristik yang sedang ditampilkan. Untuk menggantinya, klik tombol indikator bertanda ' +
      '<b>▾</b> di bar indikator (bawah layar), lalu pilih karakteristiknya.', 'bottom'),
    // Cukup judul blok pertama — seluruh tabel terlalu besar untuk disorot.
    langkahTur('.lt-blk', 'Tabel tiga blok',
      'Kiri: <b>Input Data</b> dari berkas. Tengah: <b>Perubahan Laju Pertumbuhan</b> yang bisa diisi. ' +
      'Kanan: <b>Proyeksi</b>, beserta Target dan Selisih bila ada. Geser tabel ke samping untuk ' +
      'melihat semuanya.', 'top'),
    langkahTur('.cell-isian', 'Ubah laju pertumbuhan',
      'Sel <b>berwarna kuning</b> — seperti sel input di Excel — adalah angka yang boleh diubah. Klik, ketik, ' +
      'lalu tekan <b>Enter</b>; mesin langsung menghitung ulang seluruh proyeksi. <b>Esc</b> membatalkan ketikan. ' +
      'Tombol <b>▲▼</b> di sel (atau tombol panah ↑/↓) menaikkan/menurunkan angkanya 0,01.', 'bottom'),
    langkahTur('.alat-bar', 'Tombol bantu',
      '<b>Rumus</b> (ikon fx) menampilkan rumus yang dipakai · <b>Paste</b> menempel angka dari Excel · ' +
      '<b>Auto Adj</b> menghitung laju baris yang tidak dikunci dengan faktor pengali (cara mesin mentor) sampai Selisih terhadap Target = 0 · <b>Reset Laju</b> mengembalikan angka ' +
      'saat Hitung · <b>⋯ Lainnya</b>: Copy angka dan Hapus Catatan karakteristik ini (dengan konfirmasi).', 'bottom'),
    ...(LENCANA_STATUS_TAMPIL ? [langkahTur('#hdStatus', 'Ringkasan perhitungan',
      'Lencana ini merangkum hasil Hitung: hijau terverifikasi, kuning data belum lengkap, merah ada ' +
      'cek yang gagal. Arahkan kursor atau klik untuk rinciannya — cek konsistensi dan kelengkapan data.', 'bottom')] : []),
    langkahTur('.steps', 'Pindah halaman lewat langkah',
      'Anda sedang di <b>Langkah 3 — Lembar Kerja</b>. Klik <b>Langkah 2</b> untuk memeriksa berkas atau mengubah parameter, ' +
      'atau klik <b>Langkah 4</b> untuk mengunduh hasil dalam bentuk <b>Excel</b> atau <b>Word</b>. ' +
      'Berkas, hasil hitung, dan laju yang sudah Anda ubah tetap ada.', 'bottom'),
    langkahTur('#btnPanduan', 'Selesai!',
      'Panduan ini bisa dibuka lagi kapan saja lewat ikon <b>ⓘ Panduan</b> di navbar — pilih <b>Putar dari awal</b>, ' +
      'atau pilih langsung bagian yang belum dipahami dari daftar isinya.', 'bottom')
  ],
  // Langkah 4 — Unduh Hasil
  unduh: () => [
    langkahTur('.unduh-ringkas', 'Ringkasan & status',
      'Daerah, rentang data, proyeksi, dan tahun dasar yang dihitung. <b>Status</b>: <b>Terverifikasi</b> (semua ' +
      'cek lulus), <b>Data belum lengkap</b>, atau <b>Perlu diperiksa</b>; rinciannya ada tepat di bawah, beserta ' +
      'tautan ke tabelnya di Lembar Kerja.', 'bottom'),
    langkahTur('#btnUnduhExcel', 'Unduh Excel',
      'Berisi seluruh data dan hasil perhitungan. Berkas ini bisa dibuka lagi di mesin untuk melanjutkan pekerjaan.', 'top'),
    langkahTur('#btnUnduhWord', 'Unduh Word',
      'Dokumen laporan Rencana Tenaga Kerja Makro yang sudah berisi tabel hasil perhitungan. ' +
      'Tinggal lengkapi bagian yang bertanda "...".', 'top'),
    langkahTur('.steps', 'Kembali ke Lembar Kerja',
      'Klik <b>Langkah 3 — Lembar Kerja</b> di bar langkah untuk memeriksa atau mengubah angka lagi sebelum mengunduh.', 'bottom')
  ],
  // Tampilan lembar kerja (Opsi C)
  lembarAwal: () => [
    langkahTur('#pita', 'Pita kerja',
      'Semua yang Anda butuhkan ada di pita ini, dari kiri ke kanan: <b>Berkas</b> (buka/ganti berkas Excel), ' +
      '<b>Parameter</b> (terisi otomatis dari berkas — klik ✎ Ubah bila perlu), dan <b>Hitung</b>.', 'bottom'),
    langkahTur('#kotakUnggah', 'Buka berkas Excel',
      'Tarik berkas Template RTK Makro (.xlsx) ke sini, atau klik untuk memilih dari komputer.', 'bottom'),
    langkahTur('#kartuTemplate', 'Belum punya berkas?',
      'Unduh template kosong: pilih provinsi, kabupaten/kota, dan tahun, lalu tekan Unduh template.', 'top'),
    langkahTur('#btnTampilan', 'Tukar tampilan',
      'Lebih nyaman dengan urutan langkah? Klik di sini untuk kembali ke <b>tampilan langkah</b>. ' +
      'Data dan hasil hitung tetap sama.', 'bottom')
  ],
  lembar: () => [
    langkahTur('#pita', 'Pita kerja',
      '<b>Berkas</b> · <b>Parameter</b> (klik ✎ Ubah untuk mengubah tahun) · <b>Hitung</b>. ' +
      'Sesudah parameter diubah, tekan Hitung ulang.', 'bottom'),
    langkahTur('#tabLembar', 'Tab lembar, seperti sheet Excel',
      '11 indikator berjajar seperti tab sheet Excel. Tab bertanda <b>▴</b> membuka daftar karakteristiknya ' +
      '(golongan umur, pendidikan, …) ke atas — lembar baru berganti sesudah karakteristik dipilih. ' +
      'Karakteristik yang sedang dibuka tertulis di samping judul halaman.', 'top'),
    langkahTur('.ipanel-kar', 'Karakteristik yang dibuka',
      'Karakteristik yang sedang ditampilkan. Untuk menggantinya, klik tab indikatornya di bawah, lalu pilih.', 'bottom'),
    langkahTur('.cell-isian', 'Sel kuning bisa diubah',
      'Seperti sel input di Excel: klik, ketik, lalu <b>Enter</b> — mesin langsung menghitung ulang.', 'bottom'),
    langkahTur('#btnUnduhData', 'Unduh Data',
      'Simpan data berkas, hasil hitung, dan laju terbaru sebagai Template RTK Makro (.xlsx).', 'bottom'),
    langkahTur('#btnTampilan', 'Tukar tampilan',
      'Klik untuk kembali ke <b>tampilan langkah</b>. Data dan hasil hitung tetap sama.', 'bottom')
  ],
  hasilProyeksi: () => [
    langkahTur('.ipanel-kar', 'Kelompok yang dibuka',
      'Halaman ini menampilkan satu kelompok hasil. Untuk berganti — <b>PUK</b>, <b>TPAK</b>, <b>AK</b>, ' +
      '<b>KK</b>, <b>Penganggur</b>, <b>TPT</b>, <b>PDRB</b>, atau <b>Produktivitas</b> — klik tombol ' +
      '<b>Hasil Proyeksi ▾</b> di bar indikator, lalu pilih kelompoknya.', 'bottom'),
    langkahTur('.hasil-grup-j', 'Judul kelompok',
      'Kelompok diawali judul berwarna, lalu berisi tabel untuk setiap karakteristiknya ' +
      '(golongan umur, pendidikan, jenis kelamin, kabupaten/kota, …).', 'bottom'),
    langkahTur('.lembar-sela', 'Karakteristik & kode tabel',
      'Nama karakteristik beserta kode tabelnya: kode <b>2.x</b> = data historis dari berkas, ' +
      'kode <b>3.x / 4.x / 5.x</b> = hasil proyeksi mesin.', 'bottom'),
    // Layar sempit: judul tiap blok lebih lebar dari layar, jadi keempat blok dijelaskan sekaligus.
    ...((window.innerWidth || 1024) < 640 ? [
      langkahTur('.lt-r1', 'Empat blok tabel',
        'Tiap tabel berisi empat blok berjajar: <b>Data Historis</b> (dari berkas) · <b>Struktur Historis (%)</b> · ' +
        '<b>Hasil Proyeksi</b> (hitungan mesin) · <b>Struktur Proyeksi (%)</b>. Struktur = nilai baris ÷ jumlah × 100. ' +
        'Geser tabel ke samping untuk melihat semuanya; ketuk tombol <b>Rumus</b> untuk melihat rumusnya.', 'bottom')
    ] : [
      langkahTur('.blk-a', 'Data Historis',
        'Angka tahun historis dari berkas Excel Anda (tabel BAB II). Geser tabel ke samping untuk melihat blok berikutnya.', 'top'),
      langkahTur('.blk-a2', 'Struktur Historis (%)',
        'Porsi tiap baris terhadap jumlahnya pada tahun yang sama: nilai baris ÷ jumlah × 100. ' +
        'Arahkan kursor ke tombol <b>Rumus</b> untuk melihat rumusnya.', 'top'),
      langkahTur('.blk-c', 'Hasil Proyeksi',
        'Angka tahun proyeksi hasil hitung mesin — berubah bila laju, elastisitas, atau laju PDRB ' +
        'di indikator lain diubah.', 'top'),
      langkahTur('.blk-c2', 'Struktur Proyeksi (%)',
        'Porsi tiap baris terhadap jumlah pada tahun proyeksi. Kelompok bersatuan persen (TPAK, TPT) ' +
        'dan Produktivitas tidak punya blok struktur.', 'top')
    ]),
    langkahTur('#btnPanduan', 'Selesai!',
      'Panduan halaman ini bisa dibuka lagi kapan saja lewat ikon <b>ⓘ Panduan</b> di navbar — putar dari awal, ' +
      'atau pilih langsung bagian yang belum dipahami dari daftar isinya.', 'bottom')
  ],
  tempel: () => [
    langkahTur('.modal-p', 'Paste dari Excel',
      'Jendela ini memasang banyak angka sekaligus. Perhatikan ukurannya: jumlah <b>baris</b> ' +
      '(mis. golongan umur) × jumlah <b>kolom tahun</b> yang dibutuhkan.', 'bottom'),
    langkahTur('#modalTa', 'Tempel di sini',
      'Di Excel, blok <b>sel angkanya saja</b> (tanpa judul & tanpa tanda %), salin dengan <b>Ctrl+C</b>, ' +
      'lalu klik kotak ini dan tekan <b>Ctrl+V</b>.', 'bottom'),
    langkahTur('.modal-status', 'Cek hasil bacaan',
      'Status ini langsung memberi tahu: <b>hijau</b> ukurannya pas, <b>kuning</b> ada baris/kolom yang ' +
      'kurang atau lebih, <b>merah</b> tidak ada angka yang terbaca.', 'bottom'),
    langkahTur('.modal-pratinjau', 'Tabel berlabel baris & tahun',
      'Angka yang ditempel tersusun di sini menurut baris dan tahunnya, jadi mudah diperiksa. ' +
      'Sel yang masih kosong menampilkan nilai sekarang (samar) dan <b>tidak berubah</b>.', 'top'),
    langkahTur('#tempel_0_0', 'Ubah satu angka langsung',
      'Klik sel mana pun untuk mengubah angkanya — tidak perlu mencari di teks tempelan. ' +
      '<b>Enter</b> pindah ke baris di bawahnya; sel yang bukan angka ditandai merah.', 'bottom'),
    langkahTur('.btn-ok', 'Terapkan',
      'Pasang angka di tabel ke isian lalu hitung ulang. Bisa juga dengan <b>Ctrl+Enter</b>. ' +
      '<b>Batal</b> menutup jendela tanpa mengubah apa pun.', 'top'),
    langkahTur('.modal-panduan', 'Panduan bisa diulang',
      'Klik tombol ini kapan saja untuk memutar lagi panduan jendela Paste.', 'bottom')
  ]
};

/** Kalimat penutup babak: apa yang dilakukan user sesudah panduan ditutup. */
const TUR_PENUTUP = {
  unggah: '<span class="tur-lanjut">Tutup panduan, unduh template bila perlu, lalu tekan ' +
          '<b>Lanjut ke Langkah 2</b> untuk mengunggah berkas.</span>',
  unggahBerkas: '<span class="tur-lanjut">Tutup panduan, lalu masukkan berkas Excel — ' +
          'panduan berlanjut begitu berkas masuk.</span>',
  berkas: '<span class="tur-lanjut">Tutup panduan, lalu tekan <b>Hitung</b> — panduan halaman ' +
          'hasil menyusul.</span>'
};

/** Langkah satu babak yang elemennya ada di halaman sekarang (dipakai tur & daftar isi panduan). */
const langkahBabak = babak => LANGKAH_TUR[babak] ? LANGKAH_TUR[babak]().filter(s => document.querySelector(s.element)) : [];

/**
 * Memutar satu babak tur, mulai dari langkah ke-`mulaiDari` (0 = awal; dari daftar isi panduan).
 * Mengembalikan true bila tur benar-benar dimulai.
 */
function mulaiTur(babak, mulaiDari) {
  const buat = pustakaTur();
  if (!buat || !LANGKAH_TUR[babak]) return false;
  const langkah = langkahBabak(babak);
  if (!langkah.length) return false;
  const penutup = TUR_PENUTUP[babak];
  if (penutup && !(babak === 'berkas' && BERKAS && BERKAS.diterapkan)) {
    const akhir = langkah[langkah.length - 1].popover;
    akhir.description += penutup;
  }
  if ((window.innerWidth || 1024) < 640) langkah.forEach(s => { delete s.popover.side; });
  tandaiTur(babak);
  tutupTur();
  const akar = document.documentElement;
  const gelap = !!(akar && akar.getAttribute && akar.getAttribute('data-theme') === 'dark');
  const gerakMinimal = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
  const t = buat({
    steps: langkah,
    // Gulir langsung supaya posisi kotak penjelasan tidak tertinggal di layar kecil.
    animate: !gerakMinimal, smoothScroll: false,
    allowClose: true, allowKeyboardControl: true, disableActiveInteraction: true,
    showProgress: true, progressText: '{{current}} dari {{total}}',
    nextBtnText: 'Lanjut', prevBtnText: 'Kembali', doneBtnText: 'Selesai',
    popoverClass: 'tur-pop', popoverOffset: 12, stagePadding: 6, stageRadius: 12,
    overlayColor: gelap ? '#03050C' : '#1B2240', overlayOpacity: gelap ? 0.7 : 0.5,
    onPopoverRender: (pop, opsi) => {
      if (pop.closeButton) pop.closeButton.setAttribute('aria-label', 'Tutup panduan');
      // Suara panduan: tombol 🔊/🔇 di pojok kotak + bacakan langkah ini.
      const langkahIni = opsi && opsi.state && opsi.state.activeStep && opsi.state.activeStep.popover;
      const judulL = langkahIni ? langkahIni.title : (pop.title && pop.title.textContent);
      const isiL = langkahIni ? langkahIni.description : (pop.description && pop.description.textContent);
      if (suaraDidukung() && pop.wrapper) {
        pop.wrapper.appendChild(tombolSuara(judulL, isiL));
        // Langkah yang sama digambar ulang (render) tidak dibacakan dari awal lagi.
        const kunciSuara = babak + '|' + teksPolos(judulL);
        if (kunciSuara !== suaraTerakhir) { suaraTerakhir = kunciSuara; bacakan(judulL, isiL); }
      }
      // Daftar isi panduan: kembali ke daftar bagian untuk memilih bagian lain.
      if (pop.footer && babak !== 'tempel' && document.getElementById && document.getElementById('btnPanduan')) {
        const di = el('button', 'driver-popover-footer-btn tur-daftar', '☰ Daftar isi');
        di.type = 'button';
        di.title = 'Kembali ke daftar isi panduan — pilih bagian lain';
        di.onclick = () => { tutupTur(); bukaMenuPanduan(); };
        pop.footer.insertBefore(di, pop.footer.firstChild);
      }
      if (!pop.footer || (t && t.isLastStep && t.isLastStep())) return;
      const lewati = el('button', 'driver-popover-footer-btn tur-lewati', 'Lewati');
      lewati.type = 'button';
      lewati.onclick = () => tutupTur();
      const daftar = pop.footer.querySelector ? pop.footer.querySelector('.tur-daftar') : null;
      pop.footer.insertBefore(lewati, daftar ? daftar.nextSibling : pop.footer.firstChild);
    },
    // Blok di dalam tabel lebar: tabelnya digeser ke samping dulu supaya bagian yang disorot terlihat.
    onHighlightStarted: elemen => {
      if (elemen && typeof elemen.closest === 'function' && elemen.closest('.lembar-scroll') &&
          typeof elemen.scrollIntoView === 'function') elemen.scrollIntoView({ block: 'nearest', inline: 'nearest' });
    },
    onDestroyed: () => { hentikanSuara(); if (TUR === t) { TUR = null; TUR_BABAK = null; } }
  });
  TUR = t; TUR_BABAK = babak;
  t.drive(Math.max(0, Math.min(Number(mulaiDari) || 0, langkah.length - 1)));
  return true;
}

function tutupTur() {
  const t = TUR;
  TUR = null; TUR_BABAK = null;
  hentikanSuara();
  if (t && typeof t.destroy === 'function') t.destroy();
}

/* — Suara panduan —
 * Setiap langkah panduan dibacakan dengan suara browser (Web Speech API, bahasa Indonesia).
 * Bisa dinyalakan/dimatikan lewat tombol 🔊/🔇 di kotak panduan; pilihan diingat (rtk-suara).
 * Bawaan: menyala. Tanpa dukungan speechSynthesis tombolnya tidak ditampilkan.
 */
const SUARA_KUNCI = 'rtk-suara';

const suaraDidukung = () => !!(window.speechSynthesis && typeof window.SpeechSynthesisUtterance === 'function');

function suaraAktif() {
  try { return !(window.localStorage && window.localStorage.getItem(SUARA_KUNCI) === '0'); }
  catch (e) { return true; }
}

function aturSuara(nyala) {
  try { if (window.localStorage) window.localStorage.setItem(SUARA_KUNCI, nyala ? '1' : '0'); } catch (e) { /* cukup sekali ini */ }
  if (!nyala) hentikanSuara();
}

/** Langkah panduan terakhir yang dibacakan (kosong = belum ada / tur ditutup). */
let suaraTerakhir = '';

/** Hentikan ucapan yang sedang berjalan (tanpa melupakan langkah terakhir). */
function batalkanUcapan() {
  try { if (suaraDidukung()) window.speechSynthesis.cancel(); } catch (e) { /* abaikan */ }
}

/** Panduan ditutup / suara dimatikan: hentikan ucapan dan lupakan langkah terakhir. */
function hentikanSuara() {
  suaraTerakhir = '';
  batalkanUcapan();
}

/** Teks polos dari HTML panduan (tag dibuang, spasi dirapikan). */
function teksPolos(html) {
  return String(html == null ? '' : html)
    .replace(/<br\s*\/?>/gi, '. ').replace(/<[^>]+>/g, ' ')
    .replace(/&nbsp;/g, ' ').replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>')
    .replace(/[→←↑↓▾▴✎⋯]/g, ' ').replace(/\s+/g, ' ').trim();
}

/** Suara berbahasa Indonesia terbaik yang tersedia di perangkat (null = suara bawaan + lang id-ID). */
function suaraIndonesia() {
  const daftar = (window.speechSynthesis && window.speechSynthesis.getVoices && window.speechSynthesis.getVoices()) || [];
  const id = daftar.filter(v => /^id([-_]|$)/i.test(v.lang || '') || /indonesia/i.test(v.name || ''));
  return id.find(v => /google/i.test(v.name)) || id.find(v => /online|natural/i.test(v.name)) || id[0] || null;
}

/** Bacakan judul + isi satu langkah panduan (bila suara menyala). */
function bacakan(judul, isi) {
  if (!suaraDidukung() || !suaraAktif()) return false;
  const teks = [teksPolos(judul), teksPolos(isi)].filter(Boolean).join('. ');
  if (!teks) return false;
  batalkanUcapan();
  const u = new window.SpeechSynthesisUtterance(teks);
  u.lang = 'id-ID'; u.rate = 1; u.pitch = 1;
  const v = suaraIndonesia();
  if (v) u.voice = v;
  try { window.speechSynthesis.speak(u); return true; } catch (e) { return false; }
}

/** Tombol suara di kotak panduan (ikon pengeras suara nyala/mati). */
function tombolSuara(judul, isi) {
  const b = el('button', 'tur-suara');
  b.type = 'button';
  const gambar = () => {
    const on = suaraAktif();
    b.innerHTML = on ? SVG_IKON.suaraNyala : SVG_IKON.suaraMati;
    b.className = 'tur-suara' + (on ? ' is-on' : '');
    b.setAttribute('aria-pressed', on ? 'true' : 'false');
    b.setAttribute('aria-label', on ? 'Suara panduan menyala — klik untuk mematikan' : 'Suara panduan mati — klik untuk menyalakan');
    b.title = on ? 'Suara menyala · klik untuk mematikan' : 'Suara mati · klik untuk menyalakan';
  };
  b.onclick = e => {
    if (e && e.stopPropagation) e.stopPropagation();
    const on = !suaraAktif();
    aturSuara(on);
    if (on) bacakan(judul, isi);
    gambar();
  };
  gambar();
  return b;
}
if (suaraDidukung() && typeof window.speechSynthesis.addEventListener === 'function') {
  // Daftar suara dimuat menyusul di Chrome; cukup dipanggil supaya tersedia saat dibutuhkan.
  window.speechSynthesis.addEventListener('voiceschanged', () => { suaraIndonesia(); });
}

/** Diputar otomatis bila babak halaman ini belum pernah dilihat di browser ini. */
function turOtomatis() {
  turTunda = 0;
  if (TUR || MENU_PANDUAN || !pustakaTur()) return false;
  const babak = babakTur();
  if (babak === 'berkas' && BERKAS && BERKAS.diterapkan) return false;
  if (turSudah(babak)) return false;
  return mulaiTur(babak);
}

/**
 * Dipanggil di akhir render(): sorot ulang langkah yang sama pada elemen baru, atau tutup tur
 * bila babaknya berganti.
 */
function jadwalTur() {
  if (TUR) {
    if (TUR_BABAK !== babakTur()) { tutupTur(); }
    else if (typeof TUR.isActive === 'function' && TUR.isActive()) {
      const i = TUR.getActiveIndex();
      if (i !== undefined && i !== null) TUR.moveTo(i);
      return;
    }
  }
  if (!pustakaTur() || turSudah(babakTur())) return;
  if (turTunda && typeof clearTimeout === 'function') clearTimeout(turTunda);
  turTunda = setTimeout(turOtomatis, 800);
}

/** Putar panduan halaman yang sedang dibuka dari awal (atau dari langkah ke-`mulaiDari`). */
function putarPanduan(mulaiDari) {
  if (turTunda && typeof clearTimeout === 'function') clearTimeout(turTunda);
  turTunda = 0;
  MENU_PANDUAN = false;
  if (rumusPop) { rumusPop = null; render(); }
  renderMenuPanduan();
  return mulaiTur(babakTur(), mulaiDari);
}

/* — Daftar isi panduan —
 * Ikon ⓘ di navbar membuka daftar bagian panduan halaman yang sedang dibuka: "Putar dari awal", atau pilih
 * langsung bagian yang belum dipahami — panduan menyorot bagian itu dan bisa dilanjutkan (Lanjut/Kembali).
 * Kotak panduan punya tombol "☰ Daftar isi" untuk kembali ke daftar ini. Daftar isi tabel (☰ di bar
 * indikator, Ctrl+K) dihapus — ternyata yang dimaksud mentor adalah daftar isi DI DALAM panduan.
 */
let MENU_PANDUAN = false;

/** Nama halaman tiap babak (judul kecil di daftar isi panduan). */
const NAMA_BABAK = {
  unggah: 'Unduh Data', unggahBerkas: 'Unggah Data', berkas: 'Unggah Data', hasil: 'Lembar Kerja', unduh: 'Unduh Hasil',
  hasilProyeksi: 'Hasil Proyeksi', tempel: 'Jendela Paste', lembarAwal: 'Buka berkas', lembar: 'Lembar kerja'
};

/** Teks ringkas satu langkah untuk daftar isi: tag dibuang tanpa menyisakan spasi, simbol (→ ✓) dipertahankan. */
const ringkasPanduan = html => String(html == null ? '' : html)
  .replace(/<br\s*\/?>/gi, ' ').replace(/<[^>]+>/g, '')
  .replace(/&nbsp;/g, ' ').replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>')
  .replace(/\s+/g, ' ').trim();

/** Bagian panduan halaman ini: [{ i (urutan langkah tur), judul, ringkas }] — langkah penutup "Selesai!" tidak dicantumkan. */
function topikPanduan(babak) {
  return langkahBabak(babak)
    .map((s, i) => ({ i, judul: s.popover.title, ringkas: ringkasPanduan(s.popover.description) }))
    .filter(tp => tp.judul !== 'Selesai!');
}

function bukaMenuPanduan() {
  if (!pustakaTur()) return false;
  if (turTunda && typeof clearTimeout === 'function') clearTimeout(turTunda);
  turTunda = 0;
  tutupTur();
  menuInd = null;
  MENU_PANDUAN = true;
  renderKepala();
  if (rumusPop) { rumusPop = null; render(); } else { renderMenuInd(); renderMenuPanduan(); }
  const awal = $('#pdMulai');
  if (awal && typeof awal.focus === 'function') awal.focus();
  return true;
}

function tutupMenuPanduan(kembalikanFokus) {
  if (!MENU_PANDUAN) return false;
  MENU_PANDUAN = false;
  renderMenuPanduan();
  const bp = $('#btnPanduan');
  if (kembalikanFokus && bp && typeof bp.focus === 'function') bp.focus();
  return true;
}

/** Ikon ⓘ Panduan di navbar: buka/tutup daftar isi panduan. */
function klikPanduan() {
  return MENU_PANDUAN ? (tutupMenuPanduan(false), false) : bukaMenuPanduan();
}

/** Pilih satu bagian di daftar isi panduan: panduan langsung menyorot bagian itu. */
function pilihTopikPanduan(i) {
  return putarPanduan(i);
}

/** Menu daftar isi panduan menempel di bawah ikon ⓘ (fixed, dijepit di dalam layar). */
function posisikanMenuPanduan() {
  const m = $('#menuPanduan'), bp = $('#btnPanduan');
  if (!m || !bp || typeof bp.getBoundingClientRect !== 'function' || !m.style) return;
  const r = kotakCss(bp);
  const lebarLayar = (document.documentElement && document.documentElement.clientWidth) || window.innerWidth || 1024;
  const tinggiLayar = tinggiLayarCss() || 800;
  const lebar = Math.min(380, lebarLayar - 24);
  const kiri = Math.max(12, Math.min(r.right - lebar, lebarLayar - lebar - 12));
  const atas = Math.max(8, r.bottom + 10);
  m.style.width = lebar + 'px';
  m.style.left = kiri + 'px';
  m.style.top = atas + 'px';
  m.style.maxHeight = Math.max(220, tinggiLayar - atas - 16) + 'px';
  // Ekor menu menunjuk ke ikon ⓘ.
  m.style.setProperty && m.style.setProperty('--pd-ekor', Math.max(18, Math.min(lebar - 18, r.left + r.width / 2 - kiri)) + 'px');
}

/** Gambar (ulang) daftar isi panduan di #main. */
function renderMenuPanduan() {
  const lama = $('#menuPanduan');
  if (lama && lama.parentNode) lama.parentNode.removeChild(lama);
  const bp = $('#btnPanduan');
  if (bp && typeof bp.setAttribute === 'function') bp.setAttribute('aria-expanded', MENU_PANDUAN ? 'true' : 'false');
  if (!MENU_PANDUAN) return;
  const main = $('#main');
  if (!main) return;
  const babak = babakTur();
  const topik = topikPanduan(babak);
  const m = el('div', 'pd-menu');
  m.id = 'menuPanduan';
  m.setAttribute('role', 'dialog');
  m.setAttribute('aria-label', 'Daftar isi panduan');
  const kep = el('div', 'pd-kep');
  const jud = el('div', 'pd-jud');
  jud.appendChild(el('b', 'pd-judul', 'Daftar isi panduan'));
  jud.appendChild(el('span', 'pd-hal', 'Halaman: ' + (NAMA_BABAK[babak] || 'ini')));
  kep.appendChild(jud);
  const x = el('button', 'pd-x', '×');
  x.type = 'button'; x.setAttribute('aria-label', 'Tutup daftar isi panduan');
  x.onclick = () => tutupMenuPanduan(true);
  kep.appendChild(x);
  m.appendChild(kep);
  const awal = el('button', 'pd-mulai');
  awal.id = 'pdMulai'; awal.type = 'button';
  awal.appendChild(el('span', 'pd-mulai-ic', '▶'));
  const awalT = el('span', 'pd-mulai-t');
  awalT.appendChild(el('b', '', 'Putar dari awal'));
  awalT.appendChild(el('span', '', topik.length + ' bagian, berurutan'));
  awal.appendChild(awalT);
  awal.onclick = () => putarPanduan(0);
  m.appendChild(awal);
  m.appendChild(el('div', 'pd-tip', 'Atau pilih bagian yang belum dipahami:'));
  const ol = el('ol', 'pd-list');
  topik.forEach(tp => {
    const li = el('li');
    const b = el('button', 'pd-item');
    b.type = 'button';
    b.dataset.i = String(tp.i);
    b.title = tp.ringkas;
    b.appendChild(el('span', 'pd-no', String(tp.i + 1)));
    const t = el('span', 'pd-t');
    t.appendChild(el('b', 'pd-tj', tp.judul));
    t.appendChild(el('span', 'pd-ts', tp.ringkas));
    b.appendChild(t);
    b.onclick = () => pilihTopikPanduan(tp.i);
    li.appendChild(b);
    ol.appendChild(li);
  });
  m.appendChild(ol);
  // Pintasan langsung ke jendela "Panduan ambil data dari BPS" bila tombolnya ada di halaman ini (Langkah 1).
  if ($('#btnPanduanBps')) {
    const pb = el('button', 'pd-pintas');
    pb.id = 'pdBps'; pb.type = 'button';
    pb.appendChild(ikonSvg('pd-pintas-ic', SVG_IKON.grafik));
    const pbT = el('span', 'pd-mulai-t');
    pbT.appendChild(el('b', '', 'Buka panduan mendapatkan data PDRB di BPS'));
    pbT.appendChild(el('span', '', '8 langkah bergambar, dari situs BPS sampai template'));
    pb.appendChild(pbT);
    pb.onclick = () => { tutupMenuPanduan(false); bukaPanduanBps(0); };
    m.appendChild(pb);
  }
  // Panah atas/bawah berpindah antarpilihan.
  m.onkeydown = e => {
    if (e.key !== 'ArrowDown' && e.key !== 'ArrowUp') return;
    const semua = typeof m.querySelectorAll === 'function' ? Array.prototype.slice.call(m.querySelectorAll('.pd-mulai,.pd-item,.pd-pintas')) : [];
    if (!semua.length) return;
    const k = semua.indexOf(document.activeElement);
    const n = e.key === 'ArrowDown' ? (k + 1) % semua.length : (k - 1 + semua.length) % semua.length;
    if (e.preventDefault) e.preventDefault();
    semua[n].focus();
  };
  main.appendChild(m);
  posisikanMenuPanduan();
}
