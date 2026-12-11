{{-- INFORMACIÓN DEL PAQUETE — Condiciones y datos de encuentro de esta salida. --}}
@props(['paquete', 'programacion'])

<section class="package-body" aria-labelledby="package-title">
    <div class="package-heading">
        <h2 id="package-title">Sobre este paquete</h2>
        <x-programaciones.compartir-paquete :programacion="$programacion" :paquete="$paquete" />
    </div>
    <dl class="package-facts">
        <div><dt>Fecha y hora de inicio</dt><dd>{{ $programacion['salida_at'] }}</dd></div>
        <div><dt>Fecha y hora de finalización</dt><dd>{{ $programacion['fin_at'] }}</dd></div>
    </dl>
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
