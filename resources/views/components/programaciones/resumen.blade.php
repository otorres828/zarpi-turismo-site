{{--
    RESUMEN DE LA SELECCIÓN
    Agrupa los paquetes por salida y muestra el total de todas las unidades.
--}}
@props(['carrito', 'totalCentavos'])

<aside id="carrito" class="program-cart" aria-labelledby="titulo-carrito">
    <h2 id="titulo-carrito">Tu selección</h2>
    <p class="cart-status" role="status">{{ session('carrito_mensaje') }}</p>

    @forelse (collect($carrito)->groupBy('slug', preserveKeys: true) as $slug => $lineas)
        <section class="cart-group" wire:key="salida-{{ $slug }}">
            <h3>
                <a href="{{ route('programaciones.show', $slug) }}" wire:navigate>{{ $lineas->first()['salida'] }}</a>
            </h3>
            <ul>
                @foreach ($lineas as $clave => $linea)
                    <x-programaciones.linea-seleccion :clave="$clave" :linea="$linea" />
                @endforeach
            </ul>
        </section>
    @empty
        <p>Selecciona un paquete para añadirlo al carrito.</p>
    @endforelse

    @if ($carrito)
        <div class="cart-total">
            <span>Total</span>
            <strong>USD {{ number_format($totalCentavos / 100, 2) }}</strong>
        </div>
    @endif
    <small>Catálogo de muestra. Añadir paquetes no reserva cupos.</small>
</aside>
