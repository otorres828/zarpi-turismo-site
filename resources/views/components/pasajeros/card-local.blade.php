{{-- Ficha de un viajero con controles de selección durante la reserva. --}}
@props(['enReserva' => true])

<div
    class="mb-3 flex items-center gap-3 rounded-xl border px-3 py-2 transition" x-bind:class="$wire.seleccionados.includes(viajero.id) ? 'border-[#0091FF] bg-[#0091FF]/5 ring-1 ring-[#0091FF]/10' : 'border-slate-100 bg-slate-50/50'">

    @if ($enReserva)
        <label class="flex min-w-0 flex-1 items-center gap-3 py-2">

            <input type="checkbox" x-bind:checked="$wire.seleccionados.includes(viajero.id)" x-on:change="$store.loader.show(); try { await $wire.seleccionarPasajero(viajero.id); } catch (error) { $store.loader.hide(); throw error; } finally { if ($wire.viajeroProcesando === null) $store.loader.hide(); }" x-bind:disabled="$wire.viajeroProcesando !== null || ($wire.cuposDisponibles !== null && $wire.cuposDisponibles <= 0 && !$wire.seleccionados.includes(viajero.id))" class="size-5 shrink-0 rounded border-slate-300 accent-primary">

            <span class="min-w-0">
                <span class="block break-words text-sm font-semibold" x-text="viajero.nombre + ' ' + viajero.apellido"></span>
                <span class="mt-1 block text-xs text-slate-500" x-text="descripcionViajero(viajero)"></span>
            </span>

        </label>

    @else
        <div class="flex min-w-0 flex-1 items-center gap-3 py-2">
            <span class="material-symbols-outlined shrink-0 text-[#0b64aa]" aria-hidden="true">person</span>
            <div class="min-w-0">
                <p class="break-words text-sm font-semibold" x-text="viajero.nombre + ' ' + viajero.apellido"></p>
                <p class="mt-1 text-xs text-slate-500" x-text="descripcionViajero(viajero)"></p>
            </div>
        </div>
    @endif

    <button type="button" x-show="!$wire.seleccionados.includes(viajero.id)" x-on:click="abrirModal(viajero.id)" x-bind:disabled="procesando || $wire.viajeroProcesando !== null" x-bind:aria-label="'Editar a ' + viajero.nombre + ' ' + viajero.apellido" class="flex min-h-11 shrink-0 items-center gap-1.5 rounded-lg px-2 text-xs font-semibold text-[#0091FF] hover:bg-[#0091FF]/10">
        <span class="hidden sm:inline">Editar</span><span class="material-symbols-outlined text-lg" aria-hidden="true">edit_square</span>
    </button>

</div>
