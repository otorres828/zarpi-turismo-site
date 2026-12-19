{{--
    HOME DE AGENCIA — TURISMO
    Consulta el catálogo por agencia y presenta su identidad, banner y salidas.

    Componentes utilizados:
    - <x-agencias.header />: Identidad de la agencia y navegación en el layout.
    - <x-home.hero />: Banner principal de la agencia, sin buscador.
    - <x-home.estado-carga />: Error de consulta y reintento.
    - <x-home.programaciones />: Carrusel y tarjetas compartidos con el home general.
    - <x-home.banner-destacado />: Promoción configurada en la agencia.
    - <x-home.destinos-carrusel />: Carrusel y tarjetas compartidos con el home general.
    - <x-home.valoraciones />: Las diez opiniones de mayor puntuación de la agencia.
--}}
@use('App\Support\TiendaAgencia')

@section('title', $agencia['nombre'] ?? 'Agencia de viajes')

<div class="zarpi-home home-agency-page" x-data="homeTurismo">

    <main>

        <x-home.estado-carga :mensaje="$errorCarga" />

        @if ($agencia && !$errorCarga)

            @php($filtrosAgencia = TiendaAgencia::id() === null ? ['agencia' => [$agencia_id]] : [])

            <x-home.hero
                :agencia="$agencia"
                :banner="$banner"
            />

            <x-home.programaciones
                :programaciones="$viajes"
                id="proximos-viajes"
                titulo="Próximas salidas."
                :filtrar="true"
                :filtros="$filtrosAgencia"
            />

            <x-home.banner-destacado :destacado="$destacado" />

            <x-home.destinos-carrusel
                :destinos="$destinos"
                :filtros="$filtrosAgencia"
            />

            <x-home.valoraciones :valoraciones="$valoraciones" />

        @endif

    </main>


</div>

@include('components.home.filtro-script')

