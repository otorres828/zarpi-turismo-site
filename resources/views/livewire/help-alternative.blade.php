<main class="bg-slate-50 dark:bg-background-dark text-slate-900 dark:text-slate-100">

@include('partials.errors')

      <div class="max-w-6xl mx-auto px-6 py-12 space-y-12">

        <header class="bg-white dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl p-8 shadow-sm">

          <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

            <div>

              <p class="text-sm font-semibold text-primary">Centro de ayuda</p>
              <h1 class="text-3xl md:text-4xl font-bold font-heading mt-2">¿En qué podemos ayudarte?</h1>
              <p class="text-slate-600 dark:text-slate-300 mt-2 max-w-2xl">
                Encuentra respuestas rápidas, gestiona tus solicitudes y contacta a nuestro equipo.
              </p>

            </div>

            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">

              <a href="mailto:soporte@Parada.com" class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 bg-primary text-white font-semibold shadow-lg shadow-primary/20 hover:bg-primary/90 transition-colors">
                <span class="material-symbols-outlined text-lg">support_agent</span>
                <span>Contactar soporte</span>
              </a>
              <a href="/resultados" class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 bg-white dark:bg-gray-700 border border-slate-200 dark:border-gray-600 text-primary font-semibold hover:bg-slate-50 dark:hover:bg-gray-600 transition-colors" wire:navigate>
                <span class="material-symbols-outlined text-lg">confirmation_number</span>
                <span>Ver mis viajes</span>
              </a>

            </div>

          </div>

        </header>

        <section class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">

@foreach(['Centro de ayuda', 'Reporte de pago', 'Cambiar boleto', 'Factura'] as $item)

<div class="bg-white dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-xl p-4 flex items-center gap-3 shadow-sm">

              <div class="size-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center">

                <span class="material-symbols-outlined">help</span>

              </div>

              <div>

                <p class="text-sm font-semibold">{{ $item }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400">Gestiona tu solicitud en minutos</p>

              </div>

            </div>

@endforeach

        </section>

        <section class="bg-white dark:bg-gray-800 border border-slate-200 dark:border-gray-700 rounded-2xl p-8 shadow-sm space-y-6">

          <div class="flex items-center gap-3">

            <div class="size-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center">

              <span class="material-symbols-outlined">quiz</span>

            </div>

            <div>

              <h2 class="text-2xl font-bold font-heading">Preguntas frecuentes</h2>
              <p class="text-slate-600 dark:text-slate-300 text-sm">Las dudas más comunes sobre compras y viajes.</p>

            </div>

          </div>

          <div class="space-y-4">

@foreach($faqs as $item)

<details class="group border border-slate-200 dark:border-gray-700 rounded-xl px-4 py-3 bg-slate-50/60 dark:bg-gray-900/40">

                <summary class="flex items-center justify-between cursor-pointer text-sm font-semibold text-slate-800 dark:text-slate-100">
                  <span>{{ $item['question'] }}</span>
                  <span class="material-symbols-outlined text-primary transition-transform group-open:rotate-45">add</span>
                </summary>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ $item['answer'] }}</p>

              </details>

@endforeach

          </div>

        </section>

        <section class="bg-gradient-to-r from-primary/90 to-cyan-500 text-white rounded-2xl p-8 shadow-lg">

          <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

            <div>

              <p class="text-sm font-semibold uppercase tracking-wide">Atención inmediata</p>
              <h3 class="text-2xl md:text-3xl font-bold font-heading mt-1">Escríbenos por WhatsApp o correo</h3>
              <p class="text-white/80 max-w-2xl mt-2">
                Horario de soporte: lunes a sábado, 8:00 a.m. a 8:00 p.m. (GMT-4).
              </p>

            </div>

            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">

              <a href="https://wa.me/584121234567" class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 bg-white text-primary font-semibold shadow-md hover:-translate-y-0.5 transition-transform">
                <span class="material-symbols-outlined text-lg">chat</span>
                <span>WhatsApp</span>
              </a>
              <a href="mailto:soporte@Parada.com" class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 border border-white/60 text-white font-semibold hover:bg-white/10 transition-colors">
                <span class="material-symbols-outlined text-lg">mail</span>
                <span>Correo</span>
              </a>

            </div>

          </div>

        </section>

      </div>

    </main>