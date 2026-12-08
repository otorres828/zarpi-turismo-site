{{-- Navegación móvil principal del sitio turístico. --}}
<nav class="home-mobile-nav" aria-label="Navegación móvil">
    <a href="{{ route('home') }}" wire:navigate @if (request()->routeIs('home', 'home.alias')) aria-current="page" @endif>
        <span class="material-symbols-outlined" aria-hidden="true">home</span>
        <span>Inicio</span>
    </a>
    <a href="{{ route('destinos.index') }}" wire:navigate @if (request()->routeIs('destinos.index')) aria-current="page" @endif>
        <span class="material-symbols-outlined" aria-hidden="true">explore</span>
        <span>Destinos</span>
    </a>
    <a href="{{ route('mis-reservas.index') }}" wire:navigate @if (request()->routeIs('mis-reservas.*')) aria-current="page" @endif>
        <span class="material-symbols-outlined" aria-hidden="true">confirmation_number</span>
        <span>@auth Mis reservas @else Mi reserva @endauth</span>
    </a>
    <a href="{{ route('guia.viaje') }}" wire:navigate @if (request()->routeIs('guia.viaje')) aria-current="page" @endif>
        <span class="material-symbols-outlined" aria-hidden="true">help</span>
        <span>Ayuda</span>
    </a>
    <a href="{{ route('cuenta.index') }}" wire:navigate aria-label="Cuenta" @if (request()->routeIs('cuenta.index', 'perfil', 'perfil.*', 'mis-viajeros.index')) aria-current="page" @endif>
        <span class="material-symbols-outlined" aria-hidden="true">person</span>
        <span>Cuenta</span>
    </a>
</nav>
