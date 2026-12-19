{{--
    CAMPOS DE FILTRO DEL CATÁLOGO
    Comparte opciones entre la barra de escritorio y el borrador móvil.
--}}
@props([
    'origenes',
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
    
    <label class="home-filter-label" for="filtro-estado-destino{{ $sufijo }}">Estado del destino</label>
    <select id="filtro-estado-destino{{ $sufijo }}"
        @if ($movil)
            x-model="borrador.estadoDestino" x-on:change="$nextTick(() => cambiarNivel('estadoDestino'))"
            :disabled="cargando || aplicando"
        @else
            wire:model.live.change="estadoDestino"
            wire:loading.attr="disabled" wire:target="estadoDestino"
        @endif
    >
        <option value="">Cualquier estado</option>
        @if ($estadoDestino !== '' && ! in_array($estadoDestino, $estadosDestino, true))
            <option value="{{ $estadoDestino }}">{{ $estadoDestino }}</option>
        @endif
        @foreach ($estadosDestino as $estado)
            <option value="{{ $estado }}">{{ $estado }}</option>
        @endforeach
    </select>

    {{-- Los niveles se presentan en el mismo orden que sus dependencias. --}}
    @foreach ([
        ['origenes', 'Origen', 'origenesSeleccionados', $origenes, true],
        ['categorias', 'Categorías', 'categoriasSeleccionadas', $categorias, false],
        ['agencias', 'Agencias', 'agenciasSeleccionadas', $agencias, true],
        ['destinos', 'Destinos', 'destinosSeleccionados', $destinos, true],
    ] as [$grupo, $etiqueta, $modelo, $opciones, $buscable])
        @continue(in_array($grupo, ['origenes', 'agencias'], true) && TiendaAgencia::id() !== null)
        <details class="home-filter-accordion" wire:key="filtro-{{ $contexto }}-{{ $modelo }}" wire:ignore.self
            @if ($grupo === 'categorias' || !empty($selecciones[$modelo])) open @endif>
            <summary>{{ $etiqueta }}</summary>
            <div class="home-filter-options" role="group" aria-label="{{ $etiqueta }}">
                <x-results.opciones-catalogo :$opciones :$modelo :$movil :$grupo :$etiqueta :$buscable />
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
    
    {{-- Filtro: Búsqueda por texto (destino, salida o agencia) --}}
    <label class="home-filter-label" for="filtro-busqueda{{ $sufijo }}">Buscar</label>
    <input
        id="filtro-busqueda{{ $sufijo }}"
        class="home-filter-search"
        type="search"
        placeholder="Destino, salida o agencia"
        @if ($movil) x-model="borrador.busqueda" @else wire:model.live.debounce.400ms="busqueda" @endif
    >
    
</div>