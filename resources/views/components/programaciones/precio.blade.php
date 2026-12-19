{{-- PRECIO EN DÓLARES Y SU EQUIVALENTE AL CAMBIO VIGENTE DE LA AGENCIA. --}}
@use('App\Support\ConversorMoneda')
@props(['usd', 'cambio'])

@php($bolivares = ConversorMoneda::aBolivares($usd, $cambio))

<span {{ $attributes->class('program-price') }}>
    <span class="program-price-usd">USD {{ number_format((float) $usd, 2, '.', ',') }}</span>

    @if ($bolivares !== null)

        <span class="program-price-bs">Bs. {{ number_format((float) $bolivares, 2, ',', '.') }}</span>

    @endif

</span>
