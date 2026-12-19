{{-- PRÓXIMAS PROGRAMACIONES — Carrusel y tarjetas compartidos por Zarpi y las agencias. --}}
@props([
    'programaciones' => [],
    'id' => 'proximas-programaciones',
    'titulo' => 'Tu próxima escapada está aquí.',
    'filtrar' => false,
    'filtros' => [],
])

<section id="{{ $id }}" class="home-programaciones" aria-labelledby="{{ $id }}-title">

    <div class="home-container">

        <div class="home-section-heading">

            <div>

                <p class="home-eyebrow">MENOS «ALGÚN DÍA». MÁS «VÁMONOS».</p>
                <h2 id="{{ $id }}-title">{{ $titulo }}</h2>

            </div>

            <a class="home-text-link" href="{{ route('resultados', $filtros) }}" wire:navigate>
                Ver más <span aria-hidden="true">→</span>
            </a>

        </div>

        <div class="home-carousel-stage" role="region" aria-roledescription="carrusel" aria-label="Próximas programaciones">

            @if ($programaciones)

                <button type="button" class="home-carousel-arrow" @click="desplazarCarrusel('carouselProgramaciones', -1)" aria-label="Ver programaciones anteriores" aria-controls="{{ $id }}-carrusel"><span class="material-symbols-outlined" aria-hidden="true">chevron_left</span></button>

            @else

                <span aria-hidden="true"></span>

            @endif

            <ul class="home-programacion-carousel" id="{{ $id }}-carrusel" x-ref="carouselProgramaciones" tabindex="0">

                @forelse ($programaciones as $programacion)

                    <li class="home-programacion-slide" id="programacion-{{ $programacion['id'] }}-{{ $programacion['oferta_id'] }}"
                        @if ($filtrar) x-show="coincide(@js($programacion['nombre_paquete'].' '.$programacion['nombre']))" @endif>

                        <x-programaciones.tarjeta :programacion="$programacion" />

                    </li>

                @empty

                    <li class="home-empty">Pronto publicaremos nuevas salidas para descubrir.</li>

                @endforelse

            </ul>

            @if ($programaciones)

                <button type="button" class="home-carousel-arrow" @click="desplazarCarrusel('carouselProgramaciones', 1)" aria-label="Ver programaciones siguientes" aria-controls="{{ $id }}-carrusel"><span class="material-symbols-outlined" aria-hidden="true">chevron_right</span></button>

            @else

                <span aria-hidden="true"></span>

            @endif

        </div>

        @if ($filtrar && $programaciones)

            <p class="home-empty" x-show="!hayCoincidencias(@js(array_map(fn ($programacion) => $programacion['nombre_paquete'].' '.$programacion['nombre'], $programaciones)))" x-cloak>No encontramos paquetes o salidas con ese nombre.</p>

        @endif

    </div>

</section>
