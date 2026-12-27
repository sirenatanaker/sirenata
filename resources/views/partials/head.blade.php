<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
@if (empty($disableDarkMode) && ! request()->routeIs('landingpage.*') && ! request()->is('/'))
    @include('partials.dark-mode')
@else
    <script>
        document.documentElement.classList.remove('dark');
    </script>
@endif
@php
    $rawTitle = trim((string) ($title ?? config('app.name', 'SIRENATA')));
    $resolvedTitle = stripos($rawTitle, 'SIRENATA') !== false ? $rawTitle : "{$rawTitle} - SIRENATA";
@endphp
<title>{{ $resolvedTitle }}</title>
@stack('seo')
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
@unless (request()->routeIs('landingpage.*') || request()->is('/'))
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
@endunless
<link href="https://fonts.googleapis.com/css2?family=Kalam:wght@400;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400..700&display=swap" rel="stylesheet">

{!! ToastMagic::styles() !!}
<style>
    [x-cloak] {
        display: none !important;
    }
</style>
@vite(['resources/css/app.css', 'resources/js/app.js'])
@livewireStyles


@stack('styles')
