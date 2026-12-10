# HomeService

Archivo: [HomeService.php](../../app/Services/HomeService.php). Consulta directamente la base de datos del entorno; ya no consume `GET /v1/agencias/{id}/home`.

## Métodos

| Método | Resultado |
| --- | --- |
| `agenciasPublicas()` privado | Base de agencias activas, sin bloqueo por cobranza y restringida al dominio cuando hay tienda |
| `agencias($limite)` | ID, nombre, slug persistido y URL de logo, ordenados por nombre e ID |
| `destinos($limite)` | Destinos activos unidos a agencias permitidas, con estado e imagen |
| `idPorSlug($slug)` | Resuelve el ID desde el slug publicado, respetando el dominio y devolviendo 404 si no existe |
| `agencia($agenciaId)` | Identidad, banner, destacado, próximas salidas y destinos valorados de una agencia |
| `proximosViajes($agenciaId)` privado | Ofertas de hasta tres próximas programaciones con capacidad para el paquete |

`agencia()` comprueba el contexto con `TiendaAgencia::comprobar()` y responde 404 si la agencia no está publicada. El banner principal procede de `banner_tops`; el destacado se consulta mediante el modelo `BannerDestacado` y `bannerDestacado()`, con `principal = 1` y estado activo. Un destacado asociado a una oferta exige que esta siga publicada. En un banner asociado, el título se obtiene del nombre de la programación y el botón enlaza a su oferta en la ruta local. Un banner independiente conserva su enlace solo con HTTP/HTTPS válido. El color de destacado admite únicamente hexadecimal válido.

Los destinos valorados se calculan con `valoraciones`, se ordenan por promedio, cantidad e ID y se limitan a cuatro. Las próximas salidas utilizan `OfertaPublica::cuposRetenidos()`; esta consulta no crea ni bloquea reservas. `ImagenCatalogo` prepara las URLs; el banner tiene un respaldo relativo al origen configurado del CRM cuando no hay imagen.

`Home` usa este servicio para el catálogo general o, en el dominio de una agencia, para su portada. `HomeAgencia` lo usa en `/agencias/{agencia_slug}` y en su reintento. [Ejemplo detallado de destinos](../logica/dominios.md).

`proximos_viajes` usa el mismo arreglo de tarjetas de `OfertaCardResource` que el home general: `id` identifica la programación y `oferta_id` la oferta. La consulta `OfertaPublica::tarjetas()` comparte los campos; conserva la selección de tres programaciones distintas y sus ofertas con cupos suficientes. Ya no se entrega un formato visual específico para la cuadrícula antigua de agencia.
