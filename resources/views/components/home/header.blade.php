{{-- CABECERA DEL HOME GENERAL DE ZARPI TRAVEL. --}}
<header class="site-header zarpi-header">
    <div class="home-container home-nav" style="min-height: 76px;">
        <a class="home-brand" href="{{ route('home') }}" wire:navigate aria-label="Zarpi Travel, inicio">
            <img class="home-logo" style="width: 212px; height: auto;" src="{{ asset('assets/img/logo/icon-header.png') }}" alt="Zarpi Travel" width="2172" height="724">
        </a>

        <nav class="home-links" aria-label="Navegación principal">
            <a href="{{ route('destinos.index') }}" wire:navigate @if (request()->routeIs('destinos.index')) aria-current="page" @endif>Destinos</a>
            <a href="{{ route('agencias.index') }}" wire:navigate @if (request()->routeIs('agencias.index')) aria-current="page" @endif>Agencias</a>
            <a href="{{ route('guia.viaje') }}" wire:navigate @if (request()->routeIs('guia.viaje')) aria-current="page" @endif>Cómo elegir tu viaje</a>
            <a href="{{ route('mis-reservas.index') }}" wire:navigate @if (request()->routeIs('mis-reservas.*')) aria-current="page" @endif>@auth Mis reservas @else Mi reserva @endauth</a>
        </nav>

        <div class="home-account home-desktop-cta">
            @auth
                <a class="home-login header-profile" href="{{ route('perfil') }}" wire:navigate
                    @if (request()->routeIs('perfil')) aria-current="page" @elseif (request()->routeIs('perfil.*', 'mis-viajeros.index')) aria-current="location" @endif>
                    <span class="material-symbols-outlined" aria-hidden="true">account_circle</span>
                    Mi perfil
                </a>
            @else
                <a class="home-login" href="{{ route('login') }}" wire:navigate>Iniciar sesión</a>
                <a class="home-button home-button-small" href="{{ route('register') }}" wire:navigate>
                    Registrarse <span aria-hidden="true">↗</span>
                </a>
            @endauth
        </div>
    </div>
</header>

<x-home.mobile-nav />
