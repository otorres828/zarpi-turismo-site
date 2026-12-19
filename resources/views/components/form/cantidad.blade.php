{{--
    CAMPO DE CANTIDAD
    Vincula una cantidad entera con su etiqueta y el mensaje de validación del formulario.
--}}
@props(['label', 'campo'])

<label>
    {{ $label }}

    <input type="number" step="1" {{ $attributes }}>

</label>

@error($campo)

    <p role="alert">{{ $message }}</p>

@enderror