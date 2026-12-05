# Detalle y cotización del viaje

[CotizacionService](../../app/Services/CotizacionService.php) obtiene el detalle público con `obtenerDetalleViaje($tarifaId)`: `GET /v1/viaje/{tarifaId}/detalle`. Utiliza `services.api.base_url`, JSON y límites de conexión de cinco segundos y respuesta de diez segundos.

La página `/viaje/{programacion_tramo_id}` recibe el ID de la tarifa. El servicio valida que `data.tarifa_id` coincida, las fechas con zona horaria y los importes del contrato. `prepararDetalle()` adapta nombres, horarios, duración y datos del transporte para la vista. No calcula precios ni bloquea cupos.

Los importes llegan en `precios.monto_pasajes`, `descuento_aplicado`, `tasa_servicio` y `monto_total`, cada uno con `usd` y `bs`. El resumen muestra esos valores sin conversiones locales.

Origen y destino incluyen nombre, dirección y coordenadas. El cronograma muestra la dirección debajo del terminal. El mapa conecta los terminales como referencia y no representa el recorrido por carretera; si faltan coordenadas válidas se muestra el estado sin ubicación.

Los resultados ya incluyen `cotizar`. El modal aprovecha esos datos para mostrar el detalle sin repetir la consulta. La página independiente se conserva para compartir el viaje y consultar su detalle directamente.

Continuar requiere autenticación y utiliza `ReservaService::aplicar()` para acceder al checkout de pasajeros. La [integración de reservas](servicio-reserva.md) describe esa operación.

Los errores 404, 422 y 429 muestran mensajes públicos adecuados; errores de conexión, servidor o contrato inválido muestran indisponibilidad. Reintentar repite la consulta del detalle; renderizar la vista no realiza otra petición por sí solo.

El modal muestra la empresa antes del cronograma. Debajo del resumen enlaza a la ruta pública politicas.empresa, construida con cotizar.empresa.id. Se abre en otra pestaña con noopener/noreferrer. No utiliza link_politicas ni imprime las políticas desde la cotización.

La cotización incluye empresa.logo como URL del logo de la empresa. El detalle individual lo presenta mediante logo_empresa en la tarjeta de transporte; cuando falta conserva el icono del vehículo. El modal muestra empresa.logo y admite el logo ya recibido en el item de resultados como respaldo, sin consultas adicionales.
