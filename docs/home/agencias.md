# Agencias asociadas

`HomeService::agencias(20)` obtiene agencias activas sin bloqueo por cobranza desde la base, con ID, nombre y `logo_url`. `resources/views/components/home/agencies.blade.php` recibe ese arreglo como `$agencies` y muestra un carrusel de logos; si falta el logo, presenta el nombre.

Cada agencia enlaza a `/agencias/{agencia_slug}` mediante `agencias.show`, usando el campo `agencias.slug` persistido (por ejemplo `/agencias/beachcamp`). El enlace Ver más abre `/agencias`, servido por `Catalogos\Agencias`. Estos enlaces permanecen en el dominio actual; no existe una redirección automática al dominio propio de la agencia.

Las flechas usan `desplazarAgencias()` y `desplazarCarrusel()` de `home.filtro-script`, con desplazamiento nativo, estados vacíos y preferencia de movimiento reducido. Las reglas por dominio se aplican antes de preparar los datos.

Los antiguos logos de ejemplo de la maqueta no son el origen del catálogo actual. La cantidad real depende de los registros publicados y del límite de consulta.

En el catálogo `/agencias`, `agencias.css` centra el logo dentro de una zona flex de altura definida (200 px en escritorio y 160 px en móvil), con `object-fit: contain` y límites al tamaño de imagen. Esto conserva las proporciones y evita que un logo cuadrado desborde su tarjeta.
