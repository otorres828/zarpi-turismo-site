<?php

namespace App\Support;

/** Prepara las líneas de una selección provisional; no persiste datos ni retiene cupos. */
class SeleccionSalida
{
    // Prepara el resumen visual en centavos a partir de los precios del servidor, no de importes del cliente.
    public static function lineas(array $cantidades, array $programacion): array
    {
        $lineas = [];
        foreach ($cantidades as $id => $cantidad) {
            $paquete = $programacion['paquetes'][$id];
            $lineas[$id] = [
                'salida' => $programacion['nombre'],
                'paquete' => $paquete['nombre'],
                'cantidad' => $cantidad,
                'personas' => $cantidad * $paquete['personas_incluidas'],
                'precio_centavos' => (int) round($paquete['precio'] * 100),
            ];
        }

        return $lineas;
    }
}
