@push('styles')
    @vite('resources/css/programacion-detalle.css')
@endpush
@section('title', $programacion['nombre'].' | Zarpi Travel')

<div class="zarpi-home">
    <x-home.header />
    <main class="home-program-detail">
        <div class="home-container">
            <nav class="program-nav" aria-label="Ruta de navegación">
                <a href="{{ route('resultados') }}" wire:navigate>← Volver a próximas salidas</a>
                <a href="#carrito">Carrito ({{ array_sum(array_column($carrito, 'cantidad')) }})</a>
            </nav>

            <header class="program-banner">
                <img src="{{ $programacion['imagen_banner_url'] }}" alt="" fetchpriority="high">
                <div>
                    <p>{{ $programacion['categoria_nombre'] }} · {{ $programacion['destino'] }}</p>
                    <h1>{{ $programacion['nombre'] }}</h1>
                    <a href="{{ route('resultados', ['agencia' => $programacion['agencia_id']]) }}" wire:navigate>{{ $programacion['agencia'] }} ↗</a>
                </div>
            </header>

            <dl class="program-facts">
                @foreach (['fecha' => 'Salida', 'duracion' => 'Duración', 'fin_at' => 'Finalización', 'cupos_disponibles' => 'Cupos disponibles', 'encuentro' => 'Punto de encuentro', 'instrucciones' => 'Indicaciones'] as $campo => $etiqueta)
                    @if (isset($programacion[$campo]))
                        <div><dt>{{ $etiqueta }}</dt><dd>{{ $programacion[$campo] }}</dd></div>
                    @endif
                @endforeach
            </dl>

            <div class="program-columns">
                <section aria-labelledby="titulo-paquetes">
                    <h2 id="titulo-paquetes">Paquetes disponibles</h2>
                    @forelse ($programacion['paquetes'] as $id => $paquete)
                        <details class="program-package" wire:key="oferta-{{ $slug }}-{{ $id }}" wire:ignore.self>
                            <summary>
                                <span><strong>{{ $paquete['nombre'] }}</strong><small>{{ $paquete['personas_incluidas'] }} {{ $paquete['personas_incluidas'] === 1 ? 'persona incluida' : 'personas incluidas' }}</small></span>
                                <b>USD {{ number_format($paquete['precio'], 2) }}</b>
                            </summary>
                            <div class="package-body">
                                @if (!empty($paquete['imagen_url']))
                                    <img class="package-photo" src="{{ $paquete['imagen_url'] }}" alt="{{ $paquete['nombre'] }}" loading="lazy">
                                @endif
                                @if (!empty($paquete['descripcion']))
                                    <p>{{ $paquete['descripcion'] }}</p>
                                @endif
                                <dl>
                                    <dt>Duración</dt><dd>{{ isset($paquete['dias']) ? $paquete['dias'].' días · '.($paquete['noches'] ?? 0).' noches' : $programacion['duracion'] }}</dd>
                                    @if (isset($paquete['edad_minima_meses']))
                                        <dt>Edades admitidas</dt><dd>Desde {{ $paquete['edad_minima_meses'] / 12 }} años{{ isset($paquete['edad_maxima_meses']) ? ' hasta '.$paquete['edad_maxima_meses'] / 12 .' años' : ', sin máximo definido' }}</dd>
                                    @endif
                                    @if (isset($paquete['permite_infantes']))
                                        <dt>Infantes</dt><dd>{{ $paquete['permite_infantes'] ? (!empty($paquete['permite_infante_gratis']) ? 'Permitidos, no pagan' : 'Permitidos, pagan') : 'No permitidos' }}</dd>
                                    @endif
                                </dl>
                                @if (!empty($paquete['servicios_incluidos']))
                                    <h3>Servicios incluidos</h3>
                                    <ul>@foreach ($paquete['servicios_incluidos'] as $servicio)<li>{{ $servicio }}</li>@endforeach</ul>
                                @endif
                                @foreach (['politicas' => 'Políticas', 'requisitos' => 'Requisitos', 'recomendaciones' => 'Recomendaciones', 'condiciones_infantes' => 'Condiciones para infantes'] as $campo => $etiqueta)
                                    @if (!empty($paquete[$campo]))
                                        <h3>{{ $etiqueta }}</h3><p>{{ $paquete[$campo] }}</p>
                                    @endif
                                @endforeach
                                @if (!empty($paquete['extras_json']))
                                    <h3>Extras opcionales</h3>
                                    <ul>@foreach ($paquete['extras_json'] as $extra)<li>{{ $extra['nombre'] }} {{ $extra['descripcion'] ?? '' }}</li>@endforeach</ul>
                                @endif
                                <form wire:submit="agregar('{{ $id }}')" class="package-order">
                                    <label>Cantidad de paquetes
                                        <input type="number" min="1" max="99" step="1" required wire:model="cantidades.{{ $id }}">
                                    </label>
                                    <button type="submit" class="home-button" wire:loading.attr="disabled">Añadir al carrito</button>
                                    @error('cantidades.'.$id)<p role="alert">{{ $message }}</p>@enderror
                                </form>
                            </div>
                        </details>
                    @empty
                        <p>No hay paquetes disponibles para esta salida.</p>
                    @endforelse
                </section>

                <aside id="carrito" class="program-cart" aria-labelledby="titulo-carrito">
                    <h2 id="titulo-carrito">Tu carrito</h2>
                    <p class="cart-status" role="status">{{ session('carrito_mensaje') }}</p>
                    @forelse ($carrito as $clave => $linea)
                        <div class="cart-line" wire:key="carrito-{{ $clave }}">
                            <a href="{{ route('programaciones.show', $linea['slug']) }}" wire:navigate>{{ $linea['salida'] }}</a>
                            <span>{{ $linea['cantidad'] }} × {{ $linea['paquete'] }} · USD {{ number_format($linea['precio_centavos'] / 100, 2) }} c/u</span>
                            <button type="button" wire:click="quitar('{{ $clave }}')" wire:loading.attr="disabled" aria-label="Quitar {{ $linea['paquete'] }} de {{ $linea['salida'] }}">Quitar</button>
                        </div>
                    @empty
                        <p>Selecciona un paquete para añadirlo al carrito.</p>
                    @endforelse
                    @if ($carrito)
                        <div class="cart-total"><span>Total</span><strong>USD {{ number_format($totalCentavos / 100, 2) }}</strong></div>
                    @endif
                    <small>Catálogo de muestra. Añadir paquetes no reserva cupos.</small>
                </aside>
            </div>
        </div>
    </main>
    <x-home.footer />
</div>
