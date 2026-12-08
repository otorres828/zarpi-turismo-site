{{-- Modal compartido para registrar, editar o quitar a un viajero. --}}
@props(['persona' => 'pasajero'])

<dialog
    x-ref="modalPasajero"
    data-persona="{{ $persona }}"
    wire:ignore.self
    x-bind:class="{ 'cerrando': cerrandoModal }"
    x-on:cancel.prevent="cerrarFormulario()"
    x-on:click="if ($event.target === $el) { const bounds = $el.getBoundingClientRect(); if ($event.clientX < bounds.left || $event.clientX > bounds.right || $event.clientY < bounds.top || $event.clientY > bounds.bottom) cerrarFormulario() }"
    aria-labelledby="passenger-modal-title"
    aria-describedby="passenger-modal-description"
    class="passenger-dialog m-auto max-h-[90dvh] w-[calc(100%-2rem)] max-w-lg overflow-y-auto rounded-2xl border-0 bg-white p-0 text-slate-800 shadow-2xl backdrop:bg-slate-950/50 backdrop:backdrop-blur-sm dark:bg-background-dark dark:text-slate-200"
>
    <div class="p-6 sm:p-8">

        <div class="mb-6 flex items-start justify-between gap-3">

            <div>

                <h2 id="passenger-modal-title" tabindex="-1" autofocus class="text-xl font-bold sm:text-2xl">
                    <span x-text="indiceEdicion === null ? 'Agregar {{ $persona }}' : 'Editar {{ $persona }}'"></span>
                </h2>

                <p id="passenger-modal-description" class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                    Escribe los datos como aparecen en su documento.
                </p>

            </div>

            <button
                type="button"
                x-on:click="cerrarFormulario()"
                aria-label="Cerrar formulario"
                class="-mr-2 -mt-2 flex size-10 shrink-0 items-center justify-center rounded-full text-slate-400 hover:bg-slate-100 hover:text-slate-800 dark:hover:bg-white/10 dark:hover:text-white"
            >
                <span class="material-symbols-outlined" aria-hidden="true">close</span>
            </button>

        </div>

        <form x-ref="form" x-on:submit.prevent="preGuardar" class="space-y-5" novalidate>

            <div class="grid gap-4 sm:grid-cols-2">

                <div>

                    <label for="passenger-nombre" class="mb-1.5 block text-sm font-semibold">
                        Nombre <span class="text-primary">*</span>
                    </label>

                    <input
                        id="passenger-nombre"
                        name="nombre"
                        autocomplete="given-name"
                        x-model="formularioLocal.nombre"
                        maxlength="120"
                        placeholder="Nombre"
                        aria-required="true"
                        aria-invalid="{{ $errors->has('formulario.nombre') ? 'true' : 'false' }}"
                        aria-describedby="passenger-nombre-error"
                        class="passenger-input"
                    >

                    <div id="validacion-nombre" wire:ignore class="mt-1 text-xs text-red-600"></div>
                    <p id="passenger-nombre-error" class="mt-1 text-sm text-red-600 dark:text-red-400">
                        @error('formulario.nombre')
                            {{ $message }}
                        @enderror
                    </p>

                </div>

                <div>

                    <label for="passenger-apellido" class="mb-1.5 block text-sm font-semibold">
                        Apellido <span class="text-primary">*</span>
                    </label>

                    <input
                        id="passenger-apellido"
                        name="apellido"
                        autocomplete="family-name"
                        x-model="formularioLocal.apellido"
                        maxlength="120"
                        placeholder="Apellido"
                        aria-required="true"
                        aria-invalid="{{ $errors->has('formulario.apellido') ? 'true' : 'false' }}"
                        aria-describedby="passenger-apellido-error"
                        class="passenger-input"
                    >

                    <div id="validacion-apellido" wire:ignore class="mt-1 text-xs text-red-600"></div>
                    <p id="passenger-apellido-error" class="mt-1 text-sm text-red-600 dark:text-red-400">
                        @error('formulario.apellido')
                            {{ $message }}
                        @enderror
                    </p>

                </div>

            </div>

            <div
                class="grid gap-4"
            >

                <div>
    
                    <label for="passenger-tipo" class="mb-1.5 block text-sm font-semibold">
                        Tipo de pasajero
                    </label>
    
                    <select
                        id="passenger-tipo"
                        name="tipo"
                        x-model="formularioLocal.tipo"
                        x-on:change="formularioLocal.tipoDocumento = formularioLocal.tipo === 'adulto' ? '1' : ''"
                        class="passenger-input"
                    >
                        <option value="adulto">Adulto</option>
                        <option value="nino">Niño (5-17)</option>
                        <option value="infante">Infante (0-4)</option>
                    </select>
    
                    @error('formulario.tipo')
                        <p role="alert" class="mt-1 text-sm text-red-600 dark:text-red-400">
                            {{ $message }}
                        </p>
                    @enderror
    
                </div>



            </div>

            <div>

                <label for="passenger-fechaNacimiento" class="mb-1.5 block text-sm font-semibold">
                    Fecha de nacimiento <span class="text-primary">*</span>
                </label>

                <x-form.date-input
                    id="passenger-fechaNacimiento"
                    name="fechaNacimiento"
                    local-model="formularioLocal.fechaNacimiento"
                    max="{{ today()->toDateString() }}"
                    aria-required="true"
                    aria-invalid="{{ $errors->has('formulario.fechaNacimiento') ? 'true' : 'false' }}"
                    aria-describedby="passenger-fechaNacimiento-error"
                    class="passenger-input"
                />

                <div class="calendario-modal" data-calendario-modal wire:ignore></div>
                <div id="validacion-fechaNacimiento" wire:ignore class="mt-1 text-xs text-red-600"></div>
                    <p id="passenger-fechaNacimiento-error" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    @error('formulario.fechaNacimiento')
                        {{ $message }}
                    @enderror
                </p>

                    <p x-show="formularioLocal.tipo !== 'adulto'" class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                        Los menores deben viajar acompañados por un adulto.
                    </p>

            </div>

            <fieldset>
                <legend class="mb-1.5 text-sm font-semibold">
                    Documento de identidad
                        <span x-show="formularioLocal.tipo === 'adulto'" class="text-primary">*</span>
                        <span x-show="formularioLocal.tipo !== 'adulto'">(opcional)</span>
                </legend>

                <div class="flex gap-2">

                    <label for="passenger-document-tipo" class="sr-only">
                        Tipo de documento
                    </label>

                    <select
                        id="passenger-document-tipo"
                        name="tipoDocumento"
                        x-model="formularioLocal.tipoDocumento"
                        class="passenger-input w-28 shrink-0"
                    >
                            <option value="" x-bind:disabled="formularioLocal.tipo === 'adulto'" x-bind:hidden="formularioLocal.tipo === 'adulto'">Sin documento</option>
                        <option value="1">V-</option>
                        <option value="2">E-</option>
                        <option value="3">P-</option>
                        <option value="4">Otro</option>
                    </select>

                    <label for="passenger-document" class="sr-only">
                        Número de documento
                    </label>

                    <input
                        id="passenger-document"
                        name="documento"
                        x-model="formularioLocal.documento"
                        maxlength="50"
                        placeholder="Número de documento"
                        x-bind:aria-required="formularioLocal.tipo === 'adulto' ? 'true' : 'false'"
                        aria-invalid="{{ $errors->has('formulario.documento') ? 'true' : 'false' }}"
                        aria-describedby="passenger-document-error"
                        class="passenger-input min-w-0 flex-1"
                    >

                </div>

                <div id="validacion-documento" wire:ignore class="mt-1 text-xs text-red-600"></div>
                    <p id="passenger-document-error" class="mt-1 text-sm text-red-600 dark:text-red-400">
                    @error('formulario.documento')
                        {{ $message }}
                    @enderror
                </p>

                @error('formulario.tipoDocumento')
                    <p role="alert" class="mt-1 text-sm text-red-600 dark:text-red-400">
                        {{ $message }}
                    </p>
                @enderror

                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                    V: venezolano · E: extranjero · P: pasaporte
                </p>

            </fieldset>

            <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 pt-5 dark:border-slate-700">

                <button
                    type="submit"
                    x-bind:disabled="procesando || cerrandoModal"
                    wire:loading.attr="disabled"
                    class="min-h-11 rounded-lg boton-naranja px-5 py-3 text-sm font-bold text-white disabled:opacity-50"
                >
                    <span x-text="indiceEdicion === null ? 'Agregar {{ $persona }}' : 'Guardar cambios'"></span>
                </button>

                

                    <button
                        type="button"
                        x-show="indiceEdicion !== null" x-on:click="confirmarEliminar(indiceEdicion)"
                        x-bind:disabled="procesando || cerrandoModal"
                        wire:loading.attr="disabled"
                        class="flex min-h-11 items-center gap-1.5 rounded-lg px-2 text-sm font-medium text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950"
                    >
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">
                            delete
                        </span>

                        Eliminar {{ $persona }}
                    </button>



                    <button
                        type="button"
                        x-show="indiceEdicion === null" x-on:click="cerrarFormulario()"
                        class="min-h-11 rounded-lg px-3 text-sm font-semibold text-slate-500 hover:bg-slate-100 dark:hover:bg-white/5"
                    >
                        Cancelar
                    </button>



            </div>

        </form>

    </div>
</dialog>
