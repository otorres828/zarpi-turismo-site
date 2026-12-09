<?php

return [
    // Dominios del catálogo general de Zarpi: el host de APP_URL, los locales y PLATFORM_HOSTS separados por comas.
    // No incluir aquí dominios de agencias: se guardan sin protocolo ni ruta en agencias.dominio.
    // Si el host no está en esta lista, ResolveAgenciaDomain exige una agencia activa coincidente o devuelve 404.
    'platform_hosts' => array_values(array_unique(array_filter([
        strtolower((string) parse_url(env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        'localhost',
        '127.0.0.1',
        ...array_map('trim', explode(',', strtolower(env('PLATFORM_HOSTS', '')))),
    ]))),
];
