{{-- CAMPO DE COMENTARIO DEL VIAJE O DE UN GUÍA. --}}
@use('App\Models\Valoracion')
@props(['campo', 'etiqueta', 'opcional' => true])

@php($id = 'calificacion-'.str_replace('.', '-', $campo))

<div>

    <label for="{{ $id }}" class="calificacion-etiqueta">
        {{ $etiqueta }}
        <span>{{ $opcional ? 'Opcional · ' : '' }}Máx. {{ Valoracion::MAX_CARACTERES_COMENTARIO }} caracteres</span>
    </label>

    <textarea id="{{ $id }}" wire:model="{{ $campo }}" rows="3" maxlength="{{ Valoracion::MAX_CARACTERES_COMENTARIO }}" class="calificacion-campo"
        @error($campo) aria-invalid="true" @enderror></textarea>

    @error($campo)

        <p role="alert" class="calificacion-error">{{ $message }}</p>

    @enderror

</div>
