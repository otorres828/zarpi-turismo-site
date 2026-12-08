{{-- Fila de lectura de un dato de la cuenta. --}}
@props(['etiqueta', 'icono', 'valor'])
<div class="cuenta-dato">
    <dt><span class="material-symbols-outlined" aria-hidden="true">{{ $icono }}</span>{{ $etiqueta }}</dt>
    <dd>{{ $valor }}</dd>
</div>
