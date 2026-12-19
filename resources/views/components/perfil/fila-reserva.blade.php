{{-- Resumen de una reserva y enlace a su detalle. --}}
@props(['reserva'])

<article class="reserva-fila">

    <div>

        <span class="viajero-meta">Localizador {{ $reserva->codigo_referencia }}</span>
        <h2>{{ data_get($reserva->snapshot_json, 'programacion.nombre') ?? 'Viaje reservado' }}</h2>
        <p>{{ data_get($reserva->snapshot_json, 'agencia.nombre') }}</p>
        <span class="viajero-meta">Reservado el {{ $reserva->fecha_compra?->format('d/m/Y') }}</span>

    </div>

    <div class="reserva-importe">

        <x-perfil.estado-reserva :reserva="$reserva" />

        <strong>USD {{ number_format($reserva->monto_total, 2) }}</strong>

        @if ($reserva->estado_pago !== \App\Models\Reserva::ESTADO_PAGO_CANCELADO)

            <a class="viajero-back" href="{{ route('mis-reservas.show', $reserva->id) }}" wire:navigate aria-label="Ver detalle de la reserva {{ $reserva->codigo_referencia }}">Ver detalle →</a>

        @endif

    </div>

</article>
