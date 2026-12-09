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

    public static function programacion(int $agenciaId, int|string $programacion, int|string|null $oferta = null): string
    {
        self::comprobar($agenciaId);
        $parametros = ['programacion_id' => $programacion];
        if ($oferta !== null) {
            $parametros['opcion'] = $oferta;
        }

        return self::id() !== null
            ? route('programaciones.show', $parametros)
            : route('agencias.programaciones.show', ['agencia_id' => $agenciaId] + $parametros);
    }
}
