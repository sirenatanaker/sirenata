/* ═══ js/langkah-4-unduh-hasil/03-laporan-word.js — Laporan Word
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: unduh-word.js ═══ */
'use strict';

/* ═══════════════════════════════════════════════════════════════════
   unduh-word.js — Langkah 4 "Unduh Hasil": laporan Word (.docx)
   ───────────────────────────────────────────────────────────────────
   Format mengikuti contoh keluaran mesin RTK mentor (RTK_Provinsi_user1.docx,
   24 Nov 2026):
     · kertas B5 17,6 × 25 cm, margin atas/kiri 2 cm, kanan/bawah 1,5 cm, Arial 10;
     · sampul "RENCANA TENAGA KERJA MAKRO / DAERAH / TAHUN hA – pZ";
     · Sambutan, Kata Pengantar, Executive Summary, Daftar Isi, Daftar Tabel
       bernomor halaman romawi; Bab I mulai halaman 1, tiap bab di halaman baru;
     · tiap tabel: "Catatan: …" (catatan baris dari Lembar Kerja / rentang tren
       PDRB), lalu "Tabel X judul ringkas" rata tengah, kepala tabel biru tua
       (#1A3A5C) bertulisan putih, kolom pertama "Uraian", sel kosong "-";
     · teks uraian & bab kebijakan berupa "..." untuk diisi penyusun.
   Berkas ini TIDAK menghitung proyeksi: angka diambil apa adanya dari hasil
   hitung mesin (C, EXCEL, ODD di app.js). Yang disusun di sini hanya penyajian:
   struktur/laju PDRB historis bila berkas tidak menyediakannya, dan baris Jumlah.
   Membutuhkan JSZip (sudah dimuat untuk Unduh Data) dan simpanBerkas /
   slugNama dari unduh-template.js.
   ═══════════════════════════════════════════════════════════════════ */

const W_MIME = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';

// Halaman B5 (17,6 × 25 cm) seperti contoh mentor; lebar isi = 9978 − 1134 − 851 twip.
const W_HAL = { w: 9978, h: 14173, atas: 1134, kanan: 851, bawah: 851, kiri: 1134 };

const W_LEBAR = { tegak: W_HAL.w - W_HAL.kiri - W_HAL.kanan, mendatar: W_HAL.h - W_HAL.kiri - W_HAL.kanan };

const W_KEPALA = '1A3A5C';

const W_FONT = '<w:rFonts w:ascii="Arial" w:hAnsi="Arial" w:cs="Arial" w:eastAsia="Arial"/>';

/* ── Pembantu XML WordprocessingML ─────────────────────────────────── */
function wEsc(s) {
  return String(s == null ? '' : s)
    .replace(/[\u0000-\u0008\u000B\u000C\u000E-\u001F]/g, '')
    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

/** Satu run teks; '\n' menjadi pindah baris. o: { b, i, sz, warna } */
function wRun(teks, o) {
  o = o || {};
  const rpr = W_FONT + (o.b ? '<w:b/><w:bCs/>' : '') + (o.i ? '<w:i/><w:iCs/>' : '') +
    (o.warna ? '<w:color w:val="' + o.warna + '"/>' : '') +
    (o.sz ? '<w:sz w:val="' + o.sz + '"/><w:szCs w:val="' + o.sz + '"/>' : '');
  return '<w:r><w:rPr>' + rpr + '</w:rPr>' + String(teks == null ? '' : teks).split('\n')
    .map((t, i) => (i ? '<w:br/>' : '') + '<w:t xml:space="preserve">' + wEsc(t) + '</w:t>').join('') + '</w:r>';
}

/** Paragraf. isi = teks atau array [teks, opsiRun]. o: { gaya, rata, spasi:[sebelum,sesudah], tetap, run } */
function wPar(isi, o) {
  o = o || {};
  const ppr = (o.gaya ? '<w:pStyle w:val="' + o.gaya + '"/>' : '') + (o.tetap ? '<w:keepNext/>' : '') +
    (o.spasi ? '<w:spacing w:before="' + (o.spasi[0] || 0) + '" w:after="' + (o.spasi[1] || 0) + '"/>' : '') +
    (o.rata ? '<w:jc w:val="' + o.rata + '"/>' : '');
  const runs = Array.isArray(isi) ? isi.map(x => Array.isArray(x) ? wRun(x[0], x[1]) : wRun(x)).join('') : wRun(isi, o.run);
  return '<w:p>' + (ppr ? '<w:pPr>' + ppr + '</w:pPr>' : '') + runs + '</w:p>';
}

const wTitik = () => wPar('...', { spasi: [0, 160] });                       // isian penyusun, seperti contoh

const wSub = teks => wPar(teks, { gaya: 'Heading2', spasi: [280, 120], tetap: true });

const wJudulDepan = teks => wPar(teks, { gaya: 'Heading1', spasi: [0, 400], rata: 'center' });

/**
 * Tata letak tabel menurut isinya: { orient, sz, lebar[] }.
 * Seperti contoh mentor: kolom Uraian selebar mungkin, kolom angka secukupnya. Huruf 8 pt; bila angka tidak muat,
 * huruf diperkecil bertahap (minimal 6 pt); bila tetap tidak muat (mis. 8 tahun historis, crosstab 17 sektor),
 * tabel ditaruh di halaman mendatar. Lebar huruf Arial ≈ 0,556 em → sz (setengah-poin) × 5,56 twip per karakter.
 */
function wTata(kepala, badan) {
  const nKol = Math.max(1, ...kepala.map(r => r.reduce((a, c) => a + ((c && c.span) || 1), 0)), ...badan.map(r => r.sel.length));
  const nAng = nKol - 1;
  // Panjang teks sel kolom ke-j pada satu baris (sel gabungan/span dilewati).
  const panjang = (r, j) => {
    let k = 0, n = 0;
    for (const c of r) {
      const sp = (c && c.span) || 1;
      if (k === j && sp === 1) n = String(c && typeof c === 'object' ? c.t : c == null ? '' : c).length;
      k += sp;
    }
    return n;
  };
  const maxLab = Math.max(4, ...kepala.concat(badan.map(b => b.sel)).map(r => panjang(r, 0)));
  let maxAng = 4;
  for (let j = 1; j < nKol; j++) maxAng = Math.max(maxAng, ...badan.map(b => String(b.sel[j] == null ? '' : b.sel[j]).length));
  const coba = (lebarIsi, sz) => {
    const perHuruf = sz * 5.56;
    const perluAng = Math.round(maxAng * perHuruf + 150), perluLab = Math.round(maxLab * perHuruf * 0.92 + 150);
    const labMin = nAng > 6 ? 1200 : Math.max(1300, Math.round(lebarIsi * 0.2));   // banyak kolom tahun: Uraian lebih ramping, tetap tegak
    if (nAng && labMin + nAng * perluAng > lebarIsi) return null;                    // angka tidak muat
    let wLab = !nAng ? lebarIsi : Math.max(labMin, lebarIsi - nAng * perluAng);
    if (nAng) wLab = Math.min(wLab, Math.max(perluLab, Math.round(lebarIsi * 0.34)), Math.round(lebarIsi * 0.62));
    const wAng = nAng ? Math.floor((lebarIsi - wLab) / nAng) : lebarIsi;
    return { sz, lebar: Array.from({ length: nKol }, (_, j) => j === 0 ? wLab : wAng) };
  };
  for (const orient of ['tegak', 'mendatar']) {
    for (const sz of [16, 15, 14, 13, 12]) {
      const t = coba(W_LEBAR[orient], sz);
      if (t) return Object.assign({ orient }, t);
    }
  }
  return Object.assign({ orient: 'mendatar' }, coba(W_LEBAR.mendatar, 11) || { sz: 11,
    lebar: Array.from({ length: nKol }, (_, j) => Math.floor(W_LEBAR.mendatar / nKol)) });
}

/**
 * Tabel. kepala = array baris kepala (array sel; sel boleh { t, span }), badan = array { sel:[...], tebal }.
 * Kolom pertama rata kiri, kolom angka rata kanan; baris kepala berulang di tiap halaman.
 */
function wTabel(kepala, badan, tata) {
  tata = tata || wTata(kepala, badan);
  const lebar = tata.lebar, sz = tata.sz, nKol = lebar.length;
  const batas = '<w:tcBorders>' + ['top', 'left', 'bottom', 'right'].map(s => '<w:' + s + ' w:val="single" w:sz="4" w:space="0" w:color="000000"/>').join('') + '</w:tcBorders>';
  const sel = (isi, j, span, o) => {
    const w = lebar.slice(j, j + span).reduce((a, b) => a + b, 0);
    const angka = j > 0 && !o.kepala;
    return '<w:tc><w:tcPr><w:tcW w:w="' + w + '" w:type="dxa"/>' + (span > 1 ? '<w:gridSpan w:val="' + span + '"/>' : '') + batas +
      (o.kepala ? '<w:shd w:val="clear" w:color="auto" w:fill="' + W_KEPALA + '"/>' : '') + (angka ? '<w:noWrap/>' : '') + '</w:tcPr>' +
      '<w:p><w:pPr><w:spacing w:before="30" w:after="30"/>' + (angka ? '<w:jc w:val="right"/>' : '') + '</w:pPr>' +
      wRun(isi, { b: o.kepala || (o.tebal && j === 0), warna: o.kepala ? 'FFFFFF' : '000000', sz }) + '</w:p></w:tc>';
  };
  const baris = (r, o) => {
    let j = 0, xml = '';
    r.forEach(c => {
      if (j >= nKol) return;
      const span = Math.min((c && c.span) || 1, nKol - j);
      xml += sel(c && typeof c === 'object' ? c.t : c, j, span, o);
      j += span;
    });
    while (j < nKol) { xml += sel('', j, 1, o); j++; }
    return '<w:tr><w:trPr>' + (o.kepala ? '<w:tblHeader/>' : '') + '<w:cantSplit/></w:trPr>' + xml + '</w:tr>';
  };
  return '<w:tbl><w:tblPr><w:tblW w:w="' + lebar.reduce((a, b) => a + b, 0) + '" w:type="dxa"/><w:jc w:val="center"/>' +
    '<w:tblLayout w:type="fixed"/><w:tblCellMar><w:left w:w="45" w:type="dxa"/><w:right w:w="45" w:type="dxa"/></w:tblCellMar></w:tblPr>' +
    '<w:tblGrid>' + lebar.map(x => '<w:gridCol w:w="' + x + '"/>').join('') + '</w:tblGrid>' +
    kepala.map(r => baris(r, { kepala: true })).join('') + badan.map(r => baris(r.sel, { tebal: r.tebal })).join('') + '</w:tbl>';
}

/* ── Format angka (gaya Indonesia) ─────────────────────────────────── */
const wAngka = (v, des) => (typeof v === 'number' && isFinite(v))
  ? v.toLocaleString('id-ID', { minimumFractionDigits: des, maximumFractionDigits: des }) : '-';

const wAngkaBebas = v => (typeof v === 'number' && isFinite(v)) ? wAngka(v, Number.isInteger(v) ? 0 : 2) : (v == null || v === '' ? '-' : String(v));

/* ── Judul tabel (ringkas, sama dengan contoh mentor) ──────────────── */
const W_KAR4 = ['Golongan Umur', 'Tingkat Pendidikan', 'Jenis Kelamin', 'Kabupaten/Kota'];

const W_KAR_KK = ['Lapangan Usaha', 'Golongan Umur', 'Tingkat Pendidikan', 'Jenis Kelamin', 'Status Pekerjaan', 'Jabatan', 'Jam Kerja', 'Kabupaten/Kota'];

const W_JUDUL = (() => {
  const j = {
    '2.A.1': 'Laju Pertumbuhan PDRB ADHK 2010 Menurut Lapangan Usaha',
    '2.A.2': 'Struktur PDRB ADHK 2010 Menurut Lapangan Usaha',
    '2.B.1': 'Jumlah Sekolah Negeri dan Swasta Sederajat',
    '2.B.2': 'Realisasi Investasi Menurut Sektor Usaha, Nilai Investasi, Jumlah Proyek dan Kebutuhan Tenaga Kerja',
    '2.C.1': 'Penduduk Usia Kerja Menurut Golongan Umur',
    '2.H.1': 'Produktivitas Tenaga Kerja Menurut Lapangan Usaha',
    '2.I.1': 'Kapasitas Terpasang, Instruktur dan Lulusan Pelatihan',
    '2.J.1': 'Pencari Kerja, Bursa Kerja dan Pengantar Kerja',
    '2.K.1': 'Perangkat Hubungan Industrial dan Jaminan Sosial',
    '2.K.2': 'Perkembangan Upah Minimum',
    '2.L.1': 'Jumlah Perusahaan dan Pegawai Pengawas Ketenagakerjaan',
    '4.A.1': 'Perkiraan Laju Pertumbuhan PDRB',
    '4.A.2': 'Perkiraan Struktur PDRB',
    '4.B.1': 'Rencana Investasi Per Kabupaten/Kota',
    '4.D.1': 'Produktivitas TK Bruto Menurut Lapangan Usaha',
    '4.E.1': 'Tambahan KK Menurut Status & Pendidikan',
    '4.E.2': 'Target Kapasitas, Instruktur dan Lulusan Pelatihan',
    '4.F.1': 'Tambahan KK Menurut Status & Lapangan Usaha',
    '4.F.2': 'Target Lowongan, Pencari Kerja, Penempatan',
    '4.G.1': 'Target Mediator, PP, PKB, SP/SB, LKS Bipartit',
    '4.G.2': 'Target Perkembangan Upah Minimum',
    '4.H.1': 'Jumlah Perusahaan dan Pegawai Pengawas'
  };
  for (let i = 1; i <= 4; i++) {
    const k = W_KAR4[i - 1];
    if (i > 1) j['2.C.' + i] = 'PUK Menurut ' + k;
    j['2.D.' + i] = 'TPAK Menurut ' + k;
    j['2.E.' + i] = 'AK Menurut ' + k;
    j['3.A.' + i] = 'Perkiraan PUK Menurut ' + k;
    j['3.B.' + i] = 'Perkiraan TPAK Menurut ' + k;
    j['3.C.' + i] = 'Perkiraan AK Menurut ' + k;
    j['2.G.' + (2 * i - 1)] = 'Pengangguran Terbuka Menurut ' + k;
    j['2.G.' + (2 * i)] = 'TPT Menurut ' + k;
    const h = 'ABCD'[i - 1];
    j['5.' + h + '.1'] = 'Perkiraan Pengangguran Terbuka Menurut ' + k;
    j['5.' + h + '.2'] = 'Perkiraan TPT Menurut ' + k;
  }
  W_KAR_KK.forEach((k, n) => {
    j['2.F.' + (n + 1)] = 'PYB Menurut ' + (k === 'Status Pekerjaan' ? 'Status Pekerjaan Utama' : k);
    j['4.C.' + (n + 1)] = 'KK Menurut ' + k;
  });
  return j;
})();

/** Jenis penyajian tabel: orang · persen · pdrbLaju · pdrbStruktur · prod · dukung · xtab. */
function wJenis(kode) {
  if (/^[24]\.A\.1$/.test(kode)) return 'pdrbLaju';
  if (/^[24]\.A\.2$/.test(kode)) return 'pdrbStruktur';
  if (kode === '2.H.1' || kode === '4.D.1') return 'prod';
  if (kode === '4.E.1' || kode === '4.F.1') return 'xtab';
  if (/^2\.D\.|^3\.B\.|^2\.G\.[2468]$|^5\.[A-D]\.2$/.test(kode)) return 'persen';
  if (/^2\.[CEFG]\.|^3\.[AC]\.|^4\.C\.|^5\.[A-D]\.1$/.test(kode)) return 'orang';
  return 'dukung';
}

/* ── Pengambil data dari mesin ─────────────────────────────────────── */
const wDaerah = () => String((P && P.daerah) || '').trim() || 'Daerah';

const wLabel = lab => (typeof rapikanStatus === 'function' ? rapikanStatus(lab) : String(lab == null ? '' : lab)).trim();

const wBerisi = t => !!t && Array.isArray(t.rows) && t.rows.some(r => !r.isJumlah && (r.vals || []).some(v => typeof v === 'number' && v !== 0));

/** Nilai mutlak terbesar di tabel (0 bila kosong). */
const wSkala = t => {
  let m = 0;
  if (t && t.rows) t.rows.forEach(r => (r.vals || []).forEach(v => { if (typeof v === 'number') m = Math.max(m, Math.abs(v)); }));
  return m;
};

/** Tabel {years, rows:[{label, vals, isJumlah}]} untuk kode; tahun dibatasi ke rentang historis (2.x) / proyeksi. */
function wTabelData(kode, jenis) {
  const proy = !/^2\./.test(kode);
  const lo = proy ? P.pA : P.hA, hi = proy ? P.pZ : P.hZ;
  const potong = t => {
    if (!t || !Array.isArray(t.rows) || !Array.isArray(t.years)) return null;
    let idx = t.years.map((y, i) => [y, i]).filter(([y]) => typeof y === 'number' && y >= lo && y <= hi).map(([, i]) => i);
    if (!idx.length) idx = t.years.map((_, i) => i);
    return { years: idx.map(i => t.years[i]), rows: t.rows.map(r => ({ label: r.label, isJumlah: !!r.isJumlah, vals: idx.map(i => (r.vals || [])[i]) })) };
  };
  const tambahJumlah = (t, label) => {
    if (!t || t.rows.some(r => r.isJumlah)) return t;
    const data = t.rows.filter(r => r.vals.some(v => typeof v === 'number'));
    if (data.length) t.rows.push({ label: label || 'Jumlah', isJumlah: true,
      vals: t.years.map((_, c) => data.reduce((a, r) => a + (typeof r.vals[c] === 'number' ? r.vals[c] : 0), 0)) });
    return t;
  };
  if (jenis === 'pdrbLaju' || jenis === 'pdrbStruktur') {
    let nilai, laju;
    if (proy) { nilai = C['4.A.2']; laju = C['4.A.1']; }
    else {
      const kN = typeof kodeNilaiPdrb === 'function' ? kodeNilaiPdrb() : '2.A.1';
      nilai = C[kN];
      const lain = C[kN === '2.A.1' ? '2.A.2' : '2.A.1'];
      laju = wBerisi(lain) && wSkala(lain) < 100 ? lain : null;      // laju dari berkas bila ada
    }
    const N = potong(nilai);
    const totalNilai = asal => {               // total nilai PDRB per tahun asal (baris Jumlah, atau dijumlahkan)
      const j = asal.rows.find(r => r.isJumlah);
      return asal.years.map((_, c) => j && typeof j.vals[c] === 'number' ? j.vals[c]
        : asal.rows.filter(r => !r.isJumlah).reduce((a, r) => a + (typeof r.vals[c] === 'number' ? r.vals[c] : 0), 0));
    };
    if (jenis === 'pdrbLaju') {
      if (laju) { const t = potong(laju); t.rows.forEach(r => { if (r.isJumlah) r.label = 'Laju Pertumbuhan'; }); return t; }
      if (!N || !nilai) return null;
      // Laju tahunan dari nilai PDRB (penyajian saja): (nilai t ÷ nilai t−1 − 1) × 100.
      const tot = totalNilai(nilai);
      const yoy = (a, b) => (typeof a === 'number' && typeof b === 'number' && a) ? (b / a - 1) * 100 : null;
      const rows = N.rows.filter(r => !r.isJumlah).map(r => {
        const ra = nilai.rows.find(x => x.label === r.label) || { vals: [] };
        return { label: r.label, isJumlah: false, vals: N.years.map(y => { const i = nilai.years.indexOf(y); return yoy(ra.vals[i - 1], ra.vals[i]); }) };
      });
      rows.push({ label: 'Laju Pertumbuhan', isJumlah: true, vals: N.years.map(y => { const i = nilai.years.indexOf(y); return yoy(tot[i - 1], tot[i]); }) });
      return { years: N.years, rows };
    }
    if (!N) return null;
    const tot = totalNilai(N);
    const rows = N.rows.filter(r => !r.isJumlah).map(r => ({ label: r.label, isJumlah: false,
      vals: r.vals.map((v, c) => typeof v === 'number' && tot[c] ? v / tot[c] * 100 : null) }));
    rows.push({ label: 'Jumlah', isJumlah: true, vals: tot.map(t => t ? 100 : null) });
    rows.push({ label: 'PDRB ( miliar )', isJumlah: false, nilaiRp: true, vals: tot });
    return { years: N.years, rows };
  }
  const t = potong(C[kode] || EXCEL[kode]);
  return jenis === 'orang' ? tambahJumlah(t) : t;
}

/** Teks "Catatan:" sebuah tabel: catatan baris dari Lembar Kerja (kunci 'kode|baris') & rentang tren PDRB. */
function wCatatan(kode) {
  const isi = [];
  const ambil = awalan => Object.keys(CATATAN || {}).filter(k => k.indexOf(awalan + '|') === 0)
    .forEach(k => isi.push(wLabel(k.slice(awalan.length + 1)) + ': ' + CATATAN[k]));
  if (/^[345]\./.test(kode)) ambil(kode);
  if (kode === '4.C.1') ambil('elas');
  if (kode === '4.A.1' && typeof rentangBerlaku === 'function' && typeof asalLajuPdrb === 'function') {
    Object.keys(P.gpdrb || {}).forEach(lab => {
      if (RTK.isSkip(lab)) return;
      const asal = asalLajuPdrb(lab), rg = rentangBerlaku(lab);
      if (asal === 'tren' && rg) isi.push(wLabel(lab) + ': tren ' + rg.dari + '–' + rg.sampai + ' (diatur perencana)');
      else if (asal === 'manual') isi.push(wLabel(lab) + ': laju diubah perencana');
    });
  }
  return isi.length ? isi.join('; ') : '...';
}

/* ── Penyusun isi laporan ──────────────────────────────────────────── */
/** Isi dokumen: array potongan XML + daftar tabel (untuk Daftar Tabel). */
function wSusunIsi(daftarTabel) {
  const out = [];
  let orientasi = 'tegak';
  let pgNum = null;             // penomoran bagian berikutnya
  /** Akhiri bagian halaman sekarang (sectPr di paragraf terakhirnya). */
  const akhiriBagian = (o) => { out.push('<w:p><w:pPr>' + wSectPr(o || {}) + '</w:pPr></w:p>'); };
  const gantiOrientasi = baru => {
    if (baru === orientasi) return;
    akhiriBagian({ orient: orientasi, kaki: true, nomor: 'lanjut' });
    orientasi = baru;
  };

  /** "Catatan: …" lalu "Tabel X judul" lalu tabelnya (orientasi halaman mengikuti lebar tabel). */
  const tabel = (kode) => {
    const judul = W_JUDUL[kode];
    if (!judul) return;
    daftarTabel.push({ kode, judul });
    const jenis = wJenis(kode);
    const tampil = (kepala, badan, sesudah) => {
      const tata = wTata(kepala, badan);
      gantiOrientasi(tata.orient);
      out.push(wPar([['Catatan: ', { b: true }], [wCatatan(kode), { i: true, warna: '888888' }]], { spasi: [240, 60], tetap: true }));
      out.push(wPar([['Tabel ' + kode + ' ', { b: true, sz: 16 }], [judul, { sz: 16 }]], { rata: 'center', spasi: [60, 100], tetap: true }));
      out.push(wTabel(kepala, badan, tata));
      if (sesudah) out.push(sesudah);
      gantiOrientasi('tegak');
    };
    const kosong = pesan => tampil([['Uraian']], [{ sel: [pesan] }]);

    if (jenis === 'xtab') {                           // 4.E.1 / 4.F.1 = hasil Crosstab mesin (R18)
      const kar = (INDIKATOR.find(i => i.crosstabMode) || { kar: [] }).kar.find(k => k.proj === kode);
      let x = null;
      try { x = kar && typeof dataCrosstab === 'function' ? dataCrosstab(kar) : null; } catch (e) { x = null; }
      if (!x || x.galat || !x.x) { kosong('Tabel belum dapat disusun: ' + ((x && x.galat) || 'data crosstab tidak tersedia')); return; }
      const lu = kode === '4.F.1';
      // Lapangan usaha: kepala kolom memakai nomor sektor (nama lengkap di keterangan) supaya angka tetap terbaca.
      const namaKol = x.kolom.map((k, j) => lu ? String(j + 1) : wLabel(k.label));
      const badan = x.status.map((s, i) => ({ sel: [wLabel(s.label)].concat(x.x.sel[i].map(v => wAngka(v, 0)), [wAngka(x.x.jumlahBaris[i], 0)]) }));
      badan.push({ tebal: true, sel: ['JUMLAH'].concat(x.x.jumlahKolom.map(v => wAngka(v, 0)), [wAngka(x.x.jumlahKolom.reduce((a, b) => a + b, 0), 0)]) });
      tampil([['Uraian'].concat(namaKol, ['Jumlah'])], badan, lu ? wPar('Keterangan: ' + x.kolom.map((k, j) =>
        (j + 1) + ' = ' + String(k.label).replace(/^\s*\d+[.)]?\s*/, '').trim()).join('; ') + '.', { spasi: [60, 0], run: { sz: 14, i: true } }) : null);
      return;
    }

    if (jenis === 'dukung') {                         // Data Dukung: apa adanya dari berkas (kosong → "-")
      const t = C[kode] || EXCEL[kode];
      if (t && Array.isArray(t.rows)) {
        tampil([['Uraian'].concat((t.years || []).map(String))],
          t.rows.map(r => ({ tebal: !!r.isJumlah, sel: [wLabel(r.label)].concat((r.vals || []).map(wAngkaBebas)) })));
        return;
      }
      const g = ODD[kode] && ODD[kode].grid;
      if (Array.isArray(g) && g.length > 1) {
        // Baris 0 = tautan Daftar Isi & judul sheet; baris kepala sampai baris data pertama (diawali tahun/label data).
        const isiG = g.slice(1).filter(r => Array.isArray(r) && r.some(v => v != null && v !== ''));
        let nKep = 1;
        while (nKep < isiG.length - 1 && (isiG[nKep][0] == null || isiG[nKep][0] === '')) nKep++;
        const nKol = Math.max(...isiG.map(r => r.length));
        const kep = isiG.slice(0, nKep).map((r, ri) => {
          // Sel kepala kosong di kanan sel berisi digabung (gridSpan), kecuali di baris kepala terakhir.
          const sel = [];
          for (let j = 0; j < nKol; j++) {
            const v = r[j];
            if (ri < nKep - 1 && sel.length && (v == null || v === '') && j > 0) { sel[sel.length - 1].span++; continue; }
            sel.push({ t: v == null ? '' : String(v), span: 1 });
          }
          return sel;
        });
        tampil(kep, isiG.slice(nKep).map(r => ({ sel: Array.from({ length: nKol }, (_, j) => j === 0 ? (r[0] == null ? '' : String(r[0])) : wAngkaBebas(r[j])) })));
        return;
      }
      kosong('Tabel belum tersedia pada berkas sumber.');
      return;
    }

    const t = wTabelData(kode, jenis);
    if (!t || !t.rows.length) { kosong('Tabel belum tersedia pada berkas sumber.'); return; }
    const des = jenis === 'orang' ? 0 : 2;
    tampil([['Uraian'].concat(t.years.map(String))],
      t.rows.map(r => ({ tebal: r.isJumlah, sel: [wLabel(r.label)].concat(r.vals.map(v => wAngka(v, r.nilaiRp ? 0 : des))) })));
  };
  const tabelSeri = (awalan, dari, sampai) => { for (let i = dari; i <= sampai; i++) tabel(awalan + i); };
  const bab = (no, judul) => {
    out.push(wPar('BAB ' + no, { gaya: 'Heading1', rata: 'center', spasi: [0, 0], tetap: true }));
    out.push(wPar(judul.toUpperCase(), { gaya: 'Heading1', rata: 'center', spasi: [0, 400] }));
  };

  /* Sampul (tanpa nomor halaman) */
  out.push(wPar('', { spasi: [3000, 0] }));
  out.push(wPar('RENCANA TENAGA KERJA MAKRO', { rata: 'center', spasi: [0, 200], run: { b: true, sz: 28 } }));
  out.push(wPar(wDaerah().toUpperCase(), { rata: 'center', spasi: [0, 200], run: { b: true, sz: 24 } }));
  out.push(wPar('TAHUN ' + P.hA + ' – ' + P.pZ, { rata: 'center', run: { sz: 22 } }));
  akhiriBagian({ kaki: false });

  /* Halaman depan bernomor romawi (mulai ii) */
  out.push(wJudulDepan('SAMBUTAN')); out.push(wTitik());
  akhiriBagian({ kaki: true, nomor: 'romawi', mulai: 2 });
  out.push(wJudulDepan('KATA PENGANTAR')); out.push(wTitik());
  akhiriBagian({ kaki: true, nomor: 'romawi' });
  out.push(wJudulDepan('EXECUTIVE SUMMARY')); out.push(wTitik());
  akhiriBagian({ kaki: true, nomor: 'romawi' });
  out.push(wJudulDepan('DAFTAR ISI'));
  out.push('<!--DAFTAR_ISI-->');
  akhiriBagian({ kaki: true, nomor: 'romawi' });
  out.push(wJudulDepan('DAFTAR TABEL'));
  out.push('<!--DAFTAR_TABEL-->');
  akhiriBagian({ kaki: true, nomor: 'romawi' });

  /* BAB I — mulai halaman 1 */
  bab('I', 'Pendahuluan');
  ['A. Latar Belakang', 'B. Dasar Hukum', 'C. Tujuan', 'D. Metodologi', 'E. Sumber Data', 'F. Pengertian', 'G. Sistematika']
    .forEach(s => { out.push(wSub(s)); out.push(wTitik()); });
  akhiriBagian({ kaki: true, nomor: 'angka', mulai: 1 });

  /* BAB II — Kondisi (historis) */
  bab('II', 'Kondisi Ketenagakerjaan');
  out.push(wSub('A. Kondisi Ekonomi')); out.push(wTitik()); tabel('2.A.1'); tabel('2.A.2');
  out.push(wSub('B. Potensi Daerah')); out.push(wTitik()); tabel('2.B.1'); tabel('2.B.2');
  out.push(wSub('C. Penduduk Usia Kerja')); out.push(wTitik()); tabelSeri('2.C.', 1, 4);
  out.push(wSub('D. TPAK')); out.push(wTitik()); tabelSeri('2.D.', 1, 4);
  out.push(wSub('E. Angkatan Kerja')); out.push(wTitik()); tabelSeri('2.E.', 1, 4);
  out.push(wSub('F. Penduduk yang Bekerja')); out.push(wTitik()); tabelSeri('2.F.', 1, 8);
  out.push(wSub('G. Penganggur dan TPT')); out.push(wTitik()); tabelSeri('2.G.', 1, 8);
  out.push(wSub('H. Produktivitas')); out.push(wTitik()); tabel('2.H.1');
  out.push(wSub('I. Pelatihan')); out.push(wTitik()); tabel('2.I.1');
  out.push(wSub('J. Penempatan')); out.push(wTitik()); tabel('2.J.1');
  out.push(wSub('K. Hubungan Industrial & Jamsos')); out.push(wTitik()); tabel('2.K.1'); tabel('2.K.2');
  out.push(wSub('L. Pengawasan')); out.push(wTitik()); tabel('2.L.1');
  akhiriBagian({ kaki: true, nomor: 'angka' });

  /* BAB III — Persediaan */
  bab('III', 'Perkiraan Persediaan Tenaga Kerja');
  out.push(wSub('A. Perkiraan PUK')); out.push(wTitik()); tabelSeri('3.A.', 1, 4);
  out.push(wSub('B. Perkiraan TPAK')); out.push(wTitik()); tabelSeri('3.B.', 1, 4);
  out.push(wSub('C. Perkiraan Angkatan Kerja')); out.push(wTitik()); tabelSeri('3.C.', 1, 4);
  akhiriBagian({ kaki: true, nomor: 'angka' });

  /* BAB IV — Kebutuhan */
  bab('IV', 'Perkiraan Kebutuhan akan Tenaga Kerja');
  out.push(wSub('A. Perkiraan Perekonomian')); out.push(wTitik()); tabel('4.A.1'); tabel('4.A.2');
  out.push(wSub('B. Rencana Pengembangan Potensi Daerah')); out.push(wTitik()); tabel('4.B.1');
  out.push(wSub('C. Perkiraan Kesempatan Kerja')); out.push(wTitik()); tabelSeri('4.C.', 1, 8);
  out.push(wSub('D. Perkiraan Produktivitas')); out.push(wTitik()); tabel('4.D.1');
  out.push(wSub('E. Perkiraan Pelatihan')); out.push(wTitik()); tabel('4.E.1'); tabel('4.E.2');
  out.push(wSub('F. Perkiraan Penempatan')); out.push(wTitik()); tabel('4.F.1'); tabel('4.F.2');
  out.push(wSub('G. Perkiraan Hubungan Industrial & Jamsos')); out.push(wTitik()); tabel('4.G.1'); tabel('4.G.2');
  out.push(wSub('H. Perkiraan Pengawasan')); out.push(wTitik()); tabel('4.H.1');
  akhiriBagian({ kaki: true, nomor: 'angka' });

  /* BAB V — Keseimbangan */
  bab('V', 'Perkiraan Keseimbangan Persediaan dan Kebutuhan Tenaga Kerja');
  [['A', 'Golongan Umur'], ['B', 'Tingkat Pendidikan'], ['C', 'Jenis Kelamin'], ['D', 'Kabupaten/Kota']].forEach(([h, k]) => {
    out.push(wSub(h + '. ' + k)); out.push(wTitik()); tabel('5.' + h + '.1'); tabel('5.' + h + '.2');
  });
  akhiriBagian({ kaki: true, nomor: 'angka' });

  /* BAB VI, VII, Daftar Pustaka */
  bab('VI', 'Kebijakan, Strategi dan Program'); out.push(wTitik());
  akhiriBagian({ kaki: true, nomor: 'angka' });
  bab('VII', 'Penutup'); out.push(wTitik());
  akhiriBagian({ kaki: true, nomor: 'angka' });
  out.push(wJudulDepan('DAFTAR PUSTAKA')); out.push(wTitik());
  return { isi: out, bagianAkhir: { kaki: true, nomor: 'angka' } };
}

/** Daftar isi statis seperti contoh: judul + titik-titik ke kanan (nomor halaman lewat Update Field / TOC Word tidak dipakai). */
function wDaftarIsi() {
  const baris = (teks, inden) => '<w:p><w:pPr><w:tabs><w:tab w:val="right" w:leader="dot" w:pos="' + (W_LEBAR.tegak - 10) + '"/></w:tabs>' +
    '<w:spacing w:after="60"/>' + (inden ? '<w:ind w:left="284"/>' : '') + '</w:pPr>' + wRun(teks) + '<w:r><w:tab/></w:r></w:p>';
  const isi = [];
  ['COVER', 'SAMBUTAN', 'KATA PENGANTAR', 'EXECUTIVE SUMMARY', 'DAFTAR ISI', 'DAFTAR TABEL'].forEach(t => isi.push(baris(t)));
  const babs = [
    ['BAB I PENDAHULUAN', ['A. Latar Belakang', 'B. Dasar Hukum', 'C. Tujuan', 'D. Metodologi', 'E. Sumber Data', 'F. Pengertian', 'G. Sistematika']],
    ['BAB II KONDISI KETENAGAKERJAAN', ['A. Kondisi Ekonomi', 'B. Potensi Daerah', 'C. Penduduk Usia Kerja', 'D. TPAK', 'E. Angkatan Kerja',
      'F. Penduduk yang Bekerja', 'G. Penganggur dan TPT', 'H. Produktivitas', 'I. Pelatihan', 'J. Penempatan', 'K. Hubungan Industrial & Jamsos', 'L. Pengawasan']],
    ['BAB III PERKIRAAN PERSEDIAAN TENAGA KERJA', ['A. Perkiraan PUK', 'B. Perkiraan TPAK', 'C. Perkiraan Angkatan Kerja']],
    ['BAB IV PERKIRAAN KEBUTUHAN AKAN TENAGA KERJA', ['A. Perkiraan Perekonomian', 'B. Rencana Pengembangan Potensi Daerah', 'C. Perkiraan Kesempatan Kerja',
      'D. Perkiraan Produktivitas', 'E. Perkiraan Pelatihan', 'F. Perkiraan Penempatan', 'G. Perkiraan Hubungan Industrial & Jamsos', 'H. Perkiraan Pengawasan']],
    ['BAB V PERKIRAAN KESEIMBANGAN PERSEDIAAN DAN KEBUTUHAN TENAGA KERJA', ['A. Golongan Umur', 'B. Tingkat Pendidikan', 'C. Jenis Kelamin', 'D. Kabupaten/Kota']],
    ['BAB VI KEBIJAKAN, STRATEGI DAN PROGRAM', []],
    ['BAB VII PENUTUP', []]
  ];
  babs.forEach(([b, subs]) => { isi.push(baris(b)); subs.forEach(s => isi.push(baris(s, true))); });
  isi.push(baris('DAFTAR PUSTAKA'));
  return isi.join('');
}

/* ── Bagian kemasan .docx ──────────────────────────────────────────── */
/** sectPr sebuah bagian. o: { orient:'tegak'|'mendatar', kaki:boolean, nomor:'romawi'|'angka'|'lanjut', mulai } */
function wSectPr(o) {
  const tegak = (o.orient || 'tegak') !== 'mendatar';
  const fmt = o.nomor === 'romawi' ? ' w:fmt="lowerRoman"' : o.nomor === 'angka' ? ' w:fmt="decimal"' : '';
  return '<w:sectPr>' + (o.kaki ? '<w:footerReference w:type="default" r:id="rIdKaki"/>' : '') +
    '<w:pgSz w:w="' + (tegak ? W_HAL.w : W_HAL.h) + '" w:h="' + (tegak ? W_HAL.h : W_HAL.w) + '"' + (tegak ? '' : ' w:orient="landscape"') + '/>' +
    '<w:pgMar w:top="' + W_HAL.atas + '" w:right="' + W_HAL.kanan + '" w:bottom="' + W_HAL.bawah + '" w:left="' + W_HAL.kiri + '" w:header="708" w:footer="708" w:gutter="0"/>' +
    '<w:pgNumType' + fmt + (o.mulai ? ' w:start="' + o.mulai + '"' : '') + '/></w:sectPr>';
}

function wStyles() {
  return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' +
    '<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">' +
    '<w:docDefaults><w:rPrDefault><w:rPr>' + W_FONT + '<w:color w:val="000000"/><w:sz w:val="20"/><w:szCs w:val="20"/><w:lang w:val="id-ID"/></w:rPr></w:rPrDefault>' +
    '<w:pPrDefault><w:pPr><w:spacing w:after="0" w:line="240" w:lineRule="auto"/></w:pPr></w:pPrDefault></w:docDefaults>' +
    '<w:style w:type="paragraph" w:default="1" w:styleId="Normal"><w:name w:val="Normal"/><w:qFormat/></w:style>' +
    '<w:style w:type="paragraph" w:styleId="Heading1"><w:name w:val="heading 1"/><w:basedOn w:val="Normal"/><w:next w:val="Normal"/><w:qFormat/>' +
    '<w:pPr><w:keepNext/><w:spacing w:before="240" w:after="120"/><w:outlineLvl w:val="0"/></w:pPr>' +
    '<w:rPr><w:b/><w:bCs/><w:color w:val="000000"/><w:sz w:val="24"/><w:szCs w:val="24"/></w:rPr></w:style>' +
    '<w:style w:type="paragraph" w:styleId="Heading2"><w:name w:val="heading 2"/><w:basedOn w:val="Normal"/><w:next w:val="Normal"/><w:qFormat/>' +
    '<w:pPr><w:keepNext/><w:spacing w:before="180" w:after="100"/><w:outlineLvl w:val="1"/></w:pPr>' +
    '<w:rPr><w:b/><w:bCs/><w:color w:val="000000"/><w:sz w:val="20"/><w:szCs w:val="20"/></w:rPr></w:style>' +
    '</w:styles>';
}

function wKaki() {
  return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' +
    '<w:ftr xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:p><w:pPr><w:jc w:val="right"/></w:pPr>' +
    '<w:r><w:rPr>' + W_FONT + '<w:sz w:val="20"/></w:rPr><w:fldChar w:fldCharType="begin"/></w:r>' +
    '<w:r><w:rPr>' + W_FONT + '<w:sz w:val="20"/></w:rPr><w:instrText xml:space="preserve"> PAGE </w:instrText></w:r>' +
    '<w:r><w:rPr>' + W_FONT + '<w:sz w:val="20"/></w:rPr><w:fldChar w:fldCharType="separate"/></w:r>' +
    '<w:r><w:rPr>' + W_FONT + '<w:sz w:val="20"/></w:rPr><w:t>1</w:t></w:r>' +
    '<w:r><w:rPr>' + W_FONT + '<w:sz w:val="20"/></w:rPr><w:fldChar w:fldCharType="end"/></w:r></w:p></w:ftr>';
}

/** Susun berkas .docx (JSZip) dari keadaan mesin sekarang. */
async function susunLaporanWord() {
  if (typeof JSZip === 'undefined') throw new Error('Pustaka JSZip tidak termuat (periksa koneksi internet).');
  const daftarTabel = [];
  const { isi, bagianAkhir } = wSusunIsi(daftarTabel);
  const dt = daftarTabel.map(t => wPar([['Tabel ' + t.kode + '  ', { b: true, sz: 16 }], [t.judul, { sz: 16 }]], { spasi: [0, 100] })).join('');
  const badan = isi.join('').replace('<!--DAFTAR_ISI-->', wDaftarIsi()).replace('<!--DAFTAR_TABEL-->', dt);
  const dokumen = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' +
    '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" ' +
    'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><w:body>' + badan + wSectPr(bagianAkhir) + '</w:body></w:document>';
  const zip = new JSZip();
  zip.file('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' +
    '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">' +
    '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>' +
    '<Default Extension="xml" ContentType="application/xml"/>' +
    '<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>' +
    '<Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>' +
    '<Override PartName="/word/settings.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.settings+xml"/>' +
    '<Override PartName="/word/footer1.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.footer+xml"/>' +
    '<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>' +
    '</Types>');
  zip.file('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' +
    '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' +
    '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>' +
    '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>' +
    '</Relationships>');
  zip.file('word/_rels/document.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' +
    '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' +
    '<Relationship Id="rIdGaya" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>' +
    '<Relationship Id="rIdSetel" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/settings" Target="settings.xml"/>' +
    '<Relationship Id="rIdKaki" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/footer" Target="footer1.xml"/>' +
    '</Relationships>');
  zip.file('word/document.xml', dokumen);
  zip.file('word/styles.xml', wStyles());
  zip.file('word/settings.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' +
    '<w:settings xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">' +
    '<w:defaultTabStop w:val="720"/><w:decimalSymbol w:val=","/><w:listSeparator w:val=";"/></w:settings>');
  zip.file('word/footer1.xml', wKaki());
  const kini = new Date().toISOString().replace(/\.\d+Z$/, 'Z');
  zip.file('docProps/core.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' +
    '<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/" ' +
    'xmlns:dcterms="http://purl.org/dc/terms/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">' +
    '<dc:title>' + wEsc('Rencana Tenaga Kerja Makro ' + wDaerah() + ' Tahun ' + P.hA + ' – ' + P.pZ) + '</dc:title>' +
    '<dc:creator>Mesin Hitung RTK Makro</dc:creator>' +
    '<dcterms:created xsi:type="dcterms:W3CDTF">' + kini + '</dcterms:created><dcterms:modified xsi:type="dcterms:W3CDTF">' + kini + '</dcterms:modified>' +
    '</cp:coreProperties>');
  return { zip, nTabel: daftarTabel.length };
}

/** Tombol "Unduh Word" di Langkah 4. */
async function unduhLaporanWord() {
  if (!SIAP) {
    notify('bad', 'Belum ada data untuk diunduh', 'Masukkan berkas Excel lalu tekan <b>Hitung</b> terlebih dahulu.');
    return;
  }
  if (BERKAS && !BERKAS.diterapkan) {
    notify('warn', 'Hasil belum diperbarui',
      'Ada berkas atau parameter baru yang belum dihitung. Tekan <b>Hitung</b> di Langkah 2 — Unggah Data dulu supaya laporan memakai angka terbaru.');
    return;
  }
  try {
    const { zip, nTabel } = await susunLaporanWord();
    const blob = await zip.generateAsync({ type: 'blob', mimeType: W_MIME, compression: 'DEFLATE' });
    const daerah = typeof slugNama === 'function' ? slugNama(P.daerah) : '';
    simpanBerkas(blob, 'RTK_' + (daerah || 'Makro') + '.docx');
    notify('ok', 'Laporan Word diunduh',
      'Laporan Rencana Tenaga Kerja Makro sudah tersimpan. Lengkapi bagian yang bertanda "..." sebelum digunakan.');
  } catch (err) {
    notify('bad', 'Laporan Word tidak bisa diunduh', esc(String(err && err.message || err)));
  }
}
