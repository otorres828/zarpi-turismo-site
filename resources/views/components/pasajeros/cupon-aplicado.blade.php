@props(['codigo'])

<button
    type="button"
    x-data="{ procesando: false }"
    x-on:click="if (procesando) return; procesando = true; $store.loader.show(); try { await $wire.removerCupon(); } finally { procesando = false; $store.loader.hide(); }"
    x-bind:disabled="procesando"
    wire:loading.attr="disabled"
    wire:target="aplicarCupon,removerCupon"
    aria-label="Remover cupón {{ $codigo }}"
    title="Remover cupón"
    class="ml-1 inline-flex max-w-full items-center gap-1 rounded-full bg-[#0091FF]/10 px-2 py-1 align-middle text-xs font-semibold text-[#0091FF] hover:bg-[#0091FF]/20 disabled:opacity-50"
>
    <span class="max-w-24 truncate">{{ $codigo }}</span>
    <span class="material-symbols-outlined text-sm" aria-hidden="true">close</span>
</button>

@error('codigoCupon')

    <span class="mt-2 block text-xs text-red-600" role="alert">{{ $message }}</span>

@enderror
