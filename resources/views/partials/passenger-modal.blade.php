<dialog x-data x-effect="if ($wire.modalOpen && !$el.open) { $el.showModal() } else if (!$wire.modalOpen && $el.open) { $el.close() }"
    x-on:cancel.prevent="$wire.closePassengerModal()"
    x-on:click="if ($event.target === $el) { const bounds = $el.getBoundingClientRect(); if ($event.clientX < bounds.left || $event.clientX > bounds.right || $event.clientY < bounds.top || $event.clientY > bounds.bottom) $wire.closePassengerModal() }"
    aria-labelledby="passenger-modal-title" aria-describedby="passenger-modal-description"
    class="passenger-dialog m-auto max-h-[90dvh] w-[calc(100%-2rem)] max-w-lg overflow-y-auto rounded-2xl border-0 bg-white p-0 text-slate-800 shadow-2xl backdrop:bg-slate-950/50 backdrop:backdrop-blur-sm dark:bg-background-dark dark:text-slate-200">

    <div class="p-6 sm:p-8">

        <div class="mb-6 flex items-start justify-between gap-3">

            <div>

                <h2 id="passenger-modal-title" class="text-xl font-bold sm:text-2xl">{{ $editingIndex === null ? 'Agregar pasajero' : 'Editar pasajero' }}</h2>
                <p id="passenger-modal-description" class="mt-2 text-sm text-slate-500 dark:text-slate-400">Escribe los datos como aparecen en su documento.</p>

            </div>

            <button type="button" wire:click="closePassengerModal" aria-label="Cerrar formulario" class="-mr-2 -mt-2 flex size-10 shrink-0 items-center justify-center rounded-full text-slate-400 hover:bg-slate-100 hover:text-slate-800 dark:hover:bg-white/10 dark:hover:text-white"><span class="material-symbols-outlined" aria-hidden="true">close</span></button>

        </div>

        <form wire:submit="savePassenger" class="space-y-5" novalidate>

            <div>

                <label for="passenger-name" class="mb-1.5 block text-sm font-semibold">Nombre completo <span class="text-primary">*</span></label>

                <input id="passenger-name" autofocus autocomplete="name" wire:model="draft.name" maxlength="120" placeholder="Nombre y apellidos del pasajero" aria-required="true" aria-invalid="{{ $errors->has('draft.name') ? 'true' : 'false' }}" aria-describedby="passenger-name-error" class="passenger-input">

                <p id="passenger-name-error" class="mt-1 text-sm text-red-600 dark:text-red-400">@error('draft.name'){{ $message }}@enderror</p>

            </div>

            <div>

                <label for="passenger-type" class="mb-1.5 block text-sm font-semibold">Tipo de pasajero</label>

                <select id="passenger-type" wire:model.live="draft.type" class="passenger-input"><option value="adulto">Adulto</option><option value="nino">Niño</option></select>

                @error('draft.type')<p role="alert" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror

            </div>

            @if(($draft['type'] ?? 'adulto') === 'nino')

                <div wire:key="child-fields">

                    <label for="passenger-birthdate" class="mb-1.5 block text-sm font-semibold">Fecha de nacimiento <span class="text-primary">*</span></label>

                    <input id="passenger-birthdate" type="date" wire:model="draft.birthdate" max="{{ today()->toDateString() }}" aria-required="true" aria-invalid="{{ $errors->has('draft.birthdate') ? 'true' : 'false' }}" aria-describedby="passenger-birthdate-error" class="passenger-input">

                    <p id="passenger-birthdate-error" class="mt-1 text-sm text-red-600 dark:text-red-400">@error('draft.birthdate'){{ $message }}@enderror</p>
                    <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Los niños deben viajar acompañados por un adulto.</p>

                </div>

            @else

                <fieldset wire:key="adult-fields">

                    <legend class="mb-1.5 text-sm font-semibold">Documento de identidad <span class="text-primary">*</span></legend>

                    <div class="flex gap-2">

                        <label for="passenger-document-type" class="sr-only">Tipo de documento</label>

                        <select id="passenger-document-type" wire:model="draft.docPrefix" class="passenger-input w-24 shrink-0"><option value="V-">V-</option><option value="E-">E-</option><option value="P-">P-</option></select>

                        <label for="passenger-document" class="sr-only">Número de documento</label>

                        <input id="passenger-document" wire:model="draft.docNumber" maxlength="20" placeholder="Número de documento" aria-required="true" aria-invalid="{{ $errors->has('draft.docNumber') ? 'true' : 'false' }}" aria-describedby="passenger-document-error" class="passenger-input min-w-0 flex-1">

                    </div>

                    <p id="passenger-document-error" class="mt-1 text-sm text-red-600 dark:text-red-400">@error('draft.docNumber'){{ $message }}@enderror</p>

                    @error('draft.docPrefix')<p role="alert" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror

                    <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">V: venezolano · E: extranjero · P: pasaporte</p>

                </fieldset>

            @endif

            <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 pt-5 dark:border-slate-700">

                <button type="submit" wire:loading.attr="disabled" class="min-h-11 rounded-lg bg-primary px-5 py-3 text-sm font-bold text-white hover:bg-primary/90 disabled:opacity-50">{{ $editingIndex === null ? 'Agregar pasajero' : 'Guardar cambios' }}</button>

                @if($editingIndex !== null)

                    <button type="button" wire:click="removePassenger({{ $editingIndex }})" wire:confirm="¿Eliminar este pasajero de la lista?" wire:loading.attr="disabled" class="flex min-h-11 items-center gap-1.5 rounded-lg px-2 text-sm font-medium text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950"><span class="material-symbols-outlined text-lg" aria-hidden="true">delete</span>Eliminar pasajero</button>

                @else

                    <button type="button" wire:click="closePassengerModal" class="min-h-11 rounded-lg px-3 text-sm font-semibold text-slate-500 hover:bg-slate-100 dark:hover:bg-white/5">Cancelar</button>

                @endif

            </div>

        </form>

    </div>

</dialog>
