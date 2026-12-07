<?php

namespace App\Support;

class ImagenCatalogo
{
    public static function url(string $carpeta, int $agencia, ?string $archivo): ?string
    {
        if (! $archivo) {
            return null;
        }
        if (filter_var($archivo, FILTER_VALIDATE_URL) && in_array(parse_url($archivo, PHP_URL_SCHEME), ['https', 'http'], true)) {
            return $archivo;
        }
        if (basename($archivo) !== $archivo || strpbrk($archivo, ":\\\0") !== false || in_array($archivo, ['.', '..'], true)) {
            return null;
        }

        return rtrim(config('catalogo.media_url'), '/').'/'.$carpeta.'/'.$agencia.'/'.rawurlencode($archivo);
    }
}
