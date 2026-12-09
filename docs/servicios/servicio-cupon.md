# CuponService conservado

[CuponService.php](../../app/Services/CuponService.php) permanece como integración HTTP heredada. No hay un formulario de cupón ni un checkout turístico registrado que lo consuma en el flujo actual.

- `aplicar($reservaId, $codigo)` envía POST `/v1/reservas/{id}/cupon/aplicar` con `codigo`.
- `remover($reservaId)` envía DELETE `/v1/reservas/{id}/cupon/remover` sin cuerpo.
- Usa `services.api.base_url`, Bearer del servidor y un bloqueo compartido por usuario y reserva.
- Exige guard web autenticado y devuelve `estado`, `datos`, `mensaje` y `errores`.
- No calcula descuentos localmente.

La existencia de esta clase no permite afirmar que las pantallas actuales apliquen o remuevan cupones. Antes de reutilizarla hay que adaptar y verificar el contrato turístico, la propiedad de la reserva y la agencia del dominio. Las antiguas clases `PasajerosReserva`, `CuponServiceTest` y `PasajerosComponentesTest` citadas anteriormente no forman parte del flujo y suite actuales.

Ver [Servicios de reserva](servicio-reserva.md) y [Detalle de programación](../modulos/viajes/detalle-programacion.md).
