{{--
    Agenda privada de viajeros de la cuenta.
    - <x-pasajeros.card-local />: Ficha de cada viajero.
    - <x-pasajeros.modal />: Formulario para agregar o editar un viajero.
--}}

<x-perfil.pagina
    titulo="Mis viajeros"
    seccion="viajeros"
>

    <div x-data="misViajeros(@js($viajeros))">

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

            <p role="status" x-text="mensaje" class="mb-3 text-sm font-semibold text-slate-700 empty:hidden"></p>

            <div wire:ignore>

                <template x-for="viajero in viajerosLocales" x-bind:key="viajero.id">

                    <x-pasajeros.card-local />

                </template>

                <div x-show="viajerosLocales.length === 0" class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-5 py-8 text-center">

                    <span class="material-symbols-outlined text-4xl text-[#0091FF]" aria-hidden="true">group_add</span>
                    <p class="mt-3 font-semibold">Aún no tienes viajeros guardados</p>
                    <p class="mt-1 text-sm text-slate-500">Agrega los datos como aparecen en su documento.</p>

                </div>

            </div>

            <button type="button" x-on:click="abrirModal()"
                class="mt-4 flex min-h-11 w-full items-center justify-between rounded-lg px-2 font-bold text-[#0091FF] hover:bg-[#0091FF]/5">
                <span class="flex items-center gap-2">
                    <span class="material-symbols-outlined" aria-hidden="true">add_circle</span>
                    Agregar viajero
                </span>
                <span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>
            </button>

        </section>

        <x-pasajeros.modal />

    </div>

    @include('components.pasajeros.script-lista')
</x-perfil.pagina>
