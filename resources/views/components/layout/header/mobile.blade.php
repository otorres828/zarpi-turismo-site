<nav class="home-mobile-nav font-display" aria-label="Navegación móvil">

    <a href="{{ route('home') }}" wire:navigate @if(request()->routeIs('home')) aria-current="page" @endif>
        <span class="material-symbols-outlined" aria-hidden="true">home</span>
        <span>Inicio</span>
    </a>
    <a href="{{ route('home') }}#destinos">
        <span class="material-symbols-outlined" aria-hidden="true">explore</span>
        <span>Destinos</span>
    </a>
    <a href="{{ route('lookup') }}" wire:navigate>
        <span class="material-symbols-outlined" aria-hidden="true">directions_bus</span>
        <span>Mi reserva</span>
    </a>
    <a href="{{ route('help') }}" wire:navigate>
        <span class="material-symbols-outlined" aria-hidden="true">help</span>
        <span>Ayuda</span>
    </a>
    <a href="{{ route('login') }}" wire:navigate>
        <span class="material-symbols-outlined" aria-hidden="true">person</span>
        <span>Cuenta</span>
    </a>

</nav>
