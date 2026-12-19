<main class="mx-auto max-w-6xl px-4 py-8 pb-32 text-slate-800 dark:text-slate-200 sm:px-6">

    @php
        $selectedCount = count($this->selectedPassengers());
        $limit = $this->passengerLimit();
        $ticketPrice = (float) session('selection.trip.priceUsd', 0);
        $total = ($ticketPrice + 1.5) * $selectedCount;
    @endphp

    <header class="mb-7">

        <p class="mb-2 text-xs font-bold uppercase tracking-widest text-primary">Tu viaje, paso a paso</p>
        <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">¿Quiénes van a viajar?</h1>
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Agrega a tus pasajeros y selecciona los que viajan contigo.</p>

    </header>

    <div class="grid items-start gap-6 lg:grid-cols-2">

        <div class="space-y-5">

            <section aria-labelledby="passenger-list-title" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-background-dark">

                <div class="flex items-start justify-between gap-3 px-5 pb-4 pt-5 sm:px-6 sm:pt-6">

                    <div>

                        <h2 id="passenger-list-title" class="text-lg font-bold">Agregar pasajeros</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Marca quiénes viajan en esta reserva.</p>

                    </div>

                    <span aria-live="polite" class="shrink-0 rounded-full bg-primary/10 px-3 py-1.5 text-xs font-bold text-primary">{{ $selectedCount }} de {{ $limit }}</span>

                </div>

                <div class="px-3 sm:px-4">

                    @forelse($passengers as $idx => $p)

                        @include('partials.passenger-card')

                    @empty

                        <div class="mx-2 flex flex-col items-center gap-3 rounded-xl border border-dashed border-slate-200 bg-slate-50 px-5 py-8 text-center dark:border-slate-700 dark:bg-white/5">

                            <span class="flex size-12 items-center justify-center rounded-full bg-primary/10 text-primary"><span class="material-symbols-outlined" aria-hidden="true">group_add</span></span>

                            <div>

                                <p class="font-semibold">Tu lista de pasajeros empieza aquí</p>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Agrega el primero para continuar con tu viaje.</p>

                            </div>

                        </div>

                    @endforelse

                </div>

                <div class="px-5 pb-5 pt-3 sm:px-6 sm:pb-6">

                    <button type="button" wire:click="addPassenger" wire:loading.attr="disabled" class="flex min-h-11 w-full items-center justify-between gap-3 rounded-lg px-2 text-left font-bold text-primary transition hover:bg-primary/5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-primary disabled:opacity-50">
                        <span class="flex items-center gap-2"><span class="material-symbols-outlined text-xl" aria-hidden="true">add_circle</span>{{ count($passengers) ? 'Agregar otro pasajero' : 'Agregar pasajero' }}</span>
                        <span class="material-symbols-outlined text-xl" aria-hidden="true">chevron_right</span>
                    </button>

                    @if($selectedCount >= $limit)

                        <p class="mt-3 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm leading-relaxed text-amber-800 dark:border-amber-800 dark:bg-amber-950 dark:text-amber-200">{{ $limit === 0 ? 'Este viaje no tiene asientos disponibles.' : 'Alcanzaste el límite de este viaje. Desmarca un pasajero para seleccionar otro.' }}</p>

                    @else

                        <p class="mt-2 px-2 text-xs text-slate-500 dark:text-slate-400">Puedes seleccionar hasta {{ $limit }} {{ $limit === 1 ? 'pasajero' : 'pasajeros' }} para este viaje.</p>

                    @endif

                    @error('selection')<p role="alert" class="mt-3 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror

                </div>

            </section>

            <section aria-labelledby="contact-title" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-background-dark sm:p-6">

                <h2 id="contact-title" class="flex items-center gap-2 text-lg font-bold"><span class="material-symbols-outlined text-primary" aria-hidden="true">contact_mail</span>Contacto de la reserva</h2>
                <p class="mb-5 mt-1 text-sm text-slate-500 dark:text-slate-400">Un solo contacto para los boletos de todos los pasajeros.</p>

                <div class="space-y-4">

                    <div>

                        <label for="booking-email" class="mb-1.5 block text-sm font-semibold">Correo electrónico</label>

                        <input id="booking-email" type="email" autocomplete="email" wire:model="email" placeholder="correo@ejemplo.com" maxlength="254" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" aria-describedby="booking-email-error" class="passenger-input">

                        <p id="booking-email-error" class="mt-1 text-sm text-red-600 dark:text-red-400">@error('email'){{ $message }}@enderror</p>

                    </div>

                    <div>

                        <label for="booking-phone" class="mb-1.5 block text-sm font-semibold">Número de teléfono</label>

                        <input id="booking-phone" type="tel" autocomplete="tel" wire:model="phone" placeholder="+58 412 000 0000" maxlength="20" aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}" aria-describedby="booking-phone-error" class="passenger-input">

                        <p id="booking-phone-error" class="mt-1 text-sm text-red-600 dark:text-red-400">@error('phone'){{ $message }}@enderror</p>

                    </div>

                </div>

            </section>

        </div>

        <aside class="space-y-5 lg:sticky lg:top-24">

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-background-dark sm:p-6">

                <div class="mb-5 flex items-center justify-between gap-3">

                    <h2 class="flex items-center gap-2 text-lg font-bold"><span class="material-symbols-outlined text-primary" aria-hidden="true">{{ session('selection.trip.transportIcon', 'directions_bus') }}</span>Tu viaje de ida</h2>

                    <button type="button" wire:click="go('/viaje')" class="text-sm font-semibold text-primary hover:underline">Ver detalles</button>

                </div>

                <p class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ session('selection.trip.transportLabel', 'Autobús') }} · {{ session('selection.trip.operator') }} · {{ session('selection.trip.service') }}</p>

                @if(session('selection.trip.departureType') === 'when_full')

                    <p class="mb-4 rounded-lg bg-amber-50 p-3 text-xs text-amber-800 dark:bg-amber-950 dark:text-amber-200">Salida al completar puestos. Las horas de salida y llegada son estimadas.</p>

                @endif

                <div class="grid grid-cols-[1fr_auto_1fr] items-start gap-3">

                    <div>

                        <p class="text-lg font-bold">{{ session('selection.trip.originTime') }}</p>
                        <p class="mt-1 text-sm font-medium">{{ session('selection.trip.originLabel') }}</p>

                    </div>

                    <span class="material-symbols-outlined pt-1 text-primary" aria-hidden="true">arrow_forward</span>

                    <div class="text-right">

                        <p class="text-lg font-bold">{{ session('selection.trip.destinationTime') }}</p>
                        <p class="mt-1 text-sm font-medium">{{ session('selection.trip.destinationLabel') }}</p>

                    </div>

                </div>

                <p class="mt-5 flex items-center gap-2 border-t border-slate-100 pt-4 text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400"><span class="material-symbols-outlined text-lg" aria-hidden="true">calendar_month</span>{{ session('selection.fecha') }}</p>

            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-background-dark sm:p-6" aria-live="polite">

                <h2 class="mb-5 text-lg font-bold">Resumen de pago</h2>
                <dl class="space-y-3 text-sm">

                    <div class="flex justify-between gap-3">

                        <dt class="text-slate-500 dark:text-slate-400">Boletos <span class="text-xs">({{ $selectedCount }} × ${{ number_format($ticketPrice, 2) }})</span></dt><dd class="font-semibold">${{ number_format($ticketPrice * $selectedCount, 2) }}</dd>

                    </div>

                    <div class="flex justify-between gap-3">

                        <dt class="text-slate-500 dark:text-slate-400">Costo de servicio</dt><dd class="font-semibold">${{ number_format(1.5 * $selectedCount, 2) }}</dd>

                    </div>

                    <div class="flex items-center justify-between gap-3 border-t border-slate-200 pt-4 dark:border-slate-700">

                        <dt class="text-base font-bold">Total a pagar</dt><dd class="text-2xl font-bold text-primary">${{ number_format($total, 2) }}</dd>

                    </div>

                </dl>
                <p class="mt-2 text-right text-xs text-slate-400">Tarifa de demostración</p>

            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-background-dark sm:p-6">

                <h2 class="mb-3 flex items-center gap-2 text-sm font-bold"><span class="material-symbols-outlined text-xl text-primary" aria-hidden="true">sell</span>¿Tienes un cupón de descuento?</h2>

                <form wire:submit="applyCoupon" class="flex gap-2">

                    <label for="coupon-code" class="sr-only">Código de descuento</label>

                    <input id="coupon-code" wire:model="coupon" placeholder="Ingresa tu código" class="passenger-input min-w-0 flex-1 uppercase">

                    <button type="submit" wire:loading.attr="disabled" class="rounded-lg bg-primary/10 px-4 text-sm font-bold text-primary hover:bg-primary/20 disabled:opacity-50">Aplicar</button>

                </form>

                @error('coupon')<p role="alert" class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror

            </section>

        </aside>

    </div>

    <footer class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white shadow-[0_-4px_24px_rgba(15,23,42,0.04)] dark:border-slate-700 dark:bg-background-dark">

        <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-4 sm:px-6">

            <div aria-live="polite" class="shrink-0">

                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $selectedCount }} {{ $selectedCount === 1 ? 'pasajero seleccionado' : 'pasajeros seleccionados' }}</p>
                <p class="mt-1 text-2xl font-bold">${{ number_format($total, 2) }}</p>

            </div>

            <div class="flex items-center gap-4">

                <button type="button" wire:click="go('/resultados')" class="hidden px-3 py-3 text-sm font-semibold text-slate-500 hover:text-slate-800 dark:hover:text-white sm:block">Volver</button>

                <button type="button" wire:click="proceed" wire:loading.attr="disabled" @disabled($selectedCount === 0 || $selectedCount > $limit) class="flex min-h-12 items-center justify-center gap-2 rounded-lg bg-primary px-5 py-3 text-sm font-bold text-white transition hover:bg-primary/90 disabled:cursor-not-allowed disabled:opacity-40 sm:px-8">Continuar<span class="material-symbols-outlined text-xl" aria-hidden="true">arrow_forward</span></button>

            </div>

        </div>

    </footer>

    @include('partials.passenger-modal')

    <div wire:loading.delay role="status" class="fixed right-4 top-4 z-[100] rounded-lg bg-slate-800 px-4 py-2 text-sm text-white shadow-lg">Actualizando…</div>

</main>
