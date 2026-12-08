{{-- Selección de viajeros guardados para el paso de pasajeros del checkout. --}}
@props(['viajeros', 'seleccionados', 'sinCupos'])

<section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
    <h2 class="text-lg font-bold">Agregar pasajeros</h2>
    <p class="mb-4 mt-1 text-sm text-slate-500">Marca quiénes viajan en esta reserva.</p>

    @forelse ($viajeros as $viajero)
        @php($seleccionado = isset($seleccionados[$viajero['id']]))
        <button type="button" wire:key="viajero-reserva-{{ $viajero['id'] }}"
            wire:click="{{ $seleccionado ? 'removerPasajero' : 'agregarPasajero' }}({{ $viajero['id'] }})"
            wire:loading.attr="disabled" wire:target="agregarPasajero,removerPasajero"
            aria-pressed="{{ $seleccionado ? 'true' : 'false' }}" @disabled($sinCupos && ! $seleccionado)
            class="mb-2 flex w-full items-center gap-3 rounded-xl border border-slate-200 px-3 py-3 text-left text-sm font-semibold hover:bg-slate-50 disabled:opacity-50">
            <span class="material-symbols-outlined text-primary" aria-hidden="true">{{ $seleccionado ? 'check_box' : 'check_box_outline_blank' }}</span>
            {{ $viajero['nombre'] }} {{ $viajero['apellido'] }}
        </button>
    @empty
        <p class="text-sm text-slate-600">Aún no tienes viajeros guardados.</p>
    @endforelse

    <a href="{{ route('mis-viajeros.index') }}" target="_blank" rel="noopener"
        class="mt-3 inline-flex min-h-11 items-center gap-2 font-semibold text-primary">
        Mis viajeros <span class="material-symbols-outlined text-lg" aria-hidden="true">open_in_new</span>
    </a>
</section>
