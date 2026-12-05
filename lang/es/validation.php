<?php

return [
    'required' => 'El campo :attribute es obligatorio.', 'email' => 'Introduce un correo electrónico válido.',
    'date' => 'Introduce una fecha válida.', 'date_format' => 'El campo :attribute debe tener el formato :format.',
    'after_or_equal' => 'La fecha debe ser igual o posterior a :date.', 'before_or_equal' => 'La fecha debe ser igual o anterior a :date.',
    'different' => 'El campo :attribute debe ser diferente de :other.', 'in' => 'El valor seleccionado para :attribute no es válido.',
    'digits' => 'El campo :attribute debe contener :digits dígitos.', 'accepted' => 'Debes aceptar :attribute.',
    'unique' => 'Este :attribute ya está registrado.', 'string' => 'El campo :attribute debe ser texto.',
    'array' => 'El campo :attribute debe ser una lista.', 'alpha_num' => 'Usa solamente letras y números para :attribute.',
    'regex' => 'El formato de :attribute no es válido.',
    'min' => ['string' => 'El campo :attribute debe contener al menos :min caracteres.', 'array' => 'Añade al menos :min elemento.'],
    'max' => ['string' => 'El campo :attribute no debe superar :max caracteres.', 'array' => 'Se permiten como máximo :max elementos.'],
    'password' => ['letters' => 'La contraseña debe incluir letras.', 'numbers' => 'La contraseña debe incluir números.'],
    'attributes' => ['name' => 'nombre', 'email' => 'correo electrónico', 'password' => 'contraseña', 'document' => 'documento', 'terms' => 'los términos y condiciones', 'origen' => 'origen', 'destino' => 'destino', 'fecha' => 'fecha de salida', 'reference' => 'referencia', 'code' => 'código de reserva', 'date' => 'fecha de viaje', 'passengers' => 'pasajeros', 'passengers.*.name' => 'nombre del pasajero', 'passengers.*.docNumber' => 'documento', 'passengers.*.email' => 'correo electrónico', 'passengers.*.phone' => 'teléfono', 'passengers.*.birthdate' => 'fecha de nacimiento'],
];
