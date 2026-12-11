{{-- INFORMACIÓN DEL PAQUETE — Acordeón de servicios y condiciones. --}}
@props(['paquete'])

@php
    $secciones = array_filter([
        'servicios_incluidos' => ['Servicios incluidos', 'task_alt'],
        'politicas' => ['Políticas', 'policy'],
        'requisitos' => ['Requisitos', 'checklist'],
        'recomendaciones' => ['Recomendaciones', 'lightbulb'],
        'condiciones_infantes' => ['Condiciones para infantes', 'child_care'],
    ], fn (string $campo) => filled($paquete[$campo] ?? null), ARRAY_FILTER_USE_KEY);
@endphp

@if ($secciones)
    <div class="package-notes">
        @foreach ($secciones as $campo => [$etiqueta, $icono])
            <x-programaciones.seccion-acordeon
                :titulo="$etiqueta"
                :$icono
                name="condiciones-paquete-{{ $paquete['id'] }}"
                wire:key="condicion-{{ $paquete['id'] }}-{{ $campo }}"
            >
                @if ($campo === 'servicios_incluidos')
                    <ul>
                        @foreach ($paquete[$campo] as $servicio)
                            <li>{{ $servicio }}</li>
                        @endforeach
                    </ul>
                @else
                    <p>{{ $paquete[$campo] }}</p>
                @endif
            </x-programaciones.seccion-acordeon>
        @endforeach
    </div>
@endif
