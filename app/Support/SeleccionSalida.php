<?php

namespace App\Support;

/** Lee la selección provisional de ofertas guardada en sesión; no crea reservas ni retiene cupos. */
class SeleccionSalida
{
    public static function cantidades(int $programacionId, array $paquetes): array
    {
        // $programacionId agrupa la selección; las claves de $paquetes son IDs de programacion_paquetes.
        $cantidades = session('turismo.selecciones.'.$programacionId);
        if ($cantidades === null) {
            // Recupera las selecciones de sesiones anteriores, agrupadas por salida.
            $cantidades = [];
            foreach ($paquetes as $id => $paquete) {
                $cantidades[$id] = session('turismo.carrito.'.$programacionId.':'.$id.'.cantidad', 0);
            }
        }

        // Solo conserva ofertas presentes en el detalle publicado y cantidades de 1 a 99.
        return array_filter(array_intersect_key($cantidades, $paquetes), fn ($cantidad) => $cantidad >= 1 && $cantidad <= 99);
    }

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
