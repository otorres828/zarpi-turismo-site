@push('styles')
    @vite('resources/css/destinos.css')
@endpush
@section('title', 'Destinos | Zarpi Travel')

<div class="zarpi-home">

    <main class="home-catalog-page home-destinations-page">

        <div class="home-container">

            <header class="home-catalog-heading">

                <p class="home-eyebrow">VENEZUELA TE ESPERA</p>
                <h1>Un destino para cada aventura.</h1>
                <p>Explora paisajes únicos, encuentra tu próximo lugar favorito y descubre las salidas disponibles.</p>

            </header>

            <div id="explorar-por-estado" class="home-catalog-state-filter">

                <label for="catalogo-estado-destino">
                    Explorar por estado

                    <select id="catalogo-estado-destino" wire:model.live.change="estado">
                        <option value="">Todos los estados</option>

                        @if ($estado !== '' && ! in_array($estado, $estados, true))

                            <option value="{{ $estado }}">{{ $estado }}</option>

                        @endif

                        @foreach ($estados as $opcion)

                            <option value="{{ $opcion }}">{{ $opcion }}</option>

                        @endforeach

                    </select>

                </label>

                <span class="home-catalog-count" aria-live="polite">
                    {{ $totalDestinos }} {{ $totalDestinos === 1 ? 'destino' : 'destinos' }}
                </span>

            </div>

            <div class="home-catalog-destinations-grid">

                @forelse ($destinos as $destino)

                    <a class="home-destination home-catalog-destination" href="{{ route('resultados', ['destino' => $destino['id']]) }}" wire:navigate aria-label="Ver próximas salidas a {{ $destino['nombre'] }}">
                        <img src="{{ $destino['imagen_url'] }}" alt="Paisaje de {{ $destino['nombre'] }}, {{ $destino['estado'] }}" width="800" height="800" loading="lazy">
                        <span class="home-region">{{ $destino['estado'] }}</span>

                        <div class="home-destination-caption">

                            <p>{{ $destino['agencia'] }}</p>
                            <h2>{{ $destino['nombre'] }}</h2>
                            <span>Ver próximas salidas <span aria-hidden="true">→</span></span>

                        </div>

                    </a>

                @empty

                    <p class="home-empty">{{ $estado !== '' ? 'No hay destinos publicados en este estado.' : 'Pronto añadiremos nuevos destinos para descubrir.' }}</p>

                @endforelse

            </div>

        </div>

    </main>

</div>
