{{-- Importe en dólares y su equivalente al cambio registrado al comprar. --}}
@props(['valor', 'cambio', 'enLinea' => false])
<span class="comprobante-importe">
    <span class="importe-moneda">{{ $enLinea ? '$' : 'USD ' }}{{ number_format($valor, 2) }}</span>

    @if ($cambio !== null)

        @php($bolivares = number_format(bcmul((string) $valor, $cambio, 2), 2, ',', '.'))

        @if ($enLinea)

            / <span class="importe-moneda">Bs. {{ $bolivares }}</span>

        @else

            <small>Bs {{ $bolivares }}</small>

        @endif

    @endif

</span>
