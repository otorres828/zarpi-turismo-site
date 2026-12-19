@props(['nombre', 'etiqueta', 'tipo' => 'text', 'autocomplete' => 'off'])

<div class="space-y-2">

    <label for="registro-{{ $nombre }}" class="block text-sm font-semibold">{{ $etiqueta }}</label>

    <input
        id="registro-{{ $nombre }}"
        name="{{ $nombre }}"
        wire:model="{{ $nombre }}"
        type="{{ $tipo }}"
        @if ($tipo === 'password') x-bind:type="mostrarPassword ? 'text' : 'password'" @endif
        autocomplete="{{ $autocomplete }}"
        maxlength="{{ in_array($nombre, ['name', 'lastname']) ? 120 : 255 }}"
        aria-invalid="{{ $errors->has($nombre) ? 'true' : 'false' }}"
        @if ($errors->has($nombre)) aria-describedby="registro-{{ $nombre }}-error" @endif
        class="h-12 w-full rounded-xl border px-4 text-sm outline-none focus:border-[#0091FF] focus:ring-2 focus:ring-[#0091FF]/10 {{ $errors->has($nombre) ? 'border-red-400' : 'border-slate-200' }}"
    >

    @error($nombre)

        <p id="registro-{{ $nombre }}-error" class="text-xs text-red-600" role="alert">{{ $message }}</p>

    @enderror

</div>
