/* ═══ js/langkah-3-lembar-kerja/06-pelatihan-auto-adj.js — Tabel Pelatihan & Penempatan, Auto Adj (goal seek)
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/15-lembar-kerja-penempatan-autoadj-audit.js ═══ */
'use strict';

/** Posisi judul "Tabel NN" pada grid. */
function judulTabelGrid(g) {
  const out = [];
  g.forEach((r, i) => {
    const sel = (r || []).find(v => typeof v === 'string' && /^tabel\s+\d+/i.test(v.trim()));
    if (sel) out.push({ i, teks: sel.trim().replace(/\s+/g, ' '), nomor: /^tabel\s+(\d+)/i.exec(sel.trim())[1] });
  });
  return out;
}

/** Keterangan kategori ("Keterangan :" lalu pasangan nomor → nama) per nomor tabel. */
function legendaPelatihan(g) {
  const judul = judulTabelGrid(g);
  const out = [];
  g.forEach((r, i) => (r || []).forEach((v, c) => {
    if (typeof v !== 'string' || !/^keterangan/i.test(v.trim())) return;
    const ju = judul.filter(j => j.i <= i).pop();
    if (!ju) return;
    const peta = {};
    let n = 0;
    for (let k = i + 1; k < g.length; k++) {
      const rr = g[k] || [];
      const no = rr[c], nm = rr[c + 1];
      if (no === null || no === undefined || String(no).trim() === '') break;
      if (typeof nm !== 'string' || !nm.trim()) break;
      peta[String(no).trim()] = nm.trim();
      n++;
    }
    if (n) out.push({ nomor: ju.nomor, peta, n });
  }));
  return out;
}

function blokPelatihan(g, legenda) {
  const judul = judulTabelGrid(g);
  return judul.map((ju, idx) => {
    const akhir = idx + 1 < judul.length ? judul[idx + 1].i : g.length;
    let sub = '', jenis = '', iHdr = -1, cStat = -1;
    for (let i = ju.i + 1; i < akhir && iHdr < 0; i++) {
      (g[i] || []).forEach((v, c) => {
        if (typeof v !== 'string') return;
        const t = v.trim();
        if (!sub && /^di\s+/i.test(t)) sub = t;
        if (!jenis && /^(pelatihan|penempatan)$/i.test(t)) jenis = t.toUpperCase();
        if (iHdr < 0 && /^status$/i.test(t)) { iHdr = i; cStat = c; }
      });
    }
    if (iHdr < 0) return null;
    const hdr = g[iHdr] || [];
    let cJml = -1;
    for (let c = cStat + 1; c < hdr.length; c++) {
      if (typeof hdr[c] === 'string' && /^jumlah$/i.test(hdr[c].trim())) { cJml = c; break; }
    }
    if (cJml < 0) return null;
    const kolom = [];
    for (let c = cStat + 1; c < cJml; c++) {
      if (hdr[c] !== null && hdr[c] !== undefined && String(hdr[c]).trim() !== '') {
        kolom.push({ c, kode: String(hdr[c]).trim(), nama: null });
      }
    }
    const baris = [];
    for (let i = iHdr + 1; i < akhir; i++) {
      const r = g[i] || [];
      const lab = r[cStat];
      if (lab === null || lab === undefined || String(lab).trim() === '') continue;
      const t = String(lab).trim().replace(/\s+/g, ' ');
      const jml = /^jumlah$/i.test(t);
      baris.push({
        label: t, jumlah: jml,
        vals: kolom.map(k => (typeof r[k.c] === 'number' ? r[k.c] : null)),
        total: typeof r[cJml] === 'number' ? r[cJml] : null
      });
      if (jml) break;
    }
    const leg = legenda.find(L => L.nomor === ju.nomor && L.n === kolom.length &&
      kolom.every(k => L.peta[k.kode] !== undefined));
    if (leg) kolom.forEach(k => { k.nama = leg.peta[k.kode]; });
    const jenisAkhir = jenis || (/pelatihan/i.test(ju.teks) ? 'PELATIHAN' : 'PENEMPATAN');
    const grupKolom = leg ? (jenisAkhir === 'PELATIHAN' ? 'Tingkat Pendidikan' : 'Lapangan Usaha') : 'Kategori';
    return {
      judul: ju.teks, sub, jenis: jenisAkhir, grupKolom,
      kolom: kolom.map(k => ({ kode: k.kode, nama: k.nama })),
      baris
    };
  }).filter(b => b && b.baris.length);
}

/* ── Auto Adj (goal seek) ───────────────────────────────────────────
 * Cara mesin mentor (rtk-makro-upload/js/goal-seek.js, autoAdjustOneYear), atas persetujuan
 * pengguna 14 Des 2026. Untuk tiap tahun bertarget (n = tahun − tahun dasar):
 *   proyeksi_i = proyeksi baris bebas dengan isian AWAL (sesudah Hitung: pola historis/berkas)
 *   sisa       = target − Σ proyeksi baris terkunci (dengan isiannya sekarang)
 *   faktor     = sisa ÷ Σ proyeksi_i baris bebas
 *   target_i   = proyeksi_i × faktor  →  laju_i = (target_i ÷ base_i)^(1/n) − 1
 * TPAK dikejar sebagai TPAK agregat (ΣAK ÷ ΣPUK × 100, sama dengan baris "TPAK" di tabel hasil):
 * faktornya dikenakan pada AK tiap golongan umur, jadi TPAK_i baru = TPAK_i awal × faktor.
 * KK (elastisitas): target_i lalu E_i = ((target_i ÷ base_i)^(1/n) − 1) × 100 ÷ laju PDRB_i.
 * Rumus proyeksi engine (R01, R03, R15) tidak berubah — ini hanya cara memilih angka usulan.
 */
/** Batas wajar laju (persen) per jenis, disalin dari BATAS_LAJU mesin mentor; di luar → peringatan. */
const BATAS_WAJAR_ADJ = {
  puk: [-5, 10, 'PUK'], tpak: [-10, 10, 'TPAK'], ak: [-5, 10, 'AK'], kk: [-10, 15, 'KK'], umum: [-20, 30, 'umum']
};

function goalSeek(ind, kar) {
  const tg = C['_TARGET'] && C['_TARGET'][kar.proj];
  if (!tg) return;
  const src = C[kar.hist];
  const iB = src ? src.years.indexOf(P.thDasar) : -1;
  if (iB < 0) {
    notify('bad', 'Auto Adj tidak dijalankan',
      'Tahun dasar ' + P.thDasar + ' tidak ada di tabel <code>' + kar.hist + '</code>, jadi target tidak bisa dikejar.');
    return;
  }
  const tercapai = [], takTercapai = [], sudahPas = [], luarWajar = [];
  const py = []; for (let y = P.pA; y <= P.pZ; y++) py.push(y);
  const bucket = kar.elas ? P.elas : (P.laju[kar.proj] = P.laju[kar.proj] || {});
  const awal = (LAJU_AWAL && (kar.elas ? LAJU_AWAL.elas : LAJU_AWAL.laju[kar.proj])) || {};
  // Baris terkunci (kolom Kunci, disalin dari mesin mentor) tidak digeser; hanya baris lain yang dihitung ulang.
  const pref = awalanIsian(kar);
  const terkunci = lab => !!KUNCI[pref + '|' + lab];
  const barisBebas = src.rows.filter(r => !RTK.isSkip(r.label) && !terkunci(r.label));
  if (!barisBebas.length) {
    notify('warn', 'Auto Adj tidak dijalankan',
      'Semua baris ' + esc(kar.label) + ' dikunci, jadi tidak ada yang bisa digeser. Buka kunci salah satu baris (kolom <b>Kunci</b>) lalu coba lagi.');
    return;
  }

  const iTpak = RTK.TPAK_KAR.findIndex(([k]) => k === kar.proj);
  const pukProj = iTpak >= 0 ? C[RTK.PUK_KAR[iTpak][0]] : null;
  const pukJml = pukProj ? RTK.barisJumlah(pukProj) : null;
  const jenis = kar.elas ? 'kk' : pukProj ? 'tpak' : (ind && BATAS_WAJAR_ADJ[ind.id] ? ind.id : 'umum');
  const batas = BATAS_WAJAR_ADJ[jenis];

  py.forEach((y, i) => {
    const target = tg.target[i];
    if (!RTK.isNum(target)) return;
    const n = y - P.thDasar;
    if (!(n > 0)) { takTercapai.push(y); return; }
    const isianSkrg = lab => (bucket[lab] || [])[i] || 0;
    const isianAwal = lab => { const a = (awal[lab] || [])[i]; return RTK.isNum(a) ? a : isianSkrg(lab); };

    // Satu "unit" per baris: sumbangannya ke total (orang; TPAK: AK) untuk isian tertentu,
    // dan isian yang membuat sumbangannya tepat sama dengan nilai tertentu.
    const unit = [];
    if (pukProj) {
      pukProj.rows.filter(r => !r.isJumlah).forEach(rp => {
        const rt = RTK.cari(src, rp.label);
        if (!rt) return;
        const puk = rp.vals[i], b = rt.vals[iB];
        unit.push({
          lab: rt.label,
          nilai: l => {
            let t = RTK.proyeksiGeometrik(b, l, y, P.thDasar);
            if (!RTK.isNum(t)) return 0;
            t = Math.min(100, Math.max(0, t));            // TPAK sementara 0–100 (urutan engine R01 → R15)
            const a = RTK.akDariPukTpak(puk, t);
            return RTK.isNum(a) ? a : 0;
          },
          isianUntuk: ak => {
            if (!(RTK.isNum(puk) && puk > 0 && RTK.isNum(b) && b > 0 && ak > 0)) return null;
            const t = ak / puk * 100;
            return t > 100 ? null : (Math.pow(t / b, 1 / n) - 1) * 100;
          }
        });
      });
    } else {
      src.rows.filter(r => !RTK.isSkip(r.label)).forEach(r => {
        const b = r.vals[iB];
        const g = kar.elas ? ((P.gpdrb[r.label] || [])[i] || 0) : null;
        unit.push({
          lab: r.label,
          nilai: l => {
            const v = kar.elas ? RTK.kkLapanganUsaha(b, l, g, y, P.thDasar) : RTK.proyeksiGeometrik(b, l, y, P.thDasar);
            return RTK.isNum(v) ? Math.max(0, v) : 0;
          },
          isianUntuk: v => {
            if (!(RTK.isNum(b) && b > 0 && v > 0) || (kar.elas && !g)) return null;
            const laju = (Math.pow(v / b, 1 / n) - 1) * 100;
            return kar.elas ? laju / g : laju;     // E = laju KK ÷ laju PDRB
          }
        });
      });
    }
    // Target dalam satuan sumbangan: TPAK agregat → ΣAK yang dibutuhkan.
    const pukTot = pukJml ? pukJml.vals[i] : null;
    if (pukProj && !(RTK.isNum(pukTot) && pukTot > 0)) { takTercapai.push(y); return; }
    const T = pukProj ? target * pukTot / 100 : target;
    const total = pilih => unit.reduce((s, u) => s + u.nilai(pilih(u.lab)), 0);

    // Selisih tahun ini sudah 0: tidak ada yang digeser dan tidak ada sel yang ditandai usulan.
    if (Math.abs(total(isianSkrg) - T) <= Math.max(1e-6, Math.abs(T) * 1e-9)) { sudahPas.push(y); return; }

    // Baris bebas = tidak dikunci DAN bisa digeser (nilai dasar > 0; KK: laju PDRB sektornya ≠ 0).
    const bebas = unit.filter(u => !terkunci(u.lab) && u.nilai(isianAwal(u.lab)) > 0 && u.isianUntuk(u.nilai(isianAwal(u.lab))) !== null);
    const tetap = unit.filter(u => bebas.indexOf(u) < 0);
    const totTetap = tetap.reduce((s, u) => s + u.nilai(isianSkrg(u.lab)), 0);
    const totBebas = bebas.reduce((s, u) => s + u.nilai(isianAwal(u.lab)), 0);
    const sisa = T - totTetap;
    if (!(totBebas > 0) || !(sisa > 0)) { takTercapai.push(y); return; }
    const faktor = sisa / totBebas;
    const baru = {};
    for (const u of bebas) {
      const l = u.isianUntuk(u.nilai(isianAwal(u.lab)) * faktor);
      if (!RTK.isNum(l)) { takTercapai.push(y); return; }
      baru[u.lab] = l;
    }
    // Periksa maju: total dengan isian baru harus tepat target (mis. TPAK tidak terpotong di 100%).
    const totBaru = total(lab => (lab in baru ? baru[lab] : isianSkrg(lab)));
    if (Math.abs(totBaru - T) > Math.max(1e-6, Math.abs(T) * 1e-9)) { takTercapai.push(y); return; }

    Object.keys(baru).forEach(lab => {
      bucket[lab] = bucket[lab] || new Array(py.length).fill(0);
      bucket[lab][i] = baru[lab];
      USULAN[pref + '|' + lab + '|' + i] = true;   // sel usulan Auto Adj ditandai jingga
      const g = kar.elas ? ((P.gpdrb[lab] || [])[i] || 0) : null;
      const lajuEfektif = kar.elas ? baru[lab] * g : baru[lab];   // KK: laju KK = E × laju PDRB
      if ((lajuEfektif < batas[0] || lajuEfektif > batas[1]) && luarWajar.indexOf(y) < 0) luarWajar.push(y);
    });
    tercapai.push(y);
  });
  hitungUlang();
  render();
  const sebutan = kar.elas ? 'Elastisitas' : 'Laju';
  const catWajar = luarWajar.length
    ? '<br>Sebagian ' + (kar.elas ? 'laju KK (elastisitas × laju PDRB)' : 'laju') + ' usulan di luar batas wajar ' + batas[2] +
      ' (' + fmtAngkaAdj(batas[0]) + '% s.d. ' + fmtAngkaAdj(batas[1]) + '%) pada tahun <b>' + luarWajar.join(', ') + '</b> — periksa lagi targetnya.'
    : '';
  if (takTercapai.length) {
    notify(tercapai.length ? 'warn' : 'bad',
      tercapai.length ? 'Auto Adj: sebagian target tidak tercapai' : 'Auto Adj: target tidak tercapai',
      'Target tahun <b>' + takTercapai.join(', ') + '</b> tidak bisa dikejar dengan faktor pengali' +
      (pukProj ? ' (mis. TPAK golongan umur akan melewati 100%)' : '') +
      (kar.elas ? ' (mis. laju PDRB sektornya 0, sehingga elastisitas tidak menggerakkan KK)' : '') +
      ', atau baris terkunci saja sudah mencapai target. ' + sebutan + ' tahun itu tidak diubah.' +
      (tercapai.length ? '<br>Tahun ' + tercapai.join(', ') + ': Selisih terhadap Target = 0.' : '') + catWajar);
  } else if (tercapai.length) {
    const nKunci = src.rows.filter(r => !RTK.isSkip(r.label) && terkunci(r.label)).length;
    notify(luarWajar.length ? 'warn' : 'ok', 'Auto Adj selesai',
      sebutan + ' ' + kar.label + ' dihitung dengan faktor pengali (cara mesin mentor) sampai Selisih terhadap Target = 0 (' +
      tercapai.join(', ') + '), lalu dihitung ulang.' +
      (nKunci ? ' ' + nKunci + ' baris terkunci tidak digeser.' : '') +
      ' Angka usulan ditandai <b>jingga</b> — periksa sebelum dipakai.' +
      (sudahPas.length ? ' Tahun ' + sudahPas.join(', ') + ' sudah tepat target, tidak digeser.' : '') + catWajar);
  } else if (sudahPas.length) {
    notify('warn', 'Auto Adj: tidak ada yang perlu digeser',
      'Selisih terhadap Target sudah 0 untuk semua tahun bertarget (' + sudahPas.join(', ') + '), jadi ' +
      sebutan.toLowerCase() + ' ' + esc(kar.label) + ' tidak diubah. Ubah dulu laju/elastisitas atau Target ' +
      '(di sheet Target Excel), lalu tekan Auto Adj lagi.');
  }
}

/** Angka batas wajar untuk pesan (koma desimal, tanda minus). */
const fmtAngkaAdj = v => String(v).replace('.', ',').replace('-', '−');
