{{-- Historial privado de reservas del viajero, filtrado por estado. --}}

<x-perfil.pagina titulo="Mis reservas">

    <x-perfil.filtro-estado
        :estados="$estados"
        :activo="$estadoActivo"
    />

    @if ($reservas->isNotEmpty())

        <ul class="reservas-lista">

            @foreach ($reservas as $reserva)

                <li wire:key="reserva-{{ $reserva->id }}">

                    <x-perfil.fila-reserva :reserva="$reserva" />

                </li>

            @endforeach

        </ul>

    @else

        <section class="viajero-panel reservas-vacio">

            <span class="material-symbols-outlined" aria-hidden="true">
                confirmation_number
            </span>

            @if ($estadoActivo !== '')

                <h2>No tienes reservas con este estado</h2>

                <button type="button" class="viajero-back" wire:click="$set('estado', '')">Ver todas mis reservas</button>

            @else

                <h2>Aún no tienes reservas</h2>
                <p>Cuando reserves una salida, podrás consultar aquí sus fechas, paquetes y estado.</p>
                <a class="home-button" href="{{ route('resultados') }}" wire:navigate>Explorar salidas</a>

            @endif

        </section>

    @endif

    <x-paginacion
        :pagina-actual="$reservas->currentPage()"
        :total-paginas="$reservas->lastPage()"
        ruta="mis-reservas.index"
        etiqueta="Paginación de mis reservas"
        :parametro="$reservas->getPageName()"
        :filtros="$estadoActivo === '' ? [] : ['estado' => $estadoActivo]"
    />

</x-perfil.pagina>
