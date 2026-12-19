<main class="max-w-[1200px] mx-auto px-4 py-8 md:py-12 flex flex-col items-center text-slate-800 dark:text-slate-200">

@include('partials.errors')

      <div class="text-center mb-8">

        <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight mb-2">Tu Boleto de Abordaje</h1>
        <p class="text-[#637688] dark:text-gray-400">Vista de demostración. La emisión del código de abordaje requiere conexión con el operador.</p>

      </div>

      <div class="w-full max-w-[800px] grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 space-y-6">

          <div class="bg-white dark:bg-[#1c2631] rounded-xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-800">

            <div class="bg-primary p-6 text-white flex justify-between items-center border-b-4 border-primary">

              <div class="flex items-center gap-3">

                <div class="bg-white/10 p-2 rounded">

                  <span class="material-symbols-outlined text-white">directions_bus</span>

                </div>

                <div>

                  <p class="text-xs uppercase tracking-widest opacity-80 font-bold">EMPRESA</p>
                  <p class="text-lg font-bold leading-none">{{ $booking?->selection['trip']['operator'] ?? 'Parada' }}</p>

                </div>

              </div>

              <div class="text-right">

                <p class="text-xs uppercase tracking-widest opacity-80 font-bold">ID DE RESERVA</p>
                <p class="font-mono text-lg font-bold">{{ $booking?->code }}</p>

              </div>

            </div>

            <div class="p-8 flex flex-col items-center border-b border-dashed border-gray-200 dark:border-gray-700 relative">

              <div class="absolute -left-3 top_full -translate_y-1/2 size-6 rounded-full bg-background-light dark:bg-background-dark border-r border-gray-200 dark:border-gray-700"></div>

              <div class="absolute -right-3 top_full -translate_y-1/2 size-6 rounded-full bg-background-light dark:bg-background-dark border-l border-gray-200 dark:border-gray-700"></div>

              <div class="bg-white p-4 rounded-xl border-2 border-primary/10 mb-4">

                <div class="size-48 bg-white flex items-center justify-center relative">

                  <div class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-500 text-center text-sm">Código de abordaje<br>pendiente de integración</div>

                </div>

              </div>

              <div class="flex items-center gap-2 bg-primary/10 text-primary px-4 py-1.5 rounded-full text-sm font-bold border border-primary/20">

                <span class="material-symbols-outlined text-[18px]">verified</span>
                BOLETO VÁLIDO

              </div>

            </div>

            <div class="p-8 space-y-8">

              <div class="flex items-center justify-between gap-4">

                <div class="flex-1">

                  <p class="text-[#637688] dark:text-gray-400 text-xs font-bold uppercase tracking-widest mb-1">ORIGEN</p>
                  <h3 class="text-2xl font-black">{{ $booking?->selection['origen'] ?? '' }}</h3>
                  <p class="text-sm text-[#637688] dark:text-gray-400">Terminal La Bandera</p>

                </div>

                <div class="flex flex-col items-center px-4">

                  <span class="material-symbols-outlined text-primary text-3xl">arrow_forward</span>

                </div>

                <div class="flex-1 text-right">

                  <p class="text-[#637688] dark:text-gray-400 text-xs font-bold uppercase tracking-widest mb-1">DESTINO</p>
                  <h3 class="text-2xl font-black text-primary">{{ $booking?->selection['destino'] ?? '' }}</h3>
                  <p class="text-sm text-[#637688] dark:text-gray-400">Terminal Big Low Center</p>

                </div>

              </div>

              <div class="grid grid-cols-2 md:grid-cols-4 gap-6 pt-6 border-t border-gray-100 dark:border-gray-800">

                <div>

                  <p class="text-[#637688] dark:text-gray-400 text-xs font-bold uppercase tracking-widest mb-1">FECHA</p>
                  <p class="font-bold">{{ $booking?->travel_date }}</p>

                </div>

                <div>

                  <p class="text-[#637688] dark:text-gray-400 text-xs font-bold uppercase tracking-widest mb-1">SALIDA</p>
                  <p class="font-bold">08:30 AM</p>

                </div>

                <div>

                  <p class="text-[#637688] dark:text-gray-400 text-xs font-bold uppercase tracking-widest mb-1">ASIENTO</p>
                  <p class="font-bold text-primary">Por asignar</p>

                </div>

                <div>

                  <p class="text-[#637688] dark:text-gray-400 text-xs font-bold uppercase tracking-widest mb-1">NÚMERO DE BUS</p>
                  <p class="font-bold">#1042-E</p>

                </div>

              </div>

              <div class="pt-6 border-t border-gray-100 dark:border-gray-800">

                <p class="text-[#637688] dark:text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">INFORMACIÓN DEL PASAJERO</p>

                <div class="flex items-center justify-between bg-background-light dark:bg-gray-800/50 p-4 rounded-lg">

                  <div>

                    <p class="text-lg font-bold">{{ $booking?->passengers[0]['name'] ?? '' }}</p>
                    <p class="text-sm text-[#637688] dark:text-gray-400">{{ $booking?->passengers[0]['docPrefix'] ?? '' }}{{ $booking?->passengers[0]['docNumber'] ?? '' }}</p>

                  </div>

                  <span class="material-symbols-outlined text-primary/40">badge</span>

                </div>

              </div>

            </div>

            <div class="bg-gray-50 dark:bg-gray-800/30 px-8 py-4 flex items-center gap-2 text-xs text-[#637688] dark:text-gray-400">

              <span class="material-symbols-outlined text-[14px]">info</span>
              El embarque finaliza 15 minutos antes de la salida. Se requiere identificación vigente.

            </div>

          </div>

        </div>

        <div class="flex flex-col gap-4 no-print">

          <div class="bg-white dark:bg-[#1c2631] p-6 rounded-xl border border-gray-100 dark:border-gray-800 shadow-sm">

            <h4 class="font-bold mb-4">Acciones del Boleto</h4>

            <div class="flex flex-col gap-3">

              <button wire:click="unavailable" class="flex items-center justify-center gap-3 w-full h-12 bg-primary text-white rounded-lg font-bold hover:bg-opacity-90 transition-all">
                <span class="material-symbols-outlined text-[20px]">download</span>
                Descargar PDF
              </button>



              <a href="/" class="flex items-center justify-center gap-3 w-full h-12 bg-gray-100 dark:bg-white/10 text-slate-800 dark:text-white rounded-lg font-bold hover:bg-gray-200 dark:hover:bg-white/20 transition-all" wire:navigate>
                <span class="material-symbols-outlined text-[20px]">home</span>
                Ir al inicio
              </a>

            </div>

          </div>

          <div class="bg-primary/5 dark:bg-blue-900/10 p-6 rounded-xl border border-primary/10 dark:border-blue-800/20">

            <h4 class="font-bold text-primary flex items-center gap-2 mb-3">
              <span class="material-symbols-outlined text-[20px]">support_agent</span>
              ¿Necesitas ayuda?
            </h4>
            <p class="text-sm text-primary/80 mb-4">
              ¿Tienes problemas con tu boleto o asiento? Contacta a nuestro soporte en terminal.
            </p>
            <a class="text-sm font-bold text-primary underline underline-offset-4" href="#">
              Ver contacto del terminal
            </a>

          </div>


        </div>

      </div>

      <div class="hidden print-only mt-8 text-center text-sm border-t pt-4">

        <p>Vista de demostración de boleto digital Parada</p>
        <p>Esta vista no emite un boleto válido. Requiere integración con el operador.</p>

      </div>

    </main>