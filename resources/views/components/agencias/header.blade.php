{{-- CABECERA PROPIA PARA LA PÁGINA DE CADA AGENCIA. --}}
@props(['agencia' => []])

<header class="site-header">
    <div class="home-container home-nav">
        <a class="home-brand" href="{{ route('home') }}" wire:navigate aria-label="{{ $agencia['nombre'] ?? 'Agencia' }}, inicio">
            @if ($agencia['logo_header_url'] ?? null)
                <img class="home-logo home-agency-brand" src="{{ $agencia['logo_header_url'] }}" alt="{{ $agencia['nombre'] ?? 'Agencia' }}" width="190" height="70">
            @else
                <span class="home-brand-name">{{ $agencia['nombre'] ?? 'Agencia de viajes' }}</span>
            @endif
        </a>

        <nav class="home-links" aria-label="Navegación de la agencia">
            <a href="{{ route('resultados') }}" wire:navigate>Próximas salidas</a>
            <a href="{{ route('destinos.index') }}" wire:navigate>Destinos</a>
            <a href="{{ route('mis-reservas.index') }}" wire:navigate>Mis reservas</a>
        </nav>

        <div class="home-account home-desktop-cta">
            @auth
                <a class="home-login" href="{{ route('perfil') }}" wire:navigate>Mi perfil</a>
            @else
                <a class="home-login" href="{{ route('login') }}" wire:navigate>Iniciar sesión</a>
                <a class="home-button home-button-small" href="{{ route('register') }}" wire:navigate>
                    Registrarse <span aria-hidden="true">↗</span>
                </a>
            @endauth
        </div>
    </div>
</header>

<x-agencias.mobile-nav />
