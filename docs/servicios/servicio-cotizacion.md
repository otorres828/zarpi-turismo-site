# CotizacionService y detalle de programación

Archivo: [CotizacionService.php](../../app/Services/CotizacionService.php).

`obtenerDetalleViaje(string $programacion)` acepta un ID o slug terminado en ID. Extrae el número y consulta `OfertaPublica::detalle($id)`; la base `publicadas()` ya limita la agencia si se entra desde una tienda. En Zarpi obtiene la agencia de la salida consultada. No recibe un ID de agencia en la URL ni consulta el antiguo endpoint `/v1/viaje/{tarifaId}/detalle`.

Un ID no numérico, una salida sin ofertas publicadas o un slug que no coincida devuelve estado 404. Un error de consulta SQL se reporta y devuelve 503. `DetalleViaje` convierte el 404 en una respuesta HTTP 404 y permite reintentar los errores de consulta.

`SalidaCollection` agrupa las ofertas por salida. El servicio añade los servicios incluidos desde `paquete_servicios`, el texto de requisitos y recomendaciones, las políticas y las edades. Las políticas del paquete tienen como respaldo las de la agencia. Calcula los cupos disponibles desde la capacidad y la consulta de retenidos, sin modificar reservas.

`DetalleViajeResource` adapta el resultado a la pantalla: identidad, fechas, galería y ofertas. En el componente, `detalle['paquetes']` queda indexado por `programacion_paquetes.id`. `opcion` selecciona ese ID; sin opción se escoge la oferta más barata, y una opción ajena devuelve 404.

`obtenerOfertas()` y `prepararDetallePublicado()` siguen como auxiliares del servicio. La pantalla usa directamente `obtenerDetalleViaje()` y `DetalleViajeResource`.

Ver [Detalle de programación](../modulos/viajes/detalle-programacion.md) y [Dominios](../logica/dominios.md).
