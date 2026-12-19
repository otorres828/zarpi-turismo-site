{{-- Condiciones guardadas para esta oferta al reservar. --}}
@props(['paquete'])

@php
    $secciones = [
        'descripcion' => 'Descripción',
        'servicios_incluidos' => 'Servicios incluidos',
        'recomendaciones' => 'Requisitos y Recomendaciones',
        'politicas' => 'Políticas',
        'condiciones_infantes' => 'Condiciones para infantes',
    ];
    $paquete['recomendaciones'] = implode("\n\n", array_filter([
        $paquete['requisitos'] ?? null,
        $paquete['recomendaciones'] ?? null,
    ], fn ($texto) => filled($texto)));
    $condiciones = array_filter(array_intersect_key($paquete, $secciones));
@endphp

@if ($condiciones)

    <details class="comprobante-condiciones">

        <summary>Condiciones de {{ $paquete['nombre'] ?? 'este paquete' }}</summary>

        @foreach ($secciones as $campo => $titulo)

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
