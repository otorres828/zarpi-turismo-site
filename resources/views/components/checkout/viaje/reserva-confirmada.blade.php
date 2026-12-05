@props(['reserva', 'estado'])

@php
    $estadoPago = (int) $reserva['estado_pago'];

    $configEstado = match ($estadoPago) {
        2 => [
            'icono' => 'check_circle',
            'titulo' => '¡Tu viaje está confirmado!',
            'descripcion' => 'Tu compra se realizó correctamente. Guarda tu localizador y presenta tu código QR al abordar.',
            'contenedor' => 'bg-emerald-50 border-emerald-100',
            'iconoBg' => 'bg-emerald-500',
            'badge' => 'bg-emerald-100 text-emerald-700',
        ],
        3 => [
            'icono' => 'schedule',
            'titulo' => 'Estamos verificando tu pago',
            'descripcion' => 'Tu reserva fue registrada y el pago está pendiente de revisión.',
            'contenedor' => 'bg-amber-50 border-amber-100',
            'iconoBg' => 'bg-amber-500',
            'badge' => 'bg-amber-100 text-amber-700',
        ],
        4, 7 => [
            'icono' => 'cancel',
            'titulo' => 'La reserva no está disponible',
            'descripcion' => 'Revisa el estado de la reserva o intenta realizar una nueva compra.',
            'contenedor' => 'bg-red-50 border-red-100',
            'iconoBg' => 'bg-red-500',
            'badge' => 'bg-red-100 text-red-700',
        ],
        default => [
            'icono' => 'confirmation_number',
            'titulo' => 'Reserva registrada',
            'descripcion' => 'Tu reserva fue registrada correctamente.',
            'contenedor' => 'bg-blue-50 border-blue-100',
            'iconoBg' => 'bg-[#0091FF]',
            'badge' => 'bg-blue-100 text-[#0077D4]',
        ],
    };
@endphp

<section class="overflow-hidden rounded-3xl border {{ $configEstado['contenedor'] }}">

    <div class="p-6 sm:p-8">

        <div class="flex flex-col gap-6 sm:flex-row sm:items-start">

            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl {{ $configEstado['iconoBg'] }} text-white shadow-sm">

                <span class="material-symbols-outlined text-[30px]">
                    {{ $configEstado['icono'] }}
                </span>

            </div>

            <div class="min-w-0 flex-1">

                <div class="flex flex-wrap items-start justify-between gap-3">

                    <div>

                        <h1 class="text-xl font-extrabold tracking-tight text-slate-950 sm:text-2xl">
                            {{ $configEstado['titulo'] }}
                        </h1>

                        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                            {{ $configEstado['descripcion'] }}
                        </p>

                    </div>

                    <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-bold {{ $configEstado['badge'] }}">
                        {{ $estado }}
                    </span>

                </div>

                <div
                    x-data="copiarDatoPago"
                    class="mt-6 flex flex-col gap-3 rounded-2xl border border-white/80 bg-white/80 p-4 backdrop-blur sm:flex-row sm:items-center sm:justify-between"
                >

                    <div>

                        <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-400">
                            Localizador de reserva
                        </p>

                        <p
                            x-ref="dato"
                            class="mt-1 break-all text-lg font-black tracking-wide text-slate-950"
                        >
                            {{ $reserva['codigo_referencia'] }}
                        </p>

                    </div>

                    <button
                        type="button"
                        x-on:click="copiar()"
                        class="inline-flex h-11 shrink-0 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 shadow-sm transition hover:border-[#0091FF] hover:text-[#0091FF]"
                    >

                        <span class="material-symbols-outlined text-[18px]">
                            content_copy
                        </span>

                        <span x-text="copiado ? 'Copiado' : 'Copiar'">
                            Copiar
                        </span>

                    </button>

                    <p
                        x-show="fallo"
                        x-cloak
                        role="status"
                        class="text-xs text-red-500 sm:absolute"
                    >
                        No se pudo copiar.
                    </p>

                </div>

                @if ($estadoPago === 1 && !empty($reserva['fecha_expiracion']))

                    <div class="mt-4 flex items-center gap-2 text-xs font-medium text-slate-500">

                        <span class="material-symbols-outlined text-[17px]">
                            timer
                        </span>

                        Reserva disponible hasta
                        {{ \Carbon\CarbonImmutable::parse($reserva['fecha_expiracion'])->format('d/m/Y H:i') }}

                    </div>

                @endif

            </div>

        </div>

    </div>

</section>