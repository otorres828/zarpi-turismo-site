{{-- Totales de la reserva y desglose de los pagos reportados. --}}
@props(['reserva', 'cambio', 'fuente', 'pagos'])

<section class="viajero-panel">

    <h2>Resumen de la reserva</h2>

    <x-perfil.tabla-comprobante
        etiqueta="Importes de la reserva"
        :columnas="['Concepto', 'Importe']"
        class="comprobante-tabla-totales"
        :desplazable="false"
    >
        <tbody>

            @foreach (['monto_paquete' => 'Precio de los paquetes', 'descuento_aplicado' => 'Descuento', 'tasa_servicio' => 'Tasa de servicio'] as $campo => $etiqueta)

                @isset($reserva->$campo)

                    <tr>
                        <th scope="row">{{ $etiqueta }}</th>
                        <td><x-perfil.importe
                            :valor="$reserva->$campo"
                            :$cambio
                        /></td>
                    </tr>

                @endisset

            @endforeach

        </tbody>
        <tfoot>
            <tr>
                <th scope="row">Total de la reserva</th>
                <td><x-perfil.importe
                    :valor="$reserva->monto_total"
                    :$cambio
                /></td>
            </tr>
        </tfoot>
    </x-perfil.tabla-comprobante>

    @if ($pagos->isNotEmpty())

        <x-perfil.tabla-pagos
            :$pagos
            :$fuente
        />

    @endif

</section>
