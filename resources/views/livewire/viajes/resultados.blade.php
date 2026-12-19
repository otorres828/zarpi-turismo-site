{{-- RESULTADOS — Filtros, tarjetas y paginación del catálogo de salidas. --}}
@push('styles')
    @vite('resources/css/resultados.css')
@endpush

@section('title', $titulo.' | Zarpi Travel')

<div class="zarpi-home">

    <main class="home-results">

        <div class="home-container">

            <header class="home-results-heading">
                
                <p class="home-eyebrow">
                    ENCUENTRA TU PRÓXIMA EXPERIENCIA
                </p>

                <h1>{{ $titulo }}</h1>

                <p>Elige una categoría, agencia o destino y afina por fecha o precio.</p>

            </header>


            @if ($errorCatalogo)
                <p role="status">{{ $errorCatalogo }}</p>
            @else

            <div class="home-results-layout">

                <x-results.filtros-catalogo
                    :origenes="$origenes"
                    :$estadosDestino
                    :$estadoDestino
                    :destinos="$destinos"
                    :agencias="$agencias"
                    :categorias="$categorias"
                    :selecciones="['origenesSeleccionados' => $origenesSeleccionados, 'destinosSeleccionados' => $destinosSeleccionados, 'agenciasSeleccionadas' => $agenciasSeleccionadas, 'categoriasSeleccionadas' => $categoriasSeleccionadas]"
                />

                <section class="home-results-content" aria-labelledby="home-results-title">

                    <div class="home-results-toolbar">

                        <p id="home-results-title" aria-live="polite">

                            @if ($totalResultados > 0)
                                Mostrando <strong>{{ $inicioResultado }}–{{ $finResultado }}</strong> de {{ $totalResultados }} resultados
                            @else
                                <strong>0</strong> resultados
                            @endif

                        </p>

                        <x-results.filtros-catalogo-movil 
                            :$origenes 
                            :$estadosDestino 
                            :$estadoDestino 
                            :$destinos 
                            :$agencias 
                            :$categorias 
                        />
                        
                        <span>Venezuela 
                            <span class="material-symbols-outlined" aria-hidden="true">
                                location_on
                            </span>
                        </span>

                    </div>

                    <div wire:loading.remove>

                        <div class="home-results-grid home-results-grid-trips">

                            @forelse ($resultados as $programacion)

                                <x-programaciones.tarjeta :programacion="$programacion" />

                            @empty

                                <div class="home-results-empty">
                                    <span class="material-symbols-outlined" aria-hidden="true">travel_explore</span>
                                    <h2>No encontramos salidas con esos filtros</h2>
                                    <p>Prueba con otra categoría, agencia o rango de precio.</p>
                                    <button type="button" x-on:click="window.matchMedia('(max-width: 640px)').matches ? $dispatch('abrir-filtros-catalogo') : $wire.limpiarFiltros()" x-text="window.matchMedia('(max-width: 640px)').matches ? 'Editar filtros' : 'Quitar filtros'">Quitar filtros</button>
                                </div>

                            @endforelse

                        </div>
                    </div>

                    <div wire:loading.block style="display: none" role="status" aria-label="Cargando resultados">

                        <div class="home-results-grid home-results-loading-grid home-results-grid-trips" aria-hidden="true">

                            <x-results.loading-cards />

                        </div>

                    </div>

                    <x-paginacion 
                        :pagina-actual="$paginaActual" 
                        :total-paginas="$totalPaginas"
                        ruta="resultados" 
                        etiqueta="Paginación de resultados" 
                        :filtros="$filtros" 
                    />

                </section>

            </div>

            @endif

        </div>

    </main>

</div>
