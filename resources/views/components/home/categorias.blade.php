{{-- CATEGORÍAS — Filtra las programaciones locales por tipo de experiencia. --}}
@props(['categorias' => []])

<section id="destinos" class="home-categories" aria-label="Explorar por categoría">

    <div class="home-container">

        <div class="home-categories-heading">

            <div>

                <p class="home-eyebrow">UN VIAJE PARA CADA FORMA DE SER</p>
                <h2>¿Qué te mueve?</h2>

            </div>

            <p>Elige tu plan. Nosotros ponemos la inspiración.</p>

        </div>

        <div class="home-category-list" role="group" aria-label="Tipo de experiencia">

            <button type="button" class="home-category" :class="{ 'is-active': categoria === '' }" :aria-pressed="categoria === ''" @click="seleccionarCategoria('')">
                <span aria-hidden="true">✦</span> Todas
            </button>
            @foreach ($categorias as $categoria)
                <button type="button" class="home-category" :class="{ 'is-active': categoria === @js($categoria['id']) }" :aria-pressed="categoria === @js($categoria['id'])" @click="seleccionarCategoria(@js($categoria['id']))">
                    <span class="material-symbols-outlined" aria-hidden="true">{{ $categoria['icono'] }}</span>
                    {{ $categoria['nombre'] }}
                </button>
            @endforeach

        </div>

    </div>

</section>
