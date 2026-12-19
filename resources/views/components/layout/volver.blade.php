@props(['ruta', 'name', 'accion' => null])

@if ($accion)

    <button type="button" wire:click="{{ $accion }}" wire:loading.attr="disabled" wire:target="{{ $accion }}" {{ $attributes->class(['mb-4 inline-flex items-center gap-2 text-sm font-semibold text-[#0091FF] disabled:opacity-50']) }}>
        <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_back</span>
        {{ $name }}
    </button>

@else

<a href="{{ $ruta }}" wire:navigate {{ $attributes->class(['mb-4 inline-flex items-center gap-2 text-sm font-semibold text-[#0091FF]']) }}>
    <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_back</span>
    {{ $name }}
</a>

@endif
