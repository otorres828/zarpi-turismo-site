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

        return self::conOferta($salida) ?? $salida;
    }

    public static function buscar(string $slug): array
    {
        $salida = collect(self::salidas())->firstWhere('slug', $slug);
        abort_if($salida === null, 404);

        return $salida;
    }

    public static function conOferta(array $salida, array $categorias = [], string $precioHasta = ''): ?array
    {
        $coincidencias = collect($salida['paquetes'])->filter(function (array $paquete) use ($salida, $categorias, $precioHasta) {
            $categoria = $paquete['categoria'] ?? $salida['categoria'];

            return ($categorias === [] || in_array($categoria, $categorias, true))
                && ($precioHasta === '' || $paquete['precio'] <= (float) $precioHasta);
        })->sortBy('precio');

        if ($coincidencias->isEmpty()) {
            return null;
        }

        $oferta = $coincidencias->first();
        $categoria = $oferta['categoria'] ?? $salida['categoria'];

        return [
            ...$salida,
            'paquete_inicial' => $coincidencias->keys()->first(),
            'precio' => $oferta['precio'],
            'personas' => $oferta['personas_incluidas'],
            'categoria_nombre' => collect(config('home-turismo.categorias'))->firstWhere('id', $categoria)['nombre'] ?? $salida['categoria_nombre'],
        ];
    }
}
