{{--
    CAMPOS DE FILTRO DEL CATÁLOGO
    Comparte opciones entre la barra de escritorio y el borrador móvil.
--}}
@props([
    'origenes',
    'estadoOrigen',
    'estadosDestino',
    'estadoDestino',
    'destinos',
    'agencias',
    'categorias',
    'selecciones' => [],
    'movil' => false,
])

@use('App\Support\TiendaAgencia')

<div>

    @php
        $meses = [
            'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
            'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre',
        ];
    
        $sufijo = $movil ? '-movil' : '';
        $contexto = $movil ? 'movil' : 'escritorio';
    @endphp

    {{-- Filtro: Búsqueda por texto (destino, salida o agencia) --}}

    <label class="home-filter-label" for="filtro-busqueda{{ $sufijo }}">Buscar</label>

    <input
        id="filtro-busqueda{{ $sufijo }}"
        class="home-filter-search"
        type="search"
        placeholder="Destino, salida o agencia"
        @if ($movil) x-model="borrador.busqueda" @else wire:model.live.debounce.400ms="busqueda" @endif
    >

    @if (TiendaAgencia::id() === null)

        <label class="home-filter-label" for="filtro-estado-origen{{ $sufijo }}">Estado de origen</label>

        <select
            id="filtro-estado-origen{{ $sufijo }}"
            @if ($movil)
                x-model="borrador.estadoOrigen"
                x-on:change="$nextTick(() => cambiarNivel('estadoOrigen'))"
                :disabled="cargando || aplicando"
            @else
                wire:model.live.change="estadoOrigen"
                wire:loading.attr="disabled"
                wire:target="estadoOrigen,estadoDestino"
            @endif
        >
            <option value="">Cualquier estado</option>

            @if ($estadoOrigen !== '' && ! in_array($estadoOrigen, array_column($origenes, 'id')))

                <option value="{{ $estadoOrigen }}" selected>Origen no disponible</option>

            @endif

            @foreach ($origenes as $origen)

                <option value="{{ $origen['id'] }}" @selected($estadoOrigen === (string) $origen['id'])>{{ $origen['nombre'] }}</option>

            @endforeach

        </select>

    @endif

    <label class="home-filter-label" for="filtro-estado-destino{{ $sufijo }}">Estado de destino</label>

    <select
        id="filtro-estado-destino{{ $sufijo }}"
        @if ($movil)
            x-model="borrador.estadoDestino"
            x-on:change="$nextTick(() => cambiarNivel('estadoDestino'))"
            :disabled="cargando || aplicando"
        @else
            wire:model.live.change="estadoDestino"
            wire:loading.attr="disabled"
            wire:target="estadoOrigen,estadoDestino"
        @endif
    >
        <option value="">Cualquier estado</option>

        @if ($movil)

            <template x-for="estado in opciones.estadosDestino" :key="estado">

                <option :value="estado" x-text="estado"></option>

            </template>

            <template x-if="borrador.estadoDestino && !opciones.estadosDestino.includes(borrador.estadoDestino)">

                <option :value="borrador.estadoDestino" x-text="borrador.estadoDestino"></option>

            </template>

        @else

            @if ($estadoDestino !== '' && ! in_array($estadoDestino, $estadosDestino, true))

                <option value="{{ $estadoDestino }}" selected>{{ $estadoDestino }}</option>

            @endif

            @foreach ($estadosDestino as $estado)

                <option value="{{ $estado }}" @selected($estadoDestino === $estado)>{{ $estado }}</option>

            @endforeach

        @endif

    </select>

    {{-- Los niveles se presentan en el mismo orden que sus dependencias. --}}

    @foreach ([
        ['categorias', 'Categorías', 'categoriasSeleccionadas', $categorias, false],
        ['agencias', 'Agencias', 'agenciasSeleccionadas', $agencias, true],
        ['destinos', 'Destinos', 'destinosSeleccionados', $destinos, true],
    ] as [$grupo, $etiqueta, $modelo, $opciones, $buscable])

        @continue($grupo === 'agencias' && TiendaAgencia::id() !== null)

        <details class="home-filter-accordion" wire:key="filtro-{{ $contexto }}-{{ $modelo }}" wire:ignore.self
            @if (! empty($selecciones[$modelo])) open @endif>

            <summary>{{ $etiqueta }}</summary>

            <div class="home-filter-options" role="group" aria-label="{{ $etiqueta }}">

                <x-results.opciones-catalogo
                    :$opciones
                    :$modelo
                    :$movil
                    :$grupo
                    :$etiqueta
                    :$buscable
                />

            </div>

        </details>

    @endforeach

    {{-- Filtro: Fecha (mes de salida) --}}

    <label class="home-filter-label" for="filtro-mes{{ $sufijo }}">Fecha (mes)</label>

    <select id="filtro-mes{{ $sufijo }}" @if ($movil) x-model="borrador.mes" @else wire:model.live.change="mes" @endif>
        <option value="">Cualquier fecha</option>

        @foreach ($meses as $indice => $nombre)

            <option value="{{ $indice + 1 }}">{{ $nombre }}</option>

        @endforeach

    </select>

    {{-- Filtro: Precio máximo en USD --}}

    <label class="home-filter-label" for="filtro-precio{{ $sufijo }}">Precio hasta (USD)</label>

    <div class="home-filter-price">

        <span>$</span>

        <input
            id="filtro-precio{{ $sufijo }}"
            type="number"
            min="0"
            step="any"
            placeholder="Sin máximo"
            @if ($movil) x-model="borrador.precioHasta" @else wire:model.live.debounce.400ms="precioHasta" @endif
        >

    </div>

</div>