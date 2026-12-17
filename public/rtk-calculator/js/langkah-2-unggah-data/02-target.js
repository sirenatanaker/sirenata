/* ═══ js/langkah-2-unggah-data/02-target.js — Kartu Target (ubah, Copy & Paste)
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/06-konfigurasi-awal-target-perbarui.js ═══ */
'use strict';

/* ── Tabel Target (Langkah 2) ─────────────────────────────────────── */
/** Indikator bertarget, urut & bernama sama dengan peta target di engine.js (C['_TARGET']). */
const INDIKATOR_TARGET = [
  ['Penduduk Usia Kerja (PUK)', 'PUK', 'orang'],
  ['Tingkat Partisipasi Angkatan Kerja (TPAK)', 'TPAK', '%'],
  ['Angkatan Kerja (AK)', 'AK', 'orang'],
  ['Kesempatan Kerja (KK)', 'KK', 'orang'],
  ['Penganggur Terbuka (PT)', 'PT', 'orang'],
  ['Tingkat Penganggur Terbuka (TPT)', 'TPT', '%']
];

/** Angka target untuk kotak isian: pemisah ribuan titik, desimal koma (maks. 2 angka). */
function fmtAngkaTarget(v) {
  return RTK.isNum(v) ? v.toLocaleString('id-ID', { maximumFractionDigits: 2 }) : '';
}

/** Ketikan target → angka; '' → null; tidak sah → NaN. Terima "1.234.567", "61,26", "61.26", "1234567". */
function bacaAngkaTarget(s) {
  let t = String(s == null ? '' : s).trim().replace(/\s/g, '');
  if (!t) return null;
  if (/^-?\d{1,3}(\.\d{3})+(,\d+)?$/.test(t)) t = t.replace(/\./g, '').replace(',', '.');
  else t = t.replace(',', '.');
  return /^-?\d+(\.\d+)?$/.test(t) ? parseFloat(t) : NaN;
}

/**
 * Kartu "Target" di Langkah 2: indikator bertarget × tahun proyeksi, bisa diedit langsung.
 * Nilai disimpan menurut tahun di BERKAS.target (sumber yang sama dengan sheet Target berkas),
 * dipakai engine saat Hitung (TARGET → Selisih, Auto Adj) dan ikut tertulis di Unduh Data.
 * Mengubah target tidak mengubah rumus; hasil perlu Hitung ulang supaya Selisih ikut berubah.
 */
function kartuTarget(refs) {
  if (!BERKAS || !BERKAS.param) return null;
  const pr = BERKAS.param;
  if (!isFinite(pr.pA) || !isFinite(pr.pZ) || pr.pZ < pr.pA || pr.pZ - pr.pA > 40) return null;
  if (!BERKAS.target) BERKAS.target = {};
  if (!BERKAS.targetAwal) BERKAS.targetAwal = JSON.parse(JSON.stringify(BERKAS.target));
  const tahun = []; for (let y = pr.pA; y <= pr.pZ; y++) tahun.push(y);
  const nilai = (ind, y) => { const t = BERKAS.target[ind]; return t && t.perTahun ? t.perTahun[y] : undefined; };
  const samaDgnAwal = () => JSON.stringify(BERKAS.target) === JSON.stringify(BERKAS.targetAwal);

  const k = el('div', 'ug-form tg-kartu');
  k.id = 'kartuTarget';
  const kep = el('div', 'ug-form-h');
  const kj = el('div');
  kj.appendChild(el('h3', 'ug-h3', 'Target'));
  kj.appendChild(el('span', 'ug-sub', 'Terisi dari sheet Target berkas. Ubah angkanya langsung di sini bila perlu, lalu tekan Hitung.'));
  kep.appendChild(kj);
  const reset = el('button', 'ug-btn ug-btn-sekunder ug-btn-timbul ug-reset');
  reset.type = 'button'; reset.id = 'btnTargetAwal';
  reset.innerHTML = SVG_UG.ulang + 'Kembalikan dari berkas';
  // 17 Des (Gilang): tidak langsung dijalankan; konfirmasi Ya / Kembali dulu.
  reset.onclick = () => konfirmasi('Kembalikan Target ke isi berkas?',
    'Semua angka Target yang diubah di layar (diketik atau di-Paste) akan diganti angka dari sheet Target berkas' +
    (BERKAS.nama ? ' <b>' + esc(BERKAS.nama) + '</b>' : '') + '. Sesudah itu tekan Hitung lagi.',
    () => {
      BERKAS.target = JSON.parse(JSON.stringify(BERKAS.targetAwal));
      delete BERKAS.ditempel;   // angka kembali ke isi berkas → tanda sel hasil Paste ikut hilang
      BERKAS.diterapkan = false; jadwalSimpan(); render();
    }, { bahaya: true, ya: 'Ya, kembalikan' });
  // Copy & Paste seperti mesin mentor (Perubahan Laju Pertumbuhan: ⎘ Copy, 📋 Paste) — 16 Des, permintaan Gilang.
  const alat = el('div', 'tg-alat');
  const bCopy = el('button', 'ug-btn ug-btn-sekunder ug-btn-timbul tg-btn-copy', '⧉ Copy');
  bCopy.type = 'button'; bCopy.id = 'btnTargetCopy';
  bCopy.title = 'Copy isi tabel Target (' + INDIKATOR_TARGET.length + ' baris × ' + tahun.length + ' kolom) ke clipboard';
  bCopy.onclick = salinTarget;
  const bPaste = el('button', 'ug-btn ug-btn-sekunder ug-btn-timbul tg-btn-paste', '⎘ Paste');
  bPaste.type = 'button'; bPaste.id = 'btnTargetPaste';
  bPaste.title = 'Paste angka target dari Excel, mulai dari sel yang dipilih (belum memilih sel: pojok kiri atas, PUK ' + tahun[0] + ')';
  bPaste.onclick = tempelTarget;
  alat.appendChild(bCopy);
  alat.appendChild(bPaste);
  alat.appendChild(reset);
  kep.appendChild(alat);
  k.appendChild(kep);

  const gulir = el('div', 'tg-gulir');
  const t = el('table', 'tg-tabel' + (BERKAS.disalin ? ' is-disalin' : ''));
  t.id = 'tabelTarget';
  const thead = el('thead'); const trh = el('tr');
  trh.appendChild(el('th', 'tg-ind', 'Indikator'));
  tahun.forEach(y => trh.appendChild(el('th', null, String(y))));
  thead.appendChild(trh); t.appendChild(thead);
  const tb = el('tbody');
  const salah = el('div', 'ug-field-err tg-salah');
  const tandai = () => {
    const beda = !samaDgnAwal();
    reset.hidden = !beda; aturKelas(reset, 'is-sembunyi', !beda);
  };
  const nilaiAwal = (ind, y) => { const t = BERKAS.targetAwal[ind]; return t && t.perTahun ? t.perTahun[y] : undefined; };
  /**
   * Sel Target satu tahun — mekanik disalin dari mesin mentor (PUK → Perubahan Laju Pertumbuhan,
   * step3-ui-components.js; 16 Des, permintaan Gilang):
   * - diklik: angka tampil penuh (koma desimal) dan seluruhnya terpilih; keluar sel: tampil rapi lagi;
   * - ↑/↓ menaikkan/menurunkan sebesar digit di letak kursor (langkahKursor), kursor tetap; ←/→ memindah kursor;
   * - Enter menyimpan lalu pindah ke baris bawah; Esc membatalkan, kembali ke angka saat sel mulai disunting;
   * - dikosongkan → kembali ke angka dari berkas (cara mentor: override manual dibuang);
   * - sel yang berbeda dari berkas bertanda biru (segitiga di pojok + garis bawah), seperti cell-beda-berkas mentor.
   * Rumus tidak tersentuh: angka hanya disimpan di BERKAS.target dan dipakai saat Hitung.
   */
  const selTarget = (ind, singkat, satuan, r, c, y) => {
    // 17 Des (Gilang): sel terpilih (titik mulai Paste) bergaris tepi; sel hasil Paste bergaris tepi berwarna sampai Hitung.
    const terpilih = BERKAS.selTarget && BERKAS.selTarget.r === r && BERKAS.selTarget.c === c;
    const td = el('td', 'tg-sel' + (terpilih ? ' is-terpilih' : '') +
      (BERKAS.ditempel && BERKAS.ditempel[ind + '|' + y] ? ' is-ditempel' : ''));
    const i = el('input', 'tg-in');
    i.type = 'text'; i.id = 'tg-' + r + '-' + y;
    i.setAttribute('inputmode', 'decimal');
    i.setAttribute('aria-label', 'Target ' + singkat + ' ' + y);
    const awal = nilaiAwal(ind, y);
    const penuh = v => (RTK.isNum(v) ? String(v).replace('.', ',') : '');
    const tandaiSel = () => {
      const v = nilai(ind, y);
      const beda = RTK.isNum(awal) ? !(RTK.isNum(v) && Math.abs(v - awal) < 1e-9) : RTK.isNum(v);
      aturKelas(td, 'is-beda-berkas', beda);
      td.title = beda ? 'Sudah diubah dari berkas. Isi berkas: ' + (RTK.isNum(awal) ? fmtAngkaTarget(awal) : 'kosong') +
        '. Kosongkan sel untuk kembali ke angka berkas.' : '';
    };
    const sah = v => !(Number.isNaN(v) || (v !== null && v < 0) || (v !== null && satuan === '%' && v > 100));
    /** Simpan angka v (null = kembali ke angka berkas). @returns {boolean} tersimpan */
    // 17 Des (arahan mentor): angka hasil Paste bebas. bebas = true → aturan 0 ke atas / 0–100% dilewati.
    const pasang = (v, bebas) => {
      if (!bebas && !sah(v)) {
        aturKelas(i, 'is-salah', true);
        salah.textContent = 'Target ' + singkat + ' ' + y + ' tidak sah: isi angka ' +
          (satuan === '%' ? '0–100 (%)' : '0 atau lebih') + ', atau kosongkan untuk kembali ke angka berkas.';
        return false;
      }
      aturKelas(i, 'is-salah', false); salah.textContent = '';
      const baru = v === null ? (RTK.isNum(awal) ? awal : null) : v;
      const sebelum = nilai(ind, y);
      if (!BERKAS.target[ind]) BERKAS.target[ind] = { perTahun: {} };
      if (!BERKAS.target[ind].perTahun) BERKAS.target[ind].perTahun = {};
      if (baru === null) delete BERKAS.target[ind].perTahun[y]; else BERKAS.target[ind].perTahun[y] = baru;
      if (!Object.keys(BERKAS.target[ind].perTahun).length) delete BERKAS.target[ind];
      BERKAS.adaTarget = Object.keys(BERKAS.target).length > 0;
      BERKAS.diterapkan = false;
      // Seperti Excel: mengubah isi sel menghapus garis putus-putus Copy (keluar sel tanpa mengubah: tetap).
      if ((RTK.isNum(sebelum) ? sebelum : null) !== baru) hapusTandaSalin();
      jadwalSimpan(); tandai(); tandaiSel();
      if (refs && refs.hint) {
        refs.hint.className = 'ug-sub ug-hint';
        refs.hint.textContent = 'Target diubah. Tekan Hitung supaya Selisih di Lembar Kerja ikut berubah.';
      }
      return true;
    };
    let mulai;           // angka saat sel mulai disunting (acuan Esc)
    let batal = false;   // Esc: blur sesudahnya tidak menyimpan
    let dariTempel = false;   // 17 Des: isi sel berasal dari Ctrl+V satu angka → disimpan apa adanya
    i.value = fmtAngkaTarget(nilai(ind, y));
    i.onfocus = () => {
      mulai = nilai(ind, y); batal = false;
      i.value = penuh(mulai);
      if (i.select) i.select();
      // Sel ini menjadi titik mulai Paste (tetap diingat sesudah tombol Paste diklik).
      BERKAS.selTarget = { r, c };
      $$('#tabelTarget .tg-sel.is-terpilih').forEach(s => aturKelas(s, 'is-terpilih', false));
      aturKelas(td, 'is-terpilih', true);
    };
    // Ctrl+V di sel: tempelan beberapa sel dari Excel (ada Tab / baris baru) disebar mulai dari sel ini ke kanan & bawah,
    // seperti Excel. Tempelan satu angka tetap masuk ke sel ini seperti mengetik biasa.
    i.onpaste = e => {
      const cd = e && (e.clipboardData || (typeof window !== 'undefined' && window.clipboardData));
      const teks = cd && typeof cd.getData === 'function' ? cd.getData('text') : '';
      if (!/[\t\n]/.test(String(teks || '').replace(/(\r?\n)+$/, ''))) { dariTempel = true; return; }
      if (e.preventDefault) e.preventDefault();
      batal = true;   // blur saat render ulang tidak menimpa hasil Paste dengan isi kotak ini
      tempelTargetDari(teks, r, c);
    };
    i.onblur = () => {
      if (batal) { batal = false; return; }
      const v = bacaAngkaTarget(i.value);
      // Angka yang tidak diubah (mis. hasil Paste 123.456 di TPAK) tidak diperiksa ulang saat sel ditinggalkan.
      const kini = nilai(ind, y);
      const sama = RTK.isNum(v) && RTK.isNum(kini) && Math.abs(v - kini) < 1e-9;
      const bebas = dariTempel || sama;
      dariTempel = false;
      if (pasang(v, bebas)) i.value = fmtAngkaTarget(nilai(ind, y));
    };
    i.onkeydown = e => {
      if (e.key === 'Enter') {
        if (e.preventDefault) e.preventDefault();
        const bawah = document.getElementById('tg-' + (r + 1) + '-' + y);
        if (bawah && bawah.focus) bawah.focus(); else if (i.blur) i.blur();
      } else if (e.key === 'Escape') {
        if (e.stopPropagation) e.stopPropagation();
        hapusTandaSalin();   // seperti Excel: Esc menghapus garis putus-putus Copy
        batal = true;
        const kini = nilai(ind, y);
        if (kini !== mulai) pasang(RTK.isNum(mulai) ? mulai : null);
        aturKelas(i, 'is-salah', false); salah.textContent = '';
        i.value = fmtAngkaTarget(nilai(ind, y));
        if (i.blur) i.blur();
      } else if (e.key === 'ArrowUp' || e.key === 'ArrowDown') {
        if (e.preventDefault) e.preventDefault();
        const pos = typeof i.selectionStart === 'number' ? i.selectionStart : String(i.value).length;
        const tertulis = bacaAngkaTarget(i.value);
        const dasar = RTK.isNum(tertulis) ? tertulis : RTK.isNum(nilai(ind, y)) ? nilai(ind, y) : 0;
        // toPrecision(15): target bisa ratusan ribu dengan banyak desimal (535056,493124433) — 12 digit memotong desimalnya;
        // 15 digit tetap membuang sisa pembulatan biner (0,433 + 0,01 = 0,443).
        const v = parseFloat((dasar + (e.key === 'ArrowUp' ? 1 : -1) * langkahKursor(i.value, pos)).toPrecision(15));
        if (!pasang(v)) return;
        i.value = penuh(v);
        // Kursor kembali ke letak semula (dibatasi panjang angka baru), seperti mesin mentor.
        const p = Math.min(pos, i.value.length);
        if (typeof i.setSelectionRange === 'function') i.setSelectionRange(p, p);
      }
      // ←/→ tidak dicegat: kursor berpindah biasa untuk memilih digit yang akan dinaikkan/diturunkan.
    };
    tandaiSel();
    td.appendChild(i);
    return td;
  };
  INDIKATOR_TARGET.forEach(([ind, singkat, satuan], r) => {
    const tr = el('tr');
    const th = el('th', 'tg-ind');
    th.setAttribute('scope', 'row');
    th.innerHTML = '<b>' + esc(singkat) + '</b> <span class="tg-sat">(' + esc(satuan) + ')</span>';
    th.title = ind;
    tr.appendChild(th);
    tahun.forEach((y, c) => {
      tr.appendChild(selTarget(ind, singkat, satuan, r, c, y));
    });
    tb.appendChild(tr);
  });
  t.appendChild(tb);
  gulir.appendChild(t);
  k.appendChild(gulir);
  k.appendChild(salah);
  tandai();
  return k;
}

/* ── Copy & Paste tabel Target — cara mesin mentor ─────────────────────
   Disalin dari mesin mentor (step3-indikator-shared.js tombol "⎘ Copy" / "📋 Paste" Perubahan Laju
   Pertumbuhan; step3-ui-components.js _directLajuPaste & _showLajuPasteDialog), 16 Des, permintaan Gilang:
   - Copy: isi tabel sebagai teks Tab/Enter, desimal koma, siap ditempel di Excel;
   - Paste: clipboard langsung dibaca; diblokir → pesan saja; gagal karena alasan lain → jendela tempel manual;
   - "1.234,56" dan "1,234.56" sama-sama terbaca; sel bukan angka dilewati.
   17 Des (permintaan Gilang, pilihan B) — Paste seperti Excel:
   - tempelan dipasang MULAI DARI SEL YANG DIPILIH (BERKAS.selTarget; belum memilih = pojok kiri atas, PUK tahun
     pertama), menyebar ke kanan & ke bawah apa adanya; yang melewati tepi tabel diabaikan (dulu: selalu dari
     baris PUK, kolom diambil dari kanan);
   - baris kosong di tempelan TIDAK dibuang (dulu dibuang sehingga baris di bawahnya naik ke indikator yang salah),
     dan Tab di awal tidak terpotong (dulu .trim() menggeser kolom pertama); sel kosong = angka lama tetap;
   - Ctrl+V langsung di sel juga menyebar mulai dari sel itu (onpaste di kartuTarget);
   - tanda: sesudah Copy tabel bergaris putus-putus (BERKAS.disalin; hilang saat Paste, sel diubah, atau Esc);
     sel hasil Paste bergaris tepi berwarna (BERKAS.ditempel) sampai Hitung ditekan (08-hitung.js).
   17 Des (Gilang, arahan mentor): Paste di Target BEBAS mengikuti isi salinan pengguna: angka negatif dan persen > 100
   tidak lagi ditolak atau ditandai merah. Hanya sel yang bukan angka yang tidak bisa masuk. Rumus tidak tersentuh. */

/** Hapus tanda garis putus-putus Copy di tabel Target (tanpa menggambar ulang halaman). */
function hapusTandaSalin() {
  if (!BERKAS || !BERKAS.disalin) return;
  BERKAS.disalin = false;
  const t = $('#tabelTarget');
  if (t) aturKelas(t, 'is-disalin', false);
}

/** Tahun proyeksi berkas (kolom tabel Target). */
function tahunTarget() {
  const pr = BERKAS && BERKAS.param;
  const th = [];
  if (pr && isFinite(pr.pA) && isFinite(pr.pZ)) for (let y = pr.pA; y <= pr.pZ; y++) th.push(y);
  return th;
}

/** Isi tabel Target sebagai teks Tab/Enter (koma desimal), seperti Copy mentor. */
function teksTarget() {
  const th = tahunTarget();
  return INDIKATOR_TARGET.map(([ind]) => th.map(y => {
    const t = BERKAS.target && BERKAS.target[ind];
    const v = t && t.perTahun ? t.perTahun[y] : undefined;
    return RTK.isNum(v) ? String(v).replace('.', ',') : '';
  }).join('\t')).join('\r\n');
}

function salinTarget() {
  if (!BERKAS) return;
  const clip = typeof navigator !== 'undefined' && navigator.clipboard;
  const gagal = () => notify('warn', 'Gagal copy', 'Izinkan akses clipboard di browser.');
  if (!clip || typeof clip.writeText !== 'function') { gagal(); return; }
  clip.writeText(teksTarget()).then(
    () => {
      // Tanda seperti Excel: garis putus-putus di sekeliling tabel yang di-copy.
      BERKAS.disalin = true;
      const t = $('#tabelTarget');
      if (t) aturKelas(t, 'is-disalin', true);
      notify('ok', 'Target di-copy', INDIKATOR_TARGET.length + ' baris target berhasil di-copy ke clipboard.');
    },
    gagal);
}

/** Satu sel tempelan → angka (cara mentor: pemisah desimal = tanda terakhir di antara koma & titik); NaN = dilewati. */
function angkaTempelTarget(sel) {
  let s = String(sel == null ? '' : sel).trim().replace(/%/g, '').replace(/\s/g, '');
  const koma = s.lastIndexOf(','), titik = s.lastIndexOf('.');
  if (koma > titik) s = s.replace(/\./g, '').replace(/,/g, '.');
  else if (titik > koma) s = s.replace(/,/g, '');
  s = s.replace(/[^0-9.\-]/g, '');
  return parseFloat(s);
}

/**
 * Teks tempelan Excel → kisi baris × kolom. Hanya baris baru PENUTUP yang dibuang (Excel selalu menambahkannya);
 * baris kosong di tengah dan Tab di awal baris dipertahankan supaya posisi tiap angka tidak bergeser.
 */
function kisiTempelTarget(teks) {
  const s = String(teks == null ? '' : teks).replace(/(\r?\n)+$/, '');
  return s === '' ? [] : s.split(/\r?\n/).map(r => r.split('\t'));
}

/** Ukuran tempelan (baris × kolom) untuk keterangan jendela tempel. */
function ukuranTempelTarget(teks) {
  const g = kisiTempelTarget(teks);
  return { r: g.length, k: g.reduce((a, b) => Math.max(a, b.length), 0) };
}

/** Sel titik mulai Paste: sel terpilih terakhir, atau pojok kiri atas (PUK, tahun proyeksi pertama). */
function selMulaiTarget() {
  const s = BERKAS && BERKAS.selTarget;
  const nK = tahunTarget().length;
  return s && s.r >= 0 && s.r < INDIKATOR_TARGET.length && s.c >= 0 && s.c < nK ? { r: s.r, c: s.c } : { r: 0, c: 0 };
}

/**
 * Pasang teks tempelan Excel ke tabel Target, mulai dari sel (r0, c0) ke kanan & ke bawah (seperti Excel).
 * Sel kosong: angka lama tetap. Angka apa pun masuk apa adanya (17 Des: negatif & persen > 100 tidak lagi ditolak);
 * hanya sel yang bukan angka yang dilewati. Di luar tepi tabel: diabaikan.
 * @returns {{diisi:number, dilewati:number, diLuar:number}}
 */
function terapkanTempelTarget(teks, r0, c0) {
  const th = tahunTarget();
  if (r0 == null || c0 == null) { const m = selMulaiTarget(); r0 = m.r; c0 = m.c; }
  const grid = kisiTempelTarget(teks);
  const ditempel = {};
  let diisi = 0, dilewati = 0, diLuar = 0;
  grid.forEach((baris, ri) => {
    baris.forEach((sel, ci) => {
      if (String(sel).trim() === '') return;
      const r = r0 + ri, c = c0 + ci;
      if (r >= INDIKATOR_TARGET.length || c >= th.length) { diLuar++; return; }
      const [ind] = INDIKATOR_TARGET[r];
      const v = angkaTempelTarget(sel);
      if (isNaN(v)) { dilewati++; return; }   // 17 Des: dulu juga v < 0 dan persen > 100 → dilewati
      if (!BERKAS.target[ind]) BERKAS.target[ind] = { perTahun: {} };
      if (!BERKAS.target[ind].perTahun) BERKAS.target[ind].perTahun = {};
      BERKAS.target[ind].perTahun[th[c]] = v;
      ditempel[ind + '|' + th[c]] = true;
      diisi++;
    });
  });
  if (diisi) {
    BERKAS.adaTarget = true;
    BERKAS.diterapkan = false;
    // Tanda sel hasil Paste (sampai Hitung); Paste berikutnya menambah tanda. Garis Copy hilang seperti di Excel.
    BERKAS.ditempel = Object.assign(BERKAS.ditempel || {}, ditempel);
    BERKAS.disalin = false;
    jadwalSimpan();
  }
  return { diisi, dilewati, diLuar };
}

/** Pasang tempelan mulai dari sel (r0, c0), gambar ulang, lalu laporkan (dipakai tombol Paste & Ctrl+V di sel). */
function tempelTargetDari(teks, r0, c0) {
  const h = terapkanTempelTarget(teks, r0, c0);
  if (!h.diisi) { notify('warn', 'Tidak ada nilai yang bisa di-paste', 'Cek format angka yang disalin dari Excel.'); return h; }
  render();
  laporTempelTarget(h);
  return h;
}

/** Pesan hasil Paste seperti mentor ("N nilai … berhasil di-paste (M sel diabaikan)"). */
function laporTempelTarget(h) {
  const abai = (h.dilewati || 0) + (h.diLuar || 0);
  notify('ok', 'Target di-paste', h.diisi + ' nilai target berhasil di-paste' +
    (abai ? ' (' + abai + ' sel diabaikan' + (h.diLuar ? ', ' + h.diLuar + ' di antaranya di luar tabel' : '') + ')' : '') +
    '. Tekan <b>Hitung</b> supaya Selisih ikut berubah.');
}

/** Tombol Paste: baca clipboard langsung (cara mentor); gagal bukan karena diblokir → jendela tempel manual. */
async function tempelTarget() {
  if (!BERKAS) return;
  const bukaJendela = () => { MODAL = { jenis: 'tempelTarget', teks: '' }; fokusBerikut = 'modalTa'; render(); };
  const clip = typeof navigator !== 'undefined' && navigator.clipboard;
  if (!clip || typeof clip.readText !== 'function') { bukaJendela(); return; }
  let teks;
  try {
    teks = await clip.readText();
  } catch (err) {
    const ditolak = err && (err.name === 'NotAllowedError' || (err.message && String(err.message).toLowerCase().includes('permission')));
    if (ditolak) {
      notify('warn', 'Akses clipboard diblokir', 'Izinkan akses clipboard di browser untuk menggunakan Paste otomatis.');
      return;
    }
    bukaJendela();
    return;
  }
  if (!teks || !teks.trim()) { notify('warn', 'Clipboard kosong', 'Clipboard kosong atau bukan teks.'); return; }
  const m = selMulaiTarget();
  tempelTargetDari(teks, m.r, m.c);
}

/** Jendela tempel manual (cadangan bila clipboard tidak bisa dibaca), seperti _showLajuPasteDialog mentor. */
function jendelaTempelTarget() {
  const th = tahunTarget();
  const tutup = () => { MODAL = null; render(); };
  const latar = el('div', 'modal-latar');
  latar.onclick = e => { if (e && e.target === latar) tutup(); };
  const m = el('div', 'modal modal-tempel-target');
  m.id = 'modalTempelTarget';
  m.setAttribute('role', 'dialog');
  m.setAttribute('aria-modal', 'true');
  m.setAttribute('aria-label', 'Paste Target dari Excel');
  m.tabIndex = -1;

  const kep = el('div', 'modal-h');
  kep.appendChild(el('div', 'modal-j', 'Paste Target dari Excel'));
  const x = el('button', 'modal-x', '×');
  x.type = 'button'; x.setAttribute('aria-label', 'Tutup'); x.onclick = tutup;
  kep.appendChild(x);
  m.appendChild(kep);

  const mulai = selMulaiTarget();
  const p = el('p', 'modal-p');
  p.innerHTML = 'Salin angka target dari Excel <i>(tanpa judul)</i>, lalu paste di kotak di bawah. Angka dipasang mulai dari sel ' +
    '<b>' + esc(INDIKATOR_TARGET[mulai.r][1]) + ' ' + th[mulai.c] + '</b> ke kanan & ke bawah (tabel: ' +
    INDIKATOR_TARGET.length + ' baris × ' + th.length + ' kolom).';
  m.appendChild(p);
  m.appendChild(el('div', 'modal-meta', 'Baris: ' + INDIKATOR_TARGET.map(t => t[1]).join(', ') + '  |  Kolom: ' + th.join(', ')));

  const ta = el('textarea', 'modal-ta');
  ta.id = 'modalTa';
  ta.rows = 8;
  ta.spellcheck = false;
  ta.setAttribute('aria-label', 'Kotak paste angka target');
  ta.placeholder = 'Paste data dari Excel di sini (Ctrl+V)…';
  ta.value = MODAL.teks || '';
  const info = el('div', 'modal-status tg-tempel-info');
  info.setAttribute('aria-live', 'polite');
  const tampilInfo = (jenis, teks) => {
    info.className = 'modal-status tg-tempel-info' + (jenis ? ' is-' + jenis : '');
    info.textContent = teks;
    info.hidden = !teks;
  };
  const tulisInfo = () => {
    if (!ta.value.trim()) { tampilInfo('', ''); return; }
    const u = ukuranTempelTarget(ta.value);
    tampilInfo('ok', 'Terdeteksi: ' + u.r + ' baris × ' + u.k + ' kolom');
  };
  const terapkan = () => {
    MODAL.teks = ta.value;
    if (!ta.value.trim()) { tampilInfo('bad', 'Kotak paste masih kosong.'); return; }
    const h = terapkanTempelTarget(ta.value);
    if (!h.diisi) { tampilInfo('bad', 'Tidak ada nilai yang bisa di-paste. Cek format angka (titik/koma desimal).'); return; }
    MODAL = null;
    render();
    laporTempelTarget(h);
  };
  ta.oninput = () => { MODAL.teks = ta.value; tulisInfo(); };
  ta.onkeydown = e => { if (e.key === 'Enter' && e.ctrlKey) { if (e.preventDefault) e.preventDefault(); terapkan(); } };
  tulisInfo();
  m.appendChild(ta);
  m.appendChild(info);

  const bar = el('div', 'modal-bar');
  const batal = el('button', 'btn btn-ghost', 'Batal');
  batal.type = 'button'; batal.onclick = tutup;
  const ok = el('button', 'btn btn-ok', '✓ Terapkan');
  ok.type = 'button'; ok.id = 'btnTempelTargetTerapkan'; ok.onclick = terapkan;
  ok.title = 'Pasang angka ke tabel Target (Ctrl+Enter)';
  bar.appendChild(batal);
  bar.appendChild(ok);
  m.appendChild(bar);
  latar.appendChild(m);
  return latar;
}
