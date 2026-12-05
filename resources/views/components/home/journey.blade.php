<section id="como-viajar" class="home-journey">

    <div class="home-container">

        <div class="home-section-heading">

            <div>

                <p class="home-eyebrow">MENOS VUELTAS, MÁS VIAJES</p>
                <h2>Tu próximo viaje, paso a paso.</h2>

            </div>

            <p>Desde elegir tu destino hasta tener<br>tu pasaje a mano.</p>

        </div>

        <div class="home-steps">

            @foreach ([['travel_explore', '01', 'Encuentra tu ruta', 'Elige origen, destino y fecha para consultar las opciones de viaje.'], ['group', '02', 'Prepara tu reserva', 'Completa los datos de los pasajeros y revisa el resumen de tu viaje.'], ['confirmation_number', '03', 'Reporta tu pago', 'Paga por pago móvil. Tus pasajes estarán disponibles cuando se confirme el pago.']] as [$icon, $number, $title, $description])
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
                <h2>Las mejores historias<br>empiezan en el camino.</h2>

            </div>

            <a class="home-button" href="#buscar-viaje">Planear mi viaje <span aria-hidden="true">→</span></a>

        </div>

    </div>

</section>
