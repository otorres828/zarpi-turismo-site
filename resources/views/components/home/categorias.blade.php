{{-- CATEGORÍAS — Accesos directos a las experiencias de cada tipo. --}}
@props(['categorias' => []])

<section id="categorias" class="home-categories" aria-label="Explorar por categoría">

    <div class="home-container">

        <div class="home-categories-heading">

            <div>
                <h2>¿Qué te mueve?</h2>

            </div>

            <p>Elige tu plan. Nosotros ponemos la inspiración.</p>

        </div>

        <nav class="home-category-list" aria-label="Categorías de experiencias">

            @foreach ($categorias as $categoria)
                <a class="home-category" href="{{ route('experiencias.resultados', ['tipo' => 'programaciones', 'categoriasSeleccionadas' => [$categoria['id']]]) }}" wire:navigate>
                    <span class="material-symbols-outlined" aria-hidden="true">{{ $categoria['icono'] }}</span>
                    {{ $categoria['nombre'] }}
                </a>
            @endforeach

        </nav>

    </div>

</section>
