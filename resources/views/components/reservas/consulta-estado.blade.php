{{-- ESTADO DE LA RESERVA — Confirmación, estado de pago y localizador copiable. --}}
@props(['reserva'])

@php
    use App\Models\Reserva;

    $estado = (int) $reserva['estado_pago'];
    $estadoVisible = $estado === Reserva::ESTADO_PAGO_PENDIENTE ? 'Pendiente de verificación' : $reserva['etiqueta_estado'];
    [$icono, $titulo, $descripcion, $fondo, $iconoFondo, $etiqueta] = match ($estado) {
        Reserva::ESTADO_PAGO_PAGADO => ['check_circle', '¡Tu viaje está confirmado!', 'Presenta el código QR de cada pasajero al llegar al punto de encuentro.', 'border-emerald-100 bg-emerald-50', 'bg-emerald-500', 'bg-emerald-100 text-emerald-800'],
        Reserva::ESTADO_PAGO_PENDIENTE => ['schedule', 'Estamos verificando tu pago', 'Tu reserva fue registrada y el pago está pendiente de revisión.', 'border-amber-100 bg-amber-50', 'bg-amber-500', 'bg-amber-100 text-amber-800'],
        Reserva::ESTADO_PAGO_CANCELADO, Reserva::ESTADO_PAGO_FALLIDO => ['cancel', 'La reserva no está disponible', 'Si todavía quieres viajar, puedes buscar otra salida.', 'border-red-100 bg-red-50', 'bg-red-500', 'bg-red-100 text-red-800'],
        default => ['confirmation_number', 'Estado de tu reserva', null, 'border-blue-100 bg-blue-50', 'bg-blue-600', 'bg-blue-100 text-blue-800'],
    };
@endphp

<section class="rounded-3xl border p-5 sm:p-8 {{ $fondo }}" wire:key="consulta-estado-{{ $reserva['reserva_id'] }}">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:gap-6">

        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-white {{ $iconoFondo }}">

            <span class="material-symbols-outlined text-[30px]" aria-hidden="true">{{ $icono }}</span>

        </div>

        <div class="min-w-0 flex-1">

            <div class="flex flex-wrap items-start justify-between gap-3">

                <div>

                    <h2 class="text-xl font-extrabold tracking-tight text-slate-950 sm:text-2xl">{{ $titulo }}</h2>

                    @if ($descripcion)

                        <p class="mt-2 text-sm leading-6 text-slate-700">{{ $descripcion }}</p>

                    @endif

                </div>

                <span class="rounded-full px-3 py-1.5 text-xs font-bold {{ $etiqueta }}">{{ $estadoVisible }}</span>

            </div>

            <div
                x-data="{
                    mensaje: '',
                    async copiar() {
                        try {
                            await navigator.clipboard.writeText(this.$refs.codigo.textContent.trim());
                            this.mensaje = 'Copiado';
                        } catch {
                            const rango = document.createRange();
                            rango.selectNodeContents(this.$refs.codigo);
                            const seleccion = window.getSelection();
                            seleccion.removeAllRanges();
                            seleccion.addRange(rango);
                            this.mensaje = 'Código seleccionado';
                        }
                    }
                }"
                class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-white/80 bg-white/80 p-4"
            >

                <div class="min-w-0">

                    <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-600">Localizador de reserva</p>
                    <p x-ref="codigo" class="mt-1 break-all text-lg font-black tracking-wide text-slate-950">{{ $reserva['codigo_referencia'] }}</p>

                </div>

                {{-- <button
                    type="button"
                    x-on:click="copiar()"
                    class="inline-flex h-11 shrink-0 items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 shadow-sm transition hover:border-blue-400 hover:text-blue-700"
                >
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">content_copy</span>
                    <span x-text="mensaje || 'Copiar'" aria-live="polite">Copiar</span>
                </button> --}}

            </div>

        </div>

    </div>

</section>

