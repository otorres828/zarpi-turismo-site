{{-- DESTINOS — Carrusel compartido por Zarpi y los homes de agencias. --}}
@props(['destinos' => [], 'filtros' => []])

@use('App\Support\TiendaAgencia')

<section id="destinos" class="home-destinations" aria-labelledby="destinos-title">

    <div class="home-container">

        <div class="home-section-heading">

            <div>

                <h2 id="destinos-title">Lugares que se quedan contigo.</h2>

            </div>

            <a class="home-text-link" href="{{ $filtros || TiendaAgencia::id() !== null ? route('resultados', $filtros) : route('destinos.index').'#explorar-por-estado' }}" wire:navigate>
                Ver más <span aria-hidden="true">→</span>
            </a>

                </div>

        <div class="home-carousel-stage" role="region" aria-roledescription="carrusel" aria-label="Destinos para descubrir">

            @if ($destinos)

                <button type="button" class="home-carousel-arrow" @click="desplazarCarrusel('carouselDestinos', -1)" aria-label="Ver destinos anteriores" aria-controls="destinos-carrusel"><span class="material-symbols-outlined" aria-hidden="true">chevron_left</span></button>

            @else

                <span aria-hidden="true"></span>

            @endif

            <ul id="destinos-carrusel" class="home-destinos-carrusel" x-ref="carouselDestinos" tabindex="0">

                @forelse ($destinos as $destino)

                    <li class="home-destino-slide">
                        <a class="home-destination" id="destino-{{ $destino['id'] }}" href="{{ route('resultados', array_merge($filtros, ['destino' => [$destino['id']]])) }}" wire:navigate aria-label="Descubrir {{ $destino['nombre'] }} con {{ $destino['agencia'] }}">
                            <img src="{{ $destino['imagen_url'] }}" alt="Paisaje de {{ $destino['nombre'] }}" width="800" height="800" loading="lazy">
                            <span class="home-region">{{ $destino['estado'] }}</span>

                            <div class="home-destination-caption">

                                <p>{{ $destino['agencia'] }}</p>
                                <h3>{{ $destino['nombre'] }}</h3>

                            </div>

                        </a>
                    </li>

                @empty

                    <li class="home-empty">Pronto encontrarás nuevos destinos para descubrir.</li>

                @endforelse

            </ul>

            @if ($destinos)

                <button type="button" class="home-carousel-arrow" @click="desplazarCarrusel('carouselDestinos', 1)" aria-label="Ver destinos siguientes" aria-controls="destinos-carrusel"><span class="material-symbols-outlined" aria-hidden="true">chevron_right</span></button>

            @else

                <span aria-hidden="true"></span>

            @endif

        </div>

    </div>

</section>

