{{-- LÍNEA DE SELECCIÓN — Cantidad, importe y acción para quitar este paquete. --}}
@props(['clave', 'linea', 'cambio'])

<li class="cart-line" wire:key="carrito-{{ $clave }}">

    <div class="cart-line-package">

        <strong>{{ $linea['paquete'] }}</strong>

        <div class="cart-line-unit">

            <span>{{ $linea['cantidad'] }} ×</span>

            <x-programaciones.precio
                :usd="bcdiv($linea['precio_centavos'], 100, 2)"
                :$cambio
            />

        </div>

    </div>

    <x-programaciones.precio
        :usd="bcdiv($linea['cantidad'] * $linea['precio_centavos'], 100, 2)"
        :$cambio
        class="cart-line-subtotal"
    />

    <button
        type="button"
        class="cart-remove"
        wire:click="quitar('{{ $clave }}')"
        wire:loading.attr="disabled"
        aria-label="Quitar {{ $linea['paquete'] }} de {{ $linea['salida'] }}"
        title="Quitar {{ $linea['paquete'] }}"
    >
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 7h16M9 7V4h6v3M6.5 7l1 13h9l1-13M10 10.5v6M14 10.5v6"/>
        </svg>
    </button>

</li>
