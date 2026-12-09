<?php

namespace App\Support;

class TiendaAgencia
{
    public static function datos(): ?array
    {
        return request()->attributes->get('tienda_agencia');
    }

    public static function id(): ?int
    {
        return self::datos()['id'] ?? null;
    }

    public static function comprobar(int $agenciaId): void
    {
        abort_if(self::id() !== null && self::id() !== $agenciaId, 404);
    }
}
