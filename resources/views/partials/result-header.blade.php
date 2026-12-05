<header
    class="sticky top-0 z-50 bg-white/80 dark:bg-background-dark/80 backdrop-blur-md border-b border-gray-100 dark:border-gray-800">
    <div class="max-w-[1200px] mx-auto px-3 md:px-6 h-20 flex items-center justify-between gap-6">
        <div class="flex items-center gap-10">
            <a href="/" class="flex items-center gap-3 focus:outline-none" aria-label="Ir a inicio" wire:navigate>
                <div class="size-10 bg-cyan-500 rounded-lg flex items-center justify-center text-white">
                    <span class="material-symbols-outlined">directions_bus</span>
                </div>
                <h2 class="font-heading text-2xl font-bold tracking-tight">Parada</h2>
            </a>
            <div
                class="hidden md:flex items-center gap-4 bg-gray-100 dark:bg-gray-800 px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-700">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-semibold">{{ $origen }}</span>
                    <span class="material-symbols-outlined text-xs text-primary">arrow_forward</span>
                    <span class="text-sm font-semibold">{{ $destino }}</span>
                </div>
                <div class="h-4 w-px bg-gray-300 dark:bg-gray-600"></div>
                <div x-data="{ date: @js($formattedFecha) }" x-on:results-date-changed.window="date = $event.detail.date" x-text="date"
                    class="text-xs text-gray-500 font-medium">{{ $formattedFecha }}</div>
                <button type="button" wire:click="$toggle('editing')"
                    class="ml-2 p-1 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-full flex items-center justify-center transition-colors"
                    aria-label="Editar búsqueda">
                    <span class="material-symbols-outlined text-sm">edit</span>
                </button>
            </div>
        </div>
        <div class="hidden lg:flex items-center gap-6">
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
                @auth <span class="text-sm font-bold">{{ auth()->user()->name }}</span><button wire:click="logout"
                        class="text-sm text-primary">Cerrar sesión</button>
                @else
                    <a href="/iniciar-sesion"
                        class="text-sm font-bold text-gray-700 dark:text-gray-200 px-4 py-2.5 hover:text-primary transition-colors"
                        wire:navigate>Iniciar Sesión</a>
                    <a href="/registrarse"
                        class="bg-cyan-600 text-white px-3 md:px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-cyan-500/90 transition-all shadow-lg shadow-primary/20"
                    wire:navigate>Registrarse</a> @endauth
            </div>
        </div>
    </div>

    @if ($editing)
        <div class="max-w-[1200px] mx-auto px-6 pb-4">
            <livewire:components.search-form />
        </div>
    @endif

</header>

<nav
    class="fixed bottom-0 left-0 right-0 z-40 bg-white dark:bg-background-dark border-t border-gray-100 dark:border-gray-700 flex justify-around items-center h-16 lg:hidden">
    <a href="/"
        class="{{ 'flex flex-col items-center text-xs font-medium ' . ($pathname === '/' ? 'text-primary font-bold' : 'text-gray-500') . ' hover:text-primary' }}"
        aria-label="Ir a inicio" wire:navigate>
        <span class="material-symbols-outlined text-2xl">home</span>
        Inicio
    </a>
    <a href="/consultar-viaje"
        class="{{ 'flex flex-col items-center text-xs font-medium ' . (str_starts_with($pathname, '/consultar-viaje') ? 'text-primary font-bold' : 'text-gray-500') . ' hover:text-primary' }}"
        aria-label="Ir a viajes" wire:navigate>
        <span class="material-symbols-outlined text-2xl">search</span>
        Viajes
    </a>
    <a href="/promociones"
        class="{{ 'flex flex-col items-center text-xs font-medium ' . (str_starts_with($pathname, '/promociones') ? 'text-primary font-bold' : 'text-gray-500') . ' hover:text-primary' }}"
        aria-label="Ir a promos" wire:navigate>
        <span class="material-symbols-outlined text-2xl">local_offer</span>
        Promos
    </a>
    <a href="/ayuda"
        class="{{ 'flex flex-col items-center text-xs font-medium ' . (str_starts_with($pathname, '/ayuda') ? 'text-primary font-bold' : 'text-gray-500') . ' hover:text-primary' }}"
        aria-label="Ir a ayuda" wire:navigate>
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
