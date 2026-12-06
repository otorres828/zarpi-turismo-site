@push('styles')
    @vite('resources/css/agencias.css')
@endpush
@section('title', 'Agencias | Zarpi Travel')
<div class="zarpi-home">
    <x-home.header />
    <main class="home-catalog-page home-agencies-page">
        <div class="home-container">
            <header class="home-catalog-heading">
                <p class="home-eyebrow">VIAJA CON QUIEN CONOCE EL DESTINO</p>
                <h1>Agencias que crean grandes experiencias.</h1>
                <p>Conoce a las agencias aliadas y encuentra sus próximas salidas por Venezuela.</p>
                <span class="home-catalog-count">{{ $totalAgencias }} agencias aliadas</span>
            </header>
            <div class="home-catalog-agencies-grid">
                @forelse ($agencias as $agencia)
                    <a class="home-catalog-agency-card" href="{{ route('resultados', ['agencia' => $agencia['id']]) }}" wire:navigate aria-label="Ver próximas salidas de {{ $agencia['nombre'] }}">
                        <span class="home-catalog-agency-logo">
                            @if ($agencia['logo_url'] ?? null)
                                <img src="{{ $agencia['logo_url'] }}" alt="Logo de {{ $agencia['nombre'] }}" width="310" height="100" loading="lazy">
                            @else
                                <span class="material-symbols-outlined" aria-hidden="true">storefront</span>
                            @endif
                        </span>
                        <span class="home-catalog-agency-label">AGENCIA DE TURISMO</span>
                        <span class="home-catalog-agency-name">{{ $agencia['nombre'] }}</span>
                        <span class="home-catalog-agency-link">Ver próximas salidas <span aria-hidden="true">→</span></span>
                    </a>
                @empty
                    <p class="home-empty">Pronto encontrarás aquí nuestras agencias aliadas.</p>
                @endforelse
            </div>
        </div>
    </main>
    <x-home.footer />
</div>
