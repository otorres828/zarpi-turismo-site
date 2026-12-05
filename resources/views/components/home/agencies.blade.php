{{-- AGENCIAS ASOCIADAS — Acceso al home de cada agencia del catálogo. --}}
@props(['agencies' => []])

<section id="agencias" class="home-agencies" aria-labelledby="agencies-title">

    <div class="home-container">

        <div class="home-section-heading">

            <div>

                <p class="home-eyebrow">VIAJA CON QUIEN CONOCE EL DESTINO</p>
                <h2 id="agencies-title">Agencias que crean grandes experiencias.</h2>

            </div>

            <p>Conoce a nuestros aliados<br>y descubre sus próximas aventuras.</p>

        </div>

        <div class="home-agency-grid">

            @forelse ($agencies as $agency)
                <a class="home-agency-card" href="{{ route('agencias.home', ['agencia_id' => $agency['id']]) }}" wire:navigate x-show="coincide(@js($agency['nombre']))">
                    @if ($agency['logo_url'] ?? null)
                        <img src="{{ $agency['logo_url'] }}" alt="" class="home-agency-logo" width="150" height="70" loading="lazy">
                    @else
                        <span class="material-symbols-outlined home-agency-placeholder" aria-hidden="true">storefront</span>
                    @endif

                    <div>

                        <h3>{{ $agency['nombre'] }}</h3>
                        <p>{{ Str::limit(strip_tags($agency['descripcion'] ?? ''), 120) ?: 'Descubre sus destinos y próximas salidas.' }}</p>
                        <span class="home-text-link">Conocer agencia <span aria-hidden="true">↗</span></span>

                    </div>

                </a>
            @empty
                <p class="home-empty">Pronto encontrarás aquí nuestras agencias asociadas.</p>
            @endforelse

        </div>

        @if ($agencies)
            <p class="home-empty" x-show="!hayCoincidencias(@js(array_column($agencies, 'nombre')))" x-cloak>No encontramos agencias con ese nombre.</p>
        @endif

    </div>

</section>
