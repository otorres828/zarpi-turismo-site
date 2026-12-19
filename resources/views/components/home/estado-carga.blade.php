{{-- Error de consulta de la API y acción para volver a cargar el Home. --}}
@props(['mensaje' => ''])

@if ($mensaje)

    <div class="home-container home-load-error" role="alert">

        <span class="material-symbols-outlined" aria-hidden="true">cloud_off</span>
        <p>{{ $mensaje }}</p>

        <button class="home-button home-button-small" type="button" wire:click="reintentar" wire:loading.attr="disabled" wire:target="reintentar">
            <span wire:loading.remove wire:target="reintentar">Volver a intentar</span>
            <span wire:loading wire:target="reintentar">Cargando…</span>
        </button>

    </div>

@endif
