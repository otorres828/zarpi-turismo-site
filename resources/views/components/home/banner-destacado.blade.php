{{-- BANNER DESTACADO — Promoción activa de la agencia, sin inventar rutas de compra. --}}
@props(['destacado' => []])

@if ($destacado['titulo'] ?? null)
    <section class="home-featured">

        <div class="home-container home-featured-content">

            @if ($destacado['imagen_url'] ?? null)
                <img src="{{ $destacado['imagen_url'] }}" alt="" width="800" height="450" loading="lazy">
            @endif

            <div>

                <p class="home-eyebrow">{{ $destacado['titulo_resaltado'] ?? 'UNA EXPERIENCIA ESPECIAL' }}</p>
                <h2>{{ $destacado['titulo'] }}</h2>
                <p>{{ $destacado['subtitulo'] ?? '' }}</p>
                @if (isset($destacado['precio']))
                    <p class="home-trip-price">USD {{ number_format((float) $destacado['precio'], 2) }}</p>
                @endif
                @if ($destacado['link'] ?? null)
                    <a class="home-button" href="{{ $destacado['link'] }}" target="_blank" rel="noopener noreferrer">{{ $destacado['titulo_boton'] ?? 'Conocer más' }} ↗</a>
                @endif

            </div>

        </div>

    </section>
@endif
