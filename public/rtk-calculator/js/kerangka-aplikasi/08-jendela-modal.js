/* ═══ js/kerangka-aplikasi/08-jendela-modal.js — Pembagi jendela modal (memanggil jendela milik tiap langkah)
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/11-unduh-data-panduan-bps.js ═══ */
'use strict';

/* — Panduan mendapatkan data PDRB di BPS dan Pusdatik —
   Banyak ASN daerah belum paham asal data RTK Makro. Sebelum mengunduh template, pengguna diarahkan mengambil
   data awal: PDRB dari bps.go.id (langkah 1–7), data Sakernas & lainnya dari Pusdatik (langkah 8, masukan mentor
   15 Des), lalu mengisinya ke sheet WAJIB template (langkah 9).
 Gambar beranotasi ada di folder panduan-bps/ (dibuat dari tangkapan layar situs BPS, 10 Des 2026). */

/** Jendela Paste: kotak tempel, status & pratinjau langsung, lalu Terapkan (atau Ctrl+Enter). */
function jendelaModal() {
  if (!MODAL) return null;
  if (MODAL.jenis === 'bps') return jendelaPanduanBps();
  if (MODAL.jenis === 'tren') return jendelaTren();
  if (MODAL.jenis === 'isiBerkas') return jendelaIsiBerkas();
  if (MODAL.jenis === 'berkasDitolak') return jendelaBerkasDitolak();   // 17 Des: pesan berkas ditolak
  if (MODAL.jenis === 'tempelTarget') return jendelaTempelTarget();
  const ind = INDIKATOR.find(i => i.id === MODAL.ind);
  const kar = ind && ind.kar.find(k => k.id === MODAL.kar);
  const tutupModal = () => { MODAL = null; render(); };
  const latar = el('div', 'modal-latar');
  latar.onclick = e => { if (e && e.target === latar) tutupModal(); };
  const m = el('div', 'modal modal-' + MODAL.jenis);
  m.setAttribute('role', 'dialog');
  m.setAttribute('aria-modal', 'true');
  const sebutan = ind && kar ? sebutanIsian(ind, kar) : 'Laju';
  const labs = ind && kar ? labelIsian(ind, kar) : [];
  const py = tahunProyeksi();

  const kep = el('div', 'modal-h');
  kep.appendChild(ikonSvg('modal-ic', MODAL.jenis === 'salin' ? SVG_IKON.salin : SVG_IKON.papan));
  kep.appendChild(el('div', 'modal-j', MODAL.judul || (MODAL.jenis === 'salin'
    ? 'Salin ' + sebutan + ' ke Excel' : 'Paste ' + sebutan + ' dari Excel')));
  if (MODAL.jenis === 'tempel' && pustakaTur()) {
    const bp = el('button', 'modal-panduan', 'Panduan');
    bp.type = 'button';
    bp.title = 'Putar panduan jendela Paste';
    bp.onclick = () => mulaiTur('tempel');
    kep.appendChild(bp);
  }
  const x = el('button', 'modal-x', '×');
  x.type = 'button';
  x.setAttribute('aria-label', 'Tutup');
  x.onclick = tutupModal;
  kep.appendChild(x);
  m.appendChild(kep);

  const ta = el('textarea', 'modal-ta');
  ta.id = 'modalTa';
  ta.value = MODAL.teks || '';
  ta.rows = 7;
  ta.spellcheck = false;
  const bar = el('div', 'modal-bar');
  const batal = el('button', 'btn btn-ghost', MODAL.jenis === 'salin' ? 'Tutup' : 'Batal');
  batal.type = 'button';
  batal.onclick = tutupModal;

  if (MODAL.jenis === 'salin') {
    const p = el('p', 'modal-p');
    p.innerHTML = 'Browser tidak mengizinkan penyalinan otomatis. Teks di bawah sudah terpilih — tekan ' +
      '<kbd>Ctrl</kbd> + <kbd>C</kbd>, lalu tempel di Excel.';
    m.appendChild(p);
    m.appendChild(el('div', 'modal-meta', MODAL.meta || (labs.length + ' baris × ' + py.length + ' kolom · ' +
      'Kolom: ' + py.join(', '))));
    ta.readOnly = true;
    ta.onfocus = () => { if (typeof ta.select === 'function') ta.select(); };
    m.appendChild(ta);
    bar.appendChild(batal);
    m.appendChild(bar);
    latar.appendChild(m);
    return latar;
  }

  // ── Paste ──
  const p = el('p', 'modal-p');
  p.innerHTML = 'Salin <b>' + labs.length + ' baris × ' + py.length + ' kolom</b> nilai ' +
    sebutan.toLowerCase() + ' dari Excel <i>(tanpa header, tanpa tanda %)</i>, lalu paste di kotak di bawah.';
  m.appendChild(p);
  const contohLab = labs.slice(0, 3).map(l => pecahLabel(l).nama).join(', ') +
    (labs.length > 3 ? ', …(' + labs.length + ')' : '');
  m.appendChild(el('div', 'modal-meta', 'Baris: ' + contohLab + '  |  Kolom: ' + py.join(', ')));
  ta.placeholder = 'Paste data dari Excel di sini (Ctrl+V)…';
  ta.rows = 3;
  ta.className += ' is-tempel';
  m.appendChild(ta);

  const status = el('div', 'modal-status');
  status.setAttribute('aria-live', 'polite');
  m.appendChild(status);
  const pratinjau = el('div', 'modal-pratinjau');
  m.appendChild(pratinjau);

  const ok = el('button', 'btn btn-ok', '✓ Terapkan');
  ok.type = 'button';
  ok.title = 'Pasang angka di tabel ke isian lalu hitung ulang (Ctrl+Enter)';

  // Tabel isian: baris × tahun, berlabel. Sel kosong = nilai lama tidak berubah
  // (nilai lama tampil samar sebagai petunjuk). Menempel di kotak di atas mengisi
  // tabel ini; angka bisa diubah langsung per sel tanpa mencarinya di teks tempelan.
  const n = labs.length, nK = py.length;
  if (!MODAL.grid) MODAL.grid = labs.map(() => new Array(nK).fill(null));
  const bucket = ind && kar ? bucketLaju(ind, kar) : {};
  const sel = labs.map(() => []);
  const salah = new Set();
  // Tampil ringkas (4 desimal) seperti tabel isian; nilai lengkap saat sel diklik.
  const isiSel = (inp, v, lengkap) => {
    inp.value = !RTK.isNum(v) ? '' : lengkap ? String(v).replace('.', ',') : fmtLaju(v, 4);
    inp.className = 'tempel-sel' + (RTK.isNum(v) ? ' is-isi' : '');
  };
  const terapkan = () => { if (ind && kar && !ok.disabled) terapkanTempel(ind, kar, MODAL.grid); };
  ok.onclick = terapkan;

  // Status: dari bentuk tempelan bila baru ditempel; sesudah sel diubah manual, dari isi tabel.
  const tulisStatus = (jenis, pesan) => {
    status.className = 'modal-status is-' + jenis;
    status.innerHTML = '<span class="modal-status-ic">' +
      ({ ok: '✓', warn: '!', bad: '✕', kosong: '…' })[jenis] + '</span><span>' + pesan + '</span>';
  };
  const perbaruiStatus = ringkas => {
    const nIsi = MODAL.grid.reduce((a, r) => a + r.filter(RTK.isNum).length, 0);
    if (salah.size) tulisStatus('bad', '<b>' + salah.size + ' sel</b> bukan angka (ditandai merah) — perbaiki dulu sebelum Terapkan.');
    else if (ringkas && !MODAL.manual) tulisStatus(ringkas.jenis, ringkas.pesan);
    else if (!nIsi) tulisStatus('kosong', 'Belum ada angka — paste dari Excel di kotak di atas (<b>Ctrl+V</b>), atau ketik langsung di tabel.');
    else tulisStatus(nIsi === n * nK ? 'ok' : 'warn', '<b>' + nIsi + ' dari ' + (n * nK) + ' sel</b> akan diubah' +
      (nIsi === n * nK ? ' — siap diterapkan.' : '; sel yang kosong tidak mengubah nilai lama.'));
    ok.disabled = !nIsi || salah.size > 0;
    ok.className = 'btn btn-ok' + (ok.disabled ? '' : ' is-siap');
  };

  const t = el('table', 'modal-tabel tempel-tabel');
  const th = el('tr');
  th.appendChild(el('th', 'c-lab', 'Baris'));
  py.forEach(y => th.appendChild(el('th', 'c-num', String(y))));
  const thead = el('thead'); thead.appendChild(th); t.appendChild(thead);
  const tb = el('tbody');
  labs.forEach((lab, i) => {
    const tr = el('tr');
    tr.appendChild(el('td', 'c-lab', pecahLabel(lab).nama));
    py.forEach((y, j) => {
      const td = el('td', 'c-num');
      const inp = el('input', 'tempel-sel');
      inp.type = 'text';
      inp.inputMode = 'decimal';
      inp.id = 'tempel_' + i + '_' + j;
      const lama = (bucket[lab] || [])[j];
      inp.placeholder = RTK.isNum(lama) ? fmtLaju(lama, 4) : '·';
      inp.title = pecahLabel(lab).nama + ' · ' + y + (RTK.isNum(lama) ? ' — nilai sekarang ' + fmtFull(lama) : '');
      inp.setAttribute('aria-label', pecahLabel(lab).nama + ', ' + y);
      isiSel(inp, MODAL.grid[i][j]);
      inp.oninput = () => {
        const teks = String(inp.value).trim();
        const v = teks === '' ? null : angkaIsian(teks);
        const kunci = i + '_' + j;
        if (teks !== '' && v === null) { salah.add(kunci); inp.className = 'tempel-sel is-salah'; }
        else { salah.delete(kunci); MODAL.grid[i][j] = v; inp.className = 'tempel-sel' + (v === null ? '' : ' is-isi'); }
        MODAL.manual = true;
        perbaruiStatus();
      };
      inp.onfocus = () => {
        if (!salah.has(i + '_' + j) && RTK.isNum(MODAL.grid[i][j])) isiSel(inp, MODAL.grid[i][j], true);
        if (typeof inp.select === 'function') inp.select();
      };
      inp.onblur = () => { if (!salah.has(i + '_' + j)) isiSel(inp, MODAL.grid[i][j]); };
      inp.onkeydown = e => {
        if (!e || e.key !== 'Enter') return;
        if (e.preventDefault) e.preventDefault();
        if (e.ctrlKey || e.metaKey) { terapkan(); return; }
        const bawah = (sel[i + 1] || [])[j];                 // Enter: turun ke baris di bawahnya
        if (bawah && typeof bawah.focus === 'function') { bawah.focus(); if (bawah.select) bawah.select(); }
      };
      sel[i][j] = inp;
      td.appendChild(inp);
      tr.appendChild(td);
    });
    tb.appendChild(tr);
  });
  t.appendChild(tb);
  pratinjau.appendChild(t);

  // Menempel di kotak atas mengisi ulang seluruh tabel menurut posisi baris & kolom.
  const perbarui = () => {
    MODAL.teks = ta.value;
    const r = ringkasTempel(ta.value, n, nK);
    MODAL.grid = labs.map((_, i) => py.map((_, j) => {
      const v = (r.grid[i] || [])[j];
      return RTK.isNum(v) ? v : null;
    }));
    MODAL.manual = false;
    salah.clear();
    sel.forEach((baris, i) => baris.forEach((inp, j) => isiSel(inp, MODAL.grid[i][j])));
    perbaruiStatus(r);
  };
  ta.oninput = perbarui;
  ta.onkeydown = e => {
    if (e && e.key === 'Enter' && (e.ctrlKey || e.metaKey)) { if (e.preventDefault) e.preventDefault(); terapkan(); }
  };
  // Tabel yang sudah diisi (mis. sesudah render ulang) dipertahankan; bila belum, dibaca dari kotak tempel.
  if (MODAL.teks && !MODAL.manual && !MODAL.grid.some(r => r.some(RTK.isNum))) perbarui();
  else perbaruiStatus(MODAL.manual ? null : ringkasTempel(MODAL.teks || '', n, nK));

  bar.appendChild(batal);
  bar.appendChild(ok);
  m.appendChild(bar);
  latar.appendChild(m);
  return latar;
}
