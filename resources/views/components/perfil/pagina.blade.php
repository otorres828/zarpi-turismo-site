{{-- Contenedor de la cuenta del viajero, compartido por perfil, reservas y detalle. --}}
@props(['titulo', 'seccion' => 'reservas', 'padre' => null])
@section('title', $titulo)
@push('styles')
    @vite('resources/css/perfil.css')
@endpush

<div class="zarpi-home">

    <main class="viajero-page">

        <div @class(['viajero-container', 'cuenta-portada' => $seccion === 'inicio'])>

            @if ($seccion !== 'inicio')

                <x-perfil.navegacion :seccion="$seccion" />

            @endif

            <section class="viajero-content" aria-labelledby="cuenta-titulo">

                @if ($seccion !== 'inicio')

                    <x-perfil.migas
                        :$titulo
                        :$padre
                    />

                @endif

                <h1 id="cuenta-titulo">{{ $titulo }}</h1>
                {{ $slot }}

            </section>

        </div>

    </main>

</div>
