<main class="pb-28 flex flex-1 justify-center py-10 px-4 text-slate-800 dark:text-slate-200">

@include('partials.errors')

      <div class="layout-content-container flex flex-col max-w-7xl mx-auto w-full gap-8">

        <div class="flex flex-col gap-2">

          <h1 class="text-3xl md:text-4xl font-black tracking-tight">Pago Seguro</h1>
          <p class="text-[#637f88] dark:text-gray-400 text-base">Completa los datos de la reserva de {{ session('selection.origen') }} a {{ session('selection.destino') }}.</p>
          <p class="text-sm font-semibold text-primary">{{ session('selection.trip.transportLabel', 'Autobús') }} · {{ session('selection.trip.service') }}</p>

          @if(session('selection.trip.departureType') === 'when_full')

            <p class="text-sm text-amber-700 dark:text-amber-300">Salida al completar puestos. Los horarios son estimados.</p>

          @endif

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

          <div class="lg:col-span-8 flex flex-col gap-6">

            <div class="bg-white dark:bg-[#1a2b31] rounded-xl shadow-sm border border-[#dce3e5] dark:border-[#2a3e44] overflow-hidden">

              <div class="flex border-b border-[#dce3e5] dark:border-[#2a3e44] overflow-x-auto">

                <button class="flex-1 flex flex-col items-center justify-center py-4 px-2 gap-2 border-b-2 border-primary text-primary transition-all">
                  <span class="material-symbols-outlined">smartphone</span>
                  <span class="text-xs font-bold uppercase tracking-wider">Pago Móvil</span>
                </button>

              </div>

              <div class="p-6 flex flex-col gap-6">

                <div class="flex flex-col gap-4">

                  <h3 class="text-lg font-bold">Transferencia Pago Móvil</h3>
                  <p class="text-sm text-[#637f88] dark:text-gray-400">Demostración: estos datos son de ejemplo. No realices transferencias.</p>

                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div class="bg-background-light dark:bg-background-dark/50 p-4 rounded-lg border border-[#dce3e5] dark:border-[#2a3e44] relative group">

                      <p class="text-[10px] uppercase font-bold text-[#637f88] mb-1">Banco</p>
                      <p class="font-bold">Banesco (0134)</p>

                      <button type="button" x-on:click="navigator.clipboard.writeText('Banesco (0134)')" aria-label="Copiar dato" class="absolute top-2 right-2 text-primary opacity-0 group-hover:opacity-100 transition-opacity">
                        <span class="material-symbols-outlined text-sm">content_copy</span>
                      </button>

                    </div>

                    <div class="bg-background-light dark:bg-background-dark/50 p-4 rounded-lg border border-[#dce3e5] dark:border-[#2a3e44] relative group">

                      <p class="text-[10px] uppercase font-bold text-[#637f88] mb-1">Teléfono</p>
                      <p class="font-bold">0412-5551234</p>

                      <button type="button" x-on:click="navigator.clipboard.writeText('0412-5551234')" aria-label="Copiar dato" class="absolute top-2 right-2 text-primary opacity-0 group-hover:opacity-100 transition-opacity">
                        <span class="material-symbols-outlined text-sm">content_copy</span>
                      </button>

                    </div>

                    <div class="bg-background-light dark:bg-background-dark/50 p-4 rounded-lg border border-[#dce3e5] dark:border-[#2a3e44] relative group">

                      <p class="text-[10px] uppercase font-bold text-[#637f88] mb-1">Cédula / RIF</p>
                      <p class="font-bold">V-25.123.456</p>

                      <button type="button" x-on:click="navigator.clipboard.writeText('V-25.123.456')" aria-label="Copiar dato" class="absolute top-2 right-2 text-primary opacity-0 group-hover:opacity-100 transition-opacity">
                        <span class="material-symbols-outlined text-sm">content_copy</span>
                      </button>

                    </div>

                    <div class="bg-background-light dark:bg-background-dark/50 p-4 rounded-lg border border-[#dce3e5] dark:border-[#2a3e44] relative group">

                      <p class="text-[10px] uppercase font-bold text-[#637f88] mb-1">Monto a Pagar</p>
                      <p class="font-bold text-primary">{{ number_format((session('selection.trip.priceUsd', 0) + 1.5) * count(session('passengers', [])), 2) }} USD (demo)</p>

                      <button type="button" x-on:click="navigator.clipboard.writeText($el.parentElement.querySelector('p.font-bold').innerText)" aria-label="Copiar dato" class="absolute top-2 right-2 text-primary opacity-0 group-hover:opacity-100 transition-opacity">
                        <span class="material-symbols-outlined text-sm">content_copy</span>
                      </button>

                    </div>

                  </div>

                </div>

                <hr class="border-[#dce3e5] dark:border-[#2a3e44]">

                <div class="flex flex-col gap-4">

                  <label class="text-sm font-bold">Referencia de Pago (Últimos 6 dígitos)</label>

                  <div class="relative">

                    <input class="w-full h-12 rounded-lg border-[#dce3e5] dark:border-[#2a3e44] bg-background-light dark:bg-background-dark focus:border-primary focus:ring-primary text-lg font-bold" wire:model="reference" maxlength="6" inputmode="numeric" placeholder="Ej: 839210" type="text">

                    <span class="absolute right-4 top-3 material-symbols-outlined text-[#637f88]">verified_user</span>

                  </div>

                  <p class="text-xs text-[#637f88]">Se guardará una reserva de prueba pendiente. No hay validación bancaria conectada.</p>

                </div>

              </div>

            </div>

            <div class="w-full bg-primary hover:bg-primary/90 text-white font-extrabold h-14 rounded-xl text-lg flex items-center justify-center gap-2 shadow-lg shadow-primary/20 transition-all active:scale-95" wire:click="confirm" role="button" tabindex="0" wire:keydown.enter="confirm">

              Confirmar pago
              <span class="material-symbols-outlined">lock</span>

            </div>

            <div class="flex justify-center items-center gap-4 text-[#637f88] dark:text-gray-500 py-4">

              <div class="flex items-center gap-1">

                <span class="material-symbols-outlined text-sm">verified</span>
                <span class="text-[10px] uppercase font-bold tracking-widest">Cifrado SSL</span>

              </div>

              <div class="h-4 w-[1px] bg-[#dce3e5]"></div>

              <div class="flex items-center gap-1">

                <span class="material-symbols-outlined text-sm">security</span>
                <span class="text-[10px] uppercase font-bold tracking-widest">Pago seguro</span>

              </div>

            </div>

          </div>

            <div class="lg:col-span-4 space-y-6">

              <div class="sticky top-28 space-y-6">

                <div class="bg-white dark:bg-white/5 rounded-2xl shadow-xl shadow-black/5 border border-[#f0f4f4] dark:border-white/5 overflow-hidden">

                  <div class="bg-primary/5 p-6 border-b border-[#f0f4f4] dark:border-white/5">

                    <h3 class="text-lg font-bold flex items-center gap-2">
                      <span class="material-symbols-outlined text-primary">confirmation_number</span>
                      Resumen del viaje
                    </h3>

                  </div>

                  <div class="p-6 space-y-6">

                    <div class="flex flex-col gap-4 relative">

                      <div class="absolute left-[15px] top-6 bottom-6 w-[2px] border-l-2 border-dashed border-primary/30"></div>

                      <div class="flex items-start gap-4">

                        <div class="size-8 rounded-full bg-white dark:bg-background-dark border-4 border-primary z-10"></div>

                        <div>

                          <p class="text-xs font-bold opacity-50 uppercase tracking-widest leading-none mb-1">Origen</p>
                          <p class="font-bold">{{ session('selection.trip.originLabel') }}</p>
                          <p class="text-sm opacity-70">{{ session('selection.fecha') }} · {{ session('selection.trip.originTime') }}</p>

                        </div>

                      </div>

                      <div class="flex items-start gap-4">

                        <div class="size-8 rounded-full bg-primary z-10 flex items-center justify-center text-white">

                          <span class="material-symbols-outlined text-sm">location_on</span>

                        </div>

                        <div>

                          <p class="text-xs font-bold opacity-50 uppercase tracking-widest leading-none mb-1">Destino</p>
                          <p class="font-bold">{{ session('selection.trip.destinationLabel') }}</p>
                          <p class="text-sm opacity-70">{{ session('selection.trip.destinationTime') }}</p>

                        </div>

                      </div>

                    </div>

                    <div class="bg-background-light dark:bg-white/5 rounded-lg p-4 flex justify-between items-center">

                      <div class="flex items-center gap-3">

                        <span class="material-symbols-outlined text-primary">event_seat</span>
                        <p class="text-sm font-bold">Cantidad de pasajeros</p>

                      </div>

                      <p class="font-bold text-primary">{{ count(session('passengers', [])) }}</p>

                    </div>


                  </div>


                </div>


                <div class="bg-primary/5 dark:bg-primary/10 border border-primary/20 rounded-xl p-6">

                  <h3 class="font-bold mb-4 flex items-center gap-2">
                    <span class="material-icons text-sm">receipt_long</span>
                    Resumen de Pago
                  </h3>

                  <div class="space-y-3">

                    <div class="flex justify-between text-sm">

                      <span class="text-slate-600 dark:text-slate-400">Boletos</span>
                      <span class="font-medium">${{ number_format(session('selection.trip.priceUsd', 0) * max(1, count(session('passengers', []))), 2) }}</span>

                    </div>

                    <div class="flex justify-between text-sm">

                      <span class="text-slate-600 dark:text-slate-400">Costo de servicio</span>
                      <span class="font-medium">${{ number_format(1.5 * max(1, count(session('passengers', []))), 2) }}</span>

                    </div>

                    <div class="h-px bg-primary/20 my-2"></div>

                    <div class="flex justify-between items-center">

                      <span class="font-bold">Subtotal</span>
                      <span class="text-lg font-bold text-primary">${{ number_format((session('selection.trip.priceUsd', 0) + 1.5) * max(1, count(session('passengers', []))), 2) }}</span>

                    </div>

                  </div>

                </div>

              </div>

            </div>

        </div>


        <footer class="mt-8 border-t border-[#dce3e5] dark:border-[#2a3e44] pt-8 pb-12">

          <div class="flex flex-col md:flex-row justify-between items-center gap-6">

            <div class="flex items-center gap-2 opacity-50">

              <div class="size-4">

                <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                  <path d="M4 4H17.3334V17.3334H30.6666V30.6666H44V44H4V4Z" fill="currentColor"></path>
                </svg>

              </div>

              <p class="text-xs font-bold">© 2026 Parada Venezuela S.A.</p>

            </div>

            <div class="flex gap-6">

              <a class="text-xs font-bold text-[#637f88] hover:text-primary transition-colors" href="{{ route('politicas-privacidad') }}" target="_blank" rel="noopener">Política de privacidad</a>
              <a class="text-xs font-bold text-[#637f88] hover:text-primary transition-colors" href="{{ route('terminos-condiciones') }}" target="_blank" rel="noopener">Términos y condiciones</a>
              <a class="text-xs font-bold text-[#637f88] hover:text-primary transition-colors" href="#">Contacto</a>

            </div>

          </div>

        </footer>

      </div>

    </main>
