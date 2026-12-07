<?php

namespace App\Support;

class ProgramacionCatalogo
{
    public static function salidas(): array
    {
        $salidas = collect(config('home-turismo.programaciones', []));
        $repeticiones = $salidas->countBy(fn (array $salida) => (string) str($salida['nombre'])->slug());

        return $salidas->map(function (array $salida) use ($repeticiones) {
            $nombre = (string) str($salida['nombre'])->slug();
            $slug = $nombre;
            if ($repeticiones[$nombre] > 1) {
                $identificador = $salida['id'] ?? $salida['agencia_id'].'-'.$salida['fecha'];
                $slug = (string) str($nombre.'-'.$identificador)->slug();
            }
            $salida['slug'] ??= $slug;

            return self::preparar($salida);
        })->values()->all();
    }

    public static function preparar(array $salida): array
    {
        $duracionSalida = $salida['duracion'];
        $bannerSalida = asset($salida['imagen_banner_url'] ?? $salida['imagen_banner'] ?? $salida['imagen']);
        $categorias = array_column(config('home-turismo.categorias', []), 'nombre', 'id');

        foreach ($salida['paquetes'] as $id => $oferta) {
            $duracion = $oferta['duracion'] ?? $duracionSalida;
            if (isset($oferta['dias'], $oferta['noches'])) {
                $duracion = trans_choice('1 día|:count días', $oferta['dias'])
                    .' · '.trans_choice('{0} 0 noches|{1} 1 noche|[2,*] :count noches', $oferta['noches']);
            }

            $salida['paquetes'][$id]['imagen_banner_url'] = asset($oferta['imagen_banner_url'] ?? $oferta['imagen_card_url'] ?? $oferta['imagen_url'] ?? $bannerSalida);
            $salida['paquetes'][$id]['duracion'] = $duracion;
            $categoria = $oferta['categoria'] ?? $salida['categoria'];
            $salida['paquetes'][$id]['categoria'] = $categoria;
            $salida['paquetes'][$id]['categoria_nombre'] = $categorias[$categoria] ?? $salida['categoria_nombre'];
            $salida['paquetes'][$id]['imagen_card_url'] = asset($oferta['imagen_card_url'] ?? $oferta['imagen_url'] ?? $salida['imagen']);
        }

        $destino = collect(config('home-turismo.destinos', []))->firstWhere('id', $salida['destino_id'] ?? 0);
        $portada = $destino['imagen'] ?? $salida['imagen'];
        $salida['portada_destino'] = asset($portada);
        $salida['galeria'] = $destino['galeria'] ?? [['imagen' => $portada, 'alt' => $salida['destino']]];
        $salida['imagen_url'] = asset($salida['imagen']);
        $salida['imagen_banner_url'] = $bannerSalida;
        return $salida;
    }

    public static function buscar(string $slug): array
    {
        $salida = collect(self::salidas())->firstWhere('slug', $slug);
        abort_if($salida === null, 404);

        return $salida;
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
