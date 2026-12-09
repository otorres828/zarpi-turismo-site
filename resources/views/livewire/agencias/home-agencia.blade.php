{{--
    HOME DE AGENCIA — TURISMO
    Consulta el catálogo por agencia y presenta su identidad, banner y salidas.

    Componentes utilizados:
    - <x-agencias.header />: Identidad de la agencia y navegación en el layout.
    - <x-home.hero />: Banner de la agencia y búsqueda local.
    - <x-home.estado-carga />: Error de consulta y reintento.
    - <x-home.proximos-viajes />: Paquetes de las próximas salidas disponibles.
    - <x-home.banner-destacado />: Promoción configurada en la agencia.
    - <x-home.destinations />: Destinos mejor valorados de la agencia.
    - <x-home.footer />: Contacto y regreso al catálogo general.
--}}
@section('title', $agencia['nombre'] ?? 'Agencia de viajes')
@section('home-header')
    <x-agencias.header :agencia="$agencia" />
@endsection

<div class="zarpi-home" x-data="homeTurismo">

    <main>

        <x-home.estado-carga :mensaje="$errorCarga" />

        @if ($agencia && !$errorCarga)
            <x-home.hero
                :agencia="$agencia"
                :banner="$banner"
            />

            <x-home.proximos-viajes
                :viajes="$viajes"
                :agencia="$agencia"
            />

            <x-home.banner-destacado :destacado="$destacado" />

            <x-home.destinations
                :destinos="$destinos"
                :agencia-id="$agencia_id"
            />
        @endif

    </main>

    <x-home.footer :agencia="$agencia" />

</div>

@include('components.home.filtro-script')

