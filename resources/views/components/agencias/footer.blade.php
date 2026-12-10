{{--
    FOOTER — AGENCIA
    Presenta la identidad de la agencia y la paleta configurada en su CRM.
--}}
@props(['agencia' => []])

<footer id="contacto" class="home-footer" data-agencia style="--footer-fondo: {{ $agencia['colores_sidebar']['fondo'] }}; --footer-texto: {{ $agencia['colores_sidebar']['texto'] }}; --footer-activo: {{ $agencia['colores_sidebar']['activo'] }}; --footer-texto-activo: {{ $agencia['colores_sidebar']['texto_activo'] }};">
    <div class="home-container">
        <div class="home-footer-main">
            <div class="home-footer-identity">
                <a href="{{ route('home') }}" wire:navigate aria-label="{{ $agencia['nombre'] }}, inicio">
                    @if ($agencia['logo_footer_url'] ?? null)
                        <img src="{{ $agencia['logo_footer_url'] }}" alt="{{ $agencia['nombre'] }}" width="254" height="204" loading="lazy">
                    @else
                        <span class="home-footer-agency-name">{{ $agencia['nombre'] }}</span>
                    @endif
                </a>
                <p>Tu próxima experiencia comienza aquí.</p>
            </div>

            <nav class="home-footer-group" aria-label="Explorar la agencia">
                <h2>Explorar</h2>
                <a href="{{ route('destinos.index') }}" wire:navigate>Destinos</a>
                <a href="{{ route('mis-reservas.index') }}" wire:navigate>Mis reservas</a>
                <a href="{{ request()->routeIs('home', 'agencias.show') ? '#proximos-viajes' : route('resultados', ['agencia' => [$agencia['id']]]) }}">Próximas salidas</a>
            </nav>

            <nav class="home-footer-group" aria-label="Información de la agencia">
                <h2>Información legal</h2>
                <a href="{{ route('terminos-condiciones') }}" wire:navigate>Términos y condiciones</a>
                <a href="{{ route('politicas-privacidad') }}" wire:navigate>Política de privacidad</a>
                <a href="https://zarpitravel.com">Visitar Zarpi Travel</a>
            </nav>
        </div>

        <div class="home-footer-base">
            <small>© {{ now()->year }} {{ $agencia['nombre'] }}. Todos los derechos reservados.</small>
            @if ($agencia['telefono_publico'] ?? null)
                <a href="tel:{{ preg_replace('/[^+0-9]/', '', $agencia['telefono_publico']) }}">
                    {{ $agencia['telefono_publico'] }}
                </a>
            @endif
        </div>
    </div>
</footer>
