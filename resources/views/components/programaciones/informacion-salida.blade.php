{{-- INFO DE LA SALIDA — Descripción, itinerario y fechas comunes a todos sus paquetes. --}}
@props(['programacion', 'paquete'])

@php
    $descripcion = $programacion['descripcion'] ?? null;
    $itinerario = $programacion['itinerario'] ?? null;
@endphp

<div class="package-heading">
    <h2 id="package-title">Sobre esta salida</h2>
    <x-programaciones.compartir-paquete :programacion="$programacion" :paquete="$paquete" />
</div>

<dl class="package-facts">
    @if (filled($descripcion) || filled($itinerario))
        @if (filled($descripcion))
            <div >
                    <p>{{ $descripcion }}</p>
            </div>
        @endif
        @if (filled($itinerario))
            <div >
                    <p>{{ $itinerario }}</p>
            </div>
        @endif
    
    @endif
    <div>
        <dt>Fecha y hora de inicio</dt>
        <dd>{{ $programacion['salida_at'] }}</dd>
    </div>
    <div>
        <dt>Fecha y hora de finalización</dt>
        <dd>{{ $programacion['fin_at'] }}</dd>
    </div>
</dl>
