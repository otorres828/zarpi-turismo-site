{{--
    CABECERA DEL HOME TURÍSTICO
    Componentes utilizados:
    - <x-home.mobile-nav />: Navegación móvil de destinos y agencias.
--}}
@props(['agencia' => []])

<header class="home-header">

    <div class="home-container home-nav">

        <a class="home-brand" href="{{ $agencia ? route('agencias.home', ['agencia_id' => $agencia['id']]) : route('home') }}" wire:navigate aria-label="{{ $agencia['nombre'] ?? 'Zarpi Travel' }}, inicio">
            @if ($agencia)
                @if ($agencia['logo_url'] ?? null)
                    <img class="home-logo home-agency-brand" src="{{ $agencia['logo_url'] }}" alt="{{ $agencia['nombre'] }}" width="190" height="70">
                @else
                    <span class="home-brand-name">{{ $agencia['nombre'] }}</span>
                @endif
            @else
                <img class="home-logo" src="{{ asset('assets/img/logo/icon-header.png') }}" alt="Zarpi Travel" width="2172" height="724">
            @endif
        </a>

        <nav class="home-links" aria-label="Navegación principal">
            <a href="#destinos">Destinos</a>
            @if ($agencia)
                <a href="#proximos-viajes">Próximas salidas</a>
                <a href="#contacto">Contacto</a>
            @else
                <a href="#agencias">Agencias</a>
                <a href="#como-viajar">Cómo elegir tu viaje</a>
            @endif
        </nav>

        <a class="home-button home-button-small home-desktop-cta" href="{{ $agencia ? route('home').'#agencias' : '#destinos' }}" @if ($agencia) wire:navigate @endif>
            {{ $agencia ? 'Explorar agencias' : 'Explorar destinos' }} <span aria-hidden="true">↗</span>
        </a>

    </div>

</header>

<x-home.mobile-nav :agencia="$agencia" />
