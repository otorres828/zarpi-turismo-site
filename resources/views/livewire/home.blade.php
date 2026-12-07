{{--
    HOME GENERAL — MAQUETA DE ZARPI TRAVEL
    Presenta destinos y agencias con datos locales de muestra. Su API queda pendiente.

    Componentes utilizados:
    - <x-home.header />: Marca, navegación y acceso a agencias.
    - <x-home.hero />: Presentación y autocompletado local.
    - <x-home.destinos-carrusel />: Carrusel de destinos para descubrir.
    - <x-home.categorias />: Acceso directo a cada tipo de experiencia.
    - <x-home.programaciones />: Carrusel de próximas salidas.
    - <x-home.journey />: Orientación para elegir una experiencia.
    - <x-home.agencies />: Presentación de agencias y acceso a sus homes.
    - <x-home.footer />: Navegación y contacto de Zarpi Travel.
--}}
@section('title', 'Destinos y experiencias en Venezuela')

<div class="zarpi-home" x-data="homeTurismo([], [], [], @js($sugerencias))">

    <x-home.header />

    <main>

        <x-home.hero />

        @if ($errorCatalogo)
            <p class="home-container" role="status">{{ $errorCatalogo }}</p>
        @else
            <x-home.programaciones :programaciones="$programaciones" />
        @endif

        <x-home.categorias :categorias="$categorias" />

        <x-home.destinos-carrusel :destinos="$destinos" />

        <x-home.journey />

        <x-home.agencies :agencies="$agencias" />

    </main>

    <x-home.footer />

</div>

@include('components.home.filtro-script')
