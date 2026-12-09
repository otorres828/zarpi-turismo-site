{{--
    LAYOUTS/HOME — SITIO Zarpi Travel
    Define la estructura base de la página de inicio.

    Componentes utilizados:
    - <x-home.header />: Logo de Zarpi Travel con enlace al inicio.
    - <x-layout.content />: Contenedor del contenido del home.
--}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Tu próximo destino empieza aquí. Descubre Venezuela y prepara tu próximo viaje con Zarpi Travel.">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="64x64">

    <title>Zarpi Travel | @yield('title', 'Viaja por Venezuela')</title>

    @include('components.layout.header.styles')

    @include('components.layout.header.scripts')

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles

    @stack('styles')

</head>

<body class="bg-white text-[#091C3B]">

    <div class="flex min-h-screen flex-col">

        <div class="zarpi-home" style="padding-bottom: 0;">
            @if (\App\Support\TiendaAgencia::datos())
                <x-agencias.header :agencia="\App\Support\TiendaAgencia::datos()" />
            @else
                <x-home.header />
            @endif
        </div>

        <x-layout.content>

            {{ $slot }}

        </x-layout.content>

    </div>

    @livewireScripts

    @stack('scripts')

</body>
</html>
