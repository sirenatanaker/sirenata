/* ═══ js/langkah-3-lembar-kerja/02-halaman-indikator.js — Halaman indikator: tabel lebar, sel isian ▲▼, Kunci, Catatan, Copy/Paste, Reset
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/01-umum-dasar.js, app/09-lembar-kerja-halaman-indikator.js ═══ */
'use strict';

/**
 * Pisahkan nomor urut & kode KBLI dari nama lapangan usaha ("17.  R,S,T,U Jasa Lainnya"
 * → kode "R–U", nama "Jasa Lainnya"). Hanya untuk tampilan; label asli tidak disentuh.
 */
function pecahLabel(lab) {
  const s = String(lab == null ? '' : lab);
  const m = /^\d+\.\s+([A-Z](?:,[A-Z])*)\s+(.+)$/.exec(s);
  if (!m) return { kode: null, nama: s };
  const huruf = m[1].split(',');
  const kode = huruf.length > 1 ? huruf[0] + '–' + huruf[huruf.length - 1] : huruf[0];
  return { kode, nama: m[2] };
}

/** Sel label tabel — kode KBLI ditampilkan sebagai lencana terpisah dari namanya. */
function tdLabel(lab) {
  const { kode, nama } = pecahLabel(lab);
  const td = el('td', 'c-lab');
  if (!kode) { td.textContent = nama; return td; }
  td.title = String(lab);
  const w = el('span', 'lu');
  w.appendChild(el('span', 'lu-kode', kode));
  w.appendChild(el('span', 'lu-nama', nama));
  td.appendChild(w);
  return td;
}

/* ── Halaman indikator ────────────────────────────────────────────── */
/**
 * Satu indikator = satu halaman; karakteristik jadi sub-tab. Tabel lebar tiga blok:
 * Input Data → Perubahan Laju (isian, menulis ke P) → Proyeksi (dari C). Tidak menghitung sendiri.
 */
function panelIndikator() {
  const ind = INDIKATOR.find(i => i.id === indAktif) || INDIKATOR[0];
  const kar = ind.kar.find(k => k.id === karAktif) || ind.kar[0];
  const w = el('div', 'panel ipanel');
  w.dataset.ind = ind.id;

  // Indikator berdropdown: karakteristik dipilih dari tombol bar, jadi sub-tab tidak perlu;
  // karakteristik yang sedang dibuka ditulis di samping judul.
  const lewatDropdown = pakaiDropdown(ind);
  const kep = el('div', 'ipanel-h');
  kep.appendChild(el('h2', null, ind.judul));
  if (lewatDropdown) {
    kep.className += ' is-tanpa-tab';
    const k = el('span', 'ipanel-kar');
    k.title = TAMPILAN === 'lembar' ? 'Ganti karakteristik lewat tab di bagian bawah layar'
      : 'Ganti karakteristik lewat tombol ' + ind.label + ' ▾ di bar indikator';
    k.appendChild(el('span', 'ipanel-kar-l', kar.label));
    if (kodeKar(kar)) k.appendChild(el('span', 'ipanel-kar-kode', kodeKar(kar)));
    kep.appendChild(k);
  }
  // Status karakteristik kosong juga tampil di halaman, bukan hanya di dropdown.
  if (karKosong(ind, kar)) {
    const st = el('span', 'ipanel-status', 'belum ada data');
    st.title = 'Tabel sumber karakteristik ini kosong atau tidak ada pada berkas — isi sheet-nya di Excel lalu unggah ulang.';
    kep.appendChild(st);
  }
  w.appendChild(kep);

  // Hasil Proyeksi: seluruh kelompok tampil sekaligus, seperti sheet resmi.
  if (ind.hasilMode) {
    w.appendChild(lembarHasilKelompok(ind, kar));
    return w;
  }

  if (ind.kar.length > 1 && !lewatDropdown) {
    const sub = el('div', 'kartab');
    sub.setAttribute('role', 'tablist');
    ind.kar.forEach(k => {
      const b = el('button', 'kartab-b' + (k.id === kar.id ? ' is-on' : ''), k.label);
      b.type = 'button';
      b.setAttribute('role', 'tab');
      b.setAttribute('aria-selected', k.id === kar.id ? 'true' : 'false');
      b.onclick = () => pilihKar(k.id);
      sub.appendChild(b);
    });
    w.appendChild(sub);
  }

  if (ind.dukungMode) w.appendChild(lembarDukung(kar));
  else if (ind.pelatihanMode) w.appendChild(lembarPelatihan(kar));
  else if (ind.crosstabMode) w.appendChild(lembarCrosstab(ind, kar));
  else if (kar.elasMode) w.appendChild(lembarElastisitas(ind, kar));
  else if (kar.lajuPdrb) w.appendChild(lembarLajuPdrb(ind, kar));
  else w.appendChild(lembarStandar(ind, kar));
  return w;
}

/* — Bantu umum — */

/** Tahun-tahun proyeksi yang sedang dipakai. */
function tahunProyeksi() {
  const py = [];
  for (let y = P.pA; y <= P.pZ; y++) py.push(y);
  return py;
}

/** Sel angka biasa. Angka mendekati nol yang dibulatkan tampil "0", bukan "-0". */
function tdAngka(v, persen, kelas) {
  let teks = fmt(v, persen);
  if (/^-0([,.]0+)?$/.test(teks)) teks = teks.slice(1);
  const td = el('td', 'c-num' + (kelas ? ' ' + kelas : ''), teks);
  td.title = fmtFull(v);
  if (RTK.isNum(v) && v < 0 && /[1-9]/.test(teks)) td.className += ' is-neg';   // "0" hasil pembulatan tidak merah
  return td;
}

/** Angka laju/elastisitas: 2–4 desimal. */
function fmtLaju(v, des) {
  if (!RTK.isNum(v)) return '–';
  return tanpaMinusNol(v.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: des || 4 }));
}

/** Baca angka ketikan user: koma atau titik desimal (bila keduanya ada, yang paling kanan). */
function angkaIsian(s) {
  let t = String(s == null ? '' : s).trim().replace(/[\s%]/g, '');
  if (!t) return null;
  const koma = t.lastIndexOf(','), titik = t.lastIndexOf('.');
  if (koma >= 0 && titik >= 0) {
    t = koma > titik ? t.replace(/\./g, '').replace(',', '.') : t.replace(/,/g, '');
  } else {
    t = t.replace(',', '.');
  }
  if (!/^[-+]?(\d+\.?\d*|\.\d+)(e[-+]?\d+)?$/i.test(t)) return null;
  const v = Number(t);
  return isFinite(v) ? v : null;
}

/** Id aman untuk sel isian (dipakai memindah fokus sesudah Enter). */
const idSel = (kode, lab, y) =>
  ('ed_' + kode + '_' + RTK.norm(lab) + '_' + y).replace(/[^A-Za-z0-9]+/g, '_');

/** Isian laju boleh diubah pada indikator ini? (turunan & tampilan saja tidak) */
const bisaDiisi = (ind, kar) =>
  !ind.turunan && !ind.dukungMode && !ind.pelatihanMode && !ind.hasilMode && !ind.crosstabMode && !kar.lajuPdrb && !!kar.proj;

/** Wadah isian: elastisitas, laju PDRB, atau laju per tabel hasil. */
function bucketLaju(ind, kar) {
  if (kar.elas || kar.elasMode) return P.elas;
  if (ind.pdrbMode) return P.gpdrb;
  return (P.laju[kar.proj] = P.laju[kar.proj] || {});
}

/** Isian awal (sesudah Hitung) untuk tombol Reset Laju. */
function bucketAwal(ind, kar) {
  if (!LAJU_AWAL) return null;
  if (kar.elas || kar.elasMode) return LAJU_AWAL.elas;
  if (ind.pdrbMode) return LAJU_AWAL.gpdrb;
  return LAJU_AWAL.laju[kar.proj] || null;
}

/**
 * Label baris isian = baris tabel historis (tanpa Jumlah). Laju PDRB mengikuti tabel nilai
 * PDRB (bukan tabel laju yang di Template membawa baris "Laju Pertumbuhan Ekonomi").
 */
function labelIsian(ind, kar) {
  const src = C[ind.pdrbMode ? kodeNilaiPdrb() : kar.hist];
  return src ? src.rows.filter(r => !RTK.isSkip(r.label)).map(r => r.label) : [];
}

/** Karakteristik KK Lapangan Usaha (dipakai Auto Adj pada lembar elastisitas). */
const karKkLu = () => INDIKATOR.find(i => i.id === 'kk').kar.find(k => k.elas);

/**
 * Baris Jumlah tabel historis: R09 untuk orang/rupiah, TPAK agregat = ΣAK ÷ ΣPUK × 100;
 * tabel yang sudah punya baris Jumlah memakai baris itu.
 */
function jumlahHistoris(ind, kode) {
  const H = C[kode];
  if (!H) return null;
  const j = RTK.barisJumlah(H);
  if (j) return j.vals;
  const inti = H.rows.filter(r => !RTK.isSkip(r.label));
  if (/^2\.D\./.test(kode)) {
    const ak = C[kode.replace('2.D.', '2.E.')], puk = C[kode.replace('2.D.', '2.C.')];
    const jAk = RTK.barisJumlah(ak);
    if (!jAk || !puk) return null;
    const intiPuk = puk.rows.filter(r => !RTK.isSkip(r.label));
    return H.years.map(y => {
      const ia = ak.years.indexOf(y), ip = puk.years.indexOf(y);
      if (ia < 0 || ip < 0) return null;
      return RTK.tpakBalik(jAk.vals[ia], RTK.jumlah(intiPuk.map(r => r.vals[ip])));
    });
  }
  if (H.persen || (ind && ind.persen)) return null;
  return H.years.map((_, i) => RTK.jumlah(inti.map(r => r.vals[i])));
}

/** Label baris gabungan tabel historis & hasil, urut sesuai historis. */
function labelGabung(H, J) {
  const out = [], ada = new Set();
  [H, J].forEach(t => (t ? t.rows : []).forEach(r => {
    if (r.isJumlah || RTK.isSkip(r.label)) return;
    const k = RTK.norm(r.label);
    if (ada.has(k)) return;
    ada.add(k); out.push(r.label);
  }));
  return out;
}

/* — Tabel lebar tiga blok — */

/**
 * Tabel lebar yang digulir ke samping.
 * spec: kunci (posisi gulir), pojok, blok[] { kelas, kepala, kolom[], sel(row) },
 * baris[] { lab, jenis, kelas }, labelSel(row). Header 3 baris: blok · grup · tahun.
 */
function tabelLembar(spec) {
  const sc = el('div', 'lembar-scroll');
  sc.dataset.kunci = spec.kunci;
  const t = el('table', 'ltab');
  const thead = el('thead');
  const r1 = el('tr', 'lt-r1'), r2 = el('tr', 'lt-r2'), r3 = el('tr', 'lt-r3');
  const pojok = el('th', 'c-lab lt-lab lt-pojok', spec.pojok || '');
  pojok.rowSpan = 3;
  r1.appendChild(pojok);
  spec.blok.forEach((b, bi) => {
    if (bi > 0) { const g = el('th', 'lt-gap'); g.rowSpan = 3; r1.appendChild(g); }
    const h = el('th', 'lt-blk ' + (b.kelas || ''));
    h.colSpan = b.kolom.length;
    h.appendChild(b.kepala);
    r1.appendChild(h);
    let i = 0;
    while (i < b.kolom.length) {
      const k = b.kolom[i];
      if (k.grup) {
        let j = i;
        while (j < b.kolom.length && b.kolom[j].grup === k.grup) j++;
        const g = el('th', 'lt-grup ' + (b.kelas || ''), k.grup);
        g.colSpan = j - i;
        r2.appendChild(g);
        for (let q = i; q < j; q++) {
          r3.appendChild(el('th', 'c-num lt-th ' + (b.kolom[q].kelas || ''), b.kolom[q].label));
        }
        i = j;
      } else {
        const s = el('th', 'lt-th lt-tunggal ' + (k.kelas || ''), k.label);
        s.rowSpan = 2;
        r2.appendChild(s);
        i++;
      }
    }
  });
  thead.appendChild(r1); thead.appendChild(r2); thead.appendChild(r3);
  t.appendChild(thead);
  const tb = el('tbody');
  spec.baris.forEach(row => {
    const tr = el('tr', row.kelas || '');
    tr.appendChild(spec.labelSel(row));
    spec.blok.forEach((b, bi) => {
      if (bi > 0) tr.appendChild(el('td', 'lt-gap'));
      const sel = b.sel(row) || [];
      for (let q = 0; q < b.kolom.length; q++) tr.appendChild(sel[q] || el('td', 'lt-kosong'));
    });
    tb.appendChild(tr);
  });
  t.appendChild(tb);
  sc.appendChild(t);
  // Gulir otomatis (Tab, panduan, sorotan) berhenti di kanan kolom label yang menempel, bukan di bawahnya.
  if (typeof requestAnimationFrame === 'function') {
    requestAnimationFrame(() => {
      if (!pojok.getBoundingClientRect || !sc.style) return;
      const lebar = kotakCss(pojok).width;
      if (lebar) sc.style.scrollPaddingLeft = Math.ceil(lebar + 8) + 'px';
    });
  }
  return sc;
}

/** Kepala blok: judul, kode tabel, (opsional) tombol-tombol, tanda "bisa diubah", dan keterangan kecil. */
function kepalaBlok(judul, kode, alat, tanda, sub) {
  const d = el('div', 'blk-k');
  const t = el('div', 'blk-t');
  t.appendChild(el('span', 'blk-j', judul));
  if (kode) t.appendChild(el('span', 'blk-kode', kode));
  if (tanda) t.appendChild(el('span', 'blk-ubah', tanda));
  if (sub) t.appendChild(el('span', 'blk-sub', sub));
  d.appendChild(t);
  if (alat) d.appendChild(alat);
  return d;
}

/**
 * Nama tabel adjustment = nama sheet Adj di Template RTK Makro (sama dengan mesin mentor, js/adj-excel.js),
 * mis. PUK · Golongan Umur → "Adj-PUK-Umur-3.A.1". Dipakai sebagai judul blok isian di Lembar Kerja.
 */
const NAMA_SHEET_ADJ = {
  '3.A.1': 'Adj-PUK-Umur-3.A.1', '3.A.2': 'Adj-PUK-Pendidikan-3.A.2', '3.A.3': 'Adj-PUK-JenisKelamin-3.A.3',
  '3.A.4': 'Adj-PUK-KabKota-3.A.4',
  '3.B.1': 'Adj-TPAK-Umur-3.B.1', '3.B.2': 'Adj-TPAK-Pendidikan-3.B.2', '3.B.3': 'Adj-TPAK-JenisKelamin-3.B.3',
  '3.B.4': 'Adj-TPAK-KabKota-3.B.4',
  '4.C.1': 'Adj-KK-LapanganUsaha-4.C.1', '4.C.2': 'Adj-KK-Umur-4.C.2', '4.C.3': 'Adj-KK-Pendidikan-4.C.3',
  '4.C.4': 'Adj-KK-JenisKelamin-4.C.4', '4.C.5': 'Adj-KK-StatusPekerjaan-4.C.5', '4.C.6': 'Adj-KK-Jabatan-4.C.6',
  '4.C.7': 'Adj-KK-JamKerja-4.C.7', '4.C.8': 'Adj-KK-KabKota-4.C.8'
};

function namaSheetAdj(ind, kar) {
  if (kar.elas || kar.elasMode) return 'Adj-Elastisitas-LapUsaha';
  if (ind.pdrbMode) return 'Adj-PDRB-RentangTren-4.A.1';
  return NAMA_SHEET_ADJ[kar.proj] || null;
}

/** Sel label (kolom paling kiri, menempel saat digulir). */
function tdLabelLembar(row, labelJumlah) {
  if (row.jenis === 'data') {
    const td = tdLabel(row.lab);
    td.className += ' lt-lab';
    return td;
  }
  return el('td', 'c-lab lt-lab', row.jenis === 'jumlah' ? labelJumlah : '');
}

/** Petunjuk mengisi laju (muncul di atas tabel yang punya isian). */
function petunjukIsian(sebutan) {
  const p = el('div', 'hint');
  p.innerHTML = '<span class="hint-ic">✎</span> Klik angka <b>berwarna kuning</b> di blok <b>' + sebutan + '</b> untuk mengubah ' +
    '<span class="hint-sep">|</span> <kbd>←</kbd><kbd>→</kbd> pilih digit, <kbd>↑</kbd><kbd>↓</kbd> naik/turun di digit itu (langsung dihitung) ' +
    '<span class="hint-sep">|</span> <kbd>Enter</kbd> simpan ' +
    '<span class="hint-sep">|</span> <kbd>Esc</kbd> batal';
  return p;
}

/* — Sel isian laju & catatan — */

/**
 * Langkah ↑/↓ menurut letak kursor di angka (disalin dari mesin mentor, step3-ui-components.js):
 * kursor di depan koma → satuan digit di kanan kursor (…, 100, 10, 1); di belakang koma → 0,1 · 0,01 · …
 * Tanpa koma, jaraknya dihitung dari banyaknya digit. Contoh "0,4|33" (kursor sesudah 4) → 0,01.
 */
function langkahKursor(teks, pos) {
  const txt = String(teks || '').replace('%', '').trim();
  const decIdx = txt.indexOf(',');
  if (decIdx === -1 || pos <= decIdx) {
    const dist = decIdx === -1 ? Math.max(1, txt.replace(/[^0-9]/g, '').length - pos) : (decIdx - pos);
    return Math.pow(10, Math.max(0, dist - 1));
  }
  return Math.pow(10, -(pos - decIdx));
}

/** Awalan kunci KUNCI/USULAN/CATATAN sebuah isian: 'elas' untuk elastisitas, selain itu kode tabel hasil. */
const awalanIsian = kar => ((kar.elas || kar.elasMode) ? 'elas' : kar.proj);

/**
 * Sel isian satu tahun — mekanik disalin dari mesin mentor:
 * - ↑/↓ menaikkan/menurunkan angka sebesar digit di letak kursor (langkahKursor), ←/→ memindah kursor;
 * - hasil langsung dihitung ulang (update langsung), juga saat mengetik angka utuh;
 * - Enter menyimpan lalu pindah ke baris bawah; Esc membatalkan semua ubahan sejak sel ini difokus;
 * - sel usulan Auto Adj bertanda jingga (hilang begitu diubah tangan); baris terkunci bergaris kiri jingga.
 * pref = awalan kunci KUNCI/USULAN (awalanIsian); boleh kosong.
 */
function selIsian(bucket, lab, i, nKolom, id, idBawah, des, pref) {
  const kUsulan = pref ? pref + '|' + lab + '|' + i : null;
  const usulan = !!(kUsulan && USULAN[kUsulan]);
  const terkunci = !!(pref && KUNCI[pref + '|' + lab]);
  const td = el('td', 'c-num c-isian' + (usulan ? ' cell-usulan-auto' : '') + (terkunci ? ' cell-baris-terkunci' : ''));
  const vals = bucket[lab] || (bucket[lab] = new Array(nKolom).fill(0));
  const lama = RTK.isNum(vals[i]) ? vals[i] : 0;
  const inp = el('input', 'cell-isian' + (id === selBaru ? ' is-baru' : ''));
  inp.type = 'text';
  inp.inputMode = 'decimal';
  inp.id = id;
  inp.value = fmtLaju(lama, des);
  inp.title = fmtFull(lama) + (usulan ? ' — usulan Auto Adj, bukan angka final. Periksa dan geser sendiri bila tidak sejalan dengan kebijakan.'
    : terkunci ? ' — baris ini dikunci: Auto Adj tidak menggesernya' : ' — klik untuk mengubah');
  inp.setAttribute('aria-label', lab + ', kolom ' + (i + 1));
  inp.onfocus = () => {
    // Fokus dari pengguna = mulai menyunting; fokus yang dipulihkan sesudah ↑/↓ / update langsung meneruskannya.
    const pulih = FOKUS_TUNDA && FOKUS_TUNDA.id === id ? FOKUS_TUNDA : null;
    if (pulih) FOKUS_TUNDA = null;
    if (!pulih || !EDIT_AWAL || EDIT_AWAL.id !== id) EDIT_AWAL = { id, nilai: lama };
    inp.value = String(lama).replace('.', ',');
    if (pulih && pulih.pos !== null && typeof inp.setSelectionRange === 'function') {
      const p = Math.min(pulih.pos, inp.value.length);
      inp.setSelectionRange(p, p);
    } else if (inp.select) inp.select();
  };
  inp.onblur = () => {
    const v = angkaIsian(inp.value);
    if (v === null || v === lama) inp.value = fmtLaju(lama, des);
  };
  /** Pasang nilai baru, buang tanda usulan, hitung ulang & gambar ulang dengan fokus + kursor tetap di sel ini. */
  const pasangLangsung = (v, pos) => {
    vals[i] = v;
    if (kUsulan) delete USULAN[kUsulan];
    selBaru = id;
    fokusBerikut = id;
    KURSOR_BERIKUT = { id, pos };
    selesai = true;
    hitungUlang();
    render();
  };
  // Enter juga memicu 'change' sesudah keydown; tanpa penanda ini kotak lama menyimpan
  // & menggambar ulang sekali lagi, sehingga fokus di baris bawah hilang.
  let selesai = false;
  const simpan = pindah => {
    if (selesai) return;
    const v = angkaIsian(inp.value);
    if (v === null) {
      const ketikan = String(inp.value).replace(/[<>&]/g, '');
      // Kembalikan ke nilai penuh seperti saat fokus (bukan tampilan berpembulatan): bila diisi tampilan
      // fmtLaju, 'change' saat blur menyimpan angka bulatan itu sebagai laju baru & klik berikutnya hilang.
      inp.value = String(lama).replace('.', ',');
      notify('warn', 'Isian tidak dipakai', '<code>' + ketikan + '</code> bukan angka — nilai lama dipertahankan.');
      return;
    }
    if (v === lama) {
      EDIT_AWAL = null;
      if (pindah && idBawah) { fokusBerikut = idBawah; selesai = true; render(); }
      return;
    }
    vals[i] = v;
    if (kUsulan) delete USULAN[kUsulan];
    EDIT_AWAL = null;
    if (pindah && idBawah) fokusBerikut = idBawah;
    selBaru = id;
    selesai = true;
    hitungUlang();
    render();
  };
  /**
   * Naikkan/turunkan isian lalu langsung dihitung ulang. langkah = besar perubahan (↑/↓: digit di letak kursor;
   * tombol ▲▼: 0,01). Dasarnya angka yang sedang tertulis (bila sah), bila tidak nilai tersimpan.
   * toPrecision(12) membuang sisa pembulatan biner (0,433 + 0,01 = 0,443, bukan 0,44300000000000006).
   */
  const LANGKAH_TOMBOL = 0.01;
  const geser = (arah, langkah, pos) => {
    if (selesai) return;
    // Kotak yang belum diketik menampilkan angka berpembulatan (fmtLaju) atau nilai penuh (saat fokus):
    // keduanya berarti "nilai tersimpan", jadi dasarnya `lama` yang penuh — bukan angka tampilan yang dibulatkan.
    const belumDiketik = inp.value === fmtLaju(lama, des) || inp.value === String(lama).replace('.', ',');
    const dasar = belumDiketik ? lama : angkaIsian(inp.value);
    const v = parseFloat(((dasar === null ? lama : dasar) + arah * langkah).toPrecision(12));
    // Kursor dipulihkan di posisi yang sama (dibatasi panjang angka baru), seperti mesin mentor.
    pasangLangsung(v, pos === undefined ? null : Math.min(pos, String(v).replace('.', ',').length));
  };
  /** Letak kursor sekarang; bila seluruh angka terpilih (baru difokus), selectionStart = 0 seperti mesin mentor. */
  const letakKursor = () => (typeof inp.selectionStart === 'number' ? inp.selectionStart : String(inp.value).length);
  // Update langsung saat mengetik: angka utuh yang tulisannya tidak berubah sesudah dihitung (mis. "0,45",
  // bukan "0," atau "0,450") langsung dihitung ulang setelah jeda singkat; selebihnya menunggu Enter/keluar sel.
  let tunda = null;
  inp.oninput = () => {
    if (tunda) clearTimeout(tunda);
    const teks = String(inp.value).trim();
    const v = angkaIsian(teks);
    if (v === null || Math.abs(v - lama) < 1e-12 || String(v).replace('.', ',') !== teks) return;
    tunda = setTimeout(() => {
      tunda = null;
      if (selesai || String(inp.value).trim() !== teks) return;
      pasangLangsung(v, letakKursor());
    }, JEDA_LANGSUNG);
  };
  inp.onkeydown = e => {
    if (e.key === 'Enter') { if (e.preventDefault) e.preventDefault(); if (tunda) clearTimeout(tunda); simpan(true); }
    else if (e.key === 'Escape') {
      if (tunda) clearTimeout(tunda);
      // Batal: kembali ke nilai saat sel ini mulai disunting (termasuk ubahan ↑/↓ & update langsung).
      const awal = EDIT_AWAL && EDIT_AWAL.id === id ? EDIT_AWAL.nilai : lama;
      EDIT_AWAL = null;
      if (Math.abs(awal - lama) > 1e-12 && !selesai) {
        vals[i] = awal;
        selesai = true;
        hitungUlang();
        render();
        return;
      }
      inp.value = fmtLaju(lama, des);
      if (inp.blur) inp.blur();
    }
    else if (e.key === 'ArrowUp' || e.key === 'ArrowDown') {
      if (e.preventDefault) e.preventDefault();
      if (tunda) clearTimeout(tunda);
      const pos = letakKursor();
      geser(e.key === 'ArrowUp' ? 1 : -1, langkahKursor(inp.value, pos), pos);
    }
    // ←/→ tidak dicegat: kursor berpindah biasa untuk memilih digit yang akan dinaikkan/diturunkan.
  };
  inp.onchange = () => simpan(false);
  td.appendChild(inp);
  const spin = el('span', 'isian-spin');
  [['▲', 1, 'Naikkan 0,01'], ['▼', -1, 'Turunkan 0,01']].forEach(([t, arah, judul]) => {
    const b = el('button', 'isian-spin-b', t);
    b.type = 'button';
    b.tabIndex = -1;                          // keyboard memakai ↑/↓ di kotak isian
    b.title = judul;
    b.setAttribute('aria-label', judul + ' — ' + lab + ', kolom ' + (i + 1));
    b.onmousedown = e => { if (e && e.preventDefault) e.preventDefault(); };   // fokus tetap di kotak isian
    b.onclick = () => geser(arah, LANGKAH_TOMBOL);
    spin.appendChild(b);
  });
  td.appendChild(spin);
  return td;
}

/**
 * Sel Kunci per baris (disalin dari mesin mentor): baris terkunci tidak digeser Auto Adj; angkanya tetap
 * bisa diubah tangan. Ikut tersimpan di kolom Kunci sheet Adj (Unduh Data) dan di simpanan otomatis.
 */
function selKunci(pref, lab) {
  const td = el('td', 'c-kunci');
  const k = pref + '|' + lab;
  const aktif = !!KUNCI[k];
  const b = el('button', 'kunci-b' + (aktif ? ' is-aktif' : ''));
  b.type = 'button';
  b.innerHTML = aktif
    ? '<svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true"><rect x="3" y="7" width="10" height="7" rx="1.5" fill="currentColor"/><path d="M5 7V5a3 3 0 0 1 6 0v2" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>'
    : '<svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true"><rect x="3" y="7" width="10" height="7" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.4"/><path d="M5 7V5a3 3 0 0 1 5.6-1.5" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>';
  b.title = aktif ? 'Baris dikunci — Auto Adj tidak menggesernya. Klik untuk membuka kunci.'
    : 'Kunci baris ini supaya tidak digeser Auto Adj';
  b.setAttribute('aria-pressed', aktif ? 'true' : 'false');
  b.setAttribute('aria-label', (aktif ? 'Buka kunci ' : 'Kunci ') + lab);
  b.id = ('kunci_' + pref + '_' + RTK.norm(lab)).replace(/[^A-Za-z0-9]+/g, '_');
  b.onclick = () => {
    if (KUNCI[k]) delete KUNCI[k]; else KUNCI[k] = true;
    fokusBerikut = b.id;
    render();
  };
  td.appendChild(b);
  return td;
}

/**
 * Sel catatan per baris (tidak ikut dihitung). Catatan tersimpan dikunci jadi teks supaya
 * tidak berubah tanpa sengaja; ✎ untuk mengubah, Esc batal, kosongkan untuk menghapus.
 */
function selCatatan(kode, lab) {
  const td = el('td', 'c-catatan');
  const k = kode + '|' + lab;
  /** Kotak isian; `awal` = isi catatan yang sedang diubah ('' bila baru). */
  const kotak = awal => {
    const inp = el('input', 'cell-catatan');
    inp.type = 'text';
    inp.value = awal;
    inp.placeholder = '—';
    inp.title = 'Tulis catatan, lalu tekan Enter untuk menyimpan';
    inp.setAttribute('aria-label', 'Catatan ' + lab);
    // Penanda: Enter/change/blur menyimpan sekali saja.
    let selesai = false;
    const simpan = () => {
      if (selesai) return null;
      selesai = true;
      const v = String(inp.value || '').trim();
      if (v) CATATAN[k] = v; else delete CATATAN[k];
      // Sel digambar ulang sendiri (tanpa render), jadi simpan otomatis dijadwalkan di sini.
      jadwalSimpan();
      return tampil();
    };
    inp.onkeydown = e => {
      if (e.key === 'Enter') {
        if (e.preventDefault) e.preventDefault();
        const b = simpan();
        if (b && typeof b.focus === 'function') b.focus();
      } else if (e.key === 'Escape') {
        selesai = true;
        const b = tampil();
        if (b && typeof b.focus === 'function') b.focus();
      }
    };
    inp.onchange = simpan;
    inp.onblur = simpan;
    return inp;
  };
  /** Isi sel menurut CATATAN: teks terkunci + tombol ✎, atau kotak kosong. */
  const tampil = () => {
    td.innerHTML = '';
    const isi = CATATAN[k] || '';
    if (!isi) { td.appendChild(kotak('')); return null; }
    const w = el('div', 'catatan-kunci');
    const t = el('span', 'catatan-teks', isi);
    t.title = isi;
    const b = el('button', 'catatan-ubah', '✎');
    b.type = 'button';
    b.title = 'Ubah catatan';
    b.setAttribute('aria-label', 'Ubah catatan ' + lab);
    b.onclick = () => {
      td.innerHTML = '';
      const inp = kotak(isi);
      td.appendChild(inp);
      if (typeof inp.focus === 'function') inp.focus();
      // Kursor di akhir teks, bukan seluruh teks terpilih (ketukan tak sengaja tidak menghapusnya).
      if (typeof inp.setSelectionRange === 'function') inp.setSelectionRange(isi.length, isi.length);
    };
    w.appendChild(t);
    w.appendChild(b);
    td.appendChild(w);
    return b;
  };
  tampil();
  return td;
}

/* — Tombol di atas blok isian — */

function tombolAlat(isi, judul, aksi, kelas) {
  const b = el('button', 'alat' + (kelas ? ' ' + kelas : ''), isi);
  b.type = 'button';
  b.title = judul;
  b.onclick = e => aksi(b, e);
  return b;
}

/**
 * Deret tombol: Rumus · Paste · Auto Adj (hanya bila ada Target) · Reset Laju · ⋯ Lainnya (Copy, Hapus Catatan).
 * Tombol yang jarang dipakai dikumpulkan supaya deretnya tidak ramai.
 */
function alatIsian(ind, kar, kunciRumus, sebutan) {
  const bar = el('div', 'alat-bar');
  bar.appendChild(tombolRumus(kunciRumus));
  bar.appendChild(tombolAlat('⎘ Paste', 'Tempel angka dari Excel ke blok ' + sebutan, () => tempelIsian(ind, kar), 'is-paste'));
  const karGs = kar.elasMode ? karKkLu() : kar;
  const adaTarget = !!(C['_TARGET'] && C['_TARGET'][karGs.proj]);
  const ga = tombolAlat('⚡ Auto Adj',
    adaTarget ? 'Auto Adj (cara mesin mentor): ' + sebutan + ' baris yang tidak dikunci dihitung dengan faktor pengali sampai Selisih terhadap Target = 0'
              : 'Auto Adj hanya tersedia untuk tabel yang punya Target (pengendali)',
    () => { if (adaTarget) goalSeek(ind, karGs); },
    'is-auto' + (adaTarget ? '' : ' is-off'));
  ga.id = 'gs-' + karGs.proj;
  if (!adaTarget) ga.disabled = true;
  bar.appendChild(ga);
  bar.appendChild(tombolAlat('↺ Reset Laju', 'Kembalikan ' + sebutan + ' ke nilai awal saat Hitung', () => resetIsian(ind, kar), 'is-reset'));
  const lain = el('details', 'alat-lain');
  const ringkas = el('summary', 'alat is-lain', '⋯ Lainnya');
  ringkas.title = 'Copy angka & hapus catatan';
  lain.appendChild(ringkas);
  const isi = el('div', 'alat-lain-isi');
  const tutup = f => (b, e) => { lain.open = false; f(b, e); };
  isi.appendChild(tombolAlat('⧉ Copy', 'Salin angka ' + sebutan + ' ke clipboard', tutup(() => salinIsian(ind, kar)), 'is-copy'));
  isi.appendChild(tombolAlat('✕ Hapus Catatan', 'Hapus semua catatan pada karakteristik ' + kar.label + ' saja',
    tutup(() => hapusCatatan(ind, kar)), 'is-hapus-catatan'));
  lain.appendChild(isi);
  bar.appendChild(lain);
  return bar;
}

/** Awalan kunci CATATAN satu karakteristik: kode tabel hasil, atau 'elas' untuk Elastisitas. */
const awalanCatatan = kar => (kar.elasMode ? 'elas' : kar.proj) + '|';

const kunciCatatan = kar => Object.keys(CATATAN).filter(k => k.indexOf(awalanCatatan(kar)) === 0);

/** Hapus catatan SATU karakteristik saja, sesudah konfirmasi "Ya" (tanpa hitung ulang). */
function hapusCatatan(ind, kar) {
  const n = kunciCatatan(kar).length;
  if (!n) {
    notify('warn', 'Belum ada catatan', 'Karakteristik <b>' + esc(kar.label) + '</b> belum punya catatan untuk dihapus.');
    return;
  }
  konfirmasi('Hapus ' + n + ' catatan ' + kar.label + '?',
    'Semua catatan pada <b>' + esc(ind.judul) + ' · ' + esc(kar.label) + '</b> akan dihapus. ' +
    'Catatan karakteristik lain tidak ikut terhapus.',
    () => {
      const kunci = kunciCatatan(kar);
      if (!kunci.length) return;
      kunci.forEach(k => { delete CATATAN[k]; });
      render();
      notify('ok', 'Catatan dihapus', kunci.length + ' catatan ' + esc(kar.label) + ' sudah dihapus.');
    }, { bahaya: true });
}

/** Hanya tombol Rumus (untuk blok tanpa isian). */
function alatRumus(kunciRumus) {
  const bar = el('div', 'alat-bar');
  bar.appendChild(tombolRumus(kunciRumus));
  return bar;
}

/** Tombol Rumus: popup muncul saat disorot/difokus, hilang saat kursor pergi; klik menguncinya. */
function tombolRumus(kunciRumus) {
  const b = tombolAlat('Rumus', 'Lihat rumus', t => { sembunyikanRumusMelayang(); bukaRumus(kunciRumus, t); }, 'is-rumus');
  b.dataset.rumus = kunciRumus;
  b.onmouseenter = () => tampilRumusMelayang(kunciRumus, b);
  b.onmouseleave = () => jadwalSembunyiRumus();
  b.onfocus = () => tampilRumusMelayang(kunciRumus, b);
  b.onblur = () => jadwalSembunyiRumus();
  return b;
}

/** Isi blok isian sebagai teks tab-separated (koma desimal, siap ditempel di Excel). */
function teksIsian(ind, kar) {
  const b = bucketLaju(ind, kar);
  return labelIsian(ind, kar).map(l => (b[l] || [])
    .map(v => (RTK.isNum(v) ? String(v).replace('.', ',') : '')).join('\t')).join('\n');
}

/** Sebutan isian untuk judul jendela: "Laju", "Elastisitas", atau "Laju PDRB". */
function sebutanIsian(ind, kar) {
  if (kar.elas || kar.elasMode) return 'Elastisitas';
  if (ind.pdrbMode) return 'Laju PDRB';
  return 'Laju';
}

function salinIsian(ind, kar) {
  const teks = teksIsian(ind, kar);
  const n = labelIsian(ind, kar).length;
  const berhasil = () => notify('ok', sebutanIsian(ind, kar) + ' disalin',
    n + ' baris × ' + tahunProyeksi().length + ' tahun. Tempel di Excel, atau pakai tombol <b>Paste</b>.');
  const manual = () => {
    MODAL = { jenis: 'salin', teks, ind: ind.id, kar: kar.id };
    fokusBerikut = 'modalTa';
    render();
  };
  const clip = typeof navigator !== 'undefined' && navigator.clipboard;
  if (clip && typeof clip.writeText === 'function') clip.writeText(teks).then(berhasil, manual);
  else manual();
}

/** Tombol Paste selalu membuka jendela Paste (clipboard tidak dibaca diam-diam). */
function tempelIsian(ind, kar) {
  MODAL = { jenis: 'tempel', teks: '', ind: ind.id, kar: kar.id };
  fokusBerikut = 'modalTa';
  render();
}

/**
 * Ringkasan tempelan terhadap ukuran yang dibutuhkan (nBaris × nKolom).
 * @returns {{grid, nBaris, nKolom, nAngka, jenis:'kosong'|'ok'|'warn'|'bad', pesan}}
 */
function ringkasTempel(teks, nBaris, nKolom) {
  const grid = bacaTempel(teks);
  const r = grid.length;
  const k = grid.reduce((m, row) => Math.max(m, row.length), 0);
  let nAngka = 0, adaKosong = false;
  grid.forEach((row, i) => {
    if (i >= nBaris) return;
    for (let j = 0; j < Math.min(nKolom, row.length); j++) {
      if (row[j] !== null) nAngka++; else adaKosong = true;
    }
    if (row.length < nKolom) adaKosong = true;
  });
  const hasil = { grid, nBaris: r, nKolom: k, nAngka };
  if (!String(teks || '').trim()) return Object.assign(hasil, { jenis: 'kosong',
    pesan: 'Belum ada data — klik kotak di atas lalu tekan <b>Ctrl+V</b>.' });
  if (!nAngka) return Object.assign(hasil, { jenis: 'bad',
    pesan: 'Tidak ada angka yang terbaca. Salin sel angkanya saja dari Excel.' });
  if (r === nBaris && k === nKolom && !adaKosong) return Object.assign(hasil, { jenis: 'ok',
    pesan: '<b>' + r + ' baris × ' + k + ' kolom</b> terbaca — pas, siap diterapkan.' });
  const catatan = [];
  if (r < nBaris) catatan.push('baris ke-' + (r + 1) + ' dan seterusnya tidak berubah');
  if (r > nBaris) catatan.push((r - nBaris) + ' baris terakhir diabaikan');
  if (k > nKolom) catatan.push('kolom ke-' + (nKolom + 1) + ' dan seterusnya diabaikan');
  if (adaKosong) catatan.push('sel yang kosong tidak mengubah nilai lama');
  return Object.assign(hasil, { jenis: 'warn',
    pesan: 'Terbaca <b>' + r + ' baris × ' + k + ' kolom</b> (dibutuhkan ' + nBaris + ' × ' + nKolom + ') — ' +
      catatan.join('; ') + '.' });
}

/** Teks tempelan Excel (Tab/Enter, atau titik koma) → grid angka; kolom label & baris tahun dilewati. */
function bacaTempel(teks) {
  return String(teks || '').replace(/\r/g, '').split('\n')
    .filter(b => b.trim() !== '')
    .map(b => {
      let sel = b.split('\t');
      if (sel.length === 1) sel = b.split(';');
      if (sel.length && String(sel[0]).trim() !== '' && angkaIsian(sel[0]) === null) sel = sel.slice(1);
      return sel.map(angkaIsian);
    })
    .filter(r => !(r.length && r.every(v => v !== null && Number.isInteger(v) && v >= 1990 && v <= 2100)));
}

/**
 * Pasang angka ke isian mulai baris & kolom pertama, lalu hitung ulang.
 * sumber: teks tempelan Excel, atau grid angka dari tabel jendela Paste (null = tidak diubah).
 */
function terapkanTempel(ind, kar, sumber) {
  const grid = Array.isArray(sumber) ? sumber : bacaTempel(sumber);
  const labs = labelIsian(ind, kar), b = bucketLaju(ind, kar), nK = tahunProyeksi().length;
  let n = 0;
  grid.forEach((row, i) => {
    if (i >= labs.length) return;
    const vals = b[labs[i]] || (b[labs[i]] = new Array(nK).fill(0));
    row.forEach((v, j) => {
      if (j < nK && v !== null) { vals[j] = v; n++; delete USULAN[awalanIsian(kar) + '|' + labs[i] + '|' + j]; }
    });
  });
  if (!n) {
    notify('warn', 'Tidak ada angka yang ditempel',
      'Salin sel angka dari Excel (tanpa judul kolom), lalu tekan <b>Paste</b> lagi.');
    return 0;
  }
  MODAL = null;
  hitungUlang();
  render();
  notify('ok', 'Angka ditempel', n + ' sel diperbarui lalu dihitung ulang.');
  return n;
}

/** Kembalikan isian karakteristik ini ke nilai awal saat Hitung, lalu hitung ulang. */
function resetIsian(ind, kar) {
  const awal = bucketAwal(ind, kar), b = bucketLaju(ind, kar);
  if (!awal) { notify('warn', 'Belum ada nilai awal', 'Tekan Hitung lebih dulu.'); return; }
  labelIsian(ind, kar).forEach(l => { if (awal[l]) b[l] = awal[l].slice(); });
  // Tanda usulan Auto Adj karakteristik ini ikut hilang (angkanya kembali ke nilai awal).
  const pref = awalanIsian(kar) + '|';
  Object.keys(USULAN).forEach(k => { if (k.indexOf(pref) === 0) delete USULAN[k]; });
  if (ind.pdrbMode) { P.trenSektor = {}; if (P.trenUmum) P.trenUmum.aktif = false; }
  hitungUlang();
  render();
  notify('ok', 'Isian dikembalikan', kar.label + ' kembali ke nilai awal saat Hitung, lalu dihitung ulang.');
}

/* — Jendela Paste (dan salin manual) — */
