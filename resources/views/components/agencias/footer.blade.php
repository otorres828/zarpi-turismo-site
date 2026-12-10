{{--
    FOOTER — AGENCIA
    Conserva por ahora el diseño de Zarpi en un componente independiente.
    Recibe los datos de la agencia seleccionada o del dominio actual.
--}}
@props(['agencia' => []])

<footer id="contacto" class="home-footer" style="--footer-fondo: {{ $agencia['colores_sidebar']['fondo'] }}; --footer-texto: {{ $agencia['colores_sidebar']['texto'] }}; --footer-activo: {{ $agencia['colores_sidebar']['activo'] }}; --footer-texto-activo: {{ $agencia['colores_sidebar']['texto_activo'] }}; --footer-contraste: {{ $agencia['colores_sidebar']['contraste_fondo'] }}; --footer-logo-invert: {{ $agencia['colores_sidebar']['contraste_fondo'] === '#FFFFFF' ? 1 : 0 }};">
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
                <a href="{{ request()->routeIs('home', 'agencias.show') ? '#proximos-viajes' : route('resultados', ['agencia' => [$agencia['id']]]) }}">Próximas salidas</a>
            </nav>

            <nav class="home-footer-group" aria-label="Información de la agencia">
                <h2>{{ $agencia['nombre'] ?? 'Agencia' }}</h2>
                <a href="https://zarpitravel.com" wire:navigate>Volver a Zarpi Travel</a>
            </nav>
        </div>

        <div class="home-footer-base">
            <small>© {{ now()->year }} Zarpi Travel. Todos los derechos reservados.</small>
            @if ($agencia['telefono_publico'] ?? null)
                <a href="tel:{{ preg_replace('/[^+0-9]/', '', $agencia['telefono_publico']) }}">
                    {{ $agencia['telefono_publico'] }}
                </a>
            @endif
        </div>
    </div>
</footer>
