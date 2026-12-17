/* ═══ js/langkah-3-lembar-kerja/indikator/01-puk.js — 11 berkas isi indikator (pindah utuh)
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/indikator/01-puk.js ═══ */
'use strict';

/* Indikator 1 — isi dipindah dari app/01-umum-dasar.js (daftar INDIKATOR) tanpa diubah. */
const IND_PUK =
  { no: 1, id: 'puk', label: 'PUK', judul: 'Penduduk Usia Kerja', warna: '#2F6FB3',
    kar: [
      { id: 'umur',  label: 'Golongan Umur',   hist: '2.C.1', proj: '3.A.1', pengendali: true },
      { id: 'didik', label: 'Tingkat Pendidikan', hist: '2.C.2', proj: '3.A.2' },
      { id: 'jk',    label: 'Jenis Kelamin',   hist: '2.C.3', proj: '3.A.3' },
      { id: 'kab',   label: 'Kabupaten/Kota',  hist: '2.C.4', proj: '3.A.4' }
    ] };
