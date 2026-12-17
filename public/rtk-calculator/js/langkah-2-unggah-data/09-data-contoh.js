/* ═══ js/langkah-2-unggah-data/09-data-contoh.js — Data contoh (dipakai uji otomatis)
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/02-unduh-data-data-contoh.js ═══ */
'use strict';

/* ── Data contoh bawaan ───────────────────────────────────────────── */
/**
 * Data contoh Kota AAAA sebagai "berkas" yang menunggu Hitung, sama seperti berkas
 * unggahan: terapkan() hanya memasang data, rumusnya dijalankan oleh jalankanHitung().
 */
function berkasContoh() {
  const D = window.RTK_KALTARA;
  if (!D) return null;
  const nTabel = Object.keys(D.normal).filter(k => k.startsWith('2.')).length;
  const rawContoh = {}, excelContoh = {};
  Object.keys(D.normal).forEach(k => {
    if (k.startsWith('2.')) rawContoh[k] = D.normal[k];
    excelContoh[k] = D.normal[k];
  });
  Object.keys(D.hasil || {}).forEach(k => { excelContoh[k] = D.hasil[k]; });
  const parContoh = deteksiParameter(rawContoh, excelContoh);
  return {
    nama: 'Data contoh bawaan — Kota AAAA',
    sumber: 'contoh',
    diterapkan: false,
    daerah: 'Kota AAAA',   // Satu nama di semua tempat (kartu berkas, Nama daerah, Unduh Hasil); isi data tetap
    nTabel: nTabel,
    hA: parContoh.hA, hZ: parContoh.hZ, pA: parContoh.pA, pZ: parContoh.pZ,
    param: { hA: parContoh.hA, hZ: parContoh.hZ, pA: parContoh.pA,
             pZ: parContoh.pZ, thDasar: parContoh.thDasar },
    pilihanTahun: parContoh.pilihanTahun,
    target: targetDariDeret(D.target, D.pA),
    adaAdj: true, adaTarget: true,
    peringatan: ['Ini data contoh untuk mencoba mesin, bukan data daerah Anda. ' +
                 'Untuk perhitungan sungguhan, masukkan berkas Excel Anda sendiri.'],
    terapkan: function () {
      RAW = {}; ODD = {}; EXCEL = {}; LEMBAR_ASLI = {};
      PELATIHAN = JSON.parse(JSON.stringify(D.pelatihan || []));
      Object.keys(D.normal).forEach(k => {
        const s = D.normal[k];
        const salin = { title: s.title, rowLabel: s.rowLabel, years: s.years.slice(),
                        rows: s.rows.map(r => ({ label: r.label, vals: r.vals.slice() })) };
        if (k.startsWith('2.')) RAW[k] = salin;
        EXCEL[k] = salin;
      });
      Object.keys(D.hasil || {}).forEach(k => {
        EXCEL[k] = { title: (D.normal[k] && D.normal[k].title) || k,
                     rowLabel: (D.normal[k] && D.normal[k].rowLabel) || '',
                     years: D.hasil[k].years.slice(),
                     rows: D.hasil[k].rows.map(r => ({ label: r.label, vals: r.vals.slice() })) };
      });
      ODD = D.odd;

      P = {
        daerah: 'Kota AAAA',   // Satu nama di semua tempat (kartu berkas, Nama daerah, Unduh Hasil); isi data tetap
        thDasar: BERKAS.param.thDasar, hA: BERKAS.param.hA, hZ: BERKAS.param.hZ,
        pA: BERKAS.param.pA, pZ: BERKAS.param.pZ,
        satuan: 'orang', desOrang: 0, desPersen: 2,
        laju: {}, elas: {}, gpdrb: {}
      };
      pasangDaerah(BERKAS.daerah || 'Kota AAAA');
      // Target disejajarkan menurut tahun supaya tetap tepat bila rentang proyeksi diubah.
      // Sumbernya BERKAS.target (menurut tahun). Target hanya diubah lewat sheet Target di Excel.
      if (!BERKAS.target) BERKAS.target = targetDariDeret(D.target, D.pA);
      TARGET = susunTarget(BERKAS.target, P.pA, P.pZ);

      // Laju bawaan = R05, lalu ditimpa oleh sheet adj bila ada
      const nK = P.pZ - P.pA + 1;
      RTK.PUK_KAR.concat(RTK.TPAK_KAR).forEach(([proj, hist]) => {
        P.laju[proj] = RTK.lajuBawaan(RTK.irisHistoris(RAW[hist], P.hA, P.hZ), P.hA, P.hZ, nK);
      });
      RTK.KK_KAR.slice(1).forEach(([proj, hist]) => {
        P.laju[proj] = RTK.lajuBawaan(RTK.irisHistoris(RAW[hist], P.hA, P.hZ), P.hA, P.hZ, nK);
      });

      Object.keys(D.adj).forEach(kodeHist => {
        const proj = { '2.C.1': '3.A.1', '2.C.2': '3.A.2', '2.C.3': '3.A.3', '2.C.4': '3.A.4',
                       '2.D.1': '3.B.1', '2.D.2': '3.B.2', '2.D.3': '3.B.3', '2.D.4': '3.B.4' }[kodeHist];
        if (!proj || !RAW[kodeHist]) return;
        const baris = RAW[kodeHist].rows.filter(r => !RTK.isSkip(r.label));
        D.adj[kodeHist].forEach((vals, i) => {
          if (baris[i]) P.laju[proj][baris[i].label] = sejajarkanDeret(vals, D.pA, P.pA, P.pZ);
        });
      });

      Object.keys(D.kkLaju).forEach(kode => {
        P.laju[kode] = P.laju[kode] || {};
        D.kkLaju[kode].forEach(r => { P.laju[kode][r.label] = sejajarkanDeret(r.vals, D.pA, P.pA, P.pZ); });
      });

      // Laju PDRB & elastisitas data contoh dibaca dari berkas KUNCI Kota AAAA (extract_data_kota_aaaa.py):
      // laju PDRB = sheet 'PDRB' (rumus Excel dari proyeksi nilai PDRB), elastisitas = sheet 'Kebutuhan'
      // kolom J–N (angka isian, bukan rumus). Nama kunci `recovered` di data.js hanya nama lama;
      // isinya TIDAK dihitung balik dari 4.C.1 (sudah diperiksa pada berkas KUNCI asli).
      ASAL_ISIAN = asalKosong();
      D.gpdrb.forEach(r => { P.gpdrb[r.label] = sejajarkanDeret(r.vals, D.pA, P.pA, P.pZ); ASAL_ISIAN.gpdrb[r.label] = 'isian'; });
      D.elas.recovered.forEach(r => { P.elas[r.label] = sejajarkanDeret(r.vals, D.pA, P.pA, P.pZ); ASAL_ISIAN.elas[r.label] = 'isian'; });
      ASAL_ISIAN.kode = { gpdrb: 'sheet PDRB berkas KUNCI', elas: 'sheet Kebutuhan berkas KUNCI' };
      isiBaselineHistoris();
    }
  };
}

/** Masukkan data contoh ke antrean — tetap harus ditekan Hitung sesudahnya. */
function pakaiContoh() {
  const b = berkasContoh();
  if (!b) {
    notify('bad', 'Data contoh tidak tersedia', 'Berkas <code>data.js</code> tidak termuat di halaman ini.');
    return;
  }
  BERKAS = b;
  idbBerkas('hapus');
  notify('ok', 'Data contoh dimasukkan — belum dihitung',
    `${b.nTabel} tabel historis · historis ${b.hA}–${b.hZ} · proyeksi ${b.pA}–${b.pZ}.<br>` +
    'Tekan <b>Hitung</b> untuk menjalankan rumus atas data ini.');
  render();
}
