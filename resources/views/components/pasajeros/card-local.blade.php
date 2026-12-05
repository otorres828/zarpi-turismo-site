<div x-data="{ conAsiento: Boolean($wire.asientosInfantes[viajero.id] ?? false) }" x-init="$watch('$wire.asientosInfantes[viajero.id]', valor => { if (valor !== undefined) conAsiento = Boolean(valor) })" class="mb-3 flex items-center gap-3 rounded-xl border px-3 py-2 transition" x-bind:class="$wire.seleccionados.includes(viajero.id) ? 'border-[#0091FF] bg-[#0091FF]/5 ring-1 ring-[#0091FF]/10' : 'border-slate-100 bg-slate-50/50'">

    <label class="flex min-w-0 flex-1 items-center gap-3 py-2">

        <input type="checkbox" x-bind:checked="$wire.seleccionados.includes(viajero.id)" x-on:change="$store.loader.show(); try { await $wire.seleccionarPasajero(viajero.id, conAsiento); } catch (error) { $store.loader.hide(); throw error; } finally { if ($wire.viajeroProcesando === null) $store.loader.hide(); }" x-bind:disabled="$wire.viajeroProcesando !== null || ($wire.cuposDisponibles !== null && $wire.cuposDisponibles <= 0 && !$wire.seleccionados.includes(viajero.id))" class="size-5 shrink-0 rounded border-slate-300 accent-primary">

        <span class="min-w-0">
            <span class="block break-words text-sm font-semibold" x-text="viajero.nombre + ' ' + viajero.apellido"></span>
            <span class="mt-1 block text-xs text-slate-500" x-text="descripcionViajero(viajero)"></span>
        </span>

    </label>

    <span
        x-show="viajero.tipo === 'infante' && $wire.seleccionados.includes(viajero.id)"
        class="shrink-0 rounded-full bg-[#0091FF]/10 px-2.5 py-1 text-xs font-semibold text-[#0091FF]"
        x-text="($wire.pasajerosReserva.find(pasajero => Number(pasajero.viajero_id) === viajero.id)?.con_asiento ?? conAsiento) ? 'Con asiento' : 'Sin asiento'"
    ></span>

    <label x-show="viajero.tipo === 'infante' && !$wire.seleccionados.includes(viajero.id)" class="text-xs text-slate-500">
        Asiento
        <select
            x-model.boolean="conAsiento"
            x-bind:disabled="$wire.viajeroProcesando !== null"
            class="mt-1 block rounded-lg border border-slate-200 text-xs"
        >
            <option value="false">Sin asiento</option>
            <option value="true">Con asiento</option>
        </select>
    </label>

    <button type="button" x-show="!$wire.seleccionados.includes(viajero.id)" x-on:click="abrirModal(viajero.id)" x-bind:disabled="procesando || $wire.viajeroProcesando !== null" x-bind:aria-label="'Editar a ' + viajero.nombre + ' ' + viajero.apellido" class="flex min-h-11 shrink-0 items-center gap-1.5 rounded-lg px-2 text-xs font-semibold text-[#0091FF] hover:bg-[#0091FF]/10">
        <span class="hidden sm:inline">Editar</span><span class="material-symbols-outlined text-lg" aria-hidden="true">edit_square</span>
    </button>

</div>
