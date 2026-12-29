/* ═══ js/kerangka-aplikasi/08-pengatur-jendela-popup.js — Pengatur jendela pop-up (memanggil jendela milik tiap langkah) ═══ */
'use strict';

/* — Panduan mendapatkan data PDRB di BPS dan Pusdatik —
   Banyak ASN daerah belum paham asal data RTK Makro. Sebelum mengunduh template, pengguna diarahkan mengambil
   data awal: PDRB dari bps.go.id (langkah 1–7), data Sakernas & lainnya dari Pusdatik (langkah 8),
   lalu mengisinya ke sheet WAJIB template (langkah 9).
 Gambar beranotasi ada di folder panduan-bps/ (dibuat dari tangkapan layar situs BPS, 10 Des 2026). */

/** Jendela Paste: satu tabel isian (Ctrl+V di sel, ketik, ↑/↓), lalu Terapkan (atau Ctrl+Enter). Jendela salin manual memakai kotak teks. */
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
  // 23 Des (Gilang): satu tabel saja, mekanik seperti tabel Target di Langkah 2 (kotak tempel dihapus):
  // - sel berisi nilai sekarang; klik sel → angka lengkap terpilih; ketik untuk mengganti;
  // - ↑/↓ naik/turun sebesar digit di letak kursor; Enter turun ke baris bawah; Esc membatalkan sel itu;
  // - Ctrl+V tempelan Excel (Tab / baris baru) disebar mulai dari sel yang diklik ke kanan & bawah;
  // - sel yang diubah bertanda biru (segitiga + garis bawah), sel hasil Paste bergaris tepi hijau.
  // Angka baru dipasang ke isian saat Terapkan; sel yang tidak diubah tidak disentuh.
  const p = el('p', 'modal-p');
  // 23 Des (Gilang): petunjuk dipersingkat; kotak status di atas tabel dan baris "Baris: … | Kolom: …" dihapus.
  p.innerHTML = 'Klik sel, lalu tekan <b>Ctrl+V</b> untuk paste dari Excel. Angka juga bisa diketik langsung.';
  m.appendChild(p);

  const pratinjau = el('div', 'modal-pratinjau');
  m.appendChild(pratinjau);

  const ok = el('button', 'btn btn-ok', '✓ Terapkan');
  ok.type = 'button';
  ok.title = 'Pasang angka yang diubah ke isian lalu hitung ulang (Ctrl+Enter)';

  const n = labs.length, nK = py.length;
  // MODAL.grid = angka baru per sel (null = tidak diubah); MODAL.ditempel = sel hasil Paste; MODAL.sel = sel terpilih.
  if (!MODAL.grid) MODAL.grid = labs.map(() => new Array(nK).fill(null));
  if (!MODAL.ditempel) MODAL.ditempel = {};
  if (!MODAL.sel) MODAL.sel = { r: 0, c: 0 };
  const bucket = ind && kar ? bucketLaju(ind, kar) : {};
  const sekarang = (i, j) => (bucket[labs[i]] || [])[j];
  const tampil = (i, j) => (RTK.isNum(MODAL.grid[i][j]) ? MODAL.grid[i][j] : sekarang(i, j));
  const penuh = v => (RTK.isNum(v) ? String(v).replace('.', ',') : '');
  const sel = labs.map(() => []), tdSel = labs.map(() => []);
  const salah = new Set();
  const terapkan = () => { if (ind && kar && !ok.disabled) terapkanTempel(ind, kar, MODAL.grid); };
  ok.onclick = terapkan;

  // Terapkan aktif bila ada sel yang diubah dan tidak ada sel bukan angka (sel merah).
  const perbaruiTombol = () => {
    const nUbah = MODAL.grid.reduce((a, r) => a + r.filter(RTK.isNum).length, 0);
    ok.disabled = !nUbah || salah.size > 0;
    ok.className = 'btn btn-ok' + (ok.disabled ? '' : ' is-siap');
  };

  /** Simpan angka v ke sel (i, j); sama dengan nilai sekarang atau dikosongkan = tidak diubah. */
  const pasang = (i, j, v) => {
    const kini = sekarang(i, j);
    MODAL.grid[i][j] = !RTK.isNum(v) || (RTK.isNum(kini) && Math.abs(v - kini) < 1e-12) ? null : v;
    if (!RTK.isNum(MODAL.grid[i][j])) delete MODAL.ditempel[i + '_' + j];
  };
  const tandaiSel = (i, j) => {
    const inp = sel[i][j], td = tdSel[i][j];
    const beda = RTK.isNum(MODAL.grid[i][j]);
    td.className = 'c-num' + (beda ? ' is-beda' : '') + (MODAL.ditempel[i + '_' + j] ? ' is-ditempel' : '') +
      (MODAL.sel.r === i && MODAL.sel.c === j ? ' is-terpilih' : '');
    const kini = sekarang(i, j);
    inp.title = pecahLabel(labs[i]).nama + ' · ' + py[j] + (beda
      ? ' — diubah. Nilai sekarang: ' + (RTK.isNum(kini) ? fmtFull(kini) : 'kosong') + '. Kosongkan sel untuk kembali.'
      : RTK.isNum(kini) ? ' — nilai sekarang ' + fmtFull(kini) : '');
  };

  /** Ctrl+V tempelan beberapa sel: disebar mulai dari sel (i0, j0), seperti tabel Target. */
  const tempelDari = (teks, i0, j0) => {
    const kisi = kisiTempelIsian(teks);
    let diisi = 0;
    kisi.forEach((row, r) => row.forEach((s, c) => {
      const i = i0 + r, j = j0 + c;
      // Sel kosong = angka lama tetap; di luar tabel atau bukan angka = diabaikan.
      if (String(s).trim() === '' || i >= n || j >= nK) return;
      const v = angkaIsian(s);
      if (v === null) return;
      pasang(i, j, v);
      if (RTK.isNum(MODAL.grid[i][j])) MODAL.ditempel[i + '_' + j] = true;
      diisi++;
    }));
    if (!diisi) { notify('warn', 'Tidak ada angka yang di-paste', 'Salin sel angka dari Excel, lalu tekan Ctrl+V di sel.'); return; }
    salah.clear();
    MODAL.sel = { r: i0, c: j0 };
    fokusBerikut = 'tempel_' + i0 + '_' + j0;
    render();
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
      inp.setAttribute('aria-label', pecahLabel(lab).nama + ', ' + y);
      inp.value = RTK.isNum(tampil(i, j)) ? fmtLaju(tampil(i, j), 4) : '';
      let mulai;           // angka sel saat mulai disunting (acuan Esc)
      let lewati = false;  // Esc / Paste: blur sesudahnya tidak menulis ulang sel
      inp.oninput = () => {
        const teks = String(inp.value).trim();
        const v = teks === '' ? null : angkaIsian(teks);
        const kunci = i + '_' + j;
        if (teks !== '' && v === null) { salah.add(kunci); aturKelas(inp, 'is-salah', true); }
        else { salah.delete(kunci); aturKelas(inp, 'is-salah', false); pasang(i, j, v); delete MODAL.ditempel[kunci]; }
        tandaiSel(i, j);
        perbaruiTombol();
      };
      inp.onfocus = () => {
        mulai = MODAL.grid[i][j]; lewati = false;
        if (!salah.has(i + '_' + j)) inp.value = penuh(tampil(i, j));
        if (typeof inp.select === 'function') inp.select();
        const lama = MODAL.sel;
        MODAL.sel = { r: i, c: j };
        if (lama && sel[lama.r] && sel[lama.r][lama.c]) tandaiSel(lama.r, lama.c);
        tandaiSel(i, j);
      };
      inp.onblur = () => {
        if (lewati) { lewati = false; return; }
        if (!salah.has(i + '_' + j)) inp.value = RTK.isNum(tampil(i, j)) ? fmtLaju(tampil(i, j), 4) : '';
      };
      inp.onpaste = e => {
        const cd = e && (e.clipboardData || (typeof window !== 'undefined' && window.clipboardData));
        const teks = cd && typeof cd.getData === 'function' ? cd.getData('text') : '';
        if (!/[\t\n]/.test(String(teks || '').replace(/(\r?\n)+$/, ''))) return;   // satu angka: masuk seperti mengetik
        if (e.preventDefault) e.preventDefault();
        lewati = true;
        tempelDari(teks, i, j);
      };
      inp.onkeydown = e => {
        if (!e) return;
        if (e.key === 'Enter') {
          if (e.preventDefault) e.preventDefault();
          if (e.ctrlKey || e.metaKey) { terapkan(); return; }
          const bawah = (sel[i + 1] || [])[j];                 // Enter: turun ke baris di bawahnya
          if (bawah && typeof bawah.focus === 'function') { bawah.focus(); if (bawah.select) bawah.select(); }
        } else if (e.key === 'Escape') {
          if (e.stopPropagation) e.stopPropagation();          // Esc pertama membatalkan sel, bukan menutup jendela
          lewati = true;
          salah.delete(i + '_' + j); aturKelas(inp, 'is-salah', false);
          MODAL.grid[i][j] = mulai;
          if (!RTK.isNum(mulai)) delete MODAL.ditempel[i + '_' + j];
          inp.value = RTK.isNum(tampil(i, j)) ? fmtLaju(tampil(i, j), 4) : '';
          tandaiSel(i, j); perbaruiTombol();
          if (typeof inp.blur === 'function') inp.blur();
        } else if (e.key === 'ArrowUp' || e.key === 'ArrowDown') {
          if (e.preventDefault) e.preventDefault();
          const pos = typeof inp.selectionStart === 'number' ? inp.selectionStart : String(inp.value).length;
          const tertulis = angkaIsian(inp.value);
          const dasar = RTK.isNum(tertulis) ? tertulis : RTK.isNum(tampil(i, j)) ? tampil(i, j) : 0;
          const v = parseFloat((dasar + (e.key === 'ArrowUp' ? 1 : -1) * langkahKursor(inp.value, pos)).toPrecision(15));
          salah.delete(i + '_' + j); aturKelas(inp, 'is-salah', false);
          pasang(i, j, v); delete MODAL.ditempel[i + '_' + j];
          inp.value = penuh(tampil(i, j));
          const ps = Math.min(pos, inp.value.length);
          if (typeof inp.setSelectionRange === 'function') inp.setSelectionRange(ps, ps);
          tandaiSel(i, j); perbaruiTombol();
        }
        // ←/→ tidak dicegat: kursor berpindah untuk memilih digit yang dinaikkan/diturunkan.
      };
      sel[i][j] = inp; tdSel[i][j] = td;
      td.appendChild(inp);
      tr.appendChild(td);
    });
    tb.appendChild(tr);
  });
  t.appendChild(tb);
  pratinjau.appendChild(t);
  labs.forEach((_, i) => py.forEach((_, j) => tandaiSel(i, j)));
  perbaruiTombol();

  bar.appendChild(batal);
  bar.appendChild(ok);
  m.appendChild(bar);
  latar.appendChild(m);
  return latar;
}
