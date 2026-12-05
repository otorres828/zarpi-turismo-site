@props(['agencies' => []])

<section class="home-agencies" aria-labelledby="agencies-title">

    <div class="home-container home-agencies-row">

        <h2 id="agencies-title">Un camino.<br><strong>Más conexiones.</strong></h2>

        @forelse ($agencies as $agency)
            <img src="{{ $agency['logo'] }}" alt="{{ $agency['nombre'] }}" class="home-agency-logo" loading="lazy">
        @empty
            <p>Estamos preparando nuestra red de agencias aliadas.<br><span>Pronto encontrarás aquí las empresas con las que podrás viajar.</span></p>
        @endforelse

        <span class="material-symbols-outlined home-agencies-icon" aria-hidden="true">route</span>

    </div>

</section>
