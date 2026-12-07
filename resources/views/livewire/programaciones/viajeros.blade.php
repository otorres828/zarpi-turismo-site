{{-- VIAJEROS DE LA SALIDA — Registro de los nombres por paquete en el catálogo de muestra. --}}
@push('styles')
    @vite('resources/css/programacion-detalle.css')
@endpush
@section('title', 'Viajeros de la salida | Zarpi Travel')

<div class="zarpi-home">
    <x-home.header />
    <main class="home-program-detail">
        <div class="home-container">
            <nav class="program-nav" aria-label="Ruta de navegación">
                <a href="{{ route('programaciones.show', ['agencia' => $agencia, 'programacion_id' => $programacionId]) }}" wire:navigate>← Volver a los paquetes</a>
            </nav>

            @if ($lineas)
                <h1>Viajeros de {{ head($lineas)['salida'] }}</h1>
                <p>Los nombres se guardan en esta sesión, sin apartar cupos.</p>

                <form class="program-travelers" wire:submit="guardar">
                    @foreach ($lineas as $id => $linea)
                        <fieldset>
                            <legend>{{ $linea['paquete'] }} · {{ trans_choice('1 viajero|:count viajeros', $linea['personas']) }}</legend>
                            @for ($i = 0; $i < $linea['personas']; $i++)
                                <label>
                                    Nombre completo del viajero {{ $i + 1 }}
                                    <input type="text" wire:model="nombres.{{ $id }}.{{ $i }}" maxlength="150" required>
                                </label>
                                @error("nombres.$id.$i")
                                    <p role="alert">{{ $message }}</p>
                                @enderror
                            @endfor
                        </fieldset>
                    @endforeach

                    <button class="home-button" type="submit" wire:loading.attr="disabled">Guardar viajeros</button>
                    <p role="status">{{ session('viajeros_guardados') }}</p>
                </form>
            @endif
        </div>
    </main>
    <x-home.footer />
</div>
