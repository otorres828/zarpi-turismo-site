{{-- Importes históricos y pagos reportados para esta reserva. --}}
@props(['reserva', 'cambio', 'fuente', 'pagos'])
<section class="viajero-panel">
    <h2>Resumen de la reserva</h2>
    @foreach (['monto_paquete' => 'Precio de los paquetes', 'descuento_aplicado' => 'Descuento', 'tasa_servicio' => 'Tasa de servicio'] as $campo => $etiqueta)
        @isset($reserva->$campo)
            <div class="viajero-linea"><span>{{ $etiqueta }}</span><x-perfil.importe :valor="$reserva->$campo" :cambio="$cambio" /></div>
        @endisset
    @endforeach
    <div class="viajero-total"><strong>Total de la reserva</strong><strong><x-perfil.importe :valor="$reserva->monto_total" :cambio="$cambio" /></strong></div>
    @foreach ($pagos as $pago)
        @php($tasaPago = $pago->tipoCambio?->valorPara($fuente))
        <article class="comprobante-unidad">
            <h3>{{ \App\Models\PagoReserva::NAME_TIPO_PAGO[$pago->tipo_pago] ?? 'Pago reportado' }}{{ $pago->banco ? ' · '.$pago->banco : '' }}</h3>
            <dl class="comprobante-campos">
                <div><dt>Importe reportado</dt><dd>USD {{ number_format($pago->monto_usd, 2) }}</dd></div>
                <div>
                    <dt>Tipo de cambio</dt>
                    <dd>
                        @if ($tasaPago !== null)
                            {{ number_format($tasaPago, 2, ',', '.') }} Bs/USD · {{ \App\Models\TipoCambio::FUENTES[$fuente] }}
                        @else
                            Sin tasa registrada
                        @endif
                    </dd>
                </div>
                <div><dt>Estado del pago</dt><dd>{{ [1 => 'Pendiente', 2 => 'Completado', 3 => 'Rechazado', 4 => 'Cancelado'][$pago->estatus] ?? 'Por confirmar' }}</dd></div>
                @if ($pago->referencia_pago)
                    <div><dt>Referencia</dt><dd>{{ $pago->referencia_pago }}</dd></div>
                @endif
                @if ($pago->fecha_pago)
                    <div><dt>Fecha reportada</dt><dd>{{ $pago->fecha_pago->format('d/m/Y · H:i') }}</dd></div>
                @endif
            </dl>
        </article>
    @endforeach
</section>
