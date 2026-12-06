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
                <p>Explora destinos, agencias y próximas salidas por Venezuela.</p>
            </header>

            <nav class="home-results-tabs" aria-label="Tipo de resultado">
                <a href="{{ route('experiencias.resultados', array_merge($filtros, ['tipo' => 'programaciones'])) }}" wire:navigate @class(['is-active' => $tipo === 'programaciones'])>Próximas salidas</a>
                <a href="{{ route('experiencias.resultados', array_merge($filtros, ['tipo' => 'destinos'])) }}" wire:navigate @class(['is-active' => $tipo === 'destinos'])>Destinos</a>
                <a href="{{ route('experiencias.resultados', array_merge($filtros, ['tipo' => 'agencias'])) }}" wire:navigate @class(['is-active' => $tipo === 'agencias'])>Agencias</a>
            </nav>

            <div class="home-results-layout">
                <aside class="home-results-filters" aria-label="Filtros de búsqueda">
                    <form wire:submit="aplicarFiltros">
                        <div class="home-results-filter-heading">
                            <h2>Filtros</h2>
                            <button type="button" wire:click="limpiarFiltros">Limpiar</button>
                        </div>

                        <label class="home-filter-label" for="filtro-destino">Destino</label>
                        <select id="filtro-destino" wire:model="destino">
                            <option value="">Todos los destinos</option>
                            @foreach ($destinos as $opcionDestino)
                                <option value="{{ $opcionDestino['id'] }}">{{ $opcionDestino['nombre'] }}</option>
                            @endforeach
                        </select>

                        <label class="home-filter-label" for="filtro-agencia">Agencia</label>
                        <select id="filtro-agencia" wire:model="agencia">
                            <option value="">Todas las agencias</option>
                            @foreach ($agencias as $opcionAgencia)
                                <option value="{{ $opcionAgencia['id'] }}">{{ $opcionAgencia['nombre'] }}</option>
                            @endforeach
                        </select>

                        <fieldset class="home-results-category-filter">
                            <legend>Categorías</legend>
                            @foreach ($categorias as $categoria)
                                <label>
                                    <input type="checkbox" value="{{ $categoria['id'] }}" wire:model="categoriasSeleccionadas">
                                    <span>{{ $categoria['nombre'] }}</span>
                                </label>
                            @endforeach
                        </fieldset>

                        <label class="home-filter-label" for="filtro-mes">Fecha (mes)</label>
                        <select id="filtro-mes" wire:model="mes">
                            <option value="">Cualquier fecha</option>
                            @foreach (['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'] as $indiceMes => $nombreMes)
                                <option value="{{ $indiceMes + 1 }}">{{ $nombreMes }}</option>
                            @endforeach
                        </select>

                        <label class="home-filter-label" for="filtro-precio">Precio hasta (USD)</label>
                        <div class="home-filter-price">
                            <span>$</span>
                            <input id="filtro-precio" type="number" min="0" step="1" placeholder="Sin máximo" wire:model="precioHasta">
                        </div>

                        <label class="home-filter-label" for="filtro-busqueda">Buscar</label>
                        <input class="home-filter-search" id="filtro-busqueda" type="search" placeholder="Destino, salida o agencia" wire:model="busqueda">

                        <button class="home-button home-results-apply" type="submit">Aplicar filtros <span class="material-symbols-outlined" aria-hidden="true">tune</span></button>
                    </form>
                </aside>

                <section class="home-results-content" aria-labelledby="home-results-title">
                    <div class="home-results-toolbar">
                        <p id="home-results-title">
                            @if ($totalResultados > 0)
                                Mostrando <strong>{{ $inicioResultado }}–{{ $finResultado }}</strong> de {{ $totalResultados }} resultados
                            @else
                                <strong>0</strong> resultados
                            @endif
                        </p>
                        <span>Venezuela <span class="material-symbols-outlined" aria-hidden="true">location_on</span></span>
                    </div>

                    @if ($tipo === 'programaciones')
                        <div class="home-results-grid home-results-grid-trips">
                            @forelse ($resultados as $programacion)
                                <article class="home-experience">
                                    <a class="home-experience-cover" href="{{ route('home') }}#programacion-{{ str($programacion['nombre'])->slug() }}" wire:navigate aria-label="Ver {{ $programacion['nombre'] }}">
                                        <img src="{{ asset($programacion['imagen']) }}" alt="{{ $programacion['destino'] }}" width="800" height="600" loading="lazy">
                                        <span class="home-experience-category">{{ $programacion['categoria_nombre'] }}</span>
                                        <span class="home-experience-duration">{{ $programacion['duracion'] }}</span>
                                    </a>
                                    <div class="home-experience-body">
                                        <p class="home-experience-location"><span class="material-symbols-outlined" aria-hidden="true">location_on</span>{{ $programacion['destino'] }}</p>
                                        <h3><a href="{{ route('home') }}#programacion-{{ str($programacion['nombre'])->slug() }}" wire:navigate>{{ $programacion['nombre'] }}</a></h3>
                                        <p class="home-experience-date"><span class="material-symbols-outlined" aria-hidden="true">calendar_month</span>{{ $programacion['fecha'] }}</p>
                                        <p class="home-experience-agency">Con {{ $programacion['agencia'] }}</p>
                                        <div class="home-experience-price">
                                            <p><span>Desde</span> <strong>USD {{ number_format($programacion['precio'], 2) }}</strong><small>por paquete · {{ $programacion['personas'] }} {{ $programacion['personas'] === 1 ? 'persona' : 'personas' }}</small></p>
                                            <a href="{{ route('home') }}#programacion-{{ str($programacion['nombre'])->slug() }}" wire:navigate aria-label="Ver {{ $programacion['nombre'] }}">↗</a>
                                        </div>
                                    </div>
                                </article>
                            @empty
                                <div class="home-results-empty">
                                    <span class="material-symbols-outlined" aria-hidden="true">travel_explore</span>
                                    <h2>No encontramos salidas con esos filtros</h2>
                                    <p>Prueba con otra categoría, agencia o rango de precio.</p>
                                    <button type="button" wire:click="limpiarFiltros">Quitar filtros</button>
                                </div>
                            @endforelse
                        </div>
                    @elseif ($tipo === 'destinos')
                        <div class="home-results-grid home-results-grid-destinations">
                            @forelse ($resultados as $destinoResultado)
                                <a class="home-destination home-results-destination" href="{{ route('home') }}#destino-{{ str($destinoResultado['nombre'])->slug() }}" wire:navigate>
                                    <img src="{{ $destinoResultado['imagen_url'] }}" alt="Paisaje de {{ $destinoResultado['nombre'] }}" width="800" height="800" loading="lazy">
                                    <span class="home-region">{{ $destinoResultado['estado'] }}</span>
                                    <div class="home-destination-caption"><p>{{ $destinoResultado['agencia'] }}</p><h3>{{ $destinoResultado['nombre'] }}</h3></div>
                                </a>
                            @empty
                                <div class="home-results-empty">
                                    <span class="material-symbols-outlined" aria-hidden="true">landscape</span>
                                    <h2>No encontramos destinos con esos filtros</h2>
                                    <p>Prueba con otra agencia o destino.</p>
                                    <button type="button" wire:click="limpiarFiltros">Quitar filtros</button>
                                </div>
                            @endforelse
                        </div>
                    @else
                        <div class="home-results-grid home-results-grid-agencies">
                            @forelse ($resultados as $agenciaResultado)
                                <article class="home-results-agency">
                                    <div class="home-results-agency-logo"><img src="{{ $agenciaResultado['logo_url'] }}" alt="{{ $agenciaResultado['nombre'] }}" loading="lazy"></div>
                                    <p class="home-eyebrow">AGENCIA DE TURISMO</p>
                                    <h2>{{ $agenciaResultado['nombre'] }}</h2>
                                    <p>Descubre próximas experiencias y salidas organizadas por esta agencia.</p>
                                    <a href="{{ route('experiencias.resultados', ['tipo' => 'programaciones', 'agencia' => $agenciaResultado['id']]) }}" wire:navigate>Ver sus salidas <span aria-hidden="true">→</span></a>
                                </article>
                            @empty
                                <div class="home-results-empty">
                                    <span class="material-symbols-outlined" aria-hidden="true">storefront</span>
                                    <h2>No encontramos agencias con esos filtros</h2>
                                    <p>Prueba con otra búsqueda.</p>
                                    <button type="button" wire:click="limpiarFiltros">Quitar filtros</button>
                                </div>
                            @endforelse
                        </div>
                    @endif

                    @if ($totalPaginas > 1)
                        <nav class="home-results-pagination" aria-label="Paginación de resultados">
                            @if ($paginaActual > 1)
                                <a class="home-results-page-arrow" href="{{ route('experiencias.resultados', array_merge($filtros, ['tipo' => $tipo, 'pagina' => $paginaActual - 1])) }}" wire:navigate rel="prev" aria-label="Página anterior">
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
                                    <a href="{{ route('experiencias.resultados', array_merge($filtros, ['tipo' => $tipo, 'pagina' => 1])) }}" wire:navigate>1</a>
                                    @if ($paginasVisibles[0] > 2)
                                        <span class="home-results-page-ellipsis" aria-hidden="true">…</span>
                                    @endif
                                @endif

                                @foreach ($paginasVisibles as $numeroPagina)
                                    <a href="{{ route('experiencias.resultados', array_merge($filtros, ['tipo' => $tipo, 'pagina' => $numeroPagina])) }}" wire:navigate @class(['is-active' => $numeroPagina === $paginaActual]) @if ($numeroPagina === $paginaActual) aria-current="page" @endif>
                                        {{ $numeroPagina }}
                                    </a>
                                @endforeach

                                @if ($paginasVisibles[count($paginasVisibles) - 1] < $totalPaginas)
                                    @if ($paginasVisibles[count($paginasVisibles) - 1] < $totalPaginas - 1)
                                        <span class="home-results-page-ellipsis" aria-hidden="true">…</span>
                                    @endif
                                    <a href="{{ route('experiencias.resultados', array_merge($filtros, ['tipo' => $tipo, 'pagina' => $totalPaginas])) }}" wire:navigate>{{ $totalPaginas }}</a>
                                @endif
                            </div>

                            @if ($paginaActual < $totalPaginas)
                                <a class="home-results-page-arrow" href="{{ route('experiencias.resultados', array_merge($filtros, ['tipo' => $tipo, 'pagina' => $paginaActual + 1])) }}" wire:navigate rel="next" aria-label="Página siguiente">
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