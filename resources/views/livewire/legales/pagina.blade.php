{{--
    INFORMACIÓN INSTITUCIONAL DE ZARPI TRAVEL
    Muestra el documento publicado por el administrador dentro de la navegación general.
--}}
@section('title', $titulo)
@push('styles')
    @vite('resources/css/legales.css')
@endpush

<div class="zarpi-home">
    <x-home.header />
    <main class="legal-page">
        <article>
            <a class="legal-back" href="{{ route('home') }}" wire:navigate>← Volver al inicio</a>
            <h1>{{ $titulo }}</h1>
            @if (filled($contenido))
                <div class="legal-copy">{!! $contenido !!}</div>
            @else
                <p>No pudimos cargar este documento. Intenta de nuevo o solicita una copia a <a href="mailto:contacto@zarpitravel.com">contacto@zarpitravel.com</a>.</p>
            @endif
        </article>
    </main>
    <x-home.footer />
</div>
