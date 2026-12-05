{{--
    LAYOUTS/CHECKOUT — Rodando
    Organiza el detalle del viaje y las pantallas de pasajeros y pago.

    Componentes utilizados:
    - <x-layout.header />: Cabecera del checkout.
    - <x-layout.content />: Contenido de la pantalla.
    - <x-layout.loader.spin />: Indicador global de carga.
--}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Compara y reserva viajes en autobús y carro por puesto por Venezuela.">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="64x64">

    <title>Rodando | @yield('title', isset($title) ? str($title)->before(' |')->toString() : 'Viaja por Venezuela')</title>

    @include('components.layout.header.styles')

    @include('components.layout.header.scripts')

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles

    @stack('styles')

</head>

<body class="bg-slate-50 dark:bg-background-dark text-[#111618] dark:text-white transition-colors duration-200">

    <div class="flex min-h-screen flex-col pb-16 lg:pb-0">

        <x-layout.header />

        <x-layout.content>

            {{ $slot }}

        </x-layout.content>

    </div>

    <x-layout.loader.spin />

    @livewireScripts

    @stack('scripts')

</body>
</html>
