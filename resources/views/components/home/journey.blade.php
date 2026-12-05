{{-- CÓMO ELEGIR TU VIAJE — Orientación para explorar paquetes turísticos. --}}
<section id="como-viajar" class="home-journey">

    <div class="home-container">

        <div class="home-section-heading">

            <div>

                <p class="home-eyebrow">MENOS RUTINA, MÁS EXPERIENCIAS</p>
                <h2>Tu próxima aventura, paso a paso.</h2>

            </div>

            <p>Encuentra una experiencia<br>a tu manera.</p>

        </div>

        <div class="home-steps">

            @foreach ([
                ['travel_explore', '01', 'Encuentra tu destino', 'Descubre playas, montañas y lugares especiales para tu próxima escapada.'],
                ['storefront', '02', 'Conoce a la agencia', 'Explora sus próximas salidas, los paquetes y las personas que incluye cada opción.'],
                ['landscape', '03', 'Elige tu experiencia', 'Revisa las fechas y los detalles de la salida que más te guste.'],
            ] as [$icon, $number, $title, $description])
                <article class="home-step">
                    <span class="home-step-number">{{ $number }}</span>
                    <span class="material-symbols-outlined home-step-icon" aria-hidden="true">{{ $icon }}</span>
                    <h3>{{ $title }}</h3>
                    <p>{{ $description }}</p>
                </article>
            @endforeach

        </div>

        <div class="home-callout">

            <div>

                <p class="home-eyebrow">VENEZUELA TE ESPERA</p>
                <h2>Las mejores historias<br>empiezan con una aventura.</h2>

            </div>

            <a class="home-button" href="#destinos">Descubrir destinos <span aria-hidden="true">→</span></a>

        </div>

    </div>

</section>
