/* ═══ js/langkah-3-lembar-kerja/03-popup-rumus.js — Popup rumus
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/12-lembar-kerja-popup-rumus.js ═══ */
'use strict';

/* — Popup rumus — */

/** Pecahan-pecahan MathML untuk popup rumus. */
const MM = {
  i: s => '<mi>' + s + '</mi>',
  n: s => '<mn>' + s + '</mn>',
  o: s => '<mo>' + s + '</mo>',
  sub: (a, b) => '<msub>' + a + b + '</msub>',
  sup: (a, b) => '<msup>' + a + b + '</msup>',
  frac: (a, b) => '<mfrac>' + a + b + '</mfrac>',
  row: (...x) => '<mrow>' + x.join('') + '</mrow>',
  kurung: (x, l, r) => '<mrow><mo stretchy="true">' + (l || '(') + '</mo>' + x +
    '<mo stretchy="true">' + (r || ')') + '</mo></mrow>',
  blok: (...x) => '<math display="block">' + x.join('') + '</math>'
};

/** Isi popup rumus { judul, rumus: [MathML], ket } — notasi rumus engine.js, tidak dihitung di sini. */
function isiRumus(kunci) {
  const P0 = MM.sub(MM.i('P'), MM.n('0')), Pt = MM.sub(MM.i('P'), MM.i('t'));
  const jenis = String(kunci).split('|').pop();
  switch (jenis) {
    case 'laju': return {
      judul: 'Hitung Laju Pertumbuhan',
      rumus: [MM.blok(MM.i('r'), MM.o('='),
        MM.kurung(MM.row(MM.sup(MM.kurung(MM.frac(Pt, P0)), MM.frac(MM.n('1'), MM.i('n'))), MM.o('−'), MM.n('1')), '[', ']'),
        MM.o('×'), MM.n('100'), MM.o('%'))],
      ket: 'P<sub>t</sub> = nilai akhir | P<sub>0</sub> = nilai awal | n = rentang tahun'
    };
    case 'kk': return {
      judul: 'Hitung Kesempatan Kerja',
      rumus: [MM.blok(MM.sub(MM.i('KK'), MM.i('t')), MM.o('='), MM.sub(MM.i('PYB'), MM.n('0')), MM.o('×'),
        MM.sup(MM.kurung(MM.row(MM.n('1'), MM.o('+'), MM.frac(MM.row(MM.i('E'), MM.o('·'), MM.i('g')), MM.n('100')))),
          MM.row(MM.i('t'), MM.o('−'), MM.sub(MM.i('t'), MM.n('0')))))],
      ket: 'PYB<sub>0</sub> = penduduk bekerja tahun dasar | E = elastisitas | g = laju PDRB | t − t<sub>0</sub> = jarak dari tahun dasar'
    };
    case 'elas': return {
      judul: 'Hitung Elastisitas',
      rumus: [MM.blok(MM.i('E'), MM.o('='), MM.frac(MM.sub(MM.i('r'), MM.i('PYB')), MM.sub(MM.i('r'), MM.i('PDRB'))))],
      ket: 'r<sub>PYB</sub> = laju penduduk yang bekerja | r<sub>PDRB</sub> = laju PDRB (keduanya laju historis)'
    };
    case 'pdrb': return {
      judul: 'Hitung Nilai PDRB',
      rumus: [MM.blok(MM.sub(MM.i('PDRB'), MM.i('t')), MM.o('='), MM.sub(MM.i('PDRB'), MM.row(MM.i('t'), MM.o('−'), MM.n('1'))),
        MM.o('×'), MM.kurung(MM.row(MM.n('1'), MM.o('+'), MM.frac(MM.sub(MM.i('g'), MM.i('t')), MM.n('100')))))],
      ket: 'g<sub>t</sub> = laju pertumbuhan PDRB tahun t | tahun pertama dihitung dari nilai tahun dasar'
    };
    case 'ak': return {
      judul: 'Hitung Angkatan Kerja',
      rumus: [MM.blok(MM.i('AK'), MM.o('='), MM.frac(MM.row(MM.i('PUK'), MM.o('×'), MM.i('TPAK')), MM.n('100')))],
      ket: 'PUK = penduduk usia kerja | TPAK = tingkat partisipasi angkatan kerja (%)'
    };
    case 'prod': return {
      judul: 'Hitung Produktivitas',
      rumus: [MM.blok(MM.i('Produktivitas'), MM.o('='), MM.frac(MM.i('PDRB'), MM.i('KK')), MM.o('×'), MM.n('1000'))],
      ket: 'PDRB dalam miliar rupiah | KK dalam orang | hasil dalam juta rupiah per tenaga kerja'
    };
    case 'pt': return {
      judul: 'Hitung Penganggur Terbuka',
      rumus: [MM.blok(MM.i('PT'), MM.o('='), MM.i('AK'), MM.o('−'), MM.i('KK'))],
      ket: 'AK = angkatan kerja | KK = kesempatan kerja'
    };
    case 'tpt': return {
      judul: 'Hitung Tingkat Penganggur Terbuka',
      rumus: [MM.blok(MM.i('TPT'), MM.o('='), MM.frac(MM.i('PT'), MM.i('AK')), MM.o('×'), MM.n('100'), MM.o('%'))],
      ket: 'PT = penganggur terbuka | AK = angkatan kerja'
    };
    case 'bantu1': return {
      judul: 'Tabel Bantu Analisa Proyeksi 1',
      rumus: [MM.blok(MM.sub(MM.i('TB'), MM.i('t')), MM.o('='), MM.sub(MM.i('V'), MM.i('t')), MM.o('−'),
        MM.sub(MM.i('V'), MM.row(MM.i('t'), MM.o('−'), MM.n('1'))))],
      ket: 'V = PUK hasil proyeksi | tahun proyeksi pertama dikurangi nilai tahun dasar | ' +
        'Rata Tambahan / Tahun = rata-rata angka satu baris'
    };
    case 'bantu2': return {
      judul: 'Tabel Bantu Analisa Proyeksi 2',
      rumus: [MM.blok(MM.sub(MM.i('ΔTB'), MM.i('t')), MM.o('='), MM.sub(MM.i('TB'), MM.i('t')), MM.o('−'),
        MM.sub(MM.i('TB'), MM.row(MM.i('t'), MM.o('−'), MM.n('1'))))],
      ket: 'TB = angka Tabel Bantu 1 | mulai tahun proyeksi kedua | Rata Tambahan / Tahun = rata-rata angka satu baris'
    };
    case 'tren': return {
      judul: 'Tren Linier PDRB (TREND)',
      rumus: [MM.blok(MM.sub(MM.i('T'), MM.i('t')), MM.o('='), MM.i('a'), MM.o('+'), MM.i('b'), MM.o('·'), MM.i('t')),
        MM.blok(MM.sub(MM.i('g'), MM.i('t')), MM.o('='),
          MM.frac(MM.row(MM.sub(MM.i('T'), MM.i('t')), MM.o('−'), MM.sub(MM.i('T'), MM.row(MM.i('t'), MM.o('−'), MM.n('1')))),
            MM.sub(MM.i('T'), MM.row(MM.i('t'), MM.o('−'), MM.n('1')))), MM.o('×'), MM.n('100'))],
      ket: 'a, b = garis kuadrat terkecil atas PDRB historis pada rentang terpilih (sama dengan TREND di Excel) | ' +
        'T tahun dasar = nilai PDRB asli tahun dasar'
    };
    case 'struktur': return {
      judul: 'Hitung Struktur',
      rumus: [MM.blok(MM.i('Struktur'), MM.o('='), MM.frac(MM.sub(MM.i('V'), MM.i('i')), MM.row(MM.o('∑'), MM.i('V'))), MM.o('×'), MM.n('100'), MM.o('%'))],
      ket: 'V<sub>i</sub> = nilai satu baris | ∑V = jumlah seluruh baris pada tahun yang sama'
    };
    default: return null;
  }
}

/** Buka/tutup popup rumus di bawah tombol yang diklik. */
function bukaRumus(kunci, tombol) {
  if (rumusPop && rumusPop.kunci === kunci) { rumusPop = null; render(); return; }
  let x = 24, y = 140;
  if (tombol && typeof tombol.getBoundingClientRect === 'function') {
    const r = kotakCss(tombol);
    x = r.left; y = r.bottom + 8;
  }
  const lebar = lebarLayarCss();
  x = Math.max(12, Math.min(x, lebar - 452));
  rumusPop = { kunci, x, y };
  render();
}

function popRumus() {
  if (!rumusPop) return null;
  const p = kotakRumus(rumusPop.kunci);
  if (!p) return null;
  p.className += ' is-kunci';
  p.setAttribute('role', 'dialog');
  p.style.left = rumusPop.x + 'px';
  p.style.top = rumusPop.y + 'px';
  const x = el('button', 'rumus-x', '×');
  x.type = 'button';
  x.setAttribute('aria-label', 'Tutup rumus');
  x.onclick = () => { rumusPop = null; render(); };
  p.insertBefore ? p.insertBefore(x, p.firstChild) : p.appendChild(x);
  return p;
}

/** Popup rumus terkunci (posisi tetap) ditaruh lagi di bawah tombolnya sesudah render & saat menggulir. */
function posisikanRumusKunci() {
  if (!rumusPop || typeof document.querySelector !== 'function') return;
  const p = document.querySelector('.rumus-pop.is-kunci');
  if (!p || !p.style) return;
  const t = $$('.alat.is-rumus').find(b => b.dataset && b.dataset.rumus === rumusPop.kunci);
  if (!t || typeof t.getBoundingClientRect !== 'function') return;
  const r = kotakCss(t);
  const lebar = lebarLayarCss();
  p.style.left = Math.max(12, Math.min(r.left, lebar - 452)) + 'px';
  p.style.top = (r.bottom + 8) + 'px';
}

/** Kotak rumus (judul, rumus MathML, keterangan simbol) tanpa posisi. */
function kotakRumus(kunci) {
  const isi = isiRumus(kunci);
  if (!isi) return null;
  const p = el('div', 'rumus-pop');
  p.appendChild(el('div', 'rumus-j', isi.judul));
  isi.rumus.forEach(m => { const d = el('div', 'rumus-f'); d.innerHTML = m; p.appendChild(d); });
  const k = el('div', 'rumus-ket');
  k.innerHTML = isi.ket;
  p.appendChild(k);
  return p;
}

/** Popup rumus melayang (tanpa render ulang); kursor boleh pindah ke dalam popup. */
let rumusMelayang = null;

function tampilRumusMelayang(kunci, tombol) {
  batalSembunyiRumus();
  if (rumusPop && rumusPop.kunci === kunci) return;
  if (rumusMelayang && rumusMelayang.kunci === kunci) return;
  sembunyikanRumusMelayang();
  const p = kotakRumus(kunci);
  if (!p) return;
  p.className += ' is-melayang';
  p.setAttribute('role', 'tooltip');
  let x = 24, y = 140, atas = y;
  if (tombol && typeof tombol.getBoundingClientRect === 'function') {
    const r = kotakCss(tombol);
    x = r.left; y = r.bottom + 8; atas = r.top - 8;
  }
  const lebar = lebarLayarCss();
  p.style.left = Math.max(12, Math.min(x, lebar - 452)) + 'px';
  p.style.top = y + 'px';
  p.onmouseenter = batalSembunyiRumus;
  p.onmouseleave = () => jadwalSembunyiRumus();
  (document.body || $('#main')).appendChild(p);
  const tinggi = p.offsetHeight || 0, layar = tinggiLayarCss();
  if (tinggi && layar && y + tinggi > layar - 8 && atas - tinggi > 8) p.style.top = (atas - tinggi) + 'px';
  rumusMelayang = { el: p, kunci, timer: 0 };
}

function jadwalSembunyiRumus() {
  if (!rumusMelayang) return;
  batalSembunyiRumus();
  rumusMelayang.timer = setTimeout(sembunyikanRumusMelayang, 140);
}

function batalSembunyiRumus() {
  if (rumusMelayang && rumusMelayang.timer && typeof clearTimeout === 'function') clearTimeout(rumusMelayang.timer);
  if (rumusMelayang) rumusMelayang.timer = 0;
}

function sembunyikanRumusMelayang() {
  if (!rumusMelayang) return;
  batalSembunyiRumus();
  const e = rumusMelayang.el;
  if (e && e.parentNode) e.parentNode.removeChild(e);
  rumusMelayang = null;
}
