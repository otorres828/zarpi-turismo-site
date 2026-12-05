@props(['pasajeros', 'mostrarQr' => false])

<section>

    <div class="mb-4 flex items-end justify-between gap-4">

        <div>

            <h2 class="text-xl font-black tracking-tight text-slate-950">
                Tus boletos
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Cada pasajero cuenta con su propio boleto de viaje.
            </p>

        </div>

        <span class="inline-flex h-8 min-w-8 items-center justify-center rounded-full bg-blue-50 px-2.5 text-xs font-bold text-[#0091FF]">
            {{ count($pasajeros) }}
        </span>

    </div>

    <div class="space-y-4">

        @forelse ($pasajeros as $pasajero)

            <x-checkout.viaje.boleto-pasajero
                :pasajero="$pasajero"
                :mostrar-qr="$mostrarQr"
                :numero="$loop->iteration"
            />

        @empty

            <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">

                <span class="material-symbols-outlined text-4xl text-slate-300">
                    confirmation_number
                </span>

                <p class="mt-3 text-sm font-bold text-slate-700">
                    No hay boletos disponibles
                </p>

            </div>

        @endforelse

    </div>

</section>