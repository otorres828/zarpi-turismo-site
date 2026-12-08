{{-- Importe en dólares y su equivalente al cambio registrado al comprar. --}}
@props(['valor', 'cambio'])
<span class="comprobante-importe">
    USD {{ number_format($valor, 2) }}
    @if ($cambio !== null)
        <small>Bs {{ number_format(bcmul((string) $valor, $cambio, 2), 2, ',', '.') }}</small>
    @endif
</span>
