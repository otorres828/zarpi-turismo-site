{{-- Condiciones guardadas para esta oferta al reservar. --}}
@props(['paquete'])

@php($condiciones = array_filter(array_intersect_key($paquete, array_flip(['descripcion', 'servicios_incluidos', 'requisitos', 'recomendaciones', 'politicas', 'condiciones_infantes']))))
@if ($condiciones)
    <details class="comprobante-condiciones">
        <summary>Condiciones de {{ $paquete['nombre'] ?? 'este paquete' }}</summary>
        @foreach (['descripcion' => 'Descripción', 'servicios_incluidos' => 'Servicios incluidos', 'requisitos' => 'Requisitos', 'recomendaciones' => 'Recomendaciones', 'politicas' => 'Políticas', 'condiciones_infantes' => 'Condiciones para infantes'] as $campo => $titulo)
            @isset($condiciones[$campo])
                <h4>{{ $titulo }}</h4>
                @if ($campo === 'servicios_incluidos')
                    <ul>@foreach ($condiciones[$campo] as $servicio)<li>{{ $servicio }}</li>@endforeach</ul>
                @else
                    <p>{{ $condiciones[$campo] }}</p>
                @endif
            @endisset
        @endforeach
    </details>
@endif
