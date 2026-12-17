/* ═══ js/langkah-3-lembar-kerja/indikator/03-ak.js — 11 berkas isi indikator (pindah utuh)
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/indikator/03-ak.js ═══ */
'use strict';

/* Indikator 3 — isi dipindah dari app/01-umum-dasar.js (daftar INDIKATOR) tanpa diubah. */
const IND_AK =
  { no: 3, id: 'ak', label: 'AK', judul: 'Angkatan Kerja', warna: '#0E7C8C', turunan: true,
    kar: [
      { id: 'umur',  label: 'Golongan Umur',   hist: '2.E.1', proj: '3.C.1', pengendali: true },
      { id: 'didik', label: 'Tingkat Pendidikan', hist: '2.E.2', proj: '3.C.2' },
      { id: 'jk',    label: 'Jenis Kelamin',   hist: '2.E.3', proj: '3.C.3' },
      { id: 'kab',   label: 'Kabupaten/Kota',  hist: '2.E.4', proj: '3.C.4' }
    ] };
