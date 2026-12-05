{{-- HERO TURÍSTICO — Banner de presentación y búsqueda local por nombre. --}}
@props(['agencia' => [], 'banner' => []])

@if (!$agencia)
<section class="home-discover" aria-labelledby="hero-title">

    <div class="home-container">

        <div class="home-discover-grid">

            <div class="home-discover-copy">

                <p class="home-eyebrow">VENEZUELA TIENE UN PLAN PARA TI</p>
                <h1 id="hero-title">Sal de la rutina.<br>Entra en tu próxima <em>aventura.</em></h1>
                <p>Un fin de semana junto al mar. Una ruta entre montañas. Ese lugar que llevas tiempo imaginando.</p>
                <a class="home-button" href="#proximas-programaciones">Encuentra tu próximo viaje ↗</a>
                <p class="home-discover-note">Experiencias distintas.<br><strong>Una misma manera de sentirte libre.</strong></p>

            </div>

            <div class="home-discover-art">

                <img class="home-discover-main" src="{{ asset('assets/img/home/hero-turismo.png') }}" alt="Tepuyes y cascadas de Canaima" width="1376" height="768" fetchpriority="high">
                <div class="home-discover-place">

                    <span class="material-symbols-outlined" aria-hidden="true">location_on</span>
                    <p>Hay lugares que lo cambian todo.<strong>Canaima, Venezuela</strong></p>

                </div>

                <div class="home-discover-inset">

                    <img src="{{ asset('assets/img/home/mochima.jpg') }}" alt="Aguas turquesas en Mochima" width="800" height="600">
                    <span>Un poco más de mar. ↗</span>

                </div>

                <span class="home-discover-stamp">HECHO PARA<br><strong>explorar</strong> ✦</span>

            </div>

        </div>

        <form id="buscar-viaje" class="home-discover-search" @submit.prevent="document.getElementById('proximas-programaciones').scrollIntoView({ behavior: 'smooth' })" role="search">

            <div>

                <label for="home-busqueda">¿Qué tienes en mente?</label>
                <input id="home-busqueda" type="search" x-model.debounce.200ms="busqueda" placeholder="Un destino, una experiencia, una agencia…" maxlength="100" aria-controls="proximas-programaciones">

            </div>

            <div>

                <label for="home-categoria">Tu forma de viajar</label>
                <select id="home-categoria" x-model="categoria" @change="seleccionarCategoria(categoria)" aria-controls="proximas-programaciones">
                    <option value="">Todas las experiencias</option>
                    <option value="playa">Playa</option>
                    <option value="montana">Montaña</option>
                    <option value="cultural">Cultural</option>
                    <option value="gastronomico">Gastronómico</option>
                    <option value="negocios">De negocios</option>
                    <option value="deportivo">Deportivo</option>
                    <option value="urbano">Urbano</option>
                </select>

            </div>

            <button class="home-button" type="submit">Vamos a explorar →</button>

        </form>

    </div>

</section>
@else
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

@endif
