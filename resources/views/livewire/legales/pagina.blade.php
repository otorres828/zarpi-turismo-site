{{--
    INFORMACIÓN PÚBLICA Y LEGAL
    Muestra el documento de Zarpi o de la agencia según el dominio de entrada.
--}}
@section('title', $titulo)
@push('styles')
    @vite('resources/css/legales.css')
@endpush

<div class="zarpi-home">

    <main class="legal-page">

        <article>

            <a class="legal-back" href="{{ route('home') }}" wire:navigate>← Volver al inicio</a>
            <h1>{{ $titulo }}</h1>

            @if (filled($contenido))

                <div class="legal-copy">{!! $contenido !!}</div>

            @elseif ($esDocumentoAgencia)

                <p>Este documento aún no está disponible. Contacta con la agencia para solicitar una copia.</p>

            @else

                <p>No pudimos cargar este documento. Intenta de nuevo o solicita una copia a <a href="mailto:contacto@zarpitravel.com">contacto@zarpitravel.com</a>.</p>

            @endif

        </article>

    </main>

</div>
