/* ═══ js/kerangka-aplikasi/03-notifikasi-konfirmasi.js — Notifikasi, konfirmasi Ya/Kembali, rincian terkunci
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/01-umum-dasar.js, app/02-unduh-data-data-contoh.js ═══ */
'use strict';

/* ── Notifikasi ───────────────────────────────────────────────────── */
/**
 * kind: 'ok' | 'warn' | 'bad'. opsi.aksi: [{ teks, kelas, pilih }] membuat notifikasi
 * konfirmasi — berisi tombol pilihan dan tidak tertutup sendiri. Lihat konfirmasi().
 */
/** Lama notifikasi tampil (ms) sebelum menghilang sendiri; berhenti saat disorot kursor. */
const DURASI_NOTIF = 3500;

/** Posisi kursor terakhir (dari gerakan mouse sungguhan) — lihat jeda waktu di notify(). */
let POSISI_KURSOR = null;
if (typeof document !== 'undefined' && document && typeof document.addEventListener === 'function') {
  document.addEventListener('mousemove', e => { POSISI_KURSOR = { x: e.clientX, y: e.clientY }; }, { passive: true });
}

/**
 * Peringatan (warn), galat (bad), dan konfirmasi tampil sebagai pop-up di TENGAH layar (#toastWrap)
 * dengan latar redup: tipis dan tembus klik (.is-ada), lebih gelap
 * dan menahan klik selama ada konfirmasi (.is-modal; klik latar = Kembali). Notifikasi berhasil (ok)
 * tetap di SAMPING kanan bawah (#toastSamping) tanpa latar. Dipanggil tiap notifikasi muncul/ditutup.
 */
function aturLatarNotif(wrap) {
  wrap = wrap || $('#toastWrap');
  if (!wrap) return;
  const aktif = Array.prototype.slice.call(wrap.children || []).filter(n => !/\bis-keluar\b/.test(n.className || ''));
  aturKelas(wrap, 'is-ada', aktif.length > 0);
  aturKelas(wrap, 'is-modal', aktif.some(n => /\bis-konfirmasi\b/.test(n.className || '')));
}

/** Semua notifikasi yang sedang ada (tengah + samping). */
function semuaNotif() {
  return ['#toastWrap', '#toastSamping'].map(s => $(s)).filter(Boolean)
    .reduce((a, w) => a.concat(Array.prototype.slice.call(w.children || [])), []);
}

function notify(kind, title, detailHtml, ms, opsi) {
  const aksi = (opsi && opsi.aksi) || null;
  // Berhasil (ok) → samping; peringatan, galat, konfirmasi → tengah. Tanpa #toastSamping: tengah.
  const tengah = $('#toastWrap');
  const wrap = (!aksi && kind !== 'bad' && kind !== 'warn' && $('#toastSamping')) || tengah;
  if (!wrap) return null;
  // Notifikasi sejenis cukup satu. Bila yang berkunci sama masih tampil, isinya diperbarui
  // dan waktunya diulang — tidak menumpuk walau tombol diklik berkali-kali.
  // Kunci bawaan = jenis + judul + isi (notifikasi kembar); opsi.kunci untuk yang isinya berganti.
  const kunci = aksi ? '' : (opsi && opsi.kunci) || ('sama|' + kind + '|' + title + '|' + (detailHtml || ''));
  if (kunci) {
    const ada = semuaNotif()
      .filter(n => n._kunci === kunci && typeof n._segarkan === 'function');
    for (const n of ada) if (n._segarkan(kind, title, detailHtml)) return n;
  }
  const bahaya = !!(opsi && opsi.bahaya);
  const t = el('div', 'toast' + (kind === 'bad' ? ' is-bad' : kind === 'warn' ? ' is-warn' : '') +
    (aksi ? ' is-konfirmasi' + (bahaya ? ' is-bahaya' : '') : ''));
  t.setAttribute('role', aksi ? 'alertdialog' : kind === 'bad' ? 'alert' : 'status');
  const ic = el('span', 'toast-ic' + (aksi ? ' is-tanya' : ''), aksi ? '' : kind === 'bad' || kind === 'warn' ? '!' : '✓');
  if (aksi) {
    ic.innerHTML = bahaya
      ? '<i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>'
      : '<i class="fa-solid fa-circle-question" aria-hidden="true"></i>';
  }
  t.appendChild(ic);
  const body = el('div', 'toast-body');
  const judulEl = el('div', 'toast-t', title);
  body.appendChild(judulEl);
  let detailEl = null;
  if (detailHtml) { detailEl = el('div', 'toast-d'); detailEl.innerHTML = detailHtml; body.appendChild(detailEl); }
  t.appendChild(body);
  const x = el('button', 'toast-x', '×'); x.type = 'button'; x.setAttribute('aria-label', 'Tutup notifikasi');
  t.appendChild(x);

  // Animasi: meluncur masuk, garis waktu menyusut (berhenti saat disorot), lalu meluncur keluar.
  const durasi = ms || DURASI_NOTIF;
  t.className += ' toast-anim';
  t.style.setProperty && t.style.setProperty('--durasi', durasi + 'ms');
  let waktuEl = aksi ? null : el('span', 'toast-waktu');
  if (waktuEl) t.appendChild(waktuEl);
  const hentikan = id => { if (id && typeof clearTimeout === 'function') clearTimeout(id); };
  let sisa = durasi, mulaiT = Date.now(), timer = 0, keluar = false;
  const hapus = () => { if (t.parentNode) t.parentNode.removeChild(t); aturLatarNotif(); };
  const tutup = () => {
    if (keluar) return;
    keluar = true;
    hentikan(timer);
    if (t.offsetHeight) t.style.height = t.offsetHeight + 'px';
    t.className += ' is-keluar';
    aturLatarNotif();
    setTimeout(hapus, 420);
  };
  x.onclick = tutup;
  t._tutup = tutup;
  if (aksi) {
    const bar = el('div', 'toast-aksi');
    aksi.forEach(a => {
      const b = el('button', 'toast-aksi-b' + (a.kelas ? ' ' + a.kelas : ''), a.teks);
      b.type = 'button';
      b.onclick = e => {
        if (e && e.stopPropagation) e.stopPropagation();
        tutup();
        if (typeof a.pilih === 'function') a.pilih();
      };
      bar.appendChild(b);
    });
    body.appendChild(bar);
  }
  // HP: notifikasi selebar layar bisa menutupi tombol di belakangnya, jadi hanya yang
  // terbaru yang tampil dan ketukan pada notifikasi menutupnya.
  const sempit = typeof window.matchMedia === 'function' && window.matchMedia('(max-width:560px)').matches;
  if (sempit) {
    semuaNotif().forEach(lama => {
      if (lama !== t && typeof lama._tutup === 'function') lama._tutup();
    });
    if (!aksi) t.onclick = tutup;        // konfirmasi hanya ditutup lewat tombolnya
  }
  wrap.appendChild(t);
  if (tengah && !tengah._latar) {        // klik latar redup (di luar kartu) = pilih "Kembali"
    tengah._latar = true;
    tengah.onclick = e => { if (e && e.target === tengah) tutupKonfirmasi(); };
  }
  aturLatarNotif();
  if (aksi) return t;                    // konfirmasi menunggu pilihan, tanpa batas waktu
  // Waktu berhenti selagi kursor DIGERAKKAN ke atas notifikasi (sedang dibaca). Notifikasi yang muncul
  // tepat di bawah kursor yang diam (mis. sesudah klik "Ya" di tengah layar) tetap berjalan 3,5 dtk
  // sampai kursornya benar-benar bergerak.
  const posAwal = POSISI_KURSOR ? { x: POSISI_KURSOR.x, y: POSISI_KURSOR.y } : null;
  const diTempatAwal = e => !!(posAwal && e && typeof e.clientX === 'number' &&
    Math.abs(e.clientX - posAwal.x) <= 3 && Math.abs(e.clientY - posAwal.y) <= 3);
  const jeda = () => {
    if (keluar || /\bis-jeda\b/.test(t.className)) return;
    hentikan(timer);
    sisa -= Date.now() - mulaiT;
    t.className += ' is-jeda';
  };
  t.onmouseenter = e => {
    if (keluar) return;
    if (diTempatAwal(e)) {
      t.onmousemove = ev => { if (!diTempatAwal(ev)) { t.onmousemove = null; jeda(); } };
      return;
    }
    jeda();
  };
  t.onmouseleave = () => {
    t.onmousemove = null;
    if (keluar || !/\bis-jeda\b/.test(t.className)) return;
    t.className = t.className.replace(/ is-jeda/g, '');
    mulaiT = Date.now();
    timer = setTimeout(tutup, Math.max(sisa, 800));
  };
  timer = setTimeout(tutup, durasi);
  if (kunci) {
    t._kunci = kunci;
    // Perbarui isi & ulang waktu; beri denyut kecil supaya terlihat klik tadi ditanggapi.
    t._segarkan = (jenis, judul, detail) => {
      if (keluar) return false;
      t.className = t.className.replace(/ is-(bad|warn|denyut)\b/g, '') +
        (jenis === 'bad' ? ' is-bad' : jenis === 'warn' ? ' is-warn' : '');
      ic.textContent = jenis === 'bad' || jenis === 'warn' ? '!' : '✓';
      judulEl.textContent = judul;
      if (detail) {
        if (!detailEl) { detailEl = el('div', 'toast-d'); body.appendChild(detailEl); }
        detailEl.innerHTML = detail;
      } else if (detailEl) { body.removeChild(detailEl); detailEl = null; }
      const baru = el('span', 'toast-waktu');
      if (waktuEl) t.removeChild(waktuEl);   // garis waktu baru = animasinya mulai dari penuh
      waktuEl = t.appendChild(baru);
      hentikan(timer);
      sisa = durasi; mulaiT = Date.now();
      if (!/ is-jeda\b/.test(t.className)) timer = setTimeout(tutup, durasi);
      void t.offsetWidth;
      t.className += ' is-denyut';
      return true;
    };
  }
  return t;
}

/**
 * Konfirmasi "Ya" / "Kembali" berbentuk notifikasi. padaYa hanya dijalankan bila Ya dipilih;
 * Kembali, ×, atau Esc menutupnya. Hanya satu konfirmasi terbuka pada satu waktu.
 */
let KONFIRMASI = null;

function konfirmasi(judul, detailHtml, padaYa, opsi) {
  tutupKonfirmasi();
  const o = opsi || {};
  const t = notify(o.jenis || 'warn', judul, detailHtml, 0, {
    bahaya: !!o.bahaya,
    aksi: [
      { teks: o.kembali || 'Kembali', kelas: 'is-kembali', pilih: () => {} },
      { teks: o.ya || 'Ya', kelas: 'is-ya' + (o.bahaya ? ' is-bahaya' : ''), pilih: padaYa }
    ]
  });
  KONFIRMASI = t;
  // Fokus ke "Kembali" — aman bila Enter tertekan tanpa sengaja.
  const kembali = t && t.querySelector ? t.querySelector('.toast-aksi-b.is-kembali') : null;
  if (kembali && typeof kembali.focus === 'function') kembali.focus();
  return t;
}

/** Tutup konfirmasi yang masih terbuka (tanpa menjalankan "Ya"). @returns {boolean} ada yang ditutup */
function tutupKonfirmasi() {
  const t = KONFIRMASI;
  KONFIRMASI = null;
  if (t && t.parentNode && !/is-keluar/.test(t.className) && typeof t._tutup === 'function') { t._tutup(); return true; }
  return false;
}

/**
 * Klik pada tombol (lencana status / tombol "i") mengunci rinciannya terbuka;
 * klik lagi, klik di luar, atau Esc menutupnya (lihat tutupRincian).
 */
function pasangKunciRincian(w, b, kelasDasar, posisikan) {
  const atur = buka => {
    if (buka) posisikan();
    w.className = kelasDasar + (buka ? ' is-buka' : '');
    b.setAttribute('aria-expanded', buka ? 'true' : 'false');
  };
  // Ditutup dari luar (klik di luar / Esc): fokus tombol juga dilepas supaya rinciannya benar-benar hilang.
  w._tutup = () => {
    atur(false);
    if (typeof document !== 'undefined' && document.activeElement === b && typeof b.blur === 'function') b.blur();
  };
  b.onclick = () => atur(!/\bis-buka\b/.test(w.className));
}

/** Tutup rincian yang terkunci terbuka, kecuali yang memuat elemen kecuali. @returns {boolean} ada yang ditutup */
function tutupRincian(kecuali) {
  if (typeof document.querySelectorAll !== 'function') return false;
  let ada = false;
  $$('.is-buka').filter(w => /\binfo-wrap\b/.test(w.className)).forEach(w => {
    if (kecuali && typeof w.contains === 'function' && w.contains(kecuali)) return;
    if (typeof w._tutup === 'function') { w._tutup(); ada = true; }
  });
  return ada;
}
