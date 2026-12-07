<?php

namespace App\Support;

use App\Services\ProgramacionService;

class ProgramacionCatalogo
{
    public static function salidas(?string &$mensaje = null): array
    {
        $servicio = app(ProgramacionService::class);
        $respuesta = $servicio->obtenerProgramaciones();
        $mensaje = $respuesta['mensaje'];

        return array_map($servicio->prepararDetalle(...), $respuesta['datos']);
    }

    public static function buscar(int $agencia, int $programacionId): array
    {
        $servicio = app(ProgramacionService::class);
        $respuesta = $servicio->obtenerDetalleViaje($agencia, $programacionId);
        if ($respuesta['estado'] !== 200) {
            abort(in_array($respuesta['estado'], [404, 429], true) ? $respuesta['estado'] : 503, $respuesta['mensaje']);
        }
        $datos = $respuesta['datos'];
        abort_unless((int) $datos['agencia']['id'] === $agencia, 404);

        return $servicio->prepararDetalle($datos);
    }

    public static function ofertas(array $salidas): array
    {
        $ofertas = [];
        foreach ($salidas as $salida) {
            $datosSalida = array_diff_key($salida, ['paquetes' => true, 'galeria' => true]);
            foreach ($salida['paquetes'] as $id => $paquete) {
                $ofertas[] = [
                    ...$datosSalida,
                    'total_paquetes' => count($salida['paquetes']),
                    'paquete_id' => (string) $id,
                    'nombre_paquete' => $paquete['nombre'],
                    'categoria' => $paquete['categoria'],
                    'categoria_nombre' => $paquete['categoria_nombre'],
                    'precio' => $paquete['precio'],
                    'personas' => $paquete['personas_incluidas'],
                    'duracion' => $paquete['duracion'],
                    'imagen_url' => $paquete['imagen_card_url'],
                ];
            }
        }

        return $ofertas;
    }
}
