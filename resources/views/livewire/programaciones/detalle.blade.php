@push('styles')
    @vite('resources/css/programacion-detalle.css')
@endpush
@section('title', $programacion['nombre'].' | Zarpi Travel')
<div class="zarpi-home">
    <x-home.header />

    <main class="home-program-detail">
        <div class="home-container">
            <nav class="home-program-breadcrumb" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}" wire:navigate>Inicio</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('resultados') }}" wire:navigate>Próximas salidas</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ $programacion['nombre'] }}</span>
            </nav>

            <section class="home-program-detail-hero">
                <div class="home-program-detail-image">
                    <img src="{{ $programacion['imagen_banner_url'] }}" alt="Paisaje de {{ $programacion['destino'] }}" width="1200" height="820">
                    <span class="home-program-detail-category">{{ $programacion['categoria_nombre'] }}</span>
                </div>

                <div class="home-program-detail-summary">
                    <p class="home-eyebrow">{{ $programacion['categoria_nombre'] }} · {{ $programacion['destino'] }}</p>
                    <h1>{{ $programacion['nombre'] }}</h1>
                    <p class="home-program-detail-intro">Una salida organizada por {{ $programacion['agencia'] }} para que descubras {{ $programacion['destino'] }} a tu manera.</p>

                    <div class="home-program-facts">
                        <div><span class="material-symbols-outlined" aria-hidden="true">calendar_month</span><span><small>Fecha de salida</small><strong>{{ $programacion['fecha'] }}</strong></span></div>
                        <div><span class="material-symbols-outlined" aria-hidden="true">schedule</span><span><small>Duración</small><strong>{{ $programacion['duracion'] }}</strong></span></div>
                        <div><span class="material-symbols-outlined" aria-hidden="true">location_on</span><span><small>Destino</small><strong>{{ $programacion['destino'] }}</strong></span></div>
                    </div>

                    <div class="home-program-price-card">
                        <div>
                            <span>Desde</span>
                            <strong>USD {{ number_format((float) $programacion['precio'], 2) }}</strong>
                            <small>por paquete · {{ $programacion['personas'] }} {{ $programacion['personas'] === 1 ? 'persona' : 'personas' }} incluida{{ $programacion['personas'] === 1 ? '' : 's' }}</small>
                        </div>
                        <a class="home-button" href="{{ route('resultados', ['agencia' => $programacion['agencia_id']]) }}" wire:navigate>Ver salidas de la agencia <span aria-hidden="true">→</span></a>
                    </div>
                </div>
            </section>

            <section class="home-program-detail-lower">
                <article class="home-program-detail-info">
                    <p class="home-eyebrow">DETALLES DE LA SALIDA</p>
                    <h2>Lo que necesitas saber</h2>
                    <p>La programación está publicada por {{ $programacion['agencia'] }}. Antes de reservar, confirma con la agencia los detalles del paquete, las condiciones y cualquier recomendación para el viaje.</p>
                    <div class="home-program-note"><span class="material-symbols-outlined" aria-hidden="true">info</span><span>El precio mostrado corresponde al paquete e incluye {{ $programacion['personas'] }} {{ $programacion['personas'] === 1 ? 'persona' : 'personas' }}.</span></div>
                </article>

                <aside class="home-program-agency-card" aria-label="Agencia organizadora">
                    <p class="home-eyebrow">AGENCIA ORGANIZADORA</p>
                    @if ($agencia['logo_url'] ?? null)
                        <img src="{{ $agencia['logo_url'] }}" alt="Logo de {{ $programacion['agencia'] }}" width="310" height="100" loading="lazy">
                    @else
                        <span class="material-symbols-outlined home-program-agency-icon" aria-hidden="true">storefront</span>
                    @endif
                    <h2>{{ $programacion['agencia'] }}</h2>
                    <p>Conoce las otras salidas publicadas por esta agencia.</p>
                    <a href="{{ route('resultados', ['agencia' => $programacion['agencia_id']]) }}" wire:navigate>Ver sus próximas salidas <span aria-hidden="true">→</span></a>
                </aside>
            </section>

            <div class="home-program-detail-back"><a href="{{ route('resultados') }}" wire:navigate><span aria-hidden="true">←</span> Volver a próximas salidas</a></div>
        </div>
    </main>

    <x-home.footer />
</div>
