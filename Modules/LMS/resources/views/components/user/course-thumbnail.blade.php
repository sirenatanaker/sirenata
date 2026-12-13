@props([
    'thumbnailUrl' => null,
    'eventTitle' => '',
    'waveNumberLabel' => null,
    'waveYearLabel' => null,
    'waveSubtitle' => null,
    'waveNumber' => null,
])

@php
    $isDefaultThumbnail = empty($thumbnailUrl) || str_contains((string) $thumbnailUrl, 'ui-avatars.com');

    $bgHex = '13416B';
    if ($isDefaultThumbnail && !empty($thumbnailUrl) && preg_match('/background=([0-9A-Fa-f]{6})/', (string) $thumbnailUrl, $matches)) {
        $bgHex = strtoupper($matches[1]);
    }

    $primaryLabel = $waveNumberLabel ?: $waveYearLabel ?: $waveSubtitle;
    $secondaryYear = ($waveNumberLabel && $waveYearLabel) ? $waveYearLabel : null;
@endphp

@if ($isDefaultThumbnail)
    <div class="w-full h-full" style="background-color: #{{ $bgHex }};"></div>
    <div class="absolute inset-0 z-[5] pointer-events-none"
        style="background: linear-gradient(to top, rgba(15, 23, 42, 0.34) 0%, rgba(15, 23, 42, 0.08) 45%, rgba(15, 23, 42, 0) 100%);"></div>
@else
    <img src="{{ $thumbnailUrl }}"
        alt="{{ $eventTitle }}"
        width="640"
        height="360"
        loading="lazy"
        decoding="async"
        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />

    {{-- Blur slate gelap lembut yang menyatu halus ke gambar (tanpa batas garis tegas) --}}
    <div class="absolute inset-x-0 bottom-0 h-[72%] z-[4] pointer-events-none"
        style="backdrop-filter: blur(5px); -webkit-backdrop-filter: blur(5px); mask-image: linear-gradient(to top, black 0%, black 38%, transparent 100%); -webkit-mask-image: linear-gradient(to top, black 0%, black 38%, transparent 100%);"></div>
    <div class="absolute inset-0 z-[5] pointer-events-none"
        style="background: linear-gradient(to top, rgba(15, 23, 42, 0.88) 0%, rgba(15, 23, 42, 0.56) 36%, rgba(15, 23, 42, 0.18) 62%, rgba(15, 23, 42, 0) 100%);"></div>
@endif

{{-- Overlay Teks Gelombang (Atas) & Tahun (Bawah) dengan Font Oswald --}}
@if ($primaryLabel)
    <div class="absolute inset-0 z-[6] flex flex-col justify-end p-2.5 sm:p-4 pointer-events-none"
        style="font-family: 'Oswald', sans-serif;">
        <p class="text-sm sm:text-xl lg:text-[22px] font-semibold tracking-wide text-white leading-tight drop-shadow-xs truncate"
            title="{{ $waveSubtitle ?? $primaryLabel }}">
            {{ $primaryLabel }}
        </p>
        @if ($secondaryYear)
            <p class="text-[11px] sm:text-sm font-normal tracking-wider text-white/85 leading-snug mt-0.5 tabular-nums drop-shadow-xs">
                {{ $secondaryYear }}
            </p>
        @endif
    </div>
@endif
