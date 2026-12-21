<?php

return [
    'livewire_allowed_origins' => env('LIVEWIRE_ALLOWED_ORIGINS','http://localhost:8000,https://zarpitravel.com'),

    // El primer exceso activa un bloqueo de Livewire de 24 horas.
    'livewire_block_seconds' => 86_400,

    'livewire_burst_limit' => (int) env('LIVEWIRE_BURST_LIMIT', 30), // Por IP / 10 segundos.
    'livewire_ip_limit' => (int) env('LIVEWIRE_IP_LIMIT', 180), // Por IP / minuto.
    'livewire_identity_limit' => (int) env('LIVEWIRE_IDENTITY_LIMIT', 180), // Por identidad / minuto.
];
