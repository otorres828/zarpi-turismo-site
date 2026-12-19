<div class="relative font-display" x-data="{ abierto: false }" x-on:click.outside="abierto = false" x-on:keydown.escape.stop="abierto = false; $refs.boton.focus()">

    @if ($usuario)

        <button type="button" x-ref="boton" x-on:click="abierto = !abierto" x-bind:aria-expanded="abierto" aria-label="Opciones de mi cuenta" aria-controls="cuenta-menu-{{ $this->getId() }}" class="flex size-11 items-center justify-center rounded-full border-2 border-[#0091FF]/30 bg-[#0091FF]/10 text-[#091C3B] transition hover:border-[#0091FF] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#0091FF]">
            <span class="material-symbols-outlined text-2xl" aria-hidden="true">person</span>
        </button>

        <div id="cuenta-menu-{{ $this->getId() }}" x-show="abierto" x-cloak x-transition class="absolute right-0 top-full z-[60] mt-3 w-72 max-w-[calc(100vw-36px)] overflow-hidden rounded-2xl border border-slate-200 bg-white text-[#091C3B] shadow-xl">

            <div class="border-b border-slate-100 px-5 py-4">

                <p class="truncate text-sm font-bold">{{ trim($usuario->name.' '.$usuario->lastname) ?: 'Mi cuenta' }}</p>
                <p class="mt-1 truncate text-xs font-normal text-slate-500">{{ $usuario->email }}</p>

            </div>

            <nav class="space-y-1 p-2 text-sm font-medium" aria-label="Opciones de mi cuenta">

                <a href="{{ route('perfil') }}" wire:navigate class="block rounded-xl px-3 py-3 hover:bg-slate-50">Mi perfil</a>
                <a href="{{ route('mis-reservas.index') }}" wire:navigate class="flex items-center gap-3 rounded-xl px-3 py-3 hover:bg-slate-50"><span class="material-symbols-outlined text-xl text-[#0091FF]" aria-hidden="true">confirmation_number</span>Mis reservas</a>
                <a href="{{ route('guia.viaje') }}" wire:navigate class="flex items-center gap-3 rounded-xl px-3 py-3 hover:bg-slate-50"><span class="material-symbols-outlined text-xl text-[#0091FF]" aria-hidden="true">help</span>Centro de ayuda</a>

                <button type="button" wire:click="logout" wire:loading.attr="disabled" class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left hover:bg-slate-50 disabled:opacity-50"><span class="material-symbols-outlined text-xl text-[#0091FF]" aria-hidden="true">logout</span>Cerrar sesión</button>

            </nav>

        </div>

    @endif

</div>
