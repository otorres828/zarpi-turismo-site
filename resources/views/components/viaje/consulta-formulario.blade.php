@props(['errorConsulta'])

<section class="mx-auto max-w-3xl rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

    <div class="flex items-start gap-4">

        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-[#0091FF]">
            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">
                travel_explore
            </span>
        </div>

        <div>
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-[#0091FF]">
                Mi reserva
            </p>

            <h1 class="mt-1 text-2xl font-black tracking-tight text-slate-950 sm:text-3xl">
                Consulta tu viaje
            </h1>

            <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500">
                Introduce el localizador de tu reserva para consultar los detalles de tu viaje.
                No necesitas iniciar sesión.
            </p>
        </div>

    </div>

    <form x-on:submit.prevent="consultar()" class="mt-7">

        <label
            for="localizador-reserva"
            class="mb-2 block text-sm font-bold text-slate-800"
        >
            Localizador de reserva
        </label>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">

            <div class="relative w-full sm:max-w-md">

                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">
                        confirmation_number
                    </span>
                </span>

                <input
                    id="localizador-reserva"
                    type="text"
                    x-model="$wire.codigoReferencia"
                    x-on:input.capture="$event.target.value = $event.target.value.toUpperCase()"
                    x-bind:disabled="consultando"
                    maxlength="255"
                    required
                    autocomplete="off"
                    autocapitalize="characters"
                    spellcheck="false"
                    placeholder="WEB-FWSFARJIVO"
                    class="h-12 w-full rounded-xl border border-slate-200 bg-slate-50 pl-11 pr-4 text-sm font-bold uppercase tracking-wide text-slate-900 transition placeholder:font-medium placeholder:text-slate-400 focus:border-[#0091FF] focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-100 disabled:cursor-not-allowed disabled:opacity-60"
                >

            </div>

            <button
                type="submit"
                x-bind:disabled="consultando || espera > 0"
                class="boton-naranja inline-flex h-12 shrink-0 items-center justify-center gap-2 rounded-xl px-6 font-bold text-white shadow-sm transition disabled:cursor-not-allowed disabled:opacity-50"
            >

                <span
                    x-show="!consultando"
                    class="material-symbols-outlined text-[19px]"
                    aria-hidden="true"
                >
                    search
                </span>

                <span
                    x-show="consultando"
                    x-cloak
                    class="material-symbols-outlined animate-spin text-[19px]"
                    aria-hidden="true"
                >
                    progress_activity
                </span>

                <span x-text="consultando ? 'Consultando…' : 'Consultar viaje'">
                    Consultar viaje
                </span>

            </button>

        </div>

        <div class="mt-2">

            @error('codigoReferencia')
                <p role="alert" class="flex items-center gap-1.5 text-sm font-medium text-red-600">
                    <span class="material-symbols-outlined text-[17px]">
                        error
                    </span>
                    {{ $message }}
                </p>
            @enderror

            <p
                x-show="errorLocal"
                x-text="errorLocal"
                x-cloak
                role="alert"
                class="flex items-center gap-1.5 text-sm font-medium text-red-600"
            ></p>

            <p
                x-show="!errorLocal"
                class="flex items-center gap-1.5 text-xs text-slate-400"
            >
                <span class="material-symbols-outlined text-[15px]">
                    info
                </span>

                Encontrarás el localizador en la confirmación de tu compra.
            </p>

        </div>

        <p
            x-show="espera > 0"
            x-cloak
            role="status"
            class="mt-2 text-xs font-medium text-slate-500"
            x-text="'Podrás reintentar en ' + espera + ' segundos.'"
        ></p>

    </form>

    @if ($errorConsulta)

        <div
            x-show="!consultando"
            role="alert"
            class="mt-5 flex items-start gap-3 rounded-2xl border border-red-100 bg-red-50 p-4"
        >

            <span class="material-symbols-outlined mt-0.5 text-[20px] text-red-600">
                error
            </span>

            <div>
                <p class="text-sm font-bold text-red-800">
                    No pudimos consultar la reserva
                </p>

                <p class="mt-1 text-sm text-red-700">
                    {{ $errorConsulta }}
                </p>
            </div>

        </div>

    @endif

</section>