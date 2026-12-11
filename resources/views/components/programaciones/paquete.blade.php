{{-- INFORMACIÓN DEL PAQUETE — Condiciones del paquete y datos de encuentro de la salida. --}}
@props(['paquete', 'programacion'])

<section class="package-body" aria-labelledby="package-title">

    <x-programaciones.contenido-paquete
        :$paquete
        :duracion="$paquete['duracion']"
        :mostrar-descripcion="blank($programacion['descripcion'] ?? null)"
    />

    @foreach (['cupos_disponibles' => 'Cupos disponibles', 'encuentro' => 'Punto de encuentro', 'instrucciones' => 'Indicaciones'] as $campo => $etiqueta)
        @if (isset($programacion[$campo]))
            <h3>{{ $etiqueta }}</h3>
            <p>{{ $programacion[$campo] }}</p>
        @endif
    @endforeach
    
</section>
