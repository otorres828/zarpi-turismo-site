{{-- Desglose por unidad comprada, con las mismas columnas que el comprobante PDF. --}}
@props(['unidades', 'paquete', 'cambio'])
@php($nombre = $paquete['nombre'] ?? 'Paquete contratado')

<x-perfil.tabla-comprobante
    :etiqueta="'Desglose de '.$nombre"
    :columnas="['Paquete', 'Personas incluidas', 'Precio', 'Descuento', 'Tasa de servicio', 'Total']"
    class="comprobante-tabla-oferta"
>
    <tbody>

        @forelse ($unidades as $unidad)

            <tr>
                <th scope="row">#{{ $unidad->numero }} · {{ $nombre }}</th>
                <td>{{ $unidad->personas_incluidas }}</td>

                @foreach (['precio', 'descuento', 'tasa_servicio', 'total'] as $campo)

                    <td><x-perfil.importe
                        :valor="$unidad->$campo"
                        :$cambio
                        en-linea
                    /></td>

                @endforeach

            </tr>

        @empty

            <tr>
                <th scope="row">{{ $paquete['cantidad'] ?? 1 }} × {{ $nombre }}</th>
                <td>{{ $paquete['personas_incluidas'] ?? '—' }}</td>
                <td>

                    @isset($paquete['precios']['precio_paquete_usd'])

                        <x-perfil.importe
                            :valor="$paquete['precios']['precio_paquete_usd']"
                            :$cambio
                            en-linea
                        />

                    @else

                        —

                    @endisset

                </td>
                <td>—</td><td>—</td><td>—</td>
            </tr>

        @endforelse

    </tbody>
</x-perfil.tabla-comprobante>
