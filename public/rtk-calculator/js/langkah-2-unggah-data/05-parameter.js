/* ═══ js/langkah-2-unggah-data/05-parameter.js — Parameter (tahun) dari berkas
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/01-umum-dasar.js ═══ */
'use strict';

/** Setelan cadangan — dipakai hanya bila tahun tidak terbaca dari berkas. */
const SETELAN = {
  hA: 2018, hZ: 2024, pA: 2025, pZ: 2030, thDasar: 2024,
  nTahunProyeksi: 6
};

/**
 * Parameter awal dari isi berkas. Rentang historis diambil dari irisan tahun tabel
 * wajib (PUK & TPAK), bukan semua tabel: PDRB kerap mulai setahun lebih awal, dan
 * R05 akan menghasilkan laju 0 bila tahun awalnya tidak ada di PUK/TPAK.
 *
 * Bila berkas punya sheet Setting, tahunnya DIDAHULUKAN (lihat
 * terapkanSetting). Tebakan dari isi tabel di atas hanya cadangan, dan setiap kali Setting tidak
 * bisa dipakai pengguna diberi tahu (catatanSetting). Tahun dasar = tahun akhir historis.
 */
function deteksiParameter(raw, excel, setting) {
  return terapkanSetting(tebakParameter(raw, excel), setting);
}

/**
 * Pakai tahun sheet Setting bila sah:
 * - historis: kedua ujungnya harus ada di tabel PUK & TPAK (R05 butuh kedua titik) dan awal < akhir;
 * - proyeksi: awal ≤ akhir dan dimulai SESUDAH tahun dasar (= akhir historis).
 * Ujung yang tidak sah memakai tebakan dari isi tabel + catatan peringatan.
 */
function terapkanSetting(par, setting) {
  const catatan = [];
  if (!setting) return Object.assign(par, { catatanSetting: catatan, dariSetting: false });
  const ada = y => par.pilihanTahun.indexOf(y) >= 0;
  let { hA, hZ, pA, pZ } = par;
  let pakai = false;
  if (setting.hA != null || setting.hZ != null) {
    const a = setting.hA != null ? setting.hA : hA, z = setting.hZ != null ? setting.hZ : hZ;
    const tidakAda = [a, z].filter(y => !ada(y));
    if (a < z && !tidakAda.length) { hA = a; hZ = z; pakai = true; }
    else {
      catatan.push('Tahun template menyebut historis <b>' + a + '–' + z + '</b>, tetapi ' +
        (a >= z ? 'tahun awalnya tidak lebih kecil dari tahun akhir' :
          'tabel PUK/TPAK tidak berisi angka tahun ' + tidakAda.join(' dan ')) +
        ' — dipakai <b>' + hA + '–' + hZ + '</b> dari isi tabel. Ubah di Langkah 2 — Unggah Data, atau unduh ulang template dengan tahun yang benar.');
    }
  }
  if (setting.pA != null || setting.pZ != null) {
    const a = setting.pA != null ? setting.pA : pA, z = setting.pZ != null ? setting.pZ : pZ;
    if (a <= z && a > hZ) { pA = a; pZ = z; pakai = true; par.proyeksiDigeser = null; }
    else {
      catatan.push('Tahun template menyebut proyeksi <b>' + a + '–' + z + '</b>, tetapi ' +
        (a > z ? 'tahun awalnya melewati tahun akhir' : 'proyeksi harus dimulai sesudah tahun dasar ' + hZ) +
        ' — dipakai <b>' + pA + '–' + pZ + '</b>. Ubah di Langkah 2 — Unggah Data, atau unduh ulang template dengan tahun yang benar.');
    }
  }
  // Proyeksi tebakan yang kini berimpit dengan historis Setting digeser ke sesudah tahun dasar.
  if (pA <= hZ) { const n = Math.max(1, pZ - pA + 1); pA = hZ + 1; pZ = pA + n - 1; }
  // Tahun dasar (16 Des): dari baris Setting bila sah (di rentang historis & sebelum proyeksi);
  // bila tidak ada → pilihan template terakhir yang diingat browser → tahun akhir historis.
  const sahDasar = y => Number.isInteger(y) && y >= hA && y <= hZ && y < pA;
  let dasar = null;
  if (setting.t0 != null && sahDasar(setting.t0)) { dasar = setting.t0; pakai = true; }
  if (dasar == null) dasar = tahunDasarTemplate(setting, hA, hZ, pA, pZ);
  if (setting.t0 != null && !sahDasar(setting.t0)) {
    catatan.push('Tahun template menyebut ' + LABEL_TAHUN_DASAR.toLowerCase() + ' <b>' + setting.t0 + '</b>, tetapi ' +
      'tahun dasar harus berada di rentang historis (' + hA + '–' + hZ + ') — dipakai <b>' + (dasar || hZ) + '</b>. ' +
      'Ubah di Langkah 2 — Unggah Data, atau unduh ulang template dengan tahun yang benar.');
  }
  return Object.assign(par, { hA, hZ, pA, pZ, thDasar: dasar || hZ, catatanSetting: catatan, dariSetting: pakai });
}

/**
 * Tahun dasar yang dipilih saat mengunduh template di Langkah 1 (v195), diingat browser. Sejak 16 Des sheet Setting
 * memuat baris tahun dasar sendiri (dibaca lebih dulu di terapkanSetting); fungsi ini cadangan untuk berkas tanpa
 * baris itu: dipakai bila berkas cocok dengan template terakhir (nama wilayah + keempat tahun sama).
 * Selain itu null → tahun dasar = tahun akhir historis.
 * Nanti di SIRENATA, tahun mengikuti profil daerah.
 */
function tahunDasarTemplate(setting, hA, hZ, pA, pZ) {
  if (!setting || !setting.nama) return null;
  let s = null;
  try { s = JSON.parse(localStorage.getItem(KUNCI_TAHUN_DASAR) || 'null'); } catch (e) { return null; }
  if (!s || String(s.nama).toLowerCase() !== String(setting.nama).toLowerCase()) return null;
  if (s.hA !== hA || s.hZ !== hZ || s.pA !== pA || s.pZ !== pZ) return null;
  return Number.isInteger(s.t0) && s.t0 >= hA && s.t0 <= hZ && s.t0 < pA ? s.t0 : null;
}

/** Tebakan parameter dari isi tabel saja (cara lama, kini cadangan bila sheet Setting tidak ada / tidak sah). */
function tebakParameter(raw, excel) {
  /** Tahun yang benar-benar berisi angka (kolom tahun kosong di template tidak dihitung). */
  const tahunBerisi = k => {
    const t = raw[k];
    if (!t || !t.years) return [];
    return t.years.filter((_, i) =>
      t.rows.some(r => !RTK.isSkip(r.label) && typeof r.vals[i] === 'number'));
  };

  let pilihan = null;
  TABEL_WAJIB.forEach(([k]) => {
    const th = tahunBerisi(k);
    pilihan = pilihan === null ? th.slice() : pilihan.filter(y => th.indexOf(y) >= 0);
  });
  if (!pilihan || !pilihan.length) {
    const semua = new Set();
    Object.keys(raw).forEach(k => (raw[k].years || []).forEach(y => semua.add(y)));
    pilihan = Array.from(semua);
  }
  pilihan = pilihan.slice().sort((a, b) => a - b);

  const hA = pilihan.length ? pilihan[0] : SETELAN.hA;
  const hZ = pilihan.length ? pilihan[pilihan.length - 1] : SETELAN.hZ;
  const thDasar = hZ;

  // Rentang proyeksi: ikuti sheet hasil bila ada; bila tidak, lanjut dari tahun historis terakhir.
  // Sheet hasil yang berisi angka didahulukan: sheet kosong bawaan template (mis. Data Dukung
  // 4.E.2–4.H.1 berjudul 2025–2029) tidak boleh memperpanjang rentang berkas berproyeksi lain
  // (mis. 2021–2026). Bila semua sheet hasil kosong (template baru), judul tahunnya tetap dipakai.
  const tahunProyeksi = hanyaBerisi => {
    const tp = new Set();
    Object.keys(excel || {}).forEach(k => {
      if (!/^[345]\./.test(k)) return;
      const t = excel[k];
      if (hanyaBerisi && !(t.rows || []).some(r => (r.vals || []).some(v => typeof v === 'number'))) return;
      (t.years || []).forEach(y => tp.add(y));
    });
    return Array.from(tp).sort((a, b) => a - b);
  };
  const tpBerisi = tahunProyeksi(true);
  const tpy = tpBerisi.length ? tpBerisi : tahunProyeksi(false);
  let pA = tpy.length ? tpy[0] : hZ + 1;
  let pZ = tpy.length ? tpy[tpy.length - 1] : hZ + SETELAN.nTahunProyeksi;

  // Proyeksi harus dimulai sesudah tahun dasar (bila tidak, R01 menghitung mundur):
  // rentangnya digeser dengan panjang yang sama, dan pergeserannya dilaporkan.
  let proyeksiDigeser = null;
  if (pA <= hZ) {
    proyeksiDigeser = { pA, pZ };
    const panjang = Math.max(1, pZ - pA + 1);
    pA = hZ + 1;
    pZ = pA + panjang - 1;
  }

  return { hA, hZ, pA, pZ, thDasar, pilihanTahun: pilihan, proyeksiDigeser };
}

/* ── Keadaan awal: kosong ─────────────────────────────────────────── */
/** Parameter bawaan saat mesin belum memegang data (diganti isi berkas saat diterapkan). */
function parameterAwal() {
  return {
    daerah: '',
    thDasar: SETELAN.thDasar, hA: SETELAN.hA, hZ: SETELAN.hZ,
    pA: SETELAN.pA, pZ: SETELAN.pZ,
    satuan: 'orang', desOrang: 0, desPersen: 2,
    laju: {}, elas: {}, gpdrb: {}
  };
}
