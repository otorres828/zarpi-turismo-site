<?php

namespace App\Support;

/** Construye URLs de medios del catálogo usando su carpeta y el ID de la agencia propietaria. */
class ImagenCatalogo
{
    public static function url(string $carpeta, int $agencia, ?string $archivo): ?string
    {
        // Sin archivo no inventamos una imagen: el componente decide si muestra un respaldo.
        if (! $archivo) {
            return null;
        }
        // Conserva URLs HTTP/HTTPS completas; un nombre local debe ser un archivo, no una ruta arbitraria.
        if (filter_var($archivo, FILTER_VALIDATE_URL) && in_array(parse_url($archivo, PHP_URL_SCHEME), ['https', 'http'], true)) {
            return $archivo;
        }
        if (basename($archivo) !== $archivo || strpbrk($archivo, ":\\\0") !== false || in_array($archivo, ['.', '..'], true)) {
            return null;
        }

        // CATALOGO_MEDIA_URL aporta el origen; rawurlencode mantiene el nombre dentro de un segmento.
        return rtrim(config('catalogo.media_url'), '/').'/'.$carpeta.'/'.$agencia.'/'.rawurlencode($archivo);
    }
}
