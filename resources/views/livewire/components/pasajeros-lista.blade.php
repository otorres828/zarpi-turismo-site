{{--
    Listado de viajeros del usuario, selección para la reserva y formulario de identidad.
    Componentes utilizados:
    - <x-pasajeros.card-local />: Tarjeta renderizada desde el array local de Alpine.
    - <x-pasajeros.modal />: Formulario para agregar o editar viajeros.
--}}
<div
    x-data="pasajerosLista(@js($viajeros))"
    x-init="$watch('$wire.viajeroProcesando', valor => { if (valor === null) $nextTick(() => $store.loader.hide()) })"
    x-on:error.window="$store.loader.hide()"
>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

        <div class="mb-5 flex items-start justify-between gap-3">

            <div>
                <h2 class="text-lg font-bold">Agregar pasajeros</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Marca quiénes viajan en esta reserva.
                </p>
            </div>

            <span
                aria-live="polite"
                class="shrink-0 rounded-full bg-[#0091FF]/10 px-3 py-1.5 text-xs font-bold text-[#0091FF]"
            >
                {{ count($seleccionados) }} seleccionados
            </span>

        </div>

        <div wire:ignore>

            <template x-for="viajero in viajerosLocales" x-bind:key="viajero.id">
                <x-pasajeros.card-local />
            </template>

            <div x-show="viajerosLocales.length === 0" class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-5 py-8 text-center">

                <span class="material-symbols-outlined text-4xl text-[#0091FF]" aria-hidden="true">group_add</span>
                <p class="mt-3 font-semibold">Tu lista de pasajeros empieza aquí</p>
                <p class="mt-1 text-sm text-slate-500">Agrega los datos como aparecen en su documento.</p>

            </div>

        </div>

        <button
            type="button"
            x-on:click="abrirModal()"
            class="mt-4 flex min-h-11 w-full items-center justify-between rounded-lg px-2 font-bold text-[#0091FF] hover:bg-[#0091FF]/5 disabled:opacity-50"
        >
            <span class="flex items-center gap-2">

                <span
                    class="material-symbols-outlined"
                    aria-hidden="true"
                >
                    add_circle
                </span>

                <span x-text="viajerosLocales.length ? 'Agregar otro pasajero' : 'Agregar pasajero'"></span>

            </span>

            <span
                class="material-symbols-outlined"
                aria-hidden="true"
            >
                chevron_right
            </span>
        </button>

    </section>

    <x-pasajeros.modal />

</div>

@include('components.pasajeros.script-lista')
