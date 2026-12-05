@props([
    'reserva', 
    'mostrarTotal' => true, 
    'mostrarCupos' => true, 
    'mostrarAccionesCupon' => true
])
<div>

    @php
        $cantidadPasajes = $reserva['cantidad_pasajeros'] ?? count($reserva['pasajeros'] ?? []);
        $cantidadConAsiento = collect($reserva['pasajeros'] ?? [])->whereNotNull('numero_asiento')->count();
    @endphp

    <dl class="mt-5 grid grid-cols-[minmax(0,1fr)_max-content_max-content] gap-x-3 gap-y-4 text-sm">

        <x-viaje.importe
            etiqueta="Pasajes"
            :detalle="$cantidadPasajes.' ('.$cantidadConAsiento.' con asiento)'"
            :usd="$reserva['precios']['monto_pasajes']['usd']"
            :bs="$reserva['precios']['monto_pasajes']['bs']"
        />

        @if ((float) $reserva['precios']['descuento_aplicado']['usd'] > 0 || ($reserva['cupon'] ?? null) !== null)
        
            <x-viaje.importe
                etiqueta="Descuento"
                :usd="$reserva['precios']['descuento_aplicado']['usd']"
                :bs="$reserva['precios']['descuento_aplicado']['bs']"
            >
                @if (($reserva['cupon'] ?? null) !== null)
                    @if ($mostrarAccionesCupon)
                        <x-pasajeros.cupon-aplicado :codigo="$reserva['cupon']['codigo']" />
                    @else
                        <span class="ml-1 inline-flex rounded-full bg-blue-50 px-2 py-1 text-xs font-semibold text-[#0091FF]">{{ $reserva['cupon']['codigo'] }}</span>
                    @endif
                @endif

            </x-viaje.importe>
        @endif

        @if ((float) $reserva['precios']['tasa_servicio']['usd'] > 0)
            <x-viaje.importe
                etiqueta="Tasa de servicio"
                :usd="$reserva['precios']['tasa_servicio']['usd']"
                :bs="$reserva['precios']['tasa_servicio']['bs']"
            />
        @endif

        @if ($mostrarTotal)
            <x-viaje.importe
                etiqueta="Total"
                :usd="$reserva['precios']['monto_total']['usd']"
                :bs="$reserva['precios']['monto_total']['bs']"
                :total="true"
                :destacado="true"
            />
        @endif
    </dl>

    @if (isset($reserva['tipo_cambio']['valor_usd']))
        <p class="mt-3 text-xs text-slate-500">Tipo de cambio: {{ $reserva['tipo_cambio']['valor_usd'] }} Bs por USD</p>
    @endif

    @if ($mostrarCupos && isset($reserva['cupos_disponibles']))
        <p role="status" aria-live="polite" class="mt-5 text-sm font-semibold text-[#0091FF]">{{ (int) $reserva['cupos_disponibles'] > 0 ? $reserva['cupos_disponibles'].' '.((int) $reserva['cupos_disponibles'] === 1 ? 'cupo disponible' : 'cupos disponibles') : 'Sin cupos disponibles' }}</p>
    @endif

</div>

