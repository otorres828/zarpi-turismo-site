{{-- HERO TURÍSTICO — Presentación y autocompletado de destinos y experiencias. --}}
@props(['agencia' => [], 'banner' => [], 'origenes' => [], 'estadosDestino' => []])

@if (!$agencia)

    <section class="home-discover" aria-labelledby="hero-title">

        <div class="home-container">

            <div class="home-discover-grid">

                <div class="home-discover-copy">

                    <p class="home-eyebrow">VENEZUELA TIENE UN PLAN PARA TI</p>
                    <h1 id="hero-title">Sal de la rutina.<br>Entra en tu próxima <em>aventura.</em></h1>
                    <p>Un fin de semana junto al mar. Una ruta entre montañas. Ese lugar que llevas tiempo imaginando.</p>

                    <form id="buscar-viaje" class="home-discover-search" action="{{ route('resultados') }}" method="GET" role="search" @click.outside="cerrarSugerencias()">

                        <div class="home-autocomplete">

                            <label for="home-busqueda">¿Qué tienes en mente?</label>

                            <input id="home-busqueda" name="busqueda" x-ref="busquedaHome" type="search" x-model="busqueda" @focus="mostrarSugerencias = true" @input="mostrarSugerencias = true" @keydown.escape="cerrarSugerencias()" placeholder="Un destino, una experiencia o una agencia…" maxlength="100" autocomplete="off" aria-autocomplete="list" aria-controls="home-sugerencias" :aria-expanded="mostrarSugerencias && !origenHome && !estadoDestinoHome && busqueda.trim().length > 0">

                            <div id="home-sugerencias" class="home-autocomplete-results" x-show="mostrarSugerencias && !origenHome && !estadoDestinoHome && busqueda.trim().length > 0" x-cloak role="listbox" aria-label="Sugerencias">

                                <template x-for="sugerencia in sugerenciasDisponibles()" :key="sugerencia.url">
                                    <a class="home-autocomplete-option" role="option" :href="sugerencia.url" :aria-selected="false" wire:navigate @click="cerrarSugerencias()">
                                        <span class="material-symbols-outlined" aria-hidden="true" x-text="iconoSugerencia(sugerencia.tipo)"></span>
                                        <span><strong x-text="sugerencia.nombre"></strong><small x-text="sugerencia.detalle"></small></span>
                                        <span class="home-autocomplete-type" x-text="sugerencia.tipo"></span>
                                    </a>
                                </template>
                                <p class="home-autocomplete-empty" x-show="sugerenciasDisponibles().length === 0">No encontramos coincidencias. Prueba otro destino o experiencia.</p>

                            </div>

                        </div>

                        <button class="home-button" type="submit">Buscar <span class="material-symbols-outlined" aria-hidden="true">search</span></button>

                        <div class="home-discover-locations">

                            <label class="home-discover-location" for="home-origen">
                                <span class="material-symbols-outlined" aria-hidden="true">trip_origin</span>
                                <span>Salgo desde</span>

                                <select id="home-origen" name="origen" x-model="origenHome">
                                    <option value="">{{ $origenes ? 'Cualquier estado' : 'Sin orígenes disponibles' }}</option>

                                    @foreach ($origenes as $origen)

                                        <option value="{{ $origen['id'] }}">{{ $origen['nombre'] }}</option>

                                    @endforeach

                                </select>

                            </label>

                            <label class="home-discover-location" for="home-estado-destino">
                                <span class="material-symbols-outlined" aria-hidden="true">location_on</span>
                                <span>Quiero visitar</span>

                                <select id="home-estado-destino" name="estado_destino" x-model="estadoDestinoHome">
                                    <option value="">Cualquier estado</option>

                                    @foreach ($estadosDestino as $estado)

                                        <option value="{{ $estado }}">{{ $estado }}</option>

                                    @endforeach

                                </select>

                            </label>

                        </div>

                    </form>

                </div>

                <div class="home-discover-art">

                    <img class="home-discover-main" src="{{ asset('assets/img/home/hero-turismo.png') }}" alt="Tepuyes y cascadas de Canaima" width="1376" height="768" fetchpriority="high">

                    <div class="home-discover-place">

                        <span class="material-symbols-outlined" aria-hidden="true">location_on</span>
                        <p>Hay lugares que lo cambian todo.<strong>Canaima, Venezuela</strong></p>

                    </div>

                    <div class="home-discover-inset">

                        <img src="{{ asset('assets/img/home/mochima.jpg') }}" alt="Aguas turquesas en Mochima" width="800" height="600">
                        <span>Un poco más de mar. ↗</span>

                    </div>

                </div>

            </div>

        </div>

    </section>

@else

    <section class="home-hero" aria-labelledby="hero-title">

        <img class="home-hero-image" src="{{ $banner['imagen_url'] }}" alt="" width="1920" height="800" fetchpriority="high">

        <div class="home-container home-hero-content">

            <h1 id="hero-title" class="home-agency-title">{{ $banner['titulo'] ?? 'Tu próxima aventura empieza aquí.' }}</h1>

            @if (filled($banner['subtitulo'] ?? null))

                <p class="home-hero-description">{{ $banner['subtitulo'] }}</p>

            @endif

        </div>

    </section>

@endif
