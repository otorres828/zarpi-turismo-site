{{-- CABECERA DEL HOME GENERAL DE ZARPI TRAVEL. --}}
<header class="home-header">
    <div class="home-container home-nav">
        <a class="home-brand" href="{{ route('home') }}" wire:navigate aria-label="Zarpi Travel, inicio">
            <img class="home-logo" src="{{ asset('assets/img/logo/icon-header.png') }}" alt="Zarpi Travel" width="2172" height="724">
        </a>

        <nav class="home-links" aria-label="Navegación principal">
            <a href="{{ route('destinos.index') }}" wire:navigate @if (request()->routeIs('destinos.index')) aria-current="page" @endif>Destinos</a>
            <a href="{{ route('agencias.index') }}" wire:navigate @if (request()->routeIs('agencias.index')) aria-current="page" @endif>Agencias</a>
            <a href="{{ route('guia.viaje') }}" wire:navigate @if (request()->routeIs('guia.viaje')) aria-current="page" @endif>Cómo elegir tu viaje</a>
            <a href="{{ route('home') }}#proximas-programaciones" wire:navigate>@auth Mis reservas @else Mi reserva @endauth</a>
        </nav>

        <div class="home-account home-desktop-cta">
            @auth
                <span class="home-profile-label">Mi perfil</span>
                <a class="home-login" href="{{ route('home') }}" wire:navigate>Mi perfil</a>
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
