{{-- Saludo y navegación entre las secciones de la cuenta. --}}
@props(['seccion'])
@php($usuario = auth('web')->user())

<aside class="cuenta-sidebar" aria-label="Mi cuenta">
    <div class="cuenta-saludo">
        <span class="material-symbols-outlined cuenta-avatar" aria-hidden="true">person</span>
        <strong>¡Hola, {{ trim($usuario->name.' '.$usuario->lastname) }}!</strong>
    </div>
    <nav class="cuenta-menu" aria-label="Secciones de mi cuenta">
        <a href="{{ route('perfil') }}" wire:navigate @if ($seccion === 'perfil') aria-current="page" @endif>
            <span class="material-symbols-outlined" aria-hidden="true">person</span>Datos de tu cuenta
        </a>
        <a href="{{ route('mis-reservas.index') }}" wire:navigate @if ($seccion === 'reservas') aria-current="{{ request()->routeIs('mis-reservas.show') ? 'location' : 'page' }}" @endif>
            <span class="material-symbols-outlined" aria-hidden="true">confirmation_number</span>Mis reservas
        </a>
        <form action="{{ route('cuenta.salir') }}" method="POST">
            @csrf
            <button type="submit"><span class="material-symbols-outlined" aria-hidden="true">logout</span>Cerrar sesión</button>
        </form>
    </nav>
</aside>
