{{-- MENÚ MÓVIL DE LA PÁGINA DE AGENCIA. --}}
<nav class="agency-mobile-nav" aria-label="Navegación de la agencia">
    <a href="{{ route('home') }}" wire:navigate>
        <span class="material-symbols-outlined" aria-hidden="true">home</span>
        <span>Inicio</span>
    </a>
    <a href="{{ route('resultados') }}" wire:navigate>
        <span class="material-symbols-outlined" aria-hidden="true">confirmation_number</span>
        <span>Salidas</span>
    </a>
    <a href="{{ route('destinos.index') }}" wire:navigate>
        <span class="material-symbols-outlined" aria-hidden="true">explore</span>
        <span>Destinos</span>
    </a>
    <a href="{{ route('mis-reservas.index') }}" wire:navigate>
        <span class="material-symbols-outlined" aria-hidden="true">help</span>
        <span>Mis reservas</span>
    </a>
</nav>
