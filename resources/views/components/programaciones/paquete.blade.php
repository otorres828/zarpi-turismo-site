{{-- INFORMACIÓN DEL PAQUETE — Condiciones y datos de encuentro de esta salida. --}}
@props(['paquete', 'programacion'])

<section class="package-body" aria-labelledby="package-title">
    <h2 id="package-title">Sobre este paquete</h2>
    <x-programaciones.contenido-paquete :paquete="$paquete" :duracion="$paquete['duracion']" />
    @foreach (['fin_at' => 'Finalización', 'cupos_disponibles' => 'Cupos disponibles', 'encuentro' => 'Punto de encuentro', 'instrucciones' => 'Indicaciones'] as $campo => $etiqueta)
        @if (isset($programacion[$campo]))
            <h3>{{ $etiqueta }}</h3>
            <p>{{ $programacion[$campo] }}</p>
        @endif
    @endforeach
</section>
