{{-- Participantes de la reserva y boletos emitidos para la compra confirmada. --}}
@props(['pasajes', 'unidades', 'contenidos', 'pendiente'])
<section class="viajero-panel">
    <h2>Pasajeros ({{ $pasajes->count() }})</h2>
    @if ($pendiente)
        <p>La agencia está revisando el pago. Los códigos QR estarán disponibles cuando confirme la compra.</p>
    @endif
    @forelse ($pasajes as $pasaje)
        @php
            $viajero = $pasaje->viajero ?? [];
            $nombre = trim(($viajero['nombre'] ?? '').' '.($viajero['apellido'] ?? ''));
            $unidad = $unidades->get($pasaje->reserva_paquete_id);
            $qr = $pasaje->qrComprobante();
        @endphp
        <article class="comprobante-pasajero">
            <div>
                <h3>{{ $nombre ?: 'Pasajero' }}</h3>
                @if ($unidad)
                    <p>Paquete #{{ $unidad->numero }} · {{ $contenidos->get($unidad->programacion_paquete_id)['nombre'] ?? 'Paquete contratado' }}</p>
                @endif
                <dl class="comprobante-campos">
                    <div><dt>Documento</dt><dd>{{ $viajero['documento_identidad'] ?? 'Sin documento' }}</dd></div>
                    @if (!empty($viajero['tipo_pasajero']))
                        <div><dt>Condición</dt><dd>{{ ucfirst($viajero['tipo_pasajero']) }}{{ $pasaje->gratuito ? ' · sin cargo adicional' : '' }}</dd></div>
                    @endif
                    @if ($qr)
                        <div><dt>Localizador</dt><dd class="comprobante-localizador">{{ $pasaje->localizador }}</dd></div>
                    @endif
                </dl>
            </div>
            @if ($qr)
                <img class="comprobante-qr" src="{{ $qr }}" width="144" height="144" alt="Boleto QR de {{ $nombre }}">
            @endif
        </article>
    @empty
        <p>Aún no hay pasajeros registrados.</p>
    @endforelse
</section>
