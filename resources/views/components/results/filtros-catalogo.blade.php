{{--
    FILTROS DEL CATÁLOGO
    Consulta las salidas al seleccionar opciones o al terminar de escribir.
--}}
@props(['origenes', 'destinos', 'agencias', 'categorias', 'selecciones'])

<aside class="home-results-filters" aria-label="Filtros de búsqueda">

    <div class="home-filter-fields">

        <div class="home-results-filter-heading">

            <h2>Filtros</h2>

            <button 
                type="button" 
                x-on:click="$wire.limpiarFiltros()" 
                wire:loading.attr="disabled" 
                wire:target="limpiarFiltros"
                >
                Limpiar
            </button>

        </div>

        <x-results.campos-catalogo 
            :origenes="$origenes"
            :destinos="$destinos" 
            :agencias="$agencias" 
            :categorias="$categorias" 
            :selecciones="$selecciones"
         />

    </div>
    
</aside>
