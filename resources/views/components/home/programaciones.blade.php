{{-- PRÓXIMAS PROGRAMACIONES — Carrusel de próximas experiencias turísticas. --}}
@props(['programaciones' => []])

<section id="proximas-programaciones" class="home-programaciones" aria-labelledby="programaciones-title">

    <div class="home-container">

        <div class="home-section-heading">

            <div>

                <p class="home-eyebrow">MENOS «ALGÚN DÍA». MÁS «VÁMONOS».</p>
                <h2 id="programaciones-title">Tu próxima escapada está aquí.</h2>

            </div>


            <a class="home-text-link" href="{{ route('resultados') }}" wire:navigate>
                Ver más <span aria-hidden="true">→</span>
            </a>

                </div>

        <div class="home-carousel-stage" role="region" aria-roledescription="carrusel" aria-label="Próximas programaciones">

            @if ($programaciones)
                <button type="button" class="home-carousel-arrow" @click="desplazarCarrusel('carouselProgramaciones', -1)" aria-label="Ver programaciones anteriores" aria-controls="programaciones-carrusel"><span class="material-symbols-outlined" aria-hidden="true">chevron_left</span></button>
            @else
                <span aria-hidden="true"></span>
            @endif

            <ul class="home-programacion-carousel" id="programaciones-carrusel" x-ref="carouselProgramaciones" tabindex="0">

                @forelse ($programaciones as $programacion)
                    <li class="home-programacion-slide" id="programacion-{{ $programacion['slug'] }}-{{ $programacion['paquete_id'] }}">
                        <x-programaciones.tarjeta :programacion="$programacion" />
                    </li>
                @empty
                    <li class="home-empty">Pronto publicaremos nuevas salidas para descubrir.</li>
                @endforelse

            </ul>

            @if ($programaciones)
                <button type="button" class="home-carousel-arrow" @click="desplazarCarrusel('carouselProgramaciones', 1)" aria-label="Ver programaciones siguientes" aria-controls="programaciones-carrusel"><span class="material-symbols-outlined" aria-hidden="true">chevron_right</span></button>
            @else
                <span aria-hidden="true"></span>
            @endif

        </div>
    </div>

</section>
