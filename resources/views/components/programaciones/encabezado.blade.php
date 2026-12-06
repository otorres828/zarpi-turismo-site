{{--
    ENCABEZADO DE LA PROGRAMACIÓN
    Presenta el banner, la agencia y los datos disponibles de la salida.
--}}
@props(['programacion'])

<header class="program-banner">
    <img
        src="{{ $programacion['imagen_banner_url'] }}"
        alt=""
        fetchpriority="high"
    >
    <div>
        <p>{{ $programacion['categoria_nombre'] }} · {{ $programacion['destino'] }}</p>
        <h1>{{ $programacion['nombre'] }}</h1>
        <a href="{{ route('resultados', ['agencia' => $programacion['agencia_id']]) }}" wire:navigate>{{ $programacion['agencia'] }} ↗</a>
    </div>
</header>

<dl class="program-facts">
    @foreach (['fecha' => 'Salida', 'duracion' => 'Duración', 'fin_at' => 'Finalización', 'cupos_disponibles' => 'Cupos disponibles', 'encuentro' => 'Punto de encuentro', 'instrucciones' => 'Indicaciones'] as $campo => $etiqueta)
        @if (isset($programacion[$campo]))
            <div>
                <dt>{{ $etiqueta }}</dt>
                @if ($campo === 'duracion')
                    <dd>{{ $programacion['duracion_catalogo'] }}</dd>
                @else
                    <dd>{{ $programacion[$campo] }}</dd>
                @endif
            </div>
        @endif
    @endforeach
</dl>
