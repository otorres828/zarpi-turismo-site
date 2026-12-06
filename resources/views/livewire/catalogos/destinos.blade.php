@push('styles')
    @vite('resources/css/destinos.css')
@endpush
@section('title', 'Destinos | Zarpi Travel')
<div class="zarpi-home">
    <x-home.header />
    <main class="home-catalog-page home-destinations-page">
        <div class="home-container">
            <header class="home-catalog-heading">
                <p class="home-eyebrow">VENEZUELA TE ESPERA</p>
                <h1>Un destino para cada aventura.</h1>
                <p>Explora paisajes únicos, encuentra tu próximo lugar favorito y descubre las salidas disponibles.</p>
                <span class="home-catalog-count">{{ $totalDestinos }} destinos para descubrir</span>
            </header>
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
                    <p class="home-empty">Pronto añadiremos nuevos destinos para descubrir.</p>
                @endforelse
            </div>
        </div>
    </main>
    <x-home.footer />
</div>
