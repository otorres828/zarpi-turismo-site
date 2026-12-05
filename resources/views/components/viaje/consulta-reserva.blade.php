@props(['reserva'])

@php
    $estadoPago = (int) $reserva['estado_pago'];

    $estado = match ($estadoPago) {
        1 => 'En proceso',
        2 => 'Pagada',
        3 => 'Pendiente de verificación',
        4 => 'Cancelada',
        5 => 'Reprogramada',
        6 => 'Reembolsada',
        7 => 'Expirada / fallida',
    };
@endphp

<div class="mx-auto max-w-6xl">

    <div class="space-y-6">

        <x-checkout.viaje.reserva-confirmada
            :reserva="$reserva"
            :estado="$estado"
        />

        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">

            {{-- Contenido principal --}}
            <div class="min-w-0 space-y-6">

                <x-checkout.viaje.viaje-ticket
                    :reserva="$reserva"
                />

                <x-checkout.viaje.pasajeros-boletos
                    :pasajeros="$reserva['pasajeros']"
                    :mostrar-qr="$estadoPago === 2"
                />

            </div>

            {{-- Resumen --}}
            <aside class="lg:sticky lg:top-6">

                <x-checkout.viaje.resumen-compra
                    :reserva="$reserva"
                />

            </aside>

        </div>

    </div>

</div>