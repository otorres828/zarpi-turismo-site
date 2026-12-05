@props(['origen' => '', 'destino' => '', 'fecha' => ''])

<header x-data="{ editing: false, origen: @js($origen), destino: @js($destino), fecha: @js($fecha) }" x-on:cotizacion-cargada.window="origen = $event.detail.origen; destino = $event.detail.destino; fecha = $event.detail.fecha" class="sticky top-0 z-50 bg-white border-b border-gray-100 font-display text-[#091C3B]">

    <div class="home-container relative z-20 grid grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] items-center gap-3 bg-white {{ request()->routeIs('trip') ? 'min-h-[64px] py-2 lg:min-h-[98px] lg:py-4' : 'min-h-[98px] py-4' }} lg:flex lg:justify-between lg:gap-4">

        <a href="{{ route('home') }}" wire:navigate aria-label="Rodando, inicio" class="col-start-2 row-start-1 justify-self-center {{ request()->routeIs('trip') ? 'hidden lg:block' : '' }}">
            <img src="{{ asset('assets/img/logo/icon-header.png') }}" alt="Rodando" width="190" height="63" class="home-logo">
        </a>

        <button
            type="button"
            x-on:click="editing = !editing"
            class="col-span-3 {{ request()->routeIs('trip') ? 'row-start-1' : 'row-start-2' }} flex min-w-0 items-center justify-center gap-3 rounded-xl border border-gray-200 bg-gray-100 px-4 py-2 lg:justify-start"
            x-bind:aria-label="editing ? 'Cerrar buscador' : 'Editar búsqueda'"
            x-bind:aria-expanded="editing"
        >
            <span class="min-w-0 truncate text-xs sm:text-sm font-semibold text-[#091C3B]"><span x-text="origen.replace(/Terminal de Pasajeros de/gi, '').trim() || 'Buscar viaje'"></span></span>
            <span class="material-symbols-outlined text-xs text-[#0091FF]" aria-hidden="true">arrow_forward</span>
            <span class="min-w-0 truncate text-xs sm:text-sm font-semibold text-[#091C3B]"><span x-text="destino.replace(/Terminal de Pasajeros de/gi, '').trim()"></span></span>
            <span

                x-on:results-date-changed.window="fecha = $event.detail.date"
                x-text="/^\d{4}-\d{2}-\d{2}$/.test(fecha) ? fecha.split('-').reverse().join('/') : ''"
                class="hidden sm:block text-xs text-gray-500 border-l border-gray-300 pl-3"
            ></span>
            <span class="material-symbols-outlined shrink-0 text-lg" aria-hidden="true" x-text="editing ? 'close' : 'edit'"></span>
        </button>

        <nav class="hidden lg:flex items-center gap-7 text-[15px] font-bold" aria-label="Navegación del sitio">
            <a href="{{ route('lookup') }}" wire:navigate>Mi reserva</a>
            <a href="{{ route('help') }}" wire:navigate>Ayuda</a>
            @if(auth('web')->check())
                <livewire:perfil.cuenta-menu />
            @else
            <a href="{{ route('login') }}" wire:navigate>Iniciar sesión</a>
            <a href="{{ route('register') }}" wire:navigate class="rounded-xl boton-naranja px-5 py-3 text-white font-bold">Registrarse</a>
            @endif
        </nav>

        @if(auth('web')->check() && !request()->routeIs('trip'))
            <div class="col-start-3 row-start-1 justify-self-end lg:hidden">

                <livewire:perfil.cuenta-menu />

            </div>
        @endif

    </div>

    <div
        x-show="editing"
        x-cloak
        x-transition.opacity.duration.150ms
        x-on:click="editing = false"
        class="absolute inset-x-0 top-full z-10 h-screen bg-[#091C3B]/25 lg:bg-transparent"
        aria-hidden="true"
    ></div>

    <div
        x-show="editing"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        x-on:keydown.escape.window="editing = false"
        class="home-container absolute inset-x-0 top-full z-30 mt-2 rounded-2xl border border-slate-200 bg-white shadow-xl"
        role="region"
        aria-label="Editar búsqueda de viaje"
    >

        <div class="flex items-center justify-between px-6 pt-4">
            <h2 class="text-base font-bold">Editar búsqueda</h2>
            <button type="button" x-on:click="editing = false" class="flex size-9 items-center justify-center rounded-full text-slate-500 hover:bg-slate-100" aria-label="Cerrar buscador">
                <span class="material-symbols-outlined text-xl" aria-hidden="true">close</span>
            </button>
        </div>

        <livewire:components.search-form
            :origen="$origen"
            :destino="$destino"
            :fecha="$fecha"
        />

    </div>

</header>
