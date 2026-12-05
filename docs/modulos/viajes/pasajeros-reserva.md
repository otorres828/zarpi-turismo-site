# Pasajeros de la reserva

Clase: App/Livewire/Checkout/PasajerosReserva.php.
Vista: livewire.checkout.pasajeros-reserva.
Ruta: checkout/pasajeros/{programacion_tramo_id}/{reserva_id}.

## Carga

1. La primera instrucción de mount es Reserva::searchReserva($programacion_tramo_id, $reserva_id).
2. searchReserva filtra directamente reservas por programacion_tramo_precio_id (nombre real de la columna), id y usuario_id del usuario autenticado. Una reserva ajena o de otro tramo no se encuentra y responde 404; sin autenticación se rechaza el acceso.
3. Se conserva la validación de estado nuevo y expiración. El detalle del itinerario utiliza la relación tramoPrecio de la reserva.
4. ReservaService::obtenerResumen hace GET /api/v1/reservas/{reservaId}/resumen mediante Laravel, con getToken(), Bearer, Accept JSON y timeout. No se expone el token.
5. La propiedad reserva recibe data del resumen. Los precios USD/Bs, cantidad_pasajeros y cotizacion_provisional se muestran directamente desde esa respuesta, sin cálculos locales. Se conservan también los pasajeros registrados y sus precios dentro de la respuesta.
6. Si la consulta falla o corresponde a otro tramo, se limpia el resumen, se muestra un error y se permite reintentar. La sesión del usuario permanece abierta.

hydrate y las acciones de escritura reutilizan searchReserva para verificar el propietario. Se eliminó reservaCheckout del modelo ProgramacionTramoPrecio y la construcción local de importes.

## Borrador

El modal permite agregar y editar viajeros; su selección actualiza la reserva mediante el CRM. El contacto web es informativo y muestra usuario.email del usuario autenticado, obtenido en el servidor. No se guarda contacto en sesión, no se envía a la API y no se usa comprador_json para la compra web.

Continuar valida la reserva y los pasajeros y navega a checkout.payment con tarifa y reserva actuales. La página de pago consulta las cuentas del CRM; el reporte del pago permanece pendiente. No se agregan pasajeros ni pagos mediante el GET de resumen.

## Verificación

Las pruebas usan SQLite y Http::fake para verificar búsqueda por usuario/tramo, cambios de cuenta, expiración, edición del borrador, llamada GET con Bearer y limpieza del resumen ante un fallo. No crean reservas ni hacen llamadas reales al CRM.

Al continuar, si el único pasajero del resumen es de tipo infante, se bloquea el avance y se muestra la alerta SweetAlert existente: Un infante no puede viajar solo. Selecciona un acompañante para continuar. Aplica con o sin asiento, conservando las validaciones de vigencia y selección.

## Carga y distribución compartida

Después de validar que un infante no viaje solo, continuar cuenta los adultos y los infantes sin asiento del resumen. Cada infante sin asiento requiere un adulto distinto; los infantes con asiento no consumen ese acompañamiento y otros tipos de pasajeros no cuentan como adultos. Si faltan adultos, se muestra la alerta SweetAlert existente y no se avanza al pago. Esta comprobación no modifica pasajeros ni importes.

mount comprueba propiedad y vigencia; wire:init cargarResumen consulta después el resumen para mostrar de inmediato x-checkout.skeleton con la variante de pasajeros. Este skeleton también se utiliza al reintentar; no aparece en cambios de pasajeros o cupones. En escritorio, el resumen de pago precede al viaje, que oculta Ver detalles. En móvil se conserva la barra fija. Continuar ejecuta continuarCompra de Alpine: muestra el loader inmediatamente, evita dobles clics e invoca la acción del servidor; finally lo oculta ante respuesta o error. Las validaciones vigentes y la navegación permanecen en Livewire.

El contador compartido consulta pagoReportado mediante $wire.$get y exige el booleano true para detenerse. En pasajeros esa propiedad no existe; acceder directamente a ella devuelve el fallback de métodos de Livewire y podía detener el contador por considerarlo verdadero. La prueba frontend cubre propiedad ausente, false y true.
