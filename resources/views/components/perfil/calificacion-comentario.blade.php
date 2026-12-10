{{-- CAMPO DE COMENTARIO DEL VIAJE O DE UN GUÍA. --}}
@props(['campo', 'etiqueta', 'opcional' => true])

@php($id = 'calificacion-'.str_replace('.', '-', $campo))

<div>
    <label for="{{ $id }}" class="calificacion-etiqueta">
        {{ $etiqueta }}
        @if ($opcional)
            <span>Opcional</span>
        @endif
    </label>
    <textarea id="{{ $id }}" wire:model="{{ $campo }}" rows="3" maxlength="5000" class="calificacion-campo"
        @error($campo) aria-invalid="true" @enderror></textarea>

    @error($campo)
        <p role="alert" class="calificacion-error">{{ $message }}</p>
    @enderror
</div>
