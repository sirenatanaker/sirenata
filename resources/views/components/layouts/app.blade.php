<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.head')
</head>

<body>
    {{ $slot }}

    @livewireScripts
    {!! ToastMagic::scripts() !!}
    @stack('scripts')
</body>

</html>
