@props(['cuentas', 'monto'])

<div x-data="pagoCuentas(@js($cuentas))" x-on:reportar-pago.window="reportar()" x-cloak>

    <div x-show="metodos.length > 1" role="group" aria-label="Método de pago" class="flex border-b border-slate-200">

        <template x-for="tipo in metodos" :key="tipo">
            <button type="button" x-on:click="cambiarMetodo(tipo)" x-bind:disabled="continuando" x-bind:aria-pressed="metodo === tipo" x-bind:class="metodo === tipo ? 'border-[#0091FF] bg-blue-50/30 text-[#0091FF]' : 'border-transparent text-slate-500'" class="flex flex-1 flex-col items-center gap-2 border-b-2 px-3 py-5 text-xs font-bold uppercase tracking-wide focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#0091FF]">
                <span class="material-symbols-outlined text-2xl" aria-hidden="true" x-text="tipo === 1 ? 'smartphone' : 'account_balance'"></span>
                <span x-text="tipo === 1 ? 'Pago móvil' : 'Transferencia'"></span>
            </button>
        </template>

    </div>

    <h3 x-show="metodos.length === 1" class="flex flex-col items-center gap-2 border-b-2 border-[#0091FF] px-5 py-5 text-xs font-bold uppercase tracking-wide text-[#0091FF]">
        <span class="material-symbols-outlined text-2xl" aria-hidden="true" x-text="metodo === 1 ? 'smartphone' : 'account_balance'"></span>
        <span x-text="metodo === 1 ? 'Pago móvil' : 'Transferencia'"></span>
    </h3>

    <div class="p-5 sm:p-6">

        <p x-show="errores.pago" x-text="errores.pago" role="alert" class="mb-3 text-sm text-red-600"></p>
        <p x-show="errores.metodo_pago_id" x-text="errores.metodo_pago_id" role="alert" class="mb-3 text-sm text-red-600"></p>
        @error('metodo_pago_id')<p role="alert" class="mb-3 text-sm text-red-600">{{ $message }}</p>@enderror

        <h2 class="text-lg font-bold" x-text="metodo === 1 ? 'Transferencia Pago Móvil' : 'Transferencia bancaria'"></h2>
        <p class="mb-5 mt-3 text-sm leading-relaxed text-slate-500">Por favor realiza la transferencia a los siguientes datos:</p>

        <div x-show="cuentasMetodo.length > 1" role="group" aria-label="Cuenta para pagar" class="mb-5 grid gap-3 sm:grid-cols-2">

            <template x-for="opcion in cuentasMetodo" :key="opcion.id">
                <button type="button" x-on:click="seleccionarCuenta(opcion.id)" x-bind:disabled="continuando" x-bind:aria-pressed="cuentaId === Number(opcion.id)" x-bind:class="cuentaId === Number(opcion.id) ? 'border-[#0091FF] bg-blue-50' : 'border-slate-200'" class="rounded-xl border-2 p-4 text-left focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#0091FF]">
                    <span class="flex items-center justify-between gap-2 font-bold"><span x-text="opcion.banco"></span><span x-show="cuentaId === Number(opcion.id)" aria-label="Seleccionada">✓</span></span>
                    <span class="mt-1 block break-words text-xs text-slate-500" x-text="opcion.nombre_titular"></span>
                </button>
            </template>

        </div>

        <template x-if="cuenta">
            <div>

                <dl class="grid gap-3 sm:grid-cols-2">

                    <template x-for="campo in campos(@js((string) $monto))" :key="cuentaId + campo.etiqueta">
                        <div x-data="copiarDatoPago" class="flex min-w-0 items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-slate-50/70 p-4">

                            <div class="min-w-0">

                                <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500" x-text="campo.etiqueta"></dt>
                                <dd x-ref="dato" class="mt-2 break-words text-sm font-bold" x-bind:class="campo.monto ? 'text-[#0091FF]' : ''" x-text="campo.valor"></dd>

                            </div>

                            <button type="button" x-on:click="copiar()" x-bind:aria-label="'Copiar ' + campo.etiqueta" class="shrink-0 rounded-lg p-2 text-[#0091FF] focus-visible:outline focus-visible:outline-2">
                                <span class="material-symbols-outlined text-lg" aria-hidden="true" x-text="copiado ? 'check' : 'content_copy'"></span>
                                <span class="sr-only" aria-live="polite" x-text="copiado ? 'Copiado' : fallo ? 'No se pudo copiar. Selecciona el dato manualmente.' : ''"></span>
                            </button>

                        </div>
                    </template>

                </dl>

                <div class="mt-6 grid gap-4 border-t border-slate-200 pt-6 sm:grid-cols-2">

                    <div>

                        <label for="fecha-pago" class="mb-2 block text-sm font-bold">Fecha de pago</label>
                        <x-form.date-input
                            id="fecha-pago"
                            local-model="fechaPago"
                            x-bind:min="fechaMinima"
                            x-bind:max="fechaActual"
                            x-bind:disabled="continuando"
                            class="w-full min-w-0 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-[#0091FF] focus:outline-none"
                        />
                        <p x-show="errores.fecha_pago" x-text="errores.fecha_pago" role="alert" class="mt-2 text-xs text-red-600"></p>
                        @error('fecha_pago')<p role="alert" class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror

                    </div>

                    <div>

                        <label for="referencia-pago" class="mb-2 block text-sm font-bold">Referencia de pago</label>
                        <input id="referencia-pago" type="text" x-model="referencia" x-bind:disabled="continuando" maxlength="255" autocomplete="off" placeholder="Escribe la referencia" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-[#0091FF] focus:outline-none">
                        <p x-show="errores.referencia_pago" x-text="errores.referencia_pago" role="alert" class="mt-2 text-xs text-red-600"></p>
                        @error('referencia_pago')<p role="alert" class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror

                    </div>

                </div>

            </div>
        </template>

        <p x-show="!cuenta" role="status" class="rounded-xl bg-slate-50 p-5 text-sm text-slate-500">No hay cuentas disponibles para pagar esta reserva. Intenta consultar nuevamente más tarde.</p>

    </div>

</div>
