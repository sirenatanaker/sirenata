/* ═══ js/penulis-xlsx/03-berkas-xlsx.js — Penulis berkas xlsx (dipakai Langkah 1 & 4)
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: unduh-template/04-berkas-xlsx.js ═══ */
'use strict';

/* ── 4. Berkas xlsx (JSZip) ───────────────────────────────────────── */

/** Peta nama sheet → path XML-nya di dalam berkas. */
async function petaLembar(zip) {
  const wb = await zip.file('xl/workbook.xml').async('string');
  const rels = await zip.file('xl/_rels/workbook.xml.rels').async('string');
  const target = {};
  rels.replace(/<Relationship\b([^>]*)\/?>/g, (_, a) => { const at = uraiAtribut(a); target[at.Id] = at.Target; return ''; });
  const peta = {};
  wb.replace(/<sheet\b([^>]*)\/>/g, (_, a) => {
    const at = uraiAtribut(a);
    const t = target[at['r:id']];
    if (t) peta[unescXml(at.name)] = 'xl/' + t.replace(/^\/?xl\//, '');
    return '';
  });
  return peta;
}

/** Isian (fill) kuning di styles.xml dijadikan tanpa warna. */
const tanpaKuning = xml => xml.replace(/<fill>\s*<patternFill patternType="solid">\s*<fgColor rgb="FFFFFF00"\/>[\s\S]*?<\/fill>/gi,
  '<fill><patternFill patternType="none"/></fill>');

/** Template kosong (JSZip) dari aset base64, tanpa warna kuning. */
async function bukaTemplate() {
  if (typeof JSZip === 'undefined') throw new Error('Pustaka JSZip tidak termuat (periksa koneksi internet).');
  if (!window.RTK_TEMPLATE_XLSX) throw new Error('Template Excel tidak termuat (template-rtk-makro.js).');
  const zip = await JSZip.loadAsync(window.RTK_TEMPLATE_XLSX, { base64: true });
  const gaya = zip.file('xl/styles.xml');
  if (gaya) zip.file('xl/styles.xml', tanpaKuning(await gaya.async('string')));
  return zip;
}

const MIME_XLSX = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

/** Menyerahkan berkas ke browser untuk disimpan. */
function simpanBerkas(blob, nama) {
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url; a.download = nama;
  document.body.appendChild(a); a.click(); a.remove();
  setTimeout(() => URL.revokeObjectURL(url), 4000);
}

const slugNama = s => String(s || '').replace(/[^A-Za-z0-9]+/g, '_').replace(/^_+|_+$/g, '');

/** Daftar kabupaten/kota sebuah provinsi (wilayah-indonesia.js); null bila tidak dikenal. */
function wilayahProvinsi(provinsi) {
  const w = (typeof window !== 'undefined' && window.RTK_WILAYAH) || [];
  const p = w.find(x => x.provinsi === provinsi);
  return p ? p.wilayah.slice() : null;
}
