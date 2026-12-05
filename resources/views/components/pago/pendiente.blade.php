@props(['pago', 'whatsapp'])

<section class="mx-auto my-6 max-w-2xl rounded-3xl border border-slate-200 bg-white p-6 text-center shadow-sm sm:p-10" aria-labelledby="pago-pendiente-titulo">

    <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-blue-50 text-[#0091FF]">

        <span class="material-symbols-outlined text-4xl" aria-hidden="true">hourglass_top</span>

    </div>

    <h1 id="pago-pendiente-titulo" class="text-2xl font-extrabold">Tu pago está pendiente de verificación</h1>
    <p class="mt-3 text-sm leading-relaxed text-slate-500">La empresa revisará el pago reportado.</p>

    <div x-data="copiarDatoPago" class="my-7 rounded-2xl border border-dashed border-blue-200 bg-blue-50/50 p-5">

        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Localizador de tu reserva</p>
        <p x-ref="dato" class="mt-3 break-all text-2xl font-extrabold tracking-wide text-[#091C3B]">{{ $pago['codigo_referencia'] }}</p>
        <button type="button" x-on:click="copiar()" class="mt-3 inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-[#0091FF] focus-visible:outline focus-visible:outline-2">
            <span class="material-symbols-outlined text-lg" aria-hidden="true" x-text="copiado ? 'check' : 'content_copy'">content_copy</span>
            <span aria-live="polite" x-text="copiado ? 'Localizador copiado' : 'Copiar localizador'">Copiar localizador</span>
        </button>
        <p x-show="fallo" x-cloak role="status" class="mt-2 text-xs text-slate-500">No se pudo copiar. Puedes seleccionar el localizador manualmente.</p>

    </div>

    <div class="flex flex-col gap-3 sm:flex-row sm:justify-center pt-2">

        <a href="{{ route('home') }}" wire:navigate class="boton-naranja rounded-full px-6 py-3.5 text-sm font-bold text-white focus-visible:outline focus-visible:outline-2">Ir al inicio</a>
        @if ($whatsapp)
            <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="rounded-full border border-[#0091FF] px-6 py-3.5 text-sm font-bold text-[#0091FF] focus-visible:outline focus-visible:outline-2">Contactar a la empresa</a>
        @endif

    </div>

    @if (is_string($pago['telefono_empresa'] ?? null) && trim($pago['telefono_empresa']) !== '')
        <p class="mt-5 break-words text-xs text-slate-500">Teléfono de la empresa: {{ $pago['telefono_empresa'] }}</p>
    @endif

</section>
