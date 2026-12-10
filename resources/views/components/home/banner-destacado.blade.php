{{-- BANNER DESTACADO — Imagen de fondo y atributos de la promoción superpuestos. --}}
@props(['destacado' => []])

@if ($destacado)
    <section class="home-featured" aria-label="Destino destacado">
        <div class="home-container">
            <div class="home-featured-banner">
                @if ($destacado['imagen_url'] ?? null)
                    <img class="home-featured-image" src="{{ $destacado['imagen_url'] }}" alt="" width="1440" height="600" loading="lazy">
                @endif
                <div class="home-featured-shade" aria-hidden="true"></div>

                <div class="home-featured-copy">
                    @if ($destacado['titulo_resaltado'] ?? null)
                        <p class="home-featured-eyebrow" @if ($destacado['color_titulo_resaltado'] ?? null) style="color: {{ $destacado['color_titulo_resaltado'] }};" @endif>{{ $destacado['titulo_resaltado'] }}</p>
                    @endif
                    @if ($destacado['titulo'] ?? null)
                        <h2>{{ $destacado['titulo'] }}</h2>
                    @endif
                    @if ($destacado['subtitulo'] ?? null)
                        <p class="home-featured-description">{{ $destacado['subtitulo'] }}</p>
                    @endif
                    @if (isset($destacado['precio']))
                        <p class="home-featured-price">USD {{ number_format((float) $destacado['precio'], 2) }}</p>
                    @endif
                    @if ($destacado['link'] ?? null)
                        <a class="home-button" href="{{ $destacado['link'] }}"
                            @if ($destacado['enlace_interno'] ?? false) wire:navigate @else target="_blank" rel="noopener noreferrer" @endif>
                            {{ $destacado['titulo_boton'] ?: (($destacado['enlace_interno'] ?? false) ? 'Ver salida' : 'Conocer más') }} <span aria-hidden="true">→</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endif
