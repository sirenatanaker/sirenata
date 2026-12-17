/* ═══ js/langkah-2-unggah-data/03-baca-validasi-berkas.js — Membaca & memvalidasi berkas Excel
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/08-konfigurasi-awal-baca-validasi.js ═══ */
'use strict';

/* ── Membaca & memvalidasi berkas ─────────────────────────────────── */
/**
 * Pesan galat untuk pengguna. Pesan mesin sudah berbahasa Indonesia; galat pustaka Excel
 * (bahasa Inggris, mis. "Unsupported ZIP encryption") diganti penjelasan yang bisa ditindaklanjuti.
 */
function pesanGagalBaca(err) {
  const asli = String(err && err.message || err || '');
  if (/zip|encrypt|password|corrupt|unsupported|end of data|cfb|invalid|unexpected|signature|file format/i.test(asli)) {
    return 'Berkas rusak, dilindungi kata sandi, atau bukan berkas Excel yang utuh. ' +
      'Buka berkasnya di Excel, lalu simpan ulang sebagai .xlsx tanpa kata sandi (rincian teknis: ' + asli + ').';
  }
  return asli;
}

/**
 * Baca & validasi berkas Excel lalu simpan di BERKAS — TIDAK menghitung apa pun.
 * selesai(): dipanggil sesudah berkas sah terpasang (dipakai pemulihan simpan otomatis).
 */
/**
 * Berkas ditolak (17 Des, permintaan Gilang): bukan notifikasi yang hilang sendiri, melainkan jendela
 * "Berkas ditolak: <alasan>" yang hanya tertutup lewat × (atau Esc). Bila berkasnya sempat terbaca, jendela
 * memuat juga daftar 40 tabel ✓/✗ seperti "Lihat isi berkas" (jendelaBerkasDitolak, 01-halaman-unggah.js).
 * Hanya tampilan: syarat penolakan (validasiBerkas) tidak berubah.
 */
function tolakBerkas(namaBerkas, alasan, isiHtml, tanda) {
  MODAL = { jenis: 'berkasDitolak', nama: namaBerkas, alasan, isi: isiHtml, tanda: tanda || null };
  // Baris status kotak unggah ("Berkas ditolak — …") dipertahankan sesudah halaman digambar ulang.
  const lama = $('.up-st');
  const status = lama ? { kelas: lama.className, teks: lama.textContent } : null;
  fokusBerikut = 'modalBerkasDitolak';   // fokus ke tombol × (Enter / Spasi menutup; Esc juga)
  render();
  const baru = $('.up-st');
  if (status && baru) { baru.className = status.kelas; baru.textContent = status.teks; }
}

function bacaBerkas(file, selesai) {
  if (!file) return;
  if (MODAL && MODAL.jenis === 'berkasDitolak') MODAL = null;   // unggah baru: jendela penolakan lama ditutup
  const st = $('.up-st');
  const tulis = (kls, teks) => {
    if (st) { st.className = 'up-st' + (kls ? ' ' + kls : ''); st.textContent = teks; }
  };

  // Excel bermakro (.xlsm) ditolak dengan pesan tersendiri (bukan "bukan berkas Excel").
  if (/\.xlsm$/i.test(file.name)) {
    tulis('is-bad', 'Berkas ditolak — Excel bermakro (.xlsm) belum diterima.');
    tolakBerkas(file.name, 'Excel bermakro (.xlsm)',
      'Berkas Excel bermakro (.xlsm) belum diterima mesin. ' +
      'Buka di Excel, lalu simpan ulang sebagai <code>.xlsx</code> (File → Save As → Excel Workbook).');
    return;
  }
  if (!/\.(xlsx|xls)$/i.test(file.name)) {
    tulis('is-bad', 'Berkas ditolak — bukan berkas Excel.');
    tolakBerkas(file.name, 'bukan berkas Excel',
      'Mesin hanya menerima <code>.xlsx</code> atau <code>.xls</code>.');
    return;
  }

  tulis('', 'Membaca berkas…');
  const rd = new FileReader();
  rd.onerror = () => {
    tulis('is-bad', 'Berkas gagal dibaca.');
    tolakBerkas(file.name, 'berkas gagal dibaca', 'Berkas gagal dibaca dari perangkat Anda.');
  };
  rd.onload = e => {
    try {
      const wb = XLSX.read(new Uint8Array(e.target.result), { type: 'array' });
      // Dua format berkas dikenali dari nama sheet-nya; sisa alurnya sama.
      const ada = nama => wb.SheetNames.includes(nama);
      const formatResmi = ada('Hasil Proyeksi') && ada('Persediaan');
      const keadaanMesin = () => SIAP
        ? 'Hasil yang sedang tampil <b>tetap dari ' + (BERKAS ? esc(BERKAS.nama) : 'sumber sebelumnya') + '</b>.'
        : 'Mesin masih kosong dan belum menghitung apa pun.';
      // Aplikasi RTK versi lain (punya Persediaan & Kebutuhan, tanpa Hasil Proyeksi) belum dikenali — jelaskan, jangan
      // menyebut "tidak ada sheet BAB II" yang membingungkan.
      if (!formatResmi && ada('Persediaan') && ada('Kebutuhan')) {
        tulis('is-bad', 'Berkas ditolak — format Aplikasi RTK versi lain.');
        tolakBerkas(file.name, 'format Aplikasi RTK versi lain',
          'Berkas ini tampak seperti berkas Aplikasi RTK versi lain: sheet <code>Hasil Proyeksi</code> ' +
          'tidak ada. Mesin membaca <b>Template RTK Makro</b> atau format resmi Aplikasi RTK yang memuat sheet ' +
          '<code>Hasil Proyeksi</code> &amp; <code>Persediaan</code>. Salin datanya ke Template RTK Makro (tombol ' +
          '<b>Unduh template Excel</b> di Langkah 1), lalu unggah lagi.<br>' + keadaanMesin());
        return;
      }
      const bahan = formatResmi ? bacaFormatResmi(wb) : bacaFormatTemplate(wb);
      const { baru, oddBaru, excelBaru, adjBaru, targetBaru } = bahan;
      const pelatihanBaru = bacaSheetPelatihan(wb);
      let daerahBaru = bahan.daerahBaru;

      // Berkas lama tanpa sheet Info: tebak daerah dari nama berkas RTK_Makro_<Daerah>_<pA>-<pZ>.xlsx
      if (!daerahBaru) {
        const m = /^RTK_Makro_(.+)_\d{4}-\d{4}\.xlsx?$/i.exec(file.name);
        if (m) daerahBaru = m[1].replace(/_+/g, ' ').trim();
      }

      /* — Validasi: dijalankan sebelum apa pun dipasang ke mesin — */
      const v = validasiBerkas(baru, excelBaru, adjBaru, targetBaru, bahan.setting || null);
      if (!v.ok) {
        tulis('is-bad', 'Berkas ditolak: ' + v.alasan + '.');   // 17 Des: rinciannya di jendela "Berkas ditolak"
        tolakBerkas(file.name, v.alasan,
          '<ul class="flist">' + v.galat.map(t => '<li>' + t + '</li>').join('') + '</ul>' + keadaanMesin(),
          tandaiTabel(baru));
        return;
      }

      // Baris Target yang bukan indikator bertarget disebutkan, supaya tidak hilang diam-diam.
      if (bahan.targetTakDikenal && bahan.targetTakDikenal.length) {
        v.peringatan.push('Baris sheet <code>Target</code> berikut tidak dikenali sebagai indikator ' +
          'bertarget dan dilewati: ' + bahan.targetTakDikenal.map(t => '<b>' + esc(t) + '</b>').join(', ') + '.');
      }

      (bahan.catatanPdrb || []).forEach(c => v.peringatan.push(c));
      if (bahan.catatanTahun) v.peringatan.push(bahan.catatanTahun);

      /* — Berkas sah: taruh di antrean, JANGAN dihitung dulu — */
      const gpdrbLangsung = bahan._gpdrbLangsung, elasLangsung = bahan._elasLangsung;
      const lajuLangsungAwal = bahan._lajuLangsungAwal, adjAwal = bahan.adjAwal || {};
      BERKAS = {
        nama: file.name,
        sumber: 'excel',
        formatSumber: formatResmi ? 'resmi' : 'template',
        diterapkan: false,
        ukuran: file.size,
        daerah: daerahBaru,
        nTabel: Object.keys(baru).length,
        hA: v.hA, hZ: v.hZ, pA: v.pA, pZ: v.pZ,
        adaAdj: Object.keys(adjBaru).length > 0,
        adaTarget: Object.keys(targetBaru).length > 0,
        // Target menurut tahun (dari sheet Target berkas; diubah lewat Excel, bukan di layar).
        target: targetMenurutTahun(targetBaru, v.pA),
        peringatan: v.peringatan,
        // Parameter Hitung: terisi dari berkas, boleh diubah user (lihat kartuParameter).
        param: { hA: v.hA, hZ: v.hZ, pA: v.pA, pZ: v.pZ, thDasar: v.par.thDasar },
        pilihanTahun: v.par.pilihanTahun,
        // Sidik isi berkas saat dibaca (JSON per tabel/sheet Adj) — dipakai ringkasan "Perbarui berkas" (v190).
        sidik: sidikIsiBerkas(baru, adjBaru, bahan.adjTanda),
        // Penanda isi tabel 2.x (1 = ada data, 0 = kosong) — hanya disimpan, tidak dipakai bagian lain (16 Des).
        tandaTabel: tandaiTabel(baru),
        /** Pasang isi berkas menjadi keadaan mesin (dijalankan saat Hitung). */
        terapkan: function () {
          // Nama wilayah: dari berkas, atau pilihan di Langkah 2 (dropdown Nama wilayah).
          pasangDaerah(BERKAS && BERKAS.daerah !== undefined ? BERKAS.daerah : daerahBaru);

          RAW = baru; ODD = oddBaru; EXCEL = excelBaru;
          LEMBAR_ASLI = bahan.lembarAsli || {};
          PELATIHAN = pelatihanBaru;

          P.hA = BERKAS.param.hA; P.hZ = BERKAS.param.hZ;
          P.pA = BERKAS.param.pA; P.pZ = BERKAS.param.pZ;
          P.thDasar = BERKAS.param.thDasar;

          // Target selalu diganti oleh berkas ini,
          // disejajarkan dengan rentang proyeksi.
          TARGET = susunTarget(BERKAS.target || targetBaru, P.pA, P.pZ);

          const nK = P.pZ - P.pA + 1;
          P.laju = {};
          RTK.PUK_KAR.concat(RTK.TPAK_KAR).concat(RTK.KK_KAR.slice(1)).forEach(([proj, hist]) => {
            P.laju[proj] = RTK.lajuBawaan(RTK.irisHistoris(RAW[hist], P.hA, P.hZ), P.hA, P.hZ, nK);
          });
          // Laju sheet adj per kode proyeksi → baris tabel historisnya (PUK_KAR/TPAK_KAR/KK_KAR).
          const proj2hist = {};
          RTK.PUK_KAR.concat(RTK.TPAK_KAR).concat(RTK.KK_KAR).forEach(([proj, hist]) => { proj2hist[proj] = hist; });
          Object.keys(adjBaru).forEach(projKode => {
            const hist = proj2hist[projKode];
            if (!hist || !RAW[hist] || !P.laju[projKode]) return;
            const br = RAW[hist].rows.filter(r => !RTK.isSkip(r.label));
            // Tahun sumber: header Adj-*, sheet Info, atau tahun awal proyeksi berkas.
            const awal = (projKode in adjAwal) ? adjAwal[projKode] : BERKAS.pA;
            adjBaru[projKode].forEach((vals, i) => {
              if (br[i]) P.laju[projKode][br[i].label] = sejajarkanDeret(vals, awal, P.pA, P.pZ);
            });
          });
          // Kunci & catatan dari kolom sheet Adj berkas → dipasang jalankanHitung() sesudah terapkan().
          BERKAS.kunciAwal = {}; BERKAS.catatanAwal = {};
          Object.keys(bahan.adjTanda || {}).forEach(projKode => {
            const hist = proj2hist[projKode];
            if (!hist || !RAW[hist]) return;
            const br = RAW[hist].rows.filter(r => !RTK.isSkip(r.label));
            const t = bahan.adjTanda[projKode];
            br.forEach((r, i) => {
              if (t.kunci[i]) BERKAS.kunciAwal[projKode + '|' + r.label] = true;
              if (t.catatan[i]) BERKAS.catatanAwal[projKode + '|' + r.label] = t.catatan[i];
            });
          });

          // Format resmi membawa laju PDRB & elastisitas langsung; Template ditebak dari tabel hasil.
          ASAL_ISIAN = asalKosong();
          if (gpdrbLangsung || elasLangsung) {
            P.gpdrb = {}; P.elas = {};
            Object.keys(gpdrbLangsung || {}).forEach(lab => {
              P.gpdrb[lab] = sejajarkanDeret(gpdrbLangsung[lab], lajuLangsungAwal, P.pA, P.pZ);
              ASAL_ISIAN.gpdrb[lab] = 'isian';
            });
            Object.keys(elasLangsung || {}).forEach(lab => {
              P.elas[lab] = sejajarkanDeret(elasLangsung[lab], lajuLangsungAwal, P.pA, P.pZ);
              ASAL_ISIAN.elas[lab] = 'isian';
            });
            ASAL_ISIAN.kode = { gpdrb: 'sheet PDRB berkas', elas: 'sheet Kebutuhan berkas' };
          } else {
            pulihkanElastisitas();
          }
          // Tugas 2 (review mentor): sektor tanpa laju PDRB / elastisitas di berkas → baseline historis.
          isiBaselineHistoris();
        }
      };

      tulis('', 'Berkas sah: ' + BERKAS.nTabel + ' tabel historis · historis ' + v.hA + '–' + v.hZ +
        (v.pA ? ' · proyeksi ' + v.pA + '–' + v.pZ : '') + '. Tekan Hitung untuk memproses.');
      // Simpan otomatis: berkas asli disimpan di perangkat supaya pekerjaan bisa dipulihkan tanpa unggah ulang.
      if (!MEMULIHKAN) idbBerkas('simpan', { nama: file.name, ukuran: file.size, data: e.target.result });
      const tertunda = PULIH_TERTUNDA && PULIH_TERTUNDA.potret.berkas.nama === file.name ? PULIH_TERTUNDA : null;
      if (typeof selesai === 'function') { selesai(); return; }
      if (tertunda) { MEMULIHKAN = true; lanjutPulih(tertunda); return; }
      // 15 Des (Gilang): kotak unggah ada di Langkah 2 — sesudah unggah tetap di Langkah 2 (kartu berkas, parameter, Hitung).
      notify('ok', 'Berkas sah — belum dihitung',
        '<code>' + esc(file.name) + '</code><br>' +
        'Tekan <b>Hitung</b> setelah memeriksa parameter.');
      render();
    } catch (err) {
      MEMULIHKAN = false;
      const pesan = pesanGagalBaca(err);
      tulis('is-bad', 'Gagal membaca berkas: ' + pesan);
      tolakBerkas(file.name, 'berkas gagal dibaca',
        esc(pesan) +
        (SIAP ? '<br>Hasil yang sedang tampil tidak berubah.'
              : '<br>Mesin masih kosong dan belum menghitung apa pun.'));
    }
  };
  rd.readAsArrayBuffer(file);
}

/** Validasi isi berkas: `galat` menolak berkas, `peringatan` hanya catatan. */
function validasiBerkas(raw, excel, adj, target, setting) {
  const galat = [], peringatan = [];
  const kode = Object.keys(raw);

  if (!kode.length) {
    galat.push('Tidak ada satu pun sheet BAB II (kode tabel seperti <code>2.C.1</code>) yang ditemukan. ' +
      'Nama sheet harus persis kode tabelnya, bukan sekadar isi selnya.');
  }
  // Sheet pengendali yang tidak ada / tanpa baris / tanpa angka kini dilaporkan lewat daftar periksa
  // data minimum di bawah, supaya pengguna melihat semua kekurangan sekaligus.
  let kurangPengendali = false;
  TABEL_WAJIB.forEach(([k, nama]) => {
    if (!raw[k] || !raw[k].rows.length) kurangPengendali = true;
    else if (!raw[k].years.length) galat.push('Sheet <code>' + k + '</code> (' + nama + ') tidak punya kolom tahun pada baris kedua.');
    // Template yang belum diisi (tanpa angka) ditolak, bukan dihitung jadi nol semua.
    else if (!raw[k].rows.some(r => !RTK.isSkip(r.label) && r.vals.some(v => RTK.isNum(v) && v !== 0))) kurangPengendali = true;
  });

  // Tahun tidak dipatok: parameter diambil dari isi berkas (berkas tahun berapa pun diterima).
  const par = deteksiParameter(raw, excel, setting);
  let hA = par.hA, hZ = par.hZ, pA = par.pA, pZ = par.pZ;
  (par.catatanSetting || []).forEach(c => peringatan.push(c));

  // Data existing minimal — 4 tabel × tahun awal & akhir historis.
  const cekMinimum = periksaDataMinimum(raw, hA, hZ);
  if (!cekMinimum.ok || kurangPengendali) galat.push(htmlDataMinimum(cekMinimum, hA, hZ, par.dariSetting));

  if (!galat.length && par.pilihanTahun.length < 2) {
    galat.push('Tabel wajib hanya memuat ' + (par.pilihanTahun.length || 0) + ' tahun' +
      (par.pilihanTahun.length ? ' (' + par.pilihanTahun.join(', ') + ')' : '') + '. ' +
      'Laju CAGR (R05) butuh sedikitnya dua tahun yang sama-sama ada di tabel PUK dan TPAK.');
  }

  // Alasan singkat untuk judul jendela "Berkas ditolak: …" (17 Des) — hanya teks, syarat penolakan tidak berubah.
  const alasan = !kode.length ? 'tidak ada sheet BAB II'
    : (!cekMinimum.ok || kurangPengendali) ? 'data minimum belum lengkap'
    : galat.some(g => /kolom tahun/.test(g)) ? 'kolom tahun tabel wajib tidak ada'
    : 'tahun tabel wajib kurang dari dua';
  if (galat.length) return { ok: false, galat, peringatan, hA, hZ, pA, pZ, par, cekMinimum, alasan };

  // Baris yang kosong di tahun awal/akhir: berkas tetap diterima, proyeksi baris itu kosong.
  const kosongUjung = cekMinimum.daftar.filter(d => d.barisKosong.length);
  if (kosongUjung.length) {
    peringatan.push('Baris berikut belum berisi angka di tahun ' + hA + ' atau ' + hZ + ', sehingga laju bawaannya tidak ' +
      'bisa dihitung dari data. Lengkapi di Excel, atau periksa dan isi lajunya di Lembar Kerja: ' +
      kosongUjung.map(d => '<code>' + d.kode + '</code> ' + d.barisKosong.slice(0, 6).map(l => '<b>' + esc(l) + '</b>').join(', ') +
        (d.barisKosong.length > 6 ? ' dan ' + (d.barisKosong.length - 6) + ' baris lain' : '')).join('; ') + '.');
  }

  // Tabel kuning (masukan tenaga ahli) yang belum lengkap: berkas tetap diterima, hanya diperingatkan.
  const kuning = periksaTabelKuning(raw, hA, hZ);
  if (kuning.length) peringatan.push(htmlTabelKuning(kuning, hA, hZ));

  TABEL_DISARANKAN.forEach(([k, nama]) => {
    if (!raw[k]) peringatan.push('Sheet <code>' + k + '</code> (' + nama + ') tidak ada — tabel yang bergantung padanya akan keluar kosong.');
  });
  if (!raw['2.A.1'] && !raw['2.A.2']) {
    peringatan.push('Sheet PDRB (<code>2.A.1</code>/<code>2.A.2</code>) tidak ada — elastisitas dan produktivitas tidak dapat dihitung.');
  } else {
    // Judul sheet tidak sejalan dengan isinya → tebakan besar angka, diberitahukan.
    const p = RTK.pisahPdrb(raw);
    if (p.dari === 'besaran' && adaAngkaTabel(raw['2.A.1']) && adaAngkaTabel(raw['2.A.2'])) {
      const kN = p.nilai === raw['2.A.1'] ? '2.A.1' : '2.A.2';
      peringatan.push('Judul sheet <code>2.A.1</code>/<code>2.A.2</code> tidak memastikan mana nilai dan mana laju PDRB ' +
        '(judul kosong, atau tidak sesuai dengan isinya), jadi mesin menebak dari besar angkanya: <code>' + kN +
        '</code> dianggap <b>nilai PDRB</b> (angka terbesar) dan yang lain laju (%). Periksa bila ini keliru.');
    }
  }
  if (!Object.keys(adj).length) {
    peringatan.push('Tidak ada sheet <code>adj</code> — seluruh laju proyeksi memakai laju bawaan R05 dari data historis.');
  }
  if (!Object.keys(target).length) {
    peringatan.push('Tidak ada sheet <code>Target</code> — kolom selisih terhadap target tidak terisi.');
  }
  if (par.proyeksiDigeser) {
    const d = par.proyeksiDigeser;
    peringatan.push('Sheet hasil di berkas memuat tahun ' + d.pA + '–' + d.pZ + ', padahal data historis ' +
      'sudah sampai ' + par.hZ + '. Proyeksi tidak boleh dimulai pada atau sebelum tahun dasar (hasilnya ' +
      'menghitung mundur), jadi rentangnya digeser menjadi <b>' + pA + '–' + pZ + '</b> dengan panjang yang sama. ' +
      'Ubah di Langkah 2 — Unggah Data bila perlu.');
  }
  const kosong = kode.filter(k => !raw[k].rows.length);
  if (kosong.length) {
    peringatan.push('Sheet tanpa baris data: ' + kosong.map(k => '<code>' + k + '</code>').join(' ') + '.');
  }
  // PDRB kerap mulai lebih awal dari tabel tenaga kerja — cukup diberitahukan.
  const semuaTahun = new Set();
  Object.keys(raw).forEach(k => (raw[k].years || []).forEach(y => semuaTahun.add(y)));
  const lebihAwal = Array.from(semuaTahun).filter(y => y < par.hA).sort((a, b) => a - b);
  if (lebihAwal.length) {
    peringatan.push('Ada tabel yang memuat tahun ' + lebihAwal.join(', ') + ' — lebih awal daripada ' +
      'tabel PUK/TPAK yang mulai ' + par.hA + ' (lazimnya tabel PDRB, untuk menghitung laju tahun pertama). ' +
      'Rentang historis diisi ' + par.hA + '–' + par.hZ + ' mengikuti tabel PUK/TPAK; tahun yang lebih awal ' +
      'tetap terpakai oleh tabel PDRB sendiri.');
  }

  return { ok: true, galat, peringatan, hA, hZ, pA, pZ, par, cekMinimum };
}

/**
 * Format Template: pulihkan laju PDRB & elastisitas dari tabel HASIL 4.A / 4.C.1 berkas, per TAHUN sumbernya.
 * Elastisitas DIHITUNG BALIK dari rumus KK engine dengan pangkat (y − tahun dasar):
 *   E = ((KK_t ÷ PYB₀)^(1/t) − 1) × 100 ÷ g
 * Akibatnya KK hasil mesin pasti sama dengan 4.C.1 berkas (kecocokan tautologis — lihat
 * BUKTI-MESIN-MENGHITUNG.md §3). Fungsi ini sengaja dipertahankan: berkas hasil unduhan mesin
 * bisa dibuka lagi dengan angka yang sama (round-trip).
 * Sektor yang barisnya tidak berisi angka sama sekali TIDAK diisi 0;
 * sektor itu dibiarkan kosong supaya isiBaselineHistoris() mengisinya. Sektor yang berisi angka
 * diproses seperti biasa (sel tahun yang kosong = 0; keputusan sel kosong 4.C.1 masih tertunda).
 */
function pulihkanElastisitas() {
  P.gpdrb = {}; P.elas = {};
  const adaAngka = vals => (vals || []).some(v => typeof v === 'number');
  const pv = EXCEL['4.A.1'], nilai = EXCEL['4.A.2'], kk = EXCEL['4.C.1'], pyb = RAW['2.F.1'];
  const skala = t => { let m = 0; if (t) t.rows.forEach(r => r.vals.forEach(v => { if (typeof v === 'number') m = Math.max(m, Math.abs(v)); })); return m; };
  // Sheet 4.A.1/4.A.2 yang kosong (atau tidak ada) diabaikan. Dulu sheet kosong berskala 0
  // terpilih sebagai "laju", sehingga laju PDRB & elastisitas jadi 0 dan KK proyeksi datar.
  const ada = t => skala(t) > 0;
  let laju = null, val = null;
  // Judul sheet diperiksa untuk MEMASTIKAN pilihan besar angka (RTK.pisahPdrb /
  // jenisPdrb). Pilihannya tetap sama dengan sebelumnya; bila judul tidak sejalan, pengguna diberi peringatan.
  if (ada(pv) && ada(nilai)) {
    const p = RTK.pisahPdrb({ a: pv, b: nilai }, 'a', 'b');
    laju = p.laju; val = p.nilai;                     // dua-duanya berisi: skala kecil = laju (%)
    if (p.dari === 'besaran') ASAL_ISIAN.tebakanPdrb = '4.A.1 / 4.A.2';
  } else {
    const satu = ada(pv) ? pv : ada(nilai) ? nilai : null;
    if (satu && skala(satu) < 100) laju = satu;       // laju PDRB (%) wajarnya di bawah 100
    else val = satu;                                  // nilai PDRB → laju diturunkan di bawah
    const j = satu ? RTK.jenisPdrb(satu) : null;
    if (satu && !((laju && j === 'laju') || (val && j === 'nilai'))) ASAL_ISIAN.tebakanPdrb = satu === pv ? '4.A.1' : '4.A.2';
  }
  const gTahun = {};                    // { sektor: { tahun: laju PDRB } }
  const catat = (lab, tahun, deret, asal) => {
    const m = {}; tahun.forEach((y, j) => { m[y] = deret[j]; });
    gTahun[lab] = m;
    P.gpdrb[lab] = sejajarkanDeret(deret, tahun, P.pA, P.pZ);
    ASAL_ISIAN.gpdrb[lab] = asal;
  };
  const kodeSheet = t => (t === pv ? '4.A.1' : '4.A.2');
  if (laju) {
    ASAL_ISIAN.kode.gpdrb = 'sheet hasil ' + kodeSheet(laju) + ' berkas';
    laju.rows.forEach(r => {
      if (RTK.isSkip(r.label) || !adaAngka(r.vals)) return;
      catat(r.label, laju.years, r.vals.map(v => (typeof v === 'number' ? v : 0)), 'sheet');
    });
  } else if (val) {
    ASAL_ISIAN.kode.gpdrb = 'sheet hasil ' + kodeSheet(val) + ' berkas (nilai PDRB)';
    const hist = RTK.pisahPdrb(RAW).nilai;             // nilai PDRB historis (judul dulu, besaran cadangan)
    val.rows.forEach(r => {
      if (RTK.isSkip(r.label) || !adaAngka(r.vals)) return;
      const rh = hist ? RTK.cari(hist, r.label) : null;
      const base = rh ? rh.vals[hist.years.indexOf(P.thDasar)] : null;
      const out = []; let prev = base;
      r.vals.forEach(v => { out.push(RTK.lajuTahunan(v, prev) || 0); prev = v; });
      catat(r.label, val.years, out, 'balik');
    });
  }
  if (kk && pyb) {
    const iB = pyb.years.indexOf(P.thDasar);
    ASAL_ISIAN.kode.elas = 'sheet hasil 4.C.1 berkas';
    kk.rows.forEach(r => {
      if (RTK.isSkip(r.label) || !r.vals.some(v => typeof v === 'number' && v > 0)) return;
      const rh = RTK.cari(pyb, r.label);
      const base = rh && iB >= 0 ? rh.vals[iB] : null;
      const gm = gTahun[r.label] || {};
      const e = kk.years.map((y, j) => {
        const v = r.vals[j], g = gm[y], t = y - P.thDasar;
        if (!base || !v || base <= 0 || v <= 0 || !g || t <= 0) return 0;
        return (Math.pow(v / base, 1 / t) - 1) * 100 / g;
      });
      P.elas[r.label] = sejajarkanDeret(e, kk.years, P.pA, P.pZ);
      ASAL_ISIAN.elas[r.label] = 'balik';
    });
  }
}

/** Keadaan awal catatan asal nilai awal (lihat ASAL_ISIAN). */
function asalKosong() {
  return { gpdrb: {}, elas: {}, kode: {}, baseline: { gpdrb: [], elas: [] }, tebakanPdrb: null };
}

/**
 * Bila laju PDRB / elastisitas suatu sektor TIDAK ada di berkas
 * (mis. Template yang hanya berisi BAB II), nilai awalnya diisi baseline historis — sama untuk
 * semua tahun proyeksi — supaya KK tidak datar diam-diam:
 *   laju PDRB  g = CAGR nilai PDRB sektor itu, rentang hA–hZ                 (R05, RTK.lajuCAGR)
 *   elastisitas E = laju PYB ÷ laju PDRB sektor itu, rentang hA–hZ           (R16, RTK.elastisitas)
 * Angkanya sama dengan baris "Elastisitas Historis" (C['_ELAS_HIST']) yang dihitung engine.
 * Nilai yang SUDAH ada dari berkas tidak pernah ditimpa. Rumus engine tidak berubah.
 * @returns {{gpdrb:string[], elas:string[]}} sektor yang diisi baseline
 */
function isiBaselineHistoris() {
  const isi = { gpdrb: [], elas: [] };
  ASAL_ISIAN.baseline = isi;
  P.gpdrb = P.gpdrb || {}; P.elas = P.elas || {};
  const nilai = RTK.pisahPdrb(RAW).nilai, pyb = RAW['2.F.1'];
  const nK = Math.max(0, P.pZ - P.pA + 1), n = P.hZ - P.hA;
  const cagr = (t, lab) => {
    const r = t ? RTK.cari(t, lab) : null;
    const a = t ? t.years.indexOf(P.hA) : -1, z = t ? t.years.indexOf(P.hZ) : -1;
    return r && a >= 0 && z >= 0 ? RTK.lajuCAGR(r.vals[a], r.vals[z], n) : null;
  };
  const sektor = t => (t ? t.rows.filter(r => !RTK.isSkip(r.label) && !r.isJumlah).map(r => r.label) : []);
  const pasang = (bucket, jenis, lab, v) => {
    bucket[lab] = new Array(nK).fill(v);
    ASAL_ISIAN[jenis][lab] = 'baseline';
    if (isi[jenis].indexOf(lab) < 0) isi[jenis].push(lab);
  };
  // Laju PDRB: baris nilai PDRB historis (dipakai 4.A) …
  sektor(nilai).forEach(lab => {
    if (P.gpdrb[lab]) return;
    const g = cagr(nilai, lab);
    if (RTK.isNum(g)) pasang(P.gpdrb, 'gpdrb', lab, g);
  });
  // … dan label PYB 2.F.1 (dipakai 4.C.1) bila sektor padanannya juga tidak punya laju dari berkas.
  sektor(pyb).forEach(lab => {
    if (P.gpdrb[lab]) return;
    const rp = nilai ? RTK.cari(nilai, lab) : null;
    if (rp && ASAL_ISIAN.gpdrb[rp.label] !== 'baseline') return;   // padanannya punya laju berkas
    const g = cagr(nilai, lab);
    if (RTK.isNum(g)) pasang(P.gpdrb, 'gpdrb', lab, g);
  });
  // Elastisitas: tiap sektor PYB 2.F.1.
  sektor(pyb).forEach(lab => {
    if (P.elas[lab]) return;
    const E = RTK.elastisitas(cagr(pyb, lab), cagr(nilai, lab));
    if (RTK.isNum(E)) pasang(P.elas, 'elas', lab, E);
  });
  return isi;
}

/**
 * 16 Des (Gilang): peringatan "Laju PDRB / elastisitas memakai baseline historis" sesudah Hitung
 * disembunyikan dulu. Ubah ke true bila peringatan itu dibutuhkan lagi (dipakai di app/02-…).
 */
const TAMPILKAN_PERINGATAN_BASELINE = false;

/** Ringkasan sektor berbaseline untuk notifikasi sesudah Hitung (null bila tidak ada). */
function pesanBaseline() {
  const b = ASAL_ISIAN.baseline || {};
  const nG = (b.gpdrb || []).length, nE = (b.elas || []).length;
  if (!nG && !nE) return null;
  const bagian = [];
  if (nG) bagian.push('laju PDRB proyeksi (' + nG + ' sektor)');
  if (nE) bagian.push('elastisitas proyeksi (' + nE + ' sektor)');
  return bagian.join(' dan ') + ' tidak ada di berkas, sehingga dipakai <b>baseline historis ' +
    P.hA + '–' + P.hZ + '</b> (laju PDRB = CAGR R05, elastisitas = R16). Silakan sesuaikan di ' +
    'Lembar Kerja: <b>PDRB · Nilai PDRB</b> dan <b>KK · Elastisitas</b>.';
}
