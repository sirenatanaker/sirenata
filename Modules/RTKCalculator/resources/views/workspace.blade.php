<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <base href="{{ asset('rtk-calculator/') }}/">
    <title>{{ $project ? 'SIRENATA : ' . $project->name : 'SIRENATA : Mesin Hitung RTK Makro' }}</title>

    <link rel="icon" type="image/png" href="assets/gambar/logo-kemnaker.png">
    <link rel="apple-touch-icon" href="assets/gambar/logo-kemnaker.png">

    {{-- Load Tailwind CSS first so its @layer base preflight never overrides mesin-rtk-makro stylesheets --}}
    @vite(['resources/css/app.css'])

    <link rel="stylesheet" href="assets/huruf/huruf-angka.css?v=1">
    <link rel="stylesheet" href="vendor/fontawesome/css/all.min.css?v=6.5.2">
    <link rel="stylesheet" href="vendor/driver.css?v=1.8.0">
    <link rel="stylesheet" href="css/kerangka-aplikasi/01-token-dasar.css?v=1">
    <link rel="stylesheet" href="css/kerangka-aplikasi/02-navbar-tab-panel.css?v=1">
    <link rel="stylesheet" href="css/kerangka-aplikasi/03-bar-langkah.css?v=1">
    <link rel="stylesheet" href="css/kerangka-aplikasi/04-tombol-notifikasi-jendela.css?v=1">
    <link rel="stylesheet" href="css/langkah-1-unduh-template/01-kartu-unduh-template.css?v=1">
    <link rel="stylesheet" href="css/langkah-1-unduh-template/02-panduan-bps.css?v=1">
    <link rel="stylesheet" href="css/langkah-2-unggah-data/01-halaman-unggah.css?v=2">
    <link rel="stylesheet" href="css/langkah-2-unggah-data/02-target.css?v=2">
    <link rel="stylesheet" href="css/langkah-2-unggah-data/03-isian-formulir-tahun.css?v=1">
    <link rel="stylesheet" href="css/langkah-3-lembar-kerja/01-bar-indikator.css?v=3">
    <link rel="stylesheet" href="css/langkah-3-lembar-kerja/02-halaman-indikator.css?v=2">
    <link rel="stylesheet" href="css/langkah-3-lembar-kerja/03-popup-rumus-tren-paste.css?v=3">
    <link rel="stylesheet" href="css/langkah-4-unduh-hasil/01-halaman-unduh-hasil.css?v=1">
    <link rel="stylesheet" href="css/kerangka-aplikasi/87-lapisan-warna.css?v=1">
    <link rel="stylesheet" href="css/kerangka-aplikasi/88-animasi-layar-kecil-panduan.css?v=1">
    <link rel="stylesheet" href="css/kerangka-aplikasi/89-tampilan-lembar-opsi-c.css?v=1">
    <link rel="stylesheet" href="css/kerangka-aplikasi/90-hp-notif-tengah.css?v=2">
    <link rel="stylesheet" href="css/kerangka-aplikasi/91-buta-warna-navbar-aksesibilitas.css?v=2">
    <link rel="stylesheet" href="css/sirenata-collab.css?v=18">

    <script>
        window.SIRENATA_RTK = {
            mode: @js($mode),
            projectId: @js($projectId),
            projectName: @js($project?->name),
            userId: @js((string) auth()->id()),
            role: @js($projectRole),
            canEdit: @js((bool) $canEdit),
            isReadOnly: @js((bool) $isReadOnly),
            revision: @js((int) ($rtkRecord?->revision ?? 0)),
            lastEditedAt: @js($rtkRecord?->last_edited_at?->toIso8601String() ?? $rtkRecord?->updated_at?->toIso8601String()),
            initialData: @js($rtkRecord?->data),
            scopeRegion: @js($scopeRegion ?? null),
            syncIntervalMs: @js($syncIntervalMs),
            csrfToken: @js(csrf_token()),
            urls: {
                calculate: @js(route('api.rtk-calculator.calculate')),
                save: @js($projectId ? route('api.rtk-calculator.projects.save', ['projectId' => $projectId]) : null),
                sync: @js($projectId ? route('api.rtk-calculator.projects.sync', ['projectId' => $projectId]) : null),
                commentsIndex: @js($projectId ? route('api.rtk-calculator.projects.comments.index', ['projectId' => $projectId]) : null),
                commentsStore: @js($projectId ? route('api.rtk-calculator.projects.comments.store', ['projectId' => $projectId]) : null),
                commentsResolve: @js($projectId ? route('api.rtk-calculator.projects.comments.resolve', ['projectId' => $projectId, 'commentId' => '__ID__']) : null),
            },
        };
    </script>
</head>
<body>
<script>
(function(){
    try{
        var cvd = localStorage.getItem('rtk-buta-warna');
        if (cvd === '1') cvd = 'mh';
        if (cvd === 'mh' || cvd === 'bk' || cvd === 'total') document.documentElement.setAttribute('data-cvd', cvd);
    }catch(e){}
    try{
        var saved = localStorage.getItem('rtk-theme');
        if(saved === 'dark' || saved === 'light') document.documentElement.setAttribute('data-theme', saved);
    }catch(e){}
    try{
        var a = JSON.parse(localStorage.getItem('rtk-aksesibilitas')) || {};
        ['motorik','disleksia','besar','kontras','tautan','baca','suara'].forEach(function(f){
            if (a[f]) document.documentElement.setAttribute('data-a11y-' + f, '');
        });
    }catch(e){}
})();
</script>

<div class="shell">
    <x-rtkcalculator::collab-bar :project="$project" :can-edit="$canEdit" :saved-at-display="$savedAtDisplay ?? null" />

    <div id="toastWrap" class="toast-wrap" aria-live="polite" aria-atomic="true"></div>
    <div id="toastSamping" class="toast-wrap toast-samping" aria-live="polite" aria-atomic="true"></div>

    <header class="top navbar">
        <div class="brand">
            <img class="nav-logo" src="assets/gambar/logo-kemnaker.png" alt="Logo Kementerian Ketenagakerjaan" width="38" height="38">
            <div class="brand-t">
                <h1>Mesin Hitung RTK Makro</h1>
                <div class="brand-sub">
                    <span id="hdTahun"></span>
                    <span id="hdStatus"></span>
                    <span id="hdSimpan" class="hd-simpan" aria-live="polite"></span>
                </div>
            </div>
        </div>
        <nav id="hdLangkah" class="hd-langkah panel-unggah" aria-label="Langkah kerja" hidden></nav>
        <div class="nav-aksi">
            <div id="hdAksi"></div>
            <button id="btnTampilan" class="theme-toggle tampilan-toggle" type="button" aria-pressed="false" hidden>
                <span class="tt-icon" aria-hidden="true">⊞</span>
                <span class="tt-label">Tampilan Excel</span>
            </button>
            <span class="nav-pisah" aria-hidden="true"></span>
            <button id="btnPanduan" class="theme-toggle panduan-toggle" type="button" title="Panduan - putar panduan halaman ini" aria-label="Panduan - putar panduan halaman ini">
                <span class="tt-icon" aria-hidden="true"><svg class="tt-img tt-info" viewBox="0 0 24 24" width="22" height="22"><circle cx="12" cy="12" r="10" fill="currentColor"/><path class="tt-info-i" d="M12 11v6" fill="none" stroke-width="2.4" stroke-linecap="round"/><circle class="tt-info-t" cx="12" cy="7.4" r="1.5"/></svg></span>
                <span class="tt-label">Panduan</span>
            </button>
            <div class="a11y-wrap">
                <button id="btnAksesibilitas" class="theme-toggle a11y-toggle" type="button" aria-haspopup="dialog" aria-expanded="false" aria-controls="panelAksesibilitas" title="Aksesibilitas">
                    <span class="tt-icon" aria-hidden="true"><i class="fa-solid fa-universal-access"></i></span>
                    <span class="tt-label">Aksesibilitas</span>
                </button>
            </div>
        </div>
    </header>

    <x-rtkcalculator::breadcrumb :project="$project" />

    <div id="pita" class="pita-kerja is-sembunyi" role="toolbar" aria-label="Pita kerja"></div>
    <nav id="langkahBar" class="langkah-bar panel-unggah" aria-label="Langkah kerja"></nav>
    <nav id="indBar" class="indbar is-sembunyi" aria-label="Indikator"></nav>

    <main id="main"></main>
</div>

<x-rtkcalculator::accessibility-panel />

<nav id="tabLembar" class="tab-lembar is-sembunyi" aria-label="Lembar"></nav>

@if ($project)
    <x-rtkcalculator::comment-drawer />
@endif

<script src="vendor/xlsx.full.min.js?v=0.20.3"></script>
<script src="vendor/driver.js.iife.js?v=1.8.0"></script>
<script src="js/mesin/data.js?v=6"></script>
<script src="js/mesin/engine.js?v=6"></script>
<script async src="vendor/jszip.min.js?v=3.10.1"></script>
<script src="js/data-referensi/template-rtk-makro.js?v=4"></script>
<script src="js/data-referensi/wilayah-indonesia.js?v=4"></script>
<script src="js/penulis-xlsx/01-model-xml.js?v=1"></script>
<script src="js/penulis-xlsx/02-menulis-sheet.js?v=1"></script>
<script src="js/penulis-xlsx/03-berkas-xlsx.js?v=1"></script>
<script src="js/langkah-1-unduh-template/02-susun-template-kosong.js?v=3"></script>
<script src="js/langkah-4-unduh-hasil/02-isi-excel-hasil.js?v=2"></script>
<script src="js/langkah-4-unduh-hasil/03-laporan-word.js?v=2"></script>
<script src="js/langkah-3-lembar-kerja/indikator/01-puk.js?v=1"></script>
<script src="js/langkah-3-lembar-kerja/indikator/02-tpak.js?v=1"></script>
<script src="js/langkah-3-lembar-kerja/indikator/03-ak.js?v=1"></script>
<script src="js/langkah-3-lembar-kerja/indikator/04-pdrb.js?v=1"></script>
<script src="js/langkah-3-lembar-kerja/indikator/05-kk.js?v=1"></script>
<script src="js/langkah-3-lembar-kerja/indikator/06-penganggur.js?v=1"></script>
<script src="js/langkah-3-lembar-kerja/indikator/07-produktivitas.js?v=1"></script>
<script src="js/langkah-3-lembar-kerja/indikator/08-pelatihan-penempatan.js?v=1"></script>
<script src="js/langkah-3-lembar-kerja/indikator/09-hasil-proyeksi.js?v=1"></script>
<script src="js/langkah-3-lembar-kerja/indikator/10-crosstab.js?v=1"></script>
<script src="js/langkah-3-lembar-kerja/indikator/11-data-dukung.js?v=1"></script>
<script src="js/kerangka-aplikasi/01-data-dan-status-aplikasi.js?v=1"></script>
<script src="js/kerangka-aplikasi/02-fungsi-bantu.js?v=2"></script>
<script src="js/kerangka-aplikasi/03-notifikasi-konfirmasi.js?v=2"></script>
<script src="js/kerangka-aplikasi/04-simpan-otomatis.js?v=4"></script>
<script src="js/kerangka-aplikasi/05-kerangka-halaman.js?v=1"></script>
<script src="js/kerangka-aplikasi/06-bar-langkah.js?v=1"></script>
<script src="js/kerangka-aplikasi/07-navbar-lencana-status.js?v=1"></script>
<script src="js/kerangka-aplikasi/08-pengatur-jendela-popup.js?v=6"></script>
<script src="js/kerangka-aplikasi/09-tampilan-lembar-opsi-c.js?v=1"></script>
<script src="js/kerangka-aplikasi/10-panel-uji.js?v=1"></script>
<script src="js/kerangka-aplikasi/11-panduan-interaktif.js?v=6"></script>
<script src="js/langkah-1-unduh-template/01-kartu-unduh-template.js?v=12"></script>
<script src="js/langkah-1-unduh-template/03-panduan-ambil-data-bps.js?v=5"></script>
<script src="js/langkah-2-unggah-data/01-halaman-unggah.js?v=13"></script>
<script src="js/langkah-2-unggah-data/02-target.js?v=4"></script>
<script src="js/langkah-2-unggah-data/03-baca-validasi-berkas.js?v=3"></script>
<script src="js/langkah-2-unggah-data/04-format-berkas.js?v=1"></script>
<script src="js/langkah-2-unggah-data/05-parameter.js?v=2"></script>
<script src="js/langkah-2-unggah-data/06-data-minimum.js?v=2"></script>
<script src="js/langkah-2-unggah-data/07-wilayah.js?v=1"></script>
<script src="js/langkah-2-unggah-data/08-hitung.js?v=2"></script>
<script src="js/langkah-2-unggah-data/09-data-contoh.js?v=1"></script>
<script src="js/langkah-3-lembar-kerja/01-navigasi-indikator.js?v=4"></script>
<script src="js/langkah-3-lembar-kerja/02-halaman-indikator.js?v=4"></script>
<script src="js/langkah-3-lembar-kerja/03-popup-rumus.js?v=1"></script>
<script src="js/langkah-3-lembar-kerja/04-lembar-indikator.js?v=5"></script>
<script src="js/langkah-3-lembar-kerja/05-hasil-proyeksi-crosstab.js?v=1"></script>
<script src="js/langkah-3-lembar-kerja/06-pelatihan-auto-adj.js?v=3"></script>
<script src="js/langkah-3-lembar-kerja/07-asal-nilai-awal.js?v=1"></script>
<script src="js/langkah-4-unduh-hasil/01-halaman-unduh-hasil.js?v=2"></script>
<script src="js/kerangka-aplikasi/99-mulai.js?v=1"></script>
<script src="collab-bridge.js?v=22"></script>

<script>
(function(){
    var root = document.documentElement;
    var btn = document.getElementById('btnAksesibilitas');
    var panel = document.getElementById('panelAksesibilitas');
    var garis = document.getElementById('a11yGarisBaca');
    if (!btn || !panel) return;
    var KUNCI = 'rtk-aksesibilitas';
    var FITUR = ['motorik', 'disleksia', 'besar', 'kontras', 'tautan', 'baca', 'suara'];
    var NAMA_CVD = { mati: 'Mati', mh: 'Merah-hijau', bk: 'Biru-kuning', total: 'Total' };
    var $$ = function(s){ return Array.prototype.slice.call(panel.querySelectorAll(s)); };

    function baca(){ try { return JSON.parse(localStorage.getItem(KUNCI)) || {}; } catch(e){ return {}; } }
    function tulis(s){ try { localStorage.setItem(KUNCI, JSON.stringify(s)); } catch(e){} }
    var S = baca();

    function terapkan(){
        FITUR.forEach(function(f){ if (S[f]) root.setAttribute('data-a11y-' + f, ''); else root.removeAttribute('data-a11y-' + f); });
        if (garis) garis.hidden = !S.baca;
        posisikan();
    }
    function tema(){ return root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light'; }
    function cvd(){ var v = root.getAttribute('data-cvd'); return NAMA_CVD[v] && v !== 'mati' ? v : 'mati'; }
    function pasangTema(t){ root.setAttribute('data-theme', t); try { localStorage.setItem('rtk-theme', t); } catch(e){} }
    function pasangCvd(m){
        if (m === 'mati') root.removeAttribute('data-cvd'); else root.setAttribute('data-cvd', m);
        try { localStorage.setItem('rtk-buta-warna', m); } catch(e){}
    }

    function render(){
        $$('[data-tema]').forEach(function(b){ b.setAttribute('aria-checked', b.getAttribute('data-tema') === tema() ? 'true' : 'false'); });
        $$('[data-fitur]').forEach(function(b){ b.setAttribute('aria-pressed', S[b.getAttribute('data-fitur')] ? 'true' : 'false'); });
        var m = cvd();
        var ubin = document.getElementById('a11yUbinCvd');
        ubin.setAttribute('aria-pressed', m !== 'mati' ? 'true' : 'false');
        document.getElementById('a11yCvdNama').textContent = NAMA_CVD[m];
        $$('.cvd-opsi').forEach(function(o){ o.setAttribute('aria-checked', o.getAttribute('data-mode') === m ? 'true' : 'false'); });
        var aktif = FITUR.filter(function(f){ return S[f]; }).length + (m !== 'mati' ? 1 : 0) + (tema() === 'dark' ? 1 : 0);
        var t = 'Aksesibilitas' + (aktif ? ' (' + aktif + ' pengaturan aktif)' : '') + ' - mode gelap, buta warna, bantuan baca';
        btn.title = t; btn.setAttribute('aria-label', t);
        btn.classList.toggle('is-aktif', aktif > 0);
    }

    function posisikan(){
        if (panel.hidden) return;
        var z = parseFloat(getComputedStyle(root).zoom) || 1;
        var r = btn.getBoundingClientRect();
        var kanan = r.right / z, bawah = r.bottom / z;
        var vw = document.documentElement.clientWidth || (window.innerWidth / z);
        var w = Math.min(370, vw - 16);
        panel.style.width = w + 'px';
        var kiri = Math.min(Math.max(8, kanan - w), vw - w - 8);
        panel.style.left = Math.max(8, kiri) + 'px';
        panel.style.top = (bawah + 8) + 'px';
        panel.style.maxHeight = Math.max(200, (window.innerHeight / z) - bawah - 20) + 'px';
    }
    window.addEventListener('scroll', posisikan, true);
    window.addEventListener('resize', posisikan);

    function buka(nyala){
        panel.hidden = !nyala;
        btn.setAttribute('aria-expanded', nyala ? 'true' : 'false');
        posisikan();
        if (nyala) { var p = panel.querySelector('[data-tema][aria-checked="true"]'); if (p) p.focus(); }
    }
    btn.addEventListener('click', function(e){ e.stopPropagation(); buka(panel.hidden); });
    panel.querySelector('.a11y-tutup').addEventListener('click', function(){ buka(false); btn.focus(); });
    panel.addEventListener('click', function(e){ e.stopPropagation(); });
    document.addEventListener('click', function(){ if (!panel.hidden) buka(false); });
    document.addEventListener('keydown', function(e){ if (e.key === 'Escape' && !panel.hidden) { buka(false); btn.focus(); } });

    $$('[data-tema]').forEach(function(b){ b.addEventListener('click', function(){ pasangTema(b.getAttribute('data-tema')); render(); }); });
    $$('[data-fitur]').forEach(function(b){
        b.addEventListener('click', function(){
            var f = b.getAttribute('data-fitur');
            S[f] = !S[f]; tulis(S); terapkan(); render();
            if (f === 'suara') aturModeSuara(S.suara, true);
        });
    });
    var ubinCvd = document.getElementById('a11yUbinCvd'), kotakCvd = document.getElementById('a11yCvd');
    ubinCvd.addEventListener('click', function(){
        kotakCvd.hidden = !kotakCvd.hidden;
        ubinCvd.setAttribute('aria-expanded', kotakCvd.hidden ? 'false' : 'true');
        if (!kotakCvd.hidden) { var o = kotakCvd.querySelector('.cvd-opsi[aria-checked="true"]'); if (o) o.focus(); }
    });
    var opsiCvd = $$('.cvd-opsi');
    opsiCvd.forEach(function(o, i){
        o.addEventListener('click', function(){ pasangCvd(o.getAttribute('data-mode')); render(); });
        o.addEventListener('keydown', function(e){
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                opsiCvd[(i + (e.key === 'ArrowDown' ? 1 : opsiCvd.length - 1)) % opsiCvd.length].focus();
            }
        });
    });
    panel.querySelector('.a11y-reset').addEventListener('click', function(){
        S = {}; tulis(S); pasangTema('light'); pasangCvd('mati'); aturModeSuara(false, false);
        kotakCvd.hidden = true; ubinCvd.setAttribute('aria-expanded', 'false');
        terapkan(); render();
    });

    function geserGaris(y){
        if (!garis || garis.hidden) return;
        var z = parseFloat(getComputedStyle(root).zoom) || 1;
        garis.style.top = Math.max(0, y / z - 21) + 'px';
    }
    document.addEventListener('pointermove', function(e){ geserGaris(e.clientY); }, { passive: true });
    document.addEventListener('pointerdown', function(e){ geserGaris(e.clientY); }, { passive: true });

    var dibaca = null;
    function ucap(teks){
        if (!('speechSynthesis' in window) || !teks) return;
        try {
            window.speechSynthesis.cancel();
            var u = new SpeechSynthesisUtterance(teks.slice(0, 400));
            u.lang = 'id-ID';
            var v = typeof window.suaraIndonesia === 'function' ? window.suaraIndonesia() : null;
            if (v) u.voice = v;
            window.speechSynthesis.speak(u);
        } catch(e){}
    }
    function tandai(el){
        if (dibaca) dibaca.classList.remove('a11y-dibaca');
        dibaca = el || null;
        if (dibaca) dibaca.classList.add('a11y-dibaca');
    }
    function aturModeSuara(nyala, umumkan){
        if (typeof window.aturSuara === 'function') { try { window.aturSuara(!!nyala); } catch(e){} }
        if (!nyala) { tandai(null); try { window.speechSynthesis && window.speechSynthesis.cancel(); } catch(e){} }
        else if (umumkan) ucap('Mode suara aktif. Klik teks untuk dibacakan.');
    }
    document.addEventListener('mouseup', function(e){
        if (!S.suara || panel.contains(e.target) || btn.contains(e.target)) return;
        var sel = window.getSelection && String(window.getSelection()).trim();
        if (sel && sel.length > 1) { tandai(null); ucap(sel); }
    });
    document.addEventListener('click', function(e){
        if (!S.suara || panel.contains(e.target) || btn.contains(e.target)) return;
        var sel = window.getSelection && String(window.getSelection()).trim();
        if (sel && sel.length > 1) return;
        var el = e.target.closest('button,a,[role="button"],[role="tab"],label,th,td,h1,h2,h3,h4,p,li,.hint,.toast,small,b,span');
        if (!el || el.closest('.driver-popover')) return;
        var teks = (el.getAttribute('aria-label') || '').trim() || (el.innerText || el.textContent || '').trim() || (el.title || '').trim();
        if (teks) { tandai(el); ucap(teks); }
    }, true);

    terapkan(); render();
    if (S.suara) aturModeSuara(true, false);
})();
</script>
</body>
</html>
