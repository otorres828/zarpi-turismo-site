{{-- RESULTADOS — Filtros, tarjetas y paginación del catálogo de salidas. --}}
@push('styles')
    @vite('resources/css/resultados.css')
@endpush
@section('title', $titulo.' | Zarpi Travel')
<div class="zarpi-home">
    <x-home.header />
    <main class="home-results">
        <div class="home-container">
            <header class="home-results-heading">
                <p class="home-eyebrow">ENCUENTRA TU PRÓXIMA EXPERIENCIA</p>
                <h1>{{ $titulo }}</h1>
                <p>Filtra por destino, agencia, categoría, fecha o precio y encuentra tu próxima salida.</p>
            </header>

            <div class="home-results-layout">
                <x-results.filtros-catalogo
                    :destinos="$destinos"
                    :agencias="$agencias"
                    :categorias="$categorias"
                    :selecciones="['destinosSeleccionados' => $destinosSeleccionados, 'agenciasSeleccionadas' => $agenciasSeleccionadas]"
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
                        <x-results.filtros-catalogo-movil :destinos="$destinos" :agencias="$agencias" :categorias="$categorias" />
                        <span>Venezuela <span class="material-symbols-outlined" aria-hidden="true">location_on</span></span>
                    </div>

                    <div wire:loading.remove>
                        <div class="home-results-grid home-results-grid-trips">
                            @forelse ($resultados as $programacion)
                                <article class="home-experience">
                                    <a class="home-experience-cover" href="{{ route('programaciones.show', ['slug' => str($programacion['nombre'])->slug()]) }}" wire:navigate aria-label="Ver {{ $programacion['nombre'] }}">
                                        <img src="{{ asset($programacion['imagen']) }}" alt="{{ $programacion['destino'] }}" width="800" height="600" loading="lazy">
                                        <span class="home-experience-category">{{ $programacion['categoria_nombre'] }}</span>
                                        <span class="home-experience-duration">{{ $programacion['duracion_catalogo'] }}</span>
                                    </a>
                                    <div class="home-experience-body">
                                        <p class="home-experience-location"><span class="material-symbols-outlined" aria-hidden="true">location_on</span>{{ $programacion['destino'] }}</p>
                                        <h3><a href="{{ route('programaciones.show', ['slug' => str($programacion['nombre'])->slug()]) }}" wire:navigate>{{ $programacion['nombre'] }}</a></h3>
                                        <p class="home-experience-date"><span class="material-symbols-outlined" aria-hidden="true">calendar_month</span>{{ $programacion['fecha'] }}</p>
                                        <p class="home-experience-agency">Con {{ $programacion['agencia'] }}</p>
                                        <div class="home-experience-price">
                                            <p><span>Desde</span> <strong>USD {{ number_format($programacion['precio'], 2) }}</strong><small>por paquete · {{ $programacion['personas'] }} {{ $programacion['personas'] === 1 ? 'persona' : 'personas' }}</small></p>
                                            <a href="{{ route('programaciones.show', ['slug' => str($programacion['nombre'])->slug()]) }}" wire:navigate aria-label="Ver {{ $programacion['nombre'] }}">↗</a>
                                        </div>
                                    </div>
                                </article>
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

                    @if ($totalPaginas > 1)
                        <nav class="home-results-pagination" aria-label="Paginación de resultados">
                            @if ($paginaActual > 1)
                                <a class="home-results-page-arrow" href="{{ route('resultados', array_merge($filtros, ['pagina' => $paginaActual - 1])) }}" wire:navigate rel="prev" aria-label="Página anterior">
                                    <span class="material-symbols-outlined" aria-hidden="true">chevron_left</span>
                                    <span>Anterior</span>
                                </a>
                            @else
                                <span class="home-results-page-arrow is-disabled" aria-disabled="true">
                                    <span class="material-symbols-outlined" aria-hidden="true">chevron_left</span>
                                    <span>Anterior</span>
                                </span>
                            @endif

                            <div class="home-results-page-numbers">
                                @if ($paginasVisibles[0] > 1)
                                    <a href="{{ route('resultados', array_merge($filtros, ['pagina' => 1])) }}" wire:navigate>1</a>
                                    @if ($paginasVisibles[0] > 2)
                                        <span class="home-results-page-ellipsis" aria-hidden="true">…</span>
                                    @endif
                                @endif

                                @foreach ($paginasVisibles as $numeroPagina)
                                    <a href="{{ route('resultados', array_merge($filtros, ['pagina' => $numeroPagina])) }}" wire:navigate @class(['is-active' => $numeroPagina === $paginaActual]) @if ($numeroPagina === $paginaActual) aria-current="page" @endif>
                                        {{ $numeroPagina }}
                                    </a>
                                @endforeach

                                @if ($paginasVisibles[count($paginasVisibles) - 1] < $totalPaginas)
                                    @if ($paginasVisibles[count($paginasVisibles) - 1] < $totalPaginas - 1)
                                        <span class="home-results-page-ellipsis" aria-hidden="true">…</span>
                                    @endif
                                    <a href="{{ route('resultados', array_merge($filtros, ['pagina' => $totalPaginas])) }}" wire:navigate>{{ $totalPaginas }}</a>
                                @endif
                            </div>

                            @if ($paginaActual < $totalPaginas)
                                <a class="home-results-page-arrow" href="{{ route('resultados', array_merge($filtros, ['pagina' => $paginaActual + 1])) }}" wire:navigate rel="next" aria-label="Página siguiente">
                                    <span>Siguiente</span>
                                    <span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>
                                </a>
                            @else
                                <span class="home-results-page-arrow is-disabled" aria-disabled="true">
                                    <span>Siguiente</span>
                                    <span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>
                                </span>
                            @endif
                        </nav>
                    @endif
                </section>
            </div>
        </div>
    </main>
    <x-home.footer />
</div>
