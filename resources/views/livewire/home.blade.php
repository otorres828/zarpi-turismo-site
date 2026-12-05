{{--
    HOME PÚBLICO — Rodando
    --------------------------------------------------------------------------
    Presenta el buscador, destinos y el proceso de compra de pasajes.

    Componentes utilizados:
    - <x-home.header />: Marca y navegación.
    - <x-home.hero />: Presentación y búsqueda de viajes.
    - <x-home.agencies />: Espacio para agencias aliadas.
    - <x-home.destinations />: Inspiración para viajar.
    - <x-home.journey />: Pasos de la compra.
    - <x-home.footer />: Navegación institucional.
--}}

@section('title', 'Tu próximo destino empieza aquí')

<div class="rodando-home">

    <x-home.header />

    <main>

        <x-home.hero />

        <x-home.destinations />

        <x-home.journey />

        <x-home.agencies />

    </main>

    <x-home.footer />

</div>
