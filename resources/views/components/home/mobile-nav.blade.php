{{-- Navegación móvil del catálogo turístico y del home de agencia. --}}
@props(['agencia' => []])

<nav class="home-mobile-nav" aria-label="Navegación móvil">
    <a href="{{ route('home') }}" wire:navigate @if (!$agencia) aria-current="page" @endif>
        <span class="material-symbols-outlined" aria-hidden="true">home</span>
        <span>Inicio</span>
    </a>
    <a href="#destinos">
        <span class="material-symbols-outlined" aria-hidden="true">explore</span>
        <span>Destinos</span>
    </a>
    <a href="{{ $agencia ? '#proximos-viajes' : '#agencias' }}">
        <span class="material-symbols-outlined" aria-hidden="true">{{ $agencia ? 'landscape' : 'storefront' }}</span>
        <span>{{ $agencia ? 'Salidas' : 'Agencias' }}</span>
    </a>
    <a href="#contacto">
        <span class="material-symbols-outlined" aria-hidden="true">chat</span>
        <span>Contacto</span>
    </a>
</nav>
