/* ═══ js/kerangka-aplikasi/04-simpan-otomatis.js — Simpan otomatis ke perangkat & pemulihan pekerjaan
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/01-umum-dasar.js ═══ */
'use strict';

/* ═══════════════════════════════════════════════════════════════════
   app.js — Antarmuka RTK Makro
   ═══════════════════════════════════════════════════════════════════ */

/* ── Simpan otomatis (autosave) & antrean kirim ke server ─────────────
 * Setiap perubahan isian disimpan otomatis di perangkat
 * (localStorage), lalu perubahannya dikirim ke server. Satu pekerjaan terakhir disimpan:
 * parameter, isian laju/elastisitas/laju PDRB/rentang tren, catatan, setelan Crosstab, dan posisi
 * halaman. Berkas Excel yang diunggah disimpan utuh di IndexedDB supaya bisa dipulihkan tanpa
 * unggah ulang (data contoh cukup ditandai). Saat halaman dibuka lagi, pengguna ditanya dulu.
 * Rumus tidak tersentuh: pemulihan = baca berkas → Hitung → pasang isian → hitungUlang().
 * Kirim ke server: antrean perubahan dikirim tiap 30 detik bila SINKRON.url terisi & online.
 */
const KUNCI_SIMPAN = 'rtk-makro-simpan-v1';

const SIMPAN_IDB = { db: 'rtk-makro', toko: 'berkas', kunci: 'terakhir' };

const SINKRON = {
  url: (window.RTK_SINKRON && window.RTK_SINKRON.url) || null,   // diisi bila API server sudah ada
  token: (window.RTK_SINKRON && window.RTK_SINKRON.token) || null,
  tiap: 30000, sedangKirim: false, terakhirKirim: null, galat: null
};

let simpanTimer = 0;

/** Status simpan untuk navbar: { waktu, revisi, antrean } dari penyimpanan terakhir. */
let STATUS_SIMPAN = null;

/** true selama pekerjaan sedang dipulihkan (jangan disimpan/ditimpa di tengah jalan). */
let MEMULIHKAN = false;

/** Pemulihan yang menunggu berkas diunggah ulang (bila berkas tidak tersimpan di IndexedDB). */
let PULIH_TERTUNDA = null;

function bacaSimpanan() {
  try {
    const t = window.localStorage && window.localStorage.getItem(KUNCI_SIMPAN);
    const s = t ? JSON.parse(t) : null;
    return s && s.potret && s.potret.berkas ? s : null;
  } catch (e) { return null; }
}

function tulisSimpanan(s) {
  try { if (!window.localStorage) return false; window.localStorage.setItem(KUNCI_SIMPAN, JSON.stringify(s)); return true; }
  catch (e) { return false; }   // penuh / diblokir: pekerjaan tetap jalan, hanya tidak tersimpan
}

function hapusSimpanan() {
  try { if (window.localStorage && window.localStorage.removeItem) window.localStorage.removeItem(KUNCI_SIMPAN); } catch (e) { /* abaikan */ }
  STATUS_SIMPAN = null;
  idbBerkas('hapus');
}

/** IndexedDB untuk berkas Excel asli. aksi: 'simpan' (rekaman) | 'ambil' | 'hapus'. Tanpa IndexedDB: diam. */
function idbBerkas(aksi, rekaman, selesai) {
  const akhir = v => { if (typeof selesai === 'function') selesai(v); };
  if (typeof indexedDB === 'undefined' || !indexedDB) { akhir(null); return; }
  let rq;
  try { rq = indexedDB.open(SIMPAN_IDB.db, 1); } catch (e) { akhir(null); return; }
  rq.onupgradeneeded = () => { rq.result.createObjectStore(SIMPAN_IDB.toko); };
  rq.onerror = () => akhir(null);
  rq.onsuccess = () => {
    try {
      const db = rq.result;
      const tx = db.transaction(SIMPAN_IDB.toko, aksi === 'ambil' ? 'readonly' : 'readwrite');
      const toko = tx.objectStore(SIMPAN_IDB.toko);
      const op = aksi === 'simpan' ? toko.put(rekaman, SIMPAN_IDB.kunci)
        : aksi === 'hapus' ? toko.delete(SIMPAN_IDB.kunci) : toko.get(SIMPAN_IDB.kunci);
      op.onsuccess = () => akhir(aksi === 'ambil' ? op.result || null : true);
      op.onerror = () => akhir(null);
      tx.oncomplete = () => db.close();
    } catch (e) { akhir(null); }
  };
}

/** Potret pekerjaan saat ini (null bila belum ada berkas). */
function potretKerja() {
  if (!BERKAS) return null;
  const dihitung = !!(SIAP && BERKAS.diterapkan);
  return {
    berkas: { nama: BERKAS.nama, sumber: BERKAS.sumber, ukuran: BERKAS.ukuran || 0, daerah: BERKAS.daerah || '' },
    param: BERKAS.param ? Object.assign({}, BERKAS.param) : null,
    target: BERKAS.target || null,
    dihitung,
    isian: dihitung ? {
      laju: P.laju || {}, elas: P.elas || {}, gpdrb: P.gpdrb || {},
      trenUmum: P.trenUmum || null, trenSektor: P.trenSektor || {}
    } : null,
    catatan: CATATAN || {},
    kunci: KUNCI || {}, usulan: USULAN || {},
    xtab: XTAB,
    posisi: { halaman, indAktif, karAktif }
  };
}

/** Daftar perubahan antara dua potret — dikirim ke server sebagai riwayat. */
function bedaPotret(lama, baru, waktu) {
  const out = [];
  const sama = (a, b) => JSON.stringify(a === undefined ? null : a) === JSON.stringify(b === undefined ? null : b);
  if (!lama || !lama.berkas || lama.berkas.nama !== baru.berkas.nama || lama.berkas.ukuran !== baru.berkas.ukuran) {
    out.push({ waktu, bagian: 'berkas', nilai: baru.berkas });
  }
  if (!sama(lama && lama.param, baru.param)) out.push({ waktu, bagian: 'param', nilai: baru.param });
  // Hitung pertama: laju bawaan berkas bukan perubahan pengguna — cukup satu entri (isinya ada di potret).
  if (baru.isian && !(lama && lama.isian)) {
    out.push({ waktu, bagian: 'hitung', nilai: null });
    if (!sama(lama && lama.catatan, baru.catatan)) out.push({ waktu, bagian: 'catatan', nilai: baru.catatan });
    return out;
  }
  const li = (lama && lama.isian) || {}, bi = baru.isian || {};
  const bandingDeret = (bagian, a, b, kode) => {
    Object.keys(Object.assign({}, a || {}, b || {})).forEach(lab => {
      if (!sama((a || {})[lab], (b || {})[lab])) {
        const e = { waktu, bagian, label: lab, nilai: (b || {})[lab] === undefined ? null : b[lab] };
        if (kode) e.kode = kode;
        out.push(e);
      }
    });
  };
  Object.keys(Object.assign({}, li.laju || {}, bi.laju || {})).forEach(kode =>
    bandingDeret('laju', (li.laju || {})[kode], (bi.laju || {})[kode], kode));
  bandingDeret('elastisitas', li.elas, bi.elas);
  bandingDeret('lajuPdrb', li.gpdrb, bi.gpdrb);
  if (!sama(li.trenUmum, bi.trenUmum) || !sama(li.trenSektor, bi.trenSektor)) {
    out.push({ waktu, bagian: 'rentangTren', nilai: { umum: bi.trenUmum || null, sektor: bi.trenSektor || {} } });
  }
  if (!sama(lama && lama.catatan, baru.catatan)) out.push({ waktu, bagian: 'catatan', nilai: baru.catatan });
  if (!sama(lama && lama.xtab, baru.xtab)) out.push({ waktu, bagian: 'crosstab', nilai: baru.xtab });
  return out;
}

/** Simpan sekarang bila ada perubahan (posisi halaman saja tidak masuk riwayat). */
function simpanSekarang() {
  simpanTimer = 0;
  if (MEMULIHKAN) return;
  if (window.SIRENATA_RTK && window.SIRENATA_RTK.mode === 'project') return;
  const potret = potretKerja();
  if (!potret) return;
  const lama = bacaSimpanan();
  const tanpaPosisi = p => JSON.stringify(Object.assign({}, p, { posisi: null }));
  if (lama && tanpaPosisi(lama.potret) === tanpaPosisi(potret)) {
    if (JSON.stringify(lama.potret.posisi) !== JSON.stringify(potret.posisi)) { lama.potret.posisi = potret.posisi; tulisSimpanan(lama); }
    return;
  }
  const waktu = new Date().toISOString();
  const baruBerkas = !lama || lama.potret.berkas.nama !== potret.berkas.nama || lama.potret.berkas.ukuran !== potret.berkas.ukuran;
  const antrean = (baruBerkas ? [] : (lama.antrean || [])).concat(bedaPotret(baruBerkas ? null : lama.potret, potret, waktu));
  const s = {
    versi: 1, waktu, revisi: ((lama && !baruBerkas && lama.revisi) || 0) + 1,
    potret, antrean: antrean.slice(-500)
  };
  if (tulisSimpanan(s)) {
    STATUS_SIMPAN = { waktu, revisi: s.revisi, antrean: s.antrean.length };
    renderStatusSimpan();
  }
}

/** Dipanggil tiap render: simpan sebentar kemudian (beberapa perubahan beruntun = satu simpan). */
function jadwalSimpan() {
  if (MEMULIHKAN || !BERKAS) return;
  if (typeof setTimeout !== 'function') { simpanSekarang(); return; }
  if (simpanTimer) clearTimeout(simpanTimer);
  simpanTimer = setTimeout(simpanSekarang, 300);
}

/** Penanda "Tersimpan otomatis" di navbar (#hdSimpan). */
function renderStatusSimpan() {
  const e = $('#hdSimpan');
  if (!e) return;
  if (!BERKAS || !STATUS_SIMPAN) { e.textContent = ''; e.className = 'hd-simpan'; return; }
  const jam = new Date(STATUS_SIMPAN.waktu).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
  const terkirim = SINKRON.url && !STATUS_SIMPAN.antrean;
  e.className = 'hd-simpan is-ok';
  e.textContent = (terkirim ? 'Tersimpan & terkirim | ' : 'Tersimpan otomatis | ') + jam;
  e.title = 'Setiap perubahan disimpan otomatis di perangkat ini (revisi ' + STATUS_SIMPAN.revisi + ').' +
    (SINKRON.url ? (STATUS_SIMPAN.antrean ? ' ' + STATUS_SIMPAN.antrean + ' perubahan menunggu dikirim ke server.' : ' Semua perubahan sudah terkirim ke server.')
      : ' Pengiriman ke server aktif setelah API tersambung.');
}

/** Kirim antrean perubahan ke server (bila SINKRON.url ada, sedang online, dan antrean tidak kosong). */
function kirimAntrean() {
  if (!SINKRON.url || SINKRON.sedangKirim || typeof fetch !== 'function') return;
  if (typeof navigator !== 'undefined' && navigator.onLine === false) return;
  const s = bacaSimpanan();
  if (!s || !s.antrean || !s.antrean.length) return;
  const n = s.antrean.length, revisi = s.revisi;
  SINKRON.sedangKirim = true;
  const kepala = { 'Content-Type': 'application/json' };
  if (SINKRON.token) kepala.Authorization = 'Bearer ' + SINKRON.token;
  fetch(SINKRON.url, { method: 'POST', headers: kepala,
    body: JSON.stringify({ revisi, waktu: s.waktu, potret: s.potret, perubahan: s.antrean.slice(0, n) }) })
    .then(r => {
      if (!r.ok) throw new Error('HTTP ' + r.status);
      const kini = bacaSimpanan();
      if (kini) {
        kini.antrean = (kini.antrean || []).slice(n);
        tulisSimpanan(kini);
        STATUS_SIMPAN = { waktu: kini.waktu, revisi: kini.revisi, antrean: kini.antrean.length };
      }
      SINKRON.terakhirKirim = new Date().toISOString(); SINKRON.galat = null;
    })
    .catch(err => { SINKRON.galat = String(err && err.message || err); })   // antrean tetap, dicoba lagi nanti
    .then(() => { SINKRON.sedangKirim = false; renderStatusSimpan(); });
}

/** Saat halaman dibuka: tawarkan melanjutkan pekerjaan terakhir yang tersimpan. */
function tawarkanPemulihan() {
  if (window.SIRENATA_RTK && window.SIRENATA_RTK.mode === 'project') return;
  const s = bacaSimpanan();
  if (!s) return;
  const p = s.potret;
  const jam = new Date(s.waktu).toLocaleString('id-ID', { day: 'numeric', month: 'long', hour: '2-digit', minute: '2-digit' });
  konfirmasi('Lanjutkan pekerjaan terakhir?',
    'Ditemukan pekerjaan yang tersimpan otomatis di perangkat ini:<br><b>' + esc(p.berkas.nama || 'Berkas') + '</b>' +
    (p.berkas.daerah ? ' · ' + esc(p.berkas.daerah) : '') + '<br>Terakhir disimpan ' + esc(jam) +
    (p.dihitung ? ' · sudah dihitung' : ' · belum dihitung') + '.<br>' +
    'Pilih <b>Ya</b> untuk memulihkan berkas, parameter, isian laju, dan catatan seperti terakhir kali.',
    () => pulihkanKerja(s), { jenis: 'ok', ya: 'Ya, lanjutkan', kembali: 'Nanti saja' });
}

/** Pulihkan pekerjaan tersimpan: muat berkas lalu pasang kembali parameter & isian. */
function pulihkanKerja(s) {
  const p = s && s.potret;
  if (!p) return;
  if (p.berkas.sumber === 'contoh') {
    const b = berkasContoh();
    if (!b) { notify('bad', 'Pekerjaan tidak bisa dipulihkan', 'Data contoh tidak termuat di halaman ini.'); return; }
    MEMULIHKAN = true;
    BERKAS = b;
    lanjutPulih(s);
    return;
  }
  idbBerkas('ambil', null, rek => {
    if (!rek || !rek.data || rek.nama !== p.berkas.nama) {
      PULIH_TERTUNDA = s;
      notify('warn', 'Unggah ulang berkas untuk melanjutkan',
        'Berkas <b>' + esc(p.berkas.nama) + '</b> tidak tersimpan di perangkat ini. Masukkan berkas yang sama ' +
        'di kotak unggah pada <b>Langkah 1 — Unduh Data</b> — parameter, isian laju, dan catatan akan dipulihkan otomatis.');
      return;
    }
    MEMULIHKAN = true;
    let berkas;
    try { berkas = new File([rek.data], rek.nama); }
    catch (e) { berkas = new Blob([rek.data]); berkas.name = rek.nama; }
    bacaBerkas(berkas, () => lanjutPulih(s));
  });
}

/** Tahap kedua pemulihan: BERKAS sudah ada → parameter → Hitung → isian → hitung ulang. */
function lanjutPulih(s) {
  const p = s.potret;
  PULIH_TERTUNDA = null;
  try {
    if (!BERKAS) return;
    if (p.param && BERKAS.param) Object.assign(BERKAS.param, p.param);
    if (p.berkas && p.berkas.daerah) BERKAS.daerah = p.berkas.daerah;
    if (p.target) BERKAS.target = p.target;
    if (p.dihitung) {
      jalankanHitung();
      if (SIAP && p.isian) {
        P.laju = p.isian.laju || P.laju; P.elas = p.isian.elas || P.elas; P.gpdrb = p.isian.gpdrb || P.gpdrb;
        P.trenUmum = p.isian.trenUmum || null; P.trenSektor = p.isian.trenSektor || {};
        CATATAN = p.catatan || {};
        KUNCI = p.kunci || {}; USULAN = p.usulan || {};
        if (p.xtab) XTAB = Object.assign({ awal: 'dasar', stab: null }, p.xtab);
        hitungUlang();
      }
    } else {
      halaman = 'unggah';
    }
    const pos = p.posisi || {};
    if (SIAP && (pos.halaman === 'hasil' || pos.halaman === 'unduh') && INDIKATOR.some(i => i.id === pos.indAktif)) {
      halaman = pos.halaman; indAktif = pos.indAktif;
      const ind = INDIKATOR.find(i => i.id === pos.indAktif);
      karAktif = ind.kar.some(k => k.id === pos.karAktif) ? pos.karAktif : ind.kar[0].id;
    }
    STATUS_SIMPAN = { waktu: s.waktu, revisi: s.revisi || 1, antrean: (s.antrean || []).length };
  } finally {
    MEMULIHKAN = false;
  }
  notify('ok', 'Pekerjaan terakhir dipulihkan',
    '<b>' + esc(p.berkas.nama) + '</b>' + (p.dihitung ? ' — sudah dihitung ulang dengan isian terakhir Anda.' : ' — tekan <b>Hitung</b> untuk melanjutkan.'));
  keAtas = true;
  render();
}
