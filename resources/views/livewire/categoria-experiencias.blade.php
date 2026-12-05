{{-- CATEGORÍA — Página de resultados independiente; no filtra el Home general. --}}
@section('title', $categoriaActual['nombre'].' | Zarpi Travel')

<div class="zarpi-home" x-data="homeTurismo">

    <x-home.header />

    <main>

        <section class="home-category-page-heading">

            <div class="home-container">

                <a class="home-text-link" href="{{ route('home') }}#categorias" wire:navigate>← Todas las categorías</a>
                <p class="home-eyebrow">DESCUBRE ALGO NUEVO</p>
                <h1><span class="material-symbols-outlined" aria-hidden="true">{{ $categoriaActual['icono'] }}</span>{{ $categoriaActual['nombre'] }}</h1>
                <p>Próximas experiencias de tipo {{ mb_strtolower($categoriaActual['nombre']) }} para inspirar tu siguiente viaje.</p>

            </div>

        </section>

        <x-home.programaciones :programaciones="$programaciones" />

    </main>

    <x-home.footer />

</div>

@include('components.home.filtro-script')
