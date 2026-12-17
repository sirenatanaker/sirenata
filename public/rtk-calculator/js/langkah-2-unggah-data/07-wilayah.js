/* ═══ js/langkah-2-unggah-data/07-wilayah.js — Nama & jenis wilayah, pilih wilayah dua tahap
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/15-lembar-kerja-penempatan-autoadj-audit.js ═══ */
'use strict';

/**
 * Daerah yang dihitung adalah kabupaten/kota (bukan provinsi). Wilayah dari daftar resmi dibedakan lewat
 * KODE BPS (v192): 4 digit = kabupaten/kota, 2 digit = provinsi. Nama yang tidak ada di daftar ditebak dari
 * awalannya ("Kabupaten …", "Kab. …", "Kota …"). Nama kosong → false.
 */
function daerahKabKota() {
  if (P.wilayah && P.wilayah.nama === P.daerah) return jenisWilayah(P.wilayah) === 'kabkota';
  return /^\s*(kabupaten|kab\.?|kota)\s/i.test(String(P.daerah || ''));
}

/**
 * Pasang nama wilayah ke mesin: P.daerah (teks tampilan) dan P.wilayah — penanda wilayah dari daftar resmi
 * (wilayah-indonesia.js): { nama, jenis: 'provinsi' | 'kabkota', provinsi, kodeProvinsi, kodeKabKota }.
 * Kode = kode wilayah BPS (null selama peta kode BPS belum diisi). Nama yang tidak dikenal tetap dipakai
 * sebagai teks; P.wilayah = null.
 */
function pasangDaerah(nama) {
  P.daerah = nama ? String(nama).trim() : '';
  const w = typeof cariWilayah === 'function' ? cariWilayah(P.daerah) : null;
  P.wilayah = w ? Object.assign({}, w) : null;
  // "Aceh" saja dibaca sebagai provinsi; nama tampilannya dibakukan menjadi "Provinsi Aceh".
  if (w) P.daerah = w.nama;
}

/**
 * Jenis wilayah ('provinsi' | 'kabkota') dari KODE BPS-nya (jenisDariKode di wilayah-indonesia.js, v192):
 * 2 digit = provinsi, 4 digit = kabupaten/kota. Tanpa kode yang sah, memakai jenis bawaan daftar.
 */
function jenisWilayah(w) {
  if (!w) return null;
  const j = typeof jenisDariKode === 'function' ? jenisDariKode(w.kode || w.kodeKabKota || w.kodeProvinsi) : null;
  return j || w.jenis || null;
}

/**
 * Pilih wilayah dua tahap (arahan pengguna, 14 Des; tetap dua kotak atas arahan pengguna 15 Des): dropdown provinsi, lalu dropdown kabupaten/kota yang
 * pilihan pertamanya "Semua kabupaten/kota" (= wilayah provinsi). Dipakai di jendela Unduh template (Langkah 1)
 * dan Langkah 2. Di dalam mesin wilayah tetap satu nama dari wilayah-indonesia.js: "Provinsi X" atau nama
 * kabupaten/kota (cariWilayah membedakan jenisnya).
 * @param {string} idProv, idKab  id kedua dropdown
 * @param {string} nilai  nama wilayah sekarang (boleh kosong / nama lama yang tidak dikenal)
 * @param {function(string)} pilih  dipanggil dengan nama wilayah baru ('' = belum memilih provinsi)
 * @returns {{prov: HTMLSelectElement, kab: HTMLSelectElement, asing: string|null}} asing = nama dari berkas
 *   yang tidak ada di daftar wilayah (ditampilkan apa adanya sampai pengguna memilih).
 */
function pilihWilayahDua(idProv, idKab, nilai, pilih) {
  const daftar = window.RTK_DAFTAR_WILAYAH || [];
  const w = nilai && typeof cariWilayah === 'function' ? cariWilayah(nilai) : null;
  const provNow = w ? w.provinsi : '';
  const prov = el('select', 'ug-input');
  prov.id = idProv;
  const o0 = el('option', null, '— Pilih provinsi —');
  o0.value = '';
  prov.appendChild(o0);
  daftar.filter(x => jenisWilayah(x) === 'provinsi').forEach(x => {
    const o = el('option', null, x.provinsi);
    o.value = x.provinsi;
    prov.appendChild(o);
  });
  prov.value = provNow;
  prov.onchange = () => pilih(prov.value ? 'Provinsi ' + prov.value : '');
  // Arahan pengguna 15 Des (v193): sebelum provinsi dipilih hanya dropdown provinsi yang tampil;
  // dropdown kabupaten/kota baru muncul sesudah provinsi dipilih (kab = null).
  if (!provNow) return { prov, kab: null, asing: nilai && !w ? String(nilai) : null };
  const kab = el('select', 'ug-input');
  kab.id = idKab;
  const k0 = el('option', null, 'Semua kabupaten/kota (template provinsi)');
  k0.value = '';
  kab.appendChild(k0);
  daftar.filter(x => jenisWilayah(x) === 'kabkota' && x.provinsi === provNow && provNow).forEach(x => {
    const o = el('option', null, x.nama);
    o.value = x.nama;
    kab.appendChild(o);
  });
  kab.value = w && jenisWilayah(w) === 'kabkota' ? w.nama : '';
  kab.onchange = () => pilih(kab.value || (prov.value ? 'Provinsi ' + prov.value : ''));
  return { prov, kab, asing: nilai && !w ? String(nilai) : null };
}
