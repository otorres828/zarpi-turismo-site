@props(['pasajero', 'seleccionado', 'procesando' => false, 'sinCupos' => false])

<div
    wire:key="passenger-{{ $pasajero['id'] }}"
    class="mb-3 flex items-center gap-3 rounded-xl border px-3 py-2 transition {{ $seleccionado ? 'border-[#0091FF] bg-[#0091FF]/5 ring-1 ring-[#0091FF]/10' : 'border-slate-100 bg-slate-50/50 hover:bg-slate-50 dark:hover:bg-white/5' }}"
>

    <label class="flex min-w-0 flex-1 cursor-pointer items-center gap-3 py-2">

        <input
            type="checkbox"
            wire:click="seleccionarPasajero({{ $pasajero['id'] }})"
            @checked($seleccionado)
            @disabled($procesando || $sinCupos)
            wire:loading.attr="disabled"
            class="size-5 shrink-0 cursor-pointer rounded border-slate-300 accent-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-40"
        >

        <span class="min-w-0">

            <span class="block break-words text-sm font-semibold">
                {{ $pasajero['nombre'] }} {{ $pasajero['apellido'] }}
            </span>

            <span class="mt-1 block text-xs text-slate-500 dark:text-slate-400">

                @if ($pasajero['tipo'] === 'nino')

                    Niño

                    <span class="mx-1" aria-hidden="true">·</span>

                    Nacimiento: {{ $pasajero['fechaNacimiento'] }}

                @elseif ($pasajero['tipo'] === 'infante')

                    Infante

                    <span class="mx-1" aria-hidden="true">·</span>

                    Nacimiento: {{ $pasajero['fechaNacimiento'] }}

                @else

                    Adulto

                    @if ($pasajero['documento'])

                        <span class="mx-1" aria-hidden="true">·</span>

                        @switch((int) $pasajero['tipoDocumento'])
                            @case(1)
                                V-
                                @break

                            @case(2)
                                E-
                                @break

                            @case(3)
                                P-
                                @break

                            @case(4)
                                Otro -
                                @break
                        @endswitch

                        {{ $pasajero['documento'] }}

                    @endif

                @endif

            </span>

        </span>

    </label>

    @if ($pasajero['tipo'] === 'infante' && !$seleccionado)
        <label class="text-xs text-slate-500">
            Asiento
            <select wire:model.boolean="asientosInfantes.{{ $pasajero['id'] }}" @disabled($seleccionado || $procesando) class="mt-1 block rounded-lg border border-slate-200 text-xs">
                <option value="0">Sin asiento</option>
                <option value="1">Con asiento</option>
            </select>
        </label>
    @endif

    <button
        type="button"
        x-on:click="abrirModal({{ $pasajero['id'] }})"
        wire:loading.attr="disabled"
        @disabled($procesando)
        aria-label="Editar a {{ $pasajero['nombre'] }} {{ $pasajero['apellido'] }}"
        class="flex min-h-11 shrink-0 items-center gap-1.5 rounded-lg px-2 text-xs font-semibold text-primary hover:bg-primary/10 disabled:opacity-50"
    >
        <span class="hidden sm:inline">
            Editar
        </span>

        <span
            class="material-symbols-outlined text-lg"
            aria-hidden="true"
        >
            edit_square
        </span>
    </button>

</div>
