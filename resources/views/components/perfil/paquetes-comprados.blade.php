{{-- Ofertas adquiridas con sus unidades numeradas y sus condiciones de compra. --}}
@props(['unidades', 'paquetes', 'banners', 'cambio'])
@php
    $grupos = $unidades->groupBy('programacion_paquete_id');
    $sinContenido = $grupos->keys()->diff($paquetes->pluck('programacion_paquete_id'));
    $ofertas = $paquetes->concat($sinContenido->map(fn ($id) => ['programacion_paquete_id' => $id]));
@endphp

<section class="viajero-panel">

    <h2>Paquetes de la compra</h2>

    @forelse ($ofertas as $paquete)

        @php($id = $paquete['programacion_paquete_id'] ?? null)

        <article class="comprobante-oferta">

            <h3>{{ $paquete['nombre'] ?? 'Paquete contratado' }}</h3>

            @if ($banner = $banners->get($id))

                <img class="comprobante-banner" src="{{ $banner }}" alt="" loading="lazy" decoding="async">

            @endif

            <x-perfil.tabla-oferta
                :unidades="$grupos->get($id, collect())"
                :$paquete
                :$cambio
            />

            <x-perfil.condiciones-oferta :$paquete />

        </article>

    @empty

        <p>No hay paquetes registrados.</p>

    @endforelse

</section>
