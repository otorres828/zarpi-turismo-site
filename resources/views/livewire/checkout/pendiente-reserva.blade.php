{{--
    Confirmación de reporte pendiente, consumida desde la sesión del usuario.
    Componentes utilizados:
    - <x-pago.pendiente />: Localizador copiable y contacto de la empresa.
--}}
@section('title', 'Pago pendiente de verificación')

<main class="home-container py-6 font-display text-[#091C3B] sm:py-10">

    @if ($pago)
        <x-pago.pendiente
            :pago="$pago"
            :whatsapp="$whatsappEmpresa"
        />
    @endif

</main>

@include('components.pago.script-copiar')
