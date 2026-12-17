/* ═══ js/langkah-2-unggah-data/01-halaman-unggah.js — Halaman Langkah 2: kotak unggah, kartu berkas, kartu parameter, Ganti/Perbarui berkas, Isi berkas
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/01-umum-dasar.js, app/04-umum-bar-langkah-halaman.js, app/05-lembar-kerja-tampilan-excel.js, app/06-konfigurasi-awal-target-perbarui.js ═══ */
'use strict';

/** Kosongkan mesin: tidak ada data, tidak ada hasil, tidak ada rumus dijalankan. */
function siapkanAwal() {
  RAW = {}; ODD = {}; EXCEL = {}; TARGET = {};
  C = {}; BERKAS = null; SIAP = false;
  P = parameterAwal();
  halaman = 'unggah'; rumusPop = null; MODAL = null;
  tutupKonfirmasi();
  CATATAN = {}; KUNCI = {}; USULAN = {}; LAJU_AWAL = null; PELATIHAN = []; LEMBAR_ASLI = {}; STATUS_HASIL = null; MENGHITUNG = false;
  MENU_PANDUAN = false;
  BUKA_L2 = false;          // mesin kosong dibuka dari Langkah 1 (Ganti berkas lalu memilih Langkah 2)
}

/** Kosongkan mesin untuk mengganti berkas, lalu kembali ke halaman Unggah Data. */
function gantiBerkas() {
  siapkanAwal();
  hapusSimpanan();          // pekerjaan lama dibuang atas pilihan pengguna (sudah dikonfirmasi)
  PULIH_TERTUNDA = null;
  keAtas = true;
  BUKA_L2 = true;           // 15 Des: tetap di Langkah 2, tempat kotak unggah berkas baru
  notify('warn', 'Data dikosongkan',
    'Mesin kembali kosong. Masukkan berkas Excel baru, lalu tekan Hitung.');
  render();
}

const fmtUkuran = b => b < 1024 ? b + ' B'
  : b < 1048576 ? (b / 1024).toFixed(1).replace('.', ',') + ' KB'
  : (b / 1048576).toFixed(1).replace('.', ',') + ' MB';

/** Ikon garis (SVG) untuk halaman Unggah Data. */
const SVG_UG = {
  cek: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7"/></svg>',
  awas: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 3 2 20h20L12 3z"/><path d="M12 10v4M12 17h.01"/></svg>',
  kunci: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>',
  perisai: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 3 4 6v6c0 4.5 3.4 8 8 9 4.6-1 8-4.5 8-9V6l-8-3z"/></svg>',
  cekKecil: '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="m5 12.5 4.5 4.5L19 7"/></svg>',
  ulang: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 12a8 8 0 1 0 2.3-5.7M4 4v4h4"/></svg>',
  hitung: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8M8 12h.01M12 12h.01M16 12h.01M8 16h.01M12 16h.01M16 16h.01"/></svg>',
  // Chevron kanan untuk tombol "Lanjut ke Langkah 2" & "Lembar Kerja"
  lanjut: '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>',
  serongKananAtas: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M9 7h8v8"/></svg>',
  unggah: '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>'
};

/** Langkah 2 — berkas yang sedang dipegang mesin: baris berkas, catatan pemeriksaan, dan isi berkas. */
function kartuBerkas() {
  if (!BERKAS) return null;
  const k = el('div', 'ug-berkas ' + (BERKAS.diterapkan ? 'is-ok' : 'is-tunggu'));
  k.id = 'kartuBerkas';

  const bar = el('div', 'ug-filebar');
  const ik = el('span', 'ug-file-ic');
  ik.setAttribute('aria-hidden', 'true');
  const img = el('img', 'ug-file-img');
  img.src = 'assets/ikon/icons8-excel-24.png'; img.alt = ''; img.width = 24; img.height = 24;
  ik.appendChild(img);
  bar.appendChild(ik);
  const isi = el('div', 'ug-file-isi');
  const nama = el('div', 'ug-file-nama', BERKAS.nama);
  nama.title = BERKAS.nama;
  isi.appendChild(nama);
  // Di bawah nama berkas cukup ukurannya; rentang tahun ada di formulir Konfigurasi Awal.
  if (BERKAS.ukuran) isi.appendChild(el('div', 'ug-sub', fmtUkuran(BERKAS.ukuran)));
  bar.appendChild(isi);
  const aksi = el('div', 'ug-filebar-aksi');
  // 16 Des (koreksi Gilang, gambar koreksi\2026-12-16-1): lencana "Valid" & "menunggu/sudah dihitung" dihapus.
  // "Ganti berkas" mengosongkan mesin & kembali ke kotak unggah Langkah 2.
  const bl = el('button', 'ug-btn ug-btn-sekunder ug-btn-timbul', 'Reset');
  bl.id = 'btnGanti'; bl.type = 'button';
  bl.title = 'Kosongkan mesin dan unggah berkas lain';
  bl.onclick = konfirmasiGanti;
  aksi.appendChild(bl);
  bar.appendChild(aksi);
  k.appendChild(bar);

  // Isi berkas
  const blok = el('div', 'ug-isi');
  blok.appendChild(el('h3', 'ug-h3 ug-h3-kecil', 'Isi berkas'));
  const dl = el('dl', 'ug-facts');
  [['Nama daerah', BERKAS.daerah || 'Tidak tercantum', !!BERKAS.daerah],
   ['Data proyeksi', BERKAS.pA ? BERKAS.pA + '–' + BERKAS.pZ : 'Tidak terbaca', !!BERKAS.pA]
   // 16 Des (koreksi Gilang): "Laju pertumbuhan dari berkas" & "Target dari berkas" dihapus dari Isi berkas.
  ].forEach(([lab, nilai, ok]) => {
    const f = el('div', 'ug-fact' + (ok ? '' : ' is-warn'));
    f.appendChild(el('dt', '', lab));
    const dd = el('dd');
    dd.innerHTML = (ok ? SVG_UG.cek : SVG_UG.awas) + '<span>' + esc(nilai) + '</span>';
    f.appendChild(dd);
    dl.appendChild(f);
  });
  blok.appendChild(dl);
  k.appendChild(blok);
  // Sesudah "Perbarui berkas": apa saja yang berubah dibanding berkas sebelumnya (tetap tampil sampai berkas diganti).
  if (BERKAS.pembaruan) {
    const pb = el('div', 'ug-perubahan');
    pb.id = 'perubahanBerkas';
    pb.setAttribute('role', 'status');
    pb.appendChild(el('h3', 'ug-h3 ug-h3-kecil', 'Diperbarui dari ' + BERKAS.pembaruan.dari));
    const ul = el('ul', 'ug-perubahan-daftar');
    (BERKAS.pembaruan.daftar.length ? BERKAS.pembaruan.daftar : ['Tidak ada perubahan isi dibanding berkas sebelumnya.'])
      .forEach(t => { const li = el('li'); li.innerHTML = t; ul.appendChild(li); });
    pb.appendChild(ul);
    k.appendChild(pb);
  }
  return k;
}

/**
 * Langkah 2 — formulir parameter perhitungan (terisi otomatis dari berkas). Isian diperiksa seketika:
 * kesalahan menandai kotaknya merah dan menonaktifkan Hitung; mengubah isian menandai hasil lama
 * belum diperbarui. refs (opsional) = { hint, hitung } dari bilah aksi.
 */
function kartuParameter(refs, paksaBuka) {
  if (!BERKAS || !BERKAS.param) return null;
  const pr = BERKAS.param;
  if (!BERKAS.paramAwal) BERKAS.paramAwal = { hA: pr.hA, hZ: pr.hZ, pA: pr.pA, pZ: pr.pZ, thDasar: pr.thDasar };
  const awal = BERKAS.paramAwal;
  const pilihan = (BERKAS.pilihanTahun && BERKAS.pilihanTahun.length)
    ? BERKAS.pilihanTahun : [pr.hA, pr.hZ];
  const berubah = () => { if (BERKAS) BERKAS.diterapkan = false; };

  const k = el('div', 'ug-form');
  k.id = 'kartuParam';
  const kep = el('div', 'ug-form-h');
  const kj = el('div');
  kj.appendChild(el('h3', 'ug-h3', 'Parameter perhitungan'));
  kj.appendChild(el('span', 'ug-sub', 'Sudah terisi otomatis dari berkas. Ubah hanya bila perlu.'));
  kep.appendChild(kj);
  const reset = el('button', 'ug-btn ug-btn-ghost ug-reset');
  reset.type = 'button'; reset.id = 'btnParamAwal';
  reset.innerHTML = SVG_UG.ulang + 'Kembalikan dari berkas';
  reset.onclick = () => { Object.assign(pr, awal); berubah(); render(); };
  kep.appendChild(reset);
  // 16 Des (koreksi Gilang): lencana "Terisi dari berkas" di kartu Parameter perhitungan dihapus.
  k.appendChild(kep);

  // Ringkasan: umumnya parameter tidak perlu diubah, jadi formulir lengkap baru tampil bila dibuka
  // (atau otomatis bila ada isian yang salah / perlu diperiksa / sudah diubah).
  const ring = el('div', 'ug-ringkas');
  const chip = (label) => {
    const c = el('span', 'ug-chip');
    c.appendChild(el('span', null, label));
    const b = el('b');
    c.appendChild(b);
    ring.appendChild(c);
    return b;
  };
  const cWil = chip('Wilayah');
  const cHist = chip('Historis'), cProj = chip('Proyeksi'), cDasar = chip(LABEL_TAHUN_DASAR);
  const ubah = el('button', 'ug-btn ug-btn-sekunder ug-btn-timbul');
  ubah.type = 'button'; ubah.id = 'btnUbahParam';
  // 17 Des (Gilang): bawaannya langsung terbuka (paramBuka belum diisi = terbuka); "Tutup" meringkasnya.
  ubah.onclick = () => { BERKAS.paramBuka = BERKAS.paramBuka === false; render(); };
  ring.appendChild(ubah);
  k.appendChild(ring);

  const body = el('div', 'ug-form-b');
  const medan = (idLabel, label, isi, idHint, hint, kelas) => {
    const f = el('div', 'ug-field' + (kelas ? ' ' + kelas : ''));
    const l = el('span', 'ug-field-l', label);
    l.id = idLabel;
    f.appendChild(l);
    f.appendChild(isi);
    const h = el('span', 'ug-field-h', hint);
    if (idHint) h.id = idHint;
    f.appendChild(h);
    body.appendChild(f);
    return h;
  };
  // Wilayah: provinsi lalu kabupaten/kota (sama dengan jendela Unduh template; kab/kota kosong = provinsi).
  // Mengganti wilayah tidak mengubah angka, jadi tidak perlu Hitung ulang; penanda jenis wilayah ikut diperbarui.
  const wil = pilihWilayahDua('pProvinsi', 'pKabKota', BERKAS.daerah || '', nama => {
    if (!nama) return;                       // provinsi dikosongkan: nama wilayah lama dipertahankan
    BERKAS.daerah = nama;
    if (SIAP && BERKAS.diterapkan) pasangDaerah(BERKAS.daerah);
    fokusBerikut = 'pKabKota';
    jadwalSimpan();
    render();
  });
  wil.prov.setAttribute('aria-label', 'Provinsi');
  const wadahWil = el('div', 'ug-wilayah');
  wadahWil.appendChild(wil.prov);
  if (wil.kab) {                             // kab/kota tampil sesudah provinsi dipilih (v193)
    wil.kab.setAttribute('aria-label', 'Kabupaten/kota');
    wadahWil.appendChild(wil.kab);
  }
  // 17 Des (Gilang): keterangan kecil di bawah isian Parameter disembunyikan (dijadikan komentar, tidak dihapus).
  // Untuk menampilkan lagi: hapus tanda komentar pada kalimat keterangan di bawah ini (juga di Rentang data historis,
  // Rentang proyeksi, Tahun dasar, dan baris pHint.textContent di fungsi perbarui()).
  // Peringatan "Nama di berkas … tidak ada di daftar wilayah" tetap tampil karena itu pesan masalah, bukan keterangan.
  medan('lWilayah', 'Wilayah', wadahWil, null,
    (wil.asing ? 'Nama di berkas "' + wil.asing + '" tidak ada di daftar wilayah; pilih provinsi & kabupaten/kotanya. ' : '')
    // + 'Terisi dari sheet Setting berkas. Pilih "Semua kabupaten/kota" untuk seluruh provinsi. Dipakai di judul hasil, Unduh Data, dan laporan Word.'
    ,
    'ug-field-penuh');
  // Tahun dipilih dari dropdown (bukan diketik) supaya tidak salah ketik.
  // Proyeksi: sesudah tahun data pertama s.d. 15 tahun sesudah tahun data terakhir. Historis & tahun dasar
  // (arahan pengguna 14 Des, mesin mentor hanya memberi tahun yang ada di data): 15 tahun sebelum tahun data
  // pertama s.d. 15 tahun sesudah tahun data terakhir; tahun di luar tabel PUK & TPAK diberi peringatan di bawah.
  // Nilai yang sedang dipakai selalu ikut tercantum.
  const tahunData = pilihan.slice().sort((a, b) => a - b);
  const deret = (a, z) => { const o = []; for (let y = a; y <= z; y++) o.push(y); return o; };
  const opsiHist = tahunData.length ? deret(tahunData[0] - 15, tahunData[tahunData.length - 1] + 15) : [];
  const opsiProj = tahunData.length ? deret(tahunData[0] + 1, tahunData[tahunData.length - 1] + 15) : [];
  const angka = (id, label, nilai, set, opsi) => {
    const i = el('select', 'ug-range-in ug-range-pilih');
    i.id = id;
    i.setAttribute('aria-label', label);
    const daftar = opsi.indexOf(nilai) >= 0 || !isFinite(nilai) ? opsi : opsi.concat([nilai]).sort((a, b) => a - b);
    daftar.forEach(y => {
      const o = el('option', null, String(y));
      o.value = y;
      if (y === nilai) o.selected = true;
      i.appendChild(o);
    });
    i.value = nilai;
    i.oninput = () => { const v = parseInt(i.value, 10); if (isFinite(v)) { set(v); berubah(); perbarui(); } };
    i.onchange = () => { i.oninput(); render(); };
    return i;
  };
  const rentang = (id, labelId, a, b) => {
    const d = el('div', 'ug-range');
    d.id = id;
    d.setAttribute('role', 'group');
    d.setAttribute('aria-labelledby', labelId);
    d.appendChild(a); d.appendChild(el('span', 'ug-range-sd', 's.d.')); d.appendChild(b);
    return d;
  };
  const rHist = rentang('rHist', 'lHist',
    angka('pHA', 'Tahun awal historis', pr.hA, v => { pr.hA = v; }, opsiHist),
    angka('pHZ', 'Tahun akhir historis', pr.hZ, v => { pr.hZ = v; }, opsiHist));
  medan('lHist', 'Rentang data historis', rHist, null, ''
    // + 'Tahun awal & akhir dipakai untuk menghitung laju pertumbuhan bawaan.'
  );
  const rProj = rentang('rProj', 'lProj',
    angka('pPA', 'Tahun awal proyeksi', pr.pA, v => { pr.pA = v; }, opsiProj),
    angka('pPZ', 'Tahun akhir proyeksi', pr.pZ, v => { pr.pZ = v; }, opsiProj));
  const pHint = medan('lProj', 'Rentang proyeksi', rProj, 'pHint', ''
    // + 'Tahun-tahun yang akan diproyeksikan.'
  );
  const td = el('select', 'ug-input');
  td.id = 'pTahunDasar';
  td.setAttribute('aria-labelledby', 'lDasar');
  const opsiDasar = opsiHist.indexOf(pr.thDasar) >= 0 || !isFinite(pr.thDasar)
    ? opsiHist : opsiHist.concat([pr.thDasar]).sort((a, b) => a - b);
  opsiDasar.forEach(y => {
    const o = el('option', null, String(y));
    o.value = y;
    if (pr.thDasar === y) o.selected = true;
    td.appendChild(o);
  });
  td.onchange = () => { pr.thDasar = parseInt(td.value, 10); berubah(); render(); };
  medan('lDasar', LABEL_TAHUN_DASAR, td, null, ''
    // + 'Tahun awal perhitungan proyeksi, biasanya tahun historis terakhir. ' +
    // 'Tahun yang tidak ada di tabel PUK & TPAK diberi peringatan.'
  );
  k.appendChild(body);

  // Garis waktu: historis · proyeksi · tahun dasar
  const tl = el('div', 'ug-tl');
  tl.setAttribute('aria-hidden', 'true');
  const tlBar = el('div', 'ug-tl-bar');
  tl.appendChild(tlBar);
  const leg = el('div', 'ug-legend');
  leg.innerHTML = '<span><i class="is-hist"></i>Historis</span><span><i class="is-proj"></i>Proyeksi</span>' +
    '<span><i class="is-dasar"></i>' + LABEL_TAHUN_DASAR + '</span>';
  tl.appendChild(leg);
  k.appendChild(tl);

  const catatan = el('div', 'ug-note is-warn ug-param-cat');
  k.appendChild(catatan);

  function perbarui() {
    const histBad = !pr.hA || !pr.hZ || pr.hA >= pr.hZ;
    const projBad = !pr.pA || !pr.pZ || pr.pA > pr.pZ || pr.pA <= pr.thDasar;
    let err = '';
    if (histBad) err = 'Tahun awal historis harus lebih kecil dari tahun akhir.';
    else if (projBad) err = pr.pA <= pr.thDasar
      ? 'Proyeksi harus dimulai setelah tahun dasar (' + pr.thDasar + ').'
      : 'Tahun awal proyeksi tidak boleh melewati tahun akhir.';
    cHist.textContent = (pr.hA || '?') + '–' + (pr.hZ || '?');
    cProj.textContent = (pr.pA || '?') + '–' + (pr.pZ || '?');
    cDasar.textContent = String(pr.thDasar || '?');
    cWil.textContent = BERKAS.daerah || '—';
    aturKelas(rHist, 'is-salah', histBad);
    aturKelas(rProj, 'is-salah', projBad);
    pHint.className = projBad ? 'ug-field-err' : 'ug-field-h';
    // Pesan kesalahan tahun proyeksi tetap tampil; keterangan biasa disembunyikan (17 Des, lihat catatan di atas medan Wilayah).
    pHint.textContent = projBad && !histBad ? err : '' /* 'Tahun-tahun yang akan diproyeksikan.' */;
    const diubah = ['hA', 'hZ', 'pA', 'pZ', 'thDasar'].some(x => pr[x] !== awal[x]);
    reset.hidden = !diubah;
    aturKelas(reset, 'is-sembunyi', !diubah);

    // Peringatan yang tidak menghalangi Hitung
    const peringatan = [];
    if (pilihan.indexOf(pr.thDasar) < 0) {
      peringatan.push('Tahun dasar ' + pr.thDasar + ' tidak ada di tabel PUK/TPAK berkas ini — ' +
        'proyeksinya akan datar karena laju tidak terhitung.');
    }
    tahunHistorisLuar(pr, pilihan).forEach(t => peringatan.push(t));
    catatan.innerHTML = peringatan.length
      ? SVG_UG.awas + '<span><b>Periksa lagi.</b><ul class="flist">' + peringatan.map(t => '<li>' + t + '</li>').join('') + '</ul></span>'
      : '';
    aturKelas(catatan, 'is-sembunyi', !peringatan.length);

    // Garis waktu
    let html = '';
    const lo = Math.min(pr.hA || pr.pA, pr.pA || pr.hA), hi = Math.max(pr.pZ || pr.hZ, pr.hZ || pr.pZ);
    if (lo && hi && hi - lo < 40 && hi >= lo) {
      for (let y = lo; y <= hi; y++) {
        const c = 'ug-tl-y' + (y >= pr.hA && y <= pr.hZ ? ' is-hist' : '') + (y >= pr.pA && y <= pr.pZ ? ' is-proj' : '') +
          (y === pr.thDasar ? ' is-dasar' : '');
        // Label pendek ('18) dipakai di layar sempit supaya 4 angka tahun tidak saling menempel.
        html += '<div class="' + c + '" title="' + y + '"><div class="ug-tl-c"></div><span class="ug-tl-pjg">' + y +
          '</span><span class="ug-tl-pdk">\'' + String(y).slice(-2) + '</span></div>';
      }
    }
    tlBar.innerHTML = html;

    // Bilah aksi: petunjuk & tombol Hitung
    // 17 Des (Gilang): kalimat informasi di bilah bawah disembunyikan (dijadikan komentar, tidak dihapus);
    // pesan salah (err) tetap tampil karena hanya di sini pengguna diberi tahu kenapa tombol Hitung mati.
    // Untuk menampilkan lagi: ganti '' dengan bagian yang dikomentari di sebelahnya.
    if (refs && refs.hint) {
      refs.hint.className = 'ug-sub ug-hint' + (err ? ' is-salah' : '');
      refs.hint.textContent = err ? err : '' /*
        : (BERKAS.diterapkan ? 'Sudah dihitung. Ubah parameter lalu tekan Hitung ulang, atau buka hasilnya.'
                             : 'Akan memproyeksikan ' + pr.pA + '–' + pr.pZ + ' dari tahun dasar ' + pr.thDasar + '.') */;
    }
    if (refs && refs.hitung) {
      aturKelas(refs.hitung, 'is-off', !!err);
      if (err) refs.hitung.setAttribute('aria-disabled', 'true');
      else if (refs.hitung.removeAttribute) refs.hitung.removeAttribute('aria-disabled');
    }
    return { err, nPeringatan: peringatan.length, diubah };
  }
  const st = perbarui();
  // Di pita tampilan lembar, formulir langsung terbuka (ringkasannya sudah ada di tombol pita).
  if (paksaBuka) {
    ring.hidden = true; aturKelas(ring, 'is-sembunyi', true);
    return k;
  }
  // Ringkas atau terbuka: terbuka bila diminta, atau bila ada yang perlu diperhatikan.
  // 17 Des (Gilang): bawaan terbuka — ringkas hanya bila pengguna menekan "Tutup" (paramBuka === false).
  const bukaPengguna = BERKAS.paramBuka !== false;
  const terbuka = !!(bukaPengguna || st.err || st.nPeringatan || st.diubah);
  if (!terbuka) k.className += ' is-ringkas';
  ubah.textContent = terbuka ? (bukaPengguna ? 'Tutup' : 'Ubah parameter') : 'Ubah parameter';
  ubah.hidden = terbuka && !bukaPengguna;     // terbuka otomatis: tombolnya tidak diperlukan
  aturKelas(ubah, 'is-sembunyi', terbuka && !bukaPengguna);
  ubah.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
  return k;
}

/**
 * Peringatan untuk tahun ujung historis yang tidak ada di tabel PUK/TPAK
 * (R05 butuh kedua ujung; bila tidak ada, laju bawaan jadi 0).
 */
function tahunHistorisLuar(pr, pilihan) {
  return [['Tahun awal historis', pr.hA], ['Tahun akhir historis', pr.hZ]]
    .filter(([, y]) => (pilihan || []).indexOf(y) < 0)
    .map(([nama, y]) => nama + ' ' + y + ' tidak ada di tabel PUK/TPAK berkas ini — laju bawaan ' +
      'dan elastisitas historis tidak terhitung (jadi 0), sehingga proyeksi baris yang tidak punya ' +
      'sheet adj akan datar.');
}

/** Halaman 'unggah'. Langkah 1 Unduh Data: panduan → unduh template → unggah berkas · Langkah 2: parameter & Hitung. */
function panelUnggah() {
  const w = el('div', 'panel panel-unggah');
  const grid = el('div', 'ug-grid');
  const kartu = el('section', 'ug-kartu');
  const pad = el('div', 'ug-pad');
  const sudah = !!(BERKAS && SIAP && BERKAS.diterapkan);
  // Langkah 1 tampil sendiri walau berkas sudah masuk (dibuka lewat klik Langkah 1).
  // 15 Des (Gilang): tanpa berkas, Langkah 2 dibuka lewat bar langkah / tombol "Lanjut ke Langkah 2" (BUKA_L2).
  const l1 = BERKAS ? diLangkah1() : langkahAktif() === 1;
  const l1Berkas = !!BERKAS && l1;

  // Bar 4 langkah ada di atas halaman (#langkahBar, sama dengan halaman hasil); di sini cukup judulnya.
  const kepala = el('div', 'ug-kepala');
  kepala.appendChild(el('p', 'ug-label ug-alis', 'Langkah ' + (l1 ? 1 : 2) + ' dari 4'));
  kepala.appendChild(el('h2', 'ug-h2', MENGHITUNG ? 'Menghitung…' : l1 ? 'Unduh Template' : 'Unggah Data'));
  // Langkah 1 tanpa kalimat pengantar: cara penggunaan sudah ada di kartu kanan.
  if (l1Berkas) kepala.appendChild(el('p', 'ug-lede',
    'Berkas sudah diunggah. Berkas yang sedang dipakai dan tombol Reset ada di Langkah 2.'));
  else if (!BERKAS && !l1) kepala.appendChild(el('p', 'ug-lede',
    'Unggah berkas Excel yang sudah diisi. Parameternya terisi otomatis dari berkas.'));
  // 16 Des (koreksi Gilang): kalimat "Berkas sudah terbaca dan parameternya terisi otomatis…" (belum dihitung) dihapus.
  else if (BERKAS && sudah) kepala.appendChild(el('p', 'ug-lede',
    'Berkas ini sudah dihitung. Buka Lembar Kerja, atau ubah parameter lalu tekan Hitung ulang.'));
  pad.appendChild(kepala);

  /* Bilah aksi dibuat lebih dulu supaya formulir parameter bisa memperbarui petunjuk & tombol Hitung */
  const aksi = el('div', 'ug-aksi');
  // Tidak ada tombol "Kembali" di sini: mengosongkan berkas hanya lewat "Ganti berkas" (satu tombol, satu arti).
  const kiri = el('div', 'ug-aksi-kiri');
  const hint = el('span', 'ug-sub ug-hint', !BERKAS
    // 17 Des (Gilang): dua keterangan Langkah 1 (sebelum & sesudah berkas diunggah) disembunyikan
    // (dijadikan komentar, tidak dihapus). Untuk menampilkan lagi: ganti '' dengan kalimat yang dikomentari di sebelahnya.
    ? '' /* 'Template sudah diisi? Lanjut ke Langkah 2 untuk mengunggah berkasnya.' */
    : l1Berkas ? '' /* 'Berkas siap. Lanjut ke Langkah 2 untuk memeriksa parameter' + (sudah ? '.' : ' lalu menekan Hitung.') */
    : MENGHITUNG ? 'Menjalankan rumus RTK Makro…'
    : sudah ? 'Sudah dihitung. Ubah parameter lalu tekan Hitung ulang, atau buka Lembar Kerja.'
            : 'Semua siap. Tekan Hitung untuk menjalankan rumus.');
  hint.setAttribute('role', 'status');
  kiri.appendChild(hint);
  aksi.appendChild(kiri);
  const tombol = el('div', 'ug-aksi-b');
  const b = el('button', 'ug-btn ' + (sudah ? 'ug-btn-sekunder' : 'ug-btn-primer ug-btn-besar') +
    (BERKAS && !MENGHITUNG ? '' : ' is-off'));
  b.id = 'btnHitung'; b.type = 'button';
  if (!BERKAS) {
    // Di Langkah 1 tombolnya "Lanjut ke Langkah 2 →" — aktif setelah berkas diunggah;
    // diklik sebelum ada berkas → diberi tahu untuk mengunggah dulu & kotak unggah disorot (keLangkah).
    b.innerHTML = '<span>Lanjut ke Langkah 2</span>' + SVG_UG.lanjut;
    b.setAttribute('aria-disabled', 'true');
    b.title = 'Unggah berkas Excel dulu untuk lanjut ke Langkah 2 — Unggah Data';
    b.onclick = () => keLangkah(2);
  } else {
    b.innerHTML = SVG_UG.hitung + '<span>' + (MENGHITUNG ? 'Menghitung…' : sudah ? 'Hitung ulang' : 'Hitung sekarang') + '</span>';
    if (MENGHITUNG) b.setAttribute('aria-disabled', 'true');
    b.title = 'Jalankan rumus RTK Makro atas berkas ini';
    b.onclick = tekanHitung;
  }
  if (l1) {
    // Langkah 1 (dengan atau tanpa berkas): satu tombol maju ke Konfigurasi Awal (unggah & Hitung ada di sana).
    b.className = 'ug-btn ug-btn-primer ug-btn-besar';
    b.setAttribute('aria-disabled', 'false');
    b.id = 'btnLanjutL2';
    b.innerHTML = '<span>Lanjut ke Langkah 2</span>' + SVG_UG.lanjut;
    b.title = 'Buka Langkah 2 — Unggah Data';
    b.onclick = () => keLangkah(2);
  }
  // 16 Des (Gilang): tombol daftar isi berkas (40 tabel, ✓ ada isi / ✗ kosong), letaknya sebelum Hitung.
  if (BERKAS && !l1) {
    const bi = el('button', 'ug-btn ug-btn-sekunder', 'Lihat isi berkas');
    bi.type = 'button'; bi.id = 'btnIsiBerkas';
    bi.title = 'Tampilkan daftar 40 tabel template: mana yang berisi data dan mana yang kosong';
    bi.setAttribute('aria-haspopup', 'dialog');
    bi.onclick = bukaIsiBerkas;
    tombol.appendChild(bi);
  }
  tombol.appendChild(b);
  if (sudah && !l1Berkas) {
    const bh = el('button', 'ug-btn ug-btn-primer ug-btn-besar');
    bh.innerHTML = '<span>Lembar Kerja</span>' + SVG_UG.lanjut;
    bh.type = 'button'; bh.id = 'btnLihatHasil';
    bh.title = 'Buka Langkah 3 — Lembar Kerja tanpa menghitung ulang';
    bh.onclick = () => keHalaman('hasil');
    tombol.appendChild(bh);
  }
  aksi.appendChild(tombol);

  /* Langkah 1 (v195, masukan mentor 15 Des): ① unduh template (wilayah + kode, tahun, konfirmasi) → ② unggah berkas.
     Panduan mendapatkan data (BPS & Pusdatik) = tombol kecil di kartu "Cara penggunaan" (kolom kanan).
     Langkah 2 — berkas yang sudah masuk. */
  // 15 Des (Gilang): Langkah 1 = kartu template saja; kotak unggah & data contoh pindah ke Langkah 2.
  if (l1) pad.appendChild(kartuTemplateL1());
  else {
    // 16 Des (koreksi Gilang): label "Unggah berkas yang sudah diisi" di atas kotak unggah dihapus.
    pad.appendChild(zonaUnggah());
  }

  // 16 Des (masukan tenaga ahli makro Mas Heril): tombol "Coba dengan data contoh" dihapus dari Langkah 2.

  /* Langkah 2 — parameter perhitungan (tidak tampil di Langkah 1) */
  const par = l1Berkas ? null : kartuParameter({ hint, hitung: b });
  if (par) pad.appendChild(par);
  /* Langkah 2 — tabel Target yang bisa diedit (14 Des, prioritas pengguna) */
  const ktg = par ? kartuTarget({ hint }) : null;
  if (ktg) pad.appendChild(ktg);
  kartu.appendChild(pad);
  // Bilah bawah (petunjuk + tombol) tidak ditampilkan di Langkah 1 tanpa berkas — berkas
  // yang diunggah langsung membawa ke Langkah 2; di Konfigurasi Awal bilah ini berisi tombol Hitung.
  // Langkah 1 dengan berkas berisi tombol "Lanjut ke Langkah 2".
  if (BERKAS || l1) kartu.appendChild(aksi);
  grid.appendChild(kartu);
  // Kolom samping hanya di Langkah 1 ("Cara penggunaan"); di Konfigurasi Awal kartu utama selebar halaman.
  if (l1) grid.appendChild(kolomSampingUnggah());
  else grid.className += ' is-penuh';
  w.appendChild(grid);
  return w;
}

/** Area tarik-lepas berkas (#kotakUnggah, #fileIn) — atau kartu berkas bila sudah ada. Dipakai kedua tampilan. */
function zonaUnggah() {
  // 15 Des (Gilang, revisi): kartu berkas (nama berkas & Isi berkas) dipindah ke Langkah 2, di atas kotak
  // Unggah / Perbarui berkas. Langkah 1 selalu menampilkan kotak unggah biasa, juga sesudah berkas masuk.
  const diL2 = BERKAS && !diLangkah1();
  const zona = el('div', 'ug-zona' + (diL2 ? ' is-terisi' : ' is-kosong'));
  zona.id = 'kotakUnggah';
  const f = el('input'); f.type = 'file'; f.id = 'fileIn'; f.accept = '.xlsx,.xls'; f.className = 'inp ug-file-in';
  f.onchange = () => bacaBerkas(f.files[0]);
  if (diL2) {
    zona.appendChild(kartuBerkas());
    zona.appendChild(f);
    // 16 Des (koreksi Gilang): kotak "Unggah / Perbarui berkas" dihapus; berkas lain lewat "Ganti berkas".
  } else {
    const drop = el('label', 'ug-drop');
    drop.setAttribute('tabindex', '0');
    drop.setAttribute('aria-label', 'Pilih berkas Excel, atau tarik berkas ke sini');
    drop.appendChild(f);
    const ik = el('span', 'ug-drop-ic');
    ik.setAttribute('aria-hidden', 'true');
    ik.innerHTML = SVG_UG.unggah;
    drop.appendChild(ik);
    const j = el('p', 'ug-drop-j');
    j.innerHTML = 'Tarik berkas Excel ke sini, atau <span>pilih dari komputer</span>';
    drop.appendChild(j);
    drop.appendChild(el('p', 'ug-drop-sub', 'Format .xlsx atau .xls · Template RTK Makro'));
    drop.onkeydown = e => {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); if (typeof f.click === 'function') f.click(); }
    };
    drop.ondragover = e => { e.preventDefault(); aturKelas(drop, 'is-atas', true); };
    drop.ondragleave = () => aturKelas(drop, 'is-atas', false);
    drop.ondrop = e => {
      e.preventDefault();
      aturKelas(drop, 'is-atas', false);
      const berkas = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
      if (berkas) bacaBerkas(berkas);
    };
    zona.appendChild(drop);
  }
  zona.appendChild(el('div', 'up-st is-diam', ''));
  return zona;
}

/* ── Langkah 2: Unggah / Perbarui berkas (v190) ──────────────────────
 * Satu berkas untuk unggahan pertama dan pembaruan (ADR-29): template yang sudah diisi, atau berkas hasil
 * Unduh Data yang diubah di Excel, diunggah di kotak ini TANPA mengosongkan mesin. Berkas dibaca dan
 * divalidasi persis seperti unggahan pertama (bacaBerkas); bila ditolak, berkas sekarang tetap dipakai.
 * Bila sah, isinya menggantikan berkas sekarang, ringkasan perubahannya ditampilkan, lalu pengguna menekan
 * Hitung. Hanya pembacaan berkas — rumus dan engine tidak berubah. */
function sidikIsiBerkas(raw, adj, tanda) {
  const s = obj => { const h = {}; Object.keys(obj || {}).forEach(k => { h[k] = JSON.stringify(obj[k]); }); return h; };
  return { tabel: s(raw), adj: s(adj), tanda: s(tanda) };
}

/** Daftar perubahan (HTML pendek) dari berkas lama ke berkas baru; [] bila isinya sama. */
function bedaBerkas(lama, baru) {
  const d = [];
  if (!lama) return d;
  if (!lama.sidik || !baru.sidik) {
    d.push('Berkas <b>' + esc(lama.nama) + '</b> diganti seluruhnya oleh <b>' + esc(baru.nama) + '</b>.');
    return d;
  }
  const kodeList = ks => ks.slice(0, 8).map(k => '<code>' + esc(k) + '</code>').join(', ') + (ks.length > 8 ? ' dan ' + (ks.length - 8) + ' lainnya' : '');
  const banding = (a, b) => {
    const semua = Object.keys(Object.assign({}, a, b)).sort((x, y) => x.localeCompare(y, 'id', { numeric: true }));
    return { ubah: semua.filter(k => a[k] && b[k] && a[k] !== b[k]), tambah: semua.filter(k => !a[k] && b[k]), hilang: semua.filter(k => a[k] && !b[k]) };
  };
  const t = banding(lama.sidik.tabel, baru.sidik.tabel);
  if (t.ubah.length) d.push('Angka berubah di ' + t.ubah.length + ' tabel: ' + kodeList(t.ubah) + '.');
  if (t.tambah.length) d.push('Tabel baru terisi: ' + kodeList(t.tambah) + '.');
  if (t.hilang.length) d.push('Tabel tidak ada lagi di berkas baru: ' + kodeList(t.hilang) + '.');
  const pl = lama.param || {}, pb = baru.param || {};
  if (pl.hA !== pb.hA || pl.hZ !== pb.hZ) d.push('Tahun historis: ' + pl.hA + '–' + pl.hZ + ' → <b>' + pb.hA + '–' + pb.hZ + '</b>.');
  if (pl.pA !== pb.pA || pl.pZ !== pb.pZ) d.push('Tahun proyeksi: ' + pl.pA + '–' + pl.pZ + ' → <b>' + pb.pA + '–' + pb.pZ + '</b>.');
  if (pl.thDasar !== pb.thDasar) d.push('Tahun dasar: ' + pl.thDasar + ' → <b>' + pb.thDasar + '</b>.');
  if ((lama.daerah || '') !== (baru.daerah || '')) d.push('Nama wilayah: ' + esc(lama.daerah || '(kosong)') + ' → <b>' + esc(baru.daerah || '(kosong)') + '</b>.');
  const tg = banding(sidikTarget(lama.target), sidikTarget(baru.target));
  const tgSemua = tg.ubah.concat(tg.tambah, tg.hilang);
  if (tgSemua.length) d.push('Target berubah: ' + tgSemua.map(n => '<b>' + esc(n) + '</b>').join(', ') + '.');
  const a = banding(lama.sidik.adj, baru.sidik.adj);
  const aSemua = a.ubah.concat(a.tambah, a.hilang);
  if (aSemua.length) d.push('Laju di sheet Adj berubah: ' + kodeList(aSemua) + '.');
  const k = banding(lama.sidik.tanda, baru.sidik.tanda);
  const kSemua = k.ubah.concat(k.tambah, k.hilang);
  if (kSemua.length) d.push('Kunci/Catatan sheet Adj berubah: ' + kodeList(kSemua) + '.');
  return d;
}

/** Target per indikator → JSON (hanya tahun yang berisi angka), untuk dibandingkan. */
function sidikTarget(target) {
  const h = {};
  Object.keys(target || {}).forEach(ind => {
    const pt = (target[ind] && target[ind].perTahun) || {};
    const isi = {};
    Object.keys(pt).sort().forEach(y => { if (pt[y] !== null && pt[y] !== undefined && pt[y] !== '') isi[y] = pt[y]; });
    if (Object.keys(isi).length) h[ind] = JSON.stringify(isi);
  });
  return h;
}

/** Unggah / Perbarui berkas: konfirmasi bila sudah ada hasil, lalu baca berkas tanpa mengosongkan mesin. */
function perbaruiBerkas(file) {
  if (!file) return;
  const lama = BERKAS;
  const jalan = () => bacaBerkas(file, () => {
    if (!BERKAS || BERKAS === lama) return;
    const daftar = bedaBerkas(lama, BERKAS);
    BERKAS.pembaruan = { dari: lama ? lama.nama : '', daftar };
    notify('ok', daftar.length ? 'Berkas diperbarui' : 'Berkas dimuat ulang',
      '<code>' + esc(file.name) + '</code>' +
      (daftar.length ? '<ul class="flist">' + daftar.map(t => '<li>' + t + '</li>').join('') + '</ul>' : '<br>') +
      'Tekan <b>' + (SIAP ? 'Hitung ulang' : 'Hitung sekarang') + '</b> untuk menerapkan.', { kunci: 'perbarui-berkas' });
    jadwalSimpan();
    render();
  });
  if (!SIAP) { jalan(); return; }
  konfirmasi('Perbarui dengan berkas ini?',
    '<code>' + esc(file.name) + '</code> akan menggantikan isi <b>' + esc(lama.nama) + '</b>. ' +
    'Laju, Kunci, catatan, parameter, dan Target yang diubah di layar tetapi belum diunduh akan diganti isi berkas ini. ' +
    'Bila berkasnya ditolak, berkas sekarang tetap dipakai.',
    jalan, { jenis: 'ok', ya: 'Ya, perbarui' });
}

/** Kolom samping halaman Unggah Data: daftar periksa / arti parameter + catatan rumus & privasi. */
function kolomSampingUnggah() {
  const sisi = el('aside', 'ug-sisi');
  // Juga tampil di Langkah 1 walau berkas sudah masuk (dibuka lewat klik Langkah 1).
  {
    const cek = el('div', 'ug-kartu ug-cek-k');
    cek.id = 'kartuCara';   // disorot panduan (tur) & daftar isi panduan
    // Kartu samping berisi cara penggunaan, bahasa sederhana untuk ASN.
    // Urutan: data (tombol panduan di butir 1) → template (kartu ①) → unggah (②) → Hitung → hasil.
    cek.appendChild(el('h3', 'ug-h3', 'Cara penggunaan'));
    const ul = el('ol', 'ug-cek ug-cara');
    ['Ambil data awal: PDRB dari situs BPS, data Sakernas & lainnya dari Pusdatik (lihat panduan).',
     'Unduh template Excel: pilih wilayah dan tahun historis & proyeksi, lalu isi tabel yang perlu diisi.',
     'Unggah berkas Excel yang sudah diisi di kotak unggah Langkah 2.',
     'Periksa parameter di Unggah Data (rentang tahun), lalu tekan tombol Hitung.',
     'Lihat hasilnya di Lembar Kerja, lalu unduh dalam bentuk Excel atau Word.'
    ].forEach((t, i) => {
      const li = el('li'); li.appendChild(el('span', 'ug-cara-no', String(i + 1)));
      const isi = el('span', null, t);
      // 15 Des (uji pengguna): tombol panduan kembali kecil di sini — kartu besar di tengah terasa redundan.
      if (i === 0) {
        // Warna sama dengan tombol "Unduh template" (biru, tulisan putih) — uji pengguna 15 Des.
        const b = el('button', 'ug-btn ug-btn-primer ug-bps-btn');
        b.innerHTML = '<span>Lihat panduan ambil data</span>' + SVG_UG.serongKananAtas;
        b.type = 'button'; b.id = 'btnPanduanBps'; b.title = JUDUL_PANDUAN_DATA;
        b.onclick = () => bukaPanduanBps(0);
        isi.appendChild(el('br')); isi.appendChild(b);
      }
      li.appendChild(isi); ul.appendChild(li);
    });
    cek.appendChild(ul);
    sisi.appendChild(cek);
  }
  return sisi;
}

/** Tombol "Ganti berkas": konfirmasi Ya / Kembali dulu, baru berkas (dan hasil hitungnya) dikosongkan. */
function konfirmasiGanti() {
  const namaBerkas = BERKAS && BERKAS.nama
    ? '<span class="toast-file-pill">' + esc(BERKAS.nama) + '</span>'
    : '';
  const deskripsi = SIAP
    ? 'Seluruh hasil hitung, perubahan laju, dan catatan saat ini akan dikosongkan agar Anda bisa mengunggah berkas baru.'
    : 'Berkas saat ini akan dikosongkan agar Anda bisa mengunggah berkas baru.';
  konfirmasi(
    'Ganti berkas proyeksi?',
    namaBerkas + '<p class="toast-msg">' + deskripsi + '</p><p class="toast-warn-note">Tindakan ini tidak dapat dibatalkan.</p>',
    gantiBerkas,
    { bahaya: true, kembali: 'Batal', ya: 'Ganti berkas' }
  );
}

/** Tombol "Lihat isi berkas" (Langkah 2): buka jendela daftar tabel berkas. */
function bukaIsiBerkas() {
  MODAL = { jenis: 'isiBerkas' };
  render();
}

/**
 * Jendela daftar isi berkas (16 Des, permintaan Gilang): semua 40 tabel DAFTAR_TABEL_HISTORIS,
 * ✓ = sheet berisi angka bukan nol, ✗ = kosong / sheet tidak ada (dari BERKAS.tandaTabel).
 * Hanya informasi: tidak mengubah syarat berkas diterima (DATA_MINIMUM) maupun perhitungan.
 */
function jendelaIsiBerkas() {
  const tanda = (BERKAS && BERKAS.tandaTabel) || {};
  const tutup = () => { MODAL = null; render(); };
  const latar = el('div', 'modal-latar');
  latar.onclick = e => { if (e && e.target === latar) tutup(); };
  const m = el('div', 'modal modal-isi-berkas');
  m.id = 'modalIsiBerkas';
  m.setAttribute('role', 'dialog');
  m.setAttribute('aria-modal', 'true');
  m.setAttribute('aria-label', 'Isi berkas');
  m.tabIndex = -1;

  const kep = el('div', 'modal-h');
  kep.appendChild(el('div', 'modal-j', 'Isi berkas'));
  const x = el('button', 'modal-x', '×');
  x.type = 'button'; x.setAttribute('aria-label', 'Tutup'); x.onclick = tutup;
  kep.appendChild(x);
  m.appendChild(kep);

  const ada = DAFTAR_TABEL_HISTORIS.filter(([k]) => tanda[k] === 1).length;
  const ring = el('p', 'modal-p');
  ring.innerHTML = (BERKAS && BERKAS.nama ? '<b>' + esc(BERKAS.nama) + '</b>: ' : '') +
    '<b>' + ada + ' dari ' + DAFTAR_TABEL_HISTORIS.length + '</b> tabel berisi data. ' +
    '<span class="isi-ok" aria-hidden="true">✓</span> ada isinya, <span class="isi-x" aria-hidden="true">✗</span> kosong atau sheet tidak ada.';
  m.appendChild(ring);

  m.appendChild(gulirIsiBerkas(tanda));

  const bar = el('div', 'modal-bar');
  const bt = el('button', 'btn btn-ghost', 'Tutup');
  bt.type = 'button'; bt.onclick = tutup;
  bar.appendChild(bt);
  m.appendChild(bar);
  latar.appendChild(m);
  return latar;
}

/** Daftar 40 tabel (✓ ada isi / ✗ kosong) yang bisa digulir — dipakai "Lihat isi berkas" & jendela berkas ditolak. */
function gulirIsiBerkas(tanda) {
  const gulir = el('div', 'isi-berkas-gulir');
  const t = el('table', 'isi-berkas-tabel');
  t.innerHTML = '<thead><tr><th scope="col">Kode</th><th scope="col">Nama tabel</th><th scope="col">Isi</th></tr></thead><tbody>' +
    DAFTAR_TABEL_HISTORIS.map(([kode, nama, prov]) => {
      const ok = tanda[kode] === 1;
      return '<tr class="' + (ok ? 'is-ada' : 'is-kosong') + '"><td><code>' + esc(kode) + '</code></td>' +
        '<td>' + esc(nama) + (prov ? ' <span class="ug-sub">(tabel Kabupaten/Kota)</span>' : '') + '</td>' +
        '<td class="isi-tanda">' + (ok
          ? '<span class="isi-ok" aria-label="Ada isinya" title="Ada isinya">✓</span>'
          : '<span class="isi-x" aria-label="Kosong" title="Kosong atau sheet tidak ada">✗</span>') + '</td></tr>';
    }).join('') + '</tbody>';
  gulir.appendChild(t);
  return gulir;
}

/**
 * Jendela "Berkas ditolak: <alasan>" (17 Des, permintaan Gilang; dibuka tolakBerkas, 03-baca-validasi-berkas.js).
 * Isi: "Data di mesin tidak berubah.", nama asli berkas berlabel "Berkas:", alasan penolakan (mis. daftar periksa
 * data minimum ✓/✗), lalu — bila berkasnya terbaca — daftar 40 tabel seperti "Lihat isi berkas".
 * Satu-satunya isi yang digulir adalah jendela itu sendiri. Tertutup hanya lewat × (atau Esc); klik di luar tidak menutup.
 */
function jendelaBerkasDitolak() {
  const d = MODAL;
  const tutup = () => { MODAL = null; render(); };
  const latar = el('div', 'modal-latar');
  const m = el('div', 'modal modal-berkas-ditolak');
  m.id = 'modalBerkasDitolakJendela';
  m.setAttribute('role', 'alertdialog');
  m.setAttribute('aria-modal', 'true');
  m.setAttribute('aria-labelledby', 'judulBerkasDitolak');
  m.tabIndex = -1;

  const kep = el('div', 'modal-h');
  const ik = el('span', 'tolak-ic', '!');
  ik.setAttribute('aria-hidden', 'true');
  kep.appendChild(ik);
  const j = el('div', 'modal-j', 'Berkas ditolak: ' + (d.alasan || 'periksa isi berkas'));
  j.id = 'judulBerkasDitolak';
  kep.appendChild(j);
  const x = el('button', 'modal-x', '×');
  x.type = 'button'; x.id = 'modalBerkasDitolak';
  x.setAttribute('aria-label', 'Tutup'); x.title = 'Tutup';
  x.onclick = tutup;
  kep.appendChild(x);
  m.appendChild(kep);

  const isi = el('div', 'tolak-isi');
  const sub = el('p', 'modal-p tolak-sub');
  sub.innerHTML = 'Data di mesin tidak berubah.<br>Berkas: <code>' + esc(d.nama || '') + '</code>';
  isi.appendChild(sub);
  if (d.isi) {
    const alasan = el('div', 'tolak-alasan');
    alasan.innerHTML = d.isi;
    isi.appendChild(alasan);
  }
  if (d.tanda) {
    const ada = DAFTAR_TABEL_HISTORIS.filter(([k]) => d.tanda[k] === 1).length;
    const ring = el('p', 'modal-p tolak-ring');
    ring.innerHTML = '<b>Isi berkas: ' + ada + ' dari ' + DAFTAR_TABEL_HISTORIS.length + '</b> tabel berisi data. ' +
      '<span class="isi-ok" aria-hidden="true">✓</span> ada isinya, <span class="isi-x" aria-hidden="true">✗</span> kosong atau sheet tidak ada.';
    isi.appendChild(ring);
    isi.appendChild(gulirIsiBerkas(d.tanda));
  }
  m.appendChild(isi);
  latar.appendChild(m);
  return latar;
}
