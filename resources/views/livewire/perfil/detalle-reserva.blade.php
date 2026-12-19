{{-- Comprobante privado de la compra con sus pasajeros, boletos, paquetes y calificación. --}}
@use('Illuminate\Support\Carbon')
@use('App\Models\Reserva')

<x-perfil.pagina
    :titulo="''.$reserva->codigo_referencia"
    :padre="['mis-reservas.index', 'Mis reservas']"
>

    <section class="viajero-panel">

        <div class="viajero-row">

            <h2>
                {{ $viaje['nombre'] ?? 'Viaje reservado' }}
            </h2>

            <x-perfil.estado-reserva :reserva="$reserva" />

        </div>

        <p>
            {{ collect([data_get($reserva->snapshot_json, 'destino.nombre'), data_get($reserva->snapshot_json, 'agencia.nombre')])->filter()->implode(' · ') }}
        </p>
        <dl class="viajero-datos">

            @if (!empty($reserva->comprador_json['nombre']))

                <div>

                    <dt>Comprador</dt>
                    <dd>{{ $reserva->comprador_json['nombre'] }}</dd>

                </div>

            @endif

            @foreach (['salida_at' => 'Salida', 'fin_at' => 'Finalización'] as $campo => $etiqueta)

                @if (!empty($viaje[$campo]))

                    <div>

                        <dt>{{ $etiqueta }}</dt>
                        <dd>{{ Carbon::parse($viaje[$campo])->format('d/m/Y · H:i') }}</dd>

                    </div>

                @endif

            @endforeach

            <div>

                <dt>Fecha de reserva</dt>
                <dd>{{ $reserva->fecha_compra?->format('d/m/Y · H:i') }}</dd>

            </div>

            @if ($reserva->fecha_pagado)

                <div>

                    <dt>Fecha de pago</dt>
                    <dd>{{ $reserva->fecha_pagado->format('d/m/Y · H:i') }}</dd>

                </div>

            @endif

            @if ($reserva->estado_pago === Reserva::ESTADO_PAGO_NUEVO && $reserva->fecha_expiracion)

                <div>

                    <dt>Vencimiento</dt>
                    <dd>{{ $reserva->fecha_expiracion->format('d/m/Y · H:i') }}</dd>

                </div>

            @endif

            <div>

                <dt>Paquetes comprados</dt>
                <dd>{{ $unidades->isNotEmpty() ? $unidades->count() : $paquetes->sum('cantidad') }}</dd>

            </div>

            <div>

                <dt>Personas incluidas</dt>
                <dd>{{ $reserva->personas_incluidas }}</dd>

            </div>

            @if ($lugar = collect($viaje['encuentro'] ?? [])->only(['nombre', 'direccion'])->filter()->implode(' · '))

                <div>

                    <dt>Punto de encuentro</dt>
                    <dd>{{ $lugar }}</dd>

                </div>

            @endif

            @if (!empty($viaje['instrucciones']))

                <div>

                    <dt>Indicaciones</dt>
                    <dd>{{ $viaje['instrucciones'] }}</dd>

                </div>

            @endif

        </dl>

    </section>

    @if (session('calificacion-guardada-'.$reserva->id))

        <p role="status" tabindex="-1" x-data x-init="$el.focus()" class="cuenta-confirmacion">Gracias por calificar tu viaje.</p>

    @endif

    @error('valoracion')

        <p role="alert" class="mb-4 text-sm text-red-700">{{ $message }}</p>

    @enderror

    @if ($puedeCalificar)

        <x-perfil.calificar-reserva
            :guias="$guiasDeLaReserva"
            :viaje="$viaje['nombre'] ?? null"
        />

    @endif

    <x-perfil.pasajeros
        :$pasajeros
        :pendiente="$reserva->estado_pago === Reserva::ESTADO_PAGO_PENDIENTE"
        :$unidades
        :$contenidos
    />

    <x-perfil.paquetes-comprados
        :$unidades
        :$paquetes
        :$banners
        :$cambio
    />

    <x-perfil.resumen-pago
        :$reserva
        :$cambio
        :$fuente
        :$pagos
    />

</x-perfil.pagina>
