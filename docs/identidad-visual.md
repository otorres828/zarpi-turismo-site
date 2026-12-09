# Identidad visual del sitio Zarpi Travel

La referencia vigente es el CSS del sitio, no los layouts administrativos de la documentación anterior. `resources/css/app.css` importa `home.css`, `cabecera.css`, `footer.css` y `tarjeta-paquete.css`.

| Uso | Color |
| --- | --- |
| Marino, texto principal | `#091C3B` |
| Cian, acentos y foco | `#0091FF` |
| Naranja, acciones principales | `#FF6F00` |
| Superficies | Blanco y fondos claros |

`.zarpi-home` define variables de color y la tipografía Plus Jakarta Sans. Los estilos de cabecera, tarjetas, resultados, perfil y detalle viven en sus archivos correspondientes. Los estados de error o éxito conservan su significado visual.

`layouts.home` imprime el header general o el de agencia según el contexto. `layouts.auth` usa una cabecera independiente de solo logo. Las clases y límites explícitos de ancho de las imágenes deben mantenerse para no mostrar el logo a tamaño original.

Las imágenes públicas de presentación y sus créditos están en [Créditos](home/creditos.md). Las portadas y logos del catálogo se obtienen de sus registros mediante `ImagenCatalogo` y `catalogo.media_url`.

No se atribuye una revisión visual de todas las pantallas a esta actualización de documentación. Para cambios de estilos, ejecutar el build y revisar las pantallas afectadas en sus tamaños correspondientes.
