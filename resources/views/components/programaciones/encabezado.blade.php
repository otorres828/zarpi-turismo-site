{{-- PORTADA DEL PAQUETE — Banner propio, salida y agencia operadora. --}}
@props(['programacion', 'paquete'])

<header class="program-banner">

    <img src="{{ $paquete['imagen_banner_url'] }}" alt="" fetchpriority="high">

    <div>

        <p>{{ $paquete['categoria_nombre'] }} · {{ $programacion['destino'] }}</p>
        <h1>{{ $programacion['nombre'] }} <span>· {{ $paquete['nombre'] }}</span></h1>
        <a href="{{ route('resultados', \App\Support\TiendaAgencia::id() === null ? ['agencia' => $programacion['agencia_id']] : []) }}" wire:navigate>{{ $programacion['agencia'] }} ↗</a>

    </div>

</header>
