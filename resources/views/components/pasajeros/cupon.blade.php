@props(['identificador' => 'reserva-cupon'])

@if (($this->reserva['cupon'] ?? null) === null)

<div x-data="{ abierto: false, procesando: false }" class="mt-5 border-t border-slate-100 pt-4">

    <button type="button" x-on:click="abierto = !abierto" x-bind:aria-expanded="abierto" aria-controls="{{ $identificador }}-panel" class="flex w-full items-center justify-between gap-2 text-sm font-semibold text-[#0091FF]">
        <span class="flex items-center gap-2"><span class="material-symbols-outlined text-lg" aria-hidden="true">sell</span>¿Tienes un cupón?</span>
        <span class="material-symbols-outlined text-lg transition-transform" x-bind:class="abierto ? 'rotate-180' : ''" aria-hidden="true">expand_more</span>
    </button>

    <div id="{{ $identificador }}-panel" x-show="abierto" x-cloak x-transition.opacity.duration.150ms class="mt-3">

    <label for="{{ $identificador }}" class="sr-only">Código del cupón</label>

    <div class="flex items-center gap-2">

        <input
            id="{{ $identificador }}"
            type="text"
            x-model="$wire.codigoCupon"
            @input.capture="$event.target.value = $event.target.value.toUpperCase().replace(/\s/g, '')"
            autocapitalize="characters"
            spellcheck="false"
            maxlength="255"
            autocomplete="off"
            placeholder="Escribe el código"
            class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm uppercase placeholder:normal-case focus:border-[#0091FF] focus:outline-none"
        >

        <button
            type="button"
            x-on:click="if (procesando) return; procesando = true; $store.loader.show(); try { await $wire.aplicarCupon(); } finally { procesando = false; $store.loader.hide(); }"
            x-bind:disabled="procesando"
            wire:loading.attr="disabled"
            wire:target="aplicarCupon,removerCupon"
            aria-describedby="{{ $identificador }}-estado"
            class="boton-naranja shrink-0 rounded-xl px-4 py-3 text-sm font-bold text-white disabled:cursor-not-allowed disabled:opacity-50"
        >
            Aplicar cupón
        </button>

    </div>

    @error('codigoCupon')

        <p id="{{ $identificador }}-estado" class="mt-2 text-xs text-red-600" role="alert">{{ $message }}</p>

    @enderror



    </div>

</div>

@endif
