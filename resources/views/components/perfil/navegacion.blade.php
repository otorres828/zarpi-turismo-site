{{-- Saludo y navegación entre las secciones de la cuenta. --}}
@props(['seccion'])
@php($usuario = auth('web')->user())

<aside class="cuenta-sidebar" aria-label="Mi cuenta">
    <div class="cuenta-saludo">
        <span class="material-symbols-outlined cuenta-avatar" aria-hidden="true">person</span>
        <strong>¡Hola, {{ trim($usuario->name.' '.$usuario->lastname) }}!</strong>
    </div>
    <nav class="cuenta-menu" aria-label="Secciones de mi cuenta">
        @foreach ([
            ['perfil', 'perfil', 'person', 'Datos de tu cuenta', 'Nombre, correo y contraseña'],
            ['reservas', 'mis-reservas.index', 'confirmation_number', 'Mis reservas', 'Viajes, pasajeros y comprobantes'],
            ['viajeros', 'mis-viajeros.index', 'group', 'Mis viajeros', 'Personas guardadas para tus reservas'],
        ] as [$apartado, $ruta, $icono, $nombre, $descripcion])
            <a href="{{ route($ruta) }}" wire:navigate
                @if ($seccion === $apartado) aria-current="{{ request()->routeIs($ruta) ? 'page' : 'location' }}" @endif>
                <span class="material-symbols-outlined cuenta-icono" aria-hidden="true">{{ $icono }}</span>
                <span>{{ $nombre }}@if ($seccion === 'inicio')<small>{{ $descripcion }}</small>@endif</span>
                @if ($seccion === 'inicio')
                    <span class="material-symbols-outlined cuenta-flecha" aria-hidden="true">chevron_right</span>
                @endif
            </a>
        @endforeach
        <form action="{{ route('cuenta.salir') }}" method="POST">
            @csrf
            <button type="submit"><span class="material-symbols-outlined" aria-hidden="true">logout</span>Cerrar sesión</button>
        </form>
    </nav>
</aside>
