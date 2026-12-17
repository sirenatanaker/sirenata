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
      'Panduan singkat ini menjelaskan alur penggunaan mesin. Keterangan di bawah judul menunjukkan status data saat ini.', 'bottom'),
    langkahTur('.steps', 'Empat langkah kerja',
      '<ul class="tur-poin">' +
      '<li>Urutan kerja: <b>Unduh Template</b> → <b>Unggah Data</b> → <b>Lembar Kerja</b> → <b>Unduh Hasil</b>.</li>' +
      '<li><b>Hijau (✓)</b> berarti langkah selesai, <b>biru</b> berarti langkah aktif.</li>' +
      '</ul>', 'bottom'),
    langkahTur('#kartuCara', 'Cara penggunaan',
      'Ikuti 5 tahap berurutan: ambil data dari <b>BPS & Pusdatik</b>, isi template Excel, unggah berkas, tekan <b>Hitung</b>, lalu unduh hasil Excel/Word.', 'left'),
    langkahTur('#btnPanduanBps', JUDUL_PANDUAN_DATA,
      'Belum punya data? Tombol ini membuka panduan <b>9 langkah</b>:' +
      '<ul class="tur-poin">' +
      '<li><b>PDRB dari BPS:</b> pilih BPS kabupaten/kota Anda, buka Tabel Dinamis, pilih tabel, tahun & wilayah, lalu unduh Excel.</li>' +
      '<li><b>Data Sakernas & lainnya:</b> diminta ke <b>Pusdatik</b>.</li>' +
      '<li>Salin angkanya ke <b>tabel yang perlu diisi</b> di template.</li>' +
      '</ul>', 'left'),
    langkahTur('#kartuTemplate', 'Unduh template Excel',
      '<ul class="tur-poin">' +
      (typeof wilayahTerkunciSirenata === 'function' && wilayahTerkunciSirenata()
        ? '<li>Wilayah otomatis mengikuti profil proyek/akun Anda.</li>'
        : '<li>Pilih <b>provinsi</b> dan <b>kabupaten/kota</b> Anda.</li>') +
      '<li>Atur rentang <b>historis</b>, <b>proyeksi</b>, dan <b>' + LABEL_TAHUN_DASAR + '</b>, lalu klik <b>Unduh template</b>.</li>' +
      '<li>Isi tabel yang diminta pada tahun awal & akhir historis.</li>' +
      '</ul>', 'top'),
    langkahTur('#btnPanduan', 'Panduan & daftar isi',
      'Buka <b>daftar isi panduan</b> untuk memutar dari awal atau langsung lompat ke bagian yang ingin dipahami.', 'bottom'),
    langkahTur('#btnAksesibilitas', 'Aksesibilitas',
      'Atur <b>mode terang/gelap</b>, <b>mode buta warna</b>, teks besar, kontras tinggi, panduan baca, dan mode suara. Pengaturan tersimpan di browser.', 'bottom')
  ],
  unggahBerkas: () => [
    langkahTur('#kotakUnggah', 'Unggah berkas',
      'Pilih berkas template (<b>.xlsx</b>) yang sudah diisi dari komputer Anda. Mesin akan memeriksa kelengkapan isinya sebelum dihitung.', 'top')
  ],
  berkas: () => [
    langkahTur('#kartuBerkas', 'Berkas sudah divalidasi',
      'Menampilkan nama, ukuran, wilayah, dan tahun proyeksi berkas. Tekan <b>Reset</b> jika ingin mengganti berkas.', 'bottom'),
    langkahTur('#kartuParam', 'Parameter perhitungan',
      '<ul class="tur-poin">' +
      '<li>Wilayah, rentang tahun, dan tahun dasar PDRB terisi otomatis dari template.</li>' +
      '<li>Klik <b>Ubah parameter</b> jika perlu penyesuaian; isian yang keliru langsung ditandai merah.</li>' +
      '</ul>', 'top'),
    langkahTur('#btnGanti', 'Salah berkas?',
      '<b>Reset</b> mengosongkan mesin agar Anda bisa mengunggah berkas lain (dilengkapi konfirmasi sebelum dihapus).', 'top'),
    langkahTur('#btnHitung', 'Hitung',
      'Menjalankan rumus RTK Makro atas berkas Anda dan langsung menampilkan hasil beserta bar indikator di bawah layar.', 'top')
  ],
  hasil: () => [
    langkahTur('#indBar', '11 indikator',
      '<ul class="tur-poin">' +
      '<li>Pindah antarindikator (PUK, TPAK, AK, PDRB, KK, Penganggur, Produktivitas, hingga Data Dukung).</li>' +
      '<li>Klik tombol bertanda <b>▾</b> untuk memilih karakteristiknya (umur, pendidikan, jenis kelamin, kab/kota).</li>' +
      '</ul>', 'top'),
    langkahTur('.ipanel-kar', 'Karakteristik yang dibuka',
      'Menampilkan karakteristik aktif. Untuk menggantinya, klik tombol indikator bertanda <b>▾</b> di bar bawah.', 'bottom'),
    langkahTur('.lt-blk', 'Tabel tiga blok',
      '<ul class="tur-poin">' +
      '<li><b>Kiri:</b> Input Data historis dari berkas.</li>' +
      '<li><b>Tengah:</b> Perubahan Laju Pertumbuhan yang bisa diubah.</li>' +
      '<li><b>Kanan:</b> Hasil Proyeksi, Target, dan Selisih.</li>' +
      '</ul>', 'top'),
    langkahTur('.cell-isian', 'Ubah laju pertumbuhan',
      '<ul class="tur-poin">' +
      '<li>Klik sel kuning, ketik angka, lalu tekan <b>Enter</b> untuk menghitung ulang.</li>' +
      '<li>Gunakan <b>▲▼</b> (atau panah ↑/↓) untuk menggeser ±0,01, dan <b>Esc</b> untuk membatalkan.</li>' +
      '</ul>', 'bottom'),
    langkahTur('.alat-bar', 'Tombol bantu',
      '<ul class="tur-poin">' +
      '<li><b>Rumus (fx):</b> lihat rumus perhitungan · <b>Paste:</b> tempel angka dari Excel.</li>' +
      '<li><b>Auto Adj:</b> sesuaikan laju baris tak terkunci ke Target · <b>Reset Laju:</b> kembalikan angka awal.</li>' +
      '<li><b>⋯ Lainnya:</b> salin angka atau hapus catatan karakteristik ini.</li>' +
      '</ul>', 'bottom'),
    ...(LENCANA_STATUS_TAMPIL ? [langkahTur('#hdStatus', 'Ringkasan perhitungan',
      'Hijau: terverifikasi · Kuning: data belum lengkap · Merah: ada cek gagal. Klik untuk melihat rinciannya.', 'bottom')] : []),
    langkahTur('.steps', 'Pindah halaman lewat langkah',
      'Klik <b>Langkah 2</b> untuk cek berkas/parameter, atau <b>Langkah 4</b> untuk mengunduh hasil Excel dan Word. Perubahan Anda tetap tersimpan.', 'bottom'),
    langkahTur('#btnPanduan', 'Panduan selesai',
      'Panduan dapat dibuka lagi kapan saja lewat ikon <b>ⓘ Panduan</b> di navbar.', 'bottom')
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
  unggah: 'Unduh Template', unggahBerkas: 'Unggah Data', berkas: 'Unggah Data', hasil: 'Lembar Kerja', unduh: 'Unduh Hasil',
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
    .filter(tp => tp.judul !== 'Selesai!' && tp.judul !== 'Panduan selesai');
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
