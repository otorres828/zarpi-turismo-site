<main class="max-w-[1280px] mx-auto px-6 py-8">

@include('partials.errors')

      <section class="relative mb-12 rounded-3xl overflow-hidden min-h-[400px] flex items-center justify-center text-center p-8 bg-slate-900">

        <div class="absolute inset-0 z-0 opacity-60">

          <div class="w-full h-full bg-cover bg-center" data-alt="Panoramic view of Venezuelan Caribbean beach with sunset" style="background-image:{{ $heroBg }}"></div>

        </div>

        <div class="absolute inset-0 z-10 bg-gradient-to-t from-slate-900 via-transparent to-slate-900/50"></div>

        <div class="relative z-20 max-w-2xl">

          <span class="inline-block px-4 py-1.5 mb-4 rounded-full bg-accent text-white text-xs font-black uppercase tracking-widest animate-pulse">
            Ofertas Flash
          </span>
          <h2 class="text-white text-5xl md:text-6xl font-black leading-tight tracking-tight mb-4">Promociones Imperdibles</h2>
          <p class="text-white/90 text-lg md:text-xl font-medium mb-8">
            Aprovecha nuestros descuentos flash y viaja por toda Venezuela al mejor precio. ¡El tiempo corre!
          </p>

          <div class="flex flex-wrap justify-center gap-4">

            <button x-on:click="document.getElementById('ofertas').scrollIntoView({behavior: 'smooth'})" class="bg-primary text-[#111718] px-8 py-3.5 rounded-xl font-bold text-lg hover:shadow-lg hover:shadow-primary/30 transition-all">
              Ver Ofertas de Hoy
            </button>

            <button wire:click="go('/ayuda')" class="bg-white/10 backdrop-blur-md text-white border border-white/20 px-8 py-3.5 rounded-xl font-bold text-lg hover:bg-white/20 transition-all">
              Cómo funciona
            </button>

          </div>

        </div>

      </section>

      <div class="flex flex-col md:flex-row items-center justify-between mb-8 gap-4 px-4 py-6 bg-accent/5 rounded-2xl border border-accent/20">

        <div>

          <h3 class="text-2xl font-bold flex items-center gap-2">
            <span class="material-symbols-outlined text-accent leading-none">bolt</span>
            Ofertas del Momento
          </h3>
          <p class="text-gray-500 dark:text-gray-400">Nuevos descuentos cada 24 horas</p>

        </div>

        <div class="flex items-center gap-3">

          <p class="text-sm font-bold text-gray-400 uppercase tracking-wider">Próxima actualización en:</p>

          <div class="flex gap-2 items-center">

@foreach([['label' => 'Hrs', 'value' => '02'], ['label' => 'Min', 'value' => '45'], ['label' => 'Seg', 'value' => '12']] as $idx => $item)

                <div class="flex flex-col items-center">

                  <div class="bg-white dark:bg-gray-800 shadow-sm border border-gray-100 dark:border-gray-700 w-12 h-12 flex items-center justify-center rounded-lg text-accent font-black text-xl leading-none">

                    {{ $item['value'] }}

                  </div>

                  <span class="text-[10px] mt-1 text-gray-400 uppercase font-bold">{{ $item['label'] }}</span>

                </div>

@if(($idx < (2)))

<div class="text-accent font-black text-xl pt-2">:</div>

@endif


@endforeach

          </div>

        </div>

      </div>

      <div id="ofertas" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

@foreach($promos as $promo)

<div class="group bg-white dark:bg-gray-800 rounded-3xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-2xl hover:shadow-primary/10 transition-all duration-500 flex flex-col">

            <div class="relative h-56 overflow-hidden">

              <div class="w-full h-full bg-cover bg-center group-hover:scale-110 transition-transform duration-700" data-alt="{{ $promo['title'] }}" style="background-image:{{ $promo['image'] }}"></div>

              <div class="absolute top-4 left-4 bg-accent text-white px-3 py-1.5 rounded-full font-black text-sm shadow-lg">{{ $promo['discount'] }}</div>

              <div class="absolute bottom-4 left-4 right-4 flex justify-between items-end">

                <div class="bg-black/40 backdrop-blur-md px-3 py-1 rounded-lg text-white text-xs font-bold flex items-center gap-1">

                  <span class="material-symbols-outlined text-xs">schedule</span>
                  Termina en: {{ $promo['timeLeft'] }}

                </div>

              </div>

            </div>

            <div class="p-6 flex-1 flex flex-col">

              <div class="flex justify-between items-start mb-4">

                <div>

                  <p class="text-xs font-black text-primary uppercase tracking-widest mb-1">{{ $promo['tag'] }}</p>
                  <h4 class="text-xl font-bold leading-tight">{{ $promo['title'] }}</h4>

                </div>

                <div class="size-10 bg-primary/10 rounded-full flex items-center justify-center text-primary">

                  <span class="material-symbols-outlined">{{ $promo['icon'] }}</span>

                </div>

              </div>

              <div class="mt-auto">

                <div class="flex items-baseline gap-2 mb-4">

                  <span class="text-3xl font-black text-[#111718] dark:text-white">{{ $promo['price'] }}</span>
                  <span class="text-sm text-gray-400 line-through font-bold">{{ $promo['original'] }}</span>

                </div>

                <p class="text-sm font-medium text-gray-500 mb-6">{{ $promo['ves'] }}</p>

                <button wire:click="go('/')" class="w-full bg-primary hover:bg-primary/90 text-[#111718] py-3.5 rounded-2xl font-bold transition-all transform hover:-translate-y-1">
                  Reservar Ahora
                </button>

              </div>

            </div>

          </div>

@endforeach

      </div>

      <div class="mt-16 text-center">

        <button wire:click="unavailable" class="inline-flex items-center gap-2 text-primary font-bold hover:gap-4 transition-all">
          Cargar más promociones
          <span class="material-symbols-outlined">arrow_forward</span>
        </button>

      </div>

    </main>