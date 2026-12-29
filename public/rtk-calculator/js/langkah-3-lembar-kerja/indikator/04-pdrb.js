/* ═══ js/langkah-3-lembar-kerja/indikator/04-pdrb.js ═══ */
'use strict';

const IND_PDRB =
  { no: 4, id: 'pdrb', label: 'PDRB', judul: 'Produk Domestik Regional Bruto', warna: '#B07A16', pdrbMode: true,
    // PDRB dibagi 2 subbab seperti indikator lain.
    //   Nilai PDRB  = isian laju, nilai historis, nilai proyeksi 4.A.2, Rentang Tren (tempat mengisi).
    //   Laju Pertumbuhan PDRB = laju historis & laju proyeksi 4.A.1 (tampilan saja, tanpa isian).
    //   labelHasil menjaga judul kelompok PDRB di Hasil Proyeksi tetap "Lapangan Usaha".
    kar: [
      { id: 'lu', label: 'Nilai PDRB', labelHasil: 'Lapangan Usaha', hist: '2.A.1', proj: '4.A.2', pengendali: true },
      { id: 'laju', label: 'Laju Pertumbuhan PDRB', hist: null, proj: '4.A.1', lajuPdrb: true }
    ] };
