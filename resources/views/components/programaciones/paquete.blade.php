{{-- INFORMACIÓN DEL PAQUETE — Condiciones del paquete y datos de encuentro de la salida. --}}
@props(['paquete', 'programacion'])

<section class="package-body" aria-labelledby="package-title">

    <x-programaciones.contenido-paquete
        :$paquete
        :duracion="$paquete['duracion']"
        :mostrar-descripcion="blank($programacion['descripcion'] ?? null)"
    />

    @if (isset($programacion['cupos_disponibles']))

        @php($cuposDisponibles = (int) $programacion['cupos_disponibles'])
        <h3>Cupos disponibles</h3>
        <span @class(['package-availability', 'package-availability--empty' => $cuposDisponibles === 0])>
            {{ trans_choice('{0} Sin cupos disponibles|{1} 1 cupo disponible|[2,*] :count cupos disponibles', $cuposDisponibles) }}
        </span>

    @endif

    @foreach (['encuentro' => 'Punto de encuentro', 'instrucciones' => 'Indicaciones'] as $campo => $etiqueta)

        @if (isset($programacion[$campo]))

            <h3>{{ $etiqueta }}</h3>
            <p>{{ $programacion[$campo] }}</p>

        @endif

    @endforeach

</section>
