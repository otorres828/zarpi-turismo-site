{{-- Consulta pública por localizador. Componentes: x-viaje.consulta-formulario y x-viaje.consulta-reserva. --}}
@section('title', 'Consultar viaje')

<main x-data="consultarViaje" class="home-container py-8 font-display text-[#091C3B] sm:py-12">

    <x-viaje.consulta-formulario :error-consulta="$errorConsulta" />

    <p x-show="consultando" x-cloak role="status" class="mx-auto mt-6 max-w-3xl rounded-xl bg-white p-5 text-sm text-slate-500 motion-safe:animate-pulse">Consultando los datos de tu reserva…</p>

    @if ($reserva)
        <div x-show="consultaTerminada && !consultando && $wire.codigoReferencia === $wire.reserva.codigo_referencia" class="mt-6">

            <x-viaje.consulta-reserva :reserva="$reserva" />

        </div>
    @endif

</main>

@include('components.pago.script-copiar')
@include('components.viaje.script-consultar')
