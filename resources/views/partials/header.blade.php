<header
    class="sticky top-0 z-50 w-full bg-white border-b border-gray-100 font-display text-[#091C3B]">

    <div class="home-container flex items-center justify-between gap-4 {{ str_starts_with($pathname, '/checkout/') ? 'min-h-[64px] py-2' : 'min-h-[98px] py-4' }}">

        <a href="/" class="mx-auto flex items-center gap-3 focus:outline-none lg:mx-0" aria-label="Ir a inicio" wire:navigate>
            <img class="home-logo" src="{{ asset('assets/img/logo/icon-header.png') }}" alt="Rodando" width="2172"
                height="724">
        </a>

        <div class="hidden lg:flex items-center gap-6">

            @if (!$isAuthRoute)

                <nav class="flex items-center gap-8">

                    <a href="/consultar-viaje"
                        class="text-sm font-medium hover:text-primary transition-colors cursor-pointer"
                        wire:navigate>Viajes</a>
                    <a href="/promociones"
                        class="text-[#111618] dark:text-gray-300 text-sm font-semibold hover:text-primary transition-colors cursor-pointer"
                        wire:navigate>Promos</a>
                    <a href="/ayuda" class="text-sm font-medium hover:text-primary transition-colors cursor-pointer"
                        wire:navigate>Ayuda</a>

                </nav>

                <div class="flex items-center gap-3">

                    @auth <livewire:perfil.cuenta-menu />

                    @else

                        <a href="/iniciar-sesion"
                            class="text-sm font-bold text-gray-700 dark:text-gray-200 px-4 py-2.5 hover:text-primary transition-colors"
                            wire:navigate>Iniciar Sesión</a>
                        <a href="/registrarse"
                            class="bg-cyan-500 text-white px-3 md:px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-cyan-500/90 transition-all shadow-lg shadow-primary/20"
                        wire:navigate>Registrarse</a> @endauth

                </div>

            @endif

        </div>

    </div>

</header>


@if (!$isAuthRoute && !str_starts_with($pathname, '/checkout/'))

    <nav
        class="fixed bottom-0 left-0 right-0 z-40 bg-white dark:bg-background-dark border-t border-gray-100 dark:border-gray-700 flex justify-around items-center h-16 lg:hidden">

        <a href="/"
            class="{{ 'flex flex-col items-center text-xs font-medium ' . ($pathname === '/' ? 'text-primary font-bold' : 'text-gray-500') . ' hover:text-primary' }}"
            wire:navigate>
            <span class="material-symbols-outlined text-2xl">home</span>
            Inicio
        </a>
        <a href="/consultar-viaje"
            class="{{ 'flex flex-col items-center text-xs font-medium ' . (str_starts_with($pathname, '/consultar-viaje') ? 'text-primary font-bold' : 'text-gray-500') . ' hover:text-primary' }}"
            wire:navigate>
            <span class="material-symbols-outlined text-2xl">search</span>
            Viajes
        </a>
        <a href="/promociones"
            class="{{ 'flex flex-col items-center text-xs font-medium ' . (str_starts_with($pathname, '/promociones') ? 'text-primary font-bold' : 'text-gray-500') . ' hover:text-primary' }}"
            wire:navigate>
            <span class="material-symbols-outlined text-2xl">local_offer</span>
            Promos
        </a>
        <a href="/ayuda"
            class="{{ 'flex flex-col items-center text-xs font-medium ' . (str_starts_with($pathname, '/ayuda') ? 'text-primary font-bold' : 'text-gray-500') . ' hover:text-primary' }}"
            wire:navigate>
            <span class="material-symbols-outlined text-2xl">help</span>
            Ayuda
        </a>
        <a href="/iniciar-sesion"
            class="{{ 'flex flex-col items-center text-xs font-medium ' . (str_starts_with($pathname, '/iniciar-sesion') ? 'text-primary font-bold' : 'text-gray-500') . ' hover:text-primary' }}"
            aria-label="Ir a perfil" wire:navigate>
            <span class="material-symbols-outlined text-2xl">person</span>
            Perfil
        </a>

    </nav>

@endif
