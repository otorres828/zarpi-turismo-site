{{-- CONSULTA DE VIAJE — Tarjeta de búsqueda por localizador. --}}
@props(['errorConsulta'])

<section class="mx-auto max-w-3xl rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

    <div class="flex items-start gap-3 sm:gap-4">

        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-[#0091FF]">

            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">travel_explore</span>

        </div>

        <div>

            <p class="text-xs font-bold uppercase tracking-[0.12em] text-[#0077D4]">Mi reserva</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight text-slate-950 sm:text-3xl">Consulta tu viaje</h1>
            <p class="mt-2 max-w-xl text-sm leading-6 text-slate-600">
                Introduce el localizador de tu reserva para consultar los detalles de tu viaje sin iniciar sesión.
            </p>

        </div>

    </div>

    <form wire:submit="consultar" class="mt-7">

        <label for="consulta-localizador" class="mb-2 block text-sm font-bold text-slate-800">Localizador de reserva</label>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">

            <div class="relative w-full sm:max-w-md">

                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">confirmation_number</span>
                </span>

                <input
                    id="consulta-localizador"
                    type="text"
                    wire:model="codigoReferencia"
                    wire:loading.attr="disabled"
                    wire:target="consultar"
                    autocomplete="off"
                    autocapitalize="characters"
                    spellcheck="false"
                    maxlength="255"
                    aria-describedby="{{ $errors->has('codigoReferencia') ? 'consulta-localizador-error' : 'consulta-localizador-ayuda' }}"
                    @error('codigoReferencia') aria-invalid="true" @enderror
                    class="h-12 w-full rounded-full border border-slate-200 bg-[#f5f7f9] pl-11 pr-4 text-sm font-bold uppercase tracking-wide text-slate-900 focus:border-[#0091FF] focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-100"
                    required
                >

            </div>

            <button
                type="submit"
                class="boton-naranja inline-flex h-12 shrink-0 items-center justify-center gap-2 rounded-full px-6 text-sm font-bold text-white shadow-sm transition disabled:cursor-wait disabled:opacity-70"
                wire:loading.attr="disabled"
                wire:target="consultar"
            >
                <span class="material-symbols-outlined text-[19px]" wire:loading.remove wire:target="consultar" aria-hidden="true">search</span>
                <span wire:loading.remove wire:target="consultar">Consultar viaje</span>
                <span class="material-symbols-outlined animate-spin text-[19px]" wire:loading wire:target="consultar" aria-hidden="true">progress_activity</span>
                <span wire:loading wire:target="consultar" role="status">Consultando…</span>
            </button>

        </div>

        @error('codigoReferencia')

            <p id="consulta-localizador-error" class="mt-2 flex items-center gap-1.5 text-sm font-medium text-red-700" role="alert">
                <span class="material-symbols-outlined text-[17px]" aria-hidden="true">error</span>
                {{ $message }}
            </p>

        @else

            <p id="consulta-localizador-ayuda" class="mt-2 flex items-center gap-1.5 text-xs text-slate-600">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">info</span>
                Encontrarás el localizador en la confirmación de tu compra.
            </p>

        @enderror

    </form>

    @if ($errorConsulta !== '')

        <p class="mt-5 flex items-start gap-3 rounded-2xl border border-red-100 bg-red-50 p-4 text-sm text-red-800" role="alert">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">error</span>
            {{ $errorConsulta }}
        </p>

    @endif

</section>
