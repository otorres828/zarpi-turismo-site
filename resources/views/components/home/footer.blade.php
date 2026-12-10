{{--
    FOOTER — ZARPI TRAVEL
    Reúne la identidad de la plataforma, la navegación y los documentos legales.
    La franja inferior muestra el contacto correspondiente al sitio o a la agencia.
--}}
@props(['agencia' => []])

<footer id="contacto" class="home-footer">
    <div class="home-container">
        <div class="home-footer-main">
            <div class="home-footer-identity">
                <a href="{{ route('home') }}" wire:navigate aria-label="Zarpi Travel, inicio">
                    <img
                        src="{{ asset('assets/img/logo/icon-header.png') }}"
                        alt="Zarpi Travel"
                        width="2172"
                        height="724"
                        loading="lazy"
                    >
                </a>
                <p>Conectamos viajeros con agencias verificadas.</p>
            </div>

            <nav class="home-footer-group" aria-label="Explorar Zarpi Travel">
                <h2>Explorar</h2>
                <a href="{{ route('destinos.index') }}" wire:navigate>Destinos</a>
                <a href="{{ route('agencias.index') }}" wire:navigate>Agencias</a>
                @if ($agencia)
                    <a href="{{ request()->routeIs('home', 'agencias.show') ? '#proximos-viajes' : route('resultados', ['agencia' => [$agencia['id']]]) }}">Próximas salidas</a>
                @else
                    <a href="{{ route('guia.viaje') }}" wire:navigate>Cómo elegir tu viaje</a>
                @endif
            </nav>

            @if ($agencia)
                <nav class="home-footer-group" aria-label="Información de la agencia">
                    <h2>{{ $agencia['nombre'] ?? 'Agencia' }}</h2>
                    <a href="https://zarpitravel.com" wire:navigate>Volver a Zarpi Travel</a>
                </nav>
            @else
                <nav class="home-footer-group" aria-label="Información de Zarpi Travel">
                    <h2>Zarpi Travel</h2>
                    <a href="{{ route('sobre-nosotros') }}" wire:navigate>Sobre nosotros</a>
                    <a href="{{ route('terminos-condiciones') }}" wire:navigate>Términos y condiciones</a>
                    <a href="{{ route('politicas-privacidad') }}" wire:navigate>Política de privacidad</a>
                </nav>
            @endif
        </div>

        <div class="home-footer-base">
            <small>© {{ now()->year }} Zarpi Travel. Todos los derechos reservados.</small>
            @if ($agencia)
                @if ($agencia['telefono_publico'] ?? null)
                    <a href="tel:{{ preg_replace('/[^+0-9]/', '', $agencia['telefono_publico']) }}">
                        {{ $agencia['telefono_publico'] }}
                    </a>
                @endif
            @else
                <a href="mailto:contacto@zarpitravel.com">contacto@zarpitravel.com</a>
            @endif
        </div>
    </div>
</footer>
