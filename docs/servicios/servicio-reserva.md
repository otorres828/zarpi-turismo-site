# Servicios de reserva conservados

[ReservaService.php](../../app/Services/ReservaService.php) conserva una integración HTTP anterior con el CRM. **No hay una ruta de checkout turístico conectada que ejecute estos pasos desde la selección actual.**

## Operaciones existentes en el servicio

| Método | Operación relativa a `services.api.base_url` |
| --- | --- |
| `aplicar($tarifaId)` | POST `/v1/reservas/aplicar` con `tarifa_id` |
| `obtenerResumen($reservaId)` | GET `/v1/reservas/{id}/resumen` |
| `obtenerPago($reservaId)` | GET `/v1/reservas/{id}/pago` |
| `reportarPago(...)` | POST `/v1/reservas/{id}/pago/reportar` |
| `vaciar($reservaId, $tarifaId)` | POST `/v1/reservas/{id}/vaciar` |

`TraitReserva::getToken()` usa `JwtClienteService` y el usuario autenticado para preparar Bearer en servidor. Los métodos mantienen límites de conexión y respuesta, bloqueos donde están implementados y mensajes de error. Esos contratos no deben darse por adaptados a ofertas turísticas o aislamiento de tiendas sin revisar sus consumidores y el backend.

`PasajeroService` conserva agregar viajeros y remover pasajes con el mismo mecanismo HTTP. Las antiguas clases de checkout de pasajeros, pago y confirmación ya no están en `app/Livewire`, y sus rutas no están registradas.

## Consulta de reservas

«Mi reserva» abre `/consultar-viaje` sin sesión. `ReservaService::consultarViaje()` valida el código de reserva y devuelve `estado`, `datos`, `mensaje`, `errores` y `reintentar_en`. `Reserva::obtenerViaje()` busca el localizador en la base compartida y `TraitReserva::datosResumen()` prepara los datos turísticos de la compra. Zarpi admite reservas de todas las agencias y cada dominio de agencia filtra las suyas. La consulta muestra fechas, encuentro, indicaciones, paquetes, importes y los pasajeros de reservas pagadas o pendientes de revisión. El resumen público incluye el nombre, el tipo de pasajero y su documento de identidad. Los QR se muestran al confirmar el pago. Google Wallet usa el mismo localizador del QR y requiere un emisor, una clase genérica y las credenciales de la cuenta de servicio configuradas para el sitio.

La cuenta sí permite consultar reservas ya existentes mediante `Perfil\MisReservas` y `Perfil\DetalleReserva`, con relaciones Eloquent del usuario y filtro por dominio. El detalle de cuenta reutiliza `TraitReserva::datosResumen()` para los pasajeros y la tasa histórica. La cuenta del titular también muestra el documento de identidad de los pasajeros. Ver [Cuenta](../modulos/perfil/cuenta.md).

Las cantidades guardadas por `DetalleViaje::agregar()` son una selección en sesión, no una reserva persistida. El reporte de pago y la compra turística completa siguen pendientes de integración y verificación.
