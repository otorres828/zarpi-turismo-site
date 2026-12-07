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

    public static function buscar(int $agencia, string $slug): array
    {
        $servicio = app(ProgramacionService::class);
        $catalogo = $servicio->obtenerProgramaciones(['agencia_id' => $agencia, 'slug' => $slug]);
        if ($catalogo['estado'] !== 200) {
            abort($catalogo['estado'] === 429 ? 429 : 503, $catalogo['mensaje']);
        }
        $entrada = collect($catalogo['datos'])->first(fn ($p) => (int) $p['agencia']['id'] === $agencia && $p['slug'] === $slug);
        abort_if($entrada === null, 404);

        $respuesta = $servicio->obtenerDetalleViaje((int) $entrada['id']);
        if ($respuesta['estado'] !== 200) {
            abort(in_array($respuesta['estado'], [404, 429], true) ? $respuesta['estado'] : 503, $respuesta['mensaje']);
        }
        $datos = $respuesta['datos'];
        abort_unless((int) $datos['agencia']['id'] === $agencia && $datos['slug'] === $slug, 404);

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
