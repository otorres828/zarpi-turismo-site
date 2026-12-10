# Próximas programaciones y ofertas

El home general recibe ofertas reales de `OfertaPublica::searchStore(perPage: 12)`, transformadas por `OfertaCardResource`. `home.programaciones` presenta las tarjetas compartidas de `programaciones.tarjeta`: salida, destino, agencia, categoría, fecha, duración, precio y personas incluidas.

El carrusel mantiene navegación lateral y táctil. Cada enlace se genera con `route('programaciones.show', ...)`, usando el slug o ID de salida y `opcion = oferta_id`. `oferta_id` identifica `programacion_paquetes.id`, no el paquete base.

El home de agencia reutiliza `home.programaciones` y `programaciones.tarjeta`, los mismos componentes de Zarpi. El componente anterior `home.proximos-viajes` se eliminó. Conserva el ID `proximos-viajes` para las anclas del hero y footer, y activa el filtro local por nombre de salida o paquete. `HomeService` selecciona hasta tres programaciones futuras publicadas y sus ofertas que caben en la capacidad disponible calculada. La ruta de detalle es la misma en Zarpi y en una tienda; el contexto limita los datos.

No hay una página de categoría registrada en `/categorias/{categoria}`. Los accesos por categoría llevan a resultados filtrados. Tampoco se confirma una compra al abrir una tarjeta: la selección del detalle permanece en sesión. [Detalle y alcance](../modulos/viajes/detalle-programacion.md).

`OfertaPublica::tarjetas()` comparte los campos SQL y `OfertaCardResource` el formato de las tarjetas entre ambos homes y resultados. El enlace Ver más del home de agencia incluye su filtro de agencia, incluso si la portada se visita desde Zarpi. Las flechas del carrusel toman el primer elemento visible al desplazar, para respetar la búsqueda local.
