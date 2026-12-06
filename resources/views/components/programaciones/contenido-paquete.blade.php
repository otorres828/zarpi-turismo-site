{{--
    CONTENIDO DEL PAQUETE
    Muestra los servicios, condiciones de participación y extras disponibles.
--}}
@props(['paquete', 'duracion'])

@if (!empty($paquete['descripcion']))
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

@if (!empty($paquete['servicios_incluidos']))
    <h3>Servicios incluidos</h3>
    <ul>
        @foreach ($paquete['servicios_incluidos'] as $servicio)
            <li>{{ $servicio }}</li>
        @endforeach
    </ul>
@endif
<div class="package-notes">
    @foreach (['politicas' => 'Políticas', 'requisitos' => 'Requisitos', 'recomendaciones' => 'Recomendaciones', 'condiciones_infantes' => 'Condiciones para infantes'] as $campo => $etiqueta)
        @if (!empty($paquete[$campo]))
            <div>
                <h3>{{ $etiqueta }}</h3>
                <p>{{ $paquete[$campo] }}</p>
            </div>
        @endif
    @endforeach
</div>
@if (!empty($paquete['extras_json']))
    <h3>Extras opcionales</h3>
    <ul>
        @foreach ($paquete['extras_json'] as $extra)
            <li>{{ $extra['nombre'] }} {{ $extra['descripcion'] ?? '' }}</li>
        @endforeach
    </ul>
@endif
@if (!empty($paquete['credito_banner']))
    <small>
        Foto del banner de <a href="{{ $paquete['credito_banner']['url'] }}">{{ $paquete['credito_banner']['autor'] }}</a>
        (<a href="{{ $paquete['credito_banner']['licencia_url'] }}">{{ $paquete['credito_banner']['licencia'] }}</a>).
    </small>
@endif
