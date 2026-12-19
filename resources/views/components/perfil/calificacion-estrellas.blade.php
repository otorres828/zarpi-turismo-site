{{-- SELECTOR DE UNA A CINCO ESTRELLAS PARA EL VIAJE Y LOS GUÍAS. --}}
@props(['campo', 'etiqueta', 'obligatorio' => false])

<fieldset>

    <legend class="calificacion-etiqueta">{{ $etiqueta }}</legend>

    <div class="calificacion-estrellas">

        @for ($estrellas = 1; $estrellas <= 5; $estrellas++)

            <label>

                <input
                    type="radio"
                    wire:model="{{ $campo }}"
                    name="{{ $campo }}"
                    value="{{ $estrellas }}"
                    class="sr-only"
                    aria-label="{{ $estrellas }} {{ $estrellas === 1 ? 'estrella' : 'estrellas' }}"
                    @error($campo) aria-invalid="true" @enderror
                    @required($obligatorio)
                >

                <span aria-hidden="true">★</span>
            </label>

        @endfor

    </div>

    @error($campo)

        <p role="alert" class="calificacion-error">{{ $message }}</p>

    @enderror

</fieldset>
