{{-- Pagos de la reserva y tipo de cambio registrado para cada uno. --}}
@props(['pagos', 'fuente'])

@use('App\Models\PagoReserva')
@use('App\Models\TipoCambio')

<div class="comprobante-oferta">

    <h3>Pagos reportados</h3>

    <x-perfil.tabla-comprobante
        etiqueta="Pagos reportados"
        :columnas="['Medio de pago', 'Importe reportado', 'Tipo de cambio', 'Estado del pago', 'Referencia', 'Fecha reportada']"
        class="comprobante-tabla-pagos"
    >
        <tbody>

            @foreach ($pagos as $pago)

                @php($tasaPago = $pago->tipoCambio?->valorPara($fuente))
                <tr>
                    <th scope="row">
                        {{ PagoReserva::NAME_TIPO_PAGO[$pago->tipo_pago] ?? 'Pago reportado' }}

                        @if ($pago->banco)

                            <small>{{ $pago->banco }}</small>

                        @endif

                    </th>
                    <td><span class="importe-moneda">USD {{ number_format($pago->monto_usd, 2) }}</span></td>
                    <td>

                        @if ($tasaPago !== null)

                            {{ number_format($tasaPago, 2, ',', '.') }} Bs/USD · {{ TipoCambio::FUENTES[$fuente] }}

                        @else

                            Sin tasa registrada

                        @endif

                    </td>
                    <td>{{ [1 => 'Pendiente', 2 => 'Completado', 3 => 'Rechazado', 4 => 'Cancelado'][$pago->estatus] ?? 'Por confirmar' }}</td>
                    <td>{{ $pago->referencia_pago ?: '—' }}</td>
                    <td>{{ $pago->fecha_pago?->format('d/m/Y · H:i') ?? '—' }}</td>
                </tr>

            @endforeach

        </tbody>
    </x-perfil.tabla-comprobante>

</div>
