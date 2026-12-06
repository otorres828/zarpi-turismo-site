{{--
    DETALLE DE PROGRAMACIÓN — ZARPI TRAVEL
    Organiza el encabezado de la salida, las pestañas de paquetes y el resumen de la selección.
    Los componentes de programaciones presentan la oferta dentro de la navegación general del sitio.
--}}
@push('styles')
    @vite('resources/css/programacion-detalle.css')
@endpush
@section('title', $programacion['nombre'].' | Zarpi Travel')

<div class="zarpi-home">
    <x-home.header />
    <main
        class="home-program-detail"
        x-data="{
            activo: 0,
            banners: @js(array_column($programacion['paquetes'], 'imagen_banner_url')),
            duraciones: @js(array_column($programacion['paquetes'], 'duracion'))
        }"
    >
        <div class="home-container">
            <nav class="program-nav" aria-label="Ruta de navegación">
                <a href="{{ route('resultados') }}" wire:navigate>← Volver a próximas salidas</a>
                <a href="#carrito">Carrito ({{ array_sum(array_column($carrito, 'cantidad')) }})</a>
            </nav>

            <x-programaciones.encabezado :programacion="$programacion" />

            <div class="program-columns">
                <x-programaciones.pestanas-paquetes
                    :slug="$slug"
                    :paquetes="$programacion['paquetes']"
                    :duracion="$programacion['duracion']"
                />

                <x-programaciones.resumen :carrito="$carrito" :total-centavos="$totalCentavos" />
            </div>
        </div>
    </main>

    <x-home.footer />
</div>