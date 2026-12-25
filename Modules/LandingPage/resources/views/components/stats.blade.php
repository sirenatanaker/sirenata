@props([
    'stats' => [],
])

@php
    $parseStat = static function ($val, $defaultSuffix = '') {
        $val = (string) $val;
        $num = floatval(preg_replace('/[^0-9.]/', '', $val));
        $suf = preg_replace('/[0-9.]/', '', $val);
        if (strpos($val, '+') !== false && strpos($suf, '+') === false) {
            $suf .= '+';
        }

        return ['num' => $num ?: 0, 'suf' => $suf ?: $defaultSuffix];
    };

    $sProv = $parseStat($stats['provinces'] ?? 0);
    $sReg = $parseStat($stats['regencies'] ?? 0);
    $sRtk = $parseStat($stats['rtk'] ?? 0);
    $sCourse = $parseStat($stats['courses'] ?? 0);
@endphp

<section class="py-12 sm:py-14 lg:py-16 bg-[#0E2C49] border-t border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 reveal-up">
        <div class="mb-8 sm:mb-10">
            <h3 class="font-['Oswald',sans-serif] text-2xl sm:text-3xl lg:text-4xl font-semibold text-white leading-snug">
                SIRENATA dalam Angka
            </h3>
            <p class="text-sm sm:text-[15px] text-slate-300 mt-1">
                Cakupan wilayah, dokumen perencanaan tenaga kerja, dan pelatihan yang dikelola dalam sistem.
            </p>
        </div>

        <dl class="grid grid-cols-2 lg:grid-cols-4 gap-y-8 gap-x-6 lg:gap-0 lg:divide-x lg:divide-white/15 border-t border-white/15 pt-8 reveal-stagger">
            <div class="lg:pr-8">
                <dt class="text-xs sm:text-sm font-semibold text-slate-300 mb-2">Jangkauan Wilayah</dt>
                <dd class="font-['Oswald',sans-serif] text-4xl sm:text-5xl font-semibold text-white tabular-nums stat-counter mb-2"
                    data-target="{{ $sProv['num'] }}" data-suffix="{{ $sProv['suf'] }}">
                    {{ $sProv['num'] }}{{ $sProv['suf'] }}
                </dd>
                <p class="text-xs sm:text-sm text-slate-300/85 leading-relaxed">Provinsi yang terintegrasi dalam sistem perencanaan.</p>
            </div>

            <div class="lg:px-8">
                <dt class="text-xs sm:text-sm font-semibold text-slate-300 mb-2">Pemerintah Daerah</dt>
                <dd class="font-['Oswald',sans-serif] text-4xl sm:text-5xl font-semibold text-white tabular-nums stat-counter mb-2"
                    data-target="{{ $sReg['num'] }}" data-suffix="{{ $sReg['suf'] }}">
                    {{ $sReg['num'] }}{{ $sReg['suf'] }}
                </dd>
                <p class="text-xs sm:text-sm text-slate-300/85 leading-relaxed">Kabupaten dan kota yang menyusun dokumen RTK.</p>
            </div>

            <div class="lg:px-8">
                <dt class="text-xs sm:text-sm font-semibold text-slate-300 mb-2">Dokumen Terarsip</dt>
                <dd class="font-['Oswald',sans-serif] text-4xl sm:text-5xl font-semibold text-white tabular-nums stat-counter mb-2"
                    data-target="{{ $sRtk['num'] }}" data-suffix="{{ $sRtk['suf'] }}">
                    {{ $sRtk['num'] }}{{ $sRtk['suf'] }}
                </dd>
                <p class="text-xs sm:text-sm text-slate-300/85 leading-relaxed">Total Rencana Tenaga Kerja yang telah diverifikasi.</p>
            </div>

            <div class="lg:pl-8">
                <dt class="text-xs sm:text-sm font-semibold text-slate-300 mb-2">Peningkatan Kompetensi</dt>
                <dd class="font-['Oswald',sans-serif] text-4xl sm:text-5xl font-semibold text-white tabular-nums stat-counter mb-2"
                    data-target="{{ $sCourse['num'] }}" data-suffix="{{ $sCourse['suf'] }}">
                    {{ $sCourse['num'] }}{{ $sCourse['suf'] }}
                </dd>
                <p class="text-xs sm:text-sm text-slate-300/85 leading-relaxed">Pelatihan aktif untuk aparatur daerah.</p>
            </div>
        </dl>
    </div>
</section>
