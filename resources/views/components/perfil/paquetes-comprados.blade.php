{{-- Unidades adquiridas y condiciones vigentes al momento de la compra. --}}
@props(['unidades', 'paquetes', 'contenidos', 'cambio'])
<section class="viajero-panel">
    <h2>Paquetes comprados</h2>
    @forelse ($unidades as $unidad)
        <article class="comprobante-unidad">
            <h3>Paquete #{{ $unidad->numero }} · {{ $contenidos->get($unidad->programacion_paquete_id)['nombre'] ?? 'Paquete contratado' }}</h3>
            <p>{{ $unidad->personas_incluidas }} {{ $unidad->personas_incluidas == 1 ? 'persona incluida' : 'personas incluidas' }}</p>
            <dl class="comprobante-campos">
                @foreach (['precio' => 'Precio', 'descuento' => 'Descuento', 'tasa_servicio' => 'Tasa de servicio', 'total' => 'Total'] as $campo => $etiqueta)
                    <div><dt>{{ $etiqueta }}</dt><dd><x-perfil.importe :valor="$unidad->$campo" :cambio="$cambio" /></dd></div>
                @endforeach
            </dl>
        </article>
    @empty
        @forelse ($paquetes as $paquete)
            <div class="viajero-linea">
                <span>{{ $paquete['cantidad'] ?? 1 }} × {{ $paquete['nombre'] ?? 'Paquete' }}</span>
                @isset($paquete['precios']['precio_paquete_usd'])
                    <x-perfil.importe :valor="$paquete['precios']['precio_paquete_usd']" :cambio="$cambio" />
                @endisset
            </div>
        @empty
            <p>No hay paquetes registrados.</p>
        @endforelse
    @endforelse
    @foreach ($paquetes as $paquete)
        @php($condiciones = array_filter(array_intersect_key($paquete, array_flip(['descripcion', 'servicios_incluidos', 'requisitos', 'recomendaciones', 'politicas', 'condiciones_infantes']))))
        @if ($condiciones)
            <details class="comprobante-condiciones">
                <summary>Condiciones de {{ $paquete['nombre'] ?? 'este paquete' }}</summary>
                @foreach (['descripcion' => 'Descripción', 'servicios_incluidos' => 'Servicios incluidos', 'requisitos' => 'Requisitos', 'recomendaciones' => 'Recomendaciones', 'politicas' => 'Políticas', 'condiciones_infantes' => 'Condiciones para infantes'] as $campo => $titulo)
                    @isset($condiciones[$campo])
                        <h4>{{ $titulo }}</h4>
                        @if ($campo === 'servicios_incluidos')
                            <ul>@foreach ($condiciones[$campo] as $servicio)<li>{{ $servicio }}</li>@endforeach</ul>
                        @else
                            <p>{{ $condiciones[$campo] }}</p>
                        @endif
                    @endisset
                @endforeach
            </details>
        @endif
    @endforeach
</section>
