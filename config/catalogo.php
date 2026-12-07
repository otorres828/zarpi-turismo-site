<?php

return [
    // En despliegues compartidos se usa la conexión principal con su configuración SSL.
    'conexion' => env('CATALOGO_DB_DATABASE') && env('DB_CONNECTION') === 'mysql' ? 'catalogo_mysql' : null,
    'media_url' => env('CATALOGO_MEDIA_URL', env('AWS_URL') ?: 'https://fls-a35668ed-565d-4e63-9dc8-d6cd2a89781c.laravel.cloud'),
];
