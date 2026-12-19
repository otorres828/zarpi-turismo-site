<div wire:key="passenger-{{ $idx }}-{{ md5($p['name'] . $p['docNumber']) }}" class="mb-1 flex items-center gap-2 rounded-lg px-2 py-2 transition {{ $p['selected'] ? 'bg-primary/5' : 'hover:bg-slate-50 dark:hover:bg-white/5' }}">

    <label class="flex min-w-0 flex-1 cursor-pointer items-center gap-3 py-2">

        <input type="checkbox" wire:click="togglePassenger({{ $idx }})" @checked($p['selected']) @disabled(!$p['selected'] && $selectedCount >= $limit) wire:loading.attr="disabled" class="size-5 shrink-0 cursor-pointer rounded border-slate-300 accent-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-40">

        <span class="min-w-0">
            <span class="block break-words text-sm font-semibold">{{ $p['name'] }}</span>
            <span class="mt-1 block text-xs text-slate-500 dark:text-slate-400">{{ $p['type'] === 'nino' ? 'Niño' : 'Adulto' }} <span class="mx-1" aria-hidden="true">·</span> {{ $p['type'] === 'nino' ? 'Nacimiento: ' . $p['birthdate'] : $p['docPrefix'] . $p['docNumber'] }}</span>
        </span>
    </label>

    <button type="button" wire:click="editPassenger({{ $idx }})" wire:loading.attr="disabled" aria-label="Editar a {{ $p['name'] }}" class="flex min-h-11 shrink-0 items-center gap-1.5 rounded-lg px-2 text-xs font-semibold text-primary hover:bg-primary/10 disabled:opacity-50"><span class="hidden sm:inline">Editar</span><span class="material-symbols-outlined text-lg" aria-hidden="true">edit_square</span></button>

</div>
