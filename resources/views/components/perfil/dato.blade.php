{{-- Fila de lectura de un dato de la cuenta. --}}
@props(['etiqueta', 'icono', 'valor', 'url' => null])

<div class="cuenta-dato">

    <dt><span class="material-symbols-outlined" aria-hidden="true">{{ $icono }}</span>{{ $etiqueta }}</dt>
    <dd>

        @if ($url)

            <a href="{{ $url }}" class="cuenta-enlace-dato" aria-label="Cambiar {{ mb_strtolower($etiqueta) }}">
                {{ $valor }}
                <span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>
            </a>

        @else

            {{ $valor }}

        @endif

    </dd>

</div>
