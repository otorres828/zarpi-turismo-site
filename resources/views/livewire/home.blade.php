{{--
    HOME PÚBLICO — ZARPI TRAVEL
    Muestra destinos y agencias asociados desde la API de turismo.

    Componentes utilizados:
    - <x-home.header />: Marca, navegación y acceso a agencias.
    - <x-home.hero />: Presentación y filtro local de destinos.
    - <x-home.estado-carga />: Error de consulta y reintento.
    - <x-home.destinations />: Destinos reales con acceso a su agencia.
    - <x-home.journey />: Orientación para elegir una experiencia.
    - <x-home.agencies />: Agencias asociadas y enlaces a sus tiendas.
    - <x-home.footer />: Navegación y contacto de Zarpi Travel.
--}}
@section('title', 'Destinos y experiencias en Venezuela')

<div class="zarpi-home" x-data="homeTurismo">

    <x-home.header />

    <main>

        <x-home.hero />

        <x-home.estado-carga :mensaje="$errorCarga" />

        @if (!$errorCarga)
            <x-home.destinations :destinos="$destinos" />

            <x-home.journey />

            <x-home.agencies :agencies="$agencias" />
        @endif

    </main>

    <x-home.footer />

</div>

@include('components.home.filtro-script')
