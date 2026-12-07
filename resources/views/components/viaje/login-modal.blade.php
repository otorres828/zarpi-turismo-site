@props(['tarifaId' => null, 'continuarReserva' => false])

<dialog
    x-data
    x-ref="dialogoLogin"
    wire:ignore.self
    x-effect="if ($wire.mostrarLogin && !$el.open) $el.showModal(); else if (!$wire.mostrarLogin && $el.open) $el.close()"
    x-on:cancel.prevent="$el.close(); $wire.$set('mostrarLogin', false)"
    x-on:click="if ($event.target === $el) { $el.close(); $wire.$set('mostrarLogin', false) }"
    class="login-viaje-modal fixed inset-0 m-auto max-h-[90dvh] w-[calc(100%-32px)] max-w-md overflow-y-auto rounded-2xl border border-slate-200 bg-white p-6 text-[#091C3B] shadow-2xl backdrop:bg-[#091C3B]/60 sm:p-8"
    aria-labelledby="login-viaje-titulo"
>

    <div class="mb-5 flex items-start justify-between gap-4">

        <div>

            <h2 id="login-viaje-titulo" class="text-xl font-extrabold">Debes iniciar sesión</h2>
            <p class="mt-2 text-sm text-slate-500">Autentícate para continuar con tu viaje.</p>

        </div>

        <button type="button" x-on:click.stop="$refs.dialogoLogin.click()" aria-label="Cerrar" class="rounded-lg p-1 hover:bg-slate-100"><span class="material-symbols-outlined" aria-hidden="true">close</span></button>

    </div>

    <livewire:auth.login-modal
        :tarifa-id="$tarifaId"
        :continuar-reserva="$continuarReserva"
        :key="'login-viaje-'.$tarifaId"
    />

</dialog>
