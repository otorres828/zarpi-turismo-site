# Reservas mediante API

[ReservaService](../../app/Services/ReservaService.php) realiza las peticiones desde Laravel. La base se obtiene de `services.api.base_url`, configurada mediante `CMS_URL`.

## Autenticación

El usuario inicia sesión localmente con el guard web. `TraitReserva::getToken()` obtiene el usuario autenticado y utiliza `JwtClienteService::generar()` para crear un JWT con vigencia de cinco minutos. La firma requiere la configuración JWT compartida con el CRM. El token se envía únicamente desde el servidor como Bearer; no se entrega al navegador.

## Operaciones

| Método del servicio | Petición | Datos enviados |
| --- | --- | --- |
| `aplicar($tarifaId)` | `POST /v1/reservas/aplicar` | `tarifa_id` |
| `obtenerResumen($reservaId)` | `GET /v1/reservas/{id}/resumen` | Sin body |
| `vaciar($reservaId, $tarifaId)` | `POST /v1/reservas/{id}/vaciar` | Sin body |

Las peticiones aceptan JSON y utilizan límites de conexión de cinco segundos y respuesta de diez segundos. No se envía `usuario_id` ni se calculan precios localmente. La aplicación de una reserva utiliza un bloqueo y una confirmación temporal para evitar duplicaciones. Vaciar libera su contenido y permite volver a resultados.

## Pasajeros y resumen

[PasajeroService](../../app/Services/PasajeroService.php) utiliza el mismo mecanismo de autenticación:

- `agregarViajero`: `POST /v1/reservas/pasajero/{reservaId}/{viajeroId}/agregar`, con `con_asiento` booleano.
- `removerViajero`: `DELETE /v1/reservas/pasajero/{reservaId}/{pasajeId}/remover`, sin body.

El checkout actualiza pasajeros y resumen con `response.data`. Los importes de `precios` incluyen `usd` y `bs`: `monto_pasajes`, `descuento_aplicado`, `tasa_servicio` y `monto_total`. No se realiza otra consulta de resumen tras una modificación exitosa. Los [cupones](servicio-cupon.md) siguen ese mismo contrato.

El correo de entrega se muestra desde el usuario autenticado en el servidor. No se envían datos editables de contacto de reserva ni se modifica el perfil. La vigencia y los pasajeros siguen siendo requisitos del checkout; el reporte del pago está integrado y su aprobación corresponde a la empresa en el CRM.

## Errores

Los servicios devuelven estado, datos y mensajes públicos. La interfaz conserva el resumen anterior cuando falla una modificación. Los errores de autenticación, autorización, reserva inexistente y validación siguen el manejo del checkout sin cerrar la sesión local automáticamente. La API valida propiedad, vigencia, disponibilidad e importes.

## Datos para pagar

obtenerPago realiza GET /v1/reservas/{reservaId}/pago con Bearer y sin body ni query params. Devuelve el resumen y pago.datos_bancarios. Consulta la [página de pago](../modulos/viajes/pago-reserva.md) para selección de cuentas y alcance pendiente.

## Reporte del pago

reportarPago envía POST /v1/reservas/{reservaId}/pago/reportar desde Laravel, con JWT y JSON que contiene únicamente metodo_pago_id, fecha_pago y referencia_pago. Devuelve una confirmación mínima con estado_pago=3 que se conserva separada del resumen. No reintenta automáticamente ni recalcula montos. Preserva los errores por campo de 422 y Retry-After de 429. El contrato y la confirmación están documentados en [Pago y reporte de la reserva](../modulos/viajes/pago-reserva.md).
