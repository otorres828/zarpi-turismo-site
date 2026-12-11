{{--
    CONTENIDO DEL PAQUETE
    Muestra los servicios, condiciones de participación y extras disponibles.
    - <x-programaciones.condiciones-paquete />: acordeón de servicios, condiciones y extras.
--}}
@props(['paquete', 'duracion', 'mostrarDescripcion' => true])

@if ($mostrarDescripcion && filled($paquete['descripcion'] ?? null))
    <p>{{ $paquete['descripcion'] }}</p>
@endif

<dl class="package-facts">
    <div>
        <dt>Duración</dt>
        <dd>{{ $paquete['duracion'] ?? $duracion }}</dd>
    </div>
    @if (isset($paquete['edad_minima_meses']))
        <div>
            <dt>Edades admitidas</dt>
            <dd>Desde {{ $paquete['edad_minima_meses'] / 12 }} años{{ isset($paquete['edad_maxima_meses']) ? ' hasta '.$paquete['edad_maxima_meses'] / 12 .' años' : ', sin máximo definido' }}</dd>
        </div>
    @endif
    @if (isset($paquete['permite_infantes']))
        <div>
            <dt>Infantes</dt>
            <dd>{{ $paquete['permite_infantes'] ? (!empty($paquete['permite_infante_gratis']) ? 'Permitidos, no pagan' : 'Permitidos, pagan') : 'No permitidos' }}</dd>
        </div>
    @endif
</dl>

<x-programaciones.condiciones-paquete :$paquete />

@if (!empty($paquete['credito_banner']))
    <small>
        Foto del banner de <a href="{{ $paquete['credito_banner']['url'] }}">{{ $paquete['credito_banner']['autor'] }}</a>
        (<a href="{{ $paquete['credito_banner']['licencia_url'] }}">{{ $paquete['credito_banner']['licencia'] }}</a>).
    </small>
@endif
