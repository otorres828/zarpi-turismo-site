{{--
    BUSCADOR DE VIAJES — Rodando
    Consulta el modelo Terminal y conserva las selecciones de origen y destino por ID.

    Componentes utilizados:
    - <x-home.terminal-origen />: Búsqueda y selección del origen.
    - <x-home.terminal-destino />: Búsqueda y selección de sus destinos.
    - <x-form.date-input />: Fecha de salida con calendario en español.
    - <x-layout.loader.fullpage />: Indicador durante las solicitudes Livewire.
--}}

<div class="rounded-2xl bg-white p-6 shadow-md shadow-slate-200/60">

    <form wire:submit="search" class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">

        <x-home.terminal-origen :options="$origenOptions" />

        <x-home.terminal-destino
            :options="$destinoOptions"
            :disabled="$origenTerminalId === null"
        />

        <div>

            <label for="date-{{ $this->getId() }}" class="block text-sm font-semibold mb-2">
                Fecha de salida
            </label>

            <div class="home-input-wrap">

                <span class="home-field-icon material-symbols-outlined" aria-hidden="true">
                    calendar_month
                </span>

                <x-form.date-input
                    id="date-{{ $this->getId() }}" 
                    wire:model="fecha" 
                    min="{{ today()->toDateString() }}" 
                    class="w-full h-12 rounded-xl border border-slate-200 px-4"
                />

            </div>

            @error('fecha')
                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
            @enderror

        </div>

        <div class="flex items-end">

            <button type="submit" wire:loading.attr="disabled" @disabled($origenTerminalId === null || $destinoTerminalId === null) class="boton-naranja flex h-12 w-full items-center justify-center rounded-xl px-4 text-sm font-semibold text-white disabled:opacity-50 disabled:cursor-not-allowed">
                
                <span class="home-field-icon material-symbols-outlined" aria-hidden="true">
                    search
                </span>
                
                Buscar pasajes

            </button>

        </div>

    </form>

    @error('service')
        <p class="mt-3 text-sm text-slate-600" role="status">{{ $message }}</p>
    @enderror

    <x-layout.loader.fullpage
        wire:loading.delay
        wire:target="search"
    />

</div>
