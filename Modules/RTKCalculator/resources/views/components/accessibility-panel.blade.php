<div id="panelAksesibilitas" class="a11y-panel" role="dialog" aria-labelledby="a11yJudul" hidden>
    <div class="a11y-kepala">
        <i class="fa-solid fa-universal-access" aria-hidden="true"></i>
        <h2 id="a11yJudul">Aksesibilitas</h2>
        <button type="button" class="a11y-tutup" aria-label="Tutup panel aksesibilitas" title="Tutup"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
    </div>
    <div class="a11y-isi">
        <div class="a11y-sub" id="a11ySubTema">Tampilan</div>
        <div class="a11y-seg" role="radiogroup" aria-labelledby="a11ySubTema">
            <button type="button" role="radio" data-tema="light" aria-checked="true"><i class="fa-solid fa-sun" aria-hidden="true"></i> Terang</button>
            <button type="button" role="radio" data-tema="dark" aria-checked="false"><i class="fa-solid fa-moon" aria-hidden="true"></i> Gelap</button>
        </div>
        <div class="a11y-grid">
            <button type="button" class="a11y-ubin" data-fitur="motorik" aria-pressed="false" title="Tombol lebih besar, cincin fokus tebal, tanpa animasi"><i class="fa-solid fa-person-running" aria-hidden="true"></i><span>Gangguan Motorik</span></button>
            <button type="button" class="a11y-ubin" data-fitur="disleksia" aria-pressed="false" title="Jarak huruf, kata, dan baris dilonggarkan"><i class="fa-solid fa-font" aria-hidden="true"></i><span>Disleksia</span></button>
            <button type="button" class="a11y-ubin" data-fitur="besar" aria-pressed="false" title="Seluruh halaman diperbesar ±15%"><i class="fa-solid fa-text-height" aria-hidden="true"></i><span>Teks Besar</span></button>
            <button type="button" class="a11y-ubin" data-fitur="kontras" aria-pressed="false" title="Teks abu-abu dibuat gelap, garis dipertegas"><i class="fa-solid fa-circle-half-stroke" aria-hidden="true"></i><span>Kontras Tinggi</span></button>
            <button type="button" class="a11y-ubin" id="a11yUbinCvd" aria-expanded="false" aria-controls="a11yCvd" aria-pressed="false" title="Pilih mode buta warna"><i class="fa-solid fa-palette" aria-hidden="true"></i><span>Buta Warna</span><small id="a11yCvdNama">Mati</small></button>
            <button type="button" class="a11y-ubin" data-fitur="tautan" aria-pressed="false" title="Tautan dan tombol diberi garis penanda"><i class="fa-solid fa-link" aria-hidden="true"></i><span>Highlight Tautan</span></button>
            <button type="button" class="a11y-ubin" data-fitur="baca" aria-pressed="false" title="Garis pemandu baca mengikuti kursor"><i class="fa-solid fa-eye" aria-hidden="true"></i><span>Panduan Baca</span></button>
            <button type="button" class="a11y-ubin" data-fitur="suara" aria-pressed="false" title="Klik atau blok teks untuk dibacakan"><i class="fa-solid fa-volume-high" aria-hidden="true"></i><span>Mode Suara</span></button>
        </div>
        <div id="a11yCvd" class="a11y-cvd" role="radiogroup" aria-label="Mode buta warna" hidden>
            <button type="button" class="cvd-opsi" role="radio" data-mode="mati" aria-checked="true"><span class="cvd-r"></span><span><b>Mati</b><small>Warna biasa</small></span></button>
            <button type="button" class="cvd-opsi" role="radio" data-mode="mh" aria-checked="false"><span class="cvd-r"></span><span><b>Parsial merah-hijau</b><small>Protanopia / deuteranopia. Hijau ke biru, merah ke oranye.</small></span></button>
            <button type="button" class="cvd-opsi" role="radio" data-mode="bk" aria-checked="false"><span class="cvd-r"></span><span><b>Parsial biru-kuning</b><small>Tritanopia. Biru/hijau &amp; kuning dibuat jelas berbeda; sel isian jadi ungu muda.</small></span></button>
            <button type="button" class="cvd-opsi" role="radio" data-mode="total" aria-checked="false"><span class="cvd-r"></span><span><b>Total (tanpa warna)</b><small>Makna lewat terang-gelap, huruf tebal, bingkai, dan tanda ✓ ✗.</small></span></button>
        </div>
        <button type="button" class="a11y-reset"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i> Reset Semua</button>
    </div>
</div>
<div id="a11yGarisBaca" class="a11y-garis" aria-hidden="true" hidden></div>
