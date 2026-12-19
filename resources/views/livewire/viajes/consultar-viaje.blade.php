{{--
    CONSULTAR VIAJE — Pantalla de seguimiento por localizador de reserva.
    Componentes: x-reservas.consulta-formulario y x-reservas.consulta-resultado.
--}}
@section('title', 'Consultar viaje')
@section('clase-contenido', 'flex flex-col')

<main class="flex-1 bg-[#f5f7f9] py-8 font-display text-slate-950 sm:py-12">

    <div class="home-container">

        <x-reservas.consulta-formulario :$errorConsulta />

        @if ($reserva !== [])

            <div wire:dirty.class="hidden" wire:target="codigoReferencia" class="mx-auto mt-6 w-full max-w-6xl" role="status">

                <x-reservas.consulta-resultado :$reserva />

            </div>

        @endif

    </div>

</main>
