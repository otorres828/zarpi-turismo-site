<div {{ $attributes->merge(['class' => 'fixed inset-0 z-[100]']) }}>

    <div class="flex h-full w-full items-center justify-center bg-[#091C3B]/60 backdrop-blur-sm" role="status" aria-live="polite" aria-label="Cargando">

        <div class="h-12 w-12 animate-spin rounded-full border-4 border-white/30 border-t-[#0091FF] motion-reduce:animate-none"></div>

        <span class="sr-only">Cargando, espera un momento.</span>

    </div>

</div>
