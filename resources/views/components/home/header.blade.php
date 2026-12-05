<header class="home-header">

    <div class="home-container home-nav">

        <a class="home-brand" href="{{ route('home') }}" wire:navigate aria-label="Rodando, inicio">
            <img class="home-logo" src="{{ asset('assets/img/logo/icon-header.png') }}" alt="Rodando" width="2172" height="724">
        </a>

        <nav class="home-links" aria-label="Navegación principal">
            <a href="#destinos">Destinos</a>
            <a href="#como-viajar">Cómo viajar</a>
            <a href="{{ route('lookup') }}" wire:navigate>Mi reserva</a>
            <a href="{{ route('help') }}" wire:navigate>Ayuda</a>
        </nav>

        <div class="home-account @if(auth('web')->check()) home-account-auth @endif">

            @if(auth('web')->check())
                <livewire:perfil.cuenta-menu />
            @else
            <a class="home-login" href="{{ route('login') }}" wire:navigate>Iniciar sesión</a>
            <a class="home-button home-button-small" href="{{ route('register') }}" wire:navigate>Registrarme <span aria-hidden="true">↗</span></a>
            @endif

        </div>

    </div>

</header>

<x-layout.header.mobile />
