{{-- PRÓXIMAS SALIDAS — Precios y disponibilidad del catálogo turístico. --}}
@props(['viajes' => [], 'agencia' => []])

<section id="proximos-viajes" class="home-destinations">

    <div class="home-container">

        <div class="home-section-heading">

            <div>

                <p class="home-eyebrow">PREPARA TU PRÓXIMA AVENTURA</p>
                <h2>Próximas salidas.</h2>

            </div>

            <p>Paquetes para vivir<br>nuevas experiencias.</p>

        </div>

        <div class="home-trip-grid">

            @forelse ($viajes as $viaje)
                <article class="home-trip" x-show="coincide(@js($viaje['paquete'].' '.($viaje['programacion'] ?? '')))">
                    @if ($viaje['imagen_url'] ?? null)
                        <img class="home-trip-image" src="{{ $viaje['imagen_url'] }}" alt="{{ $viaje['paquete'] }}" width="800" height="450" loading="lazy">
                    @else
                        <div class="home-trip-image home-trip-placeholder">

                            <span class="material-symbols-outlined" aria-hidden="true">landscape</span>

                        </div>
                    @endif

                    <div class="home-trip-body">

                        <p class="home-eyebrow">{{ $viaje['programacion'] ?? 'Próxima salida' }}</p>
                        <h3>{{ $viaje['paquete'] }}</h3>
                        <p>{{ Str::limit(strip_tags($viaje['descripcion'] ?? ''), 150) }}</p>
                        <dl class="home-trip-details">
                            <div>

                                <dt>Inicio</dt>
                                <dd>{{ $viaje['salida_at'] ?? 'Consultar' }}</dd>

                            </div>
                            <div>

                                <dt>Finalización</dt>
                                <dd>{{ $viaje['fin_at'] ?? 'Consultar' }}</dd>

                            </div>
                            <div>

                                <dt>Personas incluidas</dt>
                                <dd>{{ $viaje['personas_incluidas'] ?? 'Consultar' }}</dd>

                            </div>
                        </dl>

                        <div class="home-trip-bottom">

                            <p class="home-trip-price">USD {{ number_format((float) $viaje['precio'], 2) }}<span>por paquete</span></p>
                            <a class="home-text-link" href="{{ route('agencias.programaciones.show', ['agencia_id' => $agencia['id'], 'programacion_id' => $viaje['programacion_id'], 'opcion' => $viaje['id']]) }}" wire:navigate>Ver paquete</a>
                            @if ($agencia['telefono_publico'] ?? null)
                                <a class="home-text-link" href="tel:{{ preg_replace('/[^+0-9]/', '', $agencia['telefono_publico']) }}">Consultar con la agencia ↗</a>
                            @endif

                        </div>

                    </div>

                </article>
            @empty
                <p class="home-empty">Esta agencia no tiene próximas salidas disponibles por el momento.</p>
            @endforelse

        </div>

        @if ($viajes)
            <p class="home-empty" x-show="!hayCoincidencias(@js(array_map(function ($viaje) { return $viaje['paquete'].' '.($viaje['programacion'] ?? ''); }, $viajes)))" x-cloak>No encontramos paquetes o salidas con ese nombre.</p>
        @endif

    </div>

</section>
