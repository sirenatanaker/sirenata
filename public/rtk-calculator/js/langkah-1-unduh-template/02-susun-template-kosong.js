/* ═══ js/langkah-1-unduh-template/02-susun-template-kosong.js — Menyusun & mengunduh template kosong per wilayah
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: unduh-template/05-template-per-wilayah.js ═══ */
'use strict';

/* ── 5. Template per wilayah ──────
   Template diunduh untuk SATU wilayah, dipilih dari satu dropdown (provinsi atau kabupaten/kota):
   - kabupaten/kota: 17 Des (permintaan Gilang) 98 sheet: 17 sheet ★ + 3 sheet Adj-…-KabKota dibuang lagi
     (16 Des sempat 118 sheet seperti provinsi); sheet lain yang berbaris kabupaten/kota (mis. 4.B.1) berisi
     satu baris: wilayah terpilih;
   - provinsi: semua 118 sheet tetap ada; sheet berbaris kabupaten/kota berisi daftar kab/kota provinsinya;
   - sheet Setting 6 isian (tahun awal/akhir historis & proyeksi, tahun dasar, Nama Wilayah), disembunyikan sejak
     17 Des (tetap dibaca mesin) dan tercantum sebagai baris No 1 Daftar Isi tanpa tautan;
   - tanpa tanda bintang (★ / *) — mengikuti template arahan mentor;
   - Daftar Isi tanpa warna tambahan (arahan pengguna: judul tabel tidak diwarnai kuning).
   PR (belum selesai): di SIRENATA, wilayah akan diambil otomatis dari profil ASN tanpa memilih. */

/** Baris Daftar Isi yang bertanda ★: [{ baris, kode }]. */
function barisBintang(daftarIsi, ss) {
  const out = [];
  daftarIsi.baris.forEach((b, r) => {
    if (r < 3) return;
    const judul = String(nilaiSel(b.sel.get(2), ss) || '');
    const kode = String(nilaiSel(b.sel.get(1), ss) || '').trim();
    if (/★/.test(judul) && kode) out.push({ baris: r, kode });
  });
  return out;
}

/**
 * Hapus baris-baris Daftar Isi (baris di bawahnya naik), nomor urut kolom A disusun ulang, dan
 * tautan "Lihat ▶" ikut menyesuaikan barisnya. Tautan ke sheet yang dihapus ikut dibuang.
 */
function hapusBarisDaftarIsi(lembar, ss, hapus) {
  hapusBaris(lembar, hapus);
  let no = 1;
  Array.from(lembar.baris.keys()).sort((a, b) => a - b).forEach(r => {
    if (r < 3) return;
    const c = lembar.baris.get(r).sel.get(0);
    if (c && typeof nilaiSel(c, ss) === 'number') setAngka(c, no++);
  });
}

/** Hapus baris-baris sebuah sheet: baris di bawahnya naik, tautan (hyperlink) ikut menyesuaikan; tautan baris terhapus dibuang. */
function hapusBaris(lembar, hapus) {
  if (!hapus.length) return;
  const set = new Set(hapus);
  const naik = r => r - hapus.filter(h => h < r).length;
  const baru = new Map();
  Array.from(lembar.baris.keys()).sort((a, b) => a - b).forEach(r => { if (!set.has(r)) baru.set(naik(r), lembar.baris.get(r)); });
  lembar.baris = baru;
  lembar.ekor = lembar.ekor.replace(/<hyperlink\b([^>]*?)\/>/g, (m, a) => {
    const ref = /ref="([A-Z]+)(\d+)"/.exec(a);
    if (!ref) return m;
    const r = +ref[2];
    if (set.has(r)) return '';
    return '<hyperlink' + a.replace(/ref="[A-Z]+\d+"/, 'ref="' + ref[1] + naik(r) + '"') + '/>';
  }).replace(/<hyperlinks>\s*<\/hyperlinks>/, '');
}

/**
 * Sheet Setting baku: Tahun Awal/Akhir historis, Tahun Awal/Akhir proyeksi, Tahun dasar penghitungan proyeksi PDRB
 * (ditambahkan lagi 16 Des atas masukan mentor, tepat di bawah Tahun Akhir proyeksi), dan Nama Wilayah = 6 isian.
 * Baris lama bawaan template ("Tahun Dasar Penghitungan PDRB", "Parameter PDRB(input PDRB Sheet)", "Provinsi")
 * dibuang dulu; baris tahun dasar yang baru lalu dipasang dari pilihan Langkah 1.
 */
const RE_SETTING_LAMA = /^(tahun dasar penghitungan|parameter pdrb|provinsi$)/i;

function rapikanSetting(lembar, ss) {
  const buang = Array.from(lembar.baris.keys()).filter(r => RE_SETTING_LAMA.test(labelBaris(lembar, r, ss)));
  hapusBaris(lembar, buang.sort((a, b) => a - b));
}

/**
 * Hapus tanda bintang dari semua teks berkas (arahan mentor, Des 2026: template mengikuti template mentor,
 * tanpa ★). Yang dibuang: "★" di mana pun, dan "*" catatan kaki di akhir teks (mis. "0*" → "0",
 * "…SMK3*" → "…SMK3", "0**)" → "0"). Rumus dan angka tidak disentuh — hanya isi elemen teks <t>.
 */
const bersihBintang = t => t.replace(/[ \t]*★[ \t]*/g, ' ').replace(/\*+\)?(?=\s*$)/, '').replace(/ +$/, '');

async function buangBintang(zip) {
  const nama = Object.keys(zip.files).filter(p => p === 'xl/sharedStrings.xml' || /^xl\/worksheets\/[^/]+\.xml$/.test(p));
  for (const p of nama) {
    const xml = await zip.file(p).async('string');
    if (!/[★*]/.test(xml)) continue;
    zip.file(p, xml.replace(/(<t(?:\s[^>]*)?>)([^<]*)(<\/t>)/g, (m, a, t, b) => (/[★*]/.test(t) ? a + bersihBintang(t) + b : m)));
  }
}

/** Buang sheet dari berkas xlsx: workbook, relasi, content types, daftar judul (app.xml), dan berkasnya. */
async function hapusLembarXlsx(zip, peta, nama) {
  if (!nama.length) return;
  const set = new Set(nama);
  let wb = await zip.file('xl/workbook.xml').async('string');
  const rid = [];
  wb = wb.replace(/<sheet\b([^>]*)\/>/g, (m, a) => {
    const at = uraiAtribut(a);
    if (!set.has(unescXml(at.name))) return m;
    rid.push(at['r:id']);
    return '';
  });
  wb = wb.replace(/activeTab="\d+"/, 'activeTab="0"');
  zip.file('xl/workbook.xml', wb);
  let rels = await zip.file('xl/_rels/workbook.xml.rels').async('string');
  rels = rels.replace(/<Relationship\b([^>]*)\/>/g, (m, a) => (rid.indexOf(uraiAtribut(a).Id) >= 0 ? '' : m));
  zip.file('xl/_rels/workbook.xml.rels', rels);
  const ct = zip.file('[Content_Types].xml');
  let ctx = ct ? await ct.async('string') : '';
  nama.forEach(nm => {
    const p = peta[nm];
    if (!p) return;
    zip.remove(p);
    const relSheet = p.replace(/([^/]+)$/, '_rels/$1.rels');
    if (zip.file(relSheet)) zip.remove(relSheet);
    ctx = ctx.replace(new RegExp('<Override PartName="/' + p.replace(/[.]/g, '\\.') + '"[^>]*/>'), '');
  });
  if (ct) zip.file('[Content_Types].xml', ctx);
  const app = zip.file('docProps/app.xml');
  if (app) {
    let a = await app.async('string');
    nama.forEach(nm => { a = a.replace('<vt:lpstr>' + escXml(nm) + '</vt:lpstr>', ''); });
    const nJudul = (/<TitlesOfParts>[\s\S]*?<\/TitlesOfParts>/.exec(a) || [''])[0].split('<vt:lpstr>').length - 1;
    a = a.replace(/(<TitlesOfParts>\s*<vt:vector size=")\d+/, '$1' + nJudul)
      .replace(/(<vt:lpstr>Worksheets<\/vt:lpstr><\/vt:variant><vt:variant><vt:i4>)\d+/, '$1' + nJudul);
    zip.file('docProps/app.xml', a);
  }
}

/**
 * Isi (atau tambah) baris berlabel di sheet Setting: kolom A = label, kolom B = nilai.
 * Baris baru disisipkan sebelum tautan "◀ Daftar Isi" (baris itu & tautannya turun satu), gaya meniru baris di atasnya.
 * setelah (opsional) = label baris yang menjadi tempat sisip: baris baru tepat di bawahnya (baris lain turun satu).
 */
function pasangBarisSetting(lembar, ss, label, nilai, setelah) {
  const nomor = Array.from(lembar.baris.keys()).sort((a, b) => a - b);
  const ada = nomor.find(r => labelBaris(lembar, r, ss).toLowerCase() === label.toLowerCase());
  if (ada) { setNilai(selDi(lembar, ada, 1), nilai); return; }
  const rTaut = nomor.find(r => /daftar isi/i.test(labelBaris(lembar, r, ss)));
  const diisi = nomor.filter(r => r < (rTaut || Infinity) && labelBaris(lembar, r, ss));
  const rSetelah = setelah ? nomor.find(r => labelBaris(lembar, r, ss).toLowerCase() === setelah.toLowerCase()) : null;
  const sisip = rSetelah ? rSetelah + 1 : diisi.length ? diisi[diisi.length - 1] + 1 : 2;
  const pola = lembar.baris.get(rSetelah || (diisi.length ? diisi[diisi.length - 1] : 2));
  if (lembar.baris.has(sisip)) {
    const geser = nomor.filter(r => r >= sisip).sort((a, b) => b - a);
    geser.forEach(r => { lembar.baris.set(r + 1, lembar.baris.get(r)); lembar.baris.delete(r); });
    lembar.ekor = lembar.ekor.replace(/(<hyperlink\b[^>]*?ref="[A-Z]+)(\d+)"/g, (m, a, r) => a + (+r >= sisip ? +r + 1 : +r) + '"');
  }
  const bar = { atr: {}, sel: new Map() };
  if (pola) pola.sel.forEach((c, k) => { if (k <= 1) bar.sel.set(k, selGaya(c)); });
  lembar.baris.set(sisip, bar);
  setNilai(selDi(lembar, sisip, 0), label);
  setNilai(selDi(lembar, sisip, 1), nilai);
}

/**
 * Sheet data existing minimal agar mesin dapat menghitung
 * (sama dengan DATA_MINIMUM di app.js; template menyimpan nilai PDRB sebagai struktur 2.A.2 + baris "PDRB ( miliar )").
 */
const SHEET_WAJIB = {
  '2.A.2': 'ketik nilai PDRB ADHK (miliar Rp) tiap lapangan usaha — atau struktur (%) + baris PDRB ( miliar ) — minimal tahun awal & akhir historis',
  '2.C.1': 'isi minimal tahun awal & akhir historis',
  '2.D.1': 'isi minimal tahun awal & akhir historis',
  '2.F.1': 'isi minimal tahun awal & akhir historis'
};

/**
 * Tandai sheet WAJIB: judul Daftar Isi (kolom C) diberi akhiran "— WAJIB", dan judul sheet-nya (B1) diberi
 * catatan "[WAJIB: …]". Pembaca berkas (bacaFormatTemplate) membuang catatan itu dari judul tabel.
 */
function tandaiWajib(daftarIsi, ss, lembarWajib) {
  daftarIsi.baris.forEach((b, r) => {
    if (r < 3) return;
    const kode = String(nilaiSel(b.sel.get(1), ss) || '').trim();
    if (!SHEET_WAJIB[kode]) return;
    const c = selDi(daftarIsi, r, 2);
    const judul = String(nilaiSel(c, ss) || '');
    if (!/WAJIB/.test(judul)) setNilai(c, judul + ' — WAJIB');
  });
  Object.keys(lembarWajib).forEach(kode => {
    const lembar = lembarWajib[kode];
    const c = selDi(lembar, 1, 1);
    const judul = String(nilaiSel(c, ss) || '');
    // 17 Des (Gilang): sheet Setting disembunyikan, jadi catatan tidak lagi menyuruh "lihat sheet Setting".
    if (!/\[WAJIB/.test(judul)) setNilai(c, judul + '  [WAJIB: ' + SHEET_WAJIB[kode] + ' — sesuai tahun yang dipilih saat mengunduh template]');
  });
}

/**
 * Template kosong untuk satu wilayah (lihat bagian 5): kabkota = kabupaten/kota terpilih, atau null untuk
 * template provinsi. Nama wilayah di sheet Setting, judul Daftar Isi tanpa nama daerah.
 * tahun (opsional, v195 — Langkah 1 Unduh Data) = { hA, hZ, pA, pZ }: ditulis di sheet Setting, dan judul kolom
 * tahun sheet historis (2.x) / proyeksi (3.x–5.x, Adj, Bantu, Target) disamakan dengan rentang itu (TAHUN_TEMPLATE).
 * tahun.t0 = tahun dasar penghitungan proyeksi PDRB: ditulis di bawah Tahun Akhir proyeksi (16 Des, masukan mentor).
 */
async function susunTemplateKosong(provinsi, kabkota, tahun) {
  if (!provinsi) throw new Error('Pilih wilayah (provinsi atau kabupaten/kota) terlebih dahulu.');
  const daftar = wilayahProvinsi(provinsi);
  if (!daftar) throw new Error('Provinsi "' + provinsi + '" tidak ada di daftar wilayah.');
  if (kabkota && daftar.indexOf(kabkota) < 0) throw new Error('"' + kabkota + '" tidak ada di Provinsi ' + provinsi + '.');
  const zip = await bukaTemplate();
  const peta = await petaLembar(zip);
  const ssFile = zip.file('xl/sharedStrings.xml');
  const ss = bacaSharedStrings(ssFile ? await ssFile.async('string') : '');
  // Daftar Isi: provinsi → semua 118 sheet tetap ada. Kabupaten/kota → 17 Des (permintaan Gilang) 20 sheet
  // tabel menurut Kabupaten/Kota dibuang lagi (118 → 98): baris bertanda ★ di template sumber (tabel kab/kota &
  // Tabel Bantu-nya, 2.L.1, 4.H.1) + 3 sheet Adj-…-KabKota — sama dengan aturan sebelum 16 Des. Judul tanpa nama daerah.
  const nmDi = Object.keys(peta).find(nm => /^daftar isi$/i.test(nm));
  const di = uraiLembar(await zip.file(peta[nmDi]).async('string'));
  const bintang = kabkota ? barisBintang(di, ss) : [];
  const adjKab = kabkota ? Object.keys(peta).filter(nm => /^Adj-.*-KabKota-/i.test(nm)) : [];
  di.baris.forEach((b, r) => {
    const kode = String(nilaiSel(b.sel.get(1), ss) || '').trim();
    if (r >= 3 && adjKab.indexOf(kode) >= 0) bintang.push({ baris: r, kode });
  });
  hapusBarisDaftarIsi(di, ss, bintang.map(b => b.baris).sort((a, b) => a - b));
  // Baris No 1 Daftar Isi = sheet Setting (17 Des, permintaan Gilang): keterangan saja, tanpa "Lihat ▶"
  // karena sheet Setting disembunyikan (lihat sembunyikanLembarXlsx di bawah).
  sisipSettingDaftarIsi(di, ss);
  setNilai(selDi(di, 1, 1), 'Data Input RTK Makro');
  // Penanda WAJIB (data existing minimal) di Daftar Isi dan di judul sheet-nya.
  const lembarWajib = {};
  for (const k of Object.keys(SHEET_WAJIB)) {
    if (peta[k] && zip.file(peta[k])) lembarWajib[k] = uraiLembar(await zip.file(peta[k]).async('string'));
  }
  tandaiWajib(di, ss, lembarWajib);
  Object.keys(lembarWajib).forEach(k => zip.file(peta[k], susunLembar(lembarWajib[k])));
  zip.file(peta[nmDi], susunLembar(di));
  const kodeBintang = bintang.map(b => b.kode).filter(k => peta[k]);
  await hapusLembarXlsx(zip, peta, kodeBintang);
  // Setting: 6 isian baku (termasuk tahun dasar); nama wilayah = kabupaten/kota terpilih, atau "Provinsi X".
  const namaWilayah = kabkota || 'Provinsi ' + provinsi;
  const th = tahunTemplateSah(tahun);
  const nmSet = Object.keys(peta).find(nm => /^setting$/i.test(nm));
  if (nmSet) {
    const st = uraiLembar(await zip.file(peta[nmSet]).async('string'));
    rapikanSetting(st, ss);
    if (th) {
      pasangBarisSetting(st, ss, 'Tahun Awal historis', th.hA);
      pasangBarisSetting(st, ss, 'Tahun Akhir historis', th.hZ);
      pasangBarisSetting(st, ss, 'Tahun Awal proyeksi', th.pA);
      pasangBarisSetting(st, ss, 'Tahun Akhir proyeksi', th.pZ);
      if (th.t0 != null) pasangBarisSetting(st, ss, LABEL_SETTING_DASAR, th.t0, 'Tahun Akhir proyeksi');
    }
    pasangBarisSetting(st, ss, 'Nama Wilayah', namaWilayah);
    zip.file(peta[nmSet], susunLembar(st));
  }
  const deret = (a, z) => { const o = []; for (let y = a; y <= z; y++) o.push(y); return o; };
  const YH = th ? deret(th.hA, th.hZ) : null, YP = th ? deret(th.pA, th.pZ) : null;
  // Sheet lain yang berbaris kab/kota: kabupaten/kota → satu baris wilayah terpilih (mis. 4.B.1);
  // provinsi → daftar kabupaten/kota provinsinya.
  for (const nm of Object.keys(peta)) {
    if (kodeBintang.indexOf(nm) >= 0 || nm === nmDi || nm === nmSet) continue;
    const f = zip.file(peta[nm]);
    if (!f) continue;
    const lembar = uraiLembar(await f.async('string'));
    let ubah = lembarWilayah(lembar, ss) && gantiDaftarWilayah(lembar, ss, kabkota ? [kabkota] : daftar);
    // Judul kolom tahun mengikuti pilihan (template tidak berumus, jadi kolom aman digeser).
    if (th && TAHUN_TEMPLATE.historis.test(nm) && samakanTahunKosong(lembar, ss, YH)) ubah = true;
    else if (th && TAHUN_TEMPLATE.proyeksi.test(nm) && samakanTahunKosong(lembar, ss, YP)) ubah = true;
    if (ubah) zip.file(peta[nm], susunLembar(lembar));
  }
  await buangBintang(zip);
  // 17 Des (permintaan Gilang): sheet Setting disembunyikan, TIDAK dihapus — isinya tetap ditulis di atas dan tetap
  // dibaca mesin saat unggah (bacaSheetSetting). Pengguna Excel masih bisa memunculkannya (klik kanan tab → Unhide).
  if (nmSet) await sembunyikanLembarXlsx(zip, nmSet);
  return zip;
}

/**
 * Sembunyikan satu sheet (state="hidden" di xl/workbook.xml). Sheet, isi, dan relasinya tetap ada.
 * Bila sheet itu sheet aktif saat berkas dibuka, sheet pertama (Daftar Isi) yang dibuka.
 */
async function sembunyikanLembarXlsx(zip, nama) {
  const f = zip.file('xl/workbook.xml');
  if (!f) return;
  let wb = await f.async('string');
  let ketemu = false;
  wb = wb.replace(/<sheet\b([^>]*?)\/>/g, (m, a) => {
    if (unescXml(uraiAtribut(a).name || '') !== nama) return m;
    ketemu = true;
    return '<sheet' + a.replace(/\s+state="[^"]*"/, '') + ' state="hidden"/>';
  });
  if (!ketemu) return;
  wb = wb.replace(/activeTab="\d+"/, 'activeTab="0"');
  zip.file('xl/workbook.xml', wb);
}

/**
 * Sisipkan baris "Setting" sebagai No 1 Daftar Isi (Kode sheet = Setting, Judul tabel = Setting), tanpa tautan.
 * Baris di bawahnya turun satu (tautan "Lihat ▶" ikut menyesuaikan), nomor urut disusun ulang.
 */
function sisipSettingDaftarIsi(lembar, ss) {
  const nomor = Array.from(lembar.baris.keys()).sort((a, b) => a - b);
  if (nomor.some(r => r >= 3 && /^setting$/i.test(String(nilaiSel(lembar.baris.get(r).sel.get(1), ss) || '').trim()))) return;
  const sisip = nomor.find(r => r >= 3 && typeof nilaiSel(lembar.baris.get(r).sel.get(0), ss) === 'number');
  if (!sisip) return;
  nomor.filter(r => r >= sisip).sort((a, b) => b - a).forEach(r => {
    lembar.baris.set(r + 1, lembar.baris.get(r)); lembar.baris.delete(r);
  });
  lembar.ekor = lembar.ekor.replace(/(<hyperlink\b[^>]*?ref="[A-Z]+)(\d+)"/g, (m, a, r) => a + (+r >= sisip ? +r + 1 : +r) + '"');
  const pola = lembar.baris.get(sisip + 1);
  const bar = { atr: Object.assign({}, pola.atr), sel: new Map() };
  pola.sel.forEach((c, k) => bar.sel.set(k, selGaya(c)));
  lembar.baris.set(sisip, bar);
  setAngka(selDi(lembar, sisip, 0), 1);
  setNilai(selDi(lembar, sisip, 1), 'Setting');
  setNilai(selDi(lembar, sisip, 2), 'Setting');
  hapusBarisDaftarIsi(lembar, ss, []);   // hanya menyusun ulang nomor urut kolom A
}

/** Sheet yang judul kolom tahunnya (baris 2) mengikuti rentang historis / proyeksi pilihan di Langkah 1. */
const TAHUN_TEMPLATE = { historis: /^2\.[A-Z]\.\d$/, proyeksi: /^([345]\.[A-Z]\.\d|Adj-.*|Bantu-.*|Target)$/i };

/** Label baris tahun dasar di sheet Setting (16 Des). Dibaca mesin lewat bacaSheetSetting. */
const LABEL_SETTING_DASAR = 'Tahun dasar penghitungan proyeksi PDRB';

/**
 * Pilihan tahun template yang sah (urutan historis < proyeksi), atau null (= tahun bawaan template).
 * t0 (tahun dasar) ikut bila berada di rentang historis; selain itu t0 = null (baris tahun dasar tidak ditulis).
 */
function tahunTemplateSah(t) {
  if (!t) return null;
  const n = ['hA', 'hZ', 'pA', 'pZ'].map(k => t[k]);
  if (!n.every(Number.isInteger)) return null;
  const [hA, hZ, pA, pZ] = n;
  const t0 = Number.isInteger(t.t0) && t.t0 >= hA && t.t0 <= hZ ? t.t0 : null;
  return hA < hZ && hZ < pA && pA <= pZ && pZ - hA <= 60 ? { hA, hZ, pA, pZ, t0 } : null;
}

/**
 * Tombol "Unduh template Excel" → pilih SATU wilayah (provinsi atau kabupaten/kota) → template kosong, siap diisi.
 * kabkota kosong/null = template provinsi.
 */
async function unduhTemplateKosong(provinsi, kabkota, tahun) {
  try {
    const zip = await susunTemplateKosong(provinsi, kabkota, tahun);
    const th = tahunTemplateSah(tahun);
    const blob = await zip.generateAsync({ type: 'blob', mimeType: MIME_XLSX, compression: 'DEFLATE' });
    const nama = kabkota || 'Provinsi ' + provinsi;
    simpanBerkas(blob, 'T1-Template_RTK_Makro_' + slugNama(nama) + '.xlsx');
    notify('ok', 'Template Excel diunduh',
      '<b>' + esc(nama) + '</b>' + (kabkota ? ', Provinsi ' + esc(provinsi) : '') + ' — nama wilayah' +
      (th ? ', historis <b>' + th.hA + '–' + th.hZ + '</b>, proyeksi <b>' + th.pA + '–' + th.pZ + '</b>' +
        (th.t0 != null ? ', dan tahun dasar <b>' + th.t0 + '</b>' : '') : '') +
      ' sudah tertulis di template. Isi angka pada tiap sheet (lihat <b>Daftar Isi</b>), lalu unggah berkasnya ' +
      'di kotak unggah <b>Langkah 1</b>.');
  } catch (err) {
    notify('bad', 'Template tidak bisa diunduh', esc(String(err && err.message || err)));
  }
}
