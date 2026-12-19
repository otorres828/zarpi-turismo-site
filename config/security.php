<?php

return [
    'livewire_allowed_origins' => env('LIVEWIRE_ALLOWED_ORIGINS','https://zarpitravel.com'),

    // Límites temporales (429), no bloqueos permanentes. Ajustar según tráfico real.
    'livewire_burst_limit' => (int) env('LIVEWIRE_BURST_LIMIT', 30), // Por IP / 10 segundos.
    'livewire_ip_limit' => (int) env('LIVEWIRE_IP_LIMIT', 180), // Por IP / minuto.
    'livewire_identity_limit' => (int) env('LIVEWIRE_IDENTITY_LIMIT', 180), // Por identidad / minuto.
];
