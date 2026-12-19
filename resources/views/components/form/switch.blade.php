<label class="inline-flex cursor-pointer items-center gap-3 text-sm">

    <input type="checkbox" role="switch" {{ $attributes->class(['peer sr-only']) }}>

    <span aria-hidden="true" class="relative h-6 w-11 shrink-0 rounded-full bg-slate-300 transition-colors after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-transform peer-checked:bg-[#0091FF] peer-checked:after:translate-x-5 peer-focus-visible:ring-2 peer-focus-visible:ring-[#0091FF] peer-focus-visible:ring-offset-2"></span>
    <span>{{ $slot }}</span>
</label>
