{{-- MENÚ MÓVIL DE LA PÁGINA DE AGENCIA. --}}
<nav class="agency-mobile-nav" aria-label="Navegación de la agencia">
    <a href="{{ route('home') }}" wire:navigate>
        <span class="material-symbols-outlined" aria-hidden="true">home</span>
        <span>Inicio</span>
    </a>
    <a href="#proximos-viajes">
        <span class="material-symbols-outlined" aria-hidden="true">confirmation_number</span>
        <span>Salidas</span>
    </a>
    <a href="#destinos">
        <span class="material-symbols-outlined" aria-hidden="true">explore</span>
        <span>Destinos</span>
    </a>
    <a href="#contacto">
        <span class="material-symbols-outlined" aria-hidden="true">help</span>
        <span>Contacto</span>
    </a>
</nav>
