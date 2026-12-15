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
        class="w-full h-full object-cover transition-transform duration-300 ease-out group-hover:scale-[1.02]" />

    <div class="absolute inset-0 z-[5] pointer-events-none"
        style="background: linear-gradient(to top, rgba(15, 23, 42, 0.92) 0%, rgba(15, 23, 42, 0.72) 32%, rgba(15, 23, 42, 0.22) 60%, rgba(15, 23, 42, 0) 85%);"></div>
@endif

@if ($primaryLabel)
    <div class="absolute inset-0 z-[6] flex flex-col justify-end p-3 sm:p-4 pointer-events-none"
        style="font-family: 'Oswald', sans-serif;">
        <p class="text-sm sm:text-xl lg:text-[22px] font-semibold tracking-wide text-white leading-tight truncate"
            style="text-shadow: 0 1px 2px rgba(15, 23, 42, 0.55);"
            title="{{ $waveSubtitle ?? $primaryLabel }}">
            {{ $primaryLabel }}
        </p>
        @if ($secondaryYear)
            <p class="text-[11px] sm:text-sm font-normal tracking-wider text-white/90 leading-snug mt-0.5 tabular-nums"
                style="text-shadow: 0 1px 2px rgba(15, 23, 42, 0.55);">
                {{ $secondaryYear }}
            </p>
        @endif
    </div>
@endif
