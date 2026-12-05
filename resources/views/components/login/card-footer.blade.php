@props(['rutaRegistro' => null])

<div class="space-y-5 pt-2">

    <button type="submit" x-bind:disabled="procesando" wire:loading.attr="disabled" wire:target="submit" class="boton-naranja w-full rounded-xl px-5 py-3.5 font-bold disabled:cursor-not-allowed disabled:opacity-50">
        <span x-text="procesando ? 'Ingresando…' : 'Ingresar a mi cuenta'">Ingresar a mi cuenta</span>
    </button>

    <p class="text-center text-sm text-slate-500">¿Todavía no tienes cuenta? <a href="{{ $rutaRegistro ?? route('register') }}" wire:navigate class="font-semibold text-[#0091FF] hover:underline">Regístrate</a></p>

    <p class="border-t border-slate-100 pt-4 text-center text-xs text-slate-500">¿Necesitas ayuda para ingresar? <a href="{{ route('help') }}" wire:navigate class="font-semibold text-[#0091FF] hover:underline">Centro de ayuda</a></p>

</div>
