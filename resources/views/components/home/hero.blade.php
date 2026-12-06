{{-- HERO TURÍSTICO — Presentación y autocompletado de destinos y experiencias. --}}
@props(['agencia' => [], 'banner' => []])

@if (!$agencia)
<section class="home-discover" aria-labelledby="hero-title">

    <div class="home-container">

        <div class="home-discover-grid">

            <div class="home-discover-copy">

                <p class="home-eyebrow">VENEZUELA TIENE UN PLAN PARA TI</p>
                <h1 id="hero-title">Sal de la rutina.<br>Entra en tu próxima <em>aventura.</em></h1>
                <p>Un fin de semana junto al mar. Una ruta entre montañas. Ese lugar que llevas tiempo imaginando.</p>

                <form id="buscar-viaje" class="home-discover-search" @submit.prevent="mostrarSugerencias = true; $refs.busquedaHome.focus()" role="search" @click.outside="cerrarSugerencias()">

                    <div class="home-autocomplete">

                        <label for="home-busqueda">¿Qué tienes en mente?</label>
                        <input id="home-busqueda" x-ref="busquedaHome" type="search" x-model="busqueda" @focus="mostrarSugerencias = true" @input="mostrarSugerencias = true" @keydown.escape="cerrarSugerencias()" placeholder="Un destino, una experiencia o una agencia…" maxlength="100" autocomplete="off" aria-autocomplete="list" aria-controls="home-sugerencias" :aria-expanded="mostrarSugerencias && busqueda.trim().length > 0">

                        <div id="home-sugerencias" class="home-autocomplete-results" x-show="mostrarSugerencias && busqueda.trim().length > 0" x-cloak role="listbox" aria-label="Sugerencias">
                            <template x-for="sugerencia in sugerenciasDisponibles()" :key="sugerencia.tipo + sugerencia.nombre">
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

                <span class="home-discover-stamp">HECHO PARA<br><strong>explorar</strong> ✦</span>

            </div>

        </div>

    </div>

</section>
@else
<section class="home-hero" aria-labelledby="hero-title">

    <img class="home-hero-image" src="{{ $banner['imagen_url'] ?? asset('assets/img/home/hero-turismo.png') }}" alt="" width="1376" height="768" fetchpriority="high">

    <div class="home-container home-hero-content">

        <p class="home-eyebrow">{{ $agencia['nombre'] ?? 'EXPERIENCIAS PARA RECORDAR' }}</p>
        @if ($agencia)
            <h1 id="hero-title" class="home-agency-title">{{ $banner['titulo'] ?? 'Tu próxima aventura empieza aquí.' }}</h1>
            <p class="home-hero-description">{{ $banner['subtitulo'] ?? 'Descubre nuestras próximas salidas y elige tu experiencia.' }}</p>
        @else
            <h1 id="hero-title">Explora.<br>Descubre.<br><span>Vive Venezuela.</span></h1>
            <p class="home-hero-description">Destinos increíbles y agencias que te acompañan en cada aventura.</p>
        @endif

        <div id="buscar-viaje" class="home-search">

            <p class="home-search-title">{{ $agencia ? 'Encuentra tu próxima experiencia' : '¿Qué destino quieres descubrir?' }}</p>

            <form class="home-tour-search" @submit.prevent="document.getElementById(@js($agencia ? 'proximos-viajes' : 'destinos'))?.scrollIntoView({ behavior: 'smooth' })" role="search">

                <div class="home-tour-search-field">

                    <label for="home-busqueda">{{ $agencia ? 'Paquete o programación' : 'Destino o agencia' }}</label>
                    <input id="home-busqueda" type="search" x-model.debounce.200ms="busqueda" maxlength="100" placeholder="{{ $agencia ? 'Busca por nombre de paquete o salida' : 'Escribe un destino o el nombre de una agencia' }}" autocomplete="off" aria-controls="{{ $agencia ? 'proximos-viajes' : 'destinos' }}">

                </div>

                <button class="home-button" type="submit">Explorar <span class="material-symbols-outlined" aria-hidden="true">search</span></button>

            </form>

            <ul class="home-search-benefits" aria-label="Descubre con Zarpi Travel">
                <li><span class="material-symbols-outlined" aria-hidden="true">landscape</span>Paquetes turísticos</li>
                <li><span class="material-symbols-outlined" aria-hidden="true">storefront</span>Agencias locales</li>
                <li><span class="material-symbols-outlined" aria-hidden="true">travel_explore</span>Experiencias únicas</li>
            </ul>

        </div>

    </div>

</section>

@endif

