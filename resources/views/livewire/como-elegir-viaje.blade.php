@push('styles')
    @vite('resources/css/como-elegir-viaje.css')
@endpush
@section('title', 'Cómo elegir tu viaje | Zarpi Travel')
<div class="zarpi-home">
    <x-home.header />

    <main class="home-guide-page">
        <section class="home-guide-hero">
            <div class="home-container home-guide-hero-content">
                <p class="home-eyebrow">TU PRÓXIMA HISTORIA EMPIEZA AQUÍ</p>
                <h1>Elegir tu viaje<br><span>puede ser así de fácil.</span></h1>
                <p>Encuentra una salida, compara sus paquetes y elige la experiencia que mejor encaja contigo.</p>
                <a class="home-button" href="{{ route('destinos.index') }}" wire:navigate>Explorar destinos <span aria-hidden="true">→</span></a>
            </div>
        </section>

        <section class="home-guide-steps-section" aria-labelledby="home-guide-steps-title">
            <div class="home-container">
                <header class="home-guide-section-heading">
                    <p class="home-eyebrow">TRES PASOS PARA EMPEZAR</p>
                    <h2 id="home-guide-steps-title">De la idea a tu próxima aventura.</h2>
                </header>

                <div class="home-guide-steps">
                    @foreach ([
                        ['travel_explore', '01', 'Encuentra un destino', 'Piensa qué te provoca: playa, montaña, naturaleza, cultura o una escapada urbana. Explora los destinos disponibles y elige uno que te entusiasme.'],
                        ['calendar_month', '02', 'Compara las salidas', 'Revisa las fechas, la duración y el precio de cada programación. Cada agencia publica sus paquetes y explica cuántas personas incluye.'],
                        ['fact_check', '03', 'Revisa los detalles', 'Antes de decidir, lee las condiciones, recomendaciones y datos de encuentro que publica la agencia para esa salida.'],
                    ] as [$icon, $number, $title, $description])
                        <article class="home-guide-step">
                            <span class="home-guide-step-number">{{ $number }}</span>
                            <span class="material-symbols-outlined home-guide-step-icon" aria-hidden="true">{{ $icon }}</span>
                            <h3>{{ $title }}</h3>
                            <p>{{ $description }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="home-guide-checklist-section" aria-labelledby="home-guide-checklist-title">
            <div class="home-container home-guide-checklist-layout">
                <div>
                    <p class="home-eyebrow">ANTES DE RESERVAR</p>
                    <h2 id="home-guide-checklist-title">Unos detalles que vale la pena revisar.</h2>
                    <p class="home-guide-checklist-intro">La información puede variar entre agencias y paquetes. Lee la descripción de cada salida para saber qué esperar.</p>
                </div>

                <ul class="home-guide-checklist">
                    <li><span class="material-symbols-outlined" aria-hidden="true">event</span><span><strong>Fecha y duración</strong>Confirma que el itinerario se ajuste a tus días disponibles.</span></li>
                    <li><span class="material-symbols-outlined" aria-hidden="true">payments</span><span><strong>Precio y personas incluidas</strong>Compara el precio por paquete y cuántas personas cubre.</span></li>
                    <li><span class="material-symbols-outlined" aria-hidden="true">info</span><span><strong>Condiciones y recomendaciones</strong>Revisa requisitos, qué llevar y cualquier indicación publicada.</span></li>
                    <li><span class="material-symbols-outlined" aria-hidden="true">location_on</span><span><strong>Punto de encuentro</strong>Verifica el lugar y la hora antes de salir.</span></li>
                </ul>
            </div>
        </section>

        <section class="home-guide-cta-section">
            <div class="home-container home-guide-cta">
                <div>
                    <p class="home-eyebrow">VENEZUELA TE ESPERA</p>
                    <h2>¿Ya tienes ganas de viajar?</h2>
                    <p>Explora las próximas salidas y encuentra una que te mueva.</p>
                </div>
                <a class="home-button" href="{{ route('resultados') }}" wire:navigate>Ver próximas salidas <span aria-hidden="true">→</span></a>
            </div>
        </section>
    </main>

    <x-home.footer />
</div>
