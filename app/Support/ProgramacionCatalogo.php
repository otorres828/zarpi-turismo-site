<?php

namespace App\Support;

class ProgramacionCatalogo
{
    public static function preparar(array $salida): array
    {
        $duracionSalida = $salida['duracion'];
        $bannerSalida = asset($salida['imagen_banner_url'] ?? $salida['imagen_banner'] ?? $salida['imagen']);
        $duraciones = [];

        foreach ($salida['paquetes'] as $id => $oferta) {
            $duracion = $oferta['duracion'] ?? $duracionSalida;
            if (isset($oferta['dias'], $oferta['noches'])) {
                $duracion = trans_choice('1 día|:count días', $oferta['dias'])
                    .' · '.trans_choice('{0} 0 noches|{1} 1 noche|[2,*] :count noches', $oferta['noches']);
            }

            $salida['paquetes'][$id]['imagen_banner_url'] = asset($oferta['imagen_banner_url'] ?? $oferta['imagen_card_url'] ?? $oferta['imagen_url'] ?? $bannerSalida);
            $salida['paquetes'][$id]['duracion'] = $duracion;
            $duraciones[] = $duracion;
        }

        $salida['imagen_url'] = asset($salida['imagen']);
        $salida['imagen_banner_url'] = $bannerSalida;
        $salida['duracion_catalogo'] = count(array_unique($duraciones)) > 1
            ? 'Duración según el paquete'
            : ($duraciones[0] ?? $duracionSalida);

        return $salida;
    }
}
