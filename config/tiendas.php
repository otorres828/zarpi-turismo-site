<?php

return [
    // Los demás hosts deben coincidir con el dominio de una agencia activa.
    'platform_hosts' => array_values(array_unique(array_filter([
        strtolower((string) parse_url(env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        'localhost',
        '127.0.0.1',
        ...array_map('trim', explode(',', strtolower(env('PLATFORM_HOSTS', '')))),
    ]))),
];
