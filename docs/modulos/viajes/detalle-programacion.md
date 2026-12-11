# Detalle de programación y selección provisional

Clase: [DetalleViaje](../../../app/Livewire/Viajes/DetalleViaje.php). Vista: [livewire/viajes/detalle.blade.php](../../../resources/views/livewire/viajes/detalle.blade.php). Layout: `layouts.home`.

## Ruta única

`/programaciones/{programacion_id}?opcion={oferta_id}`, nombre `programaciones.show`, en `routes/web.php`. El parámetro admite ID numérico o slug terminado en ID, que el servicio verifica. Funciona en Zarpi y en tiendas. El detalle largo bajo `/agencias/{agencia_id}/programaciones/...` se eliminó.

## Carga y opciones

`mount()` conserva `$programacionId` y lee `$paqueteId`, vinculado a `opcion`. La compatibilidad con el parámetro anterior `paquete` permanece en `$paqueteAnterior`. `cargarCotizacion()` consulta `CotizacionService::obtenerDetalleViaje()` y adapta los datos con `DetalleViajeResource`.

`$detalle['paquetes']` se indexa por el ID de oferta (`programacion_paquetes.id`). Sin opción se elige la de menor precio. Una oferta no incluida o una salida ajena al dominio devuelve 404. `ConTienda` evita reutilizar estado en otro contexto de dominio.

Galería, información de la salida, pestañas, condiciones, servicios y resumen son componentes Blade. La descripción, el itinerario y las fechas pertenecen a la programación. Se muestran después de las pestañas y antes de las condiciones del paquete elegido. Las salidas sin descripción conservan la del paquete elegido. Los servicios incluidos, las políticas, el texto de requisitos y recomendaciones y las condiciones para infantes se muestran en un acordeón que omite secciones vacías. `seleccionarPaquete()` comprueba la opción, actualiza el origen de regreso y reinicia la cantidad. `recordarOrigen()` guarda `url.intended` cuando no hay usuario autenticado.

## Selección temporal en Livewire

Una programación con ventas web cerradas conserva su ficha y los precios de los paquetes publicados. El resumen muestra el estado de las ventas y oculta la selección hasta que la agencia las habilite. Las acciones consultan el estado actual antes de avanzar o guardar una selección.

`agregar()` valida un entero de 1 a 99, el máximo acumulado por oferta y el total de personas frente a los cupos disponibles. Guarda las cantidades únicamente en `$seleccion`, propiedad bloqueada de Livewire. Cambiar de paquete conserva la selección dentro de esa instancia; recargar o abrir de nuevo empieza con cero. No se recuperan selecciones antiguas de sesión. `quitar()` modifica ese mismo estado y `$mensajeSeleccion` muestra el aviso sin usar flash de sesión. `SeleccionSalida::lineas()` prepara el resumen con los precios del servidor. Solo `continuar()`, con usuario autenticado y una selección no vacía, la entrega a `turismo.selecciones.{programacionId}` para la siguiente pantalla.

Esta selección no crea una fila en `reservas`, no retiene cupos, no genera pasajes y no realiza cobros. Una disponibilidad mostrada no confirma inventario hasta implementar el paso de compra correspondiente.

## Límite actual

El botón Continuar con los viajeros está comentado en `components/programaciones/resumen.blade.php`. Aunque la clase conserva `continuar()` y estado de login/viajeros, la rama de la vista referencia `programaciones.viajeros`, componente que no existe. No hay rutas de checkout turístico de pasajeros, pago o confirmación.

Los servicios HTTP de reserva, pasajeros y cupón permanecen como código heredado, sin esa integración completa. Su adaptación y pruebas son trabajo pendiente, no una compra disponible.

## Pruebas

`TiendaAgenciaTest` comprueba selección por ID de oferta, opciones ajenas, salida inexistente, slug incorrecto, enlaces únicos desde Zarpi y tienda y regreso al detalle tras autenticarse. Ver [Dominios](../../logica/dominios.md).
