{{--
    HERO — Rodando
    Componentes utilizados:
    - <livewire:components.search-form />: Autocompletado de origen y destino desde Terminal.
--}}

<section class="home-hero" aria-labelledby="hero-title">

    <img class="home-hero-image" src="{{ asset('assets/img/home/hero-coast-bus.png') }}" alt="Autobús junto a una costa caribeña, imagen ilustrativa" width="2172" height="724" fetchpriority="high">

    <div class="home-container home-hero-content">

        <h1 id="hero-title">Explora.<br>Descubre.<br><span>Vive Venezuela.</span></h1>
        <p class="home-hero-description">Tu destino, tu viaje, tu próxima historia.</p>

        <div id="buscar-viaje" class="home-search">

            <p class="home-search-title">¿A dónde vamos?</p>

            <livewire:components.search-form />

            <ul class="home-search-benefits" aria-label="Ventajas de viajar con Rodando">
                <li><span class="material-symbols-outlined" aria-hidden="true">confirmation_number</span>Reserva fácil</li>
                <li><span class="material-symbols-outlined" aria-hidden="true">smartphone</span>Pasaje digital</li>
                <li><span class="material-symbols-outlined" aria-hidden="true">landscape</span>Viaja por Venezuela</li>
            </ul>
            
        </div>

    </div>

</section>
