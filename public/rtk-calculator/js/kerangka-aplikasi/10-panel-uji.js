/* ═══ js/kerangka-aplikasi/10-panel-uji.js — Panel Uji
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/16-umum-panel-uji.js ═══ */
'use strict';

/* ── Panel: Uji ───────────────────────────────────────────────────── */
function panelUji() {
  const w = el('div', 'panel');
  w.appendChild(el('h2', null, 'Uji konsistensi & kecocokan Excel'));
  w.appendChild(el('p', 'lede', 'Dua lapis pemeriksaan berjalan atas hasil hitung yang sedang tampil. Lapis pertama adalah identitas ' +
    'yang harus benar apa pun datanya. Lapis kedua mengadu tiap tabel dengan angka Excel dari berkas ' +
    'sumber.'));

  const cek = RTK.cekKonsistensi(C);
  const lulus = cek.filter(c => c.lulus).length;

  const sum = el('div', 'usum');
  const mkStat = (n, tot, lab, ok) => {
    const d = el('div', 'ucell');
    const v = el('div', 'unum' + (ok ? '' : ' is-bad'));
    v.appendChild(document.createTextNode(String(n)));
    const s = el('span', 'uslash', '/' + tot); v.appendChild(s);
    d.appendChild(v); d.appendChild(el('div', 'ulabel', lab));
    return d;
  };
  sum.appendChild(mkStat(lulus, cek.length, 'Cek konsistensi lulus', lulus === cek.length));

  const banding = RTK.bandingExcel(C, EXCEL, P.pA, P.pZ);
  const cocok = banding.filter(b => b.cocok).length;
  sum.appendChild(mkStat(cocok, banding.length, 'Tabel cocok dengan Excel', cocok === banding.length));
  const selMaks = banding.reduce((m, b) => Math.max(m, b.worst), 0);
  const d3 = el('div', 'ucell');
  d3.appendChild(el('div', 'unum2', selMaks < 1e-6 ? '< 10⁻⁶' : selMaks.toExponential(1).replace('.', ',')));
  d3.appendChild(el('div', 'ulabel', 'Selisih terbesar terhadap Excel'));
  sum.appendChild(d3);

  const audit = auditKelengkapanLapor();
  // Daerah kab/kota: tabel menurut Kabupaten/Kota tidak ikut dihitung (tidak relevan).
  const nKar = INDIKATOR.reduce((n, i) => n + karMasukan(i).filter(k => !(daerahKabKota() && k.id === 'kab')).length, 0);
  sum.appendChild(mkStat(nKar - audit.length, nKar, 'Tabel sumber berisi data', !audit.length));
  w.appendChild(sum);

  w.appendChild(el('h3', null, 'Cek konsistensi wajib'));
  const sc1 = el('div', 'tscroll');
  const t1 = el('table');
  const th1 = el('thead'), tr1 = el('tr');
  ['#', 'Identitas', 'Toleransi', 'Selisih maks', 'Hasil'].forEach((h, i) =>
    tr1.appendChild(el('th', i === 1 ? 'c-lab' : 'c-num', h)));
  th1.appendChild(tr1); t1.appendChild(th1);
  const tb1 = el('tbody');
  cek.forEach(c => {
    const r = el('tr');
    r.appendChild(el('td', 'c-num', String(c.no)));
    const lab = el('td', 'c-lab');
    lab.appendChild(el('div', null, c.nama));
    if (c.cat) lab.appendChild(el('div', 'c-sub', c.cat));
    r.appendChild(lab);
    r.appendChild(el('td', 'c-num c-mono', c.tol >= 1 ? String(c.tol) : c.tol.toExponential(0)));
    r.appendChild(el('td', 'c-num c-mono', c.w === 0 ? '0' : c.w.toExponential(1).replace('.', ',')));
    const v = el('td', 'c-num');
    const dilewati = c.lulus && /dilewati/.test(c.cat || '');
    v.appendChild(el('span', 'pil ' + (!c.lulus ? 'pil-bad' : dilewati ? 'pil-warn' : 'pil-ok'),
      !c.lulus ? 'gagal' : dilewati ? 'lulus sebagian' : 'lulus'));
    r.appendChild(v);
    tb1.appendChild(r);
  });
  t1.appendChild(tb1); sc1.appendChild(t1); w.appendChild(sc1);
  w.appendChild(el('p', 'tcap', 'Cek 11 — Sakernas Agustus konsisten, tidak dicampur Februari — tidak dapat diuji dari isi berkas dan ' +
    'harus dipastikan saat menyusun data.'));

  w.appendChild(el('h3', null, 'Kelengkapan tabel sumber'));
  if (!audit.length) {
    const ok = el('div', 'note');
    ok.appendChild(el('p', null,
      `Seluruh ${nKar} tabel historis yang dipakai proyeksi berisi angka. Tidak ada karakteristik ` +
      'yang dilewati diam-diam oleh cek konsistensi.'));
    w.appendChild(ok);
  } else {
    const nt = el('div', 'note is-warn');
    nt.appendChild(el('p', null,
      `${ringkasKelengkapan(audit)}. Cek konsistensi melewati karakteristik yang tidak punya baris ` +
      'sama sekali, jadi tabel yang hilang bisa lolos tanpa terlihat. Daftar di bawah menutup celah itu.'));
    w.appendChild(nt);
    const sc0 = el('div', 'tscroll');
    const t0 = el('table');
    const th0 = el('thead'), tr0 = el('tr');
    ['Indikator', 'Karakteristik', 'Tabel historis', 'Tabel hasil', 'Keadaan'].forEach((h, i) =>
      tr0.appendChild(el('th', i < 2 ? 'c-lab' : 'c-num', h)));
    th0.appendChild(tr0); t0.appendChild(th0);
    const tb0 = el('tbody');
    audit.forEach(a => {
      const r = el('tr');
      r.appendChild(el('td', 'c-lab', a.ind));
      r.appendChild(el('td', 'c-lab', a.kar));
      r.appendChild(el('td', 'c-num c-mono', a.hist));
      r.appendChild(el('td', 'c-num c-mono', a.proj));
      const v = el('td', 'c-num');
      v.appendChild(el('span', 'pil pil-warn',
        a.status === 'hilang' ? 'tabel tidak ada' : `kosong · ${a.nBaris} baris`));
      r.appendChild(v);
      tb0.appendChild(r);
    });
    t0.appendChild(tb0); sc0.appendChild(t0); w.appendChild(sc0);
    w.appendChild(el('p', 'tcap',
      '"Tabel tidak ada" berarti sheet-nya tidak ditemukan di berkas — cek konsistensi melewatinya, ' +
      'sehingga statusnya bisa terbaca lulus. "Kosong" berarti barisnya ada tapi seluruh angkanya nihil ' +
      '— ini yang membuat cek konsistensi gagal. Daftar ini memberi tahu, bukan memvonis: pada berkas ' +
      'satu kota, rincian Kabupaten/Kota memang tidak ada dan itu wajar. Yang penting ketiadaannya ' +
      'terlihat, bukan lewat tanpa disadari.'));
  }

  w.appendChild(el('h3', null, 'Kecocokan dengan angka Excel'));
  const sc2 = el('div', 'tscroll');
  const t2 = el('table');
  const th2 = el('thead'), tr2 = el('tr');
  ['Kode', 'Sel diuji', 'Selisih maks', 'Hasil'].forEach((h, i) =>
    tr2.appendChild(el('th', i === 0 ? 'c-lab' : 'c-num', h)));
  th2.appendChild(tr2); t2.appendChild(th2);
  const tb2 = el('tbody');
  banding.forEach(b => {
    const r = el('tr');
    r.appendChild(el('td', 'c-lab c-mono', b.kode));
    r.appendChild(el('td', 'c-num', String(b.n)));
    r.appendChild(el('td', 'c-num c-mono', b.worst === 0 ? '0' : b.worst.toExponential(1).replace('.', ',')));
    const v = el('td', 'c-num');
    v.appendChild(el('span', 'pil ' + (b.cocok ? 'pil-ok' : 'pil-warn'), b.cocok ? 'cocok' : 'beda'));
    r.appendChild(v);
    tb2.appendChild(r);
  });
  t2.appendChild(tb2); sc2.appendChild(t2); w.appendChild(sc2);
  w.appendChild(el('p', 'tcap', 'Tabel yang ditandai “beda” berarti hasil hitung menyimpang dari angka pada berkas sumber. Wajar bila ' +
    'kolom isian sudah diubah tangan atau goal seek sudah dijalankan — yang diadu adalah hitungan saat ' +
    'ini dengan angka Excel apa adanya.'));

  const dariContoh = !!(BERKAS && BERKAS.sumber === 'contoh' && BERKAS.diterapkan);
  const tb = (dariContoh && window.RTK_KALTARA && window.RTK_KALTARA.takBanding) || {};
  const takAda = Object.keys(tb).filter(k => !/dipadankan menurut urutan/.test(String(tb[k][0])));
  if (takAda.length) {
    const n = el('div', 'note');
    n.innerHTML = '<b>Tidak dapat dibandingkan.</b> ' +
      takAda.map(k => '<code>' + k + '</code>').join(' ') +
      ' — daftar barisnya berbeda antara berkas historis dan workbook rujukan, jadi tidak ada pasangan baris untuk diadu. ' +
      'Pada data Kaltara ini terjadi pada tabel jabatan: berkas historis memakai sembilan golongan KBJI, sedangkan workbook memakai tujuh golongan lama. ' +
      'Hitungannya tetap berjalan; yang tidak tersedia hanya pembandingnya.';
    w.appendChild(n);
  }

  const catatan = dariContoh && window.RTK_KALTARA && window.RTK_KALTARA.catatanUji;
  if (catatan) {
    const n2 = el('div', 'note');
    n2.innerHTML = catatan;
    w.appendChild(n2);
  }

  return w;
}
