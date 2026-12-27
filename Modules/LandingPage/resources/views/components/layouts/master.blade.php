@props([
    'title' => 'SIRENATA - Perencanaan Tenaga Kerja Nasional Kemnaker',
    'metaDescription' => 'Portal ketenagakerjaan Kemnaker RI untuk penyusunan RTK makro daerah, penilaian IPK, dan pelatihan daring aparatur melalui SIRENATA.',
    'ogImage' => null,
    'ogType' => 'website',
    'canonical' => null,
])

@php
    $seoTitle = stripos($title, 'SIRENATA') !== false ? $title : "{$title} - SIRENATA";
    $seoCanonical = $canonical ?: url()->current();
    $seoOgImage = $ogImage ?: asset('images/gedung_kemnaker_bg.webp');
@endphp

<!DOCTYPE html>
<html lang="id" class="light light-only">

<head>
    @push('seo')
        <meta name="description" content="{{ $metaDescription }}">
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="{{ $seoCanonical }}">

        {{-- Open Graph --}}
        <meta property="og:locale" content="id_ID">
        <meta property="og:type" content="{{ $ogType }}">
        <meta property="og:site_name" content="SIRENATA - Kementerian Ketenagakerjaan RI">
        <meta property="og:title" content="{{ $seoTitle }}">
        <meta property="og:description" content="{{ $metaDescription }}">
        <meta property="og:url" content="{{ $seoCanonical }}">
        <meta property="og:image" content="{{ $seoOgImage }}">
        <meta property="og:image:alt" content="{{ $seoTitle }}">

        {{-- Twitter Card --}}
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:site" content="@KemnakerRI">
        <meta name="twitter:title" content="{{ $seoTitle }}">
        <meta name="twitter:description" content="{{ $metaDescription }}">
        <meta name="twitter:image" content="{{ $seoOgImage }}">

        @stack('schema')
    @endpush

    @include('partials.head', ['disableDarkMode' => true, 'title' => $seoTitle])
</head>

<body class="bg-gray-50">
    <!-- Noise Overlay -->
    <div class="fixed inset-0 pointer-events-none z-[9999] opacity-[0.25] mix-blend-overlay"
        style="background-image: url(&quot;data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.05'/%3E%3C/svg%3E&quot;);">
    </div>

    <!-- Global Layout Navbar -->
    <x-landingpage::navbar />

    <!-- Main Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- Global Layout Footer & Scroll to Top -->
    <x-landingpage::footer />
    <x-landingpage::scroll-top />

    @livewireScripts
    {!! ToastMagic::scripts() !!}
    @stack('scripts')
</body>

</html>
