{{--
    CAMPOS DE FILTRO DEL CATÁLOGO
    Comparte opciones entre la barra de escritorio y el borrador móvil.
--}}
@props([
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
    
    @if (TiendaAgencia::id() === null)
        {{-- Filtro: Agencias --}}
        <details
            class="home-filter-accordion"
            wire:key="filtro-{{ $contexto }}-agenciasSeleccionadas"
            wire:ignore.self
            @if (!empty($selecciones['agenciasSeleccionadas'])) open @endif
        >
            <summary>Agencias</summary>

            <div class="home-filter-options" role="group" aria-label="Agencias">

                <x-results.opciones-catalogo 
                    :opciones="$agencias" 
                    modelo="agenciasSeleccionadas" 
                    :movil="$movil" 
                />

            </div>
            
        </details>
    
    @endif

    {{-- Filtro: Destinos --}}
    <details
        class="home-filter-accordion"
        wire:key="filtro-{{ $contexto }}-destinosSeleccionados"
        wire:ignore.self
        @if (!empty($selecciones['destinosSeleccionados'])) open @endif
    >
        <summary>Destinos</summary>

        <div class="home-filter-options" role="group" aria-label="Destinos">

            <x-results.opciones-catalogo 
            :opciones="$destinos" 
            modelo="destinosSeleccionados" 
            :movil="$movil" 
            />

        </div>

    </details>

    {{-- Filtro: Categorías (fieldset fijo en escritorio, acordeón desplegable en móvil) --}}
    @if (!$movil)

        <fieldset class="home-results-category-filter">

            <legend>Categorías</legend>

            <x-results.opciones-catalogo 
            :opciones="$categorias" 
            modelo="categoriasSeleccionadas" 
            :movil="$movil" 
            />
        </fieldset>

    @else

        <details
            class="home-filter-accordion"
            wire:key="filtro-movil-categoriasSeleccionadas"
            wire:ignore.self
            @if (!empty($selecciones['categoriasSeleccionadas'])) open @endif
        >
            <summary>Categorías</summary>

            <div class="home-filter-options" role="group" aria-label="Categorías">

                <x-results.opciones-catalogo 
                    :opciones="$categorias" 
                    modelo="categoriasSeleccionadas" 
                    :movil="$movil" 
                />

            </div>

        </details>

    @endif
    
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