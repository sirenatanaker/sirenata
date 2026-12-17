/* ═══ js/kerangka-aplikasi/99-mulai.js — mulai() — dimuat paling akhir
   Dipindah 16 Des 2026 (pemindahan per langkah, isi kode tidak diubah) dari: app/19-umum-mulai.js ═══ */
'use strict';

/* ── Mulai ────────────────────────────────────────────────────────── */
function mulai() {
  // Mesin dimulai KOSONG: rumus baru dijalankan sesudah berkas masuk dan Hitung ditekan.
  siapkanAwal();
  const bp = typeof document.getElementById === 'function' ? document.getElementById('btnPanduan') : null;
  if (bp) {
    if (pustakaTur()) {
      bp.onclick = klikPanduan;
      bp.setAttribute('aria-haspopup', 'dialog');
      bp.setAttribute('aria-expanded', 'false');
      bp.title = 'Panduan — daftar isi panduan halaman ini';
      bp.setAttribute('aria-label', 'Panduan — daftar isi panduan halaman ini');
    } else bp.hidden = true;
  }
  // Tukar tampilan: langkah (Opsi A) ⇄ lembar kerja ala Excel (Opsi C)
  const bt = typeof document.getElementById === 'function' ? document.getElementById('btnTampilan') : null;
  if (bt) bt.onclick = () => gantiTampilan(TAMPILAN === 'lembar' ? 'langkah' : 'lembar');
  // Esc menutup konfirmasi/popup/jendela/menu; klik di luar menu menutup menu.
  if (typeof document.addEventListener === 'function') {
    // Popup melayang ditutup saat menggulir; popup terkunci ikut bergeser bersama tombolnya.
    if (typeof window.addEventListener === 'function') {
      window.addEventListener('scroll', () => { sembunyikanRumusMelayang(); posisikanRumusKunci(); posisikanMenuInd(); posisikanMenuPanduan(); }, true);
      window.addEventListener('resize', () => { posisikanMenuInd(); posisikanMenuPanduan(); });
    }
    document.addEventListener('keydown', e => {
      if (e.key !== 'Escape') return;
      if (TUR && typeof TUR.isActive === 'function' && TUR.isActive()) return;
      if (tutupKonfirmasi()) return;      // Esc pada konfirmasi = Kembali
      if (tutupMenuPanduan(true)) return; // Esc menutup daftar isi panduan, fokus kembali ke ikon ⓘ
      if (tutupRincian()) return;
      if (tutupMenuInd(true)) return;     // Esc pada dropdown karakteristik: tutup, fokus kembali ke tombolnya
      if (pitaParam) { pitaParam = false; renderPita(); return; }   // Esc pada jendela parameter di pita
      const lainBuka = typeof document.querySelectorAll === 'function' ? document.querySelectorAll('details.alat-lain[open]') : [];
      if (lainBuka.length) { Array.prototype.forEach.call(lainBuka, d => { d.open = false; }); return; }
      if (!rumusPop && !MODAL) return;
      rumusPop = null; MODAL = null; render();
    });
    document.addEventListener('click', e => {
      const t = e.target;
      // Rincian lencana status / tombol "i" yang terkunci: klik di luarnya menutupnya.
      if (!(t && document.documentElement && !document.documentElement.contains(t))) tutupRincian(t);
      // Jendela parameter di pita: klik di luar kelompok Parameter menutupnya.
      if (pitaParam && !(t && document.documentElement && !document.documentElement.contains(t)) &&
          !(t && typeof t.closest === 'function' && t.closest('#pitaParamG'))) {
        pitaParam = false; renderPita();
      }
      // Menu "⋯ Lainnya" di deret tombol tabel: klik di luarnya menutupnya.
      if (typeof document.querySelectorAll === 'function') {
        Array.prototype.forEach.call(document.querySelectorAll('details.alat-lain[open]'), d => {
          if (!(t && typeof d.contains === 'function' && d.contains(t))) d.open = false;
        });
      }
      // Daftar isi panduan: klik di luar menu & di luar ikon ⓘ menutupnya.
      if (MENU_PANDUAN && !(t && document.documentElement && !document.documentElement.contains(t)) &&
          !(t && typeof t.closest === 'function' && (t.closest('#menuPanduan') || t.closest('#btnPanduan')))) {
        tutupMenuPanduan(false);
      }
      // Dropdown karakteristik: klik di luar dropdown & di luar tombolnya menutupnya.
      if (menuInd && !(t && document.documentElement && !document.documentElement.contains(t)) &&
          !(t && typeof t.closest === 'function' && (t.closest('#menuInd') || t.closest(SEL_TOMBOL_IND() + '[data-ind="' + menuInd + '"]')))) {
        tutupMenuInd(false);
      }
    });
  }
  keAtas = true;
  render();
  // Simpan otomatis: tawarkan melanjutkan pekerjaan terakhir; kirim antrean ke server berkala/saat online lagi.
  tawarkanPemulihan();
  if (typeof setInterval === 'function') setInterval(kirimAntrean, SINKRON.tiap);
  if (typeof window.addEventListener === 'function') window.addEventListener('online', kirimAntrean);
}
if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', mulai);
else mulai();
