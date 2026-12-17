/* ═══ js/langkah-3-lembar-kerja/indikator/02-tpak.js — 11 berkas isi indikator (pindah utuh)
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/indikator/02-tpak.js ═══ */
'use strict';

/* Indikator 2 — isi dipindah dari app/01-umum-dasar.js (daftar INDIKATOR) tanpa diubah. */
const IND_TPAK =
  { no: 2, id: 'tpak', label: 'TPAK', judul: 'Tingkat Partisipasi Angkatan Kerja', warna: '#6B4FA8', persen: true,
    kar: [
      { id: 'umur',  label: 'Golongan Umur',   hist: '2.D.1', proj: '3.B.1', pengendali: true },
      { id: 'didik', label: 'Tingkat Pendidikan', hist: '2.D.2', proj: '3.B.2' },
      { id: 'jk',    label: 'Jenis Kelamin',   hist: '2.D.3', proj: '3.B.3' },
      { id: 'kab',   label: 'Kabupaten/Kota',  hist: '2.D.4', proj: '3.B.4' }
    ] };
