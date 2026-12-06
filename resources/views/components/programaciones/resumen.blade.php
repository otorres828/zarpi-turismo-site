{{-- RESUMEN DE LA SALIDA — Paquetes seleccionados y total para el paso de viajeros. --}}
@props(['slug', 'carrito', 'totalCentavos'])

<aside id="seleccion" class="program-cart" aria-labelledby="titulo-seleccion">
    <h2 id="titulo-seleccion">Tu selección</h2>
    <p class="cart-status" role="status">{{ session('carrito_mensaje') }}</p>

    @if ($carrito)
        <div class="cart-group">
            <ul>
                @foreach ($carrito as $clave => $linea)
                    <x-programaciones.linea-seleccion :clave="$clave" :linea="$linea" />
                @endforeach
            </ul>
        </div>
        <div class="cart-total">
            <span>Total</span>
            <strong>USD {{ number_format($totalCentavos / 100, 2) }}</strong>
        </div>
        <a class="home-button" href="{{ route('programaciones.viajeros', $slug) }}" wire:navigate>Continuar con los viajeros</a>
        <small>Catálogo de muestra. La selección se guarda en esta sesión.</small>
    @else
        <p>Elige los paquetes y la cantidad que necesitas para esta salida.</p>
    @endif
</aside>
