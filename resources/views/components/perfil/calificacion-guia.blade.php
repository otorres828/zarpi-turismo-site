{{-- OPINIÓN INDIVIDUAL SOBRE UN GUÍA ASIGNADO A LA PROGRAMACIÓN. --}}
@props(['guia'])

@php($campo = 'guias.'.$guia->id)

<details {{ $attributes->class('calificacion-guia') }} wire:ignore.self>

    <summary>
        <span class="calificacion-guia-avatar material-symbols-outlined" aria-hidden="true">person</span>
        <span>{{ $guia->nombre }}</span>
        <span class="calificacion-guia-flecha material-symbols-outlined" aria-hidden="true">expand_more</span>
    </summary>

    <div class="calificacion-guia-campos">

        <x-perfil.calificacion-estrellas
            :campo="$campo.'.puntuacion'"
            etiqueta="Puntuación del guía (opcional)"
        />

        <div>

            <label for="guia-sentimiento-{{ $guia->id }}" class="calificacion-etiqueta">Tipo de opinión</label>

            <select id="guia-sentimiento-{{ $guia->id }}" wire:model="{{ $campo }}.sentimiento" class="calificacion-campo"
                @error($campo.'.sentimiento') aria-invalid="true" @enderror>
                <option value="">Selecciona una opción</option>
                <option value="positivo">Positiva</option>
                <option value="negativo">Negativa</option>
            </select>

            @error($campo.'.sentimiento')

                <p role="alert" class="calificacion-error">{{ $message }}</p>

            @enderror

        </div>

        <x-perfil.calificacion-comentario
            :campo="$campo.'.comentario'"
            etiqueta="Comentario sobre el guía"
            :opcional="false"
        />

    </div>

</details>
