{{-- PRÓXIMAS PROGRAMACIONES — Carrusel de cuatro experiencias y filtros locales. --}}
@props(['programaciones' => []])

<section id="proximas-programaciones" class="home-programaciones" aria-labelledby="programaciones-title">

    <div class="home-container">

        <div class="home-section-heading">

            <div>

                <p class="home-eyebrow">MENOS «ALGÚN DÍA». MÁS «VÁMONOS».</p>
                <h2 id="programaciones-title">Tu próxima escapada está aquí.</h2>
                <p class="home-programaciones-intro">Salidas con fecha, planes con encanto y agencias que conocen el camino.</p>

            </div>


        </div>

        <div class="home-carousel-stage" role="region" aria-roledescription="carrusel" aria-label="Próximas programaciones">

            <button type="button" class="home-carousel-arrow" @click="desplazarCarrusel('carouselProgramaciones', -1)" aria-label="Ver programaciones anteriores" aria-controls="programaciones-carrusel">←</button>

            <ul class="home-programacion-carousel" id="programaciones-carrusel" x-ref="carouselProgramaciones" tabindex="0">

                @foreach ($programaciones as $programacion)
                    <li class="home-programacion-slide" x-show="coincideProgramacion(@js($programacion))">
                        <article class="home-experience">

                            <a class="home-experience-cover" href="{{ route('agencias.home', ['agencia_id' => $programacion['agencia_id']]) }}#proximos-viajes" wire:navigate aria-label="Explorar {{ $programacion['nombre'] }}">
                                <img src="{{ $programacion['imagen_url'] }}" alt="{{ $programacion['destino'] }}" width="800" height="600">
                                <span class="home-experience-category">{{ $programacion['categoria_nombre'] }}</span>
                                <span class="home-experience-duration">{{ $programacion['duracion'] }}</span>
                            </a>

                            <div class="home-experience-body">

                                <p class="home-experience-location"><span class="material-symbols-outlined" aria-hidden="true">location_on</span>{{ $programacion['destino'] }}</p>
                                <h3><a href="{{ route('agencias.home', ['agencia_id' => $programacion['agencia_id']]) }}#proximos-viajes" wire:navigate>{{ $programacion['nombre'] }}</a></h3>
                                <p class="home-experience-date"><span class="material-symbols-outlined" aria-hidden="true">calendar_month</span>{{ $programacion['fecha'] }}</p>
                                <p class="home-experience-agency">Con {{ $programacion['agencia'] }}</p>

                                <div class="home-experience-price">

                                    <p><span>Desde</span> <strong>USD {{ number_format($programacion['precio'], 2) }}</strong><small>por paquete · {{ $programacion['personas'] }} {{ $programacion['personas'] === 1 ? 'persona' : 'personas' }}</small></p>
                                    <a href="{{ route('agencias.home', ['agencia_id' => $programacion['agencia_id']]) }}#proximos-viajes" wire:navigate aria-label="Ver {{ $programacion['nombre'] }}">↗</a>

                                </div>

                            </div>

                        </article>
                    </li>
                @endforeach

            </ul>

            <button type="button" class="home-carousel-arrow" @click="desplazarCarrusel('carouselProgramaciones', 1)" aria-label="Ver programaciones siguientes" aria-controls="programaciones-carrusel">→</button>

        </div>

        <p class="home-empty" x-show="!programaciones.some(item => coincideProgramacion(item))" x-cloak role="status">
            No encontramos salidas para esta búsqueda. Prueba otra categoría o destino.
            <button type="button" class="home-text-link" @click="busqueda = ''; seleccionarCategoria('')">Ver todas las experiencias</button>
        </p>

        <p class="home-photo-credits">Fotos: <a href="https://turismosucre.com.ve/mochima/" target="_blank" rel="noopener noreferrer">TurismoSucre</a> · <a href="https://commons.wikimedia.org/wiki/File:El_Pico_Bol%C3%ADvar.jpg" target="_blank" rel="noopener noreferrer">Nancy Pestana González</a> (<a href="https://creativecommons.org/licenses/by-sa/3.0/" target="_blank" rel="noopener noreferrer">CC BY-SA 3.0</a>).</p>

    </div>

</section>
