{{--
    PANEL DEL PAQUETE
    Muestra las condiciones y la cantidad que se añadirá para la opción seleccionada.
--}}
@props(['id', 'slug', 'paquete', 'duracion', 'indice', 'indiceInicial'])

<div
    class="package-body"
    id="panel-{{ $slug }}-{{ $id }}"
    role="tabpanel"
    aria-labelledby="tab-{{ $slug }}-{{ $id }}"
    tabindex="0"
    wire:key="oferta-{{ $slug }}-{{ $id }}"
    x-bind:hidden="activo !== {{ $indice }}"
    @if ($indice !== $indiceInicial) hidden @endif
>
    <img class="package-photo" src="{{ $paquete['imagen_banner_url'] }}" alt="" loading="lazy">

    <x-programaciones.contenido-paquete :paquete="$paquete" :duracion="$duracion" />

    <form wire:submit="agregar('{{ $id }}')" class="package-order">
        <x-form.cantidad
            label="Cantidad de paquetes"
            campo="{{ 'cantidades.'.$id }}"
            min="1"
            max="99"
            required
            wire:model="cantidades.{{ $id }}"
        />

        <button type="submit" class="home-button" wire:loading.attr="disabled">
            Añadir a mi selección
        </button>
    </form>
</div>
