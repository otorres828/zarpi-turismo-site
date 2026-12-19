{{-- SECCIÓN DESPLEGABLE DE LA SALIDA O DEL PAQUETE. --}}
@props(['titulo', 'icono'])

<details {{ $attributes }} wire:ignore.self>

    <summary>
        <span class="package-note-icon material-symbols-outlined" aria-hidden="true">{{ $icono }}</span>
        <span>{{ $titulo }}</span>
        <span class="package-note-toggle" aria-hidden="true"></span>
    </summary>

    <div class="package-note-content">

        {{ $slot }}

    </div>

</details>
