@props(['detalle'])

<header class="mb-7">

    <x-layout.volver
        :ruta="route('results', ['origen' => $detalle['terminal_origen'], 'destino' => $detalle['terminal_destino'], 'transporte' => $detalle['transporte'], 'fecha' => $detalle['fecha_salida']])"
        name="Volver a resultados"
    />

    <h1 class="text-2xl font-extrabold tracking-tight">Confirma tu itinerario</h1>

    <p class="mt-2 text-sm text-slate-500">{{ $detalle['origen']}} <span class="mx-2 text-[#0091FF]">→</span> {{ $detalle['destino'] }}</p>

</header>
