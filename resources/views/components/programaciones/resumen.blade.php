{{-- SELECCIÓN DE LA SALIDA — Precio, cantidad y resumen para continuar con los viajeros. --}}
@props(['agencia', 'programacionId', 'paquete', 'carrito', 'totalCentavos'])

<aside id="seleccion" class="program-cart" aria-labelledby="titulo-seleccion">
    <h2 id="titulo-seleccion">{{ $paquete['nombre'] }}</h2>
    <p class="package-rate"><strong>USD {{ number_format($paquete['precio'], 2) }}</strong> por paquete</p>
    <p class="package-capacity">{{ trans_choice('1 persona incluida|:count personas incluidas', $paquete['personas_incluidas']) }}</p>

    <form wire:submit="agregar" class="package-order">
        <label for="cantidad-paquetes">Cantidad de paquetes</label>
        <div class="package-stepper">
            <button type="button" aria-label="Reducir cantidad" x-on:click="$wire.$set('cantidad', Math.max(1, Number($wire.cantidad) - 1), false)" x-bind:disabled="Number($wire.cantidad) <= 1">−</button>
            <input id="cantidad-paquetes" type="number" min="1" max="99" step="1" required wire:model="cantidad">
            <button type="button" aria-label="Aumentar cantidad" x-on:click="$wire.$set('cantidad', Math.min(99, Number($wire.cantidad) + 1), false)" x-bind:disabled="Number($wire.cantidad) >= 99">+</button>
        </div>
        @error('cantidad')
            <p role="alert">{{ $message }}</p>
        @enderror
        <button type="submit" class="home-button package-add" wire:loading.attr="disabled">Añadir a mi selección</button>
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
            <a class="home-button" href="{{ route('programaciones.viajeros', ['agencia' => $agencia, 'programacion_id' => $programacionId]) }}" wire:navigate>Continuar con los viajeros</a>
        </section>
    @endif
    <small>La selección se guarda en tu sesión.</small>
</aside>
