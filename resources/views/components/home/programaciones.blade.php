{{-- PRÓXIMAS PROGRAMACIONES — Carrusel de próximas experiencias turísticas. --}}
@props(['programaciones' => []])

<section id="proximas-programaciones" class="home-programaciones" aria-labelledby="programaciones-title">

    <div class="home-container">

        <div class="home-section-heading">

            <div>

                <p class="home-eyebrow">MENOS «ALGÚN DÍA». MÁS «VÁMONOS».</p>
                <h2 id="programaciones-title">Tu próxima escapada está aquí.</h2>

            </div>


            <button type="button" class="home-text-link" @click="desplazarCarrusel('carouselProgramaciones', 1)" aria-controls="programaciones-carrusel">
                Ver más <span aria-hidden="true">→</span>
            </button>

                </div>

        <div class="home-carousel-stage" role="region" aria-roledescription="carrusel" aria-label="Próximas programaciones">

            @if ($programaciones)
                <button type="button" class="home-carousel-arrow" @click="desplazarCarrusel('carouselProgramaciones', -1)" aria-label="Ver programaciones anteriores" aria-controls="programaciones-carrusel">←</button>
            @else
                <span aria-hidden="true"></span>
            @endif

            <ul class="home-programacion-carousel" id="programaciones-carrusel" x-ref="carouselProgramaciones" tabindex="0">

                @forelse ($programaciones as $programacion)
                    <li class="home-programacion-slide" id="programacion-{{ str($programacion['nombre'])->slug() }}">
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
                @empty
                    <li class="home-empty">Pronto publicaremos nuevas salidas para descubrir.</li>
                @endforelse

            </ul>

            @if ($programaciones)
                <button type="button" class="home-carousel-arrow" @click="desplazarCarrusel('carouselProgramaciones', 1)" aria-label="Ver programaciones siguientes" aria-controls="programaciones-carrusel">→</button>
            @else
                <span aria-hidden="true"></span>
            @endif

        </div>
    </div>

</section>
