<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.head')
</head>

<body class="bg-gray-50 min-h-screen">
    <x-landingpage::navbar />
    {{ $slot }}
    <x-landingpage::footer />
    @livewireScripts
    {!! ToastMagic::scripts() !!}
    @stack('scripts')
</body>

</html>
