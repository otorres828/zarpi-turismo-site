{{-- Contenedor de la cuenta del viajero, compartido por perfil, reservas y detalle. --}}
@props(['titulo', 'seccion' => 'reservas', 'volver' => false])
@section('title', $titulo)
@push('styles')
    @vite('resources/css/perfil.css')
@endpush

<div class="zarpi-home">
    <x-home.header />
    <main class="viajero-page">
        <div class="viajero-container">
            <x-perfil.navegacion :seccion="$seccion" />
            <section class="viajero-content" aria-labelledby="cuenta-titulo">
                @if ($volver)
                    <a class="viajero-back" href="{{ route('mis-reservas.index') }}" wire:navigate>← Mis reservas</a>
                @endif
                <h1 id="cuenta-titulo">{{ $titulo }}</h1>
                {{ $slot }}
            </section>
        </div>
    </main>
    <x-home.footer />
</div>
