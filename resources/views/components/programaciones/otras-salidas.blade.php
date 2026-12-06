{{-- OTRAS SALIDAS — Alternativas del catálogo, con preferencia por el mismo destino. --}}
@props(['salidas'])

@if ($salidas)
    <section class="program-related" aria-labelledby="otras-salidas">
        <h2 id="otras-salidas">Otras salidas</h2>
        <div>
            @foreach ($salidas as $salida)
                <x-programaciones.tarjeta :programacion="$salida" />
            @endforeach
        </div>
    </section>
@endif
