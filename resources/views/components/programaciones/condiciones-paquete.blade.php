{{-- INFORMACIÓN DEL PAQUETE — Acordeón de servicios, condiciones y extras. --}}
@props(['paquete'])

@php
    $secciones = array_filter([
        'servicios_incluidos' => ['Servicios incluidos', 'task_alt'],
        'politicas' => ['Políticas', 'policy'],
        'requisitos' => ['Requisitos', 'checklist'],
        'recomendaciones' => ['Recomendaciones', 'lightbulb'],
        'condiciones_infantes' => ['Condiciones para infantes', 'child_care'],
        'extras_json' => ['Extras opcionales', 'add_circle'],
    ], fn (string $campo) => filled($paquete[$campo] ?? null), ARRAY_FILTER_USE_KEY);
@endphp

@if ($secciones)
    <div class="package-notes">
        @foreach ($secciones as $campo => [$etiqueta, $icono])
            <details name="condiciones-paquete-{{ $paquete['id'] }}" wire:key="condicion-{{ $paquete['id'] }}-{{ $campo }}" wire:ignore.self>
                <summary>
                    <span class="package-note-icon material-symbols-outlined" aria-hidden="true">{{ $icono }}</span>
                    <span>{{ $etiqueta }}</span>
                    <span class="package-note-toggle" aria-hidden="true"></span>
                </summary>

                <div class="package-note-content">
                    @if ($campo === 'servicios_incluidos')
                        <ul>
                            @foreach ($paquete[$campo] as $servicio)
                                <li>{{ $servicio }}</li>
                            @endforeach
                        </ul>
                    @elseif ($campo === 'extras_json')
                        <ul>
                            @foreach ($paquete[$campo] as $extra)
                                <li>
                                    <strong>{{ $extra['nombre'] }}</strong>
                                    @if (filled($extra['descripcion'] ?? null))
                                        <span class="package-extra-description">{{ $extra['descripcion'] }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p>{{ $paquete[$campo] }}</p>
                    @endif
                </div>
            </details>
        @endforeach
    </div>
@endif
