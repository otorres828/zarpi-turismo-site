# Orientación y banner destacado

`resources/views/components/home/journey.blade.php` conserva los tres pasos de orientación del home general. Su llamada final abre el correo de contacto de Zarpi; no crea una reserva.

## Banner destacado de agencia

El home de agencia muestra `home.banner-destacado` inmediatamente después de Próximas salidas y antes de los destinos mejor valorados. La imagen ocupa el fondo del banner; los textos, precio y botón aparecen superpuestos sobre un degradado que mantiene la legibilidad en escritorio y móvil.

`HomeService::bannerDestacado()` consulta el modelo `BannerDestacado`, tabla `banners_destacados`. El scope `principalDeAgencia($agenciaId)` exige la agencia solicitada, `principal = 1` y estado activo. Si no hay un registro permitido, no imprime el bloque. No crea promociones de ejemplo en la base de datos.

| Atributo | Presentación |
| --- | --- |
| `imagen` | Fondo resuelto con `ImagenCatalogo` en la carpeta `banners_destacados` de la agencia |
| `titulo_resaltado` | Texto superior destacado |
| `color_titulo_resaltado` | Color del destacado, si es hexadecimal de tres o seis dígitos |
| `titulo` | Título del banner independiente |
| `subtitulo` | Descripción debajo del título |
| `precio` | Precio configurado, con formato USD |
| `titulo_boton` | Etiqueta del botón, con respaldo si no hay texto |
| `link` | Destino HTTP/HTTPS del banner independiente |
| `programacion_paquete_id` | Oferta asociada que determina título y enlace cuando existe |

Los textos se escapan con Blade. Un color no válido no se interpola como CSS y los enlaces de esquemas distintos de HTTP/HTTPS se descartan. Si no hay imagen válida, se conserva el fondo marino y el contenido.

## Banner asociado a una oferta

`programacion_paquete_id` identifica una oferta de `programacion_paquetes`, no el ID de un paquete base. Debe estar publicada y pertenecer a la agencia del banner. Una oferta ajena o no disponible impide mostrar ese banner.

Cuando hay una oferta válida, el título muestra **el nombre de la programación**, aunque `titulo` esté vacío. El botón se genera con `programaciones.show`, el slug de la programación y `opcion = oferta_id`, en el dominio actual y con navegación Livewire. Ese enlace sustituye al campo `link` del registro. Los otros atributos de promoción, incluido su precio configurado, se conservan.

Un banner independiente utiliza su título y enlace configurados; el enlace externo abre una pestaña nueva con `noopener noreferrer`. Mostrar un banner no crea una reserva, retiene cupos ni confirma el pago.

## Archivos y verificación

- Modelo: `app/Models/BannerDestacado.php`; su relación `oferta()` apunta a `OfertaPublica`, modelo de `programacion_paquetes`.
- Consulta y preparación: `app/Services/HomeService.php`.
- Vista: `resources/views/components/home/banner-destacado.blade.php`.
- Estilos: selectores `home-featured-*` en `resources/css/home.css`.
- Pruebas: `TiendaAgenciaTest` cubre orden de secciones, atributos, nombre de programación sin título manual, agencia, publicación y escape de textos, colores y enlaces.
