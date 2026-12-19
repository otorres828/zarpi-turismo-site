{{-- CABECERA DE AUTENTICACIÓN DE ZARPI TRAVEL. --}}
@php
    $marca = \App\Support\TiendaAgencia::datos();
    $nombre = $marca['nombre'] ?? 'Zarpi Travel';
    $logo = $marca['logo_header_url'] ?? asset('assets/img/logo/icon-header.png');
@endphp

<header class="home-header zarpi-header">

    <div class="home-container home-nav" style="min-height: 76px;">

        <a class="home-brand" href="{{ route('home') }}" wire:navigate aria-label="{{ $nombre }}, inicio">
            <img class="home-logo" style="width: 212px; height: auto;" src="{{ $logo }}" alt="{{ $nombre }}" width="2172" height="724">
        </a>

    </div>

</header>
