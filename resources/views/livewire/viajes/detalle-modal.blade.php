{{-- Detalle local de resultados; la cotización viene en cotizar. El login conserva la tarifa elegida. --}}
<div x-data="detalleViaje">
    <div x-data="{ viaje: null, cotizacion: null, enlace: '', copiado: false, procesando: false,
        abrir(viaje) {
            this.viaje = viaje; this.cotizacion = viaje.cotizar; this.enlace = viaje.url_detalle; this.copiado = false;
            this.$refs.detalle.showModal();
        },
        async seleccionar(id) {
            if (this.procesando) return;
            this.procesando = true; this.$refs.detalle.close();
            try { await this.$wire.seleccionar(id); } finally { this.procesando = false; }
        },
        async compartir() {
            try { await navigator.clipboard.writeText(this.enlace); this.copiado = true; }
            catch { window.prompt('Copia el enlace del viaje', this.enlace); }
        },
        fecha(valor) { return new Date(valor).toLocaleString('es-VE', {dateStyle: 'short', timeStyle: 'short'}); }
    }" x-on:ver-detalle-viaje.window="abrir($event.detail.viaje)" x-on:seleccionar-viaje.window="seleccionar($event.detail.id)">

        <dialog x-ref="detalle" wire:ignore.self x-on:click="if ($event.target === $el) $el.close()" class="login-viaje-modal m-auto max-h-[92dvh] w-[calc(100%-24px)] max-w-5xl overflow-y-auto rounded-2xl bg-slate-50 p-4 text-[#091C3B] shadow-2xl backdrop:bg-[#091C3B]/60 sm:p-6" aria-labelledby="titulo-detalle-modal">
            <div class="mb-5 flex items-center justify-between gap-3">
                <h2 id="titulo-detalle-modal" class="text-xl font-bold">Detalle del viaje</h2>
                <button type="button" x-on:click="$refs.detalle.close()" class="flex size-10 items-center justify-center rounded-full bg-white" aria-label="Cerrar detalle"><span class="material-symbols-outlined">close</span></button>
            </div>

            <template x-for="tarifa in (cotizacion ? [viaje.tarifa_id] : [])" :key="tarifa">
                <div class="grid gap-5 lg:grid-cols-3">
                    <div class="space-y-5 lg:col-span-2">
                        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div class="flex items-center gap-4">

                                <template x-if="cotizacion.empresa.logo || viaje.logo">
                                    <img x-bind:src="cotizacion.empresa.logo || viaje.logo" x-bind:alt="cotizacion.empresa.nombre" width="56" height="56" class="size-14 shrink-0 rounded-xl object-contain" loading="lazy" decoding="async">
                                </template>

                                <div class="min-w-0">

                                    <h3 class="break-words font-bold" x-text="cotizacion.empresa.nombre"></h3>
                                    <p class="mt-1 text-sm text-slate-500" x-text="[cotizacion.transporte.tipo_asiento, cotizacion.transporte.modelo].filter(Boolean).join(' · ')"></p>

                                </div>

                            </div>
                            <h4 class="mb-3 mt-5 text-sm font-bold">Comodidades del transporte</h4>
                            <ul class="flex flex-wrap gap-2">
                                <template x-for="(amenidad, indice) in cotizacion.transporte.amenidades" :key="indice">
                                    <li class="rounded-lg bg-slate-50 px-3 py-2 text-sm text-slate-600" x-text="amenidad.nombre"></li>
                                </template>
                            </ul>
                            <p class="mt-5 border-t border-slate-100 pt-4 text-sm">Equipaje permitido: Maleta <strong>23kg + Bolso de mano</strong></p>
                        </section>

                        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <h3 class="mb-6 font-bold">Cronograma del viaje</h3>
                            <div class="space-y-6 border-l border-slate-200 pl-5">
                                <div>
                                    <p class="font-bold text-[#0091FF]" x-text="fecha(cotizacion.salida)"></p>
                                    <p class="mt-1 font-semibold" x-text="cotizacion.origen.nombre"></p>
                                    <p x-show="cotizacion.origen.direccion" class="mt-1 text-sm text-slate-500" x-text="cotizacion.origen.direccion"></p>
                                    <p class="text-xs text-slate-500">Salida</p>
                                </div>
                                <p class="text-xs text-slate-500" x-text="'Duración estimada: ' + viaje.duracion"></p>
                                <div>
                                    <p class="font-bold" x-text="fecha(cotizacion.llegada)"></p>
                                    <p class="mt-1 font-semibold" x-text="cotizacion.destino.nombre"></p>
                                    <p x-show="cotizacion.destino.direccion" class="mt-1 text-sm text-slate-500" x-text="cotizacion.destino.direccion"></p>
                                    <p class="text-xs text-slate-500">Llegada</p>
                                </div>
                            </div>
                        </section>

                    </div>
                    <div class="space-y-4">

                    <section class="h-fit rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="mb-5 text-lg font-bold">Resumen de pago</h3>
                        <dl class="space-y-4 text-sm">
                            <div class="grid grid-cols-[minmax(0,1fr)_auto_auto] items-baseline gap-3">
                                <dt>Pasaje</dt>
                                <dd class="font-semibold" x-text="cotizacion.precios.monto_pasajes.usd + ' USD'"></dd>
                                <dd class="text-xs text-slate-500" x-text="cotizacion.precios.monto_pasajes.bs + ' Bs'"></dd>
                            </div>
                            <div x-show="Number(cotizacion.precios.descuento_aplicado.usd) > 0" class="grid grid-cols-[minmax(0,1fr)_auto_auto] items-baseline gap-3">
                                <dt>Descuento</dt>
                                <dd class="font-semibold" x-text="cotizacion.precios.descuento_aplicado.usd + ' USD'"></dd>
                                <dd class="text-xs text-slate-500" x-text="cotizacion.precios.descuento_aplicado.bs + ' Bs'"></dd>
                            </div>
                            <div class="grid grid-cols-[minmax(0,1fr)_auto_auto] items-baseline gap-3">
                                <dt>Tasa de servicio</dt>
                                <dd class="font-semibold" x-text="cotizacion.precios.tasa_servicio.usd + ' USD'"></dd>
                                <dd class="text-xs text-slate-500" x-text="cotizacion.precios.tasa_servicio.bs + ' Bs'"></dd>
                            </div>
                            <div class="grid grid-cols-[minmax(0,1fr)_auto_auto] items-baseline gap-3 border-t border-slate-200 pt-4 font-bold">
                                <dt>Total</dt>
                                <dd class="text-[#0091FF]" x-text="cotizacion.precios.monto_total.usd + ' USD'"></dd>
                                <dd class="text-xs text-slate-500" x-text="cotizacion.precios.monto_total.bs + ' Bs'"></dd>
                            </div>
                        </dl>
                        <p class="mt-3 text-xs text-slate-500" x-text="'Tipo de cambio: ' + cotizacion.tipo_cambio.valor_usd + ' Bs por USD'"></p>
                        <p class="mt-5 text-sm font-semibold text-[#0091FF]" x-text="cotizacion.cupos_disponibles + ' cupos disponibles'"></p>
                        <button type="button" x-on:click="seleccionar(viaje.tarifa_id)" x-bind:disabled="procesando || cotizacion.cupos_disponibles < 1" class="boton-naranja mt-5 w-full rounded-xl px-5 py-3 font-bold text-white disabled:opacity-50">Seleccionar</button>
                        <button type="button" x-on:click="compartir()" class="mt-3 w-full rounded-xl border border-slate-200 px-5 py-3 font-semibold text-[#0091FF]" x-text="copiado ? 'Enlace copiado' : 'Compartir viaje'"></button>
                    </section>

                        <template x-if="Number.isInteger(Number(cotizacion.empresa.id)) && Number(cotizacion.empresa.id) > 0">
                            <a x-bind:href="@js(url('/politicas/empresa')).replace(/\/$/, '') + '/' + Number(cotizacion.empresa.id)" target="_blank" rel="noopener noreferrer" class="block rounded-lg px-2 text-center text-sm font-medium text-[#0091FF] underline underline-offset-4 focus-visible:outline focus-visible:outline-2">
                                Políticas de Embarque y Desembarque
                            </a>
                        </template>

                    </div>
                </div>
            </template>
            <p x-show="!cotizacion" class="py-6 text-sm text-slate-500">La cotización de este viaje no está disponible. Actualiza los resultados.</p>
        </dialog>

        @if ($tarifaId > 0)
            <x-viaje.login-modal :tarifa-id="$tarifaId" :continuar-reserva="true" />
        @endif

        <x-layout.loader.fullpage
            wire:loading.delay
            wire:target="seleccionar,continuar,continuarAutenticado"
        />
    </div>
</div>
@include('components.viaje.script')
