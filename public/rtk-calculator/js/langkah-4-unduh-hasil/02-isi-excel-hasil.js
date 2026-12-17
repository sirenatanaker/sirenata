/* ═══ js/langkah-4-unduh-hasil/02-isi-excel-hasil.js — Mengisi Excel hasil dari mesin
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: unduh-template/03-isi-dari-mesin.js, unduh-template/05-template-per-wilayah.js ═══ */
'use strict';

/* ── 3. Isi berkas dari keadaan mesin ─────────────────────────────── */

const RE_ADJ = /^Adj-.*-(\d\.[A-Z]\.\d)$/i;

const angkaAtauNull = v => (typeof v === 'number' && isFinite(v) ? v : null);

const labelSel = v => (v === null || v === undefined ? '' : String(v).trim());

/**
 * Pembaca grid mentah berkas asal (sheet_to_json header:1): tahun dari header
 * baris 2, baris data mulai baris 3 (yang berlabel).
 */
function gridAsli(g) {
  if (!g) return null;
  const hdr = g[1] || [];
  const kol = {};
  hdr.forEach((v, i) => { if (i > 0 && /^\d{4}$/.test(labelSel(v))) kol[+labelSel(v)] = i; });
  const baris = g.slice(2).filter(r => r && labelSel(r[0]));
  return {
    tahun: Object.keys(kol).map(Number).sort((a, b) => a - b), kol, baris,
    /** Nilai asli baris ke-i pada tahun y: angka, null (kosong), atau undefined (tak diketahui). */
    nilai: (i, y) => (baris[i] && y in kol ? angkaAtauNull(baris[i][kol[y]]) : undefined)
  };
}

/** Grid berbentuk tabel bertahun → spec tabel (nilai persis seperti berkas asal). */
function specDariGrid(g) {
  const a = gridAsli(g);
  if (!a || !a.tahun.length) return null;
  return { tahun: a.tahun, baris: a.baris.map(r => ({ label: labelSel(r[0]), nilai: a.tahun.map(y => angkaAtauNull(r[a.kol[y]])) })) };
}

/**
 * Tabel mesin → spec. Label baris memakai ejaan berkas asal bila jumlah barisnya
 * sama (mis. "Perkiraan Laju Pertumbuhan", bukan "Laju PDRB"); angka 0 yang di
 * berkas asal sel kosong (mis. Kabupaten/Kota tanpa data) ditulis kosong lagi.
 */
function specDariTabel(t, asli, excel) {
  const a = gridAsli(asli);
  const labelAsal = a && a.baris.length === t.rows.length ? a.baris.map(r => labelSel(r[0]))
    : excel && excel.rows && excel.rows.length === t.rows.length ? excel.rows.map(r => r.label) : null;
  return {
    tahun: t.years.slice(),
    baris: t.rows.map((r, i) => ({
      label: labelAsal ? labelAsal[i] : r.label,
      nilai: r.vals.map((v, j) => {
        const x = angkaAtauNull(v);
        return x === 0 && a && a.nilai(i, t.years[j]) === null ? null : x;
      })
    }))
  };
}

/**
 * PDRB rupiah per sektor → struktur (%) seperti sheet 2.A.2 / 4.A.2 template:
 * baris sektor = nilai ÷ total sektor × 100, lalu "Jumlah" = 100 dan
 * "PDRB ( miliar )" = total sektor. Pembaginya total sektor (bukan baris Jumlah
 * berkas), supaya strukturnya tepat 100% dan mesin bisa membentuk kembali nilai
 * tiap sektor persis saat berkas ini diunggah ulang.
 */
function strukturDariNilai(t) {
  const sektor = t.rows.filter(r => !RTK.isSkip(r.label));
  const tot = t.years.map((_, i) => sektor.reduce((s, r) => s + (RTK.isNum(r.vals[i]) ? r.vals[i] : 0), 0));
  return {
    years: t.years.slice(),
    rows: sektor.map(r => ({ label: r.label, vals: r.vals.map((v, i) => (RTK.isNum(v) && tot[i] ? v / tot[i] * 100 : null)) }))
      .concat([{ label: 'Jumlah', vals: tot.map(v => (v ? 100 : null)) }, { label: 'PDRB ( miliar )', vals: tot.slice() }])
  };
}

/**
 * Rencana isi tiap sheet dari keadaan mesin sekarang.
 * Hasil: { namaSheet: {jenis:'tabel', spec, cadangan?} | {jenis:'grid', grid} | {jenis:'sel', sel} | {jenis:'target', …} }.
 * Aturan umum: isian yang dikelola mesin ditulis dari keadaan mesin; isian yang
 * tidak dikelola mesin (atau belum diubah sejak Hitung) dikembalikan persis
 * seperti berkas asal. Sheet tanpa isi dibiarkan kosong seperti template.
 */
function rencanaUnduhan(namaLembar) {
  const rencana = {};
  const Y = [];
  for (let y = P.pA; y <= P.pZ; y++) Y.push(y);
  const asli = (typeof LEMBAR_ASLI !== 'undefined' && LEMBAR_ASLI) || {};
  const awal = (typeof LAJU_AWAL !== 'undefined' && LAJU_AWAL) || {};
  const sama = (x, y) => JSON.stringify(x || {}) === JSON.stringify(y || {});
  const proj2hist = {};
  RTK.PUK_KAR.concat(RTK.TPAK_KAR).concat(RTK.KK_KAR).forEach(([proj, hist]) => { proj2hist[proj] = hist; });
  const barisSumber = hist => (RAW[hist] ? RAW[hist].rows.filter(r => !RTK.isSkip(r.label)) : []);
  const deret = (obj, lab) => Y.map((_, i) => angkaAtauNull(((obj || {})[lab] || [])[i]));
  const barisTotal = t => (t && t.rows.length ? t.rows[t.rows.length - 1] : null);
  // Tabel PDRB mesin: laju (%) dan nilai (rupiah) — letaknya berbeda per format berkas.
  const pdrbHist = jenis => ['2.A.1', '2.A.2'].map(k => EXCEL[k] || RAW[k])
    .find(t => t && t.rows && (jenis === 'laju'
      ? /laju/i.test(t.title || '') || t.rows.some(r => /laju pertumbuhan/i.test(r.label))
      : /nilai|miliar/i.test(t.title || '')));

  namaLembar.forEach(nm => {
    const g = asli[nm];
    if (/^daftar isi$/i.test(nm)) {
      // Nama wilayah pindah ke sheet Setting; judul Daftar Isi tanpa nama daerah.
      rencana[nm] = { jenis: 'sel', sel: { B1: 'Data Input RTK Makro' } };
      return;
    }
    if (/^setting$/i.test(nm)) {
      // Sheet Setting DIBACA mesin (rentang tahun & nama wilayah), jadi ditulis parameter yang sedang dipakai
      // (bukan nilai lama berkas) supaya perubahan di Langkah 2 ikut tersimpan. Hanya 5 isian baku
      // (lihat rapikanSetting): baris Tahun Dasar PDRB, Parameter PDRB, dan Provinsi tidak ditulis lagi.
      const cariLama = re => {
        const r = (g || []).find(b => b && re.test(String(b[0] || '').trim()));
        return r && r[1] != null && String(r[1]).trim() ? r[1] : null;
      };
      const nama = P.daerah || cariLama(/^nama wilayah$/i);
      rencana[nm] = { jenis: 'setting', sel: { B2: P.hA, B3: P.hZ, B4: P.pA, B5: P.pZ },
        baris: nama && String(nama).trim() ? [['Nama Wilayah', nama]] : [] };
      return;
    }
    if (/^target$/i.test(nm)) {
      const a = gridAsli(g);
      rencana[nm] = {
        jenis: 'target', tahun: Y,
        nilai: label => {
          const k = labelTargetBaku(label);
          if (k && TARGET[k]) return TARGET[k].map(angkaAtauNull);
          // Indikator yang tidak dikelola mesin (mis. Laju Pertumbuhan Ekonomi): salin dari berkas.
          const i = a ? a.baris.findIndex(r => labelSel(r[0]) === label) : -1;
          return Y.map(y => (i >= 0 ? (a.nilai(i, y) === undefined ? null : a.nilai(i, y)) : null));
        }
      };
      return;
    }
    if (/^\d\.[A-Z]\.\d$/.test(nm)) {
      // Data historis (2.x) tidak diubah mesin: dari berkas asal persis bila ada.
      if (nm.startsWith('2.') && g) {
        const spec = specDariGrid(g);
        rencana[nm] = spec ? { jenis: 'tabel', spec, cadangan: g } : { jenis: 'grid', grid: g };
        return;
      }
      let t;
      if (nm === '2.A.1') t = pdrbHist('laju');
      else if (nm === '2.A.2') { const n = pdrbHist('nilai'); t = n ? strukturDariNilai(n) : null; }
      else if (nm === '4.A.2') t = C[nm] ? strukturDariNilai(C[nm]) : null;
      else t = nm.startsWith('2.') ? (EXCEL[nm] || C[nm]) : (C[nm] || EXCEL[nm]);
      if (t && t.years && t.rows) rencana[nm] = { jenis: 'tabel', spec: specDariTabel(t, g, nm === '4.A.2' ? null : EXCEL[nm]), cadangan: g || (ODD[nm] && ODD[nm].grid) };
      else if (ODD[nm]) rencana[nm] = { jenis: 'grid', grid: ODD[nm].grid };
      else if (g) rencana[nm] = { jenis: 'grid', grid: g };
      return;
    }
    // Laju PDRB & elastisitas: bila belum diubah sejak Hitung, sheet berkas asal dikembalikan apa adanya.
    if (/^Adj-PDRB-|^Adj-Elastisitas/i.test(nm) && g &&
        sama(P.gpdrb, awal.gpdrb) && sama(P.elas, awal.elas)) {
      rencana[nm] = { jenis: 'grid', grid: g };
      return;
    }
    if (/^Adj-PDRB-Blok3/i.test(nm)) {
      const tot = barisTotal(C['4.A.1']);
      if (tot) rencana[nm] = { jenis: 'tabel', spec: { tahun: Y, baris: [{ label: 'Laju pertumbuhan ekonomi TOTAL (%)', nilai: tot.vals.map(angkaAtauNull) }] } };
      return;
    }
    if (/^Adj-PDRB-RentangTren/i.test(nm)) {
      const a = gridAsli(g);
      const sektor = (RAW['2.A.1'] || RAW['2.A.2'] || { rows: [] }).rows.filter(r => !barisJumlah(r.label)).map(r => r.label);
      const labs = Object.keys(P.gpdrb || {}).filter(lab => !barisJumlah(lab) && (!sektor.length || sektor.indexOf(lab) >= 0));
      if (!labs.length) return;
      // Kolom "Tren dari / Tren sampai": rentang tren yang sedang dipakai sektor itu, bila ada.
      const baris = labs.map((lab, i) => {
        const rg = typeof rentangBerlaku === 'function' ? rentangBerlaku(lab) : null;
        return {
          label: a && a.baris[i] ? labelSel(a.baris[i][0]) : lab, nilai: deret(P.gpdrb, lab),
          ekstra: {
            1: rg ? rg.dari : (a && a.baris[i] ? a.baris[i][1] : null),
            2: rg ? rg.sampai : (a && a.baris[i] ? a.baris[i][2] : null)
          }
        };
      });
      const tot = barisTotal(C['4.A.1']);
      if (tot) baris.push({ label: 'Perkiraan Laju Pertumbuhan', nilai: tot.vals.map(angkaAtauNull) });
      rencana[nm] = { jenis: 'tabel', spec: { tahun: Y, baris } };
      return;
    }
    if (/^Adj-Elastisitas/i.test(nm)) {
      const a = gridAsli(g);
      const labs = Object.keys(P.elas || {});
      if (labs.length) rencana[nm] = { jenis: 'tabel', spec: { tahun: Y, baris: labs.map((lab, i) => ({
        label: a && a.baris.length === labs.length ? labelSel(a.baris[i][0]) : lab, nilai: deret(P.elas, lab) })) } };
      return;
    }
    const mAdj = RE_ADJ.exec(nm);
    if (mAdj && P.laju && P.laju[mAdj[1]]) {
      const kode = mAdj[1];
      const a = gridAsli(g);
      const sumber = barisSumber(proj2hist[kode]);
      // Kolom Kunci ("x" = baris dikunci dari Auto Adj) & Catatan ikut ditulis, supaya berkas ini bisa
      // diubah di Excel lalu diunggah lagi tanpa kehilangan kunci dan catatan.
      const kunci = (typeof KUNCI !== 'undefined' && KUNCI) || {};
      const catatan = (typeof CATATAN !== 'undefined' && CATATAN) || {};
      const baris = sumber.map((r, i) => ({
        label: a && a.baris.length === sumber.length ? labelSel(a.baris[i][0]) : r.label,
        nilai: deret(P.laju[kode], r.label).map((v, j) => (v === 0 && a && a.nilai(i, Y[j]) === null ? null : v)),
        ekstraNama: { Kunci: kunci[kode + '|' + r.label] ? 'x' : null, Catatan: catatan[kode + '|' + r.label] || null }
      }));
      rencana[nm] = { jenis: 'tabel', spec: { tahun: Y, baris } };
      return;
    }
    if (g) rencana[nm] = { jenis: 'grid', grid: g };
  });
  return rencana;
}

/** Menerapkan satu rencana ke XML sheet template; mengembalikan XML baru. */
function terapkanRencana(xml, ss, rencana) {
  const lembar = uraiLembar(xml);
  if (rencana.jenis === 'setting') rapikanSetting(lembar, ss);
  if (rencana.jenis === 'sel' || rencana.jenis === 'setting') {
    Object.keys(rencana.sel).forEach(ref => {
      const m = /^([A-Z]+)(\d+)$/.exec(ref);
      setNilai(selDi(lembar, +m[2], kolomKeIndeks(m[1])), rencana.sel[ref]);
    });
    (rencana.baris || []).forEach(([label, nilai]) => pasangBarisSetting(lembar, ss, label, nilai));
  } else if (rencana.jenis === 'tabel') {
    // Bentuk header yang tidak baku (mis. tahun berselang) ditulis sel demi sel dari berkas asal.
    if (!tulisTabel(lembar, ss, rencana.spec) && rencana.cadangan) tulisGrid(lembar, rencana.cadangan, 2);
  } else if (rencana.jenis === 'grid') {
    tulisGrid(lembar, rencana.grid, 2);
  } else if (rencana.jenis === 'target') {
    const nomor = Array.from(lembar.baris.keys()).filter(r => r >= 3).sort((a, b) => a - b);
    const baris = nomor.map(r => labelBaris(lembar, r, ss)).filter(Boolean)
      .map(lab => ({ label: lab, nilai: rencana.nilai(lab) }));
    tulisTabel(lembar, ss, { tahun: rencana.tahun, baris });
  }
  return susunLembar(lembar);
}

/**
 * Daftar kabupaten/kota berkas yang sedang dihitung, untuk sheet Kab/Kota yang dibiarkan kosong di Unduh Data:
 * 1) label baris tabel Kab/Kota berkas (2.C.4 / 2.D.4 / 2.F.8) yang berisi angka;
 * 2) bila tidak ada: daftar resmi provinsinya (wilayah-indonesia.js), mis. "Provinsi Sumatera Utara";
 * 3) bila daerah tidak dikenal: 5 baris kosong (seperti template kosong tanpa provinsi).
 */
function daftarWilayahBerkas() {
  const raw = (typeof RAW !== 'undefined' && RAW) || {};
  for (const k of ['2.C.4', '2.D.4', '2.F.8']) {
    const t = raw[k];
    const baris = t && t.rows ? t.rows.filter(r => !barisJumlah(r.label) && (r.vals || []).some(v => typeof v === 'number' && v !== 0)) : [];
    if (baris.length) return baris.map(r => String(r.label).trim());
  }
  const nama = String((typeof P !== 'undefined' && P && P.daerah) || '').replace(/^provinsi\s+/i, '').trim();
  const w = nama ? wilayahProvinsi(nama) : null;
  return w || ['', '', '', '', ''];
}

/** Template yang sudah diisi keadaan mesin sekarang (JSZip, belum disimpan). */
async function susunBerkasData() {
  const zip = await bukaTemplate();
  const peta = await petaLembar(zip);
  const ssFile = zip.file('xl/sharedStrings.xml');
  const ss = bacaSharedStrings(ssFile ? await ssFile.async('string') : '');
  const rencana = rencanaUnduhan(Object.keys(peta));
  for (const nm of Object.keys(rencana)) {
    const f = zip.file(peta[nm]);
    if (!f) continue;
    zip.file(peta[nm], terapkanRencana(await f.async('string'), ss, rencana[nm]));
  }
  // Sheet yang dibiarkan kosong: judul tahun sheet proyeksi mengikuti rentang proyeksi (historis 2.x tidak),
  // dan sheet berbaris Kabupaten/Kota memakai daftar wilayah berkas ini, bukan daftar bawaan template.
  const Y = [];
  for (let y = P.pA; y <= P.pZ; y++) Y.push(y);
  const wilayah = daftarWilayahBerkas();
  for (const nm of Object.keys(peta)) {
    if (rencana[nm]) continue;
    const f = zip.file(peta[nm]);
    if (!f) continue;
    const lembar = uraiLembar(await f.async('string'));
    let ubah = /^[345]\.[A-Z]\.\d$|^Adj-|^Bantu-/i.test(nm) && samakanTahunKosong(lembar, ss, Y);
    if (lembarWilayah(lembar, ss) && gantiDaftarWilayah(lembar, ss, wilayah)) ubah = true;
    if (ubah) zip.file(peta[nm], susunLembar(lembar));
  }
  await buangBintang(zip);
  return zip;
}

/** Tombol "Unduh Data": template yang diisi data berkas, hasil hitung, dan laju terbaru. */
async function unduhDataTemplate() {
  if (!SIAP) {
    notify('bad', 'Belum ada data untuk diunduh', 'Masukkan berkas Excel lalu tekan <b>Hitung</b> terlebih dahulu.');
    return;
  }
  if (BERKAS && !BERKAS.diterapkan) {
    notify('warn', 'Hasil belum diperbarui',
      'Ada berkas atau parameter baru yang belum dihitung. Tekan <b>Hitung</b> di Langkah 2 — Unggah Data dulu supaya berkas unduhan memakai angka terbaru.');
    return;
  }
  try {
    const zip = await susunBerkasData();
    const blob = await zip.generateAsync({ type: 'blob', mimeType: MIME_XLSX, compression: 'DEFLATE' });
    const daerah = slugNama(P.daerah);
    simpanBerkas(blob, 'T1-Template_RTK_Makro_' + (daerah ? daerah + '_' : '') + 'Full.xlsx');
    notify('ok', 'Data diunduh',
      'Data dan hasil perhitungan sudah tersimpan. Berkas ini bisa dibuka lagi di mesin untuk melanjutkan pekerjaan.');
  } catch (err) {
    notify('bad', 'Data tidak bisa diunduh', esc(String(err && err.message || err)));
  }
}
