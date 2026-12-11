{{-- SELECCIÓN DE LA SALIDA — Precio, cantidad y resumen para continuar con los viajeros. --}}
@props(['paquete', 'carrito', 'totalCentavos', 'ventasWeb', 'cuposDisponibles'])

<aside id="seleccion" class="program-cart" aria-labelledby="titulo-seleccion">
    <h2 id="titulo-seleccion">{{ $paquete['nombre'] }}</h2>
    <p class="package-rate"><strong>USD {{ number_format($paquete['precio'], 2) }}</strong> por paquete</p>
    <p class="package-capacity">{{ trans_choice('1 persona incluida|:count personas incluidas', $paquete['personas_incluidas']) }}</p>

    @if (! $ventasWeb)
        <p class="cart-status">Ventas web no disponibles para esta salida.</p>
    @else
        <form wire:submit="agregar" class="package-order"
            wire:key="cantidad-{{ $paquete['id'] }}-{{ (int) collect($carrito)->sum('personas') }}-{{ (int) $cuposDisponibles }}">
            <label for="cantidad-paquetes">Cantidad de paquetes</label>
            <div class="package-stepper">
                <button type="button" aria-label="Reducir cantidad" x-on:click="$wire.$set('cantidad', Math.max(1, Number($wire.cantidad) - 1), false)" x-bind:disabled="Number($wire.cantidad) <= 1">−</button>
                <input id="cantidad-paquetes" type="number" min="1" max="99" step="1" required wire:model="cantidad">
                <button type="button" aria-label="Aumentar cantidad" x-on:click="$wire.$set('cantidad', Math.min(99, Number($wire.cantidad) + 1), false)" x-bind:disabled="Number($wire.cantidad) >= 99">+</button>
            </div>
            @error('cantidad')
                <p role="alert">{{ $message }}</p>
            @enderror
            <button type="submit" class="home-button package-add" wire:loading.attr="disabled"
                x-bind:disabled="Number($wire.cantidad) * {{ (int) $paquete['personas_incluidas'] }} + {{ (int) collect($carrito)->sum('personas') }} > {{ (int) $cuposDisponibles }}">Añadir a mi selección</button>
        </form>

        <p class="cart-status" role="status">{{ session('carrito_mensaje') }}</p>
        @if ($carrito)
            <section class="cart-group" aria-label="Paquetes seleccionados">
                <h3>Tu selección</h3>
                <ul>
                    @foreach ($carrito as $clave => $linea)
                        <x-programaciones.linea-seleccion :clave="$clave" :linea="$linea" />
                    @endforeach
                </ul>
                <div class="cart-total">
                    <span>Total de la salida</span>
                    <strong>USD {{ number_format($totalCentavos / 100, 2) }}</strong>
                </div>
                {{-- <button class="home-button" type="button" wire:click="continuar" wire:loading.attr="disabled">Continuar con los viajeros</button> --}}
            </section>
        @endif
        <small>{{ trans_choice('1 cupo disponible|:count cupos disponibles', (int) $cuposDisponibles) }}</small>
        <small>{{ trans_choice('1 cupo retenido|:count cupos retenidos', (int) collect($carrito)->sum('personas')) }}</small>
    @endif
</aside>
