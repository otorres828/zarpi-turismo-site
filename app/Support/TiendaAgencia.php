<?php

namespace App\Support;

/**
 * Acceso al contexto que ResolveAgenciaDomain guardó en la petición actual.
 * null significa Zarpi general; un ID significa que estamos dentro de una tienda.
 * Este soporte no consulta la base, no inicia sesión ni filtra consultas por sí solo.
 */
class TiendaAgencia
{
    // Recupera el arreglo 'tienda_agencia' con id, nombre, logo, teléfono público y colores del CRM, o null.
    public static function datos(): ?array
    {
        return request()->attributes->get('tienda_agencia');
    }

    // Los servicios y modelos usan este ID para añadir su condición por agencia cuando corresponda.
    public static function id(): ?int
    {
        return self::datos()['id'] ?? null;
    }

    // Evita abrir una agencia distinta dentro de una tienda. En Zarpi permite consultar cualquier agencia.
    public static function comprobar(int $agenciaId): void
    {
        abort_if(self::id() !== null && self::id() !== $agenciaId, 404);
    }
}
