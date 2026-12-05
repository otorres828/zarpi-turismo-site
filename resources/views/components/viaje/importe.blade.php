@props(['etiqueta', 'usd', 'bs', 'total' => false, 'destacado' => false, 'detalle' => null])

<div class="col-span-3 grid grid-cols-subgrid items-baseline gap-x-3 {{ $total ? 'mt-1 border-t border-slate-200 pt-4 font-bold' : '' }}">

    <dt class="{{ $destacado ? 'text-base' : '' }}">
        {{ $etiqueta }}
        {{ $slot }}
        @if ($detalle)
            <span class="block whitespace-nowrap text-xs font-normal text-slate-500 sm:ml-1 sm:inline">{{ $detalle }}</span>
        @endif
    </dt>

    <dd class="col-span-2 grid grid-cols-subgrid items-baseline gap-x-3 text-right tabular-nums">
        <span class="whitespace-nowrap font-semibold {{ $total ? 'text-[#0091FF]' : '' }} {{ $destacado ? 'text-lg font-bold' : '' }}">{{ $usd }} USD</span>
        <span class="whitespace-nowrap text-xs text-slate-500">{{ $bs }} Bs</span>
    </dd>

</div>
