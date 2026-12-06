{{-- FOOTER — Información de contacto y navegación del catálogo turístico. --}}
@props(['agencia' => []])

<footer id="contacto" class="home-footer">

    <div class="home-container home-footer-top">

        <div>

            <a class="home-brand" href="{{ route('home') }}" wire:navigate>
                <img class="home-logo" src="{{ asset('assets/img/logo/icon-header.png') }}" alt="Zarpi Travel" width="2172" height="724" loading="lazy">
            </a>
            <p>Conectamos viajeros con agencias.<br>Creamos espacio para nuevas historias.</p>

        </div>

        <nav aria-label="Explorar Zarpi Travel">
            <h2>Tu próxima experiencia</h2>
            <a href="{{ route('destinos.index') }}" wire:navigate>Descubrir destinos</a>
            <a href="{{ route('agencias.index') }}" wire:navigate>Conocer las agencias</a>
            @if ($agencia)
                <a href="#proximos-viajes">Próximas salidas</a>
            @else
                <a href="{{ route('guia.viaje') }}" wire:navigate>Cómo elegir tu viaje</a>
            @endif
        </nav>

        <nav aria-label="Contacto">
            <h2>{{ $agencia['nombre'] ?? 'Hablemos de viajes' }}</h2>
            @if ($agencia)
                @if ($agencia['telefono_publico'] ?? null)
                    <a href="tel:{{ preg_replace('/[^+0-9]/', '', $agencia['telefono_publico']) }}">{{ $agencia['telefono_publico'] }}</a>
                @endif
                <a href="{{ route('home') }}" wire:navigate>Volver a Zarpi Travel</a>
            @else
                <a href="mailto:contacto@zarpitravel.com">contacto@zarpitravel.com</a>
            @endif
        </nav>

        <p class="home-footer-motto">Venezuela,<br><span>un mundo por descubrir.</span></p>

    </div>

    <div class="home-container home-footer-bottom">

        <span>© {{ now()->year }} Zarpi Travel. Todos los derechos reservados.</span>
        @unless ($agencia)
            <nav class="flex flex-wrap gap-x-5 gap-y-2 text-sm" aria-label="Información legal de Zarpi Travel">
                <a href="{{ route('terminos-condiciones') }}" wire:navigate>Términos y condiciones</a>
                <a href="{{ route('politicas-privacidad') }}" wire:navigate>Política de privacidad</a>
            </nav>
        @endunless

    </div>

</footer>
