{{-- Campo de contraseña con visibilidad independiente y mensaje de validación. --}}
@props(['nombre', 'etiqueta', 'autocomplete', 'ayuda' => null])

<div x-data="{ visible: false }">

    <label for="{{ $nombre }}">{{ $etiqueta }}</label>

    <div class="cuenta-clave">

        <input id="{{ $nombre }}" name="{{ $nombre }}" type="password" :type="visible ? 'text' : 'password'"
            autocomplete="{{ $autocomplete }}" required
            @if ($ayuda || $errors->has($nombre)) aria-describedby="{{ trim(($ayuda ? $nombre.'-ayuda ' : '').($errors->has($nombre) ? $nombre.'-error' : '')) }}" @endif
            @error($nombre) aria-invalid="true" @enderror>

        <button type="button" @click="visible = !visible" :aria-pressed="visible.toString()"
            aria-label="Mostrar {{ mb_strtolower($etiqueta) }}" aria-controls="{{ $nombre }}">
            <span class="material-symbols-outlined" aria-hidden="true" x-text="visible ? 'visibility_off' : 'visibility'">visibility</span>
        </button>

    </div>

    @if ($ayuda) <span class="cuenta-ayuda" id="{{ $nombre }}-ayuda">{{ $ayuda }}</span> @endif

    @error($nombre) <small id="{{ $nombre }}-error">{{ $message }}</small> @enderror

</div>
