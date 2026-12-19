{{-- VALORACIONES — Opiniones reales de la agencia, preparadas por HomeService. --}}
@props(['valoraciones' => []])

@if ($valoraciones)

    <section id="valoraciones" class="home-reviews" aria-labelledby="valoraciones-title">

        <div class="home-container">

            <div class="home-section-heading">

                <div>

                    <p class="home-eyebrow">HISTORIAS DE QUIENES YA VIAJARON</p>
                    <h2 id="valoraciones-title">Experiencias que hablan por sí solas.</h2>

                </div>

            </div>

            <div class="home-carousel-stage" role="region" aria-roledescription="carrusel" aria-label="Valoraciones de viajeros">

                <button type="button" class="home-carousel-arrow" @click="desplazarCarrusel('carouselValoraciones', -1)" aria-label="Ver valoraciones anteriores" aria-controls="valoraciones-carrusel"><span class="material-symbols-outlined" aria-hidden="true">chevron_left</span></button>

                <ul id="valoraciones-carrusel" class="home-reviews-carousel" x-ref="carouselValoraciones" tabindex="0">

                    @foreach ($valoraciones as $valoracion)

                        <li class="home-review" wire:key="valoracion-{{ $valoracion['id'] }}">

                            <div class="home-review-top">

                                <span class="home-review-stars" aria-hidden="true" style="--rating: {{ $valoracion['puntuacion'] * 20 }}%;">★★★★★</span>
                                <span class="home-review-score" aria-label="{{ $valoracion['puntuacion'] }} de 5 estrellas">{{ number_format($valoracion['puntuacion'], 1) }} <small>/ 5</small></span>

                            </div>

                            @if (filled($valoracion['comentario']))

                                <blockquote>{{ $valoracion['comentario'] }}</blockquote>

                            @else

                                <p class="home-review-no-comment">Este viajero dejó una puntuación sin comentario.</p>

                            @endif

                            <div class="home-review-author">

                                <span class="home-review-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($valoracion['autor'], 0, 1)) }}</span>

                                <div>

                                    <strong>{{ $valoracion['autor'] }}</strong>
                                    <p>{{ $valoracion['programacion'] }}</p>

                                </div>

                            </div>

                        </li>

                    @endforeach

                </ul>

                <button type="button" class="home-carousel-arrow" @click="desplazarCarrusel('carouselValoraciones', 1)" aria-label="Ver valoraciones siguientes" aria-controls="valoraciones-carrusel"><span class="material-symbols-outlined" aria-hidden="true">chevron_right</span></button>

            </div>

        </div>

    </section>

@endif
