{{-- TUS BOLETOS — Pasajeros y códigos QR de la reserva consultada. --}}
@props(['estadoPago', 'pasajeros'])

@php
    use App\Models\Reserva;

    $pagada = $estadoPago === Reserva::ESTADO_PAGO_PAGADO;
    $enRevision = $estadoPago === Reserva::ESTADO_PAGO_PENDIENTE;
    $icono = $enRevision ? 'schedule' : 'confirmation_number';
@endphp

<section aria-labelledby="consulta-boletos-titulo" class="space-y-4">

    <header class="flex items-end justify-between gap-4">

        <div>

            <h2 id="consulta-boletos-titulo" class="text-xl font-black tracking-tight text-slate-950">Tus boletos</h2>
            <p class="mt-1 text-sm text-slate-600">Cada pasajero cuenta con su propio boleto de viaje.</p>

        </div>

        <span class="inline-flex h-8 min-w-8 items-center justify-center rounded-full bg-blue-50 px-2.5 text-xs font-bold text-[#0077D4]"
            aria-label="{{ trans_choice('1 pasajero|:count pasajeros', count($pasajeros)) }}">
            {{ count($pasajeros) }}
        </span>

    </header>

    @if ($pasajeros !== [])

        @if ($enRevision)

            <p class="flex items-center gap-2 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-900" role="status">
                <span class="material-symbols-outlined text-[19px]" aria-hidden="true">schedule</span>
                Los códigos QR estarán disponibles cuando la agencia confirme el pago.
            </p>

        @endif

        @foreach ($pasajeros as $pasajero)

            <x-reservas.consulta-boleto
                :$pasajero
                :numero="$loop->iteration"
                :$pagada
            />

        @endforeach

    @else

        <div class="grid justify-items-center gap-2 rounded-3xl border border-dashed border-slate-300 bg-white px-5 py-8 text-center sm:p-10">

            <span @class([
                'material-symbols-outlined flex h-11 w-11 items-center justify-center rounded-xl',
                'bg-amber-50 text-amber-700' => $enRevision,
                'bg-slate-100 text-slate-500' => ! $enRevision,
            ]) aria-hidden="true">{{ $icono }}</span>
            <p class="text-sm font-semibold text-slate-900">
                {{ $enRevision ? 'Boletos pendientes de confirmación' : 'No hay boletos disponibles' }}
            </p>

            @if ($enRevision)

                <p class="text-sm text-slate-600">Podrás verlos cuando la agencia confirme el pago.</p>

            @endif

        </div>

    @endif

</section>
