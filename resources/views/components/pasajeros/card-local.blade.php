{{-- Ficha de un viajero guardado en la cuenta. --}}

<div class="mb-3 flex items-center gap-3 rounded-xl border border-slate-100 bg-slate-50/50 px-3 py-2">

    <div class="flex min-w-0 flex-1 items-center gap-3 py-2">

        <span class="material-symbols-outlined shrink-0 text-[#0b64aa]" aria-hidden="true">person</span>

        <div class="min-w-0">

            <p class="break-words text-sm font-semibold" x-text="viajero.nombre + ' ' + viajero.apellido"></p>
            <p class="mt-1 text-xs text-slate-500" x-text="descripcionViajero(viajero)"></p>

        </div>

    </div>

    <button type="button" x-on:click="abrirModal(viajero.id)" x-bind:disabled="procesando"
        x-bind:aria-label="'Editar a ' + viajero.nombre + ' ' + viajero.apellido"
        class="flex min-h-11 shrink-0 items-center gap-1.5 rounded-lg px-2 text-xs font-semibold text-[#0091FF] hover:bg-[#0091FF]/10">
        <span class="hidden sm:inline">Editar</span>
        <span class="material-symbols-outlined text-lg" aria-hidden="true">edit_square</span>
    </button>

</div>
