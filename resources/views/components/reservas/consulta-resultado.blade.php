{{--
    RESULTADO DE CONSULTA — Estado de reserva, viaje, paquetes y resumen de compra.
    Componentes: x-reservas.consulta-estado, x-reservas.consulta-viaje,
    x-reservas.consulta-paquetes, x-reservas.consulta-boletos y x-reservas.consulta-compra.
--}}
@props(['reserva'])

<div class="space-y-6">

    <x-reservas.consulta-estado :$reserva />

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">

        <div class="min-w-0 space-y-6">

            <x-reservas.consulta-viaje
                :programacion="$reserva['programacion']"
                :agencia="$reserva['agencia']['nombre']"
                :destino="$reserva['destino']['nombre']"
            />

            <x-reservas.consulta-boletos
                :estado-pago="$reserva['estado_pago']"
                :pasajeros="$reserva['pasajeros']"
            />

            <x-reservas.consulta-paquetes :paquetes="$reserva['paquetes_comprados']" />

        </div>

        <aside class="lg:sticky lg:top-6">

            <x-reservas.consulta-compra
                :precios="$reserva['precios']"
                :cambio="$reserva['tipo_cambio']['valor_usd']"
                :cantidad-paquetes="array_sum(array_column($reserva['paquetes_comprados'], 'cantidad'))"
                :pagada="$reserva['estado_pago'] === \App\Models\Reserva::ESTADO_PAGO_PAGADO"
            />

        </aside>

    </div>

</div>
