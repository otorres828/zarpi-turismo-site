{{-- SELECCIÓN DE LA SALIDA — Precio unitario, cupos y total de los paquetes elegidos. --}}
@props(['paquete', 'carrito', 'totalCentavos', 'ventasWeb', 'cuposDisponibles', 'cambio', 'referenciaCambio', 'mensajeSeleccion'])

@php
    $personasSeleccionadas = (int) collect($carrito)->sum('personas');
    $cuposRestantes = max(0, (int) $cuposDisponibles - $personasSeleccionadas);
    $maximoPaquetes = min(
        99 - ($carrito[$paquete['id']]['cantidad'] ?? 0),
        intdiv($cuposRestantes, max(1, (int) $paquete['personas_incluidas'])),
    );
@endphp

<aside id="seleccion" class="program-cart" aria-labelledby="titulo-seleccion">

    <header class="program-cart-header">

        <h2 id="titulo-seleccion">{{ $paquete['nombre'] }}</h2>

        <div class="package-rate">

            <x-programaciones.precio
                :usd="$paquete['precio']"
                :$cambio
            />

            <span>por paquete</span>

        </div>

        <p class="package-capacity">{{ trans_choice('1 persona incluida|:count personas incluidas', $paquete['personas_incluidas']) }}</p>

    </header>

    <div class="program-cart-body">

        @if (! $ventasWeb)

            <p class="cart-notice">Ventas web no disponibles para esta salida.</p>

        @else

            <form
                wire:submit="agregar"
                wire:key="cantidad-{{ $paquete['id'] }}-{{ $personasSeleccionadas }}-{{ (int) $cuposDisponibles }}"
                x-data="{ maximo: @js($maximoPaquetes), get cantidad() { return Number(this.$wire.cantidad); } }"
                class="package-order"
            >

                <label for="cantidad-paquetes">Cantidad de paquetes</label>

                <div class="package-stepper">

                    <button
                        type="button"
                        aria-label="Reducir cantidad"
                        x-on:click="$wire.$set('cantidad', Math.max(1, cantidad - 1), false)"
                        x-bind:disabled="cantidad <= 1 || maximo === 0"
                    >−</button>

                    <input
                        id="cantidad-paquetes"
                        type="number"
                        min="1"
                        max="{{ max(1, $maximoPaquetes) }}"
                        step="1"
                        required
                        wire:model="cantidad"
                        @disabled($maximoPaquetes === 0)
                    >

                    <button
                        type="button"
                        aria-label="Aumentar cantidad"
                        x-on:click="$wire.$set('cantidad', Math.min(maximo, cantidad + 1), false)"
                        x-bind:disabled="cantidad >= maximo"
                    >+</button>

                </div>

                <p class="cart-inventory">
                    <span>{{ trans_choice('1 cupo disponible|:count cupos disponibles', (int) $cuposDisponibles) }}</span>

                    @if ($personasSeleccionadas)

                        <span>{{ $personasSeleccionadas }} en tu selección</span>

                    @endif

                </p>

                @if ($maximoPaquetes === 0)

                    <p class="cart-notice">
                        {{ ($carrito[$paquete['id']]['cantidad'] ?? 0) === 99 ? 'Alcanzaste el máximo de este paquete.' : 'No hay cupos suficientes para agregar este paquete.' }}
                    </p>

                @else

                    <p class="cart-notice" x-cloak x-show="cantidad > maximo">
                        {{ trans_choice('Puedes añadir hasta 1 paquete.|Puedes añadir hasta :count paquetes.', $maximoPaquetes) }}
                    </p>

                @endif

                @error('cantidad')

                    <p role="alert">{{ $message }}</p>

                @enderror

                <button
                    type="submit"
                    class="home-button package-add"
                    wire:loading.attr="disabled"
                    wire:target="agregar"
                    @disabled($maximoPaquetes === 0)
                    x-bind:disabled="!Number.isInteger(cantidad) || cantidad < 1 || cantidad > maximo"
                >Añadir a mi selección</button>

            </form>

            <p class="cart-status" role="status">{{ $mensajeSeleccion }}</p>

            @if ($carrito)

                <section class="cart-group" aria-labelledby="titulo-paquetes-seleccionados">

                    <h3 id="titulo-paquetes-seleccionados">Tu selección</h3>
                    <ul>

                        @foreach ($carrito as $clave => $linea)

                            <x-programaciones.linea-seleccion
                                :$clave
                                :$linea
                                :$cambio
                            />

                        @endforeach

                    </ul>

                    <div class="cart-total">

                        <span>Subtotal</span>

                        <x-programaciones.precio
                            :usd="bcdiv($totalCentavos, 100, 2)"
                            :$cambio
                        />

                    </div>

                </section>

            @endif

        @endif

        <p class="cart-exchange">

            @if ($cambio !== null)

                Tasa {{ $referenciaCambio }} · 1 USD = Bs. {{ number_format((float) $cambio, 2, ',', '.') }}

            @else

                Equivalente en bolívares no disponible.

            @endif

        </p>

    </div>

</aside>
