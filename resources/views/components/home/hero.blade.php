{{-- HERO TURÍSTICO — Banner de presentación y búsqueda local por nombre. --}}
@props(['agencia' => [], 'banner' => []])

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
