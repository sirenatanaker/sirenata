/* ═══ js/langkah-1-unduh-template/01-kartu-unduh-template.js — Kartu Unduh template: pilihan wilayah & tahun, konfirmasi unduh
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/10-unduh-data-template.js ═══ */
'use strict';

/* ── Langkah 1 — Unduh Data (v195, masukan mentor 15 Des) ────────────
 * Urutan di halaman: ① unduh template dengan pilihan wilayah (kode BPS 4 digit tampil), tahun historis & proyeksi,
 * dan tahun dasar → konfirmasi → ② kotak unggah. Panduan mendapatkan data (BPS & Pusdatik) = tombol kecil
 * "Lihat panduan ambil data" di kartu Cara penggunaan (kolom kanan; 15 Des, kartu besar di tengah dibatalkan).
 * Tahun historis & proyeksi ditulis di sheet Setting dan menjadi judul kolom tabel (unduh-template.js);
 * tahun dasar juga ditulis di Setting (16 Des, masukan mentor: baris di bawah Tahun Akhir proyeksi, total 6 isian)
 * dan dibaca mesin saat berkas diunggah; ingatan browser (tahunDasarTemplate) tinggal cadangan. PR: di SIRENATA, wilayah & tahun akan terisi dari profil daerah. */
// 16 Des: kunci baru (-v2) supaya pilihan lama di browser diabaikan sekali dan bawaan tahun Mas Heril tampil.
const KUNCI_PILIHAN_TEMPLATE = 'rtk-pilihan-template-v2';

const KUNCI_TAHUN_DASAR = 'rtk-tahun-dasar-template';

/** Pilihan kartu ① (diingat browser): { wil, hA, hZ, pA, pZ, t0 }.
 *  Bawaan tampilan awal (16 Des, masukan tenaga ahli makro Mas Heril): historis 2021–2026, proyeksi 2027–2031. */
let TPL = null;

/** Wilayah terkunci dari scopeArea SIRENATA (proyek/profil user). Null bila user Pusat atau di luar SIRENATA. */
function wilayahTerkunciSirenata() {
  const sr = window.SIRENATA_RTK && window.SIRENATA_RTK.scopeRegion;
  if (!sr || !sr.locked || typeof cariWilayah !== 'function') return null;
  const daftar = window.RTK_DAFTAR_WILAYAH || [];
  if (sr.regency_name || sr.regency_code) {
    return (sr.regency_name && cariWilayah(sr.regency_name))
      || (sr.regency_code && daftar.find(x => x.kodeKabKota === sr.regency_code))
      || null;
  }
  if (sr.province_name || sr.province_code) {
    return (sr.province_name && (cariWilayah('Provinsi ' + sr.province_name) || cariWilayah(sr.province_name)))
      || (sr.province_code && daftar.find(x => x.jenis === 'provinsi' && x.kodeProvinsi === sr.province_code))
      || null;
  }
  return null;
}

function pilihanTemplate() {
  const terkunci = wilayahTerkunciSirenata();
  if (TPL) {
    if (terkunci && TPL.wil !== terkunci.nama) TPL.wil = terkunci.nama;
    return TPL;
  }
  let s = null;
  try { s = JSON.parse(localStorage.getItem(KUNCI_PILIHAN_TEMPLATE) || 'null'); } catch (e) { s = null; }
  // 16 Des (Gilang): tiap halaman dibuka / hard refresh, tahun selalu kembali ke bawaan (2021–2026, 2027–2031);
  // hanya wilayah yang diingat browser (atau dikunci otomatis dari scopeArea SIRENATA).
  TPL = {
    wil: terkunci ? terkunci.nama : (s ? String(s.wil || '') : ''),
    hA: 2021, hZ: 2026, pA: 2027, pZ: 2031, t0: 2021
  };
  return TPL;
}

function simpanPilihanTemplate() {
  try { localStorage.setItem(KUNCI_PILIHAN_TEMPLATE, JSON.stringify(TPL)); } catch (e) { /* penyimpanan browser tidak tersedia */ }
}

/** Pesan salah pilihan tahun (kosong = sah). Aturannya sama dengan sheet Setting & Konfigurasi Awal. */
function salahTahunTemplate(t) {
  if (!(t.hA < t.hZ)) return 'Tahun awal historis harus lebih kecil dari tahun akhir historis.';
  if (!(t.pA > t.hZ)) return 'Proyeksi harus dimulai sesudah tahun akhir historis (' + t.hZ + ').';
  if (!(t.pA <= t.pZ)) return 'Tahun awal proyeksi tidak boleh melewati tahun akhir proyeksi.';
  if (!(t.t0 >= t.hA && t.t0 <= t.hZ)) return LABEL_TAHUN_DASAR + ' harus berada di rentang historis (' + t.hA + '–' + t.hZ + ').';
  return '';
}

const wilayahTemplate = () => {
  const t = pilihanTemplate();
  return t.wil && typeof cariWilayah === 'function' ? cariWilayah(t.wil) : null;
};

/** Kode wilayah BPS: kab/kota 4 digit, provinsi 2 digit. */
const kodeWilayahBps = w => (jenisWilayah(w) === 'kabkota' && w.kodeKabKota ? w.kodeKabKota : w.kodeProvinsi) || '';

/** Panduan terakhir (tombol "Unduh template Excel") & pintasan lain: buka Langkah 1 dan tuju kartu ①. */
function bukaPilihTemplate() {
  MODAL = null;
  if (halaman !== 'unggah' || langkahAktif() !== 1) { keHalaman('unggah', true); }
  fokusBerikut = 'pilihProvinsi';
  render();
  sorotBagian('kartuTemplate');
}

/** Kartu ①: unduh template — wilayah (+ kode BPS), rentang historis & proyeksi, tahun dasar, tombol Unduh. */
function kartuTemplateL1() {
  const t = pilihanTemplate();
  const wilTerkunci = wilayahTerkunciSirenata();
  const k = el('div', 'ug-form ug-l1-tpl');
  k.id = 'kartuTemplate';
  const kep = el('div', 'ug-form-h');
  const kj = el('div');
  kj.appendChild(el('p', 'ug-label ug-l1-label', 'Unduh template Excel'));
  kj.appendChild(el('span', 'ug-sub', wilTerkunci
    ? 'Pilih rentang tahun. Wilayah dan tahun historis/proyeksi langsung tertulis di template dan judul kolom tabel.'
    : 'Pilih wilayah dan tahun. Wilayah & tahun historis/proyeksi langsung tertulis di template dan judul kolom tabel.'));
  kep.appendChild(kj);
  k.appendChild(kep);

  const body = el('div', 'ug-form-b');
  const medan = (idLabel, label, isi, hint, kelas) => {
    const f = el('div', 'ug-field' + (kelas ? ' ' + kelas : ''));
    const l = el('span', 'ug-field-l', label); l.id = idLabel;
    f.appendChild(l); f.appendChild(isi);
    const h = el('span', 'ug-field-h');
    if (hint) h.innerHTML = hint;
    f.appendChild(h);
    body.appendChild(f);
    return h;
  };
  // Wilayah: jika terkunci dari scopeArea SIRENATA, tampilkan sebagai field statis (bukan dropdown);
  // jika bebas pilih (Pusat/standalone), gunakan dropdown provinsi & kabupaten/kota.
  const wadah = el('div', 'ug-wilayah');
  if (wilTerkunci) {
    const labelTerkunci = jenisWilayah(wilTerkunci) === 'kabkota'
      ? wilTerkunci.nama + ', ' + wilTerkunci.provinsi
      : wilTerkunci.provinsi;
    const kotak = el('div', 'ug-input', labelTerkunci);
    kotak.id = 'wilayahTerkunci';
    kotak.setAttribute('aria-readonly', 'true');
    kotak.style.cssText = 'display:flex;align-items:center;background:var(--surface-2);color:var(--ink);font-weight:600;cursor:default;user-select:text;';
    wadah.appendChild(kotak);
  } else {
    const pw = pilihWilayahDua('pilihProvinsi', 'pilihKabKota', t.wil, nama => {
      t.wil = nama; simpanPilihanTemplate();
      fokusBerikut = 'pilihKabKota';
      render();
    });
    pw.prov.setAttribute('aria-label', 'Provinsi');
    wadah.appendChild(pw.prov);
    if (pw.kab) {
      pw.kab.setAttribute('aria-label', 'Kabupaten/kota');
      wadah.appendChild(pw.kab);
    }
  }
  const w = wilayahTemplate();
  const hWil = medan('lTplWilayah', 'Wilayah', wadah, null, 'ug-field-penuh');
  if (wilTerkunci) {
    hWil.textContent = 'Mengikuti wilayah proyek/akun Anda.';
  } else if (w) {
    const kab = jenisWilayah(w) === 'kabkota';
    hWil.className = 'ug-field-h tpl-kode';
    hWil.innerHTML = kab && w.kodeKabKota
      ? 'Kode BPS: <b>' + esc(w.kodeKabKota) + '</b> (Provinsi ' + esc(w.kodeProvinsi) + ').'
      : 'Kode BPS: <b>' + esc(w.kodeProvinsi) + '</b> (Provinsi).';
  } else {
    hWil.textContent = 'Pilih provinsi, lalu kabupaten/kota Anda.';
  }

  // Tahun dipilih dari dropdown supaya tidak salah ketik.
  const deret = (a, z) => { const o = []; for (let y = a; y <= z; y++) o.push(y); return o; };
  const kini = new Date().getFullYear();
  const opsiHist = deret(2000, Math.max(kini, t.hZ));
  // 16 Des (Mas Heril): pilihan tahun akhir historis sampai 2030.
  const opsiHistAkhir = deret(2000, Math.max(2030, kini, t.hZ));
  const opsiProj = deret(Math.min(t.pA, t.hZ + 1), Math.max(t.pZ, t.hZ + 30));
  const pilihTahun = (id, label, kunci, opsi, kelas) => {
    const s = el('select', kelas || 'ug-range-in ug-range-pilih');
    s.id = id; s.setAttribute('aria-label', label);
    const daftar = opsi.indexOf(t[kunci]) >= 0 ? opsi : opsi.concat([t[kunci]]).sort((a, b) => a - b);
    daftar.forEach(y => { const o = el('option', null, String(y)); o.value = y; if (y === t[kunci]) o.selected = true; s.appendChild(o); });
    s.value = t[kunci];
    s.onchange = () => {
      const v = parseInt(s.value, 10);
      if (!isFinite(v)) return;
      t[kunci] = v;
      // 15 Des (usul 1, disetujui): tahun akhir historis diganti → tahun awal proyeksi otomatis tahun berikutnya;
      // tahun akhir proyeksi ikut naik hanya bila jadi lebih kecil. Sesudahnya semua tetap bisa diubah manual.
      if (kunci === 'hZ') { t.pA = v + 1; if (t.pZ < t.pA) t.pZ = t.pA; }
      // Tahun dasar ikut tahun akhir historis bila keluar dari rentang historis yang baru.
      if (kunci !== 't0' && (t.t0 < t.hA || t.t0 > t.hZ)) t.t0 = t.hZ;
      simpanPilihanTemplate(); fokusBerikut = id; render();
    };
    return s;
  };
  const rentang = (id, labelId, a, b) => {
    const d = el('div', 'ug-range'); d.id = id;
    d.setAttribute('role', 'group'); d.setAttribute('aria-labelledby', labelId);
    d.appendChild(a); d.appendChild(el('span', 'ug-range-sd', 's.d.')); d.appendChild(b);
    return d;
  };
  // 17 Des (Gilang): keterangan kecil di bawah ketiga isian tahun disembunyikan agar tidak membingungkan
  // (dijadikan komentar, tidak dihapus). Untuk menampilkan lagi: ganti '' dengan kalimat yang dikomentari di sebelahnya.
  medan('lTplHist', 'Rentang data historis', rentang('tplHist', 'lTplHist',
    pilihTahun('tplHA', 'Tahun awal historis', 'hA', opsiHist), pilihTahun('tplHZ', 'Tahun akhir historis', 'hZ', opsiHistAkhir)),
    '' /* 'Sebaiknya minimal 4 tahun.' */);
  medan('lTplProj', 'Rentang proyeksi', rentang('tplProj', 'lTplProj',
    pilihTahun('tplPA', 'Tahun awal proyeksi', 'pA', opsiProj), pilihTahun('tplPZ', 'Tahun akhir proyeksi', 'pZ', opsiProj)),
    '' /* 'Dimulai sesudah tahun akhir historis.' */);
  // 15 Des (uji pengguna): pilihan tampil sampai tahun akhir proyeksi — tampilan saja, aturan tahun dasar tidak diubah.
  medan('lTplDasar', LABEL_TAHUN_DASAR, pilihTahun('tplDasar', LABEL_TAHUN_DASAR, 't0', deret(t.hA, Math.max(t.hA, t.hZ, t.pZ)), 'ug-input'),
    // 17 Des (Gilang): sebelumnya dipersingkat dari "Biasanya tahun historis terakhir. Dipakai sebagai isian awal di Langkah 2 — Unggah Data."
    '' /* 'Biasanya tahun historis terakhir.' */);
  k.appendChild(body);

  const salah = salahTahunTemplate(t);
  const bawah = el('div', 'ug-l1-tpl-b');
  if (salah) { const e = el('p', 'ug-field-err', salah); e.setAttribute('role', 'alert'); bawah.appendChild(e); }
  // 15 Des (uji pengguna): keterangan "Perlu diisi" di kartu ini dihapus. Tabel yang perlu diisi tetap ditandai
  // [WAJIB…] di judul sheet template, sheet Daftar Isi, dan langkah 9 panduan; berkas kurang tetap ditolak saat unggah.
  const ok = el('button', 'ug-btn ug-btn-primer' + (w && !salah ? '' : ' is-off'));
  ok.type = 'button'; ok.id = 'btnUnduhTemplate';
  ok.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" ' +
    'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg><span>Unduh template</span>';
  if (!w || salah) ok.setAttribute('aria-disabled', 'true');
  ok.title = !w ? 'Pilih wilayah dulu' : salah || 'Unduh template Excel untuk wilayah dan tahun ini';
  ok.onclick = konfirmasiUnduhTemplate;
  bawah.appendChild(ok);
  k.appendChild(bawah);
  return k;
}

/** Tombol "Unduh template": ringkasan pilihan → konfirmasi Ya / Kembali → unduh (unduh-template.js). */
function konfirmasiUnduhTemplate() {
  const t = pilihanTemplate(), w = wilayahTemplate();
  if (!w) { notify('warn', 'Pilih wilayah dulu', 'Pilih <b>provinsi</b>, lalu <b>kabupaten/kota</b> Anda di kartu Unduh template Excel.', 0, { kunci: 'tpl' }); sorotBagian('kartuTemplate'); return; }
  const salah = salahTahunTemplate(t);
  if (salah) { notify('warn', 'Periksa pilihan tahun', esc(salah), 0, { kunci: 'tpl' }); sorotBagian('kartuTemplate'); return; }
  const kab = jenisWilayah(w) === 'kabkota';
  // 17 Des (Gilang): isi jendela diringkas — kode BPS dan paragraf keterangan sheet Setting dihapus; tinggal 4 baris pilihan.
  konfirmasi('Unduh template dengan pilihan ini?',
    '<ul class="flist">' +
    '<li>Wilayah: <b>' + esc(w.nama) + '</b>' + (kab ? ', Provinsi ' + esc(w.provinsi) : '') + '</li>' +
    '<li>Historis: <b>' + t.hA + '–' + t.hZ + '</b></li>' +
    '<li>Proyeksi: <b>' + t.pA + '–' + t.pZ + '</b></li>' +
    '<li>' + LABEL_TAHUN_DASAR + ': <b>' + t.t0 + '</b></li></ul>',
    () => {
      try {
        localStorage.setItem(KUNCI_TAHUN_DASAR, JSON.stringify({
          nama: kab ? w.nama : 'Provinsi ' + w.provinsi, hA: t.hA, hZ: t.hZ, pA: t.pA, pZ: t.pZ, t0: t.t0 }));
      } catch (e) { /* penyimpanan browser tidak tersedia */ }
      unduhTemplateKosong(w.provinsi, kab ? w.nama : null, { hA: t.hA, hZ: t.hZ, pA: t.pA, pZ: t.pZ, t0: t.t0 });   // unduh-template.js
    }, { jenis: 'ok', ya: 'Ya, unduh' });
}
