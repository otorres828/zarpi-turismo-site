@props(['options' => []])

<div
    class="relative"
    x-data="{ open: false }"
    x-on:origen-options.window="open = $wire.origenTerminalId === null"
    x-on:click.outside="open = false"
    x-on:keydown.escape.prevent="open = false; $refs.input.focus()"
>

    <label for="origen-{{ $this->getId() }}" class="block text-sm font-semibold mb-2">Origen</label>

    <div class="home-input-wrap">

        <span class="home-field-icon material-symbols-outlined" aria-hidden="true">location_on</span>
        <input
            id="origen-{{ $this->getId() }}"
            x-ref="input"
            wire:model="origen"
            wire:input.debounce.400ms="buscarTerminalOrigen"
            x-on:input="open = false"
            x-on:focus="open = $wire.origenTerminalId === null"
            x-on:keydown.arrow-down.prevent="if (open) $refs.options.querySelector('button')?.focus()"
            placeholder="¿Desde dónde viajas?"
            autocomplete="off"
            maxlength="100"
            aria-controls="origen-options-{{ $this->getId() }}"
            x-bind:aria-expanded="open && $wire.origenTerminalId === null"
            class="w-full h-12 rounded-xl border border-slate-200 px-4 disabled:opacity-50"
        >

    </div>

    <div
        id="origen-options-{{ $this->getId() }}"
        x-ref="options"
        x-show="open && $wire.origenTerminalId === null"
        x-cloak
        class="absolute z-30 mt-2 w-full rounded-xl border border-slate-200 bg-white p-1 shadow-lg"
    >

        <p wire:loading wire:target="buscarTerminalOrigen" class="px-3 py-2 text-xs text-slate-500" role="status">Buscando terminales…</p>

        <div wire:loading.remove wire:target="buscarTerminalOrigen">

            @forelse ($options as $terminal)
                <button
                    type="button"
                    wire:key="origen-terminal-{{ $terminal['id'] }}"
                    wire:click="selectTerminalOrigen({{ $terminal['id'] }})"
                    x-on:click="open = false"
                    x-on:keydown.arrow-down.prevent="$el.nextElementSibling?.focus()"
                    x-on:keydown.arrow-up.prevent="if ($el.previousElementSibling) $el.previousElementSibling.focus(); else $refs.input.focus()"
                    class="block w-full rounded-lg px-3 py-3 text-left text-sm text-slate-800 hover:bg-sky-50 focus:bg-sky-50 focus:outline-none"
                >
                    <span class="block font-semibold">{{ $terminal['nombre'] }}</span>
                    <span class="block mt-1 text-xs text-slate-500">{{ $terminal['estado']['nombre'] }}</span>
                </button>
            @empty
                <p class="px-3 py-2 text-xs text-slate-500">{{ mb_strlen(trim($this->origen)) < 2 ? 'Escribe de donde saldras.' : 'No hay orígenes para mostrar.' }}</p>
            @endforelse

        </div>

    </div>

    @error('origenTerminalId')
        <p class="mt-2 text-xs text-red-600" role="alert">{{ $message }}</p>
    @enderror

</div>
