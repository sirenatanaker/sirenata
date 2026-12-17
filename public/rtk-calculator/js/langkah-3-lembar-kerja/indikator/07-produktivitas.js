/* ═══ js/langkah-3-lembar-kerja/indikator/07-produktivitas.js — 11 berkas isi indikator (pindah utuh)
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/indikator/07-produktivitas.js ═══ */
'use strict';

/* Indikator 7 — isi dipindah dari app/01-umum-dasar.js (daftar INDIKATOR) tanpa diubah. */
const IND_PRODUKTIVITAS =
  { no: 7, id: 'prod', label: 'Produktivitas', judul: 'Produktivitas Tenaga Kerja Bruto', warna: '#4B58A8', turunan: true,
    // Produktivitas dibagi 2 subbab seperti PDRB, tanpa tabel baru. Pembagiannya
    // mengikuti sheet template & bab Word: 2.H.1 (BAB II H. Produktivitas) · 4.D.1 (BAB IV D. Perkiraan Produktivitas).
    //   tampil = blok yang ditampilkan subbab itu ('hist' = Input Data saja, 'proj' = Proyeksi saja).
    //   Hasil Proyeksi tetap satu tabel "Lapangan Usaha" (labelHasil; subbab 'proj' dilewati di pasanganHasil).
    kar: [
      { id: 'lu', label: 'Produktivitas', labelHasil: 'Lapangan Usaha', hist: '2.H.1', proj: '4.D.1', tampil: 'hist' },
      { id: 'proj', label: 'Perkiraan Produktivitas', hist: '2.H.1', proj: '4.D.1', tampil: 'proj' }
    ] };
