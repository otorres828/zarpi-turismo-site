{{-- AGENCIAS ASOCIADAS — Carrusel de logos con navegación local y táctil. --}}
@props(['agencies' => []])

<section id="agencias" class="home-agencies" aria-labelledby="agencies-title">

    <div class="home-container">

        <div class="home-section-heading">

            <div>

                <p class="home-eyebrow">VIAJA CON QUIEN CONOCE EL DESTINO</p>
                <h2 id="agencies-title">Agencias que crean grandes experiencias.</h2>

            </div>

            <a class="home-text-link" href="{{ route('agencias.index') }}" wire:navigate>Ver más <span aria-hidden="true">→</span></a>



        </div>

        <div class="home-carousel-stage" role="region" aria-roledescription="carrusel" aria-label="Logos de agencias asociadas">

            @if ($agencies)

                <button type="button" class="home-carousel-arrow" @click="desplazarAgencias(-1)" aria-label="Ver agencias anteriores" aria-controls="agencias-carrusel"><span class="material-symbols-outlined" aria-hidden="true">chevron_left</span></button>

            @else

                <span aria-hidden="true"></span>

            @endif

            <ul id="agencias-carrusel" class="home-agency-carousel" x-ref="carouselAgencias" tabindex="0" aria-label="Agencias; desliza para ver más">

                @forelse ($agencies as $agency)

                    <li class="home-agency-slide" id="agencia-{{ $agency['id'] }}">
                        <a class="home-agency-logo-link" href="{{ route('agencias.show', ['agencia_slug' => $agency['slug']]) }}" wire:navigate aria-label="Conocer {{ $agency['nombre'] }}">

                            @if ($agency['logo_url'] ?? null)

                                <img src="{{ $agency['logo_url'] }}" alt="{{ $agency['nombre'] }}" width="310" height="100" draggable="false">

                            @else

                                <span class="home-agency-wordmark">{{ $agency['nombre'] }}</span>

                            @endif

                        </a>
                    </li>

                @empty

                    <li class="home-empty">Pronto encontrarás aquí nuestras agencias asociadas.</li>

                @endforelse

            </ul>

            @if ($agencies)

                <button type="button" class="home-carousel-arrow" @click="desplazarAgencias(1)" aria-label="Ver agencias siguientes" aria-controls="agencias-carrusel"><span class="material-symbols-outlined" aria-hidden="true">chevron_right</span></button>

            @else

                <span aria-hidden="true"></span>

            @endif

        </div>

        @if ($agencies)

            <p class="home-empty" x-show="!hayCoincidencias(@js(array_column($agencies, 'nombre')))" x-cloak>No encontramos agencias con ese nombre.</p>

        @endif

    </div>

</section>

