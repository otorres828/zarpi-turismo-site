{{-- Tabla del comprobante con cabecera de columnas y desplazamiento horizontal cuando se necesita. --}}
@props(['etiqueta', 'columnas', 'desplazable' => true])

<div class="comprobante-tabla-scroll" @if ($desplazable) role="region" aria-label="{{ $etiqueta }}" tabindex="0" @endif>

    <table {{ $attributes->class(['comprobante-tabla']) }} aria-label="{{ $etiqueta }}">
        <thead>
            <tr>

                @foreach ($columnas as $columna)

                    <th scope="col">{{ $columna }}</th>

                @endforeach

            </tr>
        </thead>
        {{ $slot }}
    </table>

</div>
