{{--
    CAMPOS DE FILTRO DEL CATÁLOGO
    Comparte opciones entre la barra de escritorio y el borrador móvil.
--}}
@props(['destinos', 'agencias', 'categorias', 'selecciones' => [], 'movil' => false])

@foreach (['destinosSeleccionados' => ['Destinos', $destinos], 'agenciasSeleccionadas' => ['Agencias', $agencias], 'categoriasSeleccionadas' => ['Categorías', $categorias]] as $modelo => [$titulo, $opciones])
    @if (!$movil && $modelo === 'categoriasSeleccionadas')
        <fieldset class="home-results-category-filter">
            <legend>{{ $titulo }}</legend>
            <x-results.opciones-catalogo :opciones="$opciones" :modelo="$modelo" :movil="$movil" />
        </fieldset>
    @else
        <details
            class="home-filter-accordion"
            wire:key="filtro-{{ $movil ? 'movil' : 'escritorio' }}-{{ $modelo }}"
            wire:ignore.self
            @if (!empty($selecciones[$modelo])) open @endif
        >
            <summary>{{ $titulo }}</summary>
            <div class="home-filter-options" role="group" aria-label="{{ $titulo }}">
                <x-results.opciones-catalogo :opciones="$opciones" :modelo="$modelo" :movil="$movil" />
            </div>
        </details>
    @endif
@endforeach

<label class="home-filter-label" for="filtro-mes{{ $movil ? '-movil' : '' }}">Fecha (mes)</label>
<select
    id="filtro-mes{{ $movil ? '-movil' : '' }}"
    @if ($movil) x-model="borrador.mes" @else wire:model.live.change="mes" @endif
>
    <option value="">Cualquier fecha</option>
    @foreach (['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'] as $indice => $nombre)
        <option value="{{ $indice + 1 }}">{{ $nombre }}</option>
    @endforeach
</select>

<label class="home-filter-label" for="filtro-precio{{ $movil ? '-movil' : '' }}">Precio hasta (USD)</label>
<div class="home-filter-price">
    <span>$</span>
    <input
        id="filtro-precio{{ $movil ? '-movil' : '' }}"
        type="number" min="0" step="any" placeholder="Sin máximo"
        @if ($movil) x-model="borrador.precioHasta" @else wire:model.live.debounce.400ms="precioHasta" @endif
    >
</div>

<label class="home-filter-label" for="filtro-busqueda{{ $movil ? '-movil' : '' }}">Buscar</label>
<input
    class="home-filter-search"
    id="filtro-busqueda{{ $movil ? '-movil' : '' }}"
    type="search" placeholder="Destino, salida o agencia"
    @if ($movil) x-model="borrador.busqueda" @else wire:model.live.debounce.400ms="busqueda" @endif
>
