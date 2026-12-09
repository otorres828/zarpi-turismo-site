# Footer

La vista compartida es `resources/views/components/home/footer.blade.php`; sus estilos están en `resources/css/footer.css`.

La identidad general es Zarpi Travel. Presenta destinos, agencias, guía y páginas informativas o legales, además del copyright y correo de contacto. Las rutas internas usan `wire:navigate`.

El componente acepta `$agencia`. Cuando se le pasa, muestra el nombre de agencia, acceso a próximas salidas, enlace de regreso y teléfono público, si existe. El home de agencia lo pasa explícitamente; no debe suponerse que todos los footers de una tienda reciben automáticamente ese arreglo.

La navegación por dominio no convierte este footer en un servicio de reservas ni en una redirección automática al sitio general.
