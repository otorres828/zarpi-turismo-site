<main class="min-h-screen flex items-center justify-center px-4 py-12 bg-slate-50 dark:bg-background-dark text-slate-800 dark:text-slate-200">

@include('partials.errors')

      <div class="w-full max-w-xl bg-white dark:bg-white/5 border border-slate-100 dark:border-white/10 rounded-2xl shadow-xl p-8 text-center space-y-6">

        <div class="mx-auto flex size-14 items-center justify-center rounded-full bg-primary/10 text-primary">

          <span class="material-symbols-outlined text-3xl">hourglass_top</span>

        </div>

        <div class="space-y-2">

            <p class="font-bold">Código: {{ session('booking') }}</p>
          <p class="text-sm font-semibold uppercase tracking-[0.2em] text-primary">Estamos procesando tu pago</p>
          <h1 class="text-3xl font-extrabold leading-tight">Tu pago está siendo verificado</h1>
          <p class="text-base text-slate-600 dark:text-slate-300 max-w-lg mx-auto">
            Reserva de demostración guardada. No se han cobrado fondos ni emitido boletos; la verificación bancaria y el envío de correo aún no están conectados.
          </p>
          <p class="text-sm text-slate-500 dark:text-slate-400">
            ¿Necesitas acelerarlo? Escríbenos o llámanos al <a class="font-bold text-primary" href="tel:+581451151515">+58 145 115 1515</a>.
          </p>

        </div>

        <div class="flex flex-col sm:flex-row sm:justify-center gap-3 pt-2">

          <a href="/" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-primary text-white font-bold shadow-md shadow-primary/20 hover:bg-primary/90 transition-all" wire:navigate>
            <span class="material-symbols-outlined text-base">home</span>
            Ir al inicio
          </a>
          <a href="mailto:soporte@Parada.com" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl border border-primary/30 text-primary font-bold hover:bg-primary/5 transition-all">
            <span class="material-symbols-outlined text-base">support_agent</span>
            Contactar soporte
          </a>

        </div>

      </div>

    </main>